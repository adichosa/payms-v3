<?php

namespace App\Controllers;

class DataMaintenance extends BaseController
{
    /** Tables are deliberately allow-listed. Child tables are always cleared before their headers. */
    private const TABLES = [
        'leaves' => ['label' => 'Leave requests', 'group' => 'Employee transactions'],
        'ot' => ['label' => 'Overtime requests', 'group' => 'Employee transactions'],
        'ca' => ['label' => 'Cash advances', 'group' => 'Employee transactions'],
        'field_assignment' => ['label' => 'Field assignments', 'group' => 'Employee transactions'],
        'selfies' => ['label' => 'Selfies', 'group' => 'Employee transactions'],
        'dtr_detail' => ['label' => 'Biometric log details', 'group' => 'Biometric logs'],
        'dtr' => ['label' => 'Biometric log uploads', 'group' => 'Biometric logs'],
        'payroll_dtr' => ['label' => 'Payroll attendance details', 'group' => 'Payroll'],
        'payroll_summary' => ['label' => 'Payroll summaries', 'group' => 'Payroll'],
        'payroll_retro_adjustments' => ['label' => 'Payroll retro adjustments', 'group' => 'Payroll'],
        'employee_government_loans' => ['label' => 'Employee government loan balances', 'group' => 'Loan setup'],
        'payroll' => ['label' => 'Payroll periods', 'group' => 'Payroll'],
        'performance_review_items' => ['label' => 'Performance review details', 'group' => 'Performance reviews'],
        'performance_reviews' => ['label' => 'Performance reviews', 'group' => 'Performance reviews'],
    ];

    private const CHILDREN = [
        'dtr' => ['dtr_detail'],
        'payroll' => ['payroll_dtr', 'payroll_summary', 'payroll_retro_adjustments'],
        'performance_reviews' => ['performance_review_items'],
    ];

    public function index()
    {
        if (! isAdminUser()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $db = db_connect();
        $tables = [];
        foreach (self::TABLES as $name => $info) {
            if ($db->tableExists($name)) {
                $tables[$name] = $info + ['count' => $db->table($name)->countAllResults()];
            }
        }

        return view('data_maintenance/index', [
            'tables' => $tables,
            'page_name' => 'Data Maintenance',
            'title' => 'Data Maintenance',
        ]);
    }

    public function clear()
    {
        if (! isAdminUser()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $selected = $this->request->getPost('tables');
        if (! is_array($selected) || $selected === []) {
            return redirect()->back()->with('error', 'Select at least one table to clear.');
        }

        $available = array_keys(self::TABLES);
        foreach ($selected as $table) {
            if (! is_string($table) || ! in_array($table, $available, true)) {
                return redirect()->back()->with('error', 'The selected table list is invalid.');
            }
        }

        // Clearing a header also clears its dependent details, even when only the header was checked.
        $toClear = array_fill_keys($selected, true);
        foreach ($selected as $table) {
            foreach (self::CHILDREN[$table] ?? [] as $child) {
                $toClear[$child] = true;
            }
        }
        // The allow-list order is child-first, so headers are removed only after their details.
        $ordered = array_values(array_filter(array_keys(self::TABLES), static fn ($table) => isset($toClear[$table])));
        $db = db_connect();
        $db->transStart();
        foreach ($ordered as $table) {
            if (isset(self::TABLES[$table]) && $db->tableExists($table)) {
                $db->table($table)->emptyTable();
            }
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'The selected data could not be cleared. No changes were committed.');
        }

        return redirect()->to(base_url('admin/data-maintenance'))->with('success', 'Selected data was cleared.');
    }
}
