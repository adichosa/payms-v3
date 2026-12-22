<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class DtrUploadModel extends Model
{
    protected $table      = 'dtr';
    protected $allowedFields = [
        'id',
        'upload_date',
        'source_file',
        'company_id'
        
        
    ];

    public function search($searchTerm = '')
    {
        $builder = $this->select('*');
        if (! isCompanyWideAdmin()) {
            $builder->where('company_id', session()->get('company')['id'] ?? session()->get('company_id'));
        }

        if (! empty($searchTerm)) {
            $builder->like('upload_date', $searchTerm);
        }

        return $builder->orderBy('upload_date', 'DESC');
    }

    
}
