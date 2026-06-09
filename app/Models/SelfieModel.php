<?php

namespace App\Models;
use CodeIgniter\Model;

class SelfieModel extends Model
{
    protected $table = 'selfies';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'image_path',
        'employee_name',
        'latitude',
        'longitude',
        'location',
        'created_at',
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')                
                ->like('selfies.created_at', $searchTerm)    
                ->orLike('selfies.employee_name', $searchTerm) 
                ->orderBy('created_at','DESC')
                ->orderBy('employee_name','ASC');

        }else{
             return $this->select('*')     
                ->orderBy('created_at','DESC')
                ->orderBy('employee_name','ASC');
        }
        return $this; // No search term, return all records
    }

}
