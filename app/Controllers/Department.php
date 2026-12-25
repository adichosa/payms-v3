<?php
namespace App\Controllers;
use App\Models\DepartmentModel;
use App\Libraries\RecordUsage;
use CodeIgniter\Controller;
use Config\Database;

class Department extends Controller
{
    protected $companyModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->departmentModel = new DepartmentModel();
    }

    public function index()
    {
        $data['title'] = 'Department List';       

        // Load Department Model
        $model = new DepartmentModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['departments'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['departments'] as $key => $value) 
        {           
            //do something
        }
        
      

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Departments';
       
        // Return the view with the data
        return view('department/index', $data);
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
        $data['title'] = 'Add Department';
        $data['page_name'] = 'Departments';        

        return view('department/create', $data);
    }


    public function store()
    {  
         $this->departmentModel->save([
            'code' => $this->request->getPost('code'),          
            'name' => $this->request->getPost('name'),
            
            
        ]);

        return redirect()->to(base_url('/departments'))->with('success', 'Department added successfully');
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Department';
        $data['department'] = $this->departmentModel->find($id);        

        $data['page_name'] = 'Departments';
        
        return view('department/edit', $data);
    }

    public function update($id)
    {

       $this->departmentModel->update($id, [
            'code' => $this->request->getPost('code'),           
            'name' => $this->request->getPost('name'),

            
        ]);

        return redirect()->to(base_url('/departments'))->with('success', 'Department updated successfully');
    }

    public function delete($id)
    {
        $departmentId = (int) $id;
        if (! $this->departmentModel->find($departmentId)) {
            return redirect()->to(base_url('/departments'))->with('error', 'Department not found.');
        }
        $usage = RecordUsage::find('departments', $departmentId, ['department_id']);
        if ($usage !== []) {
            return redirect()->to(base_url('/departments'))->with('error', 'Cannot delete this department because it is in use by: ' . implode(', ', $usage) . '.');
        }

        $this->departmentModel->delete($departmentId);
       
        return redirect()->to(base_url('/departments'))->with('success', 'Department deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/departments?search=' . $this->request->getVar('search')));
    }
   
    public function getDepartments()
    {
        $search = $this->request->getVar('search');
        $departmentModel = new DepartmentModel();

        if ($search) {
            $data = $departmentModel
            ->select("*")            
            ->like('code', $search)
            ->orlike('name', $search)   
            ->orderBy('code', 'ASC')  
            ->findAll();
        } else {
            $data = $departmentModel
            ->select("*")   
            ->orderBy('code', 'ASC')  
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
    
}
