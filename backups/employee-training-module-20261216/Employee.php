<?php
namespace App\Controllers;
use App\Models\EmployeeModel;
use App\Models\EmployeeGovtNosModel;
use App\Models\EmployeeEduBackgroundModel;
use App\Models\EmployeeSkillModel;
use App\Models\EmployeeBenefitModel;
use App\Models\EmployeeCompensationModel;
use App\Models\EmployeeEmploymentDetailsModel;
use App\Models\CompanyModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use App\Models\UserModel;
use App\Models\LeaveModel;
use App\Models\LeaveBalModel;
use CodeIgniter\Controller;
use Config\Database;

class Employee extends Controller
{   
    protected $employeeModel;    
    protected $employeegovtnosModel;  
    protected $employeeedubackgroundModel;  
    protected $employeeskillModel;  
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

    public function create()
    {
        $data['title'] = 'Add Employee';
        $data['page_name'] = 'Employee';
        $data['companies'] = $this->companyModel->findAll();   
        foreach ($data['companies'] as $key => $company) {
            //do something
        }    

        $data['departments'] = $this->departmentModel->findAll();
        $data['positions'] = $this->positionModel->findAll();

        // dd(session()->get());

        return view('employee/create', $data);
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

                // Create the linked worker account as part of the same transaction.
                $email = (!empty(getValueByName($data, 'email_address'))? getValueByName($data, 'email_address'): generateRandomEmail());
                $fullname = getValueByName($data, 'first_name') . " ". getValueByName($data, 'middle_name') . " " . getValueByName($data, 'last_name');
                $username =(!empty(getValueByName($data, 'nickname'))?
                    getValueByName($data, 'nickname'):
                    getValueByName($data, 'first_name').getValueByName($data, 'last_name'));
                $company_id = (int) getValueByName($data, 'company_id');
                $userSaved = $this->userModel->save([
                "company_id"        => $company_id,
                "fullname"          => $fullname,
                "username"          => $username,
                "email"             => $email,
                "role_id"           => 5,   //worker
                "employee_id"       => $emp_id,
                "status"            => "active",
                "payroll_access_type"=> "",
                "password"          => password_hash("jvc123",PASSWORD_DEFAULT),
                "extra"             => password_hash("jvc123",PASSWORD_DEFAULT),
                "access_rights"     => 'a:17:{i:0;O:8:"stdClass":2:{s:4:"form";s:13:"Contributions";s:12:"access_right";s:4:"none";}i:1;O:8:"stdClass":2:{s:4:"form";s:14:"Selfie Grabber";s:12:"access_right";s:4:"none";}i:2;O:8:"stdClass":2:{s:4:"form";s:16:"Performance Eval";s:12:"access_right";s:4:"none";}i:3;O:8:"stdClass":2:{s:4:"form";s:9:"Trainings";s:12:"access_right";s:4:"none";}i:4;O:8:"stdClass":2:{s:4:"form";s:7:"Payroll";s:12:"access_right";s:4:"none";}i:5;O:8:"stdClass":2:{s:4:"form";s:3:"DTR";s:12:"access_right";s:4:"none";}i:6;O:8:"stdClass":2:{s:4:"form";s:2:"CA";s:12:"access_right";s:4:"none";}i:7;O:8:"stdClass":2:{s:4:"form";s:22:"Presence Check/ Selfie";s:12:"access_right";s:4:"none";}i:8;O:8:"stdClass":2:{s:4:"form";s:16:"Field Assignment";s:12:"access_right";s:10:"read/write";}i:9;O:8:"stdClass":2:{s:4:"form";s:2:"OT";s:12:"access_right";s:10:"read/write";}i:10;O:8:"stdClass":2:{s:4:"form";s:5:"Leave";s:12:"access_right";s:10:"read/write";}i:11;O:8:"stdClass":2:{s:4:"form";s:12:"Manage Users";s:12:"access_right";s:4:"none";}i:12;O:8:"stdClass":2:{s:4:"form";s:8:"Holidays";s:12:"access_right";s:4:"none";}i:13;O:8:"stdClass":2:{s:4:"form";s:9:"Positions";s:12:"access_right";s:4:"none";}i:14;O:8:"stdClass":2:{s:4:"form";s:11:"Departments";s:12:"access_right";s:4:"none";}i:15;O:8:"stdClass":2:{s:4:"form";s:9:"Companies";s:12:"access_right";s:4:"none";}i:16;O:8:"stdClass":2:{s:4:"form";s:9:"Employees";s:12:"access_right";s:4:"none";}}'
                ]);

                if ($userSaved === false || (int) $this->userModel->getInsertID() < 1) {
                    $db->transRollback();
                    return $this->response->setStatusCode(500)->setJSON([
                        'status' => 'error',
                        'msg'    => 'Could not create the employee user account.',
                    ]);
                }

                $gov_nos = getValueByName($data, 'gov_nos');
                $edu = getValueByName($data, 'edu_background');
                $skills = getValueByName($data, 'skills');
                $benefits = getValueByName($data, 'benefits');
                $compensation = getValueByName($data, 'compensation');
                $emp_details = getValueByName($data, 'emp_details');

                $this->storeGovtNos($emp_id, $gov_nos);
                $this->storeEdu($emp_id, $edu);
                $this->storeSkills($emp_id, $skills);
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
                $uploadPath = FCPATH . 'public/uploads/employees/';

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }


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
                $file->move($uploadPath, $newName);

