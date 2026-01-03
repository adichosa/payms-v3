<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_id','bio_id','employee_no',
        'first_name','middle_name','last_name',
        'nickname','gender','date_of_birth',
        'place_of_birth','civil_status','nationality',
        'religion','height','weight','name_of_children',
        'name_of_spouse','address_1','address_2',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_number',
        'emergency_contact_address',
        'phone_no','cellphone_no','email_address',
        'created_at','created_by',
        'updated_at','updated_by'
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
