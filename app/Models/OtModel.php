<?php

namespace App\Models;

use CodeIgniter\Model;

class OtModel extends Model
{
    protected $table = 'ot';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'doc_no','rev_no','effectivity_date','date',
        'employee_id','date_of_ot','start_time','end_time',
        'reason_for_ot','desc_of_work_to_be_completed',
        'impact_of_non_approval','requested_by',
        'date_requested','approved_by','date_approved',
        'reviewed_by','date_reviewed','status'
    ];

    public function search($searchTerm = '') 
    {

        $builder = $this->select('ot.*, employees.last_name, employees.first_name, employees.middle_name')
            ->join('employees', 'employees.id=ot.employee_id');
        if (! isSuperAdmin()) {
            $builder->where('employees.company_id', (int) session()->get('company_id'));
        }
        if (! empty($searchTerm)) {
            $builder->groupStart()
                ->like('employees.last_name', $searchTerm)
                ->orLike('employees.first_name', $searchTerm)
                ->groupEnd();
        }
        return $builder->orderBy('ot.date', 'DESC')
            ->orderBy('employees.last_name')
            ->orderBy('employees.first_name');
    }
}
