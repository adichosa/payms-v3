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
use App\Models\CompanyModel;
use App\Models\LeaveModel;
use App\Models\OtModel;
use App\Models\HolidayModel;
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
    protected $companyModel;
    protected $leaveModel;
    protected $otModel;
    protected $holidayModel;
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
        $this->companyModel = new CompanyModel();
        $this->leaveModel = new LeaveModel();
        $this->otModel = new OtModel();
        $this->holidayModel = new HolidayModel();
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
        $company = $this->companyModel->find($company_id);

        $payroll = $this->payrollModel->find($id);

        $payroll_type = $payroll['payroll_type'];
        $c_payroll_type = $payroll_type;
        if ($payroll_type == "bi-monthly") $c_payroll_type = "semi-monthly";

        
        $employees = $this->employeeModel   
        ->select('employees.*, employee_compensation.pay_frequency, employee_compensation.monthly_pay')             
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
            $compensation = @$this->employeecompensationModel
                ->where(['employee_id'=>$value['id']])
                ->findAll()[0];

            $employees[$key]['compensation'] = $compensation;
            $employees[$key]['compensation']['rate_per_day'] = $compensation['monthly_pay']*12/313;
            $employees[$key]['compensation']['rate_per_hr'] = $employees[$key]['compensation']['rate_per_day']/8;
            $employees[$key]['compensation']['rate_per_min'] = $employees[$key]['compensation']['rate_per_day']/8/60;
            
            $dtr = $this->payrolldtrModel
                ->select('emp_no, SUM(late) AS total_late, SUM(undertime) AS total_undertime, SUM(hrs_worked) AS total_hrs_worked')
                ->where([
                    'payroll_id' => $id,
                    'emp_no'     => $value['bio_id']
                ])
                ->groupBy('emp_no')
                ->first();

            //Fetch holidays within payroll period
            $holidays = $this->holidayModel
                ->select('date')
                ->where('date >=', $payroll['from'])
                ->where('date <=', $payroll['to'])
                ->findAll();

            //Fetch employee attendance map
            $attendance = $this->payrolldtrModel
                ->select('date')
                ->where([
                    'payroll_id' => $id,
                    'emp_no'     => $value['bio_id']
                ])
                ->findAll();

            $attendanceMap = array_flip(array_column($attendance, 'date'));
            

            //Apply holiday rule
            $totalHolidayHours = 0;

            foreach ($holidays as $holiday) {

                $holidayDate = $holiday['date'];
                $yesterday = date('Y-m-d', strtotime($holidayDate . ' -1 day'));    //

                // check if yesterday exists in attendance
                if (isset($attendanceMap[$yesterday])) {

                    // check if holiday is weekday (Mon-Fri)
                    $dayOfWeek = date('N', strtotime($holidayDate)); // 1 = Mon ... 7 = Sun

                    if ($dayOfWeek >= $company['working_day_from'] && $dayOfWeek <= $company['working_day_to']) {
                        $totalHolidayHours += 8;
                    }
                }
            }

            //Get Holidays in range
            $holidays = $this->holidayModel
                ->select('date')
                ->where('date >=', $payroll['from'])
                ->where('date <=', $payroll['to'])
                ->findAll();

            $holidayMap = array_flip(array_column($holidays, 'date'));

            //Fetch Absences
            $start_a = new DateTime($payroll['from']);
            $end_a   = new DateTime($payroll['to']);
            $end_a->modify('+1 day');

            $totalAbsences = 0;

            while ($start_a < $end_a) {

                $date = $start_a->format('Y-m-d');
                $dayOfWeek = $start_a->format('N'); // 1 (Mon) - 7 (Sun)

                // Only Monday–Friday
                if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {

                    $isHoliday = isset($holidayMap[$date]);
                    $isPresent = isset($attendanceMap[$date]);

                    // absence = workday, not holiday, no DTR
                    if (!$isHoliday && !$isPresent) {
                        $totalAbsences++;
                    }
                }

                $start_a->modify('+1 day');
            }



            $employees[$key]['dtr'] = $dtr;
            $total_holiday_mins = $totalHolidayHours*60;
            $employees[$key]['dtr']['total_holiday_mins'] = $total_holiday_mins;  //Holiday in mins
            $employees[$key]['dtr']['total_holiday_amt'] = round($total_holiday_mins 
                * $employees[$key]['compensation']['rate_per_min'], 2);

            $total_absences_min = $totalAbsences*8*60;
            $employees[$key]['dtr']['total_absences'] = $total_absences_min;
            $employees[$key]['dtr']['total_absences_amt'] = round($total_absences_min 
            * $employees[$key]['compensation']['rate_per_min'],2); //Absences in hrs

            //Fetch Late
            $employees[$key]['late'] = round($employees[$key]['compensation']['rate_per_min'] * 
                (@$employees[$key]['dtr']['total_late'] + @$employees[$key]['dtr']['total_undertime']),
                2);
            
            //Fetch Leaves
            $employees[$key]['leave_in_days'] = $this->getLeavesForPayroll($value['id'],$payroll['from'],$payroll['to']);
            $employees[$key]['leave_in_amt'] = round($employees[$key]['leave_in_days'] 
                * $employees[$key]['compensation']['rate_per_day'],2);
            
            //Fetch Advances
            $employees[$key]['advances'] = round(@$this->getCAForPayroll($value['id'],$payroll['from'],$payroll['to']),2);

            //Fetch Contributions
            $contribs['sss'] = $this->sssModel
            ->select('employer_share,employee_share')
            ->where('salary_from <=', $employees[$key]['compensation']['monthly_pay'])
            ->where('salary_to >=', $employees[$key]['compensation']['monthly_pay'])
            ->groupStart()
                ->where('effective_from <=', $payroll['to'])
                ->orWhere('effective_from', null)
            ->groupEnd()
            ->groupStart()
                ->where('effective_to >=', $payroll['from'])
                ->orWhere('effective_to', null)
            ->groupEnd()
            ->orderBy('effective_from', 'DESC')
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
            
            $employees[$key]['contributions'] = $contribs;

            //Fetch allowance
            $row = $this->employeebenefitModel
                ->select('employee_id, SUM(amount) as total_amount')
                ->where('employee_id', $value['id'])
                ->groupBy('employee_id')
                ->get()
                ->getRow();

            $employees[$key]['allowance'] = $row->total_amount ?? 0;

            //Fetch Overtime
            $row = $this->otModel
                ->select("SUM(TIMESTAMPDIFF(MINUTE,
                    CONCAT(date_of_ot, ' ', start_time),
                    CONCAT(date_of_ot, ' ', end_time)
                )) as total_minutes")
                ->where('employee_id', $value['id'])
                ->where('status', 'approved')
                ->where('date_of_ot >=', $payroll['from'])
                ->where('date_of_ot <=', $payroll['to'])
                ->get()
                ->getRow();

            
            $ot_hours = ($row->total_minutes ?? 0) / 60;
            $employees[$key]['ot'] = round($employees[$key]['compensation']['rate_per_hr'] * $ot_hours * 1.25,2); //ot rate per hour is 1.25
            
            //Fetch Holiday Pay
             $holidaysWorked = $this->holidayModel
                ->select('holidays.*, payroll_dtr.hrs_worked')
                ->join('payroll_dtr', 'payroll_dtr.date = holidays.date')
                ->where('payroll_dtr.emp_no', $value['bio_id'])
                ->where('payroll_dtr.hrs_worked >', 0)
                ->where('holidays.date >=', $payroll['from'])
                ->where('holidays.date <=', $payroll['to'])
                ->findAll();            
            
            $hourlyRate = $employees[$key]['compensation']['rate_per_hr'];
            $holidayPay = 0;

            foreach ($holidaysWorked as $row) {
                $workedPay = $hourlyRate * ($row['hrs_worked']/60);

                if ($row['type'] === 'regular') {
                    $holidayPay += $workedPay * 1.00;
                }

                if ($row['type'] === 'special') {
                    $holidayPay += $workedPay * 0.30;
                }
            }
            $employees[$key]['holiday'] = round($holidayPay,2);

            $employees[$key]['sss-loan'] = 0;            
     
            
            $employees[$key]['less-2'] = $employees[$key]['advances'] + 
                $employees[$key]['sss-loan'] +                
                (@$contribs['pagibig']['employee_share'] + @$contribs['sss']['employee_share'] + @$contribs['philhealth']['employee_share']);

            $employees[$key]['w-tax'] = calculate_withholding_tax($employees[$key]['less-2']);

            $regular_pay = ($compensation['monthly_pay']/2) - $employees[$key]['leave_in_amt'];
            $employees[$key]['regular_pay'] = round($regular_pay,2);
            $gross_pay = round($regular_pay 
                + $employees[$key]['advances'] 
                + $employees[$key]['leave_in_amt']
                + $employees[$key]['ot']
                + @$employees[$key]['dtr']['total_undertime']
                + $holidayPay
                - $employees[$key]['late']
                - $employees[$key]['dtr']['total_absences_amt'],
                2);
            $employees[$key]['gross_pay'] = $gross_pay;
            




            // $total_regular_pay += $regular_pay;
            // $total_leave += $employees[$key]['leave_in_amt'];            
        }

        // $data['total_regular_pay'] = $total_regular_pay;
        // $data['total_leave'] = $total_leave;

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
        session()->set("dont-save", true);


        return $this->response->setJSON(['status' => 'success','period' => $res,'payroll_id'=>$payroll_id]);
    }

    public function retreive(){       
         
        $payroll = session()->get('payroll');

        $payroll_id = $payroll['id'];        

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
        
        $company_id = session()->get('company')['id'] ?? 0;
        $raw = $this->payrolldtrModel
            ->select('payroll_dtr.*')
            ->where([
                'payroll.company_id'=>$company_id,
                'payroll_dtr.payroll_id'=>$payroll_id])
            ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
            ->findAll();
        
        $dtr = [];

        $company =  $this->companyModel->find(session()->get('company_id'));
        $grace_period = $company['grace_period'];

        $working_hours = [
            'in_am' => $company['in_am'],
            'out_am'=> $company['out_am'],
            'in_pm' => $company['in_pm'],
            'out_pm'=> $company['out_pm']
        ];

        foreach ($raw as $row) {
            $l=sanitizeLogs([
                'am_in' => $row['am_in'],
                'am_out' => $row['am_out'],
                'pm_in' => $row['pm_in'],
                'pm_out' => $row['pm_out']
            ],$grace_period,  $working_hours);

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no']])->findAll()[0];
            $e_name= @$e['last_name'] . ", " . @$e['first_name'];

            $row['employee_name'] = $e_name;
            
            if ((!empty($l['am_in']) && $l['am_in'] !='00:00:00') 
                && (!empty($l['am_out']) && $l['am_out'] !='00:00:00')) 
                    $row['hrs_worked'] = timeDiffMinutes($l['am_in'], $l['am_out']);

            if ((!empty($l['pm_in']) && $l['pm_in'] !='00:00:00') 
                && (!empty($l['pm_out']) && $l['pm_out'] !='00:00:00'))         
                    $row['hrs_worked'] += timeDiffMinutes($l['pm_in'], $l['pm_out']);

            $row['late'] = computeLateMinutes($l['am_in'], $working_hours['in_am'], $grace_period)
                + computeLateMinutes($l['pm_in'], $working_hours['in_pm'], $grace_period);

            // $row['undertime'] = computeTotalUndertimeHours([$l]);

            $row['undertime'] = computeTotalUndertimeMinutes([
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
        // dd(session()->get());

        $company_id = session()->get('company_id') ?? 0;
         
        $result = [];

        $company =  $this->companyModel->find($company_id);
        $grace_period = $company['grace_period'];

        $working_hours = [
            'in_am' => $company['in_am'],
            'out_am'=> $company['out_am'],
            'in_pm' => $company['in_pm'],
            'out_pm'=> $company['out_pm']
        ];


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

                $w_h=[
                    'am_in' => (int) date('H', strtotime($working_hours['in_am'])),
                    'am_out' => (int) date('H', strtotime($working_hours['out_am'])),
                    'pm_in' => (int) date('H', strtotime($working_hours['in_pm'])),
                    'pm_out' => (int) date('H', strtotime($working_hours['out_pm']))
                ];
                

                // AM logs (08:00–12:00)
                // if (($hour >= 8 && $hour <= 12) || $hour < 8) {
                if (($hour >= $w_h['am_in'] && $hour <= $w_h['am_out']) || $hour < $w_h['am_in']) {
                    $employees[$emp]['am_in'] ??= $time;
                    if ($employees[$emp]['am_in'] != $time){
                        $employees[$emp]['am_out'] = $time;
                    }                    
                }

                // PM logs (13:00–17:00)
                if ($hour >= $w_h['pm_in'] && $hour <= $w_h['pm_out']) {
                    $employees[$emp]['pm_in'] ??= $time;
                    if ($employees[$emp]['pm_in'] != $time){
                        $employees[$emp]['pm_out'] = $time;
                    }
                
                }
            }

            foreach ($employees as $emp => $data) {
                $lateSeconds = 0;               
              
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
                    'hrs_worked' => 0, //$hrsWorked,    
                    'late' => 0,
                    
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


        

    }

    public function compute2(){
        $data= (array) $this->request->getJSON()[0];      

        $company =  $this->companyModel->find(session()->get('company_id'));
        $grace_period = $company['grace_period'];

        $working_hours = [
            'in_am' => $company['in_am'],
            'out_am'=> $company['out_am'],
            'in_pm' => $company['in_pm'],
            'out_pm'=> $company['out_pm']
        ];

        $l=sanitizeLogs([
            'am_in' => $data['am_in'],
            'am_out' => $data['am_out'],
            'pm_in' => $data['pm_in'],
            'pm_out' => $data['pm_out']
        ],$grace_period, $working_hours);


        $amHours=0;
        $pmHours=0;
        if ((!empty($l['am_in']) && $l['am_in'] !='00:00:00') 
            && (!empty($l['am_out']) && $l['am_out'] !='00:00:00')) 
                $amHours = timeDiffMinutes($l['am_in'], $l['am_out']);

        if ((!empty($l['pm_in']) && $l['pm_in'] !='00:00:00') 
            && (!empty($l['pm_out']) && $l['pm_out'] !='00:00:00'))         
                $pmHours = timeDiffMinutes($l['pm_in'], $l['pm_out']);
                
        // Hours worked        
        $hoursWorked = round($amHours + $pmHours, 2); //actually in minutes

        // Late (with 5-minute grace)
        $lateHours_am = computeLateMinutes($data['am_in'], 
            session()->get('company')['in_am'], 
            session()->get('company')['grace_period']);
        $lateHours_pm = computeLateMinutes($data['pm_in'], 
            session()->get('company')['in_pm'], 
            session()->get('company')['grace_period']);
        $lateHours = $lateHours_am + $lateHours_pm;      

        $undertime = computeTotalUndertimeMinutes([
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
        $row = $this->caModel
            ->selectSum('amount', 'total_amt')
                ->where('employee_id', $employeeId)
                ->where('status', 'approved')
                ->where('date_issued >=', $startPeriod)
                ->where('date_issued <=', $endPeriod)                
                ->get()
                ->getRow();

                //2026-5-16 <= 2026-5-28
                //2026-5-16 >= 2026-5-14

        return $row->total_amt ?? 0;
    }

    public function getLeavesForPayroll($employeeId, $startPeriod, $endPeriod)
    {
        $row = $this->leaveModel
            ->selectSum('ndays', 'total_days')
                ->where('employee_id', $employeeId)
                ->where('leave_status', 'approved')
                ->where('start_date <=', $endPeriod)   // 2026-05-28
                ->where('end_date >=', $startPeriod)   // 2026-05-14
                ->get()
                ->getRow();

        return $row->total_days ?? 0;
    }

    
}
