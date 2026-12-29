<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeCompensationModel extends Model
{
    protected $table = 'employee_compensation';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','allowances','pay_frequency',
        'bank_acc_no','tax_status','basic_pay',
        'monthly_pay','pay_rate'
    ];
    
}
