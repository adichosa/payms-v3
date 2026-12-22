<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeRankingPeriodModel extends Model
{
    protected $table = 'employee_ranking_periods';
    protected $primaryKey = 'id';
    protected $allowedFields = ['company_id', 'title', 'period_start', 'period_end', 'created_by', 'created_at'];
}
