<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\SelfieModel;

class SelfieController extends ResourceController
{
    protected $modelName = CompanyModel::class;
    protected $selfieModel = SelfieModel::class;
    protected $format    = 'json';

    // GET /api/companies
    public function index()
    {
        $companies = $this->model->findAll();

        // Optional: Format output if needed
        $data = array_map(function ($company) {
            return [
                'id' => $company['id'],
                'company_name' => $company['company_name'],
            ];
        }, $companies);

        return $this->respond($data);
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

        $data = [
            'image_path'   => 'uploads/selfies/' . $newName,
            'employee_name'=> $this->request->getPost('employee_name'),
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

