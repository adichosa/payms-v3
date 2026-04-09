<?php
namespace App\Models;
use CodeIgniter\Model;

class SssModel extends Model
{
    protected $table = 'sss';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'salary_from','salary_to','employee_share','employer_share','ec',
        'added_by','date_added','updated_by','date_updated'
    ];    
}
