<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class DtrUploadDetailModel extends Model
{
    protected $table      = 'dtr_detail';
    protected $allowedFields = [
        'id',
        'bio_emp_no',
        'timestamp',
        'field1',
        'field2',
        'field3',
        'field4',
        'dtr_id',
        'manual'
        
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')                
                ->like('date_uploaded', $searchTerm)                    
                // ->orLike('name', $searchTerm)
                ->orderBy('date_uploaded','DESC')
                ;

        }
        return $this; // No search term, return all records
    }

    public function insertOrUpdate( $dtr_id, $data)
    {
        $sql = "INSERT INTO dtr_detail (dtr_id, bio_emp_no, `timestamp`, field1, field2, field3, field4) VALUES ";

        $values = [];
        foreach ($data as $row) {
            $values[] = "(". $dtr_id .",". $row['bio_emp_no'] . ",'" . $row['timestamp'] . "'," . $row['field1'] . "," . $row['field2'] .
            "," . $row['field3'] . "," . $row['field4'] . ")";
        }

        

        $sql .= implode(",", $values);

      
        $sql .= ' ON DUPLICATE KEY UPDATE 
                    bio_emp_no = VALUES(bio_emp_no), 
                    timestamp = VALUES(timestamp)';

        // dd($sql);

        // Execute the SQL
        return $this->db->query($sql);
    }

    public function isDuplicate($bioEmpNo, $timestamp)
    {
        return $this->where('bio_emp_no', $bioEmpNo)
                    ->where('timestamp', $timestamp)
                    ->countAllResults() > 0;
    }
}
