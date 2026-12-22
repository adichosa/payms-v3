<?php

namespace App\Models;
use CodeIgniter\Model;

class SelfieModel extends Model
{
    protected $table = 'selfies';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'image_path',
        'company_id',
        'employee_name',
        'latitude',
        'longitude',
        'location',
        'created_at',
    ];

    public function search($searchTerm = '')
    {
        $builder = $this->select('*');
        if (! isSuperAdmin()) {
            $builder->where('company_id', (int) session()->get('company_id'));
        }
        if (! empty($searchTerm)) {
            $builder->groupStart()
                ->like('selfies.created_at', $searchTerm)
                ->orLike('selfies.employee_name', $searchTerm)
                ->groupEnd();
        }
        return $builder->orderBy('created_at', 'DESC')
            ->orderBy('employee_name', 'ASC');
    }

}
