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
            $employeeRegularSs = (float) ($value['employee_regular_ss'] ?? 0);
            $employerRegularSs = (float) ($value['employer_regular_ss'] ?? 0);
            $employeeMpf = (float) ($value['employee_mpf'] ?? 0);
            $employerMpf = (float) ($value['employer_mpf'] ?? 0);
            $ec = (float) ($value['ec'] ?? 0);
            $hasBreakdown = false;
            foreach (['employee_regular_ss', 'employer_regular_ss', 'employee_mpf', 'employer_mpf'] as $field) {
                if (isset($value[$field]) && trim((string) $value[$field]) !== '') {
                    $hasBreakdown = true;
                    break;
                }
            }
            $sssFields = [
                'salary_from'          => (float) ($value['salary_from'] ?? 0),
                'salary_to'            => (float) ($value['salary_to'] ?? 0),
                'regular_ss_msc'       => $this->nullableNumber($value['regular_ss_msc'] ?? null),
                'mpf_msc'              => $this->nullableNumber($value['mpf_msc'] ?? null),
                'employee_regular_ss'  => $employeeRegularSs,
                'employer_regular_ss'  => $employerRegularSs,
                'employee_mpf'         => $employeeMpf,
                'employer_mpf'         => $employerMpf,
                'ec'                   => $ec,
                'effective_from'       => $this->nullableDate($value['effective_from'] ?? null),
                'effective_to'         => $this->nullableDate($value['effective_to'] ?? null),
            ];

            // Keep existing payroll totals until a row has an explicit breakdown.
            if ($hasBreakdown || empty($value['id']) || $value['id'] === '—') {
                $sssFields['employee_share'] = $employeeRegularSs + $employeeMpf;
                $sssFields['employer_share'] = $employerRegularSs + $employerMpf;
            }

            if ($value['id'] != '' && $value['id'] != "—"){
                $sssFields['modified_by'] = (int) session()->get('user_id');
                $this->sssModel->update($value['id'], $sssFields);
            }else{
                $sssFields['added_by'] = (int) session()->get('user_id');
                $this->sssModel->save($sssFields);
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

    private function nullableNumber($value): ?float
    {
        return $value === null || trim((string) $value) === '' ? null : (float) $value;
    }

    private function nullableDate($value): ?string
    {
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

   

    public function delete($id)
    {
        $this->caModel->delete($id);        

        return redirect()->to(base_url('/ca'))->with('success', 'Cash Advance entry deleted successfully');
    }   
    
    
    
}