                // Update employee with photo filename
                $this->employeeModel->update($emp_id, [
                    'photo' => $newName
                ]);
            }


            return $this->response->setJSON(['status' => 'success']);
        }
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
            $benefits = getValueByName($data, 'benefits');
            $compensation = getValueByName($data, 'compensation');  
            $emp_details = getValueByName($data, 'emp_details'); 

            $this->storeGovtNos($id,  $gov_nos);
            $this->storeEdu($id,  $edu);
            $this->storeSkills($id,  $skills);
            $this->storeBenefits($id,  $benefits);
            $this->storeCompensation($id,  $compensation);
            $this->storeEmpDetails($id,  $emp_details);
        
            $file = $this->request->getFile('photo');

            if ($file && $file->isValid()) {
                $uploadPath = FCPATH . 'public/uploads/employees/';

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }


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
                $file->move($uploadPath, $newName);

                // Update employee with photo filename
                $this->employeeModel->update($id, [
                    'photo' => $newName
                ]);
            }
            
            return $this->response->setJSON(['status' => 'success']);
        }catch (Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg'=>'xxxx']);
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

    public function storeCompensation($emp_id, $data)
    { 
        $this->employeecompensationModel->where(['employee_id'=>$emp_id])->delete();
        $this->employeecompensationModel->save([
            'employee_id'               => $emp_id,   
            'pay_frequency'             => getValueByName($data, 'pay_frequency'),
            'tax_status'                => getValueByName($data, 'tax_status'),
            'basic_pay'                 => getValueByName($data, 'basic_pay'),
            'monthly_pay'                 => getValueByName($data, 'monthly_pay'),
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
        $data['title']                          = 'Edit Employee';
        $data['employee']                       = $this->employeeModel->find($id);
        
        $data['companies']                      = $this->companyModel->findAll();
        $data['departments']                    = $this->departmentModel->findAll();
        $data['positions']                      = $this->positionModel->findAll();
        
        $data['employee']['company']            = $this->companyModel->find($data['employee']['company_id']);
        $data['employee']['gov_nos']            = @$this->employeegovtnosModel->where(['employee_id'=>$id])->findAll()[0];    
        $data['employee']['edu_background']     = @$this->employeeedubackgroundModel->where(['employee_id'=>$id])->findAll();   
        $data['employee']['employment_details'] = @$this->employeeemploymentdetailsModel->where(['employee_id'=>$id])->findAll()[0];  
        $data['employee']['employment_details']['immediate_supervisor']      = @$this->employeeModel->find(@$data['employee']['employment_details']['immediate_supervisor']); 
        $data['employee']['compensation']       = @$this->employeecompensationModel->where(['employee_id'=>$id])->findAll()[0];   
        $data['employee']['benefits']           = @$this->employeebenefitModel->where(['employee_id'=>$id])->findAll();   
        $data['employee']['skills']             = @$this->employeeskillModel->where(['employee_id'=>$id])->findAll();   
          
        // dd($data);

        $year = date('Y');

        $data['employee']['remaining_leaves'] = $this->leavebalModel
            ->select('total_leaves_sl,total_leaves_vl')
            ->where('employee_id', $id)
            ->where('year', $year)
            ->first();
        // dd($data);

        

        $data['page_name']                  = 'Employee';
        
        return view('employee/edit', $data);
    }

   

    public function delete($id)
    {
        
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

        

        if ($search) {
            $data = $employeeModel
            ->select("id, bio_id, CONCAT(last_name, ', ', first_name) AS fullname")
            ->where(['company_id'=>$company_id])
            ->like('last_name', $search)
            ->orlike('first_name', $search)   
            ->orderBy('last_name', 'ASC')         
            ->orderBy('first_name', 'ASC')
            ->findAll();
        } else {
            $data = $employeeModel
            ->select("id, bio_id, CONCAT(last_name, ', ', first_name) AS fullname")
            ->where('company_id',$company_id)
            ->select("id, CONCAT(last_name, ', ', first_name) AS fullname")
            ->orderBy('last_name', 'ASC')
            ->orderBy('first_name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function getEmployeesByPayFrequency()
    {
        $pay_frequency = $this->request->getVar('pay_frequency');
        $employeeModel = new EmployeeModel();
        $company_id = session()->get('company_id');
     
        $data = $employeeModel
        ->select("employees.id, employees.bio_id, CONCAT(employees.last_name, ', ', employees.first_name) AS fullname")
        ->join('employee_compensation', 'employee_compensation.employee_id=employees.id', 'LEFT')
        ->where(['employees.company_id'=>$company_id, 'employee_compensation.pay_frequency'=>$pay_frequency])             
        ->orderBy('employees.last_name', 'ASC')         
        ->orderBy('employees.first_name', 'ASC')
        ->findAll();

        // Return JSON
        return $this->response->setJSON($data);
    }
}
