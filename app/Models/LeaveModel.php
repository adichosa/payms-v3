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
        //Admin can access all leaves
        if(session()->get('role_id')==1 || session()->get('role_id')==4){  
            if (!empty($searchTerm)) {  
                return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                    ->join('employees','employees.id=leaves.employee_id') 
                    ->like('employees.last_name', $searchTerm)     
                    ->orLike('employees.first_name', $searchTerm)            
                    ->orderBy('leaves.start_date','DESC')
                    ->orderBy('employees.last_name')
                    ->orderBy('employees.first_name');

            }else{
                return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                    ->join('employees','employees.id=leaves.employee_id')                
                    ->orderBy('leaves.start_date','DESC')
                    ->orderBy('employees.last_name')
                    ->orderBy('employees.first_name');
            }

        //Current logged-in non-admin users can only see their leaves
        }else{
            if (!empty($searchTerm)) {  
                return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                    ->join('employees','employees.id=leaves.employee_id') 
                    ->where('employees.id', session()->get('employee_id'))  
                    ->orderBy('leaves.start_date','DESC')
                    ->orderBy('employees.last_name')
                    ->orderBy('employees.first_name');

            }else{
                return $this->select('leaves.*, employees.last_name, employees.first_name, employees.middle_name')
                    ->join('employees','employees.id=leaves.employee_id')
                    ->where('employees.id', session()->get('employee_id'))                 
                    ->orderBy('leaves.start_date','DESC')
                    ->orderBy('employees.last_name')
                    ->orderBy('employees.first_name');
            }
        }


        return $this; // No search term, return all records
    }
}
