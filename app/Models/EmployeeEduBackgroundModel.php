<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeEduBackgroundModel extends Model
{
    protected $table = 'employee_edu_background';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','level','school',
        'year_attended','course'
    ];   
    
}
