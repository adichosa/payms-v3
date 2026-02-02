<?php

namespace App\Controllers;

use App\Models\UnitModel;
use CodeIgniter\Controller;
use Config\Database;

class Units extends Controller
{
    protected $unitModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $data['title'] = 'Units List';
       

        // Load Customer Model
        $model = new unitModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['units'] = $model->search($searchTerm)->paginate(10);

        

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Unit';

        // Return the view with the data
        return view('units/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Add Unit';

        $data['page_name'] = 'Unit';
        return view('units/create', $data);
    }

    public function store()
    {
        $this->unitModel->save([
            'name' => $this->request->getPost('name'),          
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/units'))->with('success', 'Unit added successfully');
    }    

    public function edit($id)
    {
        $data['title'] = 'Edit Unit';
        $data['unit'] = $this->unitModel->find($id);
        $data['page_name'] = 'Unit';
        
        return view('units/edit', $data);
    }

    public function update($id)
    {
        $this->unitModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'description' => $this->request->getPost('description')
            
        ]);

        return redirect()->to(base_url('/units'))->with('success', 'Unit updated successfully');
    }

    public function delete($id)
    {
        $this->unitModel->delete($id);
        return redirect()->to(base_url('/units'))->with('success', 'Unit deleted successfully');
    }
    
    

    public function search()
    {
        return redirect()->to(base_url('/units?search=' . $this->request->getVar('search')));
    }

    public function fetchUnits()
    {
        $search = $this->request->getVar('search');
        
        if ($search) {
            $data = $this->unitModel
            ->select('id, name as text')
            ->like('name', $search)
            ->orderBy('name', 'ASC')
            ->findAll();
        } else {
            $data = $this->unitModel
            ->select('id, name as text')
            ->orderBy('name', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }

    
}
