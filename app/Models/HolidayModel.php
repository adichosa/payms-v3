<?php

namespace App\Models;

use CodeIgniter\Model;

class HolidayModel extends Model
{
    protected $table = 'holidays';
    protected $allowedFields = ['name', 'date', 'type', 'is_recurring'];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')                
                ->like('name', $searchTerm)                    
                ->orLike('type', $searchTerm)
                ->orderBy('name','ASC');

        }
        return $this; // No search term, return all records
    }
}
