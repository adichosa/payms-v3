<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeBenefitModel extends Model
{
    protected $table = 'employee_benefits';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','name','frequency',
        'amount'
    ];
    
}
