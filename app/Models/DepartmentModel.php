<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code','name'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')                
                ->like('code', $searchTerm)                    
                ->orLike('name', $searchTerm)
                ->orderBy('code','ASC')
                ;

        }
        return $this; // No search term, return all records
    }
}
