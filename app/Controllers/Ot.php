<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;

use App\Models\OtModel;
use App\Models\EmployeeModel;

class Ot extends Controller
{   
    protected $otModel;
    protected $employeeModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->otModel = new OtModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $data['title'] = 'OT';       

        // Load Project Model
        $model = new OtModel(); 

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['ot'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['ot'] as $key => $value) {
            $data['ot'][$key]['employee'] = $this->employeeModel->find($value['employee_id']);            

            // if (empty($data['rs'][$key]['jo'])){
            //     $data['rs'][$key]['project'] = $this->projectModel->find($value['project_id']);
            // }else{
            //     $data['rs'][$key]['project'] = $this->projectModel->find(@$data['rs'][$key]['jo']['project_id']);
            // }
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'OT';
        
        // Return the view with the data
        return view('ot/index', $data);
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

    public function fetchProject()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs = $this->rsModel->find($rs_id);       

        $project = $this->projectModel->find($rs['project_id']);
        if (empty($project)){
            $jo = $this->joModel->find($rs['jo_id']);
            $project = $this->projectModel->find($jo['project_id']);
        }

        return $this->response->setJSON( $project );
    }  

    public function create()
    {
        $data['title'] = 'New OT';
        $data['page_name'] = 'OT';
        $data['employees'] = $this->employeeModel->findAll();       

        return view('ot/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        // dd($data);
          
        $this->otModel->save([
            'doc_no'                            => $this->getValueByName($data, 'doc_no'),  
            'rev_no'                            => $this->getValueByName($data, 'rev_no'),                    
            'effectivity_date'                  => $this->getValueByName($data, 'effectivity_date'),

            'date'                              => date('Y-m-d'),
            'employee_id'                       => $this->getValueByName($data, 'employee_name'),      
            'date_of_ot'                        => $this->getValueByName($data, 'date_of_ot'),
            'start_time'                        => $this->getValueByName($data, 'start_time'),
            'end_time'                          => $this->getValueByName($data, 'end_time'),  
            'reason_for_ot'                     => $this->getValueByName($data, 'reason_for_ot'),
            'desc_of_work_to_be_completed'      => $this->getValueByName($data, 'desc_of_work_to_be_completed'),
            'impact_of_non_approval'            => $this->getValueByName($data, 'impact_of_non_approval'),
            'requested_by'                      => $this->getValueByName($data, 'requested_by'),
            'date_requested'                    => (int) $this->getValueByName($data, 'date_requested'),
            'approved_by'                       => $this->getValueByName($data, 'approved_by'),                
            'date_approved'                     => (int) $this->getValueByName($data, 'date_approved'),
            'reviewed_by'                       => $this->getValueByName($data, 'reviewed_by'),
            'date_reviewed'                     => (int) $this->getValueByName($data, 'date_reviewed'),
            'status'                            => (int) $this->getValueByName($data, 'status'),
        ]);

        $ot_id = $this->otModel->getInsertID(); 
        return $this->response->setJSON(['status' => 'success']);
    
    }        

    public function edit($id)
    {
        $data['title']                      = 'Edit OT';
        $data['ot']                      = $this->otModel->find($id);    
        
        $data['ot']['employee']         =  $this->employeeModel->find( @$data['ot']['employee_id']);  
        $data['ot']['supervisor']       =  $this->employeeModel->find( @$data['ot']['supervisor']);  
        $data['ot']['hro']              =  $this->employeeModel->find( @$data['ot']['hro']); 

        

        $data['page_name']                  = 'Leaves';
        
        return view('leaves/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
       
        $this->leaveModel->update($id, [
            'doc_no'                    => $this->getValueByName($data, 'doc_no'),  
            'rev_no'                    => $this->getValueByName($data, 'rev_no'),                    
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),

            'date'                      => date('Y-m-d'),
            'employee_id'               => $this->getValueByName($data, 'employee_name'),      
            'leave_type'                => $this->getValueByName($data, 'leave_type'),
            'start_date'                => $this->getValueByName($data, 'start_date_leave'),
            'end_date'                  => $this->getValueByName($data, 'end_date_leave'),  
            'reason'                    => $this->getValueByName($data, 'reason_for_leave'),
            'supporting_docs'           => $this->getValueByName($data, 'supporting_docs'),
            'leave_status'              => $this->getValueByName($data, 'leave_status'),
            'comments'                  => $this->getValueByName($data, 'comments'),
            'supervisor'                => (int) $this->getValueByName($data, 'supervisor'),
            'supervisor_date'           => $this->getValueByName($data, 'supervisor_date'),                
            'hro'                       => (int) $this->getValueByName($data, 'hro'),
            'hro_date'                  => $this->getValueByName($data, 'hro_date'),
        ]);        
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->leaveModel->delete($id);        

        return redirect()->to(base_url('/leaves'))->with('success', 'Leave deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/leaves?search=' . $this->request->getVar('search')));
    }

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    

    public function getEmpDetail()
    {
        $emp_id=  $this->request->getPost('emp_id');
        $employeeModel = new EmployeeModel();

        if ($emp_id) {
            $data = $employeeModel  
            ->select('employees.*,departments.name AS dep_name,positions.name AS pos_name')  
            ->join('employee_employment_details eed','eed.employee_id=employees.id') 
            ->join('departments','departments.id=eed.department_id')
            ->join('positions','positions.id=eed.position_id')
            ->where(['employees.id'=> $emp_id])
            ->findAll()[0];
        } else {
            $data = $employeeModel         
            // ->orderBy('rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['status'=>'success','res'=>$data]);
    }
}
