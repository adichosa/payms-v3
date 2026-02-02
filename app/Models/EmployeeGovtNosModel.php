<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeGovtNosModel extends Model
{
    protected $table = 'employee_govt_nos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id','sss_no','philhealth_no',
        'pag_ibig_no','tin_no',
        'lto_no','lto_exp','prc_no','prc_exp'
    ];
    
}
