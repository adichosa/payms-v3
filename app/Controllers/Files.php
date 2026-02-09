<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Files extends Controller
{
    public function index()
    {

        $data['title'] = 'Download';
        
        // $data['pager'] = $model->pager;
        $data['page_name'] = 'Download';

        // dd($data);
        return view('file/index', $data);
    }

    public function download($id)
    {
        $file = model('FileModel')->find($id);

        if (! $file) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $path = WRITEPATH . 'uploads/jvc-selfie-grabber_v1.apk';

        if (! is_file($path)) {
            throw new \RuntimeException('File missing on server');
        }

        return $this->response->download($path, null);
    }

}
