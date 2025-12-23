<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // dd(session()->get('token'));


        // if (session()->get("logged_in")){
            // echo '<pre><label style="font-size:10px;">';
            // print_r(session()->get());
            // echo '</label></pre>';
            $data['title'] = 'Dashboard';
            $data['page_name'] = "Dashboard";
            return view('dashboard', $data);
        // }else{
        //     return view('login');
        // }
    }
}

