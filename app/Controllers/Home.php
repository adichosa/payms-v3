<?php

namespace App\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\EmployeeModel;
use App\Models\LeaveModel;

class Home extends BaseController
{
    protected $employeeModel;
    protected $leaveModel;

    public function __construct()    {
        $this->leaveModel = new LeaveModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index(): string
    {

        // dd(session()->get());
    
        $data['title'] = 'Dashboard';
        $data['page_name'] = "Dashboard";


        $data['n_employees'] = $this->employeeModel
            ->where(['company_id'=>session()->get('company_id')])
            ->countAllResults();
        
            
        
        // dd($data);
        return view('dashboard', $data);

       
    }

    
}

