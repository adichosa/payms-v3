<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;

use App\Models\OtModel;
use App\Models\EmployeeModel;
use App\Models\CompanyModel;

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
        $data['title'] = 'Overtime List';       

        // Load Project Model
        $model = new OtModel(); 

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $query = $model->search($searchTerm);
        if (! isAdminUser()) {
            $query->where('ot.employee_id', (int) session()->get('employee_id'));
        }
        $data['ot'] = $query->paginate(10);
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

    public function pdf($id)
    {
        $ot = $this->otModel->find((int) $id);
        if (! $ot || ! employeeIsInCurrentCompany((int) $ot['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Overtime request not found');
        }

        $employee = $this->employeeModel->find((int) $ot['employee_id']);
        if (! $employee) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Overtime request not found');
        }
        $logoPath = FCPATH . 'public/images/jvc-logo.png';
        if (! is_file($logoPath)) $logoPath = FCPATH . 'images/jvc-logo.png';
        $data = [
            'title' => 'Overtime Request',
            'company' => (new CompanyModel())->find((int) $employee['company_id']),
            'jvc_logo' => is_file($logoPath) ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath)) : null,
            'employee' => $employee,
            'ot' => $ot,
            'requested_by' => $ot['requested_by'] ? $this->employeeModel->find((int) $ot['requested_by']) : null,
            'reviewed_by' => $ot['reviewed_by'] ? $this->employeeModel->find((int) $ot['reviewed_by']) : null,
            'approved_by' => $ot['approved_by'] ? $this->employeeModel->find((int) $ot['approved_by']) : null,
        ];

        $dompdf = new \Dompdf\Dompdf(new \Dompdf\Options(['isRemoteEnabled' => false]));
        $dompdf->loadHtml(view('ot/print_pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="overtime-request-' . (int) $id . '.pdf"')
            ->setBody($dompdf->output());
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
        $data['title'] = 'New Overtime';
        $data['page_name'] = 'OT';
        $employeeQuery = $this->employeeModel->orderBy('last_name', 'ASC')->orderBy('first_name', 'ASC');
        if (! isSuperAdmin()) {
            $employeeQuery->where('company_id', (int) session()->get('company_id'));
        }
        $data['employees'] = $employeeQuery->findAll();

        return view('ot/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        // dd($data);
        if (! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee_name'))) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'Employee is outside your company.']);
        }
          
        $this->otModel->save([
            'doc_no'                            => $this->getValueByName($data, 'document_no'),  
            'rev_no'                            => $this->getValueByName($data, 'revision_no'),                    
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
            'date_requested'                    => $this->getValueByName($data, 'date_requested'),
            'approved_by'                       => $this->getValueByName($data, 'approved_by'),                
            'date_approved'                     => $this->getValueByName($data, 'date_approved'),
            'reviewed_by'                       => $this->getValueByName($data, 'reviewed_by'),
            'date_reviewed'                     => $this->getValueByName($data, 'date_reviewed'),
            'status'                            => $this->getValueByName($data, 'status'),
        ]);

        $ot_id = $this->otModel->getInsertID(); 
        return $this->response->setJSON(['status' => 'success']);
    
    }        

    public function edit($id)
    {
        $data['title']                  = 'Edit Overtime';
        $data['ot']                     = $this->otModel->find($id);    
        if (! $data['ot'] || ! employeeIsInCurrentCompany((int) $data['ot']['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Overtime not found');
        }
        
        $data['ot']['employee']         =  $this->employeeModel->find( @$data['ot']['employee_id']);  
        $employeeQuery = $this->employeeModel->orderBy('last_name', 'ASC')->orderBy('first_name', 'ASC');
        if (! isSuperAdmin()) {
            $employeeQuery->where('company_id', (int) session()->get('company_id'));
        }
        $data['employees'] = $employeeQuery->findAll();
        $data['ot']['supervisor']       =  $this->employeeModel->find( @$data['ot']['supervisor']);  

        if ($data['ot']['requested_by']) $data['ot']['requested_by']=$this->employeeModel->find( @$data['ot']['requested_by']); 
        if ($data['ot']['approved_by']) $data['ot']['approved_by']=$this->employeeModel->find( @$data['ot']['approved_by']);
        if ($data['ot']['reviewed_by']) $data['ot']['reviewed_by']=$this->employeeModel->find( @$data['ot']['reviewed_by']); 

        // dd($data);
        

        $data['page_name']                  = 'OT';
        
        return view('ot/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        $ot = $this->otModel->find((int) $id);
        if (! $ot || ! employeeIsInCurrentCompany((int) $ot['employee_id'])
            || ! employeeIsInCurrentCompany((int) $this->getValueByName($data, 'employee_name'))) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Overtime not found.']);
        }
       
        $this->otModel->update($id, [
            'doc_no'                            => $this->getValueByName($data, 'document_no'),  
            'rev_no'                            => $this->getValueByName($data, 'revision_no'),                    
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
            'date_requested'                    => $this->getValueByName($data, 'date_requested'),
            'approved_by'                       => $this->getValueByName($data, 'approved_by'),                
            'date_approved'                     => $this->getValueByName($data, 'date_approved'),
            'reviewed_by'                       => $this->getValueByName($data, 'reviewed_by'),
            'date_reviewed'                     => $this->getValueByName($data, 'date_reviewed'),
            'status'                            => $this->getValueByName($data, 'status'),
        ]);        
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $ot = $this->otModel->find((int) $id);
        if (! $ot || ! employeeIsInCurrentCompany((int) $ot['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Overtime not found');
        }
        $this->otModel->delete($id);        

        return redirect()->to(base_url('/ot'))->with('success', 'Overtime entry deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/ot?search=' . $this->request->getVar('search')));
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
