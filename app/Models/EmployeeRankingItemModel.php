<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeRankingItemModel extends Model
{
    protected $table = 'employee_ranking_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ranking_period_id', 'employee_id', 'score', 'rank_position', 'review_count'];
}
