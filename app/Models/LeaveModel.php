<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveModel extends Model
{
    protected $table = 'leaves';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'doc_no','rev_no','effectivity_date','leave_type',
        'start_date','end_date','reason','supporting_docs',
        'leave_status','comments','supervisor','supervisor_date',
        'hro','hro_date','equipment_operator_id',
        'employee_id','date','ndays'
    ];

    public function search($searchTerm = '')
    {
        $builder = $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
            ->join('employees', 'employees.id=leaves.employee_id');
        if (! isSuperAdmin()) {
            $builder->where('employees.company_id', (int) session()->get('company_id'));
        }
        if (! empty($searchTerm)) {
            $builder->groupStart()
                ->like('employees.last_name', $searchTerm)
                ->orLike('employees.first_name', $searchTerm)
                ->groupEnd();
        }
        return $builder->orderBy('leaves.start_date', 'DESC')
            ->orderBy('employees.last_name')
            ->orderBy('employees.first_name');
    }
}
