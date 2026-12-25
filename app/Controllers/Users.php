<?php
namespace App\Controllers;
use App\Libraries\RecordUsage;
use App\Models\UserModel;
use App\Models\CompanyModel;
use App\Models\RoleModel;
use App\Models\FormModel;

class Users extends BaseController
{
    protected $helpers = ['form', 'url'];
    protected $userModel;
    protected $companyModel;
    protected $formModel;
    protected $roleModel;
    protected $company_id;

    public function __construct()
    {
        $this->roleModel = new roleModel();
        $this->formModel = new formModel();
        $this->userModel = new UserModel();
        $this->companyModel = new CompanyModel();

        $this->company_id = session()->get('company_id');
    }

    public function index()
    {
        $data['title'] = 'Users List';

        $model = new userModel();
        $searchTerm = $this->request->getGet('search') ?? '';
        $companyId = $this->request->getGet('company_id') ?? '';

        if (isSuperAdmin()) {
            if ($companyId !== '') {
                $model->where('company_id', (int) $companyId);
            }
        } else {
            $model->where('company_id', (int) session()->get('company_id'));
            $companyId = '';
        }
        $data['users'] = $model->search($searchTerm)->paginate(10);
        $data['companies'] = isSuperAdmin()
            ? $this->companyModel->orderBy('company_name', 'ASC')->findAll()
            : array_filter([$this->companyModel->find((int) session()->get('company_id'))]);
        $data['companiesById'] = array_column($data['companies'], null, 'id');
        $data['selected_company_id'] = $companyId;
        $data['search'] = $searchTerm;

        foreach ($data['users'] as $key => $value) {            
            $data['users'][$key]['role'] = $this->roleModel->find($value['role_id']);
        }      

        // Pass pager
        $data['pager'] = $model->pager;
        $data['page_name'] = 'User';
        return view('users/index', $data);
    }

    public function create()
    {     
        if (! $this->canManageUsers()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Page not found');
        }

        $data['title'] = 'Add User';
        $data['page_name'] = 'User';

        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();

        return view('users/create', $data);
    }

    public function edit($id)
    {
        $id = (int) $id;
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        if (strtolower((string) $user['email']) === 'admin@example.com' && ! isSuperAdmin()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        if (! $this->canManageUsers() && $id !== (int) session()->get('user_id')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User not found');
        }

        if(isAdminUser()){
            $data['title'] = 'Edit User';
        }else{
            $data['title'] = 'Edit Profile';
        }

        $data['page_name'] = 'User'; 

        $data['user']  = $user;
        $data['user']['company'] = $this->companyModel->find($data['user']['company_id']);
        $data['roles'] = $this->roleModel->where(['special'=>0])->findAll();
        $data['forms']= $this->formModel->findAll();
        $data['access_rights'] = access_rights_map($user['access_rights']);
        $data['user']['payroll_access_type'] = unserialize($data['user']['payroll_access_type']);

        if (!$data['user']['payroll_access_type'] ) $data['user']['payroll_access_type']=[];

        // dd ($data);
        return view('users/edit', $data);
    }

    public function store()
    {     
        if (! $this->canManageUsers()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'msg'    => 'You are not allowed to create users.',
            ]);
        }

        $data=  $this->request->getJSON(); 

