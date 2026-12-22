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
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'Select a valid DTR file and try again.');
        }

        if ($file->getSize() > 20 * 1024 * 1024) {
            return redirect()->back()->withInput()->with('error', 'The DTR file must be 20 MB or smaller.');
        }

        $lines = file($file->getTempName(), FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return redirect()->back()->withInput()->with('error', 'The uploaded file could not be read.');
        }

        $insertData = [];
        foreach ($lines as $lineNumber => $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $row = explode("\t", $line);
            if (count($row) !== 6) {
                return redirect()->back()->withInput()->with('error', 'Invalid DTR row at line ' . ($lineNumber + 1) . ': expected 6 tab-separated columns.');
            }
            $row = array_map('trim', $row);
            if (! ctype_digit($row[0]) || ! preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $row[1])) {
                return redirect()->back()->withInput()->with('error', 'Invalid employee number or timestamp at line ' . ($lineNumber + 1) . '.');
            }
            $timestamp = \DateTime::createFromFormat('!Y-m-d H:i:s', $row[1]);
            if (! $timestamp || $timestamp->format('Y-m-d H:i:s') !== $row[1]) {
                return redirect()->back()->withInput()->with('error', 'Invalid timestamp at line ' . ($lineNumber + 1) . '.');
            }

            $fields = [];
            foreach (array_slice($row, 2) as $value) {
                if (! preg_match('/^-?\d+$/', $value)) {
                    return redirect()->back()->withInput()->with('error', 'Invalid DTR value at line ' . ($lineNumber + 1) . '.');
                }
                $fields[] = (int) $value;
            }
            $insertData[] = [
                'bio_emp_no' => (int) $row[0], 'timestamp' => $row[1],
                'field1' => $fields[0], 'field2' => $fields[1],
                'field3' => $fields[2], 'field4' => $fields[3],
            ];
        }

        if ($insertData === []) {
            return redirect()->back()->withInput()->with('error', 'The uploaded file contains no DTR records.');
        }

        $newName = $file->getRandomName();
        if (! $file->move(WRITEPATH . 'uploads', $newName)) {
            return redirect()->back()->withInput()->with('error', 'The uploaded file could not be stored.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            if (! $this->dtruploadModel->save([
                'upload_date' => date('Y-m-d H:i:s'),
                'source_file' => $newName,
                'company_id' => session()->get('company_id'),
            ])) {
                throw new \RuntimeException('Could not save the DTR upload record.');
            }

            $dtrId = $this->dtruploadModel->getInsertID();
            if (! $dtrId || ! $this->dtruploaddetailModel->insertOrUpdate($dtrId, $insertData)) {
                throw new \RuntimeException('Could not save the DTR records.');
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('The DTR import transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $exception) {
            $db->transRollback();
            @unlink(WRITEPATH . 'uploads/' . $newName);
            log_message('error', 'DTR import failed: {message}', ['message' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'DTR import failed. No records were saved.');
        }

        return redirect()->to('/dtr/upload')->with('success', 'DTR uploaded successfully (' . count($insertData) . ' records).');
    }

    public function delete($id)    {
        $dtr = $this->dtruploadModel->find((int) $id);
        if (! $dtr || (! isSuperAdmin() && (int) $dtr['company_id'] !== (int) session()->get('company_id'))) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('DTR upload not found');
        }
        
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
            if (! $this->canAccessDtrDetail((int) $id)) {
                continue;
            }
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
            if (! empty($timestamp) && $this->canAccessDtrDetail((int) $id)) {
                $this->dtruploaddetailModel->update($id, [
                    'timestamp' => $timestamp
                ]);
            }
        }

        // $db->transComplete();

        return redirect()->back()->with('success', 'All displayed DTR logs saved successfully.');
    }

    private function canAccessDtrDetail(int $detailId): bool
    {
        $builder = $this->dtruploaddetailModel
            ->select('dtr_detail.id')
            ->join('dtr', 'dtr.id = dtr_detail.dtr_id')
            ->where('dtr_detail.id', $detailId);
        if (! isSuperAdmin()) {
            $builder->where('dtr.company_id', (int) session()->get('company_id'));
        }
        return $detailId > 0 && $builder->first() !== null;
    }

    public function edit($id)
    {
        $data['title'] = 'Edit DTR';
        $company_id = session()->get('company')['id'] ?? 0;
        $bio_emp_no = trim((string) ($this->request->getGet('bio_emp_no') ?? ''));
        $employeeId = trim((string) ($this->request->getGet('employee') ?? ''));
        $startDate = trim((string) ($this->request->getGet('start_date') ?? ''));
        $endDate = trim((string) ($this->request->getGet('end_date') ?? ''));
        $data['bio_emp_no'] = $bio_emp_no;
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['dtr'] = $this->dtruploadModel->find($id);
        if (! $data['dtr'] || (! isCompanyWideAdmin() && (int) $data['dtr']['company_id'] !== (int) $company_id)) {
            return redirect()->to('/dtr')->with('error', 'DTR upload not found.');
        }
        $company_id = (int) $data['dtr']['company_id'];

        $data['employee'] = ctype_digit($employeeId) && $employeeId !== ''
            ? $this->employeeModel
                ->where('company_id', $company_id)
                ->find((int) $employeeId)
            : null;

        $details = $this->dtruploaddetailModel
            ->select('dtr_detail.id AS dtrd_id, dtr_detail.bio_emp_no, dtr_detail.timestamp')
            ->where('dtr_detail.dtr_id', (int) $id);

        if (! ctype_digit($bio_emp_no) && $bio_emp_no !== '') {
            $details->where('dtr_detail.id', -1);
        } elseif ($bio_emp_no !== '') {
            $details->where('dtr_detail.bio_emp_no', (int) $bio_emp_no);
        }
        if (ctype_digit($employeeId) && $employeeId !== '') {
            if ($data['employee']) {
                $details->where('dtr_detail.bio_emp_no', $data['employee']['bio_id']);
            } else {
                $details->where('dtr_detail.id', -1);
            }
        }
        $start = $startDate !== '' ? \DateTimeImmutable::createFromFormat('!Y-m-d', $startDate) : null;
        $end = $endDate !== '' ? \DateTimeImmutable::createFromFormat('!Y-m-d', $endDate) : null;
        $invalidStart = $startDate !== '' && (! $start || $start->format('Y-m-d') !== $startDate);
        $invalidEnd = $endDate !== '' && (! $end || $end->format('Y-m-d') !== $endDate);
        if ($invalidStart || $invalidEnd || ($start && $end && $start > $end)) {
            $details->where('dtr_detail.id', -1);
        } else {
            if ($start) {
                $details->where('dtr_detail.timestamp >=', $start->format('Y-m-d 00:00:00'));
            }
            if ($end) {
                $details->where('dtr_detail.timestamp <', $end->modify('+1 day')->format('Y-m-d 00:00:00'));
            }
        }

        $data['dtr']['detail'] = $details
            ->orderBy('dtr_detail.bio_emp_no', 'ASC')
            ->orderBy('dtr_detail.timestamp', 'ASC')
            ->paginate(50);
        $data['pager'] = $this->dtruploaddetailModel->pager;

        $bioIds = array_values(array_unique(array_column($data['dtr']['detail'], 'bio_emp_no')));
        $employeesByBioId = [];
        if ($bioIds !== []) {
            foreach ($this->employeeModel
                ->where('company_id', $company_id)
                ->whereIn('bio_id', $bioIds)
                ->findAll() as $employeeRow) {
                $employeesByBioId[(string) $employeeRow['bio_id']] ??= $employeeRow;
            }
        }
        foreach ($data['dtr']['detail'] as &$detailRow) {
            $detailRow['employee'] = $employeesByBioId[(string) $detailRow['bio_emp_no']] ?? null;
        }
        unset($detailRow);

        $data['detail_count'] = (new DtrUploadDetailModel())
            ->where('dtr_id', (int) $id)
            ->countAllResults();
        $data['page_name'] = 'DTR';
        return view('dtr/edit', $data);
    }

    public function store(){
        $data=  $this->request->getJSON();         

        $dtrId = (int) getValueByName($data, 'dtr_id');
        $dtr = $this->dtruploadModel->find($dtrId);
        if (! $dtr || (! isSuperAdmin() && (int) $dtr['company_id'] !== (int) session()->get('company_id'))) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'msg' => 'DTR upload not found.']);
        }

        if ($this->dtruploaddetailModel->isDuplicate(getValueByName($data, 'bio_emp_no'), getValueByName($data, 'timestamp'))) {
            return redirect()->back()->with(['status' => 'error', 'msg'=>'Duplicate entry found.']);
        }else{

            $this->dtruploaddetailModel->save([
                'dtr_id'            => $dtrId,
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
