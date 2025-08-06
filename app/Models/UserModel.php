<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // protected $validationRules = [
    //     'username' => 'required|valid_email|is_unique[users.username]',
    //     'password' => 'required|min_length[6]',
    // ];

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password'];
    protected $returnType = 'array';

    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
