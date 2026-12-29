<?php

namespace App\Models;

use CodeIgniter\Model;

class PayrollSummaryModel extends Model
{
    protected $table = 'payroll_summary';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'payroll_id', 'employee_id',
        'pagibig_employer', 'pagibig_employee',
        'sss_employer', 'sss_employee',
        'philhealth_employer', 'philhealth_employee',
        'hdmf_loan', 'sss_loan', 'ca_payment', 'withholding_tax',
        'late_grace_minutes', 'late_grace_reason', 'late_grace_updated_by',
        'basic_salary_earned',
        'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
