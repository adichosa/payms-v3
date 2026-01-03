<?php

namespace App\Models;

use CodeIgniter\Model;

class PositionModel extends Model
{
    protected $table = 'positions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'code','name'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')                
                ->like('positions.code', $searchTerm)                    
                ->orLike('positions.name', $searchTerm)
                ->orderBy('code','ASC')
                ;

        }
        return $this; // No search term, return all records
    }
}
