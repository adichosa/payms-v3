<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class PayrollDtrModel extends Model
{
    protected $table      = 'payroll_dtr';
    protected $allowedFields = [
        'id', 'payroll_id','date',
        'emp_no', 'am_in', 'am_out','pm_in','pm_out',
        'hrs_worked','late','undertime','is_absent'
    ];
    
    public function getTotals($payroll_id, $emp_no = null)
    {
        $builder = $this->db->table($this->table)
            ->selectSum('late', 'total_late')
            ->selectSum('undertime', 'total_undertime')
            ->select("SUM(CASE WHEN hrs_worked <= 0 THEN 1 ELSE 0 END) as total_absences")
            ->where('payroll_id', $payroll_id);

        if($emp_no){
            $builder->where('emp_no', $emp_no);
        }

        return $builder->get()->getRow();
    }

}
