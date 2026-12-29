<?php
namespace App\Controllers;
use App\Models\EmployeeModel;
use App\Models\EmployeeGovtNosModel;
use App\Models\EmployeeEduBackgroundModel;
use App\Models\EmployeeSkillModel;
use App\Models\EmployeeTrainingModel;
use App\Models\PerformanceReviewModel;
use App\Models\EmployeeBenefitModel;
use App\Models\EmployeeCompensationModel;
use App\Models\EmployeeEmploymentDetailsModel;
use App\Models\CompanyModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use App\Models\UserModel;
use App\Models\LeaveModel;
use App\Models\LeaveBalModel;
use App\Libraries\RecordUsage;
use CodeIgniter\Controller;
use Config\Database;

class Employee extends Controller
{   
    protected $employeeModel;    
    protected $employeegovtnosModel;  
    protected $employeeedubackgroundModel;  
    protected $employeeskillModel;  
    protected $employeeTrainingModel;
    protected $performanceReviewModel;
    protected $employeebenefitModel;  
    protected $employeecompensationModel;
    protected $employeeemploymentdetailsModel;
    protected $companyModel;
    protected $departmentModel;
    protected $positionModel;
    protected $leaveModel;
    protected $leavebalModel;
    protected $userModel;    
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {

        

        $this->employeeModel = new EmployeeModel(); 
        $this->employeegovtnosModel = new EmployeeGovtNosModel();     
        $this->employeeedubackgroundModel = new EmployeeEduBackgroundModel();    
        $this->employeeskillModel = new EmployeeSkillModel(); 
        $this->employeeTrainingModel = new EmployeeTrainingModel();
        $this->performanceReviewModel = new PerformanceReviewModel();
        $this->employeebenefitModel = new EmployeeBenefitModel();
        $this->employeecompensationModel = new EmployeeCompensationModel();
        $this->employeeemploymentdetailsModel = new EmployeeEmploymentDetailsModel();
        $this->companyModel = new CompanyModel();   
        $this->departmentModel = new DepartmentModel();
        $this->positionModel = new PositionModel();      
        $this->userModel = new UserModel();     
        $this->leaveModel = new LeaveModel();    
        $this->leavebalModel = new LeaveBalModel(); 
    }

    public function index()
    {
        if (GotAccess('Employees')=="d-none"){
            header('Location:'.base_url('/logout'));
            exit; 
        }

        $company_id = session()->get('company_id');// session()->get('company')['id'];
        $data['title'] = 'Employee List';       

        // Load Employee Model
        $model = new EmployeeModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['employees'] = $model->search($searchTerm)->paginate(10);        
        foreach ($data['employees'] as $key => $value) {
          
            $data['employees'][$key]['company'] = $this->companyModel->where(['id'=>$value['company_id']])->findAll()[0];            
            $data['employees'][$key]['employment_details'] = $this->employeeemploymentdetailsModel
                ->where(['employee_id'=>$value['id']])->findAll();

            // if (empty($data['rs'][$key]['jo'])){
            //     $data['rs'][$key]['project'] = $this->projectModel->find($value['project_id']);
            // }else{
            //     $data['rs'][$key]['project'] = $this->projectModel->find(@$data['rs'][$key]['jo']['project_id']);
            // }
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Employee';
        
        // Return the view with the data
        return view('employee/index', $data);
    }

    function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    }

    public function fetchEdu()
    {
        $emp_id = $this->request->getGet('employee_id');        
        $edu_background = $this->employeeedubackgroundModel->where(['employee_id'=>$emp_id])->findAll();    
               
        return $this->response->setJSON( $edu_background );
    }

    public function fetchSkills()
    {
        $emp_id = $this->request->getGet('employee_id');        
        $skills = $this->employeeskillModel->where(['employee_id'=>$emp_id])->findAll();    
               
        return $this->response->setJSON( $skills );
    }

    public function fetchBenefits()
    {
        $emp_id = $this->request->getGet('employee_id');        
        $benefits = $this->employeebenefitModel->where(['employee_id'=>$emp_id])->findAll();    
               
        return $this->response->setJSON( $benefits );
    }    

    /** Serve employee photos saved outside the public web root. */
    public function photo($filename)
    {
        $filename = basename((string) $filename);
        if ($filename === '' || ! preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9]+$/', $filename)) {
            return $this->response->setStatusCode(404);
        }

        $path = WRITEPATH . 'uploads/employees/' . $filename;
        if (! is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        if (! str_starts_with($mime, 'image/')) {
            return $this->response->setStatusCode(404);
        }

        return $this->response->setContentType($mime)->setBody(file_get_contents($path));
    }

    private function employeePhotoUploadPath(): string
    {
        $path = WRITEPATH . 'uploads/employees/';
        if (! is_dir($path) && ! mkdir($path, 0775, true) && ! is_dir($path)) {
            throw new \RuntimeException('Could not create the employee photo upload directory.');
        }
        if (! is_writable($path)) {
            throw new \RuntimeException('The employee photo upload directory is not writable by PHP.');
        }
        return $path;
    }

    public function create()
    {
        $data['title'] = 'Add Employee';
        $data['page_name'] = 'Employee';
        $data['companies'] = $this->companyModel->findAll();   
        foreach ($data['companies'] as $key => $company) {
            //do something
        }    

        $data['departments'] = $this->departmentModel->findAll();
        $data['positions'] = $this->positionModel->orderBy('name', 'ASC')->findAll();

        // dd(session()->get());

        return view('employee/create', $data);
    }    

    public function trainings()
    {
        $isAdmin = isAdminUser();
        $employeeId = (int) session()->get('employee_id');

        if (! $isAdmin && $employeeId > 0) {
            return redirect()->to(base_url('employee/edit/' . $employeeId . '?section=trainings#trainings'));
        }

        if (! $isAdmin && ! hasPageAccess('Employees', 'read')) {
            return service('response')->setStatusCode(403)->setBody('You do not have access to employee training records.');
        }

        $model = new EmployeeModel();
        $builder = $model
            ->select('employees.id, employees.employee_no, employees.first_name, employees.middle_name, employees.last_name, companies.company_code, (SELECT COUNT(*) FROM employee_trainings WHERE employee_trainings.employee_id = employees.id) AS training_count', false)
            ->join('companies', 'companies.id = employees.company_id', 'LEFT')
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC');

        $companyId = (int) session()->get('company_id');
        if ($companyId > 0 && ! isSuperAdmin()) {
            $builder->where('employees.company_id', $companyId);
        }

        $data['title'] = 'Employee Trainings';
        $data['page_name'] = 'Trainings';
        $data['employees'] = $builder->paginate(15);
        $data['pager'] = $model->pager;
        return view('employee/trainings_index', $data);
    }
     
