<?php

namespace App\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Home extends BaseController
{
    public function index(): string
    {

        // dd(session()->get());
    
        $data['title'] = 'Dashboard';
        $data['page_name'] = "Dashboard";
        return view('dashboard', $data);

       

    }
}

