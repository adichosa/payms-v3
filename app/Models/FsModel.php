<?php

namespace App\Models;

use CodeIgniter\Model;

class FsModel extends Model
{
    protected $table = 'field_assignment';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','date','no','time_started','time_end','details',
        'requested_by', 'approved_by',
        'added_by','date_added','updated_by','date_updated'
    ];

    public function search($searchTerm = '')
    {
        //Admin can access all Fields Assignments
        if(session()->get('role_id')==1 || session()->get('role_id')==4){

            if (!empty($searchTerm)) {          

                return $this->select('field_assignment.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                    ->join('employees e','e.id=field_assignment.employee_id')
                    ->like('e.last_name', $searchTerm)
                    ->orLike('e.first_name', $searchTerm)
                    ->orLike('e.middle_name', $searchTerm)
                    // ->orLike('field_assignment.date', $searchTerm)
                    ->orderBy('field_assignment.date','DESC')    
                    ->orderBy('e.last_name','ASC')
                    ->orderBy('e.first_name','ASC')
                    ->orderBy('e.middle_name','ASC');

            }else{
                return $this->select('field_assignment.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                    ->join('employees e','e.id=field_assignment.employee_id')                             
                    ->orderBy('field_assignment.date','DESC')    
                    ->orderBy('e.last_name','ASC')
                    ->orderBy('e.first_name','ASC')
                    ->orderBy('e.middle_name','ASC');
            }

        //Current logged-in non-admin users can only see their overtimes
        }else{
            if (!empty($searchTerm)) {          

                return $this->select('field_assignment.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                    ->join('employees e','e.id=field_assignment.employee_id')
                    ->where('e.id', session()->get('employee_id'))
                    ->orderBy('field_assignment.date','DESC')    
                    ->orderBy('e.last_name','ASC')
                    ->orderBy('e.first_name','ASC')
                    ->orderBy('e.middle_name','ASC');

            }else{
                return $this->select('field_assignment.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                    ->join('employees e','e.id=field_assignment.employee_id')    
                    ->where('e.id', session()->get('employee_id'))                         
                    ->orderBy('field_assignment.date','DESC')    
                    ->orderBy('e.last_name','ASC')
                    ->orderBy('e.first_name','ASC')
                    ->orderBy('e.middle_name','ASC');
            }
        }

        return $this; // No search term, return all records
    }
}
