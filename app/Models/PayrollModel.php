<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class PayrollModel extends Model
{
    protected $table      = 'payroll';
    protected $allowedFields = [
        'id', 'company_id','date_created',
        'from', 'to', 'payroll_type',
        'include_contributions', 'selected_contributions', 'selected_employee_ids', 'dtr_generated', 'net', 'status',
        'created_at','created_by','modified_by','modified_at'
    ];

    public function search($searchTerm = '')
    {
        $builder = $this->select('*');
        if (! isCompanyWideAdmin()) {
            $builder->where('company_id', session()->get('company')['id'] ?? session()->get('company_id'));
        }

        if (! empty($searchTerm)) {
            $builder->like('date_created', $searchTerm);
        }

        return $builder->orderBy('date_created', 'DESC');
    }

    public function isDuplicate($type, $from, $to)
    {
        $companyId = session()->get('company')['id'] ?? session()->get('company_id') ?? 0;

        return $this->where('payroll_type', $type)
            ->where('from', $from)
            ->where('to', $to)
            ->where('company_id', $companyId)
            ->countAllResults() > 0;
    }

    
}
