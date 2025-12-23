<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LoginLogModel;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class LoginLogs extends BaseController
{
    public function index()
    {
        $model = new LoginLogModel();
        $user = new UserModel();

        $data['logs'] = $model
        ->orderBy('logged_at', 'DESC')
        ->paginate(20);
        
        foreach ($data['logs'] as $key => $value) {

            $logged_at = Time::createFromTimestamp($data['logs'][$key]['logged_at'])->toDateTimeString();
            $utcTime = Time::parse($logged_at, 'UTC');
            $localTime = $utcTime->setTimezone('Asia/Manila');
            

            $data['logs'][$key]['logged_at'] = $localTime->format('Y-m-d h:i A');
            $data['logs'][$key]['user'] = $user->find($value['user_id']);
        }


        // disp($data);

        $data['pager'] = $model->pager;
        $data['page_name'] = 'Login Logs';
        $data['title'] = 'Login Logs';


        return view('login-logs', $data);
    }
}