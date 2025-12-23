<?php

namespace App\Models;
use CodeIgniter\Model;

class FormModel extends Model
{
    protected $table = 'forms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];

    public function search_by($field,$value)
    {
        return $this->like($field, $value);
        
    }
}
