<?php
namespace App\Controllers;
use App\Models\FsModel;
use App\Models\EmployeeModel;
use CodeIgniter\Controller;
use Config\Database;

class Fs extends Controller
{   
    protected $fsModel;
    protected $employeeModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->fsModel = new FsModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $data['title'] = 'Field Assignment List';       

        // Load Project Model
        $model = new FsModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['fs'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['fs'] as $key => $value) {
        //    $data['fs'][$key]['employee'] = $this->employeeModel->find($value['employee_id']);
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;

        $page = $this->request->getGet('page') ?? 1;
        $data['page'] = $page;
        $data['search'] = $searchTerm;

        $data['page_name'] = 'FS';        
        
        // Return the view with the data
        return view('fs/index', $data);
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

    // public function fetch()
    // {
    //     $fs_id = $this->request->getGet('fs_id');        
    //     $fs_detail = $this->fsdetailModel->search('fs_id',$fs_id);    
    //     // $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

    //     foreach ($fs_detail as $key => $value) {
    //         $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

    //         $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            
    //         if ($rs_detail[$key]['unit_id']){
    //             $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['unit_id']);
    //         }else{
    //             $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
    //         }
            


    //         $rs_detail[$key]['item']['brand'] = $this->brandModel->find($rs_detail[$key]['item']['brand_id']);
           
    //         $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);
            
    //         foreach ($pos as $key2 => $po) {
                
    //             $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
    //             if (!empty($res)){
    //                 $rs_detail[$key]['po_no'][] = $po['po_no'];
    //             }
    //         }
    //     }

       
       
    //     return $this->response->setJSON( $rs_detail );
    // }

    // public function fetchProject()
    // {
    //     $rs_id = $this->request->getGet('rs_id');        
    //     $rs = $this->rsModel->find($rs_id);       

    //     $project = $this->projectModel->find(@$rs['project_id']);
    //     if (empty($project)){
    //         $jo = $this->joModel->find($rs['jo_id']);
    //         $project = $this->projectModel->find($jo['project_id']);
    //     }

    //     return $this->response->setJSON( $project );
    // }  

    public function create()
    {
        $data['title'] = 'Add Field Assignment';
        $data['page_name'] = 'FS';

        return view('fs/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        if (! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee'))) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'Employee is outside your company.']);
        }
          
        $this->fsModel->save([
            'employee_id'           => $this->getValueByName($data, 'employee'),
            'date'                  => $this->getValueByName($data, 'date'),     
            'no'                    => $this->getValueByName($data, 'no'),       
            'time_started'          => $this->getValueByName($data, 'time_started'),  
            'time_end'              => $this->getValueByName($data, 'time_end'),            
            'requested_by'          => $this->getValueByName($data, 'requested_by'),            
            'approved_by'           => $this->getValueByName($data, 'approved_by'),
            'details'               => serialize($this->getValueByName($data, 'detail')),
            'added_by'              => (int) session()->get('user_id')
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }    

    public function edit($id,$page,$search='')
    {
        $data['title']                      = 'Edit Field Assignment';
        $data['fs']                         = $this->fsModel->find($id);   
        if (! $data['fs'] || ! employeeIsInCurrentCompany((int) $data['fs']['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Field assignment not found');
        }
        $data['fs']['employee']             = $this->employeeModel->find($data['fs']['employee_id']);
        $data['fs']['details']              = unserialize($data['fs']['details']);

        // dd($data);
        
        if ($data['fs']['requested_by'])    $data['fs']['requested_by']         =  $this->employeeModel->find( @$data['fs']['requested_by']);          
        if ($data['fs']['approved_by'])     $data['fs']['approved_by']          =  $this->employeeModel->find( @$data['fs']['approved_by']); 
       

        $data['page_name']                  = 'FS';
        $data['page'] = $page;
        $data['search'] = $search;
        
        return view('fs/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        $fs = $this->fsModel->find((int) $id);
        if (! $fs || ! employeeIsInCurrentCompany((int) $fs['employee_id'])
            || ! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee'))) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Field assignment not found.']);
        }
        $res = $this->fsModel->update($id, [
            'employee_id'           => $this->getValueByName($data, 'employee'),
            'date'                  => $this->getValueByName($data, 'date'),     
            'no'                    => $this->getValueByName($data, 'no'),       
            'time_started'          => $this->getValueByName($data, 'time_started'),  
            'time_end'              => $this->getValueByName($data, 'time_end'),            
            'requested_by'          => $this->getValueByName($data, 'requested_by'),            
            'approved_by'           => $this->getValueByName($data, 'approved_by'),
            'details'               => serialize($this->getValueByName($data, 'detail')),
            'modified_by'           => (int) session()->get('user_id')
        ]);
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $fs = $this->fsModel->find((int) $id);
        if (! $fs || ! employeeIsInCurrentCompany((int) $fs['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Field assignment not found');
        }
        $this->fsModel->delete($id);        

        return redirect()->to(base_url('/fs'))->with('success', 'Field Assignment deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/fs?search=' . $this->request->getVar('search')));
    }  

    public function getFS()
    {
        $search = $this->request->getVar('search');
        $rsModel = new rsModel();

        if ($search) {
            $data = $rsModel
            ->select('rs.*,projects.code')    
            ->join('projects','projects.id=rs.project_id', 'LEFT')       
            ->like('rs.rs_no', $search)
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();
        } else {
            $data = $rsModel      
            ->select('rs.*,projects.code')    
            ->join('projects','projects.id=rs.project_id', 'LEFT')      
            ->orderBy('rs.rs_no', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
}
