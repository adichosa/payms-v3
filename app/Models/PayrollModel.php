<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class PayrollModel extends Model
{
    protected $table      = 'payroll';
    protected $allowedFields = [
        'id', 'company_id','date_created',
        'from', 'to', 'payroll_type',
        'include_contributions', 'selected_employee_ids', 'dtr_generated', 'net', 'status',
        'created_at','created_by','modified_by','modified_at'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')        
                ->where([
                    'company_id'=>session()->get('company')['id'],    
                    
                ])     
                ->like('date_created', $searchTerm)            
                ->orderBy('date_created','DESC');                

        }else{
            if (session()->get('role_id') == 4){
                return $this->select('*')  
                    ->orderBy('date_created','DESC');   
            }else{
                return $this->select('*')        
                    ->where([
                        'company_id'=>session()->get('company')['id']                    
                    ])                 
                    ->orderBy('date_created','DESC');   
            }
        }

        return $this; // No search term, return all records
    }

    public function isDuplicate($type, $from, $to)
    {
        $companyId = session()->get('company')['id'] ?? session()->get('company_id') ?? 0;

        return $this->where('payroll_type', $type)
            ->where('from', $from)
            ->where('to', $to)
            ->where('company_id', $companyId)
            ->countAllResults() > 0;
    }

    
}
