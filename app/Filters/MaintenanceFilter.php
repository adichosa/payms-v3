<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class MaintenanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Turn maintenance mode ON/OFF
        $maintenance = env('MAINTENANCE_MODE', false);
        $allowedIps = explode(',', env('ALLOWED_IPS'));

        if ($maintenance && !in_array($request->getIPAddress(), $allowedIps)) {
            return service('response')
                ->setStatusCode(503)
                ->setBody(view('maintenance'));
        }

        
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing here
    }
}
