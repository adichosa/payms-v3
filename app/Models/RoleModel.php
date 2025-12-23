<?php

namespace App\Models;
use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'privileges'];

    public function search_by($field,$value)
    {
        return $this->like($field, $value);
        
    }
}
