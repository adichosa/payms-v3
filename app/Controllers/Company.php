<?php
namespace App\Controllers;
use App\Models\companyModel;
use CodeIgniter\Controller;
use Config\Database;

class Company extends Controller
{
    protected $companyModel;   
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
    }

    public function index()
    {
        $data['title'] = 'Company List';       

        // Load Company Model
        $model = new CompanyModel();

        // Default search term is empty
        $searchTerm = $this->request->getGet('search') ?? '';

        // Paginate results, passing search term as filter
        $data['companies'] = $model->search($searchTerm)->paginate(10);
        foreach ($data['companies'] as $key => $value) 
        {           
            //do something
        }
        
      

        // Pass pager
        $data['pager'] = $model->pager;

        $data['page_name'] = 'Project';
        // $data['warehouse_id'] = session()->get('warehouse_logged_in');
        // Return the view with the data
        return view('projects/index', $data);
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
        $data['title'] = 'Add Project';
        $data['page_name'] = 'Project';

        $data['clients'] = $this->clientModel->findAll();
        // $data['categories'] = $this->categoryModel->findAll();
        // $data['units'] = $this->unitModel->findAll();
        // $data['brands'] = $this->brandModel->findAll();
        // $data['models'] = $this->modelModel->findAll();

        return view('projects/create', $data);
    }


    public function store()
    {  
        $data=  $this->request->getJSON();    
       
        
        $code = $this->getValueByName($data, 'code');

       

        $exists = $this->projectModel->where('code', $code)->countAllResults() > 0;

        if ($exists) {
     
            return redirect()->to(base_url('/projects'))->with('error', 'Project code is already in used! Please select a unique one.');
        } else {
          
            $this->projectModel->save([
                'code'              => $this->getValueByName($data, 'code'),  
                'name'              => $this->getValueByName($data, 'name'),           
                'description'       => $this->getValueByName($data, 'description'),  
                'client_id'         => (int) $this->getValueByName($data, 'client_id'),
                'contractor_id'     => (int) $this->getValueByName($data, 'contractor_id'),
                'status'            => $this->getValueByName($data, 'status'),                
                'project_location'  => $this->getValueByName($data, 'project_location'),
                'abc'               => (float) $this->getValueByName($data, 'abc'),
                'occ'               => (float) $this->getValueByName($data, 'occ'),
                'rcc'               => (float) $this->getValueByName($data, 'rcc'),
                'variance'          => (float) $this->getValueByName($data, 'variance'),
                'noa'               => $this->getValueByName($data, 'noa'),
                'ntp'               => $this->getValueByName($data, 'ntp'),
                'contract_duration' => (float) $this->getValueByName($data, 'contract_duration'),
                'suspension'        => (float) $this->getValueByName($data, 'suspension'),
                'suspension_date'   => $this->getValueByName($data, 'suspension_date'),
                'resumption_date'   => $this->getValueByName($data, 'resumption_date'),
                'time_extension'    => (float) $this->getValueByName($data, 'time_extension'),
                'rcd'               => (float) $this->getValueByName($data, 'rcd'),
            ]);

            $project_id = $this->projectModel->getInsertID();

            session()->set('project_id', $project_id );
            $this->storeMaterials( $this->getValueByName($data, 'materials') );

            return $this->response->setJSON(['status' => 'success']);
        }
    }    
   
    public function edit($id) 
    {
        $data['title'] = 'Edit Project';
        $data['project'] = $this->projectModel->find($id);
        $data['project']['client'] =  $this->clientModel->find($data['project']['client_id']);
        $data['project']['contractor'] =  $this->contractorModel->find($data['project']['contractor_id']);
        $data['project']['materials'] =  $this->projectmaterialModel->search2('project_id',$data['project']['id']);
        
        //Fetch accumulated project labor
        $data['project']['cost']['labor'] =  $this->laborpakyawanModel->where(['project_id'=>$id])
        ->orderBy('date','DESC') 
        ->findAll();
        
        foreach ($data['project']['cost']['labor'] as $key => $value) {
            $data['project']['cost']['labor'][$key]['pakyawan_leader'] = $this->userModel->find($value['pakyawan_leader_id']);           
        }

        //Fetch accumulated project materials
        $wrs = $this->wrsModel->where(['origin_project_id'=>$id])
        ->orderBy('date_requested','DESC') 
        ->findAll();
       
        foreach ($wrs as $key => $value) {        
            $wrs_detail = $this->wrsdetailModel->where(['wrs_id'=>$value['id']])->findAll();
            foreach ($wrs_detail as $key2 => $value2) {                

                $stockcard = $this->stockcardModel->where(['project_id'=>$id, 'item_id'=>$value2['item_id']])->findAll();
                //take care of the variance in price
                foreach ($stockcard as $key3 => $value3) {
                    $stockcard_detail = $this->stockcarddetailModel
                        ->where(['stock_card_id'=>$stockcard[$key3]['id'],'movement_type'=>'IN'])                    
                        ->findAll();

                    $pricing=[];
                    foreach ($stockcard_detail as $key4 => $value4) {
                        $breakdown = $this->rirdispenseFifoModel
                            ->where(['stockcard_detail_id'=>$value4['id'], 'wrs_id'=>$value['id']])
                            ->findAll();

                        foreach ($breakdown as $key5 => $value5) {
                            $unit_price = $value4['unit_price'];
                            $qty = $value5['qty_released'];

                            $pricing[] = [
                                'qty'           => $qty,
                                'unit_price'    => $unit_price,
                                'total'         => $qty*$unit_price
                            ];
                        
                        }

                        
                    }
                    
                    $price=$pricing;
                    $amount=0;
                                    
                    
                    $data['project']['cost']['materials']['items'][]= [
                        'date'      => $value['date_requested'],
                        'wrs_no'    => $value['wrs_no'],
                        'item'      => $this->itemModel->find($value2['item_id']),
                        'qty'       => $value2['qty_released'],
                        'price'     => $price,
                        'amount'    => $amount
                    ];
                }
            }

            
        }

        //Fetch miscellaneous cost
        $data['project']['cost']['misc_cost'] = $this->misccostModel->where(['project_id'=>$id])->findAll();         
        foreach ($data['project']['cost']['misc_cost'] as $key7 => $value7) {
            $misccost_detail = $this->misccostdetailModel->where(['misc_cost_id'=>$value7['id']])->findAll();
            $data['project']['cost']['misc_cost'][$key7]['detail'] = $misccost_detail;
        }

        $data['page_name'] = 'Project';
        
        return view('projects/edit', $data);
    }

    public function update($id)
    {

        $data=  $this->request->getJSON(); 
       
        $res = $this->projectModel->update($id, [
            'code'              => $this->getValueByName($data, 'code'),  
            'name'              => $this->getValueByName($data, 'name'),           
            'description'       => $this->getValueByName($data, 'description'),  
            'client_id'         => (int) $this->getValueByName($data, 'client'),
            'contractor_id'     => (int) $this->getValueByName($data, 'contractor'),
            'status'            => $this->getValueByName($data, 'status'),                
            'project_location'  => $this->getValueByName($data, 'project_location'),
            'abc'               => (float) $this->getValueByName($data, 'abc'),
            'occ'               => (float) $this->getValueByName($data, 'occ'),
            'rcc'               => (float) $this->getValueByName($data, 'rcc'),
            'variance'          => (float) $this->getValueByName($data, 'variance'),
            'noa'               => $this->getValueByName($data, 'noa'),
            'ntp'               => $this->getValueByName($data, 'ntp'),
            'contract_duration' => (float) $this->getValueByName($data, 'contract_duration'),
            'suspension'        => (float) $this->getValueByName($data, 'suspension'),
            'suspension_date'   => $this->getValueByName($data, 'suspension_date'),
            'resumption_date'   => $this->getValueByName($data, 'resumption_date'),
            'time_extension'    => (float) $this->getValueByName($data, 'time_extension'),
            'rcd'               => (float) $this->getValueByName($data, 'rcd'),
          
        ]);

        if ($res){
            // $project_id = $this->getValueByName($data, 'id');

            session()->set('project_id', $id );
            $this->storeMaterials( $this->getValueByName($data, 'materials') );
        }
          

        // return redirect()->to(base_url('/projects'))->with('success', 'Project updated successfully');
        return $this->response->setJSON(['status' => 'success']);
    }

    public function delete($id)
    {
        $this->projectModel->delete($id);
        $this->projectmaterialModel->where(['project_id'=>$id])->delete();
        return redirect()->to(base_url('/projects'))->with('success', 'Project deleted successfully');
    }   
    
    public function search()
    {
        return redirect()->to(base_url('/projects?search=' . $this->request->getVar('search')));
    }
   
    public function getCompanies()
    {
        $search = $this->request->getVar('search');
        $companyModel = new CompanyModel();

        if ($search) {
            $data = $companyModel->like('company_code', $search)->orderBy('company_code', 'ASC')->findAll();
        } else {
            $data = $companyModel->orderBy('company_code', 'ASC')->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }
    
}
