<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveModel extends Model
{
    protected $table = 'leaves';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'document_no','revision_no','effectivity_date','date_requested',
        'date_needed','project_id','jo_id','requested_by',
        'prepared_by','approved_by','purpose','created_by','rs_no',
        'gas_station_id','equipment_id','equipment_operator_id'
    ];

    public function search($searchTerm = '')
    {
        // if (!empty($searchTerm)) {           

        //     return $this->select('rs.*, projects.code')
        //         ->join('projects','projects.id=rs.project_id')
        //         ->like('rs.rs_no', $searchTerm)
        //         ->orLike('projects.code', $searchTerm)
        //         ->orderBy('rs.date_requested','DESC');

        // }else{
        //     return $this->select('rs.*, projects.code')
        //         ->join('projects','projects.id=rs.project_id')                
        //         ->orderBy('rs.date_requested','DESC');
        // }
        return $this; // No search term, return all records
    }
}
