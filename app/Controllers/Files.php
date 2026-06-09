<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class Files extends Controller
{
    public function index()
    {

        $data['title'] = 'Selfie Grabber Download';
        $data['page_name'] = 'Selfie Grabber';
        
        $android_url = base_url('public/uploads/jvc-selfie-grabber_v1.apk');

        $android_qrCode = new QrCode(
            data: $android_url,
            size: 250,
            margin: 10
        );

        $writer = new PngWriter();
        $result = $writer->write($android_qrCode);

      
        $data['android_qr'] = base64_encode($result->getString());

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

    public function generate()
    {
        $url = $this->request->getGet('link') ?? 'https://example.com';

        $qrCode = new QrCode($url);
        $writer = new PngWriter();

        $result = $writer->write($qrCode);

        return $this->response
            ->setHeader('Content-Type', $result->getMimeType())
            ->setBody($result->getString());
    }

}
