<?php
namespace App\Controllers;
use App\Models\PositionModel;
use App\Libraries\RecordUsage;
use CodeIgniter\Controller;
use Config\Database;

class Position extends Controller
{
    protected $positionModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->positionModel = new PositionModel();
    }

    public function index()
    {
        $data['title'] = 'Position List';       

        // Load Position Model
        $model = new PositionModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['positions'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['positions'] as $key => $value) 
        {           
            //do something
        }
      

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Positions';
       
        // Return the view with the data
        return view('position/index', $data);
    }

    public function fetch()
    {
        $project_id = $this->request->getGet('project_id');
        $model = new projectmaterialModel();
        $materials = $model->search('project_id',$project_id);
        
        foreach ($materials as $key => $value) {
            $materials[$key]['item'] = $this->itemModel->find($value['item_id']);
            // $materials[$key]['item']['category'] = $this->categoryModel->find($data['category_id']);
            $materials[$key]['item']['unit'] = $this->unitModel->find(@$materials[$key]['item']['unit_id']);
        }

        

        return $this->response->setJSON($materials);

    }

    public function create()
    {
        $data['title'] = 'Add Position';
        $data['page_name'] = 'Positions';        

        return view('position/create', $data);
    }


    public function store()
    {  
         $this->positionModel->save([
            'code' => $this->request->getPost('code'),          
            'name' => $this->request->getPost('name'),
            
            
        ]);

        return redirect()->to(base_url('/positions'))->with('success', 'Position added successfully');
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Position';
        $data['position'] = $this->positionModel->find($id);        

        $data['page_name'] = 'Positions';
        
        return view('position/edit', $data);
    }

    public function update($id)
    {

       $this->positionModel->update($id, [
            'code' => $this->request->getPost('code'),           
            'name' => $this->request->getPost('name'),

            
        ]);

        return redirect()->to(base_url('/positions'))->with('success', 'Position updated successfully');
    }

    public function delete($id)
    {
        $positionId = (int) $id;
        if (! $this->positionModel->find($positionId)) {
            return redirect()->to(base_url('/positions'))->with('error', 'Position not found.');
        }
        $usage = RecordUsage::find('positions', $positionId, ['position_id']);
        if ($usage !== []) {
            return redirect()->to(base_url('/positions'))->with('error', 'Cannot delete this position because it is in use by: ' . implode(', ', $usage) . '.');
        }

        $this->positionModel->delete($positionId);
       
        return redirect()->to(base_url('/positions'))->with('success', 'Position deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/positions?search=' . $this->request->getVar('search')));
    }
   
    public function getPositions()
    {
        $search = $this->request->getVar('search');
        $positionModel = new PositionModel();

        if ($search) {
            $data = $positionModel
            ->select("*")            
            ->like('code', $search)
            ->orlike('name', $search)   
            ->orderBy('code', 'ASC')  
            ->findAll();
        } else {
            $data = $positionModel
            ->select("*")   
            ->orderBy('code', 'ASC')  
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
    
}
