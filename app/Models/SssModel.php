<?php
namespace App\Models;
use CodeIgniter\Model;

class SssModel extends Model
{
    protected $table = 'sss';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'salary_from', 'salary_to',
        'regular_ss_msc', 'mpf_msc',
        'employee_regular_ss', 'employer_regular_ss',
        'employee_mpf', 'employer_mpf', 'ec',
        'employee_share', 'employer_share',
        'effective_from', 'effective_to',
        'added_by', 'date_added', 'modified_by', 'date_modified'
    ];    
}
