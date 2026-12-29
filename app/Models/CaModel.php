<?php

namespace App\Models;

use CodeIgniter\Model;

class CaModel extends Model
{
    protected $table = 'ca';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','date_issued','amount','reason','time_end','details','status',
        'doc_no','rev_no','effectivity_date',
        'added_by','date_added','updated_by','date_updated'
    ];

    public function search($searchTerm = '')
    {
        $builder = $this->select('ca.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
            ->join('employees e', 'e.id=ca.employee_id');
        if (! isSuperAdmin()) {
            $builder->where('e.company_id', (int) session()->get('company_id'));
        }
        if (! empty($searchTerm)) {
            $builder->groupStart()
                ->like('e.last_name', $searchTerm)
                ->orLike('e.first_name', $searchTerm)
                ->orLike('e.middle_name', $searchTerm)
                ->groupEnd();
        }
        return $builder->orderBy('ca.date_issued', 'DESC')
            ->orderBy('e.last_name', 'ASC')
            ->orderBy('e.first_name', 'ASC')
            ->orderBy('e.middle_name', 'ASC');
    }
}
