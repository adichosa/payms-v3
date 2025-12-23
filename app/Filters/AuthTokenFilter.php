<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = session()->get('token');

      
        if (!$token) {
            return redirect()->to(base_url('login/'));
        }

        try {
            $decoded = JWT::decode(
                $token,
                new Key(env('SSO_SECRET_KEY'), 'HS256')
            );

           
            if ($decoded->exp < time()) {
                session()->destroy();
                return redirect()->to(base_url('login/'))
                    ->with('error', 'Session expired. Please login again.');
            }

        } catch (\Throwable $e) {
       
            session()->destroy();
            return redirect()->to(base_url('login/'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // not needed
    }
}
