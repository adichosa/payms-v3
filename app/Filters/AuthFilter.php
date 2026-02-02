<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // dd($session->get());

        // Check if the user is logged in
        if (! $session->get('logged_in')) {
            // Redirect to login page if not logged in
            return redirect()->to(base_url('/logout'));
        }else{
            // $token = session()->get('token');

            // if (!$token) {
            //     return redirect()->to(base_url('login/'));
                
            // }


            
            // try {
            //     $decoded = JWT::decode(
            //         $token,
            //         new Key(env('SSO_SECRET_KEY'), 'HS256')
            //     );
                
            //     if ($decoded->exp <= time()) {
            //         $main_site = session()->get('main_site');
            //         session()->destroy();
            //         return redirect()->to($main_site);
            //     }

            // } catch (\Throwable $e) {               
                               
            //     //Renew token
            //     if ($e->getCode() == 0){
            //         $key = getenv('SSO_SECRET_KEY');

            //         $payload = [
            //             'iss' => getenv('ISS'),
            //             'aud' => getenv('AUD'),
            //             'iat' => time(),
            //             'exp' => time() + 100, 
            //             'sub' => session()->get('user_id'),
            //             'email' => session()->get('email')
        
            //         ];

            //         $jwt = JWT::encode($payload, $key, 'HS256');
            //         session()->set('token',$jwt);
            //     }else{
            //         dd($e);
            //     }

                
                
            // }

      
            //do something
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action after controller
    }
}
