<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CompanyModel;
use App\Models\SelfieModel;
use App\Models\EmployeeModel;

class SelfieController extends ResourceController
{
    protected $modelName = CompanyModel::class;
    protected $selfieModel = SelfieModel::class;
    protected $format    = 'json';

    // GET /api/companies
    public function index()
    {
        $companies = (new CompanyModel())->findAll();

        // Optional: Format output if needed
        $data = array_map(function ($company) {
            return [
                'id' => $company['id'],
                'company_name' => $company['company_name'],
            ];
        }, $companies);

        return $this->respond($data);
    }

    // GET /api/projects?company_id=123
    public function projects()
    {
        $companyId = $this->request->getGet('company_id');
        if (! is_string($companyId) || ! ctype_digit($companyId) || (int) $companyId < 1) {
            return $this->respond([
                'status' => false,
                'message' => 'A valid company_id is required',
            ], 400);
        }

        $db = db_connect();
        $table = $db->tableExists('projects') ? 'projects' : ($db->tableExists('project') ? 'project' : null);

        if ($table === null) {
            return $this->respond([
                'status' => false,
                'message' => 'Projects table was not found',
            ], 500);
        }

        if (! $db->fieldExists('company_id', $table)) {
            return $this->respond([
                'status' => false,
                'message' => 'Projects table does not contain company_id',
            ], 500);
        }

        $projects = $db
            ->table($table)
            ->where('company_id', (int) $companyId)
            ->get()
            ->getResultArray();

        return $this->respond($projects);
    }

    public function upload()
    {
        $file = $this->request->getFile('image');

        // log_message('api payload', $this->request->getPost());

        if (!$file || !$file->isValid()) {
            return $this->respond([
                'status' => false,
                'message' => 'Invalid image upload',
            ], 400);
        }

        $uploadPath = ROOTPATH . 'public/uploads/selfies';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        $employeeName = trim((string) $this->request->getPost('employee_name'));
        $employeeModel = new EmployeeModel();
        $employeeNameSql = "LOWER(TRIM(CONCAT(TRIM(COALESCE(last_name, '')), ', ', TRIM(COALESCE(first_name, '')), ' ', TRIM(COALESCE(middle_name, ''))))) = "
            . db_connect()->escape(strtolower($employeeName));
        $matches = $employeeModel->select('company_id')->where($employeeNameSql, null, false)->findAll();
        $companyId = count($matches) === 1 ? (int) $matches[0]['company_id'] : null;

        $data = [
            'image_path'   => 'uploads/selfies/' . $newName,
            'employee_name'=> $employeeName,
            'company_id'   => $companyId,
            'latitude'     => $this->request->getPost('latitude'),
            'longitude'    => $this->request->getPost('longitude'),
            'location'    => $this->request->getPost('location'),
            'created_at'   => $this->request->getPost('created_at'),
        ];

        $model = new SelfieModel();
        $model->insert($data);

        return $this->respond([
            'status' => true,
            'message' => 'Selfie uploaded successfully',
            'data' => $data,
        ]);
    }

}

