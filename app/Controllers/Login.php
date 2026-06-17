<?php
namespace App\Controllers;

use App\Models\CompanyModel;
use App\Models\UserModel;
use App\Models\LoginLogModel;
use App\Models\EmployeeModel;
use App\Models\LeaveModel;
use App\Models\OtModel;
use App\Models\FsModel;

use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Login extends BaseController
{
    protected $employeeModel;
    protected $leaveModel;
    protected $otModel;
    protected $fsModel;

    public function __construct()    {
        $this->leaveModel = new LeaveModel();
        $this->otModel = new OtModel();
        $this->fsModel = new FsModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index(): string
    {
        return view('login');
    }

    public function auth()
    {
        if ($this->request->isAJAX()) {

            $email = $this->request->getPost('email');
            if (empty($email)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Email field is required for login.'
                ]);
            }
            $password = $this->request->getPost('password');   
            if (empty($password)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Password field is required for login.'
                ]);
            }         

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if (!$user) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid email or password.'
                ]);
            }

            if ($user['status'] == "inactive"){
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Your account appears to be inactive. Please contact the administrator for further assistance.'
                ]);
            }

            if (!password_verify($password, $user['extra'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid email or password.'
                ]);
            }

            

            // Store user session if passess falidation
            session()->set('logged_in',     true);
            session()->set('user_id',       $user['id']);
            session()->set('username',      $user['username']);
            session()->set('fullname',      $user['fullname']);
            session()->set('role_id',       $user['role_id']);            
            session()->set('access_rights', $user['access_rights']);    
            session()->set('payroll_access_type', $user['payroll_access_type']);  
            session()->set('created_at',       $user['created_at']);    
            session()->set('company_id',       $user['company_id']); 
            session()->set('employee_id', $user['employee_id']); 
            
            
            
            $model = new CompanyModel();
            session()->set('company',       $model->find($user['company_id']));    
          
            // dd(session()->get());
            
            $loginLogModel = new LoginLogModel();
            $loginLogModel->insert([
                'user_id'    => $user['id'],
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $this->request->getUserAgent()->getAgentString(),
                'logged_at'  => Time::now()->getTimestamp()
            ]);

            // dd(session()->get());

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Login successful!'
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Invalid request type.'
        ]);
    }


    //Being called via AJAX to update the notification in both dashboard and sidebar
    public function notif()
    {
        if(session()->get('role_id')==1 || session()->get('role_id')==4){  
            $n_employees = $this->employeeModel
                ->where(['company_id'=>session()->get('company_id')])
                ->countAllResults();
            session()->set('n_employees', $n_employees);
            
            $n_leaves = $this->leaveModel
                ->join('employees', 'employees.id=leaves.employee_id', 'LEFT')
                ->where(['leaves.leave_status'=>'pending', 'employees.company_id'=>session()->get('company_id')])
                ->countAllResults();
            
            $n_fs = $this->otModel
                ->join('employees', 'employees.id=ot.employee_id', 'LEFT')
                ->where(['ot.status'=>'pending', 'employees.company_id'=>session()->get('company_id')])
                ->countAllResults();
            
            $n_ot = $this->fsModel
                ->join('employees', 'employees.id=field_assignment.employee_id', 'LEFT')
                ->where(['employees.company_id'=>session()->get('company_id')])
                ->countAllResults();

            session()->set('n_leaves', $n_leaves);
            session()->set('n_ot', $n_fs);
            session()->set('n_fs', $n_ot);
            
            return $this->response->setJSON([
                'status' => 'success',
                'message' => [
                    'n_ot' => $n_ot ?? 0,
                    'n_fs' => $n_fs ?? 0,
                    'n_leaves'  => $n_leaves ?? 0,
                    'n_employees' => $n_employees ?? 0
                ]
            ]);
        }
    }

    public function sso_login(){
        

        $token = $this->request->getGet('token');
    
        $decoded=null;
        try {
            $decoded = JWT::decode(
                $token,
                new Key(env('SSO_SECRET_KEY'), 'HS256')
            );

        } catch (\Throwable $e) {               
                            
            //Renew token
            if ($e->getCode() == 0){
                $key = getenv('SSO_SECRET_KEY');

                $payload = [
                    'iss' => getenv('ISS'),
                    'aud' => getenv('AUD'),
                    'iat' => time(),
                    'exp' => time() + 100, 
                    'sub' => session()->get('user_id'),
                    'email' => session()->get('email')
    
                ];

                $jwt = JWT::encode($payload, $key, 'HS256');
                session()->set('token',$jwt);

                $decoded = JWT::decode(
                    $jwt,
                    new Key(env('SSO_SECRET_KEY'), 'HS256')
                );
            }
            
        }
        // dd($decoded);

        // $userModel = new UserModel();
        // $user = $userModel->where('email', $decoded->email)->first();
        if (!empty($decoded->sub)){
            session()->set([
                'user_id'           => $decoded->sub,
                'email'             => $decoded->email,
                'main_site'         => $decoded->iss,
                'logged_in'         => true,
                'username'          => $decoded->username,
                'fullname'          => $decoded->fullname,
                'role_id'           => $decoded->role_id,
                'access_rights'     => $decoded->access_rights,
                'created_at'        => $decoded->created_at,

                'token'             => $token,
            ]);

            return redirect()->to('/');
        }else{
            return redirect()->to(str_replace('payms','pms',base_url('/logout')));
        }
        
        

    }

    public function test(): string
    {

        // return password_verify('abc', '$2y$12$BR8YvRnSMDJlrNyJ/gM0Ae1GlWjoQ9D9tis297NwaK/S0JCa7EU1.');

        $passwrd = 'abc';
        $passwrd_enc = password_hash($passwrd, PASSWORD_DEFAULT);
        return "Password: $passwrd\nEnc: $passwrd_enc\nPassword Verify: ".password_verify("abc", $passwrd_enc);
        // return view('test');
    }

    public function logout(): string
    {
        $main_site = session()->get('main_site');
        

        (new LoginLogModel())->insert([
            'user_id'    => session('user_id'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => 'LOGOUT',
            'logged_at'  => Time::now()->getTimestamp()
        ]);

        session()->destroy();

        return view('login');     
      
      
    }

    public function arr_to_json()
    {
        return view('test');
    }
}

