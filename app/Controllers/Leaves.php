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

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'Leaves';
        return view('leaves/index', $data);
    }

    public function pdf($id)
    {
        $leave = $this->leaveModel->find((int) $id);
        if (! $leave || ! employeeIsInCurrentCompany((int) $leave['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Leave request not found');
        }

        $employee = $this->employeeModel->find((int) $leave['employee_id']);
        if (! $employee) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Leave request not found');
        }
        $logoPath = FCPATH . 'public/images/jvc-logo.png';
        if (! is_file($logoPath)) $logoPath = FCPATH . 'images/jvc-logo.png';
        $data = [
            'title' => 'Leave Request',
            'company' => $this->companyModel->find((int) $employee['company_id']),
            'jvc_logo' => is_file($logoPath) ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath)) : null,
            'employee' => $employee,
            'leave' => $leave,
            'supervisor' => ! empty($leave['supervisor']) ? $this->employeeModel->find((int) $leave['supervisor']) : null,
            'hro' => ! empty($leave['hro']) ? $this->employeeModel->find((int) $leave['hro']) : null,
            'equipment_operator' => ! empty($leave['equipment_operator_id']) ? $this->employeeModel->find((int) $leave['equipment_operator_id']) : null,
        ];

        $dompdf = new \Dompdf\Dompdf(new \Dompdf\Options(['isRemoteEnabled' => false]));
        $dompdf->loadHtml(view('leaves/print_pdf', $data));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="leave-request-' . (int) $id . '.pdf"')
            ->setBody($dompdf->output());
    }

    public function balances()
    {
        $year = (int) date('Y');
        $searchTerm = trim((string) ($this->request->getGet('search') ?? ''));
        $balanceEmployeeQuery = (new EmployeeModel())
            ->select('employees.id, employees.first_name, employees.last_name, employees.middle_name, companies.company_code')
            ->join('companies', 'companies.id = employees.company_id', 'LEFT')
            ->orderBy('employees.last_name', 'ASC')
            ->orderBy('employees.first_name', 'ASC');
        if (! isSuperAdmin()) {
            $balanceEmployeeQuery->where('employees.company_id', (int) session()->get('company_id'));
        }
        if ($searchTerm !== '') {
            $balanceEmployeeQuery->groupStart()
                ->like('employees.first_name', $searchTerm)
                ->orLike('employees.last_name', $searchTerm)
                ->orLike('employees.middle_name', $searchTerm)
                ->orLike('employees.employee_no', $searchTerm)
                ->orLike('companies.company_code', $searchTerm)
                ->groupEnd();
        }
        $balanceEmployees = $balanceEmployeeQuery->paginate(20, 'leave_balances');
        $usedLeaveByEmployee = [];
        $balanceEmployeeIds = array_map('intval', array_column($balanceEmployees, 'id'));
        if ($balanceEmployeeIds !== []) {
            $usedLeaveRows = (new LeaveModel())
                ->select('employee_id, leave_type, SUM(ndays) AS used_days')
                ->whereIn('employee_id', $balanceEmployeeIds)
                ->where('leave_status', 'approved')
                ->where('start_date >=', sprintf('%04d-01-01', $year))
                ->where('start_date <', sprintf('%04d-01-01', $year + 1))
                ->groupBy(['employee_id', 'leave_type'])
                ->findAll();
            foreach ($usedLeaveRows as $usedLeaveRow) {
                $usedLeaveByEmployee[(int) $usedLeaveRow['employee_id']][$usedLeaveRow['leave_type']] = (float) $usedLeaveRow['used_days'];
            }
        }

        $data['leave_balance_year'] = $year;
        $data['leave_balance_search'] = $searchTerm;
        $data['pager'] = $balanceEmployeeQuery->pager;
        $data['leave_balances'] = array_map(static function (array $employee) use ($usedLeaveByEmployee): array {
            $employeeId = (int) $employee['id'];
            $sickUsed = $usedLeaveByEmployee[$employeeId]['sl'] ?? 0.0;
            $vacationUsed = $usedLeaveByEmployee[$employeeId]['vl'] ?? 0.0;
            $employee['sick_leave_allowable'] = 5.0;
            $employee['sick_leave_used'] = $sickUsed;
            $employee['sick_leave_remaining'] = max(0.0, 5.0 - $sickUsed);
            $employee['vacation_leave_allowable'] = 5.0;
            $employee['vacation_leave_used'] = $vacationUsed;
            $employee['vacation_leave_remaining'] = max(0.0, 5.0 - $vacationUsed);
            return $employee;
        }, $balanceEmployees);

        $data['title'] = 'Annual Leave Balances';
        $data['page_name'] = 'Leaves';
        return view('leaves/balances', $data);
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
        $employeeQuery = $this->employeeModel;
        if (! isSuperAdmin()) {
            $employeeQuery->where('company_id', (int) session()->get('company_id'));
        }
        $data['employees'] = $employeeQuery->findAll();

        // dd(session()->get());
        return view('leaves/create', $data);
    }    
    
    public function store()
    {  
        $data = $this->request->getJSON();
        if (! is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'msg' => 'Invalid leave request.']);
        }

        $emp_id = (int) $this->getValueByName($data, 'employee_name');
        if (! employeeIsInCurrentCompany((int) $emp_id)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'msg' => 'Employee is outside your company.']);
        }
        $leaveType = (string) $this->getValueByName($data, 'leave_type');
        if (! in_array($leaveType, ['sl', 'vl', 'pl', 'mpl', 'bl', 'ol'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'msg' => 'Choose a valid leave type.']);
        }

        $startValue = trim((string) $this->getValueByName($data, 'start_date_leave'));
        $endValue = trim((string) $this->getValueByName($data, 'end_date_leave'));
        $start = \DateTime::createFromFormat('!Y-m-d\\TH:i', $startValue);
        $end = \DateTime::createFromFormat('!Y-m-d\\TH:i', $endValue);
        if (! $start || ! $end || $start->format('Y-m-d\\TH:i') !== $startValue
            || $end->format('Y-m-d\\TH:i') !== $endValue || $start >= $end) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'msg' => 'Choose a valid start and end date.']);
        }

        $employee = $this->employeeModel->find((int) $emp_id);
        $working_days = $this->companyModel->find((int) $employee['company_id']);

        $workingHours = getWorkingHours($start, $end, [
            'working_day_from'=>$working_days['working_day_from'],
            'working_day_to'=>$working_days['working_day_to'],
        ]);

        

        // Convert to equivalent working days (8 hrs/day)
        $requestedDays = round($workingHours / 8, 2);
        if ($requestedDays <= 0) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'msg' => 'The selected range contains no working leave hours.']);
        }

        $remaining = $this->getRemainingLeaves($emp_id);
        $status = (string) ($this->getValueByName($data, 'leave_status') ?: 'pending');
        if (! in_array($status, ['approved', 'not approved', 'pending'], true)) {
            $status = 'pending';
        }
        if (! isAdminUser()) {
            $status = 'pending';
        }
        
        if (($leaveType === 'sl' && $requestedDays > (float) $remaining['total_leaves_sl'])
            || ($leaveType === 'vl' && $requestedDays > (float) $remaining['total_leaves_vl'])) {
            $leave_with_pay = ['sl' => 'Sick Leave', 'vl' => 'Vacation Leave'];
            return $this->response->setJSON(['status' => 'error',
                'msg' => "Not enough {$leave_with_pay[$leaveType]} balance!",
                'workingHours' => $workingHours,
                'requestedDays' => $requestedDays,
                'remaining' => $remaining,
            ]);
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $saved = $this->leaveModel->save([
                'doc_no' => $this->getValueByName($data, 'doc_no') ?? $this->getValueByName($data, 'document_no'),
                'rev_no' => $this->getValueByName($data, 'rev_no') ?? $this->getValueByName($data, 'revision_no'),
                'effectivity_date' => $this->getValueByName($data, 'effectivity_date') ?: null,
                'date' => date('Y-m-d'),
                'employee_id' => $emp_id,
                'leave_type' => $leaveType,
                'start_date' => $start->format('Y-m-d H:i:s'),
                'end_date' => $end->format('Y-m-d H:i:s'),
                'ndays' => $requestedDays,
                'reason' => $this->getValueByName($data, 'reason_for_leave'),
                'supporting_docs' => $this->getValueByName($data, 'supporting_docs'),
                'leave_status' => $status,
                'comments' => $this->getValueByName($data, 'comments'),
                'supervisor' => (int) ($this->getValueByName($data, 'supervisor') ?: 0),
                'supervisor_date' => $this->getValueByName($data, 'supervisor_date') ?: null,
                'hro' => (int) ($this->getValueByName($data, 'hro') ?: 0),
                'hro_date' => $this->getValueByName($data, 'hro_date') ?: null,
            ]);
            if ($saved === false) {
                throw new \RuntimeException('Leave record could not be saved.');
            }

            if ($status === 'approved' && in_array($leaveType, ['sl', 'vl'], true)) {
                $balanceField = 'total_leaves_' . $leaveType;
                $db->table('leave_balances')
                    ->set($balanceField, $balanceField . ' - ' . number_format($requestedDays, 2, '.', ''), false)
                    ->where('employee_id', $emp_id)
                    ->where('year', (int) date('Y'))
                    ->update();
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Leave transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Leave creation failed: {message}', ['message' => $exception->getMessage()]);
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'msg' => 'Leave could not be saved. Please check the details and try again.']);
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

        if (! $data['leave'] || ! employeeIsInCurrentCompany((int) $data['leave']['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Leave not found');
        }
       
        
        $data['leave']['employee']         =  $this->employeeModel->find( @$data['leave']['employee_id']);  
        $data['leave']['supervisor']       =  $this->employeeModel->find( @$data['leave']['supervisor']);  
        $data['leave']['hro']              =  $this->employeeModel->find( @$data['leave']['hro']); 

        //dd($data);

        $data['page_name']                  = 'Leaves';
        
        return view('leaves/edit', $data);
    }

    public function update($id)
    {
        $data=  $this->request->getJSON(); 
        $leave = $this->leaveModel->find((int) $id);
        $employeeId = (int) $this->getValueByName($data, 'employee_name');
        if (! $leave || ! employeeIsInCurrentCompany((int) $leave['employee_id']) || ! employeeIsInCurrentCompany($employeeId)) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Leave not found.']);
        }

        $start = new \DateTime(date('Y-m-d H:i:s',  strtotime($this->getValueByName($data, 'start_date_leave'))));
        $end   = new \DateTime(date('Y-m-d H:i:s',  strtotime($this->getValueByName($data, 'end_date_leave'))));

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
            
            
            'start_date'                => $start->format('Y-m-d H:i:s'),
            'end_date'                  => $end->format('Y-m-d H:i:s'),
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
        if (! $leave || ! employeeIsInCurrentCompany((int) $leave['employee_id'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Leave not found');
        }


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
            if (! employeeIsInCurrentCompany((int) $emp_id)) {
                return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'Employee not found.']);
            }
            $data = $employeeModel  
            ->select('employees.*,departments.name AS dep_name,positions.name AS pos_name')  
            ->join('employee_employment_details eed','eed.employee_id=employees.id') 
            ->join('departments','departments.id=eed.department_id')
            ->join('positions','positions.id=eed.position_id')
            ->where(['employees.id'=> $emp_id])
            ->findAll()[0];
        } else {
            $employeeQuery = $employeeModel;
            if (! isSuperAdmin()) {
                $employeeQuery->where('company_id', (int) session()->get('company_id'));
            }
            $data = $employeeQuery->findAll();
        }

        //get leave balance
        $leave_bal = $this->getRemainingLeaves($emp_id);

        $leaveId = (int) $this->request->getPost('leave_id');
        if ($leaveId > 0) {
            $editingLeave = $this->leaveModel->find($leaveId);
            if ($editingLeave
                && (int) $editingLeave['employee_id'] === (int) $emp_id
                && ($editingLeave['leave_status'] ?? '') === 'approved'
                && in_array($editingLeave['leave_type'] ?? '', ['sl', 'vl'], true)
                && (int) date('Y', strtotime((string) $editingLeave['start_date'])) === (int) date('Y')) {
                $balanceField = 'total_leaves_' . $editingLeave['leave_type'];
                $leave_bal[$balanceField] = round(
                    (float) ($leave_bal[$balanceField] ?? 0) + (float) ($editingLeave['ndays'] ?? 0),
                    2
                );
            }
        }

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

