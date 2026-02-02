<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Controller;
use Config\Database;

class DtrUploadModel extends Model
{
    protected $table      = 'dtr';
    protected $allowedFields = [
        'id',
        'upload_date',
        'source_file',
        'company_id'
        
        
    ];

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {           

            return $this->select('*')        
                ->where([
                    'company_id'=>session()->get('company')['id'],    
                    
                ])     
                ->like('upload_date', $searchTerm)            
                ->orderBy('upload_date','DESC');                

        }else{
            if (session()->get('role_id')==4){
                return $this->select('*')                
                    ->orderBy('upload_date','DESC'); 
            }else{
                return $this->select('*')        
                    ->where([
                        'company_id'=>session()->get('company')['id']                    
                    ])                 
                    ->orderBy('upload_date','DESC');   
            }
        }

        return $this; // No search term, return all records
    }

    
}
