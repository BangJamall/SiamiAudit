<?php

namespace App\Models;

use CodeIgniter\Model;

class loginModel extends Model
{
    protected $table = 'login';
    protected $primaryKey = 'username';
    protected $useTimestamps = false;
    protected $allowedFields = ['username', 'password', 'email', 'login_at', 'logout_at', 'name'];
}
