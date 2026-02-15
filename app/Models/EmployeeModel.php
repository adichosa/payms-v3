<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_id','bio_id','employee_no',
        'first_name','middle_name','last_name',
        'nickname','gender','date_of_birth',
        'place_of_birth','civil_status','nationality',
        'religion','height','weight','name_of_children',
        'name_of_spouse','address_1','address_2',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_number',
        'emergency_contact_address',
        'phone_no','cellphone_no','email_address',
        'created_at','created_by',
        'updated_at','updated_by','photo'
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           
            $company_id = session()->get('company')['id'];

            if (session()->get('role_id') ==4){
                return $this->select('employees.*')
                    ->where(['employees.company_id'=>$company_id])
                    ->like('employees.last_name', $searchTerm)        
                    ->orLike('companies.company_code', $searchTerm)            
                    ->orLike('employees.first_name', $searchTerm)
                    ->orLike('employee_employment_details.date_hired', $searchTerm)
                    ->orLike('employees.employee_no', $searchTerm)
                    ->join('employee_employment_details','employee_employment_details.employee_id=employees.id')
                    ->orderBy('employees.last_name', 'ASC')
                    ->orderBy('employees.first_name', 'ASC');              
                    
            }else{
                return $this->select('employees.*')
                    ->where(['employees.company_id'=>$company_id])
                    ->like('employees.last_name', $searchTerm)        
                    ->orLike('companies.company_code', $searchTerm)            
                    ->orLike('employees.first_name', $searchTerm)
                    ->orLike('employee_employment_details.date_hired', $searchTerm)
                    ->orLike('employees.employee_no', $searchTerm)
                    ->join('employee_employment_details','employee_employment_details.employee_id=employees.id')
                    ->join('companies','companies.id=employees.company_id')                
                    ->orderBy('employees.last_name', 'ASC')
                    ->orderBy('employees.first_name', 'ASC');
            }

        }else{
            $company_id = session()->get('company_id');
            if (session()->get('role_id') ==4){
                return $this->select('employees.*')
                // ->where(['employees.company_id'=>$company_id])                
                ->join('employee_employment_details','employee_employment_details.employee_id=employees.id')
                ->join('companies','companies.id=employees.company_id')
                ->orderBy('employees.last_name', 'ASC')
                ->orderBy('employees.first_name', 'ASC');
            }else{
                return $this->select('employees.*')
                ->where(['employees.company_id'=>$company_id])                
                ->join('employee_employment_details','employee_employment_details.employee_id=employees.id')
                ->join('companies','companies.id=employees.company_id')
                ->orderBy('employees.last_name', 'ASC')
                ->orderBy('employees.first_name', 'ASC');
            }   
        }
        return $this; // No search term, return all records
    }
}
