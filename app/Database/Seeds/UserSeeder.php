<?php
namespace App\Database\Seeds;
class UserSeeder extends \CodeIgniter\Database\Seeder {
 public function run(){ $m=new \App\Models\UserModel(); foreach(['admin','operator','customer'] as $r){$email=$r.'@shopease.test'; if(!$m->where('email',$email)->first()) $m->insert(['name'=>ucfirst($r),'email'=>$email,'role'=>$r,'is_active'=>1,'password_hash'=>password_hash(ucfirst($r).'123!',PASSWORD_DEFAULT)]);}}
}
