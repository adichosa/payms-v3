<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;

use App\Models\CaModel;
use App\Models\EmployeeModel;

class Ca extends Controller
{   
    protected $caModel;
    protected $employeeModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->caModel = new CaModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $data['title'] = 'Cash Advance List';       

        // Load CA Model
        $model = new CaModel(); 

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['ca'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['ca'] as $key => $value) {
            $data['ca'][$key]['employee'] = $this->employeeModel->find($value['employee_id']);
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'CA';
        $data['search'] = $searchTerm;
        // Return the view with the data
        return view('ca/index', $data);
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

    public function fetch()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs_detail = $this->rsdetailModel->search('rs_id',$rs_id);    
        $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

        foreach ($rs_detail as $key => $value) {
            $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

            $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            
            if ($rs_detail[$key]['unit_id']){
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['unit_id']);
            }else{
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
            }
            


            $rs_detail[$key]['item']['brand'] = $this->brandModel->find($rs_detail[$key]['item']['brand_id']);
           
            $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);
            
            foreach ($pos as $key2 => $po) {
                
                $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
                if (!empty($res)){
                    $rs_detail[$key]['po_no'][] = $po['po_no'];
                }
            }
        }
       
        return $this->response->setJSON( $rs_detail );
    }    

    public function create()
    {
        $data['title'] = 'New Cash Advance';
        $data['page_name'] = 'CA';
        $employeeQuery = $this->employeeModel;
        if (! isSuperAdmin()) {
            $employeeQuery->where('company_id', (int) session()->get('company_id'));
        }
        $data['employees'] = $employeeQuery->findAll();

        return view('ca/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        // dd($data);
        if (! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee_name'))) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'Employee is outside your company.']);
        }
          
        $this->caModel->save([
            'doc_no'                            => trim((string) $this->getValueByName($data, 'document_no')),
            'rev_no'                            => trim((string) $this->getValueByName($data, 'revision_no')),
            'effectivity_date'                  => trim((string) $this->getValueByName($data, 'effectivity_date')) ?: null,
            'date_issued'                       => date('Y-m-d',strtotime($this->getValueByName($data, 'date_issued'))),
            'employee_id'                       => $this->getValueByName($data, 'employee_name'),      
            'reason'                            => $this->getValueByName($data, 'reason'),
            'amount'                            => $this->getValueByName($data, 'amount'),      
            'status'                            => $this->getValueByName($data, 'status'),       
            'added_by'                          => (int) session()->get('user_id')
        ]);

        $ca_id = $this->caModel->getInsertID(); 
        return $this->response->setJSON(['status' => 'success']);
    
    }        

    public function edit($id)
    {
        $data['title']                  = 'Edit Cash Advance';
        $data['ca']                     = $this->caModel->find($id);    
        if (! $data['ca'] || ! employeeIsInCurrentCompany((int) $data['ca']['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cash advance not found');
        }
        
        $data['ca']['employee']         =  $this->employeeModel->find( @$data['ca']['employee_id']);  
        $data['ca']['supervisor']       =  $this->employeeModel->find( @$data['ca']['supervisor']);  

        // dd($data);
        

        $data['page_name']                  = 'CA';
        
        return view('ca/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        $ca = $this->caModel->find((int) $id);
        if (! $ca || ! employeeIsInCurrentCompany((int) $ca['employee_id'])
            || ! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee_name'))) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Cash advance not found.']);
        }
       
        $this->caModel->update($id, [
            'doc_no'                            => trim((string) $this->getValueByName($data, 'document_no')),
            'rev_no'                            => trim((string) $this->getValueByName($data, 'revision_no')),
            'effectivity_date'                  => trim((string) $this->getValueByName($data, 'effectivity_date')) ?: null,
            'date_issued'                       => date('Y-m-d',strtotime($this->getValueByName($data, 'date_issued'))),
            'employee_id'                       => $this->getValueByName($data, 'employee_name'),      
            'reason'                            => $this->getValueByName($data, 'reason'),
            'amount'                            => $this->getValueByName($data, 'amount'),             
            'status'                            => $this->getValueByName($data, 'status'),
            'updated_by'                        => (int) session()->get('user_id')
        ]);        
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $ca = $this->caModel->find((int) $id);
        if (! $ca || ! employeeIsInCurrentCompany((int) $ca['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cash advance not found');
        }
        $this->caModel->delete($id);        

        return redirect()->to(base_url('/ca'))->with('success', 'Cash Advance entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/ca?search=' . $this->request->getVar('search')));
    }

    public function getEmpDetail()
    {
        $emp_id=  $this->request->getPost('emp_id');
        $employeeModel = new EmployeeModel();

        if ($emp_id) {
            if (! employeeIsInCurrentCompany((int) $emp_id)) {
                return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Employee not found.']);
            }
            $data = $employeeModel  
            ->select('employees.*,departments.name AS dep_name,positions.name AS pos_name, 
            CONCAT(e_supervisor.last_name,", ", e_supervisor.first_name, " ",e_supervisor.middle_name) AS supervisor')  
            ->join('employee_employment_details eed','eed.employee_id=employees.id','right') 
            ->join('departments','departments.id=eed.department_id','right')
            ->join('positions','positions.id=eed.position_id','right')
            ->join('employees e_supervisor','e_supervisor.id=eed.immediate_supervisor','left')
            ->where(['employees.id'=> $emp_id])
            ->findAll()[0];
        } else {
            $employeeQuery = $employeeModel;
            if (! isSuperAdmin()) {
                $employeeQuery->where('company_id', (int) session()->get('company_id'));
            }
            $data = $employeeQuery
            // ->orderBy('rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['status'=>'success','res'=>$data]);
    }
}
