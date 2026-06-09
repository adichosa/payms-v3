<?php

namespace App\Controllers;

use App\Models\DtrUploadModel;
use App\Models\DtrUploadDetailModel;
use App\Models\EmployeeModel;


class DtrUpload extends BaseController
{
    protected $dtruploadModel;   
    protected $dtruploaddetailModel; 
    protected $employeeModel; 
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->dtruploadModel = new DtrUploadModel();
        $this->dtruploaddetailModel = new DtrUploadDetailModel();
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        
        // dd(session()->get());
        $data['title'] = 'Uploaded DTR';       
            
        // Load DtrUpload Model
        $model = new DtrUploadModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';
        $data['searchTerm'] = $searchTerm;  

        // Paginate results, passing search term as filter
        $data['dtr'] = $model->search($searchTerm)->paginate(10);
       
        
        // dd(session()->get('company'));

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'DTR';
       
        // Return the view with the data
        return view('dtr/index', $data);
    }
    
    public function upload()
    {
        $data['title'] = 'Upload DTR'; 

       
        

        $data['page_name'] = 'DTR';
       
        // Return the view with the data
        return view('dtr/upload', $data);
    }

    public function import()
    {
        $file = $this->request->getFile('dat_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);

            echo "File uploaded successfully: " . $newName;        

            $file = WRITEPATH . 'uploads/' . $newName;
            
            $handle = fopen($file, 'r');

            $insertData = [];

            while (($line = fgets($handle)) !== FALSE) {

                // Split by TAB
                $row = explode("\t", trim($line));              

                // Validate column count (VERY IMPORTANT)
                if (count($row) !== 6) {
                    continue;
                }

                $insertData[] = [
                    'bio_emp_no'         => $row[0],
                    'timestamp' => $row[1],
                    'field1'       => $row[2],
                    'field2'       => $row[3],
                    'field3'       => $row[4],
                    'field4'       => $row[5]
                    
                ];
                
            }           

           
            $this->dtruploadModel->save([
                'upload_date'   => date('Y-m-d H:i:s'),
                'source_file'   => $file,
                'company_id'    => session()->get('company_id')//(session()->get('role_id')==4)?0:session()->get('company_id')
            ]);
            $dtr_id = $this->dtruploadModel->getInsertID();            

            $res = $this->dtruploaddetailModel->insertOrUpdate($dtr_id,$insertData);

            fclose($handle);            

            $session = session(); // get session service

            // Example: after saving a record
            $session->setFlashdata('success', 'DTR uploaded successfully!');

            // Redirect to another page
            return redirect()->to('/dtr/upload');
        }
    }

    public function delete($id)    {
        
        $this->dtruploaddetailModel->where('dtr_id',$id)->delete();      
        $this->dtruploadModel->delete($id);

        return redirect()->to(base_url('/dtr'))->with('success', 'DTR deleted successfully');
    } 

    public function bulkDelete()
    {
        $ids = $this->request->getPost('ids');
        // dd($ids);

        if (!$ids) {
            return redirect()->back()->with('error', 'No records selected.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($ids as $id) {
            $this->dtruploaddetailModel->delete($id);
        }

        $db->transComplete();

        return redirect()->back()->with('success', 'Selected DTR logs deleted.');
    }

    public function bulkUpdate()
    {
        $timestamps = $this->request->getPost('timestamp');


        // dd($timestamps);

        if (!$timestamps) {
            return redirect()->back()->with('error', 'No data to update.');
        }

        // $db = \Config\Database::connect();
        // $db->transStart();

        foreach ($timestamps as $id => $timestamp) {
            if (!empty($timestamp)) {
                $this->dtruploaddetailModel->update($id, [
                    'timestamp' => $timestamp
                ]);
            }
        }

        // $db->transComplete();

        return redirect()->back()->with('success', 'All displayed DTR logs saved successfully.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit DTR';       

        $company_id = session()->get('company')['id'] ?? 0;

        $bio_emp_no = $this->request->getGet('bio_emp_no');
        $employee = $this->request->getGet('employee');
        $s_date = $this->request->getGet('s-date');

        $data['bio_emp_no'] = $bio_emp_no;
        $data['employee'] = $this->employeeModel->find($employee);
        $data['s_date'] = $s_date;
        
        $data['dtr'] = $this->dtruploadModel->find($id);
        if (!empty($bio_emp_no) || !empty($employee) || !empty($s_date) ) {
           
            $filters = array_filter([
                "dtr_detail.dtr_id"=>$id, 
                'dtr.company_id'=>$company_id,
                "employees.id"=> $employee,
                "DATE(dtr_detail.timestamp)"=>$s_date,                
                "dtr_detail.bio_emp_no"=>$bio_emp_no
            ]);

            $data['dtr']['detail'] = $this->dtruploaddetailModel
            ->select('dtr.*, dtr_detail.id AS dtrd_id, dtr_detail.bio_emp_no, dtr_detail.timestamp')
            ->join('dtr','dtr.id=dtr_detail.dtr_id', 'left')
            ->join('employees','dtr_detail.bio_emp_no=employees.bio_id', 'right')
            ->where($filters)
            ->orderBy('dtr_detail.bio_emp_no','ASC')
            ->orderBy('dtr_detail.timestamp','ASC')
            ->findAll();
        }else{
            $data['dtr']['detail'] = $this->dtruploaddetailModel
            ->select('dtr.*, dtr_detail.id AS dtrd_id, dtr_detail.bio_emp_no, dtr_detail.timestamp')
            ->join('dtr','dtr.id=dtr_detail.dtr_id', 'left')
            ->join('employees','dtr_detail.bio_emp_no=employees.bio_id', 'right')
            ->where(["dtr_detail.dtr_id"=>$id, 'dtr.company_id'=>$company_id])
            ->orderBy('dtr_detail.bio_emp_no','ASC')
            ->orderBy('dtr_detail.timestamp','ASC')
            ->findAll();
        }

        // $data = [
        //     'dtrs'        => $builder->orderBy('timestamp', 'DESC')->findAll(),
        //     'employee_no' => $employeeNo
        // ];

        foreach ($data['dtr']['detail'] as $key => $value) 
        {           
            $data['dtr']['detail'][$key]['employee'] = @$this->employeeModel->where(['bio_id'=>$value['bio_emp_no']])->findAll()[0];
        }
        
      
        // dd($data);
        // Pass pager
        // $data['pager'] = $this->dtruploaddetailModel->pager;

        $data['page_name'] = 'DTR';
       
        // Return the view with the data
        return view('dtr/edit', $data);
    }

    public function store(){
        $data=  $this->request->getJSON();         

        if ($this->dtruploaddetailModel->isDuplicate(getValueByName($data, 'bio_emp_no'), getValueByName($data, 'timestamp'))) {
            return redirect()->back()->with(['status' => 'error', 'msg'=>'Duplicate entry found.']);
        }else{

            $this->dtruploaddetailModel->save([
                'dtr_id'            => getValueByName($data, 'dtr_id'),  
                'bio_emp_no'        => getValueByName($data, 'bio_emp_no'),  
                'timestamp'         => getValueByName($data, 'timestamp'),            
                'manual'            => getValueByName($data, 'manual'),  
                
                
            ]);

            return $this->response->setJSON(['status' => 'success']);
        }
    }
    
    public function search()
    {
        return redirect()->to(base_url('/dtr?search=' . $this->request->getVar('search')));
    }

}