        if (strtolower(trim((string) $this->getValueByName($data, 'email'))) === 'admin@example.com' && ! isSuperAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'msg'    => 'This email is reserved for the superadmin account.',
            ]);
        }

        $passwrd = $this->getValueByName($data, 'passwrd');
        $verify_pass = $this->getValueByName($data, 'verify_pass');
        $passwrd_enc = password_hash($passwrd,PASSWORD_DEFAULT);

        if ($passwrd !== $verify_pass){
            return $this->response->setJSON(['status' => 'error','msg'=>'User/s password verification failed!']);
        }
       
        
        $this->userModel->save([
            'username' => $this->getValueByName($data, 'username'),
            'fullname' => $this->getValueByName($data, 'fullname'),
            'email'    => $this->getValueByName($data, 'email'),
            'password' => $passwrd_enc,
            'extra' => $passwrd_enc,
            'payroll_access_type'   => serialize($this->getValueByName($data, 'payroll_type')),
            'company_id' => $this->getValueByName($data, 'company_id'),
            'role_id'  => $this->getValueByName($data, 'role'),
            'status'   => $this->getValueByName($data, 'status'),
            'access_rights'  => serialize($this->getValueByName($data, 'access_rights'))
        ]);

        return $this->response->setJSON(['status' => 'success','msg'=>'User created successfully']);
    }

    public function getValueByName($array, $name) 
    {
        foreach ($array as $item) {
            if ($item->name === $name) {
                return $item->value;
            }
        }
        return null; // return null if not found
    }

    public function update($id)
    {
        $data=  $this->request->getJSON();

        if (! is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'msg'    => 'Invalid request data.',
            ]);
        }

        $id = (int) $id;
        $existingUser = $this->userModel->find($id);
        if (! $existingUser) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'msg'    => 'User not found.',
            ]);
        }

        $submittedEmail = strtolower(trim((string) ($this->getValueByName($data, 'email') ?? '')));
        if (strtolower((string) $existingUser['email']) === 'admin@example.com'
            && ($submittedEmail !== 'admin@example.com'
                || strtolower(trim((string) $this->getValueByName($data, 'status'))) !== 'active')) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'msg'    => 'The superadmin account must keep its reserved email and active status.',
            ]);
        }
        if ((strtolower((string) $existingUser['email']) === 'admin@example.com'
                || $submittedEmail === 'admin@example.com') && ! isSuperAdmin()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'msg'    => 'This superadmin account can only be managed by the superadmin.',
            ]);
        }

        if (! $this->canManageUsers() && $id !== (int) session()->get('user_id')) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'msg'    => 'User not found.',
            ]);
        }

        $passwrd = (string) ($this->getValueByName($data, 'passwrd') ?? '');
        $verify_pass = (string) ($this->getValueByName($data, 'verify_pass') ?? '');

        if ($passwrd !== '' || $verify_pass !== '') {
            if ($passwrd === '' || ! hash_equals($passwrd, $verify_pass)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'msg'    => 'Password and verification must match.',
                ]);
            }

            $passwrd_enc = password_hash($passwrd, PASSWORD_DEFAULT);
        }

        if ($this->canManageUsers()) {
            $d = [
                    'company_id' => $this->getValueByName($data, 'company_id'),
                    'username' => $this->getValueByName($data, 'username'),
                    'fullname' => $this->getValueByName($data, 'fullname'),
                    'email'    => $this->getValueByName($data, 'email'),
                    'role_id'  => $this->getValueByName($data, 'role'),
                    'payroll_access_type'   => serialize($this->getValueByName($data, 'payroll_type')),
                    'status'   => $this->getValueByName($data, 'status'),
                    'access_rights'  => serialize($this->getValueByName($data, 'access_rights'))
            ];
        }else{
            $d = [
                    'username' => $this->getValueByName($data, 'username'),
                    'fullname' => $this->getValueByName($data, 'fullname'),
                    'email'    => $this->getValueByName($data, 'email'),
            ];
        }

        if ($passwrd !== '') {
            $d['extra'] = $passwrd_enc;
        }

        $this->userModel->update($id, $d);
        return $this->response->setJSON(['status' => 'success','msg'=>'User updated successfully']);
    }

    private function canManageUsers(): bool
    {
        return isAdminUser();
    }

    public function delete($id)
    {
        if (! $this->canManageUsers()) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error',
                'msg'    => 'You are not allowed to delete users.',
            ]);
        }

        $userModel = new UserModel();
        $target = $userModel->find((int) $id);
        if ($target && strtolower((string) $target['email']) === 'admin@example.com') {
            return redirect()->to('/users')->with('error', 'The superadmin account cannot be deleted.');
        }

        $usage = RecordUsage::find('users', (int) $id, [
            'user_id', 'created_by', 'modified_by', 'added_by', 'updated_by',
            'reviewer_user_id', 'acknowledged_by', 'closed_by',
        ]);
        if ($usage !== []) {
            return redirect()->to('/users')->with('error', 'Cannot delete this user because the account is referenced by: ' . implode(', ', $usage) . '.');
        }

        $userModel->delete($id);

        return redirect()->to('/users')->with('success', 'User deleted successfully');
    }

    public function search()
    {
        return redirect()->to(base_url('/users?' . http_build_query([
            'search' => $this->request->getVar('search'),
            'company_id' => $this->request->getVar('company_id'),
        ])));
    }

    public function getUsers()
    {
        $search = $this->request->getVar('search');
        $userModel = new userModel();

        if ($search) {
            $data = $userModel
            ->where('status','active')
            ->like('username', $search)
            ->orlike('fullname', $search)            
            ->orderBy('fullname', 'ASC')
            ->findAll();
        } else {
            $data = $userModel
            ->where('status','active')
            ->orderBy('fullname', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON($data);
    }

    public function getWorkers()
    {
        $search = $this->request->getVar('search');
        $userModel = new userModel();

        if ($search) {
            $data = $this->userModel
            ->select('id, fullname as text')            
            ->like('status', 'active')
            ->like('role_id', '5')            
            ->orderBy('text', 'ASC')
            ->findAll();
        } else {
            $data = $this->userModel
            ->select('id, fullname as text')            
            ->like('status', 'active')
            ->like('role_id', '5')      
            ->orderBy('text', 'ASC')
            ->findAll();
        }

        // Return JSON
        return $this->response->setJSON(['results'=>$data]);
    }
}
