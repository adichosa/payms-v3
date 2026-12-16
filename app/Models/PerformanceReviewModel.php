<?php

namespace App\Models;

use CodeIgniter\Model;

class PerformanceReviewModel extends Model
{
    protected $table      = 'performance_reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_id', 'employee_id', 'reviewer_user_id', 'corrects_review_id', 'period_start', 'period_end',
        'review_date', 'next_review_date', 'status', 'overall_score', 'overall_rating',
        'reviewer_summary', 'employee_comments', 'submitted_at', 'acknowledged_at',
        'acknowledged_by', 'closed_at', 'created_by', 'updated_by', 'created_at', 'updated_at',
    ];
}
