<?php
namespace App\Controllers;

use App\Models\PayrollModel;
use App\Models\PayrollDtrModel;
use App\Models\EmployeeModel;
use App\Models\DtrUploadDetailModel;
use App\Models\EmployeeCompensationModel;
use App\Models\EmployeeBenefitModel;
use App\Models\SssModel;
use App\Models\PagibigModel;
use App\Models\PhilhealthModel;
use App\Models\CaModel;
use DateTime;
use DatePeriod;
use DateInterval;

class Payroll extends BaseController
{
    protected $payrollModel;   
    protected $payrolldtrModel;   
    protected $employeeModel; 
    protected $dtruploaddetailModel; 
    protected $employeecompensationModel; 
    protected $employeebenefitModel;
    protected $sssModel;
    protected $pagibigModel;
    protected $philhealthModel;
    protected $caModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->payrollModel = new PayrollModel();
        $this->payrolldtrModel = new PayrollDtrModel();
        $this->employeeModel = new EmployeeModel();
        $this->dtruploaddetailModel = new DtrUploadDetailModel();
        $this->employeecompensationModel = new EmployeeCompensationModel();
        $this->employeebenefitModel = new EmployeebenefitModel();
        $this->sssModel = new SssModel();
        $this->pagibigModel = new PagibigModel();
        $this->philhealthModel = new PhilhealthModel();
        $this->caModel = new CaModel();
    }

    public function index()
    {       

        $data['title'] = 'Payroll List';       
            
        // Load DtrUpload Model
        $model = new PayrollModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $data['searchTerm'] = $searchTerm;  

        // Paginate results, passing search term as filter
        $data['payrolls'] = $model->search($searchTerm)->paginate(10);
       
        session()->remove('payroll');
        // dd(session()->get('company'));
        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Payroll';
       
        // Return the view with the data
        return view('payroll/index', $data);
    }
    
    public function create()
    {
        $data['title'] = 'Edit DTR'; 

        $company_id = session()->get('company')['id']??0;
        
        
        // dd(session()->get());
        $employees = $this->employeeModel->where(['company_id'=>$company_id])->findAll();
        $data['employees'] = $employees;

        foreach ($employees as $key => $e) {
            //do something
        }

        $data['page_name'] = 'Payroll';

        // dd($data);
       
        // Return the view with the data
        return view('payroll/create', $data);
    }
    
    public function delete($id)    {
        
       $this->payrolldtrModel->where('payroll_id',$id)->delete();      
        $this->payrollModel->delete($id);

        return redirect()->to(base_url('/payroll'))->with('success', 'Payroll deleted successfully');
    } 

    public function edit($id)
    {
        // dd(session()->get());
        $data['title'] = 'Edit DTR';       

        $company_id = session()->get('company_id') ?? 0;

        $raw = $this->payrolldtrModel
        ->select('payroll_dtr.*')
        ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
        ->where([
            'payroll.company_id'=>$company_id,
            'payroll_dtr.payroll_id'=> $id])
        ->findAll();
        
        $dtr = [];
        foreach ($raw as $row) {

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no']])->findAll()[0];
            $e_name= @$e['last_name'] . ", " . @$e['first_name'];
            $row['employee_name'] = $e_name;

            $dtr[$row['employee_name']][] = $row;
        }

        $data['payroll_id']=$id;
        $data['result']=$dtr;
        $data['page_name'] = 'Payroll';
        
        // dd($data);


        // Return the view with the data
        return view('payroll/edit', $data);
    }

    public function summary($id){
        $data['title'] = 'Payroll Summary';       

        $company_id = session()->get('company')['id'];
        $payroll = $this->payrollModel->find($id);

        $payroll_type = $payroll['payroll_type'];
        $c_payroll_type = $payroll_type;
        if ($payroll_type == "bi-monthly") $c_payroll_type = "semi-monthly";

        
        $employees = $this->employeeModel   
        ->select('employees.*')             
        ->where([
            'employees.company_id'=>$company_id,
            'employee_compensation.pay_frequency'=>$c_payroll_type
           ])
        ->join('employee_compensation','employee_compensation.employee_id=employees.id')
        ->orderBy('employees.last_name','ASC')
        ->orderBy('employees.first_name','ASC')
        ->findAll();
        
        // dd($employees);
        foreach ($employees as $key => $value) {
            $employees[$key]['compensation'] = @$this->employeecompensationModel
                ->where(['employee_id'=>$value['id']])
                ->findAll()[0];

            $employees[$key]['advances'] = @$this->getCAForPayroll($value['id'],$payroll['from'],$payroll['to'])['amount'];

            $contribs['sss'] = $this->sssModel
            ->select('employee_share,employer_share')
            ->where('salary_from <=', $employees[$key]['compensation']['monthly_pay'])
            ->where('salary_to >=', $employees[$key]['compensation']['monthly_pay'])
            ->first();

            $contribs['pagibig'] = $this->pagibigModel
            ->select('employee_share,employer_share')
            ->first();

            
            $contribs['philhealth'] = $this->philhealthModel
            ->select('employee_share,employer_share,rate')
            ->first();

            $philhealth_rate = $employees[$key]['compensation']['monthly_pay'] * ($contribs['philhealth']['rate'] /100);
            $contribs['philhealth']['employee_share'] = $philhealth_rate * ($contribs['philhealth']['employee_share']/100);
            $contribs['philhealth']['employer_share'] = $philhealth_rate * ($contribs['philhealth']['employer_share']/100);
            $contribs['philhealth']['rate'] = $philhealth_rate;

            // dd($contribs);

            $employees[$key]['contributions'] = $contribs;

            $employees[$key]['allowance'] = $this->employeebenefitModel
            ->select('employee_id, SUM(amount) as total_amount')
            ->where('employee_id', $value['id'])
            ->groupBy('employee_id')
            ->get()
            ->getRow()->total_amount;

            $employees[$key]['leave'] = 0;
            // $employees[$key]['vl'] = 0;
            $employees[$key]['ot'] = 0;

            // if ($holidayService->isHoliday($date)) {
                // $type = $holidayService->getHolidayType($date);

                // if ($type === 'regular') {
                //     $rate = $dailyRate * 2; // 200%
                // } else {
                //     $rate = $dailyRate * 1.3; // 130%
                // }
            // }
            $employees[$key]['holiday'] = 0;



            $employees[$key]['advances'] = 0;
            $employees[$key]['sss-loan'] = 0;            
            $employees[$key]['advances'] = 0;
            
             $employees[$key]['less-2'] = $employees[$key]['advances'] + 
                $employees[$key]['sss-loan'] +                
                (@$contribs['pagibig']['employee_share'] + @$contribs['sss']['employee_share'] + @$contribs['philhealth']['employee_share']);

            $employees[$key]['w-tax'] = calculate_withholding_tax($employees[$key]['less-2']);


            $hrly_rate =computeHourlyRate($employees[$key]['compensation']['basic_pay']);

            $totals = $this->totals($id, $value['bio_id']);
            $totals->late_amt = round($totals->total_late * $hrly_rate,2);
            $totals->undertime_amt = round($totals->total_undertime * $hrly_rate,2);
            $totals->absences_amt = round($totals->total_absences * $hrly_rate ,2);

            $employees[$key]['totals'] = $totals; //lates,undertime,absences
            $employees[$key]['less-1'] = $totals->late_amt+$totals->undertime_amt+$totals->absences_amt;

            $employees[$key]['gross-pay'] = ($employees[$key]['compensation']['basic_pay'] +
                $employees[$key]['allowance'] + $employees[$key]['leave']  + $employees[$key]['ot'] + $employees[$key]['holiday']) 
                - $employees[$key]['less-1'];

            
            $employees[$key]['rate'] = $employees[$key]['compensation']['monthly_pay'];
            // $employees[$key]['total-ded'] = 0;
            $employees[$key]['net-pay'] = $employees[$key]['gross-pay']-$employees[$key]['less-2'] - $employees[$key]['w-tax'];
        }
        
        // dd($employees);


        $data['employees'] = $employees;
        $data['payroll']=$payroll;
        $data['payroll_id']=$id;
        // $data['result']=$dtr;
        $data['page_name'] = 'Payroll';

        // dd($data);
       
        // Return the view with the data
        return view('payroll/summary', $data);
    }

    // public function getSSS($salary)
    // {
    //     return $this->sssModel
    //         ->where('salary_from <=', $salary)
    //         ->where('salary_to >=', $salary)
    //         ->first();
    // }

    public function totals($payroll_id, $emp_no = null)
    {
        // $dtr = new payrolldtrModel();
        $totals = $this->payrolldtrModel->getTotals($payroll_id, $emp_no);
        $totals->total_late = round(($totals->total_late<0)?0:$totals->total_late,2);
        $totals->total_undertime = round($totals->total_undertime,2);
        $totals->total_absences = round($totals->total_absences,2);

        return $totals;
    }

    public function store(){
        
        $data=  $this->request->getJSON();         
        $date_created = getValueByName($data, 'date_created');
        $from = getValueByName($data, 'from');
        $to = getValueByName($data, 'to');
        $payroll_type = getValueByName($data, 'payroll_type');

        if ($this->payrollModel->isDuplicate($payroll_type, $from, $to)) {
            return $this->response->setJSON(['status' => 'error', 'msg'=>'Duplicate entry detected!']);
        }else{

            $this->payrollModel->save([
                'company_id'        => session()->get('company_id') ?? 0,  
                'date_created'      => getValueByName($data, 'date_created'),  
                'from'              => getValueByName($data, 'from'),            
                'to'                => getValueByName($data, 'to'), 
                'payroll_type'      => getValueByName($data, 'payroll_type'), 
                'created_by'        => session()->get('user_id'),
            ]);

            $id = $this->payrollModel->getInsertID();   

            session()->set('payroll',[
                'date_created'      => getValueByName($data, 'date_created'),  
                'from'              => getValueByName($data, 'from'),            
                'to'                => getValueByName($data, 'to'), 
                'payroll_type'      => getValueByName($data, 'payroll_type'), 
                'id'                => $id
            ]);

            // dd(session()->get());

            return $this->response->setJSON(['status' => 'success', 'payroll_id'=>$id]);
        }
    }

    public function generate(){        
        $payroll_period = session()->get('payroll');
        $payroll_id = $this->request->getPost('payroll_id');
        // if (empty($payroll_period)) return;

        $start = new DateTime($payroll_period['from']);
        $end   = new DateTime($payroll_period['to']);

        $end->modify('+1 day'); // include end date

        $period = new DatePeriod(
            $start,
            new DateInterval('P1D'),
            $end
        );

        $dates=[];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        $res= $this->sanitizeDTR($payroll_id,$payroll_period['payroll_type'],$dates);

        return $this->response->setJSON(['status' => 'success','period' => $res,'payroll_id'=>$payroll_id]);
    }

    public function retreive(){        
        $payroll = session()->get('payroll');

        $payroll_id = $payroll['id'];
        // if (empty($payroll_period)) return;

        $start = new DateTime($payroll['from']);
        $end   = new DateTime($payroll['to']);

        $end->modify('+1 day'); // include end date

        $period = new DatePeriod(
            $start,
            new DateInterval('P1D'),
            $end
        );

        $dates=[];
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        // $res= $this->sanitizeDTR($payroll_id,$payroll['payroll_type'],$dates);
        $company_id = session()->get('company')['id'] ?? 0;
        $raw = $this->payrolldtrModel
            ->select('payroll_dtr.*')
            ->where([
                'payroll.company_id'=>$company_id,
                'payroll_dtr.payroll_id'=>$payroll_id])
            ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
            ->findAll();
        
        $dtr = [];
        $grace_period = 5;
        foreach ($raw as $row) {

            $l=sanitizeLogs([
                'am_in' => $row['am_in'],
                'am_out' => $row['am_out'],
                'pm_in' => $row['pm_in'],
                'pm_out' => $row['pm_out']
            ],$grace_period);

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no']])->findAll()[0];
            $e_name= @$e['last_name'] . ", " . @$e['first_name'];

            $row['employee_name'] = $e_name;
            
            if ((!empty($l['am_in']) && $l['am_in'] !='00:00:00') 
                && (!empty($l['am_out']) && $l['am_out'] !='00:00:00')) 
                    $row['hrs_worked'] = timeDiffHours($l['am_in'], $l['am_out']);

            if ((!empty($l['pm_in']) && $l['pm_in'] !='00:00:00') 
                && (!empty($l['pm_out']) && $l['pm_out'] !='00:00:00'))         
                    $row['hrs_worked'] += timeDiffHours($l['pm_in'], $l['pm_out']);

            $row['late'] = computeLateHours($l['am_in'], "08:00", $grace_period)
                + computeLateHours($l['pm_in'], "13:00", $grace_period);

            // $row['undertime'] = computeTotalUndertimeHours([$l]);

            $row['undertime'] = computeTotalUndertimeHours([
                'am_out' => $l['am_out'],
                'pm_out' => $l['pm_out'],
            ], [
                'am_out' => session()->get('company')['out_am'],
                'pm_out' => session()->get('company')['out_pm'],
            ]);

            $dtr[$row['employee_name']][] = $row;
            
        }
        

        return $this->response->setJSON([
            'status' => 'success',
            'period' => view('payroll/tab', ['result'=>$dtr]),
            'payroll_id'=>$payroll_id
        ]);
    } 
    
    public function search()
    {
        return redirect()->to(base_url('/dtr?search=' . $this->request->getVar('search')));
    }

    public function sanitizeDTR($payroll_id, $payroll_type, $dates)
    {       
        $company_id = session()->get('company_id') ?? 0;
         
        $result = [];

        $c_payroll_type = $payroll_type;
        if ($payroll_type == "bi-monthly") $c_payroll_type = "semi-monthly";
        foreach ($dates as $key => $date) {
            
            
            $logs = $this->dtruploaddetailModel
            ->select('dtr_detail.*')
            ->where([   
                'dtr.company_id'=>$company_id,
                'DATE(dtr_detail.timestamp)'=> $date,
                'employee_compensation.pay_frequency'=>$c_payroll_type
            ])
            
            ->join('dtr','dtr.id=dtr_detail.dtr_id','left')
            ->join('employees','employees.bio_id=dtr_detail.bio_emp_no','right')      
            ->join('employee_compensation','employee_compensation.employee_id=employees.id')      
            ->orderBy('employees.last_name','ASC') 
            ->orderBy('employees.first_name','ASC') 
            ->orderBy('dtr_detail.timestamp','ASC') 
            ->findAll();
           

            // dd($logs);

            $employees = [];
            
            foreach ($logs as $log) { 

                $log = (object) $log;
                $emp = $log->bio_emp_no;
                $time = strtotime($log->timestamp);
                $hour = date('H', $time);

                if (!isset($employees[$emp])) {
                    $employees[$emp] = [
                        'am_in' => null,
                        'am_out' => null,
                        'pm_in' => null,
                        'pm_out' => null,
                    ];
                }               

                // AM logs (08:00–12:00)
                if (($hour >= 8 && $hour <= 12) || $hour < 8) {
                    $employees[$emp]['am_in'] ??= $time;
                    if ($employees[$emp]['am_in'] != $time){
                        $employees[$emp]['am_out'] = $time;
                    }
                    
                }

                // PM logs (13:00–17:00)
                if ($hour >= 13 && $hour <= 17) {
                    $employees[$emp]['pm_in'] ??= $time;
                    if ($employees[$emp]['pm_in'] != $time){
                        $employees[$emp]['pm_out'] = $time;
                    }
                
                }
            }

            foreach ($employees as $emp => $data) {
                $lateSeconds = 0;
                $hrsWorked = 0;  
                $amHours=0;
                $pmHours=0;   
                
                $grace_period = 5;
                $l=sanitizeLogs([
                    'am_in' => $data['am_in'],
                    'am_out' => $data['am_out'],
                    'pm_in' => $data['pm_in'],
                    'pm_out' => $data['pm_out']
                ],$grace_period);

                $hrsWorked = round($amHours+$pmHours,2);
                $undertime = computeTotalUndertimeHours([
                    'am_out' => date('H:i', $data['am_out']),
                    'pm_out' => date('H:i', $data['pm_out']),
                ], [
                    'am_out' => '12:00',
                    'pm_out' => '17:00',
                ]);

                $e=@$this->employeeModel->where(['bio_id'=>$emp])->findAll()[0];
                $e_name= @$e['last_name'] . ", " . @$e['first_name'];

                $dtr = [
                    'payroll_id'    => $payroll_id,
                    'date'  => $date,
                    'emp_no' => $emp,
                    'employee_name' => $e_name,
                    'am_in' => $data['am_in'] ? date('H:i', $data['am_in']) : null,
                    'am_out' => $data['am_out'] ? date('H:i', $data['am_out']) : null,
                    'pm_in' => $data['pm_in'] ? date('H:i', $data['pm_in']) : null,
                    'pm_out' => $data['pm_out'] ? date('H:i', $data['pm_out']) : null,
                    'hrs_worked' => $hrsWorked,     //round($workedSeconds / 3600, 2),
                    'late' => 0,//round($lateSeconds / 3600, 2),
                    
                    'undertime' => 0,//round($undertime / 3600, 2),
                    // 'status' => ($data['am_in'] || $data['pm_in']) ? 'Present' : 'Absent',
                ];

                $dtr_temp=$dtr;
                unset($dtr_temp['employee_name']);

                $this->payrolldtrModel->save(
                    $dtr_temp
                );

                $payrolldtr_id = $this->payrolldtrModel->getInsertID(); 
                $dtr['id'] = $payrolldtr_id;
            
                $result[$date][] = $dtr;
            }
        }


        return ;
    
        $raw = $this->payrolldtrModel
            ->select('payroll_dtr.*')
            ->where([
                'payroll.company_id'=>$company_id,
                'payroll_dtr.payroll_id'=>$payroll_id])
            ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
            ->findAll();
        
        $dtr = [];
        foreach ($raw as $row) {

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no']])->findAll()[0];
            $e_name= @$e['last_name'] . ", " . @$e['first_name'];
            $row['employee_name'] = $e_name;

            // $dtr[$row['date']][] = $row;
            $dtr[$row['employee_name']][] = $row;
        }

        session()->set(['dont-save'=>1]);
        // dd($result);
       
        return view('payroll/tab', ['result'=>$dtr]);
        // return $result;

    }

    public function compute2(){
        $data= (array) $this->request->getJSON()[0];      

        
        $grace_period = 5;
        $l=sanitizeLogs([
            'am_in' => $data['am_in'],
            'am_out' => $data['am_out'],
            'pm_in' => $data['pm_in'],
            'pm_out' => $data['pm_out']
        ],$grace_period);


        $amHours=0;
        $pmHours=0;
        if ((!empty($l['am_in']) && $l['am_in'] !='00:00:00') 
            && (!empty($l['am_out']) && $l['am_out'] !='00:00:00')) 
                $amHours = timeDiffHours($l['am_in'], $l['am_out']);

        if ((!empty($l['pm_in']) && $l['pm_in'] !='00:00:00') 
            && (!empty($l['pm_out']) && $l['pm_out'] !='00:00:00'))         
                $pmHours = timeDiffHours($l['pm_in'], $l['pm_out']);
                
        // Hours worked
        // $amHours = timeDiffHours($l['am_in'], $l['am_out']);
        // $pmHours = timeDiffHours($l['pm_in'], $l['pm_out']);
        $hoursWorked = round($amHours + $pmHours, 2);

        // Late (with 5-minute grace)
        $lateHours_am = computeLateHours($data['am_in'], 
            session()->get('company')['in_am'], 
            session()->get('company')['grace_period']);
        $lateHours_pm = computeLateHours($data['pm_in'], 
            session()->get('company')['in_pm'], 
            session()->get('company')['grace_period']);
        $lateHours = $lateHours_am + $lateHours_pm;
      

        $undertime = computeTotalUndertimeHours([
            'am_out' => $data['am_out'],
            'pm_out' => $data['pm_out'],
        ], [
            'am_out' => session()->get('company')['out_am'],
            'pm_out' => session()->get('company')['out_pm'],
        ]);

        return $this->response->setJSON([
            'hours_worked' => $hoursWorked,
            'late_hours'   => $lateHours,
            'undertime_hours'        => $undertime,
            'status'    => 'success'
        ]);
    }

    public function storeDTR()
    {
        $data=  $this->request->getJSON(); 

        $toInsert = [];
        $toUpdate = [];


        //getValueByName($data, 'document_no')

        if (!empty($data)){
            foreach ($data as $row) {
                $data = [
                    'payroll_id'            => $row->payroll_id,
                    'date'                  => $row->date,
                    'emp_no'                => $row->emp_no,                   
                    'am_in'                 => $row->am_in ?? '',
                    'am_out'                => $row->am_out ?? '',
                    'pm_in'                 => $row->pm_in ?? '',
                    'pm_out'                => $row->pm_out ?? '',
                    'hrs_worked'            => $row->hrs_worked ?? '',
                    'late'                  => $row->late ?? '',
                    'undertime'             => $row->undertime ?? '',
                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->payrolldtrModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->payrolldtrModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success', 'data'=>$data]);
    }



    public function getCAForPayroll($employeeId, $startPeriod, $endPeriod)
    {
        return $this->caModel
            ->selectSum('amount')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('date_issued <=', $endPeriod)
            ->where('date_issued >=', $startPeriod)
            ->get()
            ->getResult();
    }

    public function getLeavesForPayroll($employeeId, $startPeriod, $endPeriod)
    {
        return $this->db->table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('start_date <=', $endPeriod)
            ->where('end_date >=', $startPeriod)
            ->get()
            ->getResult();
    }

    public function computeLeaveDaysInPeriod($leave, $startPeriod, $endPeriod)
    {
        $leaveStart = new \DateTime($leave->start_date);
        $leaveEnd   = new \DateTime($leave->end_date);

        $periodStart = new \DateTime($startPeriod);
        $periodEnd   = new \DateTime($endPeriod);

        // get overlap
        $actualStart = $leaveStart > $periodStart ? $leaveStart : $periodStart;
        $actualEnd   = $leaveEnd < $periodEnd ? $leaveEnd : $periodEnd;

        return $actualStart->diff($actualEnd)->days + 1;
    }
}
