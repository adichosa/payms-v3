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
        'employee_id','date'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            // return $this->select('rs.*, projects.code')
            //     ->join('projects','projects.id=rs.project_id')
            //     ->like('rs.rs_no', $searchTerm)
            //     ->orLike('projects.code', $searchTerm)
            //     ->orderBy('rs.date_requested','DESC');

                return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                ->join('employees','employees.id=leaves.employee_id') 
                ->like('employees.last_name', $searchTerm)     
                ->orLike('employees.first_name', $searchTerm)            
                ->orderBy('leaves.date','DESC')
                ->orderBy('employees.last_name')
                ->orderBy('employees.first_name');

        }else{
            return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                ->join('employees','employees.id=leaves.employee_id')                
                ->orderBy('leaves.date','DESC')
                ->orderBy('employees.last_name')
                ->orderBy('employees.first_name');
        }
        return $this; // No search term, return all records
    }
}
