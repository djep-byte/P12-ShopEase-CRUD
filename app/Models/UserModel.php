<?php
namespace App\Models;
class UserModel extends \CodeIgniter\Model {
 protected $table='users'; protected $primaryKey='id'; protected $useTimestamps=true;
 protected $allowedFields=['name','email','phone','password_hash','role','is_active'];
}
