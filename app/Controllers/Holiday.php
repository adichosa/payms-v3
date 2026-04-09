<?php
namespace App\Controllers;
use App\Models\HolidayModel;
use CodeIgniter\Controller;
use Config\Database;

class Holiday extends Controller
{
    protected $holidayModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->holidayModel = new HolidayModel();
    }

    public function index()
    {
        $data['title'] = 'Holiday List';       

        // Load Holiday Model
        $model = new HolidayModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['holidays'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['holidays'] as $key => $value) 
        {           
            //do something
        }
      

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Holidays';
       
        // Return the view with the data
        return view('holiday/index', $data);
    }
    
    public function create()
    {

        // $holiday = new \App\Services\HolidayService();
        // dd($holiday->isHoliday(date('Y-m-d', strtotime('4/1/2026'))));

        $data['title'] = 'Add Holiday';
        $data['page_name'] = 'Holidays';        

        return view('holiday/create', $data);
    }


    public function store()
    {  
        $this->holidayModel->save([
            'name' => $this->request->getPost('name'),          
            'type' => $this->request->getPost('type'),
            'date' => $this->request->getPost('date'),
            'is_recurring' => ($this->request->getPost('recurring')=="on")?true:false,    
            
        ]);

        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday added successfully');
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Holiday';
        $data['holiday'] = $this->holidayModel->find($id);        

        $data['page_name'] = 'Holidays';
        
        return view('holiday/edit', $data);
    }

    public function update($id)
    {
        $this->holidayModel->update($id, [
            'name' => $this->request->getPost('name'),           
            'type' => $this->request->getPost('type'),       
            'date' => $this->request->getPost('date'), 
            'is_recurring' => ($this->request->getPost('recurring')=="on")?true:false,     
        ]);

        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday updated successfully');
    }

    public function delete($id)
    {
        $this->holidayModel->delete($id);
       
        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/holidays?search=' . $this->request->getVar('search')));
    }
}
