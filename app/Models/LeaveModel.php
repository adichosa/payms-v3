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
        'employee_id'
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
