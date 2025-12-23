<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date_requested',
        'date_needed','project_id','jo_id','requested_by',
        'prepared_by','approved_by','purpose','created_by','rs_no',
        'gas_station_id','equipment_id','equipment_operator_id'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('rs.*, projects.code')
                ->join('projects','projects.id=rs.project_id')
                ->like('rs.document_no', $searchTerm)                    
                ->orLike('rs.revision_no', $searchTerm)
                ->orLike('projects.code', $searchTerm);

        }
        return $this; // No search term, return all records
    }
}
