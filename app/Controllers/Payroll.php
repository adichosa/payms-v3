<?php

namespace App\Controllers;

use App\Models\PayrollModel;
use App\Models\PayrollDtrModel;
use App\Models\EmployeeModel;
use App\Models\DtrUploadDetailModel;
use App\Models\EmployeeCompensationModel;
use App\Models\EmployeeBenefitModel;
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
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->payrollModel = new PayrollModel();
        $this->payrolldtrModel = new PayrollDtrModel();
        $this->employeeModel = new EmployeeModel();
        $this->dtruploaddetailModel = new DtrUploadDetailModel();
        $this->employeecompensationModel = new EmployeeCompensationModel();
        $this->employeebenefitModel = new EmployeebenefitModel();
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

        $company_id = session()->get('company')['id'] ?? 0;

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


            $contribs = computeGovContribs( $employees[$key]['compensation']['basic_pay']);
            $employees[$key]['contributions'] = $contribs;

            $employees[$key]['allowance'] = $this->employeebenefitModel
            ->select('employee_id, SUM(amount) as total_amount')
            ->where('employee_id', $value['id'])
            ->groupBy('employee_id')
            ->get()
            ->getRow()->total_amount;

            $employees[$key]['leaves'] = 0;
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
                ($contribs['pagibig']['employee'] + $contribs['sss']['employee'] + $contribs['philhealth']['employee']);

            $employees[$key]['w-tax'] = calculate_withholding_tax($employees[$key]['less-2']);


            $hrly_rate =computeHourlyRate($employees[$key]['compensation']['basic_pay']);

            $totals = $this->totals($id, $value['bio_id']);
            $totals->late_amt = round($totals->total_late * $hrly_rate,2);
            $totals->undertime_amt = round($totals->total_undertime * $hrly_rate,2);
            $totals->absences_amt = round($totals->total_absences * $hrly_rate ,2);

            $employees[$key]['totals'] = $totals; //lates,undertime,absences
            $employees[$key]['less-1'] = $totals->late_amt+$totals->undertime_amt+$totals->absences_amt;

            $employees[$key]['gross-pay'] = ($employees[$key]['compensation']['basic_pay'] +
                $employees[$key]['allowance'] + $employees[$key]['leaves'] + $employees[$key]['ot'] + $employees[$key]['holiday']) 
                - $employees[$key]['less-1'];

            
            $employees[$key]['rate'] = computeHourlyRate($employees[$key]['compensation']['basic_pay']);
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
                'company_id'        => session()->get('company')['id'] ?? 0,  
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
        foreach ($raw as $row) {

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no']])->findAll()[0];
            $e_name= @$e['last_name'] . ", " . @$e['first_name'];

            $row['employee_name'] = $e_name;
            // $dtr[$row['date']][] = $row;
            $dtr[$row['employee_name']][] = $row;
            
        }

        // session()->set(['dont-save'=>1]);
        // dd($result);
       
        // return view('payroll/tab', ['result'=>$dtr]);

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
        $company_id = session()->get('company')['id'] ?? 0;

        
         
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
                /*
                8:43
                12:05
                13:02
                5:00
                */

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
                $amStart = strtotime("$date 08:05:00"); // grace applied
                $pmStart = strtotime("$date 13:05:00");

                $lateSeconds = 0;
                $workedSeconds = 0;


                // $temp_am_in = (int) date('H', strtotime($data['am_in']));
                // $temp_am_out = (int) date('H', strtotime($data['am_out']));
                // $temp_am_out_min = (int) date('i', strtotime($data['am_out']));
                // $temp_pm_in = (int) date('H', strtotime($data['pm_in']));
                // $temp_pm_out = (int) date('H', strtotime($data['pm_out']));
                // $temp_pm_out_min = (int) date('i', strtotime($data['pm_out']));

                // if ($temp_am_in < 8) $data['am_in'] = '08:00';
                // if ($temp_am_out >= 12 && $temp_am_out_min>1) $data['am_out'] = '12:00';
                // if ($temp_pm_in < 13) $data['pm_in'] = '13:00';
                // if ($temp_pm_out >= 17 && $temp_pm_out_min>1) $data['pm_out'] = '17:00';



                // AM late & work
                if ($data['am_in']) {
                    if ($data['am_in'] > $amStart) {
                        $lateSeconds += $data['am_in'] - $amStart;
                    }
                    if ($data['am_out']) {
                        $workedSeconds += $data['am_out'] - $data['am_in'];
                    }
                }

                // PM late & work
                if ($data['pm_in']) {
                    if ($data['pm_in'] > $pmStart) {
                        $lateSeconds += $data['pm_in'] - $pmStart;
                    }
                    if ($data['pm_out']) {
                        $workedSeconds += $data['pm_out'] - $data['pm_in'];
                    }
                }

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
                    'hrs_worked' => round($workedSeconds / 3600, 2),
                    'late' => round($lateSeconds / 3600, 2),
                    'undertime' => $undertime,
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

            // return $this->response->setJSON($result);
            
        }
    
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

        $temp_am_in = (int) date('H', strtotime($data['am_in']));
        $temp_am_out = (int) date('H', strtotime($data['am_out']));
        $temp_am_out_min = (int) date('i', strtotime($data['am_out']));
        $temp_pm_in = (int) date('H', strtotime($data['pm_in']));
        $temp_pm_out = (int) date('H', strtotime($data['pm_out']));
        $temp_pm_out_min = (int) date('i', strtotime($data['pm_out']));

        if ($temp_am_in < 8) $data['am_in'] = '08:00';
        if ($temp_am_out >= 12 && $temp_am_out_min>1) $data['am_out'] = '12:00';
        if ($temp_pm_in < 13) $data['pm_in'] = '13:00';
        if ($temp_pm_out >= 17 && $temp_pm_out_min>1) $data['pm_out'] = '17:00';

        // Hours worked
        $amHours = timeDiffHours($data['am_in'], $data['am_out']);
        $pmHours = timeDiffHours($data['pm_in'], $data['pm_out']);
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
}
