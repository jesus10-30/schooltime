<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'Id';
    protected $allowedFields = ['name', 'Email', 'Password', 'imagen'];
    protected $useTimestamps = true;
    protected $createdField = 'create_t';
    protected $updatedField = 'Update_t';
}
