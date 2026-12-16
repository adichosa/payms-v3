<?php

namespace App\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\EmployeeModel;


class Home extends BaseController
{
    protected $employeeModel;
   

    public function __construct()    {
        
        $this->employeeModel = new EmployeeModel();
    }

    public function index(): string
    {

        
        $data['page_name'] = "Dashboard";
        if(session()->get('role_id')==1 || session()->get('role_id')==4){  
            
            
            $data['title'] = 'Dashboard';
            return view('dashboard', $data);


        }else{
            $data['title'] = '';
            return view('dashboard-regular',$data);
        }
    }

    
}

