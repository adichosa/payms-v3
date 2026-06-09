<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'companies';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_code','company_name','company_email',
        'grace_period', 'in_am','out_am','in_pm','out_pm',
        'working_day_from','working_day_to'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('companies.*')
                // ->join('projects','projects.id=rs.project_id')
                ->like('company_code', $searchTerm)                    
                ->orLike('company_name', $searchTerm);
               

        }
        return $this; // No search term, return all records
    }
}
