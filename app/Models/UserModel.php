<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username', 'fullname', 'email', 
        'password', 'role_id','status',
        'access_rights','extra','company_id',
        'payroll_access_type','employee_id'];
    protected $useTimestamps = true;

    // Optionally hash passwords
    protected $beforeInsert = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function getUsersWithRoles()
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id', 'left')
                    ->findAll();
    }

    public function search($searchTerm = '')
    {
        if (!empty($searchTerm)) {
            return $this->groupStart()
                        ->like('username', $searchTerm)
                        ->orLike('email', $searchTerm)
                        ->groupEnd();
        }
        return $this; // No search term, return all records
    }
}
