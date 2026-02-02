<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeEmploymentDetailsModel extends Model
{
    protected $table = 'employee_employment_details';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','status','date_hired',
        'regularization_date','position_id',
        'department_id','immediate_supervisor',
        'work_location','employment_type',
        'work_schedule'
    ];
    
}
