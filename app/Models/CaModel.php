<?php

namespace App\Models;

use CodeIgniter\Model;

class CaModel extends Model
{
    protected $table = 'ca';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','date_issued','amount','reason','time_end','details','status',
        'added_by','date_added','updated_by','date_updated'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('ca.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                ->join('employees e','e.id=ca.employee_id')
                ->like('e.last_name', $searchTerm)
                ->orLike('e.first_name', $searchTerm)
                ->orLike('e.middle_name', $searchTerm)                
                ->orderBy('ca.date_issued','DESC')    
                ->orderBy('e.last_name','ASC')
                ->orderBy('e.first_name','ASC')
                ->orderBy('e.middle_name','ASC');

        }else{
            return $this->select('ca.*, CONCAT(e.last_name,", ",e.first_name," ",e.middle_name) AS employee_name')
                ->join('employees e','e.id=ca.employee_id')                               
                ->orderBy('ca.date_issued','DESC')    
                ->orderBy('e.last_name','ASC')
                ->orderBy('e.first_name','ASC')
                ->orderBy('e.middle_name','ASC');
        }
        return $this; // No search term, return all records
    }
}
