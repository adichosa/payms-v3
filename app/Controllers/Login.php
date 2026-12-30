<?php
namespace App\Controllers;

use App\Models\CompanyModel;
use App\Models\UserModel;
use App\Models\LoginLogModel;
use App\Models\EmployeeModel;
use App\Models\LeaveModel;
use App\Models\OtModel;
use App\Models\FsModel;
use Config\Database;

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

            if (strtolower((string) $user['status']) !== 'active'){
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Your account is not active. Complete your setup link or contact the administrator for help.'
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
            session()->set('email',         $user['email']);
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

    /**
     * JSON-friendly login endpoint for API clients.
     * Accepts {"email": "...", "password": "..."} as JSON or form data.
     */
    public function apiAuth()
    {
        $credentials = $this->request->getJSON(true);
        if (! is_array($credentials)) {
            $credentials = $this->request->getPost();
        }

        $email = trim((string) ($credentials['email'] ?? ''));
        $password = (string) ($credentials['password'] ?? '');
        if ($email === '' || $password === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Email and password are required.',
            ]);
        }

        $user = (new UserModel())->where('email', $email)->first();
        if (! $user || ! password_verify($password, (string) ($user['extra'] ?? ''))) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => 'Invalid email or password.',
            ]);
        }

        if (strtolower((string) $user['status']) !== 'active') {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'message' => 'Your account is not active.',
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'fullname' => $user['fullname'],
            'role_id' => $user['role_id'],
            'access_rights' => $user['access_rights'],
            'payroll_access_type' => $user['payroll_access_type'],
            'created_at' => $user['created_at'],
            'company_id' => $user['company_id'],
            'employee_id' => $user['employee_id'],
            'company' => (new CompanyModel())->find($user['company_id']),
        ]);

        (new LoginLogModel())->insert([
            'user_id' => $user['id'],
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'logged_at' => Time::now()->getTimestamp(),
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Login successful.',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'role_id' => $user['role_id'],
                'company_id' => $user['company_id'],
                'employee_id' => $user['employee_id'],
            ],
        ]);
    }

    public function setup($token)
    {
        $setup = $this->findEmployeeSetupToken((string) $token);
        if (! $setup) {
            return view('employee/account_setup', ['valid_token' => false, 'token' => '']);
        }
        return view('employee/account_setup', [
            'valid_token' => true,
            'token' => (string) $token,
            'email' => $setup['email'],
        ]);
    }

    public function completeSetup()
    {
        $token = trim((string) $this->request->getPost('token'));
        $password = (string) $this->request->getPost('password');
        $confirmation = (string) $this->request->getPost('password_confirmation');
        $setup = $this->findEmployeeSetupToken($token);
        if (! $setup) {
            return view('employee/account_setup', ['valid_token' => false, 'token' => '']);
        }
        if (strlen($password) < 12 || strlen($password) > 128) {
            return view('employee/account_setup', [
                'valid_token' => true, 'token' => $token, 'email' => $setup['email'],
                'error' => 'Choose a password between 12 and 128 characters.',
            ]);
        }
        if (! hash_equals($password, $confirmation)) {
            return view('employee/account_setup', [
                'valid_token' => true, 'token' => $token, 'email' => $setup['email'],
                'error' => 'The passwords do not match.',
            ]);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $db = Database::connect();
        $db->transBegin();
        $tokenUsed = $db->table('employee_login_setup_tokens')->where('id', (int) $setup['id'])
            ->where('used_at', null)->update(['used_at' => date('Y-m-d H:i:s')]);
        $userUpdated = $tokenUsed && $db->affectedRows() === 1;
        $updated = $userUpdated ? (new UserModel())->update((int) $setup['user_id'], [
            'password' => $passwordHash,
            'extra' => $passwordHash,
            'status' => 'active',
        ]) : false;
        if ($updated === false || $db->transStatus() === false) {
            $db->transRollback();
            return view('employee/account_setup', [
                'valid_token' => true, 'token' => $token, 'email' => $setup['email'],
                'error' => 'Could not save the password. Please try again.',
            ]);
        }
        $db->transCommit();
        return redirect()->to(base_url('login'))->with('success', 'Your PayMS password is set. You can now sign in.');
    }

    private function findEmployeeSetupToken(string $token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        $row = Database::connect()->table('employee_login_setup_tokens AS tokens')
            ->select('tokens.id, tokens.user_id, users.email')
            ->join('users', 'users.id = tokens.user_id')
            ->where('tokens.token_hash', hash('sha256', $token))
            ->where('tokens.used_at', null)
            ->where('tokens.expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();
        return $row ?: null;
    }


    //Being called via AJAX to update the notification in both dashboard and sidebar
    public function notif()
    {
        if(isAdminUser()){
            $employeeCount = $this->employeeModel;
            $pendingLeaveCount = $this->leaveModel
                ->join('employees', 'employees.id=leaves.employee_id', 'LEFT')
                ->where('leaves.leave_status', 'pending');
            $pendingOtCount = $this->otModel
                ->join('employees', 'employees.id=ot.employee_id', 'LEFT')
                ->where('ot.status', 'pending');
            $fieldAssignmentCount = $this->fsModel
                ->join('employees', 'employees.id=field_assignment.employee_id', 'LEFT');
            if (! isCompanyWideAdmin()) {
                $companyId = session()->get('company_id');
                $employeeCount->where('company_id', $companyId);
                $pendingLeaveCount->where('employees.company_id', $companyId);
                $pendingOtCount->where('employees.company_id', $companyId);
                $fieldAssignmentCount->where('employees.company_id', $companyId);
            }
            $n_employees = $employeeCount->countAllResults();
            session()->set('n_employees', $n_employees);
            
            $n_leaves = $pendingLeaveCount->countAllResults();
            $n_fs = $pendingOtCount->countAllResults();
            $n_ot = $fieldAssignmentCount->countAllResults();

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

