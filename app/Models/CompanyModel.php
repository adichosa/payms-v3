<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'companies';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_code','company_name'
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
