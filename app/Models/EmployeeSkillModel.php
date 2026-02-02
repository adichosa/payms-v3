<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeSkillModel extends Model
{
    protected $table = 'employee_skills';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','skill'
    ];
    
}
