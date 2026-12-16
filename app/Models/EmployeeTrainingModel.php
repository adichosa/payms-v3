<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeTrainingModel extends Model
{
    protected $table      = 'employee_trainings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_id', 'training_title', 'provider', 'category',
        'start_date', 'end_date', 'duration_hours', 'delivery_type',
        'status', 'certificate_url', 'notes', 'created_by', 'updated_by',
        'created_at', 'updated_at',
    ];
}
