<?php
namespace App\Controllers;
use App\Libraries\RecordUsage;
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
        $data['searchTerm'] = $searchTerm;

        // Paginate results, passing search term as filter
        $data['holidays'] = $model->search($searchTerm)->paginate(10);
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
        if (! $this->validate($this->holidayRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $date = $this->request->getPost('date');
        $type = $this->request->getPost('type');
        $recurring = in_array($this->request->getPost('recurring'), ['on', '1'], true);
        $noOffice = $type === 'special_non_working'
            && in_array($this->request->getPost('no_office'), ['on', '1'], true);
        if ($this->holidayModel->isDuplicate($date, $recurring)) {
            return redirect()->back()->withInput()->with('error', 'A holiday already exists on this date or recurring month and day.');
        }

        $this->holidayModel->save([
            'name' => trim($this->request->getPost('name')),
            'type' => $type,
            'date' => $date,
            'is_recurring' => $recurring,
            'no_office' => $noOffice ? 1 : 0,
        ]);

        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday added successfully');
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Holiday';
        $data['holiday'] = $this->holidayModel->find($id);        
        if (! $data['holiday']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Holiday not found');
        }

        $data['page_name'] = 'Holidays';
        
        return view('holiday/edit', $data);
    }

    public function update($id)
    {
        if (! $this->holidayModel->find($id)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Holiday not found');
        }
        if (! $this->validate($this->holidayRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $date = $this->request->getPost('date');
        $type = $this->request->getPost('type');
        $recurring = in_array($this->request->getPost('recurring'), ['on', '1'], true);
        $noOffice = $type === 'special_non_working'
            && in_array($this->request->getPost('no_office'), ['on', '1'], true);
        if ($this->holidayModel->isDuplicate($date, $recurring, (int) $id)) {
            return redirect()->back()->withInput()->with('error', 'A holiday already exists on this date or recurring month and day.');
        }

        $this->holidayModel->update($id, [
            'name' => trim($this->request->getPost('name')),
            'type' => $type,
            'date' => $date,
            'is_recurring' => $recurring,
            'no_office' => $noOffice ? 1 : 0,
        ]);

        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday updated successfully');
    }

    public function delete($id)
    {
        $holidayId = (int) $id;
        if (! $this->holidayModel->find($holidayId)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Holiday not found');
        }
        $usage = RecordUsage::find('holidays', $holidayId, ['holiday_id']);
        if ($usage !== []) {
            return redirect()->to(base_url('/holidays'))->with('error', 'Cannot delete this holiday because it is in use by: ' . implode(', ', $usage) . '.');
        }
        $this->holidayModel->delete($holidayId);
       
        return redirect()->to(base_url('/holidays'))->with('success', 'Holiday deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/holidays?search=' . $this->request->getVar('search')));
    }

    private function holidayRules(): array
    {
        return [
            'name' => 'required|max_length[255]',
            'type' => 'required|in_list[regular,special_non_working,special_working]',
            'date' => 'required|valid_date[Y-m-d]',
        ];
    }
}
