<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database;

use App\Models\SssModel;
use App\Models\PagibigModel;
use App\Models\PhilhealthModel;

class Contributions extends Controller
{   
    protected $sssModel;
    protected $pagibigModel;
    protected $philhealthModel;
    protected $employeeModel;
    protected $helpers = ['form', 'url','text','number'];

    public function __construct()
    {
        $this->sssModel = new SssModel();
        $this->pagibigModel = new PagibigModel();
        $this->philhealthModel = new PhilhealthModel();
    }

    public function index()
    {
        $data['title'] = 'Contributions'; 
        
        // Paginate results, passing search term as filter
        $data['sss'] = json_encode( $this->sssModel->orderBy('salary_from','DESC')->findAll());
        $data['pagibig'] = json_encode( $this->pagibigModel->findAll());
        $data['philhealth'] = json_encode( $this->philhealthModel->findAll());
        
        // dd($data);
        
        
        // Pass pager
        
        $data['page_name'] = 'Contributions';
      
        // Return the view with the data
        return view('contributions/index', $data);
    }

    function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    }

    public function fetch()
    {
        $rs_id = $this->request->getGet('rs_id');        
        $rs_detail = $this->rsdetailModel->search('rs_id',$rs_id);    
        $pos = $this->poModel->where(['rs_id'=>$rs_id])->findAll();   

        foreach ($rs_detail as $key => $value) {
            $rs_detail[$key]['item'] = $this->itemModel->find($value['item_id']);

            $rs_detail[$key]['item']['category'] = $this->categoryModel->find($rs_detail[$key]['item']['category_id']);
            
            if ($rs_detail[$key]['unit_id']){
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['unit_id']);
            }else{
                $rs_detail[$key]['item']['unit'] = $this->unitModel->find($rs_detail[$key]['item']['unit_id']);
            }
            


            $rs_detail[$key]['item']['brand'] = $this->brandModel->find($rs_detail[$key]['item']['brand_id']);
           
            $rs_detail[$key]['rs'] = $this->rsModel->find($value['rs_id']);
            
            foreach ($pos as $key2 => $po) {
                
                $res = $this->podetailModel->where(['po_id'=>$po['id'], 'item_id'=>$value['item_id']])->findAll();
                if (!empty($res)){
                    $rs_detail[$key]['po_no'][] = $po['po_no'];
                }
            }
        }
       
        return $this->response->setJSON( $rs_detail );
    }    

      
    
    public function store()
    {  
        $data=  $this->request->getJSON(); 
        // dd($data);

        $sss = (array) $this->getValueByName($data, 'sss');
        $philhealth = (array) $this->getValueByName($data, 'philhealth');
        $pagibig = (array) $this->getValueByName($data, 'pagibig');

        foreach ($sss as $key => $value) {
            $value = (array) $value;
            if ($value['id'] != '' && $value['id'] != "—"){
                $this->sssModel->update($value['id'],
                    [
                        "salary_from"   => $value['salary_from'],
                        "salary_to"     => $value['salary_to'],
                        "employee_share"=> $value['employee_share'],
                        "employer_share"=> $value['employer_share'],
                        "ec"            => $value['ec'],
                        'modified_by'    => (int) session()->get('user_id')
                    ]
                );
            }else{
                $this->sssModel->save([
                    "salary_from"   => $value['salary_from'],
                    "salary_to"     => $value['salary_to'],
                    "employee_share"=> $value['employee_share'],
                    "employer_share"=> $value['employer_share'],
                    "ec"            => $value['ec'],
                    'added_by'      => (int) session()->get('user_id')
                ]);
            }
        }

        foreach ($pagibig as $key => $value) {
            $value = (array) $value;
            if ($value['id'] != '' && $value['id'] != "—"){
                $this->pagibigModel->update($value['id'],
                    [
                        "employee_share"=> $value['employee_share'],
                        "employer_share"=> $value['employer_share'],
                        'modified_by'    => (int) session()->get('user_id')
                    ]
                );
            }else{
                $this->pagibigModel->save([
                    "employee_share"=> $value['employee_share'],
                    "employer_share"=> $value['employer_share'],                    
                    'added_by'      => (int) session()->get('user_id')
                ]);
            }
        }

        foreach ($philhealth as $key => $value) {
            $value = (array) $value;
            if ($value['id'] != '' && $value['id'] != "—"){
                $this->philhealthModel->update($value['id'],
                    [
                        "employee_share"   => $value['employee_share'],
                        "employer_share"     => $value['employer_share'],
                        "rate"            => $value['rate'],
                        'modified_by'    => (int) session()->get('user_id')
                    ]
                );
            }else{
                $this->philhealthModel->save([
                    "employee_share"   => $value['employee_share'],
                    "employer_share"     => $value['employer_share'],                    
                    "rate"            => $value['rate'],
                    'added_by'      => (int) session()->get('user_id')
                ]);
            }
        }

        return $this->response->setJSON(['status' => 'success']);
    }        

   

    public function delete($id)
    {
        $this->caModel->delete($id);        

        return redirect()->to(base_url('/ca'))->with('success', 'Cash Advance entry deleted successfully');
    }   
    
    
    
}
