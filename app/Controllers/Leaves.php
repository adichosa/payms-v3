<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;
use App\Models\CompanyModel;
use App\Models\LeaveModel;
use App\Models\LeaveBalModel;
use App\Models\EmployeeModel;

class Leaves extends Controller
{   
    protected $leaveModel;
    protected $leavebalModel;
    protected $employeeModel;
    protected $companyModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->leaveModel = new LeaveModel();
        $this->leavebalModel = new LeaveBalModel();
        $this->employeeModel = new EmployeeModel();
        $this->companyModel = new CompanyModel();
    }

    public function index()
    {
        $data['title'] = 'Leaves';       

        // Load Project Model
        $model = new LeaveModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['leaves'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['leaves'] as $key => $value) {
            $data['leaves'][$key]['employee'] = $this->employeeModel->find($value['employee_id']);            

            

            
        }

        // dd($data);
        
        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Leaves';
        
        // Return the view with the data
        return view('leaves/index', $data);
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
        $data['title'] = 'New Leave';
        $data['page_name'] = 'Leaves';
        $data['employees'] = $this->employeeModel->findAll();       

        // dd(session()->get());
        return view('leaves/create', $data);
    }    
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        $emp_id = $this->getValueByName($data, 'employee_name');
        $leave_type = $this->getValueByName($data, 'leave_type');

        $start = new \DateTime(
            date('Y-m-d H:i:s', strtotime($this->getValueByName($data, 'start_date_leave')))
        );

        $end = new \DateTime(
            date('Y-m-d H:i:s', strtotime($this->getValueByName($data, 'end_date_leave')))
        );

        $working_days = $this->companyModel->find(session()->get('company_id'));

        $workingHours = getWorkingHours($start, $end, [
            'working_day_from'=>$working_days['working_day_from'],
            'working_day_to'=>$working_days['working_day_to'],
        ]);

        

        // Convert to equivalent working days (8 hrs/day)
        $requestedDays = $workingHours / 8;

        // return $this->response->setJSON(['status'=>'debug', 'Requested no. of Days'=>$requestedDays]);

        $remaining = $this->getRemainingLeaves($emp_id);        
        
        if (($leave_type=='sl' && $requestedDays > $remaining['total_leaves_sl'])
            || ($leave_type=='vl' && $requestedDays > $remaining['total_leaves_vl'])) {  
            
            $leave_with_pay=['sl'=>'Sick Leave', 'vl'=>'Vacation Leave'];
            return $this->response->setJSON(['status' => 'error',
                'msg'=>"Not enough {$leave_with_pay[$leave_type]} balance!",
                'workingHours'=>$workingHours,
                'requestedDays'=>$requestedDays,
                'remaining'=> $remaining
                
            ]);
        }

        $this->leaveModel->save([
            'doc_no'                    => $this->getValueByName($data, 'doc_no'),  
            'rev_no'                    => $this->getValueByName($data, 'rev_no'),                    
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),

            'date'                      => date('Y-m-d'),
            'employee_id'               => $this->getValueByName($data, 'employee_name'),      
            'leave_type'                => $this->getValueByName($data, 'leave_type'),

            'start_date'                => $start->format('Y-m-d H:i'),
            'end_date'                  => $end->format('Y-m-d H:i'), 
            'ndays'                     => $this->getValueByName($data, 'total_leave_days'),

            'reason'                    => $this->getValueByName($data, 'reason_for_leave'),
            'supporting_docs'           => $this->getValueByName($data, 'supporting_docs'),
            'leave_status'              => $this->getValueByName($data, 'leave_status'),
            'comments'                  => $this->getValueByName($data, 'comments'),
            'supervisor'                => (int) $this->getValueByName($data, 'supervisor'),
            'supervisor_date'           => $this->getValueByName($data, 'supervisor_date'),                
            'hro'                       => (int) $this->getValueByName($data, 'hro'),
            'hro_date'                  => $this->getValueByName($data, 'hro_date'),
        ]);


        //Update only if approved
        if ($this->getValueByName($data, 'leave_status')=='approved'){
            $leave_id = $this->leaveModel->getInsertID(); 

            $leave_id = @$this->leavebalModel
            ->select('id')
            ->where(['employee_id'=>$emp_id, 'year'=>date('Y')])
            ->first();

            $this->leavebalModel->update($leave_id,[
                'total_leaves' => $remaining- $requestedDays
            ]);
        }

        return $this->response->setJSON(['status' => 'success']);
    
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
                    'unit_id'       => $row->unit_id,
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
        $data['title']                      = 'Edit Leave';
        $data['leave']                      = $this->leaveModel->find($id);       

       
        
        $data['leave']['employee']         =  $this->employeeModel->find( @$data['leave']['employee_id']);  
        $data['leave']['supervisor']       =  $this->employeeModel->find( @$data['leave']['supervisor']);  
        $data['leave']['hro']              =  $this->employeeModel->find( @$data['leave']['hro']); 

        // dd($data);

        $data['page_name']                  = 'Leaves';
        
        return view('leaves/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 

        $start = new \DateTime(date('Y-m-d H:i:s',  strtotime($this->getValueByName($data, 'start_date_leave'))));
        $end   = new \DateTime(date('Y-m-d H:i:s',  strtotime($this->getValueByName($data, 'end_date_leave'))));

        $leave = $this->leaveModel->find($id);
        if ($leave['leave_status']=='approved'){
            $n_old = $leave['ndays'];
        }else{
            $n_old = 0;
        }

        $leave_type = $this->getValueByName($data, 'leave_type');
       
        $this->leaveModel->update($id, [
            'doc_no'                    => $this->getValueByName($data, 'doc_no'),  
            'rev_no'                    => $this->getValueByName($data, 'rev_no'),                    
            'effectivity_date'          => $this->getValueByName($data, 'effectivity_date'),

            'date'                      => date('Y-m-d'),
            'employee_id'               => $this->getValueByName($data, 'employee_name'),      
            'leave_type'                => $leave_type,
            
            
            'start_date'                => $start->format('Y-m-d H:i'),
            'end_date'                  => $end->format('Y-m-d H:i'), 
            'ndays'                     => $this->getValueByName($data, 'total_leave_days'),


            'reason'                    => $this->getValueByName($data, 'reason_for_leave'),
            'supporting_docs'           => $this->getValueByName($data, 'supporting_docs'),
            'leave_status'              => $this->getValueByName($data, 'leave_status'),
            'comments'                  => $this->getValueByName($data, 'comments'),
            'supervisor'                => (int) $this->getValueByName($data, 'supervisor'),
            'supervisor_date'           => $this->getValueByName($data, 'supervisor_date'),                
            'hro'                       => (int) $this->getValueByName($data, 'hro'),
            'hro_date'                  => $this->getValueByName($data, 'hro_date'),
        ]);        

        //Update only those are marked approved
        $emp_id = $leave['employee_id'];
        $year = date('Y');
        $n_new = $this->getValueByName($data, 'total_leave_days');


        if (in_array($leave_type,['sl','vl'])){
            if ($this->getValueByName($data, 'leave_status') == "approved"){
            
                $res['update_result'] = $this->leavebalModel->where(['employee_id'=>$emp_id, 'year'=>$year])
                    ->set("total_leaves_{$leave_type}", "total_leaves_{$leave_type} + {$n_old} - {$n_new}", false)
                    ->update();
            }else{
                if ($n_old == $n_new) {
                    $res['update_result'] = $this->leavebalModel->where(['employee_id'=>$emp_id, 'year'=>$year])
                        ->set("total_leaves_{$leave_type}", "total_leaves_{$leave_type} + {$n_old}", false)
                        ->update();
                }else{
                    $res['update_result'] = $this->leavebalModel->where(['employee_id'=>$emp_id, 'year'=>$year])
                    ->set("total_leaves_{$leave_type}", "total_leaves_{$leave_type} + {$n_old} - {$n_new}", false)
                    ->update();
                }

            }
            $res['n_old'] = $n_old;
            $res['n_new'] = $n_new;

            log_message('error', 'Update result: ' . json_encode($res));
        }


        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $leave = $this->leaveModel->find($id);


        //Update only those are marked approved
        if (@$leave['leave_status'] == "approved"){
            $emp_id = $leave['employee_id'];
            $year = date('Y');
            $n = $leave['ndays'];
            $leave_type = $leave['leave_type'];            

            $this->leavebalModel->where(['employee_id'=>$emp_id, 'year'=>$year])
                ->set("total_leaves_{$leave_type}", "total_leaves_{$leave_type} + {$n}", false)
                ->update();
        }
        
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
            $data = $employeeModel->findAll();
        }

        //get leave balance
        $leave_bal = $this->getRemainingLeaves($emp_id);

        //insert leave balance to array $data
        $data['leave_balance']= $leave_bal;


        // Return JSON
        return $this->response->setJSON(['status'=>'success','res'=>$data]);
    }

    public function getOrCreateLeaveBalance($employeeId)
    {
        $year = date('Y');

        $balance = $this->leavebalModel
            ->where('employee_id', $employeeId)
            ->where('year', $year)
            ->get()
            ->getRow();

        if (!$balance) {
            $this->leavebalModel->save([
                'employee_id' => $employeeId,
                'year' => $year,
                'total_leaves_sl' => 5,
                'total_leaves_vl' => 5,
            ]);

            return ['total_leaves_sl'=>5, 'total_leaves_vl'=>5];
        }

        // return $balance->total_leaves;
        return ['total_leaves_sl'=>$balance->total_leaves_sl, 
            'total_leaves_vl'=>$balance->total_leaves_vl];
    }

    public function getUsedLeaves($employeeId, $leave_type)
    {
        $year = date('Y');

        $row = $this->leaveModel
            ->selectSum('ndays', 'total_days')
            ->where('employee_id', $employeeId)
            ->where('leave_status', 'approved')
            ->where('leave_type', $leave_type)
            ->where('YEAR(start_date)', $year)
            ->get()
            ->getRow();

        return $row->total_days ?? 0;
    }

    public function getRemainingLeaves($employeeId)
    {
        $total = $this->getOrCreateLeaveBalance($employeeId);

        $used_sl  = $this->getUsedLeaves($employeeId, 'sl');
        $used_vl  = $this->getUsedLeaves($employeeId, 'vl');

        return $total;
        
    }

}


