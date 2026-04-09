<?php
namespace App\Models;
use CodeIgniter\Model;

class PhilhealthModel extends Model
{
    protected $table = 'philhealth';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_share','employer_share','rate',
        'added_by','date_added','updated_by','date_updated'
    ];    
}
