<?php

namespace App\Models;

use CodeIgniter\Model;

class DtrUploadDetailModel extends Model
{
    protected $table = 'dtr_detail';
    protected $allowedFields = [
        'id', 'bio_emp_no', 'timestamp', 'field1', 'field2', 'field3', 'field4', 'dtr_id', 'manual',
    ];

    public function search($searchTerm = '')
    {
        if (! empty($searchTerm)) {
            return $this->select('*')
                ->like('date_uploaded', $searchTerm)
                ->orderBy('date_uploaded', 'DESC');
        }

        return $this;
    }

    public function insertOrUpdate($dtrId, array $data)
    {
        if ($dtrId <= 0 || $data === []) {
            return false;
        }

        foreach (array_chunk($data, 500) as $chunk) {
            $batch = array_map(static function (array $row) use ($dtrId): array {
                return [
                    'dtr_id' => $dtrId,
                    'bio_emp_no' => $row['bio_emp_no'],
                    'timestamp' => $row['timestamp'],
                    'field1' => $row['field1'],
                    'field2' => $row['field2'],
                    'field3' => $row['field3'],
                    'field4' => $row['field4'],
                ];
            }, $chunk);

            if ($this->insertBatch($batch) === false) {
                return false;
            }
        }

        return true;
    }

    public function isDuplicate($bioEmpNo, $timestamp)
    {
        return $this->where('bio_emp_no', $bioEmpNo)
            ->where('timestamp', $timestamp)
            ->countAllResults() > 0;
    }
}
