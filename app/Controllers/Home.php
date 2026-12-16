<?php

namespace App\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\EmployeeModel;


class Home extends BaseController
{
    protected $employeeModel;
   

    public function __construct()    {
        
        $this->employeeModel = new EmployeeModel();
    }

    public function index(): string
    {
        $data['page_name'] = "Dashboard";
        if(session()->get('role_id')==1 || session()->get('role_id')==4){  
            $data['title'] = 'Dashboard';
            $data['analytics'] = $this->dashboardAnalytics();
            return view('dashboard', $data);
        }else{
            $data['title'] = '';
            return view('dashboard-regular',$data);
        }
    }

    private function dashboardAnalytics(): array
    {
        $db = \Config\Database::connect();
        $roleId = (int) session()->get('role_id');
        $companyId = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
        $scopeCompany = static function ($builder, string $column) use ($roleId, $companyId) {
            if ($roleId !== 4) {
                $builder->where($column, $companyId);
            }
            return $builder;
        };

        $employeeCountQuery = $scopeCompany($db->table('employees'), 'company_id');
        $employeeCount = (int) $employeeCountQuery->countAllResults();

        $employmentQuery = $db->table('employees AS e')
            ->select("COALESCE(NULLIF(eed.status, ''), 'Not set') AS label, COUNT(*) AS total", false)
            ->join('employee_employment_details AS eed', 'eed.employee_id = e.id', 'LEFT')
            ->groupBy('eed.status');
        $employmentQuery = $scopeCompany($employmentQuery, 'e.company_id');
        $employmentStatus = $employmentQuery->get()->getResultArray();

        $payrollStatusQuery = $db->table('payroll')
            ->select("COALESCE(NULLIF(status, ''), 'Draft') AS label, COUNT(*) AS total", false)
            ->groupBy('status');
        $payrollStatusQuery = $scopeCompany($payrollStatusQuery, 'company_id');
        $payrollStatuses = $payrollStatusQuery->get()->getResultArray();

        $payrollQuery = $db->table('payroll')
            ->select('id, `from` AS period_from, `to` AS period_to, payroll_type, status, net', false)
            ->orderBy('`to`', 'DESC', false)
            ->limit(6);
        $payrollQuery = $scopeCompany($payrollQuery, 'company_id');
        $payrollPeriods = array_reverse($payrollQuery->get()->getResultArray());
        $payrollIds = array_map('intval', array_column($payrollPeriods, 'id'));

        $attendanceByPayroll = [];
        $contributionsByPayroll = [];
        if ($payrollIds !== []) {
            $attendanceByPayroll = $db->table('payroll_dtr')
                ->select('payroll_id, SUM(hrs_worked) AS hours_worked, SUM(late) AS late_minutes')
                ->whereIn('payroll_id', $payrollIds)
                ->groupBy('payroll_id')->get()->getResultArray();
            $attendanceByPayroll = array_column($attendanceByPayroll, null, 'payroll_id');

            $contributionRows = $db->table('payroll_summary AS ps')
                ->select('ps.payroll_id, SUM(COALESCE(ps.sss_employee, 0) + COALESCE(ps.sss_employer, 0)) AS sss, SUM(COALESCE(ps.philhealth_employee, 0) + COALESCE(ps.philhealth_employer, 0)) AS philhealth, SUM(COALESCE(ps.pagibig_employee, 0) + COALESCE(ps.pagibig_employer, 0)) AS pagibig')
                ->whereIn('ps.payroll_id', $payrollIds)
                ->groupBy('ps.payroll_id')->get()->getResultArray();
            $contributionsByPayroll = array_column($contributionRows, null, 'payroll_id');
        }

        $labels = $netValues = $hoursValues = $lateValues = $sssValues = $philhealthValues = $pagibigValues = [];
        foreach ($payrollPeriods as $period) {
            $id = (int) $period['id'];
            $from = date('M j', strtotime($period['period_from']));
            $to = date('M j, Y', strtotime($period['period_to']));
            $labels[] = $from . ' – ' . $to;
            $netValues[] = (float) ($period['net'] ?? 0);
            $hoursValues[] = (float) ($attendanceByPayroll[$id]['hours_worked'] ?? 0);
            $lateValues[] = (float) ($attendanceByPayroll[$id]['late_minutes'] ?? 0);
            $sssValues[] = (float) ($contributionsByPayroll[$id]['sss'] ?? 0);
            $philhealthValues[] = (float) ($contributionsByPayroll[$id]['philhealth'] ?? 0);
            $pagibigValues[] = (float) ($contributionsByPayroll[$id]['pagibig'] ?? 0);
        }

        $leaveQuery = $db->table('leaves AS l')
            ->select("COALESCE(NULLIF(l.leave_status, ''), 'Not set') AS label, COUNT(*) AS total", false)
            ->join('employees AS e', 'e.id = l.employee_id')
            ->groupBy('l.leave_status');
        $leaveQuery = $scopeCompany($leaveQuery, 'e.company_id');
        $leaveStatuses = $leaveQuery->get()->getResultArray();

        $pendingLeavesQuery = $db->table('leaves AS l')
            ->join('employees AS e', 'e.id = l.employee_id')
            ->where('l.leave_status', 'pending');
        $pendingLeavesQuery = $scopeCompany($pendingLeavesQuery, 'e.company_id');
        $pendingLeaves = (int) $pendingLeavesQuery->countAllResults();

        $openPayrolls = 0;
        foreach ($payrollStatuses as $status) {
            if (in_array(strtolower((string) $status['label']), ['draft', 'reviewed'], true)) {
                $openPayrolls += (int) $status['total'];
            }
        }

        return [
            'employee_count' => $employeeCount,
            'pending_leaves' => $pendingLeaves,
            'open_payrolls' => $openPayrolls,
            'payroll_labels' => $labels,
            'payroll_net' => $netValues,
            'attendance_hours' => $hoursValues,
            'attendance_late' => $lateValues,
            'employment_status' => $employmentStatus,
            'payroll_status' => $payrollStatuses,
            'leave_status' => $leaveStatuses,
            'sss' => $sssValues,
            'philhealth' => $philhealthValues,
            'pagibig' => $pagibigValues,
        ];
    }

    
}

