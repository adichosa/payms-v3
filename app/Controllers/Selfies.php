<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SelfieModel;

class Selfies extends BaseController
{
    protected $selfieModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->selfieModel = new SelfieModel();
    }

    public function index()
    {

        $data['title'] = 'Selfies';
        $model = new SelfieModel();


        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['selfies'] = $model->search($searchTerm)->paginate(10);
        // $data['selfies'] = $model
        //     ->select('id,image_path, latitude, longitude, employee_name, created_at')
        //     ->orderBy('created_at', 'DESC')
        //     ->findAll();

        $data['pager'] = $model->pager;
        $data['page_name'] = 'Presence Check/ Selfie';

        // dd($data);
        return view('selfies/index', $data);
    }

    public function edit($id) 
    {
        $data['title'] = 'Selfie Detail';
        $data['selfie'] = $this->selfieModel->find($id);        

        if (! $data['selfie'] || (! isSuperAdmin()
                && (int) $data['selfie']['company_id'] !== (int) session()->get('company_id'))) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Selfie not found');
        }

        $data['page_name'] = 'Selfie';
        
        return view('selfies/edit', $data);
    }

    public function search()
    {
        return redirect()->to(base_url('/selfies?search=' . $this->request->getVar('search')));
    }
}

