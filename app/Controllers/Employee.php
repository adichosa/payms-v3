<?php
namespace App\Controllers;
use App\Models\EmployeeModel;
use App\Models\CompanyModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use App\Models\UserModel;
use CodeIgniter\Controller;
use Config\Database;

class Employee extends Controller
{   
    protected $employeeModel;    
    protected $companyModel;
    protected $departmentModel;
    protected $positionModel;
    protected $userModel;    
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();    
        $this->companyModel = new CompanyModel();   
        $this->departmentModel = new DepartmentModel();
        $this->positionModel = new PositionModel();      
        $this->userModel = new UserModel();       
    }

    public function index()
    {
        $data['title'] = 'Employee List';       

        // Load Employee Model
        $model = new EmployeeModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['employees'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['employees'] as $key => $value) {
            // $data['rs'][$key]['jo'] = $this->joModel->find($value['jo_id']);
            

            // if (empty($data['rs'][$key]['jo'])){
            //     $data['rs'][$key]['project'] = $this->projectModel->find($value['project_id']);
            // }else{
            //     $data['rs'][$key]['project'] = $this->projectModel->find(@$data['rs'][$key]['jo']['project_id']);
            // }
        }

        // disp($data);
        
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

    public function fetch()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs_detail = $this->rsdetailModel->search('rs_id',$rs_id);    
        $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

        foreach ($rs_detail as $key => $value) {
            $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

            $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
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
        $data=  $this->request->getJSON(); 
        $rs_no = $this->getValueByName($data, 'rs_no');
        // $revision_no = $this->getValueByName($data, 'revision_no');

        $exists = $this->rsModel->where(['rs_no'=> $rs_no])->countAllResults() > 0;

        if ($exists) {     
            
            return $this->response->setJSON(['status' => 'error','msg'=>'Document no. and revision no. is already in used! Please select a unique one.']);
        } else {
          
            $this->rsModel->save([
                'document_no'               => $this->getValueByName($data, 'document_no'),  
                'revision_no'               => $this->getValueByName($data, 'revision_no'),  
                'rs_no'                     => $this->getValueByName($data, 'rs_no'),            
                'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
                'date_requested'            => $this->getValueByName($data, 'date_requested'),
                'date_needed'               => $this->getValueByName($data, 'date_needed'),
                'project_id'                => (int) $this->getValueByName($data, 'project'),  
                'jo_id'                     => (int) $this->getValueByName($data, 'jo_no'),               
                'category_ids'              => $this->getValueByName($data, 'category_ids'),
                'purpose'                   => $this->getValueByName($data, 'purpose'),
                'requested_by'              => (int) $this->getValueByName($data, 'requested_by'),
                'prepared_by'               => (int) $this->getValueByName($data, 'prepared_by'),
                'approved_by'               => (int) $this->getValueByName($data, 'approved_by'),
                'created_by'                => (int) session()->get('user_id'),                
                'equipment_id'              => (int) $this->getValueByName($data, 'truck_no'),
                'equipment_operator_id'     => (int) $this->getValueByName($data, 'equipment_operator'),
            ]);

            $rs_id = $this->rsModel->getInsertID();            
            $this->storeMaterials($rs_id, $this->getValueByName($data, 'materials') );

            return $this->response->setJSON(['status' => 'success']);
        }
    }    

    public function storeMaterials($rs_id, $rows)
    {          

        $toInsert = [];
        $toUpdate = [];

        if (!empty($rows)){
            foreach ($rows as $row) {
                $data = [
                    'rs_id'         => $rs_id,
                    'item_id'       => $row->item_id,
                    'qty'           => $row->qty,                    
                    'remarks'       => $row->remarks,
                  
                ];

                if (empty($row->id) || $row->id === '—') {
                    $toInsert[] = $data;
                } else {
                    $data['id'] = $row->id;
                    $toUpdate[] = $data;
                }
            }

            if (!empty($toInsert)) $this->rsdetailModel->insertBatch($toInsert);
            if (!empty($toUpdate)) $this->rsdetailModel->updateBatch($toUpdate, 'id');
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function edit($id)
    {
        $data['title']                      = 'Edit Requisition Slip';
        $data['rs']                         = $this->rsModel->find($id);       

        // if ($data['rs']['project_id']){
            $data['rs']['project']          =  $this->projectModel->find( @$data['rs']['project_id']);    
        // }else{
            $data['rs']['jo']               = $this->joModel->find($data['rs']['jo_id']);
            // $data['rs']['project']          = $this->projectModel->find( @$data['rs']['jo']['project_id']);    
        // }
        
        $data['rs']['requested_by']         =  $this->userModel->find( @$data['rs']['requested_by']);  
        $data['rs']['prepared_by']          =  $this->userModel->find( @$data['rs']['prepared_by']);  
        $data['rs']['approved_by']          =  $this->userModel->find( @$data['rs']['approved_by']); 

        // $data['rs']['gasstation']           =  $this->gasstationModel->find( @$data['rs']['gas_station_id']); 
        $data['rs']['equipment']            =  $this->equipmentModel->find( @$data['rs']['equipment_id']); 
        $data['rs']['equipment_operator']   =  $this->equipmentoperatorModel->find( @$data['rs']['equipment_operator_id']); 

        // disp($data);

        $data['page_name']                  = 'RS';
        
        return view('rs/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
       
        $res = $this->rsModel->update($id, [
            'document_no'               => $this->getValueByName($data, 'document_no'),  
            'revision_no'               => $this->getValueByName($data, 'revision_no'),     
            'rs_no'                     => $this->getValueByName($data, 'rs_no'),       
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),  
            'date_requested'            => $this->getValueByName($data, 'date_requested'),
            'date_needed'               => $this->getValueByName($data, 'date_needed'),
            'project_id'                => $this->getValueByName($data, 'project'),
            'purpose'                   => $this->getValueByName($data, 'purpose'),
            'requested_by'              => $this->getValueByName($data, 'requested_by'),
            'prepared_by'               => $this->getValueByName($data, 'prepared_by'),
            'approved_by'               => $this->getValueByName($data, 'approved_by'),
            'gas_station_id'            => $this->getValueByName($data, 'gas_station'),
            'equipment_id'              => $this->getValueByName($data, 'truck_no'),
            'equipment_operator_id'     => $this->getValueByName($data, 'equipment_operator'),
          
        ]);

        if ($res){            
            $this->storeMaterials( $id, $this->getValueByName($data, 'materials') );
        }
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->rsModel->delete($id);
        $this->rsdetailModel->where('rs_id',$id)->delete();

        return redirect()->to(base_url('/rs'))->with('success', 'Request slip deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/rs?search=' . $this->request->getVar('search')));
    }

    public function fetchItems()
    {
        $model = new ItemModel();
        $data = $model->select('id, name as text')->orderBy('name', 'ASC')->findAll(); // for Select2 format
        return $this->response->setJSON(['results' => $data]);
    }

    public function delete_selected()
    {        
        $ids = $this->request->getJSON(true);

        if (!empty($ids)) {
            $this->rsdetailModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'no_selection']);
    }

    public function getRS()
    {
        $search = $this->request->getVar('search');
        $rsModel = new rsModel();

        if ($search) {
            $data = $rsModel           
            ->like('rs_no', $search)
            ->findAll();
        } else {
            $data = $rsModel         
            ->orderBy('rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
