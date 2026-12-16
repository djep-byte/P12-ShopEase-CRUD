<?php
namespace App\Database\Migrations;
class CreateUsers extends \CodeIgniter\Database\Migration {
 public function up(){
 $this->forge->addField(['id'=>['type'=>'INT','auto_increment'=>true], 'name'=>['type'=>'VARCHAR','constraint'=>120], 'email'=>['type'=>'VARCHAR','constraint'=>190], 'phone'=>['type'=>'VARCHAR','constraint'=>30,'null'=>true], 'password_hash'=>['type'=>'VARCHAR','constraint'=>255], 'role'=>['type'=>'VARCHAR','constraint'=>20,'default'=>'customer'], 'is_active'=>['type'=>'INT','default'=>1], 'created_at'=>['type'=>'DATETIME','null'=>true], 'updated_at'=>['type'=>'DATETIME','null'=>true]]);
 $this->forge->addKey('id',true); $this->forge->addUniqueKey('email'); $this->forge->createTable('users',true);
 } public function down(){ $this->forge->dropTable('users',true); }
}
