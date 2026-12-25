<?php
namespace App\Controllers;
use App\Models\CompanyModel;
use CodeIgniter\Controller;
use Config\Database;

class Company extends Controller
{
    protected $companyModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
    }

    public function index()
    {
        $data['title'] = 'Company List';       

        // Load Company Model
        $model = new CompanyModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['companies'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['companies'] as $key => $value) 
        {           
            //do something
        }
        
      

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Companies';
       
        // Return the view with the data
        return view('company/index', $data);
    }


    public function fetch()
    {
        $project_id = $this->request->getGet('project_id');
        $model = new projectmaterialModel();
        $materials = $model->search('project_id',$project_id);
        
        foreach ($materials as $key => $value) {
            $materials[$key]['item'] = $this->itemModel->find($value['item_id']);
            // $materials[$key]['item']['category'] = $this->categoryModel->find($data['category_id']);
            $materials[$key]['item']['unit'] = $this->unitModel->find(@$materials[$key]['item']['unit_id']);
        }

        

        return $this->response->setJSON($materials);

    }

    public function create()
    {
        $data['title'] = 'Add a Company';
        $data['page_name'] = 'Companies';        

        return view('company/create', $data);
    }


    public function store()
    {  
         $this->companyModel->save([
            'company_code' => $this->request->getPost('code'),          
            'company_name' => $this->request->getPost('name'),
            'company_email' => $this->request->getPost('email'),
            'grace_period' => $this->request->getPost('grace_period'),
            'in_am' => $this->request->getPost('in_am'),
            'out_am' => $this->request->getPost('out_am'),
            'in_pm' => $this->request->getPost('in_pm'),
            'out_pm' => $this->request->getPost('out_pm'),
            'working_day_from' => $this->request->getPost('working_day_from'),
            'working_day_to' => $this->request->getPost('working_day_to'),
            
        ]);

        return redirect()->to(base_url('/companies'))->with('success', 'Company added successfully');
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Company';
        $data['company'] = $this->companyModel->find($id);        

        $data['page_name'] = 'Companies';
        
        return view('company/edit', $data);
    }

    public function update($id)
    {
       $this->companyModel->update($id, [
            'company_code' => $this->request->getPost('code'),           
            'company_name' => $this->request->getPost('name'),
            'company_email' => $this->request->getPost('email'),
            'grace_period' => $this->request->getPost('grace_period'),
            'in_am' => $this->request->getPost('in_am'),
            'out_am' => $this->request->getPost('out_am'),
            'in_pm' => $this->request->getPost('in_pm'),
            'out_pm' => $this->request->getPost('out_pm'),
            'working_day_from' => $this->request->getPost('working_day_from'),
            'working_day_to' => $this->request->getPost('working_day_to'),
            
        ]);

        return redirect()->to(base_url('/companies'))->with('success', 'Company updated successfully');
    }

    public function delete($id)
    {
        $companyId = (int) $id;
        if ($companyId <= 0 || ! $this->companyModel->find($companyId)) {
            return redirect()->to(base_url('/companies'))->with('error', 'Company not found.');
        }

        $db = db_connect();
        $usage = [];
        // Keep this list limited to tables that own a company_id reference. Employee
        // transactions that belong to a company are protected through employees/payroll.
        foreach ([
            'employees', 'users', 'dtr', 'payroll', 'selfies', 'performance_reviews',
            'employee_ranking_periods', 'payroll_retro_adjustments', 'performance_eval_thresholds',
        ] as $table) {
            if ($db->tableExists($table) && $db->fieldExists('company_id', $table)
                && $db->table($table)->where('company_id', $companyId)->countAllResults() > 0) {
                $usage[] = $table;
            }
        }

        if ($usage !== []) {
            return redirect()->to(base_url('/companies'))->with(
                'error',
                'Cannot delete this company because it is in use by: ' . implode(', ', $usage) . '.'
            );
        }

        $this->companyModel->delete($companyId);

        return redirect()->to(base_url('/companies'))->with('success', 'Company deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/companies?search=' . $this->request->getVar('search')));
    }
   
    public function getCompanies()
    {
        $search = $this->request->getVar('search');
        $companyModel = new CompanyModel();

        if ($search) {
            $data = $companyModel->like('company_code', $search)->orderBy('company_code', 'ASC')->findAll();
        } else {
            $data = $companyModel->orderBy('company_code', 'ASC')->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function setCompany()
    {
        if (! isSuperAdmin()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error']);
        }

        $value = $this->request->getPost('selected_id');

        if (!$value) {
            return $this->response->setJSON([
                'status' => 'error'
            ]);
        }

        $company = $this->companyModel->find($value);
        if (! $company) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error']);
        }
        session()->set('company', $company);
        session()->set('company_id', (int) $company['id']);

        return $this->response->setJSON([
            'status' => 'success',
            'company_id' => $value,
            'company_code' => $company['company_code']
        ]);
    }
    
}
