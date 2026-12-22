<?php
namespace App\Filters;

use App\Models\UserModel;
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
            $userId = (int) $session->get('user_id');
            if ($userId > 0) {
                $user = (new UserModel())->select('id, email')->find($userId);
                if ($user) {
                    $session->set('email', $user['email']);
                }
            }

            $segments = $request->getUri()->getSegments();
            $module = strtolower($segments[0] ?? '');
            $formByModule = [
                'employee'      => 'Employees',
                'companies'     => 'Companies',
                'departments'   => 'Departments',
                'positions'     => 'Positions',
                'holidays'      => 'Holidays',
                'dtr'           => 'DTR',
                'payroll'       => 'Payroll',
                'contributions' => 'Contributions',
                'leaves'        => 'Leave',
                'ot'            => 'OT',
                'ca'            => 'CA',
                'fs'            => 'Field Assignment',
                'selfies'       => 'Presence Check/ Selfie',
                'admin'         => 'Manage Users',
                'trainings'     => 'Trainings',
                'performance_eval' => 'Performance Eval',
            ];

            if ($module === 'users') {
                $action = strtolower($segments[1] ?? '');
                $isAdmin = isAdminUser();

                // Users::edit/update enforce ownership for regular profile edits.
                if (! $isAdmin && ! in_array($action, ['edit', 'update'], true)) {
                    return service('response')->setStatusCode(403)->setBody('Forbidden');
                }
            } elseif (isset($formByModule[$module]) && ! isAdminUser()) {
                $action = strtolower($segments[1] ?? '');
                $readActions = ['search', 'fetch', 'get-users', 'get-workers', 'get-employees', 'get-companies', 'get-departments', 'get-positions', 'get-emp-detail'];
                $isWrite = in_array($action, ['create', 'store', 'update', 'delete', 'import', 'generate', 'bulk-update', 'bulk-delete'], true)
                    || str_starts_with($action, 'delete-')
                    || ($request->getMethod() === 'POST' && ! in_array($action, $readActions, true));
                $isEmployeeAcknowledgment = $module === 'performance_eval'
                    && $action === 'acknowledge'
                    && $request->getMethod() === 'POST';
                $operation = $isWrite && ! $isEmployeeAcknowledgment ? 'write' : 'read';

                if (! hasPageAccess($formByModule[$module], $operation)) {
                    return service('response')->setStatusCode(403)->setBody('Forbidden');
                }
            }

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
