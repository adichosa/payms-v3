<?php
namespace App\Models;
use CodeIgniter\Model;

class PagibigModel extends Model
{
    protected $table = 'pag_ibig';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_share','employer_share',
        'added_by','date_added','updated_by','date_updated'
    ];    
}