    public function store()
    {  
        $dataJson = $this->request->getPost('employee_data');
        $data = json_decode($dataJson, true);
        
        $emp_no = getValueByName($data, 'employee_no');
        $exists = $this->employeeModel->where(['employee_no'=> $emp_no])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'Employee number is already in used!']);
        } else {
            $db = Database::connect();
            $db->transBegin();

            try {
                $employeeSaved = $this->employeeModel->save([
                'company_id'                => (int) getValueByName($data, 'company_id'),  
                'employee_no'               => getValueByName($data, 'employee_no'),
                'bio_id'                    => (int) getValueByName($data, 'bio_id'),
                'suffix'                    => getValueByName($data, 'suffix'),
                'last_name'                 => getValueByName($data, 'last_name'),
                'first_name'                => getValueByName($data, 'first_name'),
                'middle_name'               => getValueByName($data, 'middle_name'),
                'nickname'                  => getValueByName($data, 'nickname'),
                'date_of_birth'             => getValueByName($data, 'date_of_birth'),
                'place_of_birth'            => getValueByName($data, 'place_of_birth'),
                'gender'                    => getValueByName($data, 'gender'),
                'civil_status'              => getValueByName($data, 'civil_status'),
                'nationality'               => getValueByName($data, 'nationality'),
                'religion'                  => getValueByName($data, 'religion'),
                'phone_no'                  => getValueByName($data, 'phone_no'),
                'cellphone_no'              => getValueByName($data, 'cellphone_no'),
                'email_address'             => getValueByName($data, 'email_address'),
                'name_of_spouse'            => getValueByName($data, 'name_of_spouse'),
                'name_of_children'          => serialize(getValueByName($data, 'name_of_children')),
                'weight'                    => getValueByName($data, 'weight'),
                'height'                    => getValueByName($data, 'height'),
                'address_1'                 => getValueByName($data, 'address_1'),
                'address_2'                 => getValueByName($data, 'address_2'),
                'emergency_contact_name'                    => getValueByName($data, 'emergency_contact_name'),
                'emergency_contact_number'                  => getValueByName($data, 'emergency_contact_no'),
                'emergency_contact_relationship'            => getValueByName($data, 'emergency_contact_relationship'),
                'emergency_contact_address'                 => getValueByName($data, 'emergency_contact_address'),
                
                    'created_by'                => session()->get('user_id'),
                ]);

                $emp_id = (int) $this->employeeModel->getInsertID();
                if ($employeeSaved === false || $emp_id < 1) {
                    $db->transRollback();
                    return $this->response->setStatusCode(500)->setJSON([
                        'status' => 'error',
                        'msg'    => 'Could not create the employee record.',
                    ]);
                }

                $gov_nos = getValueByName($data, 'gov_nos');
                $edu = getValueByName($data, 'edu_background');
                $skills = getValueByName($data, 'skills');
                $trainings = getValueByName($data, 'trainings');
                $benefits = getValueByName($data, 'benefits');
                $compensation = getValueByName($data, 'compensation');
                $emp_details = getValueByName($data, 'emp_details');

                $this->storeGovtNos($emp_id, $gov_nos);
                $this->storeEdu($emp_id, $edu);
                $this->storeSkills($emp_id, $skills);
                $this->storeTrainings($emp_id, $trainings);
                $this->storeBenefits($emp_id, $benefits);
                $this->storeCompensation($emp_id, $compensation);
                $this->storeEmpDetails($emp_id, $emp_details);

                if (! $db->transStatus()) {
                    $db->transRollback();
                    return $this->response->setStatusCode(500)->setJSON([
                        'status' => 'error',
                        'msg'    => 'Could not save all employee records.',
                    ]);
                }

                $db->transCommit();
            } catch (\Throwable $e) {
                $db->transRollback();
                log_message('error', 'Employee and user creation failed: {message}', [
                    'message' => $e->getMessage(),
                ]);

                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'msg'    => 'Could not create the employee and linked user account.',
                ]);
            }

            $file = $this->request->getFile('photo');

            if ($file && $file->isValid()) {
                $uploadPath = $this->employeePhotoUploadPath();


                $validationRule = [
                    'photo' => [
                        'label' => 'Image File',
                        'rules' => 'is_image[photo]|mime_in[photo,image/jpg,image/webp,image/jpeg,image/png]|max_size[photo,2048]',
                    ],
                ];

                if (!$this->validate($validationRule)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => $this->validator->getErrors()
                    ]);
                }

                $newName = $file->getRandomName();
                if (! $file->move($uploadPath, $newName)) {
                    throw new \RuntimeException('Could not save the employee photo.');
                }

                // Update employee with photo filename
                $this->employeeModel->update($emp_id, [
                    'photo' => $newName
                ]);
            }


            return $this->response->setJSON(['status' => 'success']);
        }
    }    

    public function manageLogin($id)
    {
        $employeeId = (int) $id;
        if (! hasPageAccess('Employees', 'write') || ! employeeIsInCurrentCompany($employeeId)) {
            return redirect()->back()->with('error', 'You do not have access to manage this employee account.');
        }
        $employee = $this->employeeModel->find($employeeId);
        if (! $employee) {
            return redirect()->to(base_url('employee'))->with('error', 'Employee not found.');
        }
        $account = $this->userModel->where('employee_id', $employeeId)->first();
        $email = trim((string) ($account['email'] ?? $employee['email_address'] ?? ''));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Add a valid employee work email before creating or resetting login access.');
        }

        $duplicate = $this->userModel->where('email', $email);
        if ($account) {
            $duplicate->where('id !=', (int) $account['id']);
        }
        if ($duplicate->countAllResults() > 0) {
            return redirect()->back()->with('error', 'This email is already used by another login account. Resolve the duplicate email in Users first.');
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            // Serialize repeated submissions for the same employee before checking for an account.
            $db->query('SELECT id FROM employees WHERE id = ? FOR UPDATE', [$employeeId]);
            $account = $this->userModel->where('employee_id', $employeeId)->first();
            if (! $account) {
                $temporaryPassword = bin2hex(random_bytes(32));
                $fullName = trim(implode(' ', array_filter([
                    $employee['first_name'] ?? '',
                    $employee['middle_name'] ?? '',
                    $employee['last_name'] ?? '',
                ])));
                $username = trim((string) ($employee['nickname'] ?? ''));
                if ($username === '') {
                    $username = preg_replace('/[^A-Za-z0-9_.-]/', '', $fullName) ?: (string) $employee['employee_no'];
                }
                $accessRights = [];
                foreach ([
                    'Contributions' => 'none', 'Selfie Grabber' => 'none', 'Performance Eval' => 'read',
                    'Trainings' => 'none', 'Payroll' => 'none', 'DTR' => 'none', 'CA' => 'none',
                    'Presence Check/ Selfie' => 'none', 'Field Assignment' => 'read/write', 'OT' => 'read/write',
                    'Leave' => 'read/write', 'Manage Users' => 'none', 'Holidays' => 'none',
                    'Positions' => 'none', 'Departments' => 'none', 'Companies' => 'none', 'Employees' => 'none',
                ] as $form => $access) {
                    $accessRights[] = (object) ['form' => $form, 'access_right' => $access];
                }
                $saved = $this->userModel->insert([
                    'username' => $username,
                    'fullname' => $fullName,
                    'email' => $email,
                    'password' => $temporaryPassword,
                    'extra' => password_hash($temporaryPassword, PASSWORD_DEFAULT),
                    'role_id' => 5,
                    'status' => 'inactive',
                    'access_rights' => serialize($accessRights),
                    'company_id' => (int) $employee['company_id'],
                    'payroll_access_type' => serialize([]),
                    'employee_id' => $employeeId,
                ]);
                if ($saved === false || (int) $this->userModel->getInsertID() < 1) {
                    throw new \RuntimeException('Could not create the linked login account.');
                }
                $account = $this->userModel->find((int) $this->userModel->getInsertID());
            }

            $token = bin2hex(random_bytes(32));
            $now = date('Y-m-d H:i:s');
            $db->table('employee_login_setup_tokens')->where('user_id', (int) $account['id'])
                ->where('used_at', null)->update(['used_at' => $now]);
            $db->table('employee_login_setup_tokens')->insert([
                'user_id' => (int) $account['id'],
                'token_hash' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 3600),
                'used_at' => null,
                'created_at' => $now,
            ]);

            $setupUrl = base_url('login/setup/' . $token);
            $subject = 'Set up your PayMS account';
            $message = implode("\n", [
                'Hello ' . $account['fullname'] . ',',
                '',
                'HR has enabled PayMS login access for you.',
                'Use the one-time link below within one hour to choose your password:',
                '',
                $setupUrl,
                '',
                'If you did not expect this message, contact your HR administrator.',
            ]);
            $headers = [
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'From: PayMS <payms@2k7.2d9.mytemp.website>',
            ];
            if (! mail($email, $subject, $message, implode("\r\n", $headers))) {
                log_message('error', 'PayMS employee setup email failed: PHP mail() returned false.');
                throw new \RuntimeException('The setup email could not be sent. Check the configured email service; no account change was saved.');
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('The account setup request could not be saved.');
            }
            $db->transCommit();
            return redirect()->back()->with('success', 'A one-time password setup link was sent to ' . $email . '.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Employee login setup failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function createLoginCredentials($id)
    {
        $employeeId = (int) $id;
        if (! hasPageAccess('Employees', 'write') || ! employeeIsInCurrentCompany($employeeId)) {
            return redirect()->back()->with('error', 'You do not have access to manage this employee account.');
        }
        $employee = $this->employeeModel->find($employeeId);
        if (! $employee) {
            return redirect()->to(base_url('employee'))->with('error', 'Employee not found.');
        }

        $password = (string) $this->request->getPost('password');
        $confirmation = (string) $this->request->getPost('password_confirmation');
        if (strlen($password) < 12 || strlen($password) > 128) {
            return redirect()->back()->with('error', 'Choose a password between 12 and 128 characters.');
        }
        if (! hash_equals($password, $confirmation)) {
            return redirect()->back()->with('error', 'The passwords do not match.');
        }

        $account = $this->userModel->where('employee_id', $employeeId)->first();
        $email = trim((string) ($account['email'] ?? $employee['email_address'] ?? ''));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Add a valid employee work email before creating login credentials.');
        }
        $duplicate = $this->userModel->where('email', $email);
        if ($account) {
            $duplicate->where('id !=', (int) $account['id']);
        }
        if ($duplicate->countAllResults() > 0) {
            return redirect()->back()->with('error', 'This email is already used by another login account. Resolve the duplicate email in Users first.');
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $db->query('SELECT id FROM employees WHERE id = ? FOR UPDATE', [$employeeId]);
            $account = $this->userModel->where('employee_id', $employeeId)->first();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if (! $account) {
                $fullName = trim(implode(' ', array_filter([
                    $employee['first_name'] ?? '', $employee['middle_name'] ?? '', $employee['last_name'] ?? '',
                ])));
                $username = trim((string) ($employee['nickname'] ?? ''));
                if ($username === '') {
                    $username = preg_replace('/[^A-Za-z0-9_.-]/', '', $fullName) ?: (string) $employee['employee_no'];
                }
                $accessRights = [];
                foreach ([
                    'Contributions' => 'none', 'Selfie Grabber' => 'none', 'Performance Eval' => 'read',
                    'Trainings' => 'none', 'Payroll' => 'none', 'DTR' => 'none', 'CA' => 'none',
                    'Presence Check/ Selfie' => 'none', 'Field Assignment' => 'read/write', 'OT' => 'read/write',
                    'Leave' => 'read/write', 'Manage Users' => 'none', 'Holidays' => 'none',
                    'Positions' => 'none', 'Departments' => 'none', 'Companies' => 'none', 'Employees' => 'none',
                ] as $form => $access) {
                    $accessRights[] = (object) ['form' => $form, 'access_right' => $access];
                }
                $saved = $this->userModel->insert([
                    'username' => $username,
                    'fullname' => $fullName,
                    'email' => $email,
                    'password' => $password,
                    'extra' => $passwordHash,
                    'role_id' => 5,
                    'status' => 'active',
                    'access_rights' => serialize($accessRights),
                    'company_id' => (int) $employee['company_id'],
                    'payroll_access_type' => serialize([]),
                    'employee_id' => $employeeId,
                ]);
                if ($saved === false || (int) $this->userModel->getInsertID() < 1) {
                    throw new \RuntimeException('Could not create the linked login account.');
                }
                $account = $this->userModel->find((int) $this->userModel->getInsertID());
            } else {
                $updated = $this->userModel->update((int) $account['id'], [
                    'password' => $passwordHash,
                    'extra' => $passwordHash,
                    'status' => 'active',
                ]);
                if ($updated === false) {
                    throw new \RuntimeException('Could not save the login credentials.');
                }
            }

            $db->table('employee_login_setup_tokens')->where('user_id', (int) $account['id'])
                ->where('used_at', null)->update(['used_at' => date('Y-m-d H:i:s')]);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Could not save the login credentials.');
            }
            $db->transCommit();
            return redirect()->back()->with('success', 'Login credentials were created or updated for ' . $email . '.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Employee login credential creation failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deactivateLogin($id)
    {
        $employeeId = (int) $id;
        if (! hasPageAccess('Employees', 'write') || ! employeeIsInCurrentCompany($employeeId)) {
            return redirect()->back()->with('error', 'You do not have access to manage this employee account.');
        }
        $account = $this->userModel->where('employee_id', $employeeId)->first();
        if (! $account) {
            return redirect()->back()->with('error', 'This employee does not have a linked login account.');
        }
        $db = Database::connect();
        $db->transBegin();
        $updated = $this->userModel->update((int) $account['id'], ['status' => 'inactive']);
        $db->table('employee_login_setup_tokens')->where('user_id', (int) $account['id'])
            ->where('used_at', null)->update(['used_at' => date('Y-m-d H:i:s')]);
        if ($updated === false || $db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Could not deactivate the login account.');
        }
        $db->transCommit();
        return redirect()->back()->with('success', 'Login access has been deactivated. The account and employee history remain in PayMS.');
    }

     public function update($id)
    {
        try{
            $dataJson = $this->request->getPost('employee_data');
            $data = json_decode($dataJson, true);
            
            $emp_no = getValueByName($data, 'employee_no');
            
        
            $this->employeeModel->update($id, [
                    'company_id'                => (int) getValueByName($data, 'company_id'),  
                    'employee_no'               => getValueByName($data, 'employee_no'),
                    'bio_id'                    => (int) getValueByName($data, 'bio_id'),
                    'suffix'                    => getValueByName($data, 'suffix'),
                    'last_name'                 => getValueByName($data, 'last_name'),
                    'first_name'                => getValueByName($data, 'first_name'),
                    'middle_name'               => getValueByName($data, 'middle_name'),
                    'nickname'                  => getValueByName($data, 'nickname'),
                    'date_of_birth'             => getValueByName($data, 'date_of_birth'),
                    'place_of_birth'            => getValueByName($data, 'place_of_birth'),
                    'gender'                    => getValueByName($data, 'gender'),
                    'civil_status'              => getValueByName($data, 'civil_status'),
                    'nationality'               => getValueByName($data, 'nationality'),
                    'religion'                  => getValueByName($data, 'religion'),
                    'phone_no'                  => getValueByName($data, 'phone_no'),
                    'cellphone_no'              => getValueByName($data, 'cellphone_no'),
                    'email_address'             => getValueByName($data, 'email_address'),
                    'name_of_spouse'            => getValueByName($data, 'name_of_spouse'),
                    'name_of_children'          => serialize(getValueByName($data, 'name_of_children')),
                    'weight'                    => getValueByName($data, 'weight'),
                    'height'                    => getValueByName($data, 'height'),
                    'address_1'                 => getValueByName($data, 'address_1'),
                    'address_2'                 => getValueByName($data, 'address_2'),
                    'emergency_contact_name'                    => getValueByName($data, 'emergency_contact_name'),
                    'emergency_contact_number'                  => getValueByName($data, 'emergency_contact_no'),
                    'emergency_contact_relationship'            => getValueByName($data, 'emergency_contact_relationship'),
                    'emergency_contact_address'                 => getValueByName($data, 'emergency_contact_address'),
                    
                    'updated_by'                => session()->get('user_id'),
                ]);
            
            
            $gov_nos = getValueByName($data, 'gov_nos');   
            $edu = getValueByName($data, 'edu_background');
            $skills = getValueByName($data, 'skills');
            $trainings = getValueByName($data, 'trainings');
            $benefits = getValueByName($data, 'benefits');
            $compensation = getValueByName($data, 'compensation');  
            $emp_details = getValueByName($data, 'emp_details'); 

            $this->storeGovtNos($id,  $gov_nos);
            $this->storeEdu($id,  $edu);
            $this->storeSkills($id,  $skills);
            $this->storeTrainings($id, $trainings);
            $this->storeBenefits($id,  $benefits);
            $this->storeCompensation($id,  $compensation);
            $this->storeEmpDetails($id,  $emp_details);
        
            $file = $this->request->getFile('photo');

            if ($file && $file->isValid()) {
                $uploadPath = $this->employeePhotoUploadPath();


                $validationRule = [
                    'photo' => [
                        'label' => 'Image File',
                        'rules' => 'is_image[photo]|mime_in[photo,image/jpg,image/webp,image/jpeg,image/png]|max_size[photo,2048]',
                    ],
                ];

                if (!$this->validate($validationRule)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg' => $this->validator->getErrors()
                    ]);
                }

                $newName = $file->getRandomName();
                if (! $file->move($uploadPath, $newName)) {
                    throw new \RuntimeException('Could not save the employee photo.');
                }

                // Update employee with photo filename
                $this->employeeModel->update($id, [
                    'photo' => $newName
                ]);
            }
            
            return $this->response->setJSON(['status' => 'success']);
        } catch (\Throwable $e) {
            log_message('error', 'Employee update failed: {message}', ['message' => $e->getMessage()]);
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'msg' => $e->getMessage(),
            ]);
        }
    }

    public function storeGovtNos($emp_id, $data)
    {   
        $this->employeegovtnosModel->where(['employee_id'=>$emp_id])->delete();
        $this->employeegovtnosModel->save([
            'employee_id'               => $emp_id,   
            'sss_no'                    => getValueByName($data, 'sss_no'),
            'philhealth_no'             => getValueByName($data, 'philhealth_no'),
            'pag_ibig_no'               => getValueByName($data, 'pag_ibig_no'),
            'tin_no'                    => getValueByName($data, 'tin_no'),
            'lto_no'                    => getValueByName($data, 'lto_no'),
            'lto_exp'                    => getValueByName($data, 'lto_exp'),
            'prc_no'                    => getValueByName($data, 'prc_no'),
            'prc_exp'                    => getValueByName($data, 'prc_exp'),
            
        ]);
    }

    public function storeEdu($emp_id, $rows)
    {          
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                if (is_array($row)){
                    $data = [
                        'employee_id'       => $emp_id,
                        'level'             => $row['level'],
                        'school'            => $row['school'],   
                        'course'            => $row['course'],                 
                        'year_attended'     => $row['year_attended'],
                    
                    ];

                    if (empty($row['id']) || $row['id'] === '—') {
                        $toInsert[] = $data;
                    } else {
                        $data['id'] = $row['id'];
                        $toUpdate[] = $data;
                    }
                }else{
                    $data = [
                        'employee_id'       => $emp_id,
                        'level'             => $row->level,
                        'school'            => $row->school,   
                        'course'            => $row->course,                 
                        'year_attended'     => $row->year_attended,
                    
                    ];
                    if (empty($row->id) || $row->id === '—') {
                        $toInsert[] = $data;
                    } else {
                        $data['id'] = $row->id;
                        $toUpdate[] = $data;
                    }
                }

                
            }

            if (!empty($toInsert)) $this->employeeedubackgroundModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->employeeedubackgroundModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function storeSkills($emp_id, $rows)
    {          
        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                if(is_array($row)){
                    $data = [
                        'employee_id'           => $emp_id,
                        'skill'                 => $row['skill'],
                    ];
                }else{
                    $data = [
                        'employee_id'           => $emp_id,
                        'skill'                 => $row->skill,
                    ];
                }

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->employeeskillModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->employeeskillModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function storeTrainings($employeeId, $rows): void
    {
        if (! is_array($rows)) {
            throw new \InvalidArgumentException('Training records must be provided as a list.');
        }

        $existing = $this->employeeTrainingModel
            ->where('employee_id', (int) $employeeId)
            ->findAll();
        $existingById = [];
        foreach ($existing as $record) {
            $existingById[(int) $record['id']] = true;
        }

        $submittedIds = [];
        $toInsert = [];
        $toUpdate = [];
        $allowedStatuses = ['Planned', 'In Progress', 'Completed', 'Cancelled'];
        $allowedDeliveryTypes = ['In person', 'Online', 'Hybrid', 'Other'];
        $now = date('Y-m-d H:i:s');

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['training_title'] ?? ''));
            if ($title === '') {
                continue;
            }
            if (mb_strlen($title) > 255) {
                throw new \InvalidArgumentException('Training titles must be 255 characters or fewer.');
            }

            $startDate = $this->normalizeTrainingDate($row['start_date'] ?? '');
            $endDate = $this->normalizeTrainingDate($row['end_date'] ?? '');
            if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
                throw new \InvalidArgumentException('A training end date cannot be before its start date.');
            }

            $status = trim((string) ($row['status'] ?? 'Planned'));
            if (! in_array($status, $allowedStatuses, true)) {
                throw new \InvalidArgumentException('Choose a valid training status.');
            }

            $deliveryType = trim((string) ($row['delivery_type'] ?? ''));
            if ($deliveryType !== '' && ! in_array($deliveryType, $allowedDeliveryTypes, true)) {
                throw new \InvalidArgumentException('Choose a valid training delivery type.');
            }

            $hoursInput = trim((string) ($row['duration_hours'] ?? ''));
            if ($hoursInput !== '' && (! is_numeric($hoursInput) || (float) $hoursInput < 0)) {
                throw new \InvalidArgumentException('Training hours must be a non-negative number.');
            }

            $certificateUrl = $this->nullableTrainingText($row['certificate_url'] ?? '', 2048);
            if ($certificateUrl !== null && filter_var($certificateUrl, FILTER_VALIDATE_URL) === false) {
                throw new \InvalidArgumentException('Enter a valid certificate or document URL.');
            }

            $record = [
                'employee_id'    => (int) $employeeId,
                'training_title' => $title,
                'provider'       => $this->nullableTrainingText($row['provider'] ?? '', 255),
                'category'       => $this->nullableTrainingText($row['category'] ?? '', 120),
                'start_date'     => $startDate,
                'end_date'       => $endDate,
                'duration_hours' => $hoursInput === '' ? null : round((float) $hoursInput, 2),
                'delivery_type'  => $deliveryType === '' ? null : $deliveryType,
                'status'         => $status,
                'certificate_url'=> $certificateUrl,
                'notes'          => $this->nullableTrainingText($row['notes'] ?? ''),
                'updated_by'     => session()->get('user_id'),
                'updated_at'     => $now,
            ];

            $rowId = (int) ($row['id'] ?? 0);
            if ($rowId > 0 && isset($existingById[$rowId])) {
                $record['id'] = $rowId;
                $submittedIds[] = $rowId;
                $toUpdate[] = $record;
            } else {
                $record['created_by'] = session()->get('user_id');
                $record['created_at'] = $now;
                $toInsert[] = $record;
            }
        }

        $deletedIds = array_diff(array_keys($existingById), $submittedIds);
        $db = Database::connect();
        $db->transBegin();
        try {
            if ($deletedIds !== []) {
                $this->employeeTrainingModel
                    ->where('employee_id', (int) $employeeId)
                    ->whereIn('id', $deletedIds)
                    ->delete();
            }
            if ($toInsert !== [] && $this->employeeTrainingModel->insertBatch($toInsert) === false) {
                throw new \RuntimeException('Training records could not be added.');
            }
            if ($toUpdate !== [] && $this->employeeTrainingModel->updateBatch($toUpdate, 'id') === false) {
                throw new \RuntimeException('Training records could not be updated.');
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Training records could not be saved.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    private function normalizeTrainingDate($value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $date = \DateTime::createFromFormat('!Y-m-d', $value);
        if (! $date || $date->format('Y-m-d') !== $value) {
            throw new \InvalidArgumentException('Enter valid training dates.');
        }
        return $value;
    }

    private function nullableTrainingText($value, ?int $maxLength = null): ?string
    {
        $text = trim((string) $value);
        if ($text === '') {
            return null;
        }
        if ($maxLength !== null && mb_strlen($text) > $maxLength) {
            throw new \InvalidArgumentException('Training details exceed the allowed length.');
        }
        return $text;
    }

    public function storeCompensation($emp_id, $data)
    { 
        $payRate = getValueByName($data, 'pay_rate');
        if (! in_array($payRate, ['Daily', 'Monthly'], true)) {
            $payRate = 'Monthly';
        }
        $this->employeecompensationModel->where(['employee_id'=>$emp_id])->delete();
        $this->employeecompensationModel->save([
            'employee_id'               => $emp_id,   
            'pay_frequency'             => getValueByName($data, 'pay_frequency'),
            'tax_status'                => getValueByName($data, 'tax_status'),
            'basic_pay'                 => getValueByName($data, 'basic_pay'),
            'monthly_pay'                 => getValueByName($data, 'monthly_pay'),
            'pay_rate'                  => $payRate,
            'bank_acc_no'               => getValueByName($data, 'bank_acc_no'),
        ]);
    }

    public function storeBenefits($emp_id, $rows)
    {          
        $toInsert = [];
        $toUpdate = [];
        log_message('debug','Running storeBenefits function');

        if (!empty($rows)){
            foreach ($rows as $row) {
                // if (is_array($row)){
                    $data = [
                        'employee_id'           => $emp_id,
                        'name'                  => $row['name'],
                        'frequency'             => $row['frequency'],
                        'amount'                => $row['amount'],
                    ];

                    log_message('debug',"Row is an array. Row: {$row['id']}");
                // }else{
                //     $data = [
                //         'employee_id'           => $emp_id,
                //         'name'                  => $row->name,
                //         'frequency'             => $row->frequency,
                //         'amount'                => $row->amount,
                //     ];

                //     log_message('debug',"Row is an object. Row: {$row->id}");
                // }

                if (empty($row['id']) || $row['id'] === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row['id'];
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->employeebenefitModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->employeebenefitModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function storeEmpDetails($emp_id, $data)
    {         
        $this->employeeemploymentdetailsModel->where(['employee_id'=>$emp_id])->delete(); 
        $this->employeeemploymentdetailsModel->save([
            'employee_id'               => $emp_id,   
            'status'                    => getValueByName($data, 'status'),
            'date_hired'                => getValueByName($data, 'date_hired'),
            'regularization_date'       => getValueByName($data, 'regularization_date'),
            'department_id'             => getValueByName($data, 'department_id'),
            'position_id'               => getValueByName($data, 'position_id'),
            'immediate_supervisor'      => getValueByName($data, 'immediate_supervisor'),
            'work_location'             => getValueByName($data, 'work_location'),
            'employment_type'           => getValueByName($data, 'employment_type'),
            'work_schedule'             => getValueByName($data, 'work_schedule'),
        ]);
    }    

    public function edit($id)
    {
        $isTrainingSection = $this->request->getGet('section') === 'trainings';
        $data['title']                          = $isTrainingSection ? 'Employee Trainings' : 'Edit Employee';
        $data['employee']                       = $this->employeeModel->find($id);
        if (! $data['employee'] || ! employeeIsInCurrentCompany((int) $id)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Employee not found');
        }
        
        $data['companies']                      = $this->companyModel->findAll();
        $data['departments']                    = $this->departmentModel->findAll();
        $data['positions']                      = $this->positionModel->orderBy('name', 'ASC')->findAll();
        
        $data['employee']['company']            = $this->companyModel->find($data['employee']['company_id']);
        $data['employee']['gov_nos']            = @$this->employeegovtnosModel->where(['employee_id'=>$id])->findAll()[0];    
        $data['employee']['edu_background']     = @$this->employeeedubackgroundModel->where(['employee_id'=>$id])->findAll();   
        $data['employee']['employment_details'] = @$this->employeeemploymentdetailsModel->where(['employee_id'=>$id])->findAll()[0];  
        $data['employee']['employment_details']['immediate_supervisor']      = @$this->employeeModel->find(@$data['employee']['employment_details']['immediate_supervisor']); 
        $data['employee']['compensation']       = @$this->employeecompensationModel->where(['employee_id'=>$id])->findAll()[0];   
        $data['employee']['benefits']           = @$this->employeebenefitModel->where(['employee_id'=>$id])->findAll();   
        $data['employee']['skills']             = @$this->employeeskillModel->where(['employee_id'=>$id])->findAll();   
        $data['employee']['trainings']          = $this->employeeTrainingModel
            ->where('employee_id', (int) $id)
            ->orderBy('start_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
        $data['employee']['performance_reviews'] = $this->performanceReviewModel
            ->select('performance_reviews.id, performance_reviews.period_start, performance_reviews.period_end, performance_reviews.status, performance_reviews.overall_score, performance_reviews.overall_rating, performance_reviews.created_at')
            ->where('employee_id', (int) $id)
            ->orderBy('period_end', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
        $loanSummary = $this->employeeGovernmentLoanSummary((int) $id);
        $data['employee']['government_loan_balances'] = $loanSummary['balances'];
        $data['employee']['government_loan_history'] = $loanSummary['history'];
        $data['employee']['ca_ledger'] = $this->employeeCaLedger((int) $id);
        $data['can_manage_login'] = hasPageAccess('Employees', 'write') && employeeIsInCurrentCompany((int) $id);
        $data['employee']['login_account'] = $this->userModel->where('employee_id', (int) $id)->first();
          
        // dd($data);

        $year = date('Y');

        $data['employee']['remaining_leaves'] = $this->leavebalModel
            ->select('total_leaves_sl,total_leaves_vl')
            ->where('employee_id', $id)
            ->where('year', $year)
            ->first();
        // dd($data);

        

        $data['page_name']                  = $isTrainingSection ? 'Trainings' : 'Employee';
        
        return view('employee/edit', $data);
    }

    public function loanLedgerPdf($id)
    {
        $employeeId = (int) $id;
        $employee = $this->employeeModel->find($employeeId);
        if (! $employee || ! employeeIsInCurrentCompany($employeeId)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Employee not found');
        }

        $labels = [
            'sss_calamity' => ['agency' => 'SSS', 'label' => 'Calamity'],
            'sss_salary' => ['agency' => 'SSS', 'label' => 'Salary'],
            'sss_emergency' => ['agency' => 'SSS', 'label' => 'Emergency'],
            'hdmf_multi_purpose' => ['agency' => 'HDMF', 'label' => 'Multi-Purpose'],
            'hdmf_calamity' => ['agency' => 'HDMF', 'label' => 'Calamity'],
            'hdmf_safe' => ['agency' => 'HDMF', 'label' => 'Safe'],
            'ca' => ['agency' => 'CA', 'label' => 'Cash Advance'],
        ];
        $requestedTypes = $this->request->getGet('loan_types');
        $requestedTypes = is_array($requestedTypes) ? array_unique($requestedTypes) : [];
        $selectedTypes = array_values(array_filter(
            array_keys($labels),
            static fn (string $type): bool => in_array($type, $requestedTypes, true)
        ));
        if ($selectedTypes === []) {
            return redirect()->to(base_url('employee/edit/' . $employeeId))->with('error', 'Select at least one loan type to print.');
        }

        $loanSummary = $this->employeeGovernmentLoanSummary($employeeId);
        $caLedger = $this->employeeCaLedger($employeeId);
        $ledgers = [];
        foreach ($selectedTypes as $loanType) {
            if ($loanType === 'ca') {
                $ledgers[] = [
                    'agency' => 'CA',
                    'label' => 'Cash Advance',
                    'opening' => (float) $caLedger['approved_issued'],
                    'balance_date' => null,
                    'paid' => (float) $caLedger['paid'],
                    'remaining' => (float) $caLedger['remaining'],
                    'transactions' => $caLedger['transactions'],
                    'is_ca' => true,
                ];
                continue;
            }

            $loan = $loanSummary['balances'][$loanType];
            $runningBalance = (float) $loan['opening'];
            $transactions = [];
            foreach ($loanSummary['history'] as $payment) {
                $amount = (float) ($payment['category_payments'][$loanType] ?? 0);
                if ($amount <= 0) continue;
                $runningBalance = max(0, round($runningBalance - $amount, 2));
                $transactions[] = [
                    'date' => (string) ($payment['to'] ?? ''),
                    'type' => 'Payroll Payment',
                    'details' => (string) ($payment['from'] ?? '') . ' – ' . (string) ($payment['to'] ?? ''),
                    'amount' => -$amount,
                    'balance' => $runningBalance,
                ];
            }
            $ledgers[] = [
                'agency' => $loan['agency'],
                'label' => $loan['label'],
                'opening' => (float) $loan['opening'],
                'balance_date' => $loan['effective_date'],
                'paid' => (float) $loan['paid'],
                'remaining' => (float) $loan['remaining'],
                'transactions' => $transactions,
                'is_ca' => false,
            ];
        }

        $logoPath = FCPATH . 'public/images/jvc-logo.png';
        if (! is_file($logoPath)) $logoPath = FCPATH . 'images/jvc-logo.png';
        $data = [
            'employee' => $employee,
            'company' => $this->companyModel->find((int) $employee['company_id']),
            'loan_ledgers' => $ledgers,
            'jvc_logo' => is_file($logoPath) ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath)) : null,
        ];
        $dompdf = new \Dompdf\Dompdf(new \Dompdf\Options(['isRemoteEnabled' => false]));
        $dompdf->loadHtml(view('employee/loan_ledger_pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="employee-loan-ledger-' . $employeeId . '.pdf"')
            ->setBody($dompdf->output());
    }

    private function employeeGovernmentLoanSummary(int $employeeId): array
    {
        $categories = [
            'sss_calamity' => ['agency' => 'SSS', 'label' => 'Calamity'],
            'sss_salary' => ['agency' => 'SSS', 'label' => 'Salary'],
            'sss_emergency' => ['agency' => 'SSS', 'label' => 'Emergency'],
            'hdmf_multi_purpose' => ['agency' => 'HDMF', 'label' => 'Multi-Purpose'],
            'hdmf_calamity' => ['agency' => 'HDMF', 'label' => 'Calamity'],
            'hdmf_safe' => ['agency' => 'HDMF', 'label' => 'Safe'],
        ];
        $balances = [];
        $paidByCategory = array_fill_keys(array_keys($categories), 0.0);
        $db = Database::connect();
        if ($db->tableExists('employee_government_loans')) {
            foreach ($db->table('employee_government_loans')->where('employee_id', $employeeId)->get()->getResultArray() as $account) {
                $balances[$account['loan_type']] = [
                    'opening' => (float) $account['opening_balance'],
                    'effective_date' => $account['effective_date'],
                ];
            }
        }

        $history = [];
        if ($db->tableExists('payroll_summary') && $db->tableExists('payroll')) {
            $payments = $db->table('payroll_summary ps')
                ->select('ps.id AS summary_id, ps.hdmf_loan, ps.sss_loan, p.from, p.to, p.payroll_type')
                ->join('payroll p', 'p.id = ps.payroll_id')
                ->where('ps.employee_id', $employeeId)
                ->groupStart()->where('ps.hdmf_loan !=', 0)->orWhere('ps.sss_loan !=', 0)->groupEnd()
                ->orderBy('p.to', 'ASC')->orderBy('p.id', 'ASC')->get()->getResultArray();
            $summaryIds = array_map(static fn ($payment) => (int) $payment['summary_id'], $payments);
            $allocations = [];
            if ($summaryIds !== [] && $db->tableExists('employee_government_loan_allocations')) {
                foreach ($db->table('employee_government_loan_allocations')->whereIn('payroll_summary_id', $summaryIds)->get()->getResultArray() as $allocation) {
                    $allocations[(int) $allocation['payroll_summary_id']][$allocation['loan_type']] = (float) $allocation['amount'];
                }
            }

            foreach ($payments as $payment) {
                $summaryId = (int) $payment['summary_id'];
                if (isset($allocations[$summaryId])) {
                    $categoryPayments = array_replace(array_fill_keys(array_keys($categories), 0.0), $allocations[$summaryId]);
                } else {
                    $categoryPayments = array_fill_keys(array_keys($categories), 0.0);
                    $categoryPayments['hdmf_multi_purpose'] = abs((float) $payment['hdmf_loan']);
                    $categoryPayments['sss_salary'] = abs((float) $payment['sss_loan']);
                }
                foreach ($categories as $loanType => $category) {
                    $paidByCategory[$loanType] += (float) ($categoryPayments[$loanType] ?? 0);
                }
                $history[] = $payment + ['category_payments' => $categoryPayments];
            }
        }

        foreach ($categories as $loanType => $category) {
            $opening = (float) ($balances[$loanType]['opening'] ?? 0);
            $paid = (float) $paidByCategory[$loanType];
            $balances[$loanType] = [
                'agency' => $category['agency'],
                'label' => $category['label'],
                'opening' => $opening,
                'effective_date' => $balances[$loanType]['effective_date'] ?? null,
                'paid' => $paid,
                'remaining' => max(0, round($opening - $paid, 2)),
            ];
        }

        return ['balances' => $balances, 'history' => $history];
    }

    private function employeeCaLedger(int $employeeId): array
    {
        $db = Database::connect();
        $caRecords = $db->table('ca')
            ->where('employee_id', $employeeId)
            ->orderBy('date_issued', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();
        $paymentRows = $db->table('payroll_summary ps')
            ->select('ps.ca_payment, p.id AS payroll_id, p.from, p.to')
            ->join('payroll p', 'p.id = ps.payroll_id')
            ->where('ps.employee_id', $employeeId)
            ->where('ps.ca_payment >', 0)
            ->orderBy('p.to', 'ASC')->orderBy('p.id', 'ASC')->get()->getResultArray();

        $transactions = [];
        $approvedIssued = 0.0;
        foreach ($caRecords as $ca) {
            if (strtolower(trim((string) ($ca['status'] ?? ''))) !== 'approved') continue;
            $amount = max(0, (float) ($ca['amount'] ?? 0));
            $approvedIssued += $amount;
            $transactions[] = [
                'date' => (string) ($ca['date_issued'] ?? ''),
                'sort_order' => 0,
                'type' => 'CA Issued',
                'details' => trim((string) ($ca['reason'] ?? 'Cash advance')),
                'amount' => $amount,
            ];
        }
        $paidTotal = 0.0;
        foreach ($paymentRows as $payment) {
            $amount = max(0, (float) ($payment['ca_payment'] ?? 0));
            $paidTotal += $amount;
            $transactions[] = [
                'date' => (string) ($payment['to'] ?? ''),
                'sort_order' => 1,
                'type' => 'Payroll Payment',
                'details' => (string) ($payment['from'] ?? '') . ' – ' . (string) ($payment['to'] ?? ''),
                'amount' => -$amount,
            ];
        }
        usort($transactions, static fn (array $a, array $b): int => [$a['date'], $a['sort_order']] <=> [$b['date'], $b['sort_order']]);

        $runningBalance = 0.0;
        foreach ($transactions as &$transaction) {
            $runningBalance = max(0, round($runningBalance + (float) $transaction['amount'], 2));
            $transaction['balance'] = $runningBalance;
        }
        unset($transaction);

        return [
            'records' => $caRecords,
            'transactions' => $transactions,
            'approved_issued' => round($approvedIssued, 2),
            'paid' => round($paidTotal, 2),
            'remaining' => max(0, round($approvedIssued - $paidTotal, 2)),
        ];
    }

   

    public function delete($id)
    {
        $employeeId = (int) $id;
        if (! $this->employeeModel->find($employeeId)) {
            return redirect()->to(base_url('/employee'))->with('error', 'Employee not found.');
        }

        $ownedTables = [
            'employee_benefits', 'employee_compensation', 'employee_edu_background',
            'employee_employment_details', 'employee_govt_nos', 'employee_skills',
            'employee_trainings', 'leave_balances', 'employee_government_loans',
        ];
        $usage = RecordUsage::find('employees', $employeeId, ['employee_id'], $ownedTables);
        if ($usage !== []) {
            return redirect()->to(base_url('/employee'))->with('error', 'Cannot delete this employee because the record is in use by: ' . implode(', ', $usage) . '.');
        }

        $this->employeebenefitModel->where('employee_id',$id)->delete();
        $this->employeecompensationModel->where('employee_id',$id)->delete();
        $this->employeeedubackgroundModel->where('employee_id',$id)->delete();
        $this->employeeemploymentdetailsModel->where('employee_id',$id)->delete();
        $this->employeegovtnosModel->where('employee_id',$id)->delete();
        $this->employeeskillModel->where('employee_id',$id)->delete();
        $this->employeeModel->delete($id);

        return redirect()->to(base_url('/employee'))->with('success', 'Employee deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/employee?search=' . $this->request->getVar('search')));
    }

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    public function deleteSelectedEdu()
    {        
        $ids = $this->request->getJSON(true);      
        
        if (!empty($ids)) {
            $this->employeeedubackgroundModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function deleteSelectedSkills()
    {        
        $ids = $this->request->getJSON(true);      
        
        if (!empty($ids)) {
            $this->employeeskillModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function deleteSelectedChildren()
    {        
        $ids = $this->request->getJSON(true);      
        
        if (!empty($ids)) {
            $this->employeechildrenModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function deleteSelectedBenefits()
    {        
        $ids = $this->request->getJSON(true);      
        
        if (!empty($ids)) {
            $this->employeebenefitModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }


    public function getEmployees()
    {
        $search = $this->request->getVar('search');
        $employeeModel = new EmployeeModel();
        $company_id = session()->get('company_id');

        

        $employeeQuery = $employeeModel
            ->select("id, bio_id, CASE
                WHEN TRIM(COALESCE(last_name, '')) = '' THEN TRIM(COALESCE(first_name, ''))
                WHEN TRIM(COALESCE(first_name, '')) = '' THEN TRIM(COALESCE(last_name, ''))
                ELSE CONCAT(TRIM(last_name), ', ', TRIM(first_name))
            END AS fullname");
        if (! isSuperAdmin()) {
            $employeeQuery->where('company_id', $company_id);
        }
        if ($search) {
            $employeeQuery->groupStart()
                ->like('last_name', $search)
                ->orLike('first_name', $search)
                ->groupEnd();
        }
        $data = $employeeQuery->orderBy('last_name', 'ASC')->orderBy('first_name', 'ASC')->findAll();

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function getEmployeesByPayFrequency()
    {
        $pay_frequency = trim((string) $this->request->getGet('pay_frequency'));
        if (! in_array($pay_frequency, ['weekly', 'semi-monthly'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['message' => 'Choose a valid payroll type.']);
        }
        $employeeModel = new EmployeeModel();
        $company_id = (int) (session()->get('company')['id'] ?? session()->get('company_id') ?? 0);
     
        $employeeQuery = $employeeModel
        ->select("employees.id, employees.bio_id, CONCAT(employees.last_name, ', ', employees.first_name) AS fullname")
        ->join('employee_compensation', 'employee_compensation.employee_id=employees.id', 'LEFT')
        ->where('employee_compensation.pay_frequency', $pay_frequency);
        if (! isSuperAdmin() || $company_id > 0) {
            $employeeQuery->where('employees.company_id', $company_id);
        }
        $data = $employeeQuery->orderBy('employees.last_name', 'ASC')
        ->orderBy('employees.first_name', 'ASC')
        ->findAll();

        // Return JSON
        return $this->response->setJSON($data);
    }
}
