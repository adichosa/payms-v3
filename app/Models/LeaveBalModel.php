<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveBalModel extends Model
{
    protected $table = 'leave_balances';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','year','total_leaves','created_at'
    ];

    
}
