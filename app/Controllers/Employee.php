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
    }

    public function index()
    {
        // dd(session()->get());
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

        // dd($data);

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
          
            $this->employeeModel->save([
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

            $emp_id = $this->employeeModel->getInsertID();   

            $gov_nos = getValueByName($data, 'gov_nos');   
            $edu = getValueByName($data, 'edu_background');
            $skills = getValueByName($data, 'skills');
            $benefits = getValueByName($data, 'benefits');
            $compensation = getValueByName($data, 'compensation');  
            $emp_details = getValueByName($data, 'emp_details'); 

            $this->storeGovtNos($emp_id,  $gov_nos);
            $this->storeEdu($emp_id,  $edu);
            $this->storeSkills($emp_id,  $skills);
            $this->storeBenefits($emp_id,  $benefits);
            $this->storeCompensation($emp_id,  $compensation);
            $this->storeEmpDetails($emp_id,  $emp_details);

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
                }else{
                    $data = [
                        'employee_id'       => $emp_id,
                        'level'             => $row->level,
                        'school'            => $row->school,   
                        'course'            => $row->course,                 
                        'year_attended'     => $row->year_attended,
                    
                    ];
                }

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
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

        if (!empty($rows)){
            foreach ($rows as $row) {
                if (is_array($row)){
                    $data = [
                        'employee_id'           => $emp_id,
                        'name'                  => $row['name'],
                        'frequency'             => $row['frequency'],
                        'amount'                => $row['amount'],
                    ];
                }else{
                    $data = [
                        'employee_id'           => $emp_id,
                        'name'                  => $row->name,
                        'frequency'             => $row->frequency,
                        'amount'                => $row->amount,
                    ];
                }

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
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
}
