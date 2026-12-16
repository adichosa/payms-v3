<?php

namespace App\Models;

use CodeIgniter\Model;

class PerformanceReviewItemModel extends Model
{
    protected $table      = 'performance_review_items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'review_id', 'criterion_code', 'criterion_label', 'rating', 'evidence',
    ];
}
