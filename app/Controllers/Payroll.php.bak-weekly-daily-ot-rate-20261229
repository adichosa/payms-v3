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
use App\Models\PayrollSummaryModel;
use DateTime;
use DateTimeImmutable;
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

    private function csrfJsonResponse(array $data, int $status = 200)
    {
        $data['csrf_hash'] = csrf_hash();
        return $this->response->setStatusCode($status)->setJSON($data);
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
        $data['title'] = 'Create Payroll';
        $data['page_name'] = 'Payroll';
        return view('payroll/create', $data);
    }
    
    public function delete($id)    {
       $payroll = $this->payrollModel->find((int) $id);
       if (! $payroll || (! isSuperAdmin() && (int) $payroll['company_id'] !== (int) session()->get('company_id'))) {
           return redirect()->to(base_url('/payroll'))->with('error', 'Payroll record not found.');
       }
       if ($payroll && in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
           return redirect()->to(base_url('/payroll'))->with('error', 'Finalized or paid payroll periods cannot be deleted.');
       }
        if (\Config\Database::connect()->table('payroll_retro_adjustments')->where('payroll_id', (int) $id)->countAllResults() > 0) {
            return redirect()->to(base_url('/payroll'))->with('error', 'Remove retro adjustments from this draft payroll before deleting it.');
        }
       $this->payrolldtrModel->where('payroll_id',$id)->delete();      
        $this->payrollModel->delete($id);

        return redirect()->to(base_url('/payroll'))->with('success', 'Payroll deleted successfully');
    } 

    public function edit($id)
    {
        $payroll = $this->payrollModel->find((int) $id);
        if (! $payroll || (! isSuperAdmin() && (int) $payroll['company_id'] !== (int) session()->get('company_id'))) {
            return redirect()->to(base_url('/payroll'))->with('error', 'Payroll record not found.');
        }
        if ($payroll && in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
            return redirect()->to(base_url('payroll/summary/' . (int) $id))->with('error', 'This payroll period is locked.');
        }
        if ($payroll && $payroll['payroll_type'] === '3th month') {
            return redirect()->to(base_url('payroll/summary/' . (int) $id));
        }

        // dd(session()->get());
        $data['title'] = 'Edit DTR';       

        $company_id = (int) $payroll['company_id'];
        $company = $this->companyModel->find($company_id);
        $data['grace_period'] = (int) ($company['grace_period'] ?? 0);
        $data['working_hours'] = [
            'in_am' => $company['in_am'] ?? '',
            'out_am' => $company['out_am'] ?? '',
            'in_pm' => $company['in_pm'] ?? '',
            'out_pm' => $company['out_pm'] ?? '',
        ];

        $raw = $this->payrolldtrModel
        ->select('payroll_dtr.*')
        ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
        ->where([
            'payroll.company_id'=>$company_id,
            'payroll_dtr.payroll_id'=> $id,
            'payroll_dtr.is_absent' => 0])
        ->findAll();
        
        $dtr = [];
        $holidayTypes = [];
        foreach ($this->holidayModel->getHolidaysInRange($payroll['from'], $payroll['to']) as $holiday) {
            $holidayTypes[$holiday['date']] = $holiday['type'];
        }
        foreach ($raw as $row) {

            $row['late'] = round((float) ($row['late'] ?? 0) * $this->holidayLateMultiplier($holidayTypes[$row['date']] ?? null), 2);

            $e=@$this->employeeModel->where(['bio_id'=>$row['emp_no'], 'company_id' => $company_id])->findAll()[0];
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
        helper('tax');
        $data['title'] = 'Payroll Summary';
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $isAdmin = isSuperAdmin();
        $payroll = $this->payrollModel->find((int) $id);

        if (! $payroll || (! $isAdmin && (int) $payroll['company_id'] !== $companyId)) {
            return redirect()->to('/payroll')->with('error', 'Payroll record not found.');
        }

        $payroll['selected_contributions'] = $this->selectedContributionTypes($payroll);
        $payroll['include_contributions'] = $payroll['selected_contributions'] !== [] ? 1 : 0;
        $companyId = (int) $payroll['company_id'];
        $company = $this->companyModel->find($companyId);
        if (! $company) {
            return redirect()->to('/payroll')->with('error', 'Payroll company settings could not be loaded.');
        }

        $data['summary_warning'] = null;
        $payrollType = $payroll['payroll_type'];
        $payFrequency = $payrollType === 'bi-monthly' ? 'semi-monthly' : $payrollType;
        $selectedEmployeeIds = json_decode($payroll['selected_employee_ids'] ?? '[]', true) ?: [];
        $employees = [];

        if ($payrollType === '3th month') {
            $data['is_thirteenth_month'] = true;
            $thirteenthMonth = $this->buildThirteenthMonthSummary($payroll, $company);
            $employees = $thirteenthMonth['employees'];
            $data['summary_warning'] = $thirteenthMonth['warning'];
        } elseif (! in_array($payrollType, ['bi-monthly', 'weekly'], true)) {
            $data['summary_warning'] = 'This payroll frequency does not have a configured pay calculation. No amounts have been calculated.';
        } else {
            $employeesQuery = $this->employeeModel
                ->select('employees.*, employee_compensation.monthly_pay, employee_compensation.pay_frequency, employee_compensation.pay_rate')
                ->join('employee_compensation', 'employee_compensation.employee_id = employees.id')
                ->where('employees.company_id', $companyId)
                ->where('employee_compensation.pay_frequency', $payFrequency)
                ->orderBy('employees.last_name', 'ASC')
                ->orderBy('employees.first_name', 'ASC');
            if ($selectedEmployeeIds !== []) {
                $employeesQuery->whereIn('employees.id', $selectedEmployeeIds);
            }
            $employees = $employeesQuery->findAll();

            if ($employees === []) {
                $data['summary_warning'] = 'No employees with matching compensation records were found for this payroll.';
            }

            $payrollDtrRows = $this->payrolldtrModel->where('payroll_id', (int) $id)->findAll();
            if ($payrollDtrRows === [] && empty($payroll['dtr_generated'])) {
                $employees = [];
                $data['summary_warning'] = 'Attendance has not been generated for this payroll. Generate and review DTR before calculating pay.';
            } else {
                $attendanceByEmployee = [];
                $dtrTotals = [];
                $hasAttendance = static function (array $row): bool {
                    if ((float) ($row['hrs_worked'] ?? 0) > 0) {
                        return true;
                    }
                    foreach (['am_in', 'am_out', 'pm_in', 'pm_out'] as $field) {
                        $time = trim((string) ($row[$field] ?? ''));
                        if ($time !== '' && $time !== '00:00:00' && $time !== '00:00') {
                            return true;
                        }
                    }
                    return false;
                };
                foreach ($payrollDtrRows as $dtrRow) {
                    $bioId = (string) $dtrRow['emp_no'];
                    if ($hasAttendance($dtrRow)) {
                        $attendanceByEmployee[$bioId][$dtrRow['date']] = true;
                    }
                    $dtrTotals[$bioId]['total_late'] = ($dtrTotals[$bioId]['total_late'] ?? 0) + (float) ($dtrRow['late'] ?? 0);
                    $dtrTotals[$bioId]['total_undertime'] = ($dtrTotals[$bioId]['total_undertime'] ?? 0) + (float) ($dtrRow['undertime'] ?? 0);
                    $dtrTotals[$bioId]['total_hrs_worked'] = ($dtrTotals[$bioId]['total_hrs_worked'] ?? 0) + (float) ($dtrRow['hrs_worked'] ?? 0);
                }

                $workdayFrom = (int) ($company['working_day_from'] ?? 1);
                $workdayTo = (int) ($company['working_day_to'] ?? 5);
                if ($workdayFrom < 1 || $workdayFrom > 7 || $workdayTo < 1 || $workdayTo > 7) {
                    $workdayFrom = 1;
                    $workdayTo = 5;
                }
                $isWorkday = static fn (int $day): bool => $workdayFrom <= $workdayTo
                    ? $day >= $workdayFrom && $day <= $workdayTo
                    : $day >= $workdayFrom || $day <= $workdayTo;

                $holidayRows = $this->holidayModel->getHolidaysInRange($payroll['from'], $payroll['to']);
                $holidayMap = array_fill_keys(array_column($holidayRows, 'date'), true);
                $holidayTypes = [];
                foreach ($holidayRows as $holidayRow) $holidayTypes[$holidayRow['date']] = $holidayRow['type'];
                // DTR stores raw late minutes; payroll deductions use holiday weighted minutes.
                foreach ($dtrTotals as &$employeeTotals) $employeeTotals['total_late'] = 0;
                unset($employeeTotals);
                foreach ($payrollDtrRows as $dtrRow) {
                    $bioId = (string) $dtrRow['emp_no'];
                    $dtrTotals[$bioId]['total_late'] = ($dtrTotals[$bioId]['total_late'] ?? 0)
                        + (float) ($dtrRow['late'] ?? 0) * $this->holidayLateMultiplier($holidayTypes[$dtrRow['date']] ?? null);
                }

                $holidayPrecedingDates = [
                    'regular' => [],
                    'special_non_working' => [],
                ];
                foreach ($holidayRows as $holidayRow) {
                    $holidayType = $holidayRow['type'];
                    if (! isset($holidayPrecedingDates[$holidayType])) {
                        continue;
                    }
                    $holidayDate = new DateTime($holidayRow['date']);
                    if (! $isWorkday((int) $holidayDate->format('N'))) {
                        continue;
                    }
                    $previousWorkday = (clone $holidayDate)->modify('-1 day');
                    while (! $isWorkday((int) $previousWorkday->format('N'))) {
                        $previousWorkday->modify('-1 day');
                    }
                    $holidayPrecedingDates[$holidayType][$holidayRow['date']] = $previousWorkday->format('Y-m-d');
                }

                $previousWorkdayDates = array_values(array_unique(array_merge(
                    array_values($holidayPrecedingDates['regular']),
                    array_values($holidayPrecedingDates['special_non_working'])
                )));
                $employeeIds = array_map('intval', array_column($employees, 'id'));
                $bioIds = array_values(array_filter(array_map(
                    static fn ($employee) => trim((string) ($employee['bio_id'] ?? '')),
                    $employees
                )));
                if ($previousWorkdayDates !== [] && $bioIds !== []) {
                    $db = \Config\Database::connect();
                    $previousPayrollRows = $db->table('payroll_dtr AS pd')
                        ->select('pd.emp_no, pd.date, pd.am_in, pd.am_out, pd.pm_in, pd.pm_out, pd.hrs_worked')
                        ->join('payroll AS p', 'p.id = pd.payroll_id')
                        ->where('p.company_id', $companyId)
                        ->whereIn('pd.emp_no', $bioIds)
                        ->whereIn('pd.date', $previousWorkdayDates)
                        ->get()->getResultArray();
                    foreach ($previousPayrollRows as $dtrRow) {
                        if ($hasAttendance($dtrRow)) {
                            $attendanceByEmployee[(string) $dtrRow['emp_no']][$dtrRow['date']] = true;
                        }
                    }

                    $firstPreviousDate = min($previousWorkdayDates);
                    $lastPreviousDate = (new DateTime(max($previousWorkdayDates)))->modify('+1 day')->format('Y-m-d');
                    $uploadedPunches = $db->table('dtr_detail')
                        ->select('dtr_detail.bio_emp_no, DATE(dtr_detail.timestamp) AS attendance_date', false)
                        ->join('dtr', 'dtr.id = dtr_detail.dtr_id')
                        ->where('dtr.company_id', $companyId)
                        ->whereIn('dtr_detail.bio_emp_no', $bioIds)
                        ->where('dtr_detail.timestamp >=', $firstPreviousDate . ' 00:00:00')
                        ->where('dtr_detail.timestamp <', $lastPreviousDate . ' 00:00:00')
                        ->groupBy(['dtr_detail.bio_emp_no', 'attendance_date'])
                        ->get()->getResultArray();
                    $previousWorkdaySet = array_fill_keys($previousWorkdayDates, true);
                    foreach ($uploadedPunches as $punch) {
                        if (isset($previousWorkdaySet[$punch['attendance_date']])) {
                            $attendanceByEmployee[(string) $punch['bio_emp_no']][$punch['attendance_date']] = true;
                        }
                    }
                }

                $holidayWorkedMinutes = [];
                foreach ($payrollDtrRows as $dtrRow) {
                    if (isset($holidayMap[$dtrRow['date']]) && (float) $dtrRow['hrs_worked'] > 0) {
                        $bioId = (string) $dtrRow['emp_no'];
                        $holidayWorkedMinutes[$bioId][$dtrRow['date']] = ($holidayWorkedMinutes[$bioId][$dtrRow['date']] ?? 0)
                            + (float) $dtrRow['hrs_worked'];
                    }
                }
                $leaveTotals = $advanceTotals = $allowanceTotals = $overtimeTotals = [];
                if ($employeeIds !== []) {
                    $leaveRows = $this->leaveModel
                        ->select('employee_id, leave_type, start_date, end_date, ndays')
                        ->whereIn('employee_id', $employeeIds)
                        ->where('leave_status', 'approved')
                        ->whereIn('leave_type', ['sl', 'vl'])
                        ->where('start_date <=', $payroll['to'])
                        ->where('end_date >=', $payroll['from'])
                        ->findAll();

                    $periodLeaveStart = new DateTimeImmutable($payroll['from'] . ' 00:00:00');
                    $periodLeaveEnd = (new DateTimeImmutable($payroll['to'] . ' 00:00:00'))->modify('+1 day');
                    $scheduledWorkMinutes = static function (DateTimeImmutable $intervalStart, DateTimeImmutable $intervalEnd) use ($isWorkday): int {
                        if ($intervalEnd <= $intervalStart) {
                            return 0;
                        }

                        $minutes = 0;
                        $dayStart = $intervalStart->setTime(0, 0);
                        $lastDay = $intervalEnd->setTime(0, 0);
                        for ($day = $dayStart; $day <= $lastDay; $day = $day->modify('+1 day')) {
                            if (! $isWorkday((int) $day->format('N'))) {
                                continue;
                            }
                            foreach ([['08:00', '12:00'], ['13:00', '17:00']] as [$shiftStart, $shiftEnd]) {
                                $shiftStartAt = $day->setTime(...array_map('intval', explode(':', $shiftStart)));
                                $shiftEndAt = $day->setTime(...array_map('intval', explode(':', $shiftEnd)));
                                $overlapStart = $intervalStart > $shiftStartAt ? $intervalStart : $shiftStartAt;
                                $overlapEnd = $intervalEnd < $shiftEndAt ? $intervalEnd : $shiftEndAt;
                                if ($overlapEnd > $overlapStart) {
                                    $minutes += (int) (($overlapEnd->getTimestamp() - $overlapStart->getTimestamp()) / 60);
                                }
                            }
                        }
                        return $minutes;
                    };

                    foreach ($leaveRows as $row) {
                        $leaveStart = new DateTimeImmutable($row['start_date']);
                        $leaveEnd = new DateTimeImmutable($row['end_date']);
                        $requestMinutes = $scheduledWorkMinutes($leaveStart, $leaveEnd);
                        if ($requestMinutes <= 0) {
                            continue;
                        }
                        $overlapStart = $leaveStart > $periodLeaveStart ? $leaveStart : $periodLeaveStart;
                        $overlapEnd = $leaveEnd < $periodLeaveEnd ? $leaveEnd : $periodLeaveEnd;
                        $overlapMinutes = $scheduledWorkMinutes($overlapStart, $overlapEnd);
                        $leaveTotals[(int) $row['employee_id']] = ($leaveTotals[(int) $row['employee_id']] ?? 0)
                            + (float) $row['ndays'] * min(1, $overlapMinutes / $requestMinutes);
                    }

                    $advanceRows = $this->caModel
                        ->select('employee_id, SUM(amount) AS total_amount')
                        ->whereIn('employee_id', $employeeIds)
                        ->where('status', 'approved')
                        ->where('date_issued >=', $payroll['from'])
                        ->where('date_issued <=', $payroll['to'])
                        ->groupBy('employee_id')->findAll();
                    foreach ($advanceRows as $row) $advanceTotals[(int) $row['employee_id']] = (float) $row['total_amount'];

                    $allowanceRows = $this->employeebenefitModel
                        ->select('employee_id, SUM(amount) AS total_amount')
                        ->whereIn('employee_id', $employeeIds)
                        ->groupBy('employee_id')->findAll();
                    foreach ($allowanceRows as $row) $allowanceTotals[(int) $row['employee_id']] = (float) $row['total_amount'];

                    $overtimeRows = $this->otModel
                        ->select("employee_id, SUM(TIMESTAMPDIFF(MINUTE, CONCAT(date_of_ot, ' ', start_time), CONCAT(date_of_ot, ' ', end_time))) AS total_minutes")
                        ->whereIn('employee_id', $employeeIds)
                        ->where('status', 'approved')
                        ->where('date_of_ot >=', $payroll['from'])
                        ->where('date_of_ot <=', $payroll['to'])
                        ->groupBy('employee_id')->findAll();
                    foreach ($overtimeRows as $row) $overtimeTotals[(int) $row['employee_id']] = (float) $row['total_minutes'];
                }

                $sssRows = $this->sssModel
                    ->groupStart()->where('effective_from <=', $payroll['to'])->orWhere('effective_from', null)->groupEnd()
                    ->groupStart()->where('effective_to >=', $payroll['from'])->orWhere('effective_to', null)->groupEnd()
                    ->orderBy('effective_from', 'DESC')->findAll();
                $pagibig = $this->pagibigModel->first() ?? ['employee_share' => 0, 'employer_share' => 0];
                $philhealth = $this->philhealthModel->first() ?? ['employee_share' => 0, 'employer_share' => 0, 'rate' => 0];
                $overrideRows = (new PayrollSummaryModel())->where('payroll_id', (int) $id)->findAll();
                $overrides = [];
                foreach ($overrideRows as $row) $overrides[(int) $row['employee_id']] = $row;
                $loanAllocationsBySummary = [];
                $overrideSummaryIds = array_map(static fn ($row) => (int) $row['id'], $overrideRows);
                if ($overrideSummaryIds !== []) {
                    foreach (\Config\Database::connect()->table('employee_government_loan_allocations')
                        ->whereIn('payroll_summary_id', $overrideSummaryIds)->get()->getResultArray() as $allocation) {
                        $loanAllocationsBySummary[(int) $allocation['payroll_summary_id']][$allocation['loan_type']] = (float) $allocation['amount'];
                    }
                }
                $retroRows = \Config\Database::connect()->table('payroll_retro_adjustments')
                    ->where('payroll_id', (int) $id)
                    ->whereIn('status', ['Approved', 'Paid'])
                    ->orderBy('affected_from', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
                $retroTotals = $retroDetails = [];
                foreach ($retroRows as $retroRow) {
                    $retroEmployeeId = (int) $retroRow['employee_id'];
                    $retroTotals[$retroEmployeeId] = ($retroTotals[$retroEmployeeId] ?? 0) + (float) $retroRow['amount'];
                    $retroDetails[$retroEmployeeId][] = $retroRow;
                }

                $startDate = new DateTime($payroll['from']);
                $endDate = (new DateTime($payroll['to']))->modify('+1 day');
                $periodWorkdays = 0;
                $periodCursor = clone $startDate;
                while ($periodCursor < $endDate) {
                    if ($isWorkday((int) $periodCursor->format('N'))) $periodWorkdays++;
                    $periodCursor->modify('+1 day');
                }
                $taxNeedsReview = false;

                foreach ($employees as $index => $employee) {
                    $employeeId = (int) $employee['id'];
                    $bioId = (string) $employee['bio_id'];
                    $salaryRate = (float) ($employee['monthly_pay'] ?? 0);
                    $isDailyRate = strtolower(trim((string) ($employee['pay_rate'] ?? 'Monthly'))) === 'daily';
                    $monthlyEquivalent = $isDailyRate ? $salaryRate * 313 / 12 : $salaryRate;
                    $dailyRate = $isDailyRate ? $salaryRate : $salaryRate * 12 / 313;
                    $hourlyRate = $dailyRate / 8;
                    $minuteRate = $hourlyRate / 60;
                    $presentDates = $attendanceByEmployee[$bioId] ?? [];
                    $totals = $dtrTotals[$bioId] ?? ['total_late' => 0, 'total_undertime' => 0, 'total_hrs_worked' => 0];
                    $override = $overrides[$employeeId] ?? [];
                    $lateWeightedMinutes = max(0, (float) $totals['total_late']);
                    $lateGraceMinutes = max(0, (int) ($override['late_grace_minutes'] ?? 0));
                    $lateAdjustedMinutes = max(0, $lateWeightedMinutes - $lateGraceMinutes);
                    $absenceDays = 0;
                    $absenceAmount = 0.0;
                    $holidayEntitlementHours = 0;
                    $entitledRegularHolidays = [];
                    foreach ($holidayPrecedingDates['regular'] as $holidayDate => $previousWorkday) {
                        if (isset($presentDates[$previousWorkday])) {
                            $entitledRegularHolidays[$holidayDate] = true;
                            $holidayEntitlementHours += 8;
                        }
                    }
                    $eligibleSpecialNonWorkingHolidays = [];
                    foreach ($holidayPrecedingDates['special_non_working'] as $holidayDate => $previousWorkday) {
                        if (isset($presentDates[$previousWorkday])) {
                            $eligibleSpecialNonWorkingHolidays[$holidayDate] = true;
                        }
                    }
                    $cursor = clone $startDate;
                    while ($cursor < $endDate) {
                        $date = $cursor->format('Y-m-d');
                        $day = (int) $cursor->format('N');
                        $dateType = $holidayTypes[$date] ?? null;
                        $isEntitledUnworkedRegularHoliday = $dateType === 'regular'
                            && isset($entitledRegularHolidays[$date]);
                        if ($isWorkday($day) && ! isset($presentDates[$date])
                            && ($dateType === null || ($dateType === 'regular' && ! $isEntitledUnworkedRegularHoliday))) {
                            $absenceDays++;
                            // Match the payslip detail section, which rounds each absent day before summing.
                            $absenceAmount += round(8 * $hourlyRate, 2);
                        }
                        $cursor->modify('+1 day');
                    }
                    $absenceAmount = round($absenceAmount, 2);

                    $daysWorked = 0;
                    foreach ($presentDates as $attendanceDate => $_present) {
                        if ($attendanceDate >= $payroll['from'] && $attendanceDate <= $payroll['to']) {
                            $daysWorked++;
                        }
                    }
                    $entitledUnworkedRegularHolidayDays = 0;
                    foreach ($entitledRegularHolidays as $holidayDate => $_entitled) {
                        if (! isset($presentDates[$holidayDate])) {
                            $entitledUnworkedRegularHolidayDays++;
                        }
                    }
                    if ($isDailyRate) {
                        // Daily employees are paid for worked dates and qualifying unworked regular holidays.
                        // Unworked dates are not deducted again because they are absent from the paid-day count.
                        $absenceAmount = 0;
                    }

                    $leaveDays = $leaveTotals[$employeeId] ?? 0;
                    $leaveAmount = round($leaveDays * $dailyRate, 2);
                    $caIssuedThisPeriod = round($advanceTotals[$employeeId] ?? 0, 2);
                    $retroAmount = round($retroTotals[$employeeId] ?? 0, 2);
                    $lateAmount = round($lateAdjustedMinutes * $minuteRate, 2);
                    $undertimeAmount = round((float) $totals['total_undertime'] * $minuteRate, 2);
                    $overtimeHours = ($overtimeTotals[$employeeId] ?? 0) / 60;
                    $overtimeAmount = round($hourlyRate * $overtimeHours * 1.25, 2);
                    

                    // Regular holiday work earns an additional 100% on top of base pay.
                    // Keep that premium with regular pay; the Holiday column shows the
                    // eligible special non-working holiday premium at a full-day rate.
                    $regularHolidayWorkPremium = 0.0;
                    $holidayAmount = 0.0;
                    foreach ($holidayTypes as $holidayDate => $holidayType) {
                        $workedMinutes = $holidayWorkedMinutes[$bioId][$holidayDate] ?? 0;
                        if ($holidayType === 'regular') {
                            $regularHolidayWorkPremium += $hourlyRate * ($workedMinutes / 60);
                        } elseif ($holidayType === 'special_non_working'
                            && isset($eligibleSpecialNonWorkingHolidays[$holidayDate])
                            && $workedMinutes > 0) {
                            $holidayAmount += $hourlyRate * 8 * 0.3;
                        }
                    }
                    $holidayAmount = round($holidayAmount, 2);

                    $sss = ['employee_share' => 0, 'employer_share' => 0];
                    foreach ($sssRows as $sssRow) {
                        if ($monthlyEquivalent >= (float) $sssRow['salary_from'] && $monthlyEquivalent <= (float) $sssRow['salary_to']) {
                            $sss = $sssRow;
                            break;
                        }
                    }
                    $philhealthBase = $monthlyEquivalent * ((float) ($philhealth['rate'] ?? 0) / 100);
                    $contributions = [
                        'sss' => $sss,
                        'pagibig' => $pagibig,
                        'philhealth' => [
                            'employee_share' => $philhealthBase * ((float) ($philhealth['employee_share'] ?? 0) / 100),
                            'employer_share' => $philhealthBase * ((float) ($philhealth['employer_share'] ?? 0) / 100),
                        ],
                    ];
                    foreach ($contributions as $type => &$contribution) {
                        if (! in_array($type, $payroll['selected_contributions'], true)) {
                            $contribution['employee_share'] = 0;
                            $contribution['employer_share'] = 0;
                        }
                    }
                    unset($contribution);

                    $caBalance = $this->caBalanceForPayroll($employeeId, $payroll);
                    $advance = array_key_exists('ca_payment', $override)
                        ? max(0, (float) $override['ca_payment'])
                        : 0;
                    if ($payrollType === '3th month') $advance = 0;
                    $advance = round($advance, 2);
                    foreach ($payroll['selected_contributions'] as $type) {
                        foreach (['employee', 'employer'] as $share) {
                            $key = $type . '_' . $share;
                            if (array_key_exists($key, $override)) $contributions[$type][$share . '_share'] = (float) $override[$key];
                        }
                    }

                    // Weekly tax remains a reviewed manual entry. Semi-monthly tax is
                    // calculated from the BIR table after taxable compensation is known.
                    $withholdingTax = isset($override['withholding_tax']) ? (float) $override['withholding_tax'] : 0;
                    if ($payrollType === 'weekly' && ! isset($override['withholding_tax'])) $taxNeedsReview = true;
                    $hdmfLoan = (float) ($override['hdmf_loan'] ?? 0);
                    $sssLoan = (float) ($override['sss_loan'] ?? 0);
                    $employeeContribution = (float) $contributions['pagibig']['employee_share']
                        + (float) $contributions['sss']['employee_share']
                        + (float) $contributions['philhealth']['employee_share'];
                    $totalDeductions = $advance + $employeeContribution + $hdmfLoan + $sssLoan + $withholdingTax;
                    if ($isDailyRate) {
                        $basePay = $dailyRate * ($daysWorked + $entitledUnworkedRegularHolidayDays);
                        $regularPay = round($basePay + $regularHolidayWorkPremium, 2);
                    } else {
                        $basePay = $payrollType === 'weekly'
                            ? $dailyRate * $periodWorkdays
                            : $salaryRate / 2;
                        $regularPay = round($basePay - $leaveAmount + $regularHolidayWorkPremium, 2);
                    }
                    $earnedRegularPay = ($isDailyRate
                        ? ($daysWorked + $entitledUnworkedRegularHolidayDays) === 0
                        : $presentDates === [])
                        ? 0
                        : max(0, $regularPay - $absenceAmount);
                    $allowance = $allowanceTotals[$employeeId] ?? 0;
                    // $grossPay = round($earnedRegularPay + $leaveAmount + $allowance + $overtimeAmount + $holidayAmount + $retroAmount
                    //     - $lateAmount - $undertimeAmount, 2);

                        $grossPay = $earnedRegularPay + $leaveAmount + $allowance + $overtimeAmount + $holidayAmount + $retroAmount - $lateAmount - $undertimeAmount;

                    if ($payrollType === 'bi-monthly') {
                        // CA repayments are deductions, not taxable compensation.
                        $taxableCompensation = max(0, $grossPay - $employeeContribution);
                        $withholdingTax = calculate_ph_semi_monthly_withholding_tax($taxableCompensation);
                        $totalDeductions = $advance + $employeeContribution + $hdmfLoan + $sssLoan + $withholdingTax;
                    }

                    $employees[$index]['compensation'] = [
                        'monthly_pay' => $salaryRate,
                        'pay_rate' => $isDailyRate ? 'Daily' : 'Monthly',
                        'monthly_equivalent' => $monthlyEquivalent,
                        'rate_per_day' => $dailyRate,
                        'rate_per_hr' => $hourlyRate,
                        'rate_per_min' => $minuteRate,
                    ];
                    $employees[$index]['dtr'] = $totals + [
                        'total_late_weighted' => $lateWeightedMinutes,
                        'total_late_grace' => min($lateWeightedMinutes, $lateGraceMinutes),
                        'total_late_adjusted' => $lateAdjustedMinutes,
                        'total_absences' => $absenceDays * 8 * 60,
                        'total_absences_amt' => $absenceAmount,
                        'total_holiday_mins' => $holidayEntitlementHours * 60,
                    ];
                    $employees[$index]['late'] = $lateAmount;
                    $employees[$index]['late_weighted_minutes'] = $lateWeightedMinutes;
                    $employees[$index]['late_grace_minutes'] = $lateGraceMinutes;
                    $employees[$index]['late_grace_reason'] = (string) ($override['late_grace_reason'] ?? '');
                    $employees[$index]['late_adjusted_minutes'] = $lateAdjustedMinutes;
                    $employees[$index]['late_minute_rate'] = $minuteRate;
                    $employees[$index]['undertime_amount'] = $undertimeAmount;
                    $employees[$index]['leave_in_days'] = $leaveDays;
                    $employees[$index]['leave_in_amt'] = $leaveAmount;
                    $employees[$index]['pay_rate'] = $isDailyRate ? 'Daily' : 'Monthly';
                    $employees[$index]['days_worked'] = $daysWorked;
                    $employees[$index]['daily_paid_holidays'] = $entitledUnworkedRegularHolidayDays;
                    $employees[$index]['advances'] = $advance;
                    $employees[$index]['ca_issued_this_period'] = $caIssuedThisPeriod;
                    $employees[$index]['ca_balance_opening'] = $caBalance['opening'];
                    $employees[$index]['ca_balance_before_payment'] = $caBalance['available'];
                    $employees[$index]['retro'] = $retroAmount;
                    $employees[$index]['retro_details'] = $retroDetails[$employeeId] ?? [];
                    $employees[$index]['contributions'] = $contributions;
                    $employees[$index]['allowance'] = $allowance;
                    $employees[$index]['ot'] = $overtimeAmount;
                    $employees[$index]['holiday'] = $holidayAmount;
                    $employees[$index]['hdmf-loan'] = $hdmfLoan;
                    $employees[$index]['sss-loan'] = $sssLoan;
                    $loanBreakdown = array_merge([
                        'hdmf_multi_purpose' => 0,
                        'hdmf_calamity' => 0,
                        'hdmf_safe' => 0,
                        'sss_calamity' => 0,
                        'sss_salary' => 0,
                        'sss_emergency' => 0,
                    ], $loanAllocationsBySummary[(int) ($override['id'] ?? 0)] ?? []);
                    $hdmfAllocated = (float) $loanBreakdown['hdmf_multi_purpose'] + (float) $loanBreakdown['hdmf_calamity'] + (float) $loanBreakdown['hdmf_safe'];
                    $sssAllocated = (float) $loanBreakdown['sss_calamity'] + (float) $loanBreakdown['sss_salary'] + (float) $loanBreakdown['sss_emergency'];
                    $loanBreakdown['hdmf_multi_purpose'] += max(0, $hdmfLoan - $hdmfAllocated);
                    $loanBreakdown['sss_salary'] += max(0, $sssLoan - $sssAllocated);
                    $employees[$index]['loan_breakdown'] = $loanBreakdown;
                    $employees[$index]['w-tax'] = $withholdingTax;
                    $employees[$index]['less-2'] = $totalDeductions;
                    $employees[$index]['regular_pay'] = $regularPay;
                    $employees[$index]['gross_pay'] = $grossPay;
                    $employees[$index]['net-pay'] = round($grossPay - $totalDeductions, 2);
                }

                if ($taxNeedsReview) {
                    $data['summary_warning'] = 'Weekly withholding tax is not calculated automatically. Enter the approved tax amount for each employee and save before finalizing.';
                }
            }
        }

        $data['employees'] = $employees;
        $data['payroll'] = $payroll;
        $data['payroll_status'] = $payroll['status'] ?? 'Draft';
        $data['company'] = $company;
        $data['payroll_id'] = (int) $id;
        $data['page_name'] = 'Payroll';
        return view('payroll/summary', $data);
    }

    public function updateStatus($id)
    {
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $isAdmin = isSuperAdmin();
        $payroll = $this->payrollModel->find((int) $id);
        if (! $payroll || (! $isAdmin && (int) $payroll['company_id'] !== $companyId)) {
            return redirect()->to('/payroll')->with('error', 'Payroll record not found.');
        }

        $current = $payroll['status'] ?? 'Draft';
        $nextStatuses = ['Draft' => 'Reviewed', 'Reviewed' => 'Finalized', 'Finalized' => 'Paid'];
        $requested = (string) $this->request->getPost('status');
        if (! isset($nextStatuses[$current]) || $nextStatuses[$current] !== $requested) {
            return redirect()->to('/payroll/summary/' . (int) $id)->with('error', 'That payroll status change is not allowed.');
        }
        if (! $this->payrollModel->update((int) $id, ['status' => $requested])) {
            return redirect()->to('/payroll/summary/' . (int) $id)->with('error', 'Payroll status could not be updated.');
        }
        if ($requested === 'Paid') {
            \Config\Database::connect()->table('payroll_retro_adjustments')
                ->where('payroll_id', (int) $id)->where('status', 'Approved')
                ->update(['status' => 'Paid', 'paid_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        }
        return redirect()->to('/payroll/summary/' . (int) $id)->with('success', 'Payroll status updated to ' . $requested . '.');
    }

    private function buildThirteenthMonthSummary(array $payroll, array $company): array
    {
        $year = (int) (new DateTime($payroll['from']))->format('Y');
        $yearStart = new DateTime(sprintf('%04d-01-01', $year));
        $yearEnd = new DateTime(sprintf('%04d-12-31', $year));
        $workdayFrom = (int) ($company['working_day_from'] ?? 1);
        $workdayTo = (int) ($company['working_day_to'] ?? 5);
        $isWorkday = static fn (int $day): bool => $workdayFrom <= $workdayTo
            ? $day >= $workdayFrom && $day <= $workdayTo
            : $day >= $workdayFrom || $day <= $workdayTo;

        $employeeRows = $this->employeeModel
            ->select('employees.*, employee_compensation.monthly_pay, employee_employment_details.status AS employment_status, employee_employment_details.date_hired')
            ->join('employee_compensation', 'employee_compensation.employee_id = employees.id', 'LEFT')
            ->join('employee_employment_details', 'employee_employment_details.employee_id = employees.id', 'LEFT')
            ->where('employees.company_id', (int) $payroll['company_id'])
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC')
            ->findAll();

        $earningRows = \Config\Database::connect()->table('payroll_summary AS ps')
            ->select('ps.employee_id, ps.basic_salary_earned, p.from AS period_from, p.to AS period_to')
            ->join('payroll AS p', 'p.id = ps.payroll_id')
            ->where('p.company_id', (int) $payroll['company_id'])
            ->whereIn('p.payroll_type', ['weekly', 'bi-monthly'])
            ->where('p.from <=', $yearEnd->format('Y-m-d'))
            ->where('p.to >=', $yearStart->format('Y-m-d'))
            ->where('ps.basic_salary_earned IS NOT NULL', null, false)
            ->get()
            ->getResultArray();

        $earningsByEmployee = [];
        foreach ($earningRows as $earningRow) {
            $employeeId = (int) $earningRow['employee_id'];
            $periodStart = new DateTime($earningRow['period_from']);
            $periodEnd = new DateTime($earningRow['period_to']);
            $totalWorkdays = 0;
            $yearWorkdays = 0;
            $cursor = clone $periodStart;
            while ($cursor <= $periodEnd) {
                if ($isWorkday((int) $cursor->format('N'))) {
                    $totalWorkdays++;
                    if ($cursor >= $yearStart && $cursor <= $yearEnd) {
                        $yearWorkdays++;
                        $date = $cursor->format('Y-m-d');
                        $earningsByEmployee[$employeeId]['covered_dates'][$date] = true;
                    }
                }
                $cursor->modify('+1 day');
            }
            if ($totalWorkdays === 0 || $yearWorkdays === 0) {
                continue;
            }

            // If a pay period crosses New Year, allocate its basic earnings by scheduled workdays in each year.
            $earningsByEmployee[$employeeId]['basic_salary'] = ($earningsByEmployee[$employeeId]['basic_salary'] ?? 0)
                + ((float) $earningRow['basic_salary_earned'] * $yearWorkdays / $totalWorkdays);
        }

        if ($employeeRows === []) {
            return ['employees' => [], 'warning' => 'No employees were found for this company.'];
        }
        if ($earningRows === []) {
            return [
                'employees' => [],
                'warning' => 'No employees have saved basic salary entries for ' . $year . '.',
            ];
        }

        $overrideRows = (new PayrollSummaryModel())->where('payroll_id', (int) $payroll['id'])->findAll();
        $overrides = [];
        foreach ($overrideRows as $row) {
            $overrides[(int) $row['employee_id']] = $row;
        }

        $employees = [];
        $taxNeedsReview = false;
        foreach ($employeeRows as $employee) {
            $employeeId = (int) $employee['id'];
            $earning = $earningsByEmployee[$employeeId] ?? null;
            if ($earning === null) {
                continue;
            }

            $coveredDates = array_keys($earning['covered_dates'] ?? []);
            sort($coveredDates);
            if ($coveredDates === []) {
                continue;
            }
            $serviceStart = new DateTime($coveredDates[0]);
            $serviceEnd = new DateTime($coveredDates[count($coveredDates) - 1]);
            if (! empty($employee['date_hired']) && $employee['date_hired'] !== '0000-00-00') {
                $hireDate = new DateTime($employee['date_hired']);
                if ($hireDate > $serviceStart) {
                    $serviceStart = $hireDate;
                }
            }

            $targetMonth = (int) $serviceStart->format('n') + 1;
            $targetYear = (int) $serviceStart->format('Y');
            if ($targetMonth > 12) {
                $targetMonth = 1;
                $targetYear++;
            }
            $targetMonthStart = new DateTime(sprintf('%04d-%02d-01', $targetYear, $targetMonth));
            $anniversaryDay = min((int) $serviceStart->format('j'), (int) $targetMonthStart->format('t'));
            $oneMonthAnniversary = new DateTime(sprintf('%04d-%02d-%02d', $targetYear, $targetMonth, $anniversaryDay));
            if ($serviceEnd < $oneMonthAnniversary) {
                continue;
            }

            $basicSalaryEarned = round((float) $earning['basic_salary'], 2);
            $thirteenthMonthPay = round($basicSalaryEarned / 12, 2);
            $override = $overrides[$employeeId] ?? [];
            $hdmfLoan = (float) ($override['hdmf_loan'] ?? 0);
            $sssLoan = (float) ($override['sss_loan'] ?? 0);
            $withholdingTax = (float) ($override['withholding_tax'] ?? 0);
            if (! array_key_exists('withholding_tax', $override)) {
                $taxNeedsReview = true;
            }
            $totalDeductions = $hdmfLoan + $sssLoan + $withholdingTax;
            $netPay = round($thirteenthMonthPay - $totalDeductions, 2);

            $employees[] = array_merge($employee, [
                'basic_salary_earned' => $basicSalaryEarned,
                'regular_pay' => $basicSalaryEarned,
                'allowance' => 0,
                'leave_in_amt' => 0,
                'ot' => 0,
                'holiday' => 0,
                'late' => 0,
                'undertime_amount' => 0,
                'dtr' => ['total_absences_amt' => 0],
                'gross_pay' => $thirteenthMonthPay,
                'advances' => 0,
                'contributions' => [
                    'pagibig' => ['employee_share' => 0, 'employer_share' => 0],
                    'sss' => ['employee_share' => 0, 'employer_share' => 0],
                    'philhealth' => ['employee_share' => 0, 'employer_share' => 0],
                ],
                'hdmf-loan' => $hdmfLoan,
                'sss-loan' => $sssLoan,
                'w-tax' => $withholdingTax,
                'less-2' => $totalDeductions,
                'net-pay' => $netPay,
            ]);
        }

        $warnings = [];
        if ($taxNeedsReview) {
            $warnings[] = 'Withholding tax is not estimated automatically. Enter the approved amount for each employee and save before finalizing.';
        }
        if ($employees === [] && $warnings === []) {
            $warnings[] = 'No employees have saved basic salary entries for ' . $year . '.';
        }

        return ['employees' => $employees, 'warning' => implode(' ', $warnings) ?: null];
    }

    public function payslip($id, $employeeId)
    {
        $input = $this->request->getJSON(true);
        if (! is_array($input)) {
            return $this->csrfJsonResponse(['message' => 'Payslip data is invalid.'], 400);
        }
        $input['employee_id'] = (int) $employeeId;
        return $this->generatePayslipsPdf((int) $id, [$input], 'payslip-' . (int) $employeeId . '.pdf');
    }

    public function payslips($id)
    {
        $requestData = $this->request->getJSON(true);
        if (! is_array($requestData) || ! isset($requestData['payslips']) || ! is_array($requestData['payslips']) || $requestData['payslips'] === []) {
            return $this->csrfJsonResponse(['message' => 'No employee payslips were provided.'], 400);
        }
        return $this->generatePayslipsPdf((int) $id, $requestData['payslips'], 'payslips-' . (int) $id . '.pdf', true);
    }

    public function governmentLoans()
    {
        if (! hasPageAccess('Payroll', 'read')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to payroll loan records.');
        }

        $companyId = (int) session()->get('company_id');
        $employeeBuilder = $this->employeeModel->orderBy('last_name', 'ASC')->orderBy('first_name', 'ASC');
        if (! isSuperAdmin()) {
            $employeeBuilder->where('company_id', $companyId);
        }
        $employees = $employeeBuilder->findAll();
        $employeeIds = array_map(static fn ($employee) => (int) $employee['id'], $employees);
        $accounts = [];
        $history = [];
        $allocations = [];
        $caIssuedByEmployee = [];
        if ($employeeIds !== []) {
            $db = \Config\Database::connect();
            foreach ($db->table('employee_government_loans')->whereIn('employee_id', $employeeIds)->get()->getResultArray() as $account) {
                $accounts[(int) $account['employee_id']][$account['loan_type']] = $account;
            }
            $history = $db->table('payroll_summary ps')
                ->select('ps.id AS summary_id, ps.employee_id, ps.hdmf_loan, ps.sss_loan, p.id AS payroll_id, p.from, p.to, p.payroll_type, e.first_name, e.last_name')
                ->join('payroll p', 'p.id = ps.payroll_id')
                ->join('employees e', 'e.id = ps.employee_id')
                ->whereIn('ps.employee_id', $employeeIds)
                ->groupStart()->where('ps.hdmf_loan !=', 0)->orWhere('ps.sss_loan !=', 0)->groupEnd()
                ->orderBy('p.to', 'ASC')->orderBy('p.id', 'ASC')->get()->getResultArray();
            $summaryIds = array_map(static fn ($row) => (int) $row['summary_id'], $history);
            if ($summaryIds !== []) {
                foreach ($db->table('employee_government_loan_allocations')->whereIn('payroll_summary_id', $summaryIds)->get()->getResultArray() as $allocation) {
                    $allocations[(int) $allocation['payroll_summary_id']][$allocation['loan_type']] = (float) $allocation['amount'];
                }
            }
            foreach ($db->table('ca')
                ->select('employee_id, SUM(amount) AS total_issued')
                ->whereIn('employee_id', $employeeIds)
                ->where('status', 'approved')
                ->groupBy('employee_id')->get()->getResultArray() as $caRow) {
                $caIssuedByEmployee[(int) $caRow['employee_id']] = (float) $caRow['total_issued'];
            }
        }

        return view('payroll/government_loans', [
            'title' => 'HDMF / SSS Loan Balances', 'page_name' => 'Government Loans',
            'employees' => $employees, 'accounts' => $accounts, 'history' => $history, 'allocations' => $allocations,
            'ca_issued_by_employee' => $caIssuedByEmployee,
        ]);
    }

    public function saveGovernmentLoans()
    {
        if (! hasPageAccess('Payroll', 'write')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to update payroll loan records.');
        }
        $entries = $this->request->getPost('loans');
        if (! is_array($entries)) {
            return redirect()->to(base_url('payroll/loans'))->with('error', 'Loan balances were not submitted.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            foreach ($entries as $employeeId => $types) {
                $employeeId = (int) $employeeId;
                if (! employeeIsInCurrentCompany($employeeId) || ! is_array($types)) {
                    throw new \InvalidArgumentException('An employee is outside your company.');
                }
                foreach (['hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe', 'sss_calamity', 'sss_salary', 'sss_emergency'] as $type) {
                    $entry = $types[$type] ?? null;
                    if (! is_array($entry)) continue;
                    $raw = trim((string) ($entry['balance'] ?? '0'));
                    $effectiveDate = trim((string) ($entry['effective_date'] ?? ''));
                    if (! preg_match('/^\d+(?:\.\d{1,2})?$/', $raw)
                        || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveDate)) {
                        throw new \InvalidArgumentException('Enter a valid balance and effective date.');
                    }
                    $existing = $db->table('employee_government_loans')
                        ->where(['employee_id' => $employeeId, 'loan_type' => $type])->get()->getRowArray();
                    $values = ['opening_balance' => round((float) $raw, 2), 'effective_date' => $effectiveDate, 'updated_at' => date('Y-m-d H:i:s')];
                    if ($existing) {
                        $db->table('employee_government_loans')->where('id', $existing['id'])->update($values);
                    } else {
                        $db->table('employee_government_loans')->insert($values + [
                            'employee_id' => $employeeId, 'loan_type' => $type, 'created_at' => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }
            if ($db->transStatus() === false) throw new \RuntimeException('Database update failed.');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            return redirect()->to(base_url('payroll/loans'))->with('error', $exception instanceof \InvalidArgumentException ? $exception->getMessage() : 'Loan balances could not be saved.');
        }

        return redirect()->to(base_url('payroll/loans'))->with('success', 'Government loan opening balances saved.');
    }

    public function retroAdjustments()
    {
        if (! hasPageAccess('Payroll', 'read')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to payroll retro adjustments.');
        }

        $companyId = (int) session()->get('company_id');
        $employeeBuilder = $this->employeeModel->orderBy('last_name', 'ASC')->orderBy('first_name', 'ASC');
        $payrollBuilder = $this->payrollModel
            ->whereIn('payroll_type', ['weekly', 'bi-monthly'])
            ->where('status', 'Draft')
            ->orderBy('from', 'DESC');
        if (! isSuperAdmin()) {
            $employeeBuilder->where('company_id', $companyId);
            $payrollBuilder->where('company_id', $companyId);
        }
        $db = \Config\Database::connect();
        $historyBuilder = $db->table('payroll_retro_adjustments ra')
            ->select('ra.*, e.first_name, e.last_name, e.employee_no, p.from AS payroll_from, p.to AS payroll_to, p.status AS payroll_status')
            ->join('employees e', 'e.id = ra.employee_id')
            ->join('payroll p', 'p.id = ra.payroll_id')
            ->orderBy('ra.created_at', 'DESC')->orderBy('ra.id', 'DESC');
        if (! isSuperAdmin()) $historyBuilder->where('ra.company_id', $companyId);

        return view('payroll/retro', [
            'title' => 'Retro Earnings', 'page_name' => 'Retro Earnings',
            'employees' => $employeeBuilder->findAll(),
            'payrolls' => $payrollBuilder->findAll(),
            'adjustments' => $historyBuilder->get()->getResultArray(),
        ]);
    }

    public function saveRetroAdjustment()
    {
        if (! hasPageAccess('Payroll', 'write')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to add retro adjustments.');
        }
        $employeeId = (int) $this->request->getPost('employee_id');
        $payrollId = (int) $this->request->getPost('payroll_id');
        $affectedFrom = trim((string) $this->request->getPost('affected_from'));
        $affectedTo = trim((string) $this->request->getPost('affected_to'));
        $reason = trim((string) $this->request->getPost('reason'));
        $amountInput = trim((string) $this->request->getPost('amount'));
        $fromDate = \DateTime::createFromFormat('!Y-m-d', $affectedFrom);
        $toDate = \DateTime::createFromFormat('!Y-m-d', $affectedTo);
        if ($employeeId <= 0 || $payrollId <= 0
            || ! $fromDate || $fromDate->format('Y-m-d') !== $affectedFrom
            || ! $toDate || $toDate->format('Y-m-d') !== $affectedTo
            || $fromDate > $toDate || $reason === '' || (function_exists('mb_strlen') ? mb_strlen($reason) : strlen($reason)) > 255
            || ! preg_match('/^\d+(?:\.\d{1,2})?$/', $amountInput) || (float) $amountInput <= 0) {
            return redirect()->to(base_url('payroll/retro'))->with('error', 'Enter an employee, payroll period, affected date range, reason, and positive amount.');
        }

        $payroll = $this->payrollModel->find($payrollId);
        $employee = $this->employeeModel
            ->where('id', $employeeId)
            ->where('company_id', (int) ($payroll['company_id'] ?? 0))
            ->first();
        if (! $payroll || ! in_array($payroll['payroll_type'], ['weekly', 'bi-monthly'], true)
            || ($payroll['status'] ?? 'Draft') !== 'Draft'
            || (! isSuperAdmin() && (int) $payroll['company_id'] !== (int) session()->get('company_id'))
            || ! $employee) {
            return redirect()->to(base_url('payroll/retro'))->with('error', 'Choose an employee and open draft payroll period in your company.');
        }
        $selectedEmployeeIds = json_decode($payroll['selected_employee_ids'] ?? '[]', true) ?: [];
        if ($selectedEmployeeIds !== [] && ! in_array($employeeId, array_map('intval', $selectedEmployeeIds), true)) {
            return redirect()->to(base_url('payroll/retro'))->with('error', 'This employee is not included in the selected payroll period.');
        }

        $now = date('Y-m-d H:i:s');
        $inserted = \Config\Database::connect()->table('payroll_retro_adjustments')->insert([
            'company_id' => (int) $payroll['company_id'],
            'employee_id' => $employeeId,
            'payroll_id' => $payrollId,
            'affected_from' => $affectedFrom,
            'affected_to' => $affectedTo,
            'reason' => $reason,
            'amount' => round((float) $amountInput, 2),
            'status' => 'Draft',
            'created_by' => (int) session()->get('user_id'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        if (! $inserted) return redirect()->to(base_url('payroll/retro'))->with('error', 'Retro adjustment could not be saved.');

        return redirect()->to(base_url('payroll/retro'))->with('success', 'Retro adjustment saved as Draft. Approve it to include it in the selected payroll.');
    }

    public function approveRetroAdjustment($id)
    {
        if (! hasPageAccess('Payroll', 'write')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to approve retro adjustments.');
        }
        $db = \Config\Database::connect();
        $adjustment = $db->table('payroll_retro_adjustments')->where('id', (int) $id)->get()->getRowArray();
        $payroll = $adjustment ? $this->payrollModel->find((int) $adjustment['payroll_id']) : null;
        if (! $adjustment || ! $payroll
            || (! isSuperAdmin() && (int) $adjustment['company_id'] !== (int) session()->get('company_id'))
            || $adjustment['status'] !== 'Draft' || ($payroll['status'] ?? 'Draft') !== 'Draft') {
            return redirect()->to(base_url('payroll/retro'))->with('error', 'Only a draft adjustment attached to a draft payroll can be approved.');
        }
        $db->table('payroll_retro_adjustments')->where('id', (int) $id)->update([
            'status' => 'Approved', 'approved_by' => (int) session()->get('user_id'),
            'approved_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(base_url('payroll/retro'))->with('success', 'Retro adjustment approved and included in its payroll period.');
    }

    public function deleteRetroAdjustment($id)
    {
        if (! hasPageAccess('Payroll', 'write')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to delete retro adjustments.');
        }
        $db = \Config\Database::connect();
        $adjustment = $db->table('payroll_retro_adjustments')->where('id', (int) $id)->get()->getRowArray();
        $payroll = $adjustment ? $this->payrollModel->find((int) $adjustment['payroll_id']) : null;
        if (! $adjustment || ! $payroll
            || (! isSuperAdmin() && (int) $adjustment['company_id'] !== (int) session()->get('company_id'))
            || ! in_array($adjustment['status'], ['Draft', 'Approved'], true)
            || ($payroll['status'] ?? 'Draft') !== 'Draft') {
            return redirect()->to(base_url('payroll/retro'))->with('error', 'Only an adjustment attached to a draft payroll can be removed.');
        }
        $db->table('payroll_retro_adjustments')->where('id', (int) $id)->delete();
        return redirect()->to(base_url('payroll/retro'))->with('success', 'Retro adjustment removed.');
    }

    private function savedLoanBalance(int $employeeId, string $type, array $payroll, float $currentPayment): array
    {
        $db = \Config\Database::connect();
        $loanTypes = $type === 'hdmf'
            ? ['hdmf', 'hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe']
            : ['sss', 'sss_calamity', 'sss_salary', 'sss_emergency'];
        $openingBalance = 0.0;
        foreach ($db->table('employee_government_loans')->where('employee_id', $employeeId)->whereIn('loan_type', $loanTypes)->get()->getResultArray() as $account) {
            $openingBalance += (float) $account['opening_balance'];
        }
        $currentPayment = abs($currentPayment);
        $field = $type === 'hdmf' ? 'hdmf_loan' : 'sss_loan';
        $current = $db->table('payroll_summary ps')
            ->select("ps.{$field} AS payment, p.id AS payroll_id, p.to AS period_end")
            ->join('payroll p', 'p.id = ps.payroll_id')
            ->where('ps.employee_id', $employeeId)
            ->groupStart()->where('p.to <', $payroll['to'])->orGroupStart()->where('p.to', $payroll['to'])->where('p.id <=', (int) $payroll['id'])->groupEnd()->groupEnd();
        $payments = $current->orderBy('p.to', 'ASC')->orderBy('p.id', 'ASC')->get()->getResultArray();
        $priorPayments = 0.0;
        foreach ($payments as $payment) {
            if ((int) $payment['payroll_id'] !== (int) $payroll['id']) {
                $priorPayments += abs((float) $payment['payment']);
            }
        }
        $balanceAtStart = max(0, round($openingBalance - $priorPayments, 2));
        return [
            'opening' => $balanceAtStart,
            'balance' => max(0, round($balanceAtStart - $currentPayment, 2)),
            'payment' => $currentPayment,
        ];
    }

    private function savedLoanCategoryBalances(int $employeeId, array $payroll, array $currentPayments): array
    {
        $db = \Config\Database::connect();
        $categories = [
            'hdmf_multi_purpose' => ['agency' => 'hdmf', 'default' => true],
            'hdmf_calamity' => ['agency' => 'hdmf', 'default' => false],
            'hdmf_safe' => ['agency' => 'hdmf', 'default' => false],
            'sss_calamity' => ['agency' => 'sss', 'default' => false],
            'sss_salary' => ['agency' => 'sss', 'default' => true],
            'sss_emergency' => ['agency' => 'sss', 'default' => false],
        ];
        $openingBalances = array_fill_keys(array_keys($categories), 0.0);
        foreach ($db->table('employee_government_loans')
            ->where('employee_id', $employeeId)->whereIn('loan_type', array_keys($categories))
            ->get()->getResultArray() as $account) {
            $openingBalances[$account['loan_type']] = (float) $account['opening_balance'];
        }

        $summaryRows = $db->table('payroll_summary ps')
            ->select('ps.id AS summary_id, ps.hdmf_loan, ps.sss_loan, p.id AS payroll_id, p.to AS period_end')
            ->join('payroll p', 'p.id = ps.payroll_id')
            ->where('ps.employee_id', $employeeId)
            ->groupStart()->where('p.to <', $payroll['to'])
                ->orGroupStart()->where('p.to', $payroll['to'])->where('p.id <=', (int) $payroll['id'])->groupEnd()
            ->groupEnd()
            ->orderBy('p.to', 'ASC')->orderBy('p.id', 'ASC')->get()->getResultArray();
        $summaryIds = array_map(static fn ($row) => (int) $row['summary_id'], $summaryRows);
        $allocationsBySummary = [];
        if ($summaryIds !== []) {
            foreach ($db->table('employee_government_loan_allocations')
                ->whereIn('payroll_summary_id', $summaryIds)->get()->getResultArray() as $allocation) {
                $allocationsBySummary[(int) $allocation['payroll_summary_id']][$allocation['loan_type']] = (float) $allocation['amount'];
            }
        }

        $priorPayments = array_fill_keys(array_keys($categories), 0.0);
        foreach ($summaryRows as $summary) {
            if ((int) $summary['payroll_id'] === (int) $payroll['id']) continue;
            $summaryId = (int) $summary['summary_id'];
            if (isset($allocationsBySummary[$summaryId])) {
                foreach ($allocationsBySummary[$summaryId] as $loanType => $amount) {
                    if (array_key_exists($loanType, $priorPayments)) $priorPayments[$loanType] += (float) $amount;
                }
                continue;
            }
            $priorPayments['hdmf_multi_purpose'] += abs((float) $summary['hdmf_loan']);
            $priorPayments['sss_salary'] += abs((float) $summary['sss_loan']);
        }

        $balances = [];
        foreach ($categories as $loanType => $config) {
            $opening = max(0, round($openingBalances[$loanType] - $priorPayments[$loanType], 2));
            $payment = max(0, round((float) ($currentPayments[$loanType] ?? 0), 2));
            $balances[$loanType] = [
                'opening' => $opening,
                'payment' => $payment,
                'balance' => max(0, round($opening - $payment, 2)),
            ];
        }
        return $balances;
    }

    private function caBalanceForPayroll(int $employeeId, array $payroll): array
    {
        $db = \Config\Database::connect();
        $issuedThroughPeriod = (float) ($db->table('ca')
            ->selectSum('amount', 'total_issued')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('date_issued <=', $payroll['to'])
            ->get()->getRowArray()['total_issued'] ?? 0);
        $issuedThisPeriod = (float) ($db->table('ca')
            ->selectSum('amount', 'total_issued')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('date_issued >=', $payroll['from'])
            ->where('date_issued <=', $payroll['to'])
            ->get()->getRowArray()['total_issued'] ?? 0);
        $priorPayments = (float) ($db->table('payroll_summary ps')
            ->selectSum('ps.ca_payment', 'total_paid')
            ->join('payroll p', 'p.id = ps.payroll_id')
            ->where('ps.employee_id', $employeeId)
            ->where('p.company_id', (int) $payroll['company_id'])
            ->groupStart()
                ->where('p.to <', $payroll['to'])
                ->orGroupStart()->where('p.to', $payroll['to'])->where('p.id <', (int) $payroll['id'])->groupEnd()
            ->groupEnd()
            ->get()->getRowArray()['total_paid'] ?? 0);

        return [
            'opening' => max(0, round($issuedThroughPeriod - $issuedThisPeriod - $priorPayments, 2)),
            'issued_this_period' => round($issuedThisPeriod, 2),
            'available' => max(0, round($issuedThroughPeriod - $priorPayments, 2)),
        ];
    }

    private function payslipDetails(int $employeeId, string $bioId, array $payroll, array $company, float $salaryRate, int $lateGraceMinutes = 0, float $absenceAmount = 0.0, string $payRate = 'Monthly'): array
    {
        $dtrRows = $this->payrolldtrModel
            ->where('payroll_id', (int) $payroll['id'])
            ->where('emp_no', $bioId)
            ->orderBy('date', 'ASC')->findAll();
        $dailyRate = strtolower(trim($payRate)) === 'daily' ? $salaryRate : $salaryRate * 12 / 313;
        $hourlyRate = $dailyRate / 8;
        $minuteRate = $hourlyRate / 60;

        $overtimeRows = $this->otModel
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('date_of_ot >=', $payroll['from'])
            ->where('date_of_ot <=', $payroll['to'])
            ->orderBy('date_of_ot', 'ASC')->findAll();
        $overtime = [];
        foreach ($overtimeRows as $row) {
            $minutes = max(0, (strtotime($row['date_of_ot'] . ' ' . $row['end_time']) - strtotime($row['date_of_ot'] . ' ' . $row['start_time'])) / 60);
            $hours = round($minutes / 60, 2);
            $overtime[] = [
                'date' => $row['date_of_ot'],
                'reason' => trim((string) ($row['reason_for_ot'] ?: $row['desc_of_work_to_be_completed'] ?: 'Overtime')),
                'hours' => $hours,
                'rate' => round($hourlyRate * 1.25, 2),
                'amount' => round($hours * $hourlyRate * 1.25, 2),
            ];
        }

        $workdayFrom = (int) ($company['working_day_from'] ?? 1);
        $workdayTo = (int) ($company['working_day_to'] ?? 5);
        if ($workdayFrom < 1 || $workdayFrom > 7 || $workdayTo < 1 || $workdayTo > 7) {
            $workdayFrom = 1;
            $workdayTo = 5;
        }
        $isWorkday = static fn (int $day): bool => $workdayFrom <= $workdayTo
            ? $day >= $workdayFrom && $day <= $workdayTo
            : $day >= $workdayFrom || $day <= $workdayTo;
        $scheduledMinutes = static function (DateTimeImmutable $start, DateTimeImmutable $end) use ($isWorkday): int {
            if ($end <= $start) return 0;
            $minutes = 0;
            for ($day = $start->setTime(0, 0), $last = $end->setTime(0, 0); $day <= $last; $day = $day->modify('+1 day')) {
                if (! $isWorkday((int) $day->format('N'))) continue;
                foreach ([['08:00', '12:00'], ['13:00', '17:00']] as [$from, $to]) {
                    [$fromHour, $fromMinute] = array_map('intval', explode(':', $from));
                    [$toHour, $toMinute] = array_map('intval', explode(':', $to));
                    $shiftStart = $day->setTime($fromHour, $fromMinute);
                    $shiftEnd = $day->setTime($toHour, $toMinute);
                    $overlapStart = $start > $shiftStart ? $start : $shiftStart;
                    $overlapEnd = $end < $shiftEnd ? $end : $shiftEnd;
                    if ($overlapEnd > $overlapStart) $minutes += (int) (($overlapEnd->getTimestamp() - $overlapStart->getTimestamp()) / 60);
                }
            }
            return $minutes;
        };

        $periodStart = new DateTimeImmutable($payroll['from'] . ' 00:00:00');
        $periodEnd = (new DateTimeImmutable($payroll['to'] . ' 00:00:00'))->modify('+1 day');
        $leaveRows = $this->leaveModel
            ->select('leave_type, start_date, end_date, ndays')
            ->where('employee_id', $employeeId)
            ->where('leave_status', 'approved')
            ->whereIn('leave_type', ['sl', 'vl'])
            ->where('start_date <=', $payroll['to'])
            ->where('end_date >=', $payroll['from'])
            ->orderBy('start_date', 'ASC')->findAll();
        $leaveDetails = ['vl' => [], 'sl' => []];
        foreach ($leaveRows as $row) {
            $leaveStart = new DateTimeImmutable($row['start_date']);
            $leaveEnd = new DateTimeImmutable($row['end_date']);
            $requestMinutes = $scheduledMinutes($leaveStart, $leaveEnd);
            if ($requestMinutes <= 0) continue;
            $overlapStart = $leaveStart > $periodStart ? $leaveStart : $periodStart;
            $overlapEnd = $leaveEnd < $periodEnd ? $leaveEnd : $periodEnd;
            $overlapMinutes = $scheduledMinutes($overlapStart, $overlapEnd);
            if ($overlapMinutes <= 0) continue;
            $leaveDetails[$row['leave_type']][] = [
                'date' => $leaveStart->format('Y-m-d') === $leaveEnd->format('Y-m-d')
                    ? $leaveStart->format('M j, Y')
                    : $leaveStart->format('M j') . ' – ' . $leaveEnd->format('M j, Y'),
                'days' => round((float) $row['ndays'] * min(1, $overlapMinutes / $requestMinutes), 2),
            ];
        }
        $leaveYear = (int) (new DateTime($payroll['to']))->format('Y');
        $yearStart = sprintf('%04d-01-01', $leaveYear);
        $yearEnd = sprintf('%04d-01-01', $leaveYear + 1);
        $usedLeaveRows = $this->leaveModel
            ->select('leave_type, SUM(ndays) AS used_days')
            ->where('employee_id', $employeeId)
            ->where('leave_status', 'approved')
            ->where('start_date >=', $yearStart)
            ->where('start_date <', min($yearEnd, (new DateTime($payroll['to']))->modify('+1 day')->format('Y-m-d')))
            ->whereIn('leave_type', ['sl', 'vl'])
            ->groupBy('leave_type')->findAll();
        $usedLeave = ['vl' => 0.0, 'sl' => 0.0];
        foreach ($usedLeaveRows as $row) $usedLeave[$row['leave_type']] = (float) $row['used_days'];
        $leaveRemaining = [
            'vl' => max(0, 5 - $usedLeave['vl']),
            'sl' => max(0, 5 - $usedLeave['sl']),
        ];

        $holidays = [];
        foreach ($this->holidayModel->getHolidaysInRange($payroll['from'], $payroll['to']) as $holiday) {
            $holidays[$holiday['date']] = $holiday['type'];
        }
        $alul = [];
        $lateWeightedMinutes = 0.0;
        $lateGraceRemaining = max(0, $lateGraceMinutes);
        foreach ($dtrRows as $row) {
            $date = $row['date'];
            foreach (['late' => 'Late', 'undertime' => 'Undertime'] as $field => $label) {
                $minutes = (float) ($row[$field] ?? 0);
                if ($field === 'late') {
                    $minutes *= $this->holidayLateMultiplier($holidays[$date] ?? null);
                    $lateWeightedMinutes += $minutes;
                    $graceAppliedToRow = min($lateGraceRemaining, $minutes);
                    $lateGraceRemaining -= $graceAppliedToRow;
                    $minutes -= $graceAppliedToRow;
                }
                if ($minutes > 0) {
                    $alul[] = [
                        'date' => date('M j, Y', strtotime($date)), 'description' => $label,
                        'hours' => round($minutes / 60, 2), 'amount' => round($minutes * $minuteRate, 2),
                    ];
                }
            }
        }
        $absenceDayAmount = round(8 * $hourlyRate, 2);
        $absenceDays = $absenceDayAmount > 0
            ? max(0, (int) round(max(0, $absenceAmount) / $absenceDayAmount))
            : 0;
        if ($absenceDays > 0) {
            $alul[] = [
                'date' => '', 'description' => 'Absence',
                'hours' => $absenceDays * 8,
                'amount' => round(max(0, $absenceAmount), 2),
            ];
        }

        return [
            'overtime' => $overtime,
            'leave' => $leaveDetails,
            'leave_remaining' => $leaveRemaining,
            'late_summary' => [
                'weighted_minutes' => $lateWeightedMinutes,
                'grace_minutes' => min($lateWeightedMinutes, max(0, $lateGraceMinutes)),
                'adjusted_minutes' => max(0, $lateWeightedMinutes - max(0, $lateGraceMinutes)),
            ],
            'alul' => $alul,
        ];
    }

    private function generatePayslipsPdf(int $id, array $items, string $filename, bool $fourPerPage = false)
    {
        $payroll = $this->payrollModel->find($id);
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $isAdmin = isSuperAdmin();
        if (! $payroll || (! $isAdmin && (int) $payroll['company_id'] !== $companyId)) {
            return $this->csrfJsonResponse(['message' => 'Payroll record not found.'], 404);
        }

        $selectedEmployeeIds = json_decode($payroll['selected_employee_ids'] ?? '[]', true) ?: [];
        $selectedContributions = $this->selectedContributionTypes($payroll);
        $amountFields = [
            'salary_rate', 'regular_pay', 'allowances', 'retro', 'leave', 'overtime', 'holiday',
            'late', 'undertime', 'absences', 'gross_pay', 'advances', 'sss',
            'philhealth', 'pagibig', 'pagibig_loan', 'sss_loan', 'withholding_tax',
            'total_deductions', 'net_pay',
        ];
        $periodStart = new DateTime($payroll['from']);
        $periodEnd = new DateTime($payroll['to']);
        $isThirteenthMonth = $payroll['payroll_type'] === '3th month';
        $periodLabel = $isThirteenthMonth
            ? $periodStart->format('Y')
            : ($periodStart->format('F') === $periodEnd->format('F')
            && $periodStart->format('Y') === $periodEnd->format('Y')
            ? strtoupper($periodStart->format('M j') . '-' . $periodEnd->format('j, Y'))
            : strtoupper($periodStart->format('M j, Y') . ' - ' . $periodEnd->format('M j, Y')));
        $company = $this->companyModel->find((int) $payroll['company_id']);
        $payslips = [];
        $seenEmployees = [];
        foreach ($items as $input) {
            if (! is_array($input)) {
                return $this->csrfJsonResponse(['message' => 'Payslip data is invalid.'], 400);
            }
            $employeeId = (int) ($input['employee_id'] ?? 0);
            if ($employeeId <= 0 || isset($seenEmployees[$employeeId])) {
                return $this->csrfJsonResponse(['message' => 'Payslip employee list is invalid.'], 422);
            }
            $seenEmployees[$employeeId] = true;

            $employee = $this->employeeModel
                ->where('id', $employeeId)
                ->where('company_id', (int) $payroll['company_id'])
                ->first();
            if (! $employee || ($selectedEmployeeIds !== [] && ! in_array($employeeId, array_map('intval', $selectedEmployeeIds), true))) {
                return $this->csrfJsonResponse(['message' => 'An employee was not found in this payroll.'], 404);
            }

            $amounts = [];
            foreach ($amountFields as $field) {
                $rawValue = $input[$field] ?? '0';
                if (! is_scalar($rawValue)) {
                    return $this->csrfJsonResponse(['message' => 'Payslip contains an invalid amount.'], 422);
                }
                $raw = trim((string) $rawValue);
                $negative = str_starts_with($raw, '(') && str_ends_with($raw, ')');
                $raw = str_replace([',', '(', ')'], '', $raw);
                if (! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $raw)) {
                    return $this->csrfJsonResponse(['message' => 'Payslip contains an invalid amount.'], 422);
                }
                $amounts[$field] = round((float) $raw * ($negative ? -1 : 1), 2);
                if (in_array($field, ['sss', 'pagibig', 'philhealth'], true)
                    && ! in_array($field, $selectedContributions, true)) {
                    $amounts[$field] = 0;
                }
            }

            $summaryOverride = (new PayrollSummaryModel())
                ->where('payroll_id', $id)
                ->where('employee_id', $employeeId)
                ->first();
            $compensation = $this->employeecompensationModel
                ->where('employee_id', $employeeId)
                ->first();
            $savedCategoryPayments = [];
            if (! empty($summaryOverride['id'])) {
                foreach (\Config\Database::connect()->table('employee_government_loan_allocations')
                    ->where('payroll_summary_id', (int) $summaryOverride['id'])->get()->getResultArray() as $allocation) {
                    $savedCategoryPayments[$allocation['loan_type']] = (float) $allocation['amount'];
                }
            }
            $loanCategoryTypes = [
                'hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe',
                'sss_calamity', 'sss_salary', 'sss_emergency',
            ];
            if (isset($input['loan_breakdown']) && is_array($input['loan_breakdown'])) {
                $loanCategoryPayments = [];
                foreach ($loanCategoryTypes as $loanType) {
                    $rawCategoryAmount = $input['loan_breakdown'][$loanType] ?? '0';
                    if (! is_scalar($rawCategoryAmount)
                        || ! preg_match('/^\\d+(?:\\.\\d{1,2})?$/', trim((string) $rawCategoryAmount))) {
                        return $this->csrfJsonResponse(['message' => 'Payslip contains an invalid loan category amount.'], 422);
                    }
                    $loanCategoryPayments[$loanType] = round((float) $rawCategoryAmount, 2);
                }
                $hdmfCategoryTotal = $loanCategoryPayments['hdmf_multi_purpose'] + $loanCategoryPayments['hdmf_calamity'] + $loanCategoryPayments['hdmf_safe'];
                $sssCategoryTotal = $loanCategoryPayments['sss_calamity'] + $loanCategoryPayments['sss_salary'] + $loanCategoryPayments['sss_emergency'];
                if (round($hdmfCategoryTotal, 2) !== round(abs((float) $amounts['pagibig_loan']), 2)
                    || round($sssCategoryTotal, 2) !== round(abs((float) $amounts['sss_loan']), 2)) {
                    return $this->csrfJsonResponse(['message' => 'Loan category totals do not match the payroll deductions. Save the payroll summary and try again.'], 422);
                }
            } elseif ($savedCategoryPayments !== []) {
                $loanCategoryPayments = array_fill_keys($loanCategoryTypes, 0.0);
                foreach ($savedCategoryPayments as $loanType => $amount) {
                    if (array_key_exists($loanType, $loanCategoryPayments)) $loanCategoryPayments[$loanType] = $amount;
                }
            } else {
                $loanCategoryPayments = [
                    'hdmf_multi_purpose' => abs((float) $amounts['pagibig_loan']),
                    'hdmf_calamity' => 0,
                    'hdmf_safe' => 0,
                    'sss_calamity' => 0,
                    'sss_salary' => abs((float) $amounts['sss_loan']),
                    'sss_emergency' => 0,
                ];
            }

            $loanBalances = [];
            foreach (['hdmf' => 'pagibig_loan', 'sss' => 'sss_loan'] as $loanType => $payslipField) {
                $currentLoanPayment = abs((float) ($amounts[$payslipField] ?? 0));
                $loanBalances[$loanType] = $this->savedLoanBalance($employeeId, $loanType, $payroll, $currentLoanPayment);
            }
            $loanBalances['categories'] = $this->savedLoanCategoryBalances($employeeId, $payroll, $loanCategoryPayments);
            $caPayment = (float) ($amounts['advances'] ?? 0);
            $caBalance = $this->caBalanceForPayroll($employeeId, $payroll);
            if ($caPayment < 0 || $caPayment > $caBalance['available']) {
                return $this->csrfJsonResponse(['message' => 'CA payment cannot exceed the employee’s current CA balance.'], 422);
            }
            $loanBalances['ca'] = [
                'opening' => $caBalance['available'],
                'issued_this_period' => $caBalance['issued_this_period'],
                'balance' => max(0, round($caBalance['available'] - $caPayment, 2)),
                'payment' => $caPayment,
            ];
            $retroDetails = \Config\Database::connect()->table('payroll_retro_adjustments')
                ->where('payroll_id', $id)->where('employee_id', $employeeId)
                ->whereIn('status', ['Approved', 'Paid'])
                ->orderBy('affected_from', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
            $amounts['retro'] = round(array_sum(array_map(static fn ($row) => (float) $row['amount'], $retroDetails)), 2);
            $lateGraceMinutes = max(0, (int) ($summaryOverride['late_grace_minutes'] ?? 0));
            $details = $this->payslipDetails(
                $employeeId,
                (string) ($employee['bio_id'] ?? ''),
                $payroll,
                $company,
                (float) ($amounts['salary_rate'] ?? 0),
                $lateGraceMinutes,
                (float) ($amounts['absences'] ?? 0),
                (string) ($compensation['pay_rate'] ?? 'Monthly')
            );

            $payslips[] = [
                'company_name' => $company['company_name'] ?? '',
                'employee_name' => trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? '')),
                'period' => $periodLabel,
                'is_thirteenth_month' => $isThirteenthMonth,
                'amounts' => $amounts,
                'loan_balances' => $loanBalances,
                'details' => $details,
                'retro_details' => $retroDetails,
            ];
        }

        $dompdf = new \Dompdf\Dompdf(new \Dompdf\Options(['isRemoteEnabled' => false]));
        $dompdf->loadHtml(view('payroll/payslip_pdf', [
            'payslips' => $payslips,
            'four_per_page' => $fourPerPage,
        ]), 'UTF-8');
        $dompdf->setPaper($fourPerPage ? 'letter' : [0, 0, 306, 396], 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('X-CSRF-Hash', csrf_hash())
            ->setBody($dompdf->output());
    }

    public function summaryReport($id)
    {
        $requestData = $this->request->getJSON(true);
        $items = $requestData['rows'] ?? null;
        if (! is_array($items) || $items === []) {
            return $this->csrfJsonResponse(['message' => 'No payroll summary rows were provided.'], 400);
        }

        $payroll = $this->payrollModel->find((int) $id);
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $isAdmin = isSuperAdmin();
        if (! $payroll || (! $isAdmin && (int) $payroll['company_id'] !== $companyId)) {
            return $this->csrfJsonResponse(['message' => 'Payroll record not found.'], 404);
        }

        $selectedEmployeeIds = json_decode($payroll['selected_employee_ids'] ?? '[]', true) ?: [];
        $selectedContributions = $this->selectedContributionTypes($payroll);
        $amountFields = [
            'salary_rate', 'regular_pay', 'allowances', 'retro', 'leave', 'overtime', 'holiday',
            'late', 'undertime', 'absences', 'gross_pay', 'advances',
            'pagibig_employer', 'pagibig_employee', 'sss_employer', 'sss_employee',
            'philhealth_employer', 'philhealth_employee', 'hdmf_loan', 'sss_loan',
            'withholding_tax', 'total_deductions', 'net_pay',
        ];
        $rows = [];
        $seenEmployees = [];
        $totals = array_fill_keys($amountFields, 0.0);
        foreach ($items as $item) {
            if (! is_array($item)) {
                return $this->csrfJsonResponse(['message' => 'Payroll summary data is invalid.'], 400);
            }
            $employeeId = (int) ($item['employee_id'] ?? 0);
            if ($employeeId <= 0 || isset($seenEmployees[$employeeId])) {
                return $this->csrfJsonResponse(['message' => 'Payroll summary employee list is invalid.'], 422);
            }
            $seenEmployees[$employeeId] = true;

            $employee = $this->employeeModel
                ->where('id', $employeeId)
                ->where('company_id', (int) $payroll['company_id'])
                ->first();
            if (! $employee || ($selectedEmployeeIds !== [] && ! in_array($employeeId, array_map('intval', $selectedEmployeeIds), true))) {
                return $this->csrfJsonResponse(['message' => 'An employee was not found in this payroll.'], 404);
            }

            $amounts = [];
            foreach ($amountFields as $field) {
                $rawValue = $item[$field] ?? '0';
                if (! is_scalar($rawValue)) {
                    return $this->csrfJsonResponse(['message' => 'Payroll summary contains an invalid amount.'], 422);
                }
                $raw = trim((string) $rawValue);
                $negative = str_starts_with($raw, '(') && str_ends_with($raw, ')');
                $raw = str_replace([',', '(', ')'], '', $raw);
                if (! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $raw)) {
                    return $this->csrfJsonResponse(['message' => 'Payroll summary contains an invalid amount.'], 422);
                }
                $amounts[$field] = round((float) $raw * ($negative ? -1 : 1), 2);
                $contributionType = explode('_', $field, 2)[0];
                if (! str_ends_with($field, '_loan')
                    && in_array($contributionType, ['sss', 'pagibig', 'philhealth'], true)
                    && ! in_array($contributionType, $selectedContributions, true)) {
                    $amounts[$field] = 0;
                }
                $totals[$field] += $amounts[$field];
            }

            $rows[] = [
                'employee_no' => $employee['employee_no'],
                'employee_name' => trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? '')),
                'amounts' => $amounts,
            ];
        }

        $periodStart = new DateTime($payroll['from']);
        $periodEnd = new DateTime($payroll['to']);
        $company = $this->companyModel->find((int) $payroll['company_id']);
        $isThirteenthMonth = $payroll['payroll_type'] === '3th month';
        try {
            $dompdf = new \Dompdf\Dompdf(new \Dompdf\Options(['isRemoteEnabled' => false]));
            $dompdf->loadHtml(view('payroll/summary_pdf', [
                'company_name' => $company['company_name'] ?? '',
                'payroll_type' => $isThirteenthMonth ? '13th Month' : ucwords(str_replace('-', ' ', $payroll['payroll_type'])),
                'period' => $isThirteenthMonth
                    ? $periodStart->format('Y')
                    : $periodStart->format('M j, Y') . ' - ' . $periodEnd->format('M j, Y'),
                'is_thirteenth_month' => $isThirteenthMonth,
                'rows' => $rows,
                'totals' => $totals,
                'amount_fields' => $amountFields,
            ]), 'UTF-8');
            $dompdf->setPaper('legal', 'landscape');
            $dompdf->render();
            $pdfOutput = $dompdf->output();
        } catch (\Throwable $exception) {
            log_message('error', 'Payroll summary PDF generation failed: {message}', ['message' => $exception->getMessage()]);
            return $this->csrfJsonResponse(['message' => 'Could not generate the payroll summary PDF.'], 500);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="payroll-summary-' . (int) $id . '.pdf"')
            ->setHeader('X-CSRF-Hash', csrf_hash())
            ->setBody($pdfOutput);
    }

    public function saveSummary($id)
    {
        $requestData = $this->request->getJSON(true);
        $payload = $requestData['adjustments'] ?? null;
        $netTotalInput = trim((string) ($requestData['net_total'] ?? ''));
        $netTotalNegative = str_starts_with($netTotalInput, '(') && str_ends_with($netTotalInput, ')');
        $netTotalValue = str_replace([',', '(', ')'], '', $netTotalInput);
        if (! is_array($payload) || ! array_is_list($payload)
            || ! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $netTotalValue)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Invalid payroll summary data.'], 400);
        }
        $netTotal = round((float) $netTotalValue * ($netTotalNegative ? -1 : 1), 2);

        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $isAdmin = isSuperAdmin();
        $payroll = $this->payrollModel->find((int) $id);
        if (! $payroll || (! $isAdmin && (int) $payroll['company_id'] !== $companyId)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll record not found.'], 404);
        }
        if (in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'This payroll period is locked and cannot be changed.'], 409);
        }

        foreach ($payload as $item) {
            if (! is_array($item) || (int) ($item['employee_id'] ?? 0) <= 0) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Invalid employee adjustment data.'], 422);
            }
        }
        $employeeIds = array_values(array_unique(array_map(static fn ($row) => (int) $row['employee_id'], $payload)));
        if ($employeeIds === []) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'No employee adjustments were provided.'], 422);
        }

        $eligibleEmployees = $this->employeeModel
            ->select('employees.id')
            ->join(
                'employee_compensation',
                'employee_compensation.employee_id = employees.id',
                $payroll['payroll_type'] === '3th month' ? 'LEFT' : 'INNER'
            )
            ->where('employees.company_id', (int) $payroll['company_id'])
            ->whereIn('employees.id', $employeeIds)
            ->findAll();
        if (count($eligibleEmployees) !== count($employeeIds)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'One or more employees do not belong to this payroll.'], 422);
        }

        $fields = [
            'pagibig_employer', 'pagibig_employee', 'sss_employer', 'sss_employee',
            'philhealth_employer', 'philhealth_employee', 'hdmf_loan', 'sss_loan', 'ca_payment', 'withholding_tax',
        ];
        $selectedContributions = $this->selectedContributionTypes($payroll);
        $rows = [];
        $loanBreakdowns = [];
        foreach ($payload as $item) {
            $row = ['payroll_id' => (int) $id, 'employee_id' => (int) ($item['employee_id'] ?? 0)];
            $defaultLoanBreakdown = [
                'hdmf_multi_purpose' => $item['hdmf_loan'] ?? '0',
                'hdmf_calamity' => '0',
                'hdmf_safe' => '0',
                'sss_calamity' => '0',
                'sss_salary' => $item['sss_loan'] ?? '0',
                'sss_emergency' => '0',
            ];
            $breakdownInput = $item['loan_breakdown'] ?? $defaultLoanBreakdown;
            if (! is_array($breakdownInput)) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Loan category amounts are invalid.'], 422);
            }
            $loanBreakdown = [];
            foreach (['hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe', 'sss_calamity', 'sss_salary', 'sss_emergency'] as $loanType) {
                $rawLoanAmount = $breakdownInput[$loanType] ?? '0';
                if (! is_scalar($rawLoanAmount)) {
                    return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Loan category amounts are invalid.'], 422);
                }
                $rawLoanAmount = trim((string) $rawLoanAmount);
                if (! preg_match('/^\\d+(?:\\.\\d{1,2})?$/', $rawLoanAmount)) {
                    return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Loan category amounts must be non-negative values with up to two decimal places.'], 422);
                }
                $loanBreakdown[$loanType] = round((float) $rawLoanAmount, 2);
            }
            foreach ($fields as $field) {
                $value = trim((string) ($item[$field] ?? '0'));
                $negative = str_starts_with($value, '(') && str_ends_with($value, ')');
                $value = str_replace([',', '(', ')'], '', $value);
                if (! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $value)) {
                    return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Enter valid amounts using up to two decimal places.'], 422);
                }
                $row[$field] = round((float) $value * ($negative ? -1 : 1), 2);
                if ($field === 'ca_payment') {
                    if ($row[$field] < 0) {
                        return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'CA payment cannot be negative.'], 422);
                    }
                    if ($payroll['payroll_type'] === '3th month') {
                        $row[$field] = 0;
                    } elseif ($row[$field] > $this->caBalanceForPayroll((int) $row['employee_id'], $payroll)['available']) {
                        return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'CA payment cannot exceed the employee’s current CA balance.'], 422);
                    }
                }
                $contributionType = explode('_', $field, 2)[0];
                if (! str_ends_with($field, '_loan')
                    && in_array($contributionType, ['sss', 'pagibig', 'philhealth'], true)
                    && ! in_array($contributionType, $selectedContributions, true)) {
                    $row[$field] = 0;
                }
            }
            $row['hdmf_loan'] = round(
                $loanBreakdown['hdmf_multi_purpose'] + $loanBreakdown['hdmf_calamity'] + $loanBreakdown['hdmf_safe'],
                2
            );
            $row['sss_loan'] = round(
                $loanBreakdown['sss_calamity'] + $loanBreakdown['sss_salary'] + $loanBreakdown['sss_emergency'],
                2
            );
            $loanBreakdowns[(int) $row['employee_id']] = $loanBreakdown;
            $lateGraceMinutes = trim((string) ($item['late_grace_minutes'] ?? '0'));
            $lateGraceReason = trim((string) ($item['late_grace_reason'] ?? ''));
            if (! preg_match('/^\d{1,6}$/', $lateGraceMinutes)
                || strlen($lateGraceReason) > 255) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Enter a whole number of late grace minutes and keep the description under 256 characters.'], 422);
            }
            $row['late_grace_minutes'] = (int) $lateGraceMinutes;
            $row['late_grace_reason'] = $lateGraceReason;
            $row['late_grace_updated_by'] = (int) session()->get('user_id');
            if ($payroll['payroll_type'] === '3th month') {
                // A 13th-month payment must never be counted as basic salary earnings for the same year.
                $row['basic_salary_earned'] = null;
            } else {
                $basicValue = $item['basic_salary_earned'] ?? null;
                if (! is_scalar($basicValue)) {
                    return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Basic salary earnings are missing.'], 422);
                }
                $basicValue = trim((string) $basicValue);
                $basicNegative = str_starts_with($basicValue, '(') && str_ends_with($basicValue, ')');
                $basicValue = str_replace([',', '(', ')'], '', $basicValue);
                if (! preg_match('/^-?\d+(?:\.\d{1,2})?$/', $basicValue)) {
                    return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Basic salary earnings are invalid.'], 422);
                }
                $row['basic_salary_earned'] = round((float) $basicValue * ($basicNegative ? -1 : 1), 2);
            }
            $rows[] = $row;
        }

        $summaryModel = new PayrollSummaryModel();
        $existing = $summaryModel->where('payroll_id', (int) $id)->findAll();
        $existingByEmployee = [];
        foreach ($existing as $row) $existingByEmployee[(int) $row['employee_id']] = (int) $row['id'];
        $toInsert = $toUpdate = [];
        foreach ($rows as $row) {
            if (isset($existingByEmployee[$row['employee_id']])) {
                $row['id'] = $existingByEmployee[$row['employee_id']];
                $toUpdate[] = $row;
            } else {
                $toInsert[] = $row;
            }
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            if ($toInsert !== [] && $summaryModel->insertBatch($toInsert) === false) throw new \RuntimeException('Insert failed');
            if ($toUpdate !== [] && $summaryModel->updateBatch($toUpdate, 'id') === false) throw new \RuntimeException('Update failed');
            // Keep government loan repayments explicit in the persisted summary row.
            // These are independent of the selected SSS/Pag-ibig contribution set.
            foreach ($toUpdate as $row) {
                $loanUpdate = $db->table('payroll_summary')
                    ->where('id', (int) $row['id'])
                    ->update([
                        'hdmf_loan' => (float) $row['hdmf_loan'],
                        'sss_loan' => (float) $row['sss_loan'],
                    ]);
                if ($loanUpdate === false) throw new \RuntimeException('Loan deduction update failed');
            }
            $savedSummaryRows = $db->table('payroll_summary')
                ->select('id, employee_id')
                ->where('payroll_id', (int) $id)
                ->whereIn('employee_id', array_keys($loanBreakdowns))
                ->get()->getResultArray();
            $summaryIdsByEmployee = [];
            $summaryIds = [];
            foreach ($savedSummaryRows as $savedSummary) {
                $employeeId = (int) $savedSummary['employee_id'];
                $summaryId = (int) $savedSummary['id'];
                $summaryIdsByEmployee[$employeeId] = $summaryId;
                $summaryIds[] = $summaryId;
            }
            if ($summaryIds !== []) {
                $db->table('employee_government_loan_allocations')->whereIn('payroll_summary_id', $summaryIds)->delete();
            }
            $allocationRows = [];
            foreach ($loanBreakdowns as $employeeId => $breakdown) {
                $summaryId = $summaryIdsByEmployee[$employeeId] ?? 0;
                if ($summaryId <= 0) continue;
                foreach ($breakdown as $loanType => $amount) {
                    if ($amount <= 0) continue;
                    $allocationRows[] = [
                        'payroll_summary_id' => $summaryId,
                        'employee_id' => (int) $employeeId,
                        'loan_type' => $loanType,
                        'amount' => $amount,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                }
            }
            if ($allocationRows !== [] && $db->table('employee_government_loan_allocations')->insertBatch($allocationRows) === false) {
                throw new \RuntimeException('Loan category amounts could not be saved');
            }
            if ($this->payrollModel->update((int) $id, ['net' => $netTotal]) === false) throw new \RuntimeException('Payroll net total update failed');
            if ($db->transStatus() === false) throw new \RuntimeException('Transaction failed');
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Payroll summary save failed: {message}', ['message' => $exception->getMessage()]);
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll summary adjustments could not be saved.'], 500);
        }

        return $this->csrfJsonResponse(['status' => 'success', 'msg' => 'Payroll summary saved.']);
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

    private function selectedContributionTypes(array $payroll): array
    {
        $allowed = ['sss', 'pagibig', 'philhealth'];
        $stored = $payroll['selected_contributions'] ?? null;
        if (is_array($stored)) {
            return array_values(array_intersect($allowed, $stored));
        }
        if (is_string($stored) && trim($stored) !== '') {
            $decoded = json_decode($stored, true);
            if (is_array($decoded)) {
                return array_values(array_intersect($allowed, $decoded));
            }
        }
        return ! empty($payroll['include_contributions']) ? $allowed : [];
    }

    private function holidayLateMultiplier(?string $holidayType): float
    {
        return match ($holidayType) {
            'regular' => 2.0,
            'special_non_working' => 1.3,
            default => 1.0,
        };
    }

    public function store(){
        $data = $this->request->getJSON(true);
        if (! is_array($data)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Invalid payroll request.'], 400);
        }

        $requestedType = trim((string) ($data['payroll_type'] ?? ''));
        $permissionType = $requestedType === '3th month' ? '13th month' : $requestedType;
        $payrollType = $permissionType === '13th month' ? '3th month' : $permissionType;
        $allowedTypes = ['weekly', 'bi-monthly', '13th month'];
        if (! in_array($permissionType, $allowedTypes, true)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Choose a valid payroll type.'], 422);
        }

        $allowedContributions = ['sss', 'pagibig', 'philhealth'];
        if (array_key_exists('selected_contributions', $data)) {
            if (! is_array($data['selected_contributions'])) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Choose valid contribution types.'], 422);
            }
            $requestedContributions = array_values(array_unique(array_map(
                static fn ($value) => is_scalar($value) ? strtolower(trim((string) $value)) : '',
                $data['selected_contributions']
            )));
            if (array_diff($requestedContributions, $allowedContributions) !== []) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Choose valid contribution types.'], 422);
            }
            $selectedContributions = $requestedContributions;
        } else {
            $selectedContributions = ! empty($data['include_contributions']) ? $allowedContributions : [];
        }
        if ($permissionType !== 'bi-monthly') {
            $selectedContributions = [];
        }

        if ($permissionType === '13th month') {
            $yearValue = $data['year'] ?? '';
            $year = is_scalar($yearValue) ? trim((string) $yearValue) : '';
            if (! preg_match('/^\d{4}$/', $year) || (int) $year < 2000 || (int) $year > 2100) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Choose a valid payroll year.'], 422);
            }
            $from = $year . '-01-01';
            $to = $year . '-12-31';
        } else {
            $from = trim((string) ($data['from'] ?? ''));
            $to = trim((string) ($data['to'] ?? ''));
            $fromDate = DateTime::createFromFormat('!Y-m-d', $from);
            $toDate = DateTime::createFromFormat('!Y-m-d', $to);
            if (! $fromDate || $fromDate->format('Y-m-d') !== $from
                || ! $toDate || $toDate->format('Y-m-d') !== $to
                || $fromDate > $toDate) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Choose a valid payroll date range.'], 422);
            }
        }
        if (! isSuperAdmin() && (int) session()->get('role_id') !== 4) {
            $access = @unserialize((string) session()->get('payroll_access_type'), ['allowed_classes' => false]);
            if (! is_array($access) || ! in_array($permissionType, $access, true)) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'You do not have access to this payroll type.'], 403);
            }
        }

        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        if ($companyId <= 0) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Select a company before creating payroll.'], 422);
        }

        $selectedIds = array_values(array_unique(array_filter(array_map('intval', (array) ($data['selected_employee_ids'] ?? [])), static fn ($id) => $id > 0)));
        if ($selectedIds !== []) {
            $requiredFrequency = match ($permissionType) {
                'weekly' => 'weekly',
                'bi-monthly' => 'semi-monthly',
                default => null,
            };
            if ($requiredFrequency === null) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Employee selection is not available for this payroll type.'], 422);
            }
            $validEmployees = $this->employeeModel
                ->select('employees.id')
                ->join('employee_compensation', 'employee_compensation.employee_id = employees.id')
                ->where('employees.company_id', $companyId)
                ->where('employee_compensation.pay_frequency', $requiredFrequency)
                ->whereIn('employees.id', $selectedIds)
                ->findAll();
            $validIds = array_map('intval', array_column($validEmployees, 'id'));
            if (count($validIds) !== count($selectedIds)) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'One or more selected employees are not eligible for this payroll.'], 422);
            }
        }

        $includeContributions = $selectedContributions !== [] ? 1 : 0;
        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            if (! $this->payrollModel->save([
                'company_id' => $companyId,
                'date_created' => date('Y-m-d H:i:s'),
                'from' => $from,
                'to' => $to,
                'payroll_type' => $payrollType,
                'status' => 'Draft',
                'include_contributions' => $includeContributions,
                'selected_contributions' => json_encode($selectedContributions),
                'selected_employee_ids' => $selectedIds === [] ? null : json_encode($selectedIds),
                'created_by' => session()->get('user_id'),
            ])) {
                $modelErrors = $this->payrollModel->errors();
                $databaseError = $db->error();
                throw new \RuntimeException('Payroll record could not be saved. Model errors: '
                    . json_encode($modelErrors) . '; database error: ' . ($databaseError['message'] ?? 'none'));
            }
            $id = $this->payrollModel->getInsertID();
            if (! $id || $db->transStatus() === false) {
                throw new \RuntimeException('Payroll record could not be saved.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Payroll creation failed: {message}', ['message' => $exception->getMessage()]);
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll could not be created.'], 500);
        }

        session()->set('payroll', [
            'date_created' => date('Y-m-d H:i:s'),
            'from' => $from,
            'to' => $to,
            'payroll_type' => $payrollType,
            'include_contributions' => $includeContributions,
            'selected_contributions' => $selectedContributions,
            'selected_employee_ids' => $selectedIds,
            'id' => $id,
        ]);

        return $this->csrfJsonResponse(['status' => 'success', 'payroll_id' => $id]);
    }

    public function generate(){
        $payrollId = (int) $this->request->getPost('payroll_id');
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $payrollQuery = $this->payrollModel;
        if (! isCompanyWideAdmin()) {
            $payrollQuery->where('company_id', $companyId);
        }
        $payroll = $payrollQuery->find($payrollId);
        if (! $payroll || $payrollId <= 0) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 404);
        }
        $companyId = (int) $payroll['company_id'];
        if (in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'This payroll period is locked and cannot be regenerated.'], 409);
        }

        $payrollSession = [
            'id' => (int) $payroll['id'],
            'from' => $payroll['from'],
            'to' => $payroll['to'],
            'payroll_type' => $payroll['payroll_type'],
            'include_contributions' => (int) ($payroll['include_contributions'] ?? 1),
            'selected_contributions' => $this->selectedContributionTypes($payroll),
            'selected_employee_ids' => json_decode($payroll['selected_employee_ids'] ?? '[]', true) ?: [],
        ];

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $db->query('SELECT id FROM payroll WHERE id = ? AND company_id = ? FOR UPDATE', [$payrollId, $companyId]);
            $existingRows = (new PayrollDtrModel())->where('payroll_id', $payrollId)->countAllResults();
            if (empty($payroll['dtr_generated']) && $existingRows === 0) {
                $start = new DateTime($payroll['from']);
                $end = (new DateTime($payroll['to']))->modify('+1 day');
                $dates = [];
                foreach (new DatePeriod($start, new DateInterval('P1D'), $end) as $date) {
                    $dates[] = $date->format('Y-m-d');
                }
                $this->sanitizeDTR($payrollId, $payroll['payroll_type'], $dates, $payrollSession['selected_employee_ids']);
            }

            if (empty($payroll['dtr_generated'])) {
                $this->payrollModel->update($payrollId, ['dtr_generated' => 1]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Payroll DTR generation failed.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Payroll DTR generation failed: {message}', ['message' => $exception->getMessage()]);
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll attendance could not be generated.'], 500);
        }

        session()->set('payroll', $payrollSession);
        session()->set('dont-save', true);
        return $this->csrfJsonResponse(['status' => 'success', 'payroll_id' => $payrollId]);
    }

    public function fetchNewDtr()
    {
        $payrollId = (int) $this->request->getPost('payroll_id');
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        if ($payrollId <= 0) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 400);
        }

        $payrollQuery = $this->payrollModel;
        if (! isCompanyWideAdmin()) {
            $payrollQuery->where('company_id', $companyId);
        }
        $payroll = $payrollQuery->find($payrollId);
        if (! $payroll) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 404);
        }
        if (in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'This payroll period is locked and cannot fetch new DTR logs.'], 409);
        }

        $selectedEmployeeIds = json_decode($payroll['selected_employee_ids'] ?? '[]', true);
        $selectedEmployeeIds = is_array($selectedEmployeeIds) ? array_map('intval', $selectedEmployeeIds) : [];
        $start = new DateTime($payroll['from']);
        $end = (new DateTime($payroll['to']))->modify('+1 day');
        $dates = [];
        foreach (new DatePeriod($start, new DateInterval('P1D'), $end) as $date) {
            $dates[] = $date->format('Y-m-d');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $db->query('SELECT id FROM payroll WHERE id = ? AND company_id = ? FOR UPDATE', [(int) $payroll['id'], (int) $payroll['company_id']]);
            $syncCounts = $this->sanitizeDTR(
                (int) $payroll['id'],
                (string) $payroll['payroll_type'],
                $dates,
                $selectedEmployeeIds,
                true
            );
            if ($db->transStatus() === false) {
                throw new \RuntimeException('New payroll attendance rows could not be saved.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Fetching new payroll DTR logs failed: {message}', ['message' => $exception->getMessage()]);
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'New DTR logs could not be fetched.'], 500);
        }

        return $this->csrfJsonResponse([
            'status' => 'success',
            'payroll_id' => (int) $payroll['id'],
            'inserted_rows' => $syncCounts['inserted'],
            'updated_rows' => $syncCounts['updated'],
        ]);
    }

    public function retreive(){       
         
        $payroll = session()->get('payroll');
        if (! is_array($payroll) || empty($payroll['id'])) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 404);
        }

        $payroll_id = $payroll['id'];        
        $payrollRecord = $this->payrollModel->find((int) $payroll_id);
        if (! $payrollRecord || (! isSuperAdmin() && (int) $payrollRecord['company_id'] !== (int) session()->get('company_id'))) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 404);
        }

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
        
        $company_id = (int) $payrollRecord['company_id'];
        $raw = $this->payrolldtrModel
            ->select('payroll_dtr.*')
            ->where([
                'payroll.company_id'=>$company_id,
                'payroll_dtr.payroll_id'=>$payroll_id,
                'payroll_dtr.is_absent'=>0])
            ->join('payroll', 'payroll.id=payroll_dtr.payroll_id')
            ->findAll();
        
        $dtr = [];

        $company =  $this->companyModel->find($company_id);
        $holidayTypes = [];
        foreach ($this->holidayModel->getHolidaysInRange($payrollRecord['from'], $payrollRecord['to']) as $holiday) {
            $holidayTypes[$holiday['date']] = $holiday['type'];
        }
        $grace_period = $company['grace_period'];

        $working_hours = [
            'in_am' => $company['in_am'],
            'out_am'=> $company['out_am'],
            'in_pm' => $company['in_pm'],
            'out_pm'=> $company['out_pm']
        ];

        $employeeNames = [];
        $bioIds = array_values(array_unique(array_column($raw, 'emp_no')));
        if ($bioIds !== []) {
            foreach ($this->employeeModel->where('company_id', $company_id)->whereIn('bio_id', $bioIds)->findAll() as $employee) {
                $employeeNames[(string) $employee['bio_id']] ??= $employee['last_name'] . ', ' . $employee['first_name'];
            }
        }

        foreach ($raw as $row) {
            $l=sanitizeLogs([
                'am_in' => $row['am_in'],
                'am_out' => $row['am_out'],
                'pm_in' => $row['pm_in'],
                'pm_out' => $row['pm_out']
            ],$grace_period,  $working_hours);

            $row['employee_name'] = $employeeNames[(string) $row['emp_no']] ?? 'Unknown employee';
            
            if ((!empty($l['am_in']) && $l['am_in'] !='00:00:00') 
                && (!empty($l['am_out']) && $l['am_out'] !='00:00:00')) 
                    $row['hrs_worked'] = timeDiffMinutes($l['am_in'], $l['am_out']);

            if ((!empty($l['pm_in']) && $l['pm_in'] !='00:00:00') 
                && (!empty($l['pm_out']) && $l['pm_out'] !='00:00:00'))         
                    $row['hrs_worked'] += timeDiffMinutes($l['pm_in'], $l['pm_out']);

            $row['late'] = computeLateMinutes($l['am_in'], $working_hours['in_am'], $grace_period)
                + computeLateMinutes($l['pm_in'], $working_hours['in_pm'], $grace_period);
            $row['late'] *= $this->holidayLateMultiplier($holidayTypes[$row['date']] ?? null);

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
            'period' => view('payroll/tab', [
                'result' => $dtr,
                'grace_period' => $grace_period,
                'working_hours' => $working_hours,
                'keep_next_enabled' => true,
            ]),
            'payroll_id'=>$payroll_id
        ]);
    } 
    
    public function search()
    {
        return redirect()->to(base_url('/dtr?search=' . $this->request->getVar('search')));
    }

    public function sanitizeDTR($payroll_id, $payroll_type, $dates, array $selectedEmployeeIds = [], bool $updateBlankRows = false)
    {
        if ($dates === []) {
            return ['inserted' => 0, 'updated' => 0];
        }

        $payroll = $this->payrollModel->find((int) $payroll_id);
        if (! $payroll || (! isSuperAdmin() && (int) $payroll['company_id'] !== (int) session()->get('company_id'))) {
            throw new \RuntimeException('Payroll record not found.');
        }
        $companyId = (int) $payroll['company_id'];
        $company = $this->companyModel->find($companyId);
        if (! $company) {
            throw new \RuntimeException('Payroll company settings could not be loaded.');
        }

        $frequency = $payroll_type === 'bi-monthly' ? 'semi-monthly' : $payroll_type;
        $start = $dates[0] . ' 00:00:00';
        $end = (new DateTime(end($dates)))->modify('+1 day')->format('Y-m-d 00:00:00');
        $logsQuery = $this->dtruploaddetailModel
            ->select('dtr_detail.bio_emp_no, dtr_detail.timestamp, employees.id AS employee_id, employees.first_name, employees.last_name')
            ->join('dtr', 'dtr.id = dtr_detail.dtr_id')
            ->join('employees', 'employees.bio_id = dtr_detail.bio_emp_no AND employees.company_id = dtr.company_id')
            ->join('employee_compensation', 'employee_compensation.employee_id = employees.id')
            ->where('dtr.company_id', $companyId)
            ->where('employee_compensation.pay_frequency', $frequency)
            ->where('dtr_detail.timestamp >=', $start)
            ->where('dtr_detail.timestamp <', $end)
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC')
            ->orderBy('dtr_detail.timestamp', 'ASC');

        if ($selectedEmployeeIds !== []) {
            $logsQuery->whereIn('employees.id', $selectedEmployeeIds);
        }

        $logs = $logsQuery->findAll();
        $dayPunches = [];
        $workHours = [
            'am_in' => (int) date('H', strtotime($company['in_am'])),
            'am_out' => (int) date('H', strtotime($company['out_am'])),
            'pm_in' => (int) date('H', strtotime($company['in_pm'])),
            'pm_out' => (int) date('H', strtotime($company['out_pm'])),
        ];

        foreach ($logs as $log) {
            $bioId = (string) $log['bio_emp_no'];
            $date = substr($log['timestamp'], 0, 10);
            $time = strtotime($log['timestamp']);
            $hour = (int) date('H', $time);
            $dayPunches[$date][$bioId] ??= ['am_in' => null, 'am_out' => null, 'pm_in' => null, 'pm_out' => null];

            if (($hour >= $workHours['am_in'] && $hour <= $workHours['am_out']) || $hour < $workHours['am_in']) {
                $dayPunches[$date][$bioId]['am_in'] ??= $time;
                if ($dayPunches[$date][$bioId]['am_in'] !== $time) {
                    $dayPunches[$date][$bioId]['am_out'] = $time;
                }
            }
            if ($hour >= $workHours['pm_in'] && $hour <= $workHours['pm_out']) {
                $dayPunches[$date][$bioId]['pm_in'] ??= $time;
                if ($dayPunches[$date][$bioId]['pm_in'] !== $time) {
                    $dayPunches[$date][$bioId]['pm_out'] = $time;
                }
            }
        }

        $existingRows = $this->payrolldtrModel
            ->select('id, date, emp_no, am_in, am_out, pm_in, pm_out, is_absent')
            ->where('payroll_id', (int) $payroll_id)
            ->where('date >=', $dates[0])
            ->where('date <=', end($dates))
            ->findAll();
        $existingByKey = [];
        foreach ($existingRows as $existingRow) {
            $existingByKey[$existingRow['date'] . '|' . (string) $existingRow['emp_no']] = $existingRow;
        }

        $rows = $updates = [];
        foreach ($dayPunches as $date => $employees) {
            foreach ($employees as $bioId => $punches) {
                $rowData = [
                    'payroll_id' => $payroll_id,
                    'date' => $date,
                    'emp_no' => $bioId,
                    'am_in' => $punches['am_in'] ? date('H:i', $punches['am_in']) : null,
                    'am_out' => $punches['am_out'] ? date('H:i', $punches['am_out']) : null,
                    'pm_in' => $punches['pm_in'] ? date('H:i', $punches['pm_in']) : null,
                    'pm_out' => $punches['pm_out'] ? date('H:i', $punches['pm_out']) : null,
                    'hrs_worked' => 0,
                    'late' => 0,
                    'undertime' => 0,
                ];
                $key = $date . '|' . (string) $bioId;
                if (isset($existingByKey[$key])) {
                    $existingRow = $existingByKey[$key];
                    if (! empty($existingRow['is_absent'])) {
                        continue;
                    }
                    $mergedRow = ['id' => (int) $existingRow['id']];
                    $hasMergedPunch = false;
                    foreach (['am_in', 'am_out', 'pm_in', 'pm_out'] as $field) {
                        $existingPunch = trim((string) ($existingRow[$field] ?? ''));
                        $newPunch = trim((string) ($rowData[$field] ?? ''));
                        $hasExistingPunch = ! in_array($existingPunch, ['', '00:00', '00:00:00'], true);
                        $hasNewPunch = ! in_array($newPunch, ['', '00:00', '00:00:00'], true);

                        // Fetching newly uploaded or manual logs should fill a missing
                        // slot without replacing a punch that payroll already contains.
                        if (! $hasExistingPunch && $hasNewPunch) {
                            $mergedRow[$field] = $newPunch;
                            $hasMergedPunch = true;
                        } else {
                            $mergedRow[$field] = $existingRow[$field] ?? null;
                        }
                    }
                    if ($updateBlankRows && $hasMergedPunch) {
                        $updates[] = $mergedRow;
                    }
                    continue;
                }
                $rows[] = $rowData;
            }
        }

        if ($rows !== [] && $this->payrolldtrModel->insertBatch($rows) === false) {
            throw new \RuntimeException('Payroll attendance rows could not be saved.');
        }
        if ($updates !== [] && $this->payrolldtrModel->updateBatch($updates, 'id') === false) {
            throw new \RuntimeException('Blank payroll attendance rows could not be updated.');
        }

        return ['inserted' => count($rows), 'updated' => count($updates)];
    }

    public function markDtrAbsent()
    {
        $payrollId = (int) $this->request->getPost('payroll_id');
        $rowId = (int) $this->request->getPost('row_id');
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        if ($payrollId <= 0 || $rowId <= 0) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'DTR row not found.'], 400);
        }

        $payrollQuery = $this->payrollModel;
        if (! isCompanyWideAdmin()) {
            $payrollQuery->where('company_id', $companyId);
        }
        $payroll = $payrollQuery->find($payrollId);
        if (! $payroll) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll not found.'], 404);
        }
        if (in_array($payroll['status'] ?? 'Draft', ['Finalized', 'Paid'], true)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'This payroll period is locked.'], 409);
        }

        $row = $this->payrolldtrModel
            ->where('id', $rowId)
            ->where('payroll_id', $payrollId)
            ->first();
        if (! $row) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'DTR row not found in this payroll.'], 404);
        }

        $updated = $this->payrolldtrModel->update($rowId, [
            'am_in' => '00:00:00',
            'am_out' => '00:00:00',
            'pm_in' => '00:00:00',
            'pm_out' => '00:00:00',
            'hrs_worked' => 0,
            'late' => 0,
            'undertime' => 0,
            'is_absent' => 1,
        ]);
        if (! $updated) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'DTR row could not be marked absent.'], 500);
        }

        return $this->csrfJsonResponse(['status' => 'success', 'date' => $row['date']]);
    }

    public function compute2(){
        $data= (array) $this->request->getJSON()[0];      

        $company =  $this->companyModel->find(session()->get('company_id'));
        $metrics = $this->calculateDtrMetrics([
            'am_in' => $data['am_in'],
            'am_out' => $data['am_out'],
            'pm_in' => $data['pm_in'],
            'pm_out' => $data['pm_out']
        ], $company);
        $holiday = ! empty($data['date']) ? $this->holidayModel->isHoliday((string) $data['date']) : null;
        $metrics['late'] *= $this->holidayLateMultiplier($holiday['type'] ?? null);

        return $this->response->setJSON([
            'hours_worked' => $metrics['hours_worked'],
            'late_hours' => $metrics['late'],
            'undertime_hours' => $metrics['undertime'],
            'status'    => 'success'
        ]);
    }

    public function storeDTR()
    {
        $rows = $this->request->getJSON();

        if (! is_iterable($rows)) {
            return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Invalid payroll attendance data.'], 400);
        }
        $payrolls = [];
        $companies = [];
        foreach ($rows as $row) {
            $payrollId = (int) ($row->payroll_id ?? 0);
            $payroll = $payrolls[$payrollId] ?? ($payrollId > 0 ? $this->payrollModel->find($payrollId) : null);
            if (! $payroll || (! isSuperAdmin() && (int) $payroll['company_id'] !== (int) session()->get('company_id'))) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll record not found.'], 404);
            }
            $payrolls[$payrollId] = $payroll;
            $companyId = (int) $payroll['company_id'];
            if (! isset($companies[$companyId])) {
                $companies[$companyId] = $this->companyModel->find($companyId);
            }
            if (! $companies[$companyId]) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll company settings could not be loaded.'], 422);
            }
            $rowId = (int) ($row->id ?? 0);
            if ($rowId > 0 && $this->payrolldtrModel->where('id', $rowId)->where('payroll_id', $payrollId)->countAllResults() === 0) {
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Payroll attendance row not found.'], 404);
            }
        }

        $toInsert = [];
        $toUpdate = [];


        //getValueByName($data, 'document_no')

        if (! empty($rows)) {
            foreach ($rows as $row) {
                $payrollId = (int) $row->payroll_id;
                $companyId = (int) $payrolls[$payrollId]['company_id'];
                $punches = [
                    'am_in' => trim((string) ($row->am_in ?? '')),
                    'am_out' => trim((string) ($row->am_out ?? '')),
                    'pm_in' => trim((string) ($row->pm_in ?? '')),
                    'pm_out' => trim((string) ($row->pm_out ?? '')),
                ];
                $metrics = $this->calculateDtrMetrics($punches, $companies[$companyId]);
                $rowData = [
                    'payroll_id'            => $row->payroll_id,
                    'date'                  => $row->date,
                    'emp_no'                => $row->emp_no,                   
                    'am_in'                 => $punches['am_in'],
                    'am_out'                => $punches['am_out'],
                    'pm_in'                 => $punches['pm_in'],
                    'pm_out'                => $punches['pm_out'],
                    'hrs_worked'            => $metrics['hours_worked'],
                    'late'                  => $metrics['late'],
                    'undertime'             => $metrics['undertime'],
                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $rowData;
                } else {
                    $rowData['id'] = (int) $row->id;
                    $toUpdate[] = $rowData;
                }
            }

            $db = \Config\Database::connect();
            $db->transBegin();
            try {
                if (! empty($toInsert) && $this->payrolldtrModel->insertBatch($toInsert) === false) {
                    throw new \RuntimeException('New attendance rows could not be saved.');
                }
                if (! empty($toUpdate) && $this->payrolldtrModel->updateBatch($toUpdate, 'id') === false) {
                    throw new \RuntimeException('Attendance changes could not be saved.');
                }
                if ($db->transStatus() === false) {
                    throw new \RuntimeException('Attendance save transaction failed.');
                }
                $db->transCommit();
            } catch (\Throwable $exception) {
                $db->transRollback();
                log_message('error', 'Payroll DTR save failed: {message}', ['message' => $exception->getMessage()]);
                return $this->csrfJsonResponse(['status' => 'error', 'msg' => 'Attendance changes could not be saved.'], 500);
            }
        }

        return $this->csrfJsonResponse(['status' => 'success', 'saved_rows' => count($rows)]);
    }

    private function calculateDtrMetrics(array $punches, array $company): array
    {
        $hasPunch = static fn (string $time): bool => ! in_array(trim($time), ['', '00:00', '00:00:00'], true);
        $amIn = trim((string) ($punches['am_in'] ?? ''));
        $amOut = trim((string) ($punches['am_out'] ?? ''));
        $pmIn = trim((string) ($punches['pm_in'] ?? ''));
        $pmOut = trim((string) ($punches['pm_out'] ?? ''));
        $punches = ['am_in' => $amIn, 'am_out' => $amOut, 'pm_in' => $pmIn, 'pm_out' => $pmOut];

        $workingHours = [
            'in_am' => $company['in_am'],
            'out_am' => $company['out_am'],
            'in_pm' => $company['in_pm'],
            'out_pm' => $company['out_pm'],
        ];
        $sanitized = sanitizeLogs($punches, (int) $company['grace_period'], $workingHours);

        $hoursWorked = 0;
        if ($hasPunch($amIn) && $hasPunch($amOut)) {
            $hoursWorked += timeDiffMinutes($sanitized['am_in'], $sanitized['am_out']);
        }
        if ($hasPunch($pmIn) && $hasPunch($pmOut)) {
            $hoursWorked += timeDiffMinutes($sanitized['pm_in'], $sanitized['pm_out']);
        }

        $late = ($hasPunch($amIn) ? computeLateMinutes($amIn, $company['in_am'], (int) $company['grace_period']) : 0)
            + ($hasPunch($pmIn) ? computeLateMinutes($pmIn, $company['in_pm'], (int) $company['grace_period']) : 0);
        $undertime = computeTotalUndertimeMinutes([
            'am_out' => $hasPunch($amOut) ? $amOut : '',
            'pm_out' => $hasPunch($pmOut) ? $pmOut : '',
        ], [
            'am_out' => $company['out_am'],
            'pm_out' => $company['out_pm'],
        ]);

        return [
            'hours_worked' => max(0, $hoursWorked),
            'late' => $late,
            'undertime' => $undertime,
        ];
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
