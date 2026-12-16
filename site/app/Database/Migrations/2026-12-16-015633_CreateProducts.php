<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProducts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_product' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_category' => [
                'type' => 'INT',
            ],
            'name' => [
                'type' => 'NVARCHAR',
                'constraint' => 150,
            ],
            'slug' => [
                'type' => 'NVARCHAR',
                'constraint' => 200,
            ],
            'description' => [
                'type' => 'NVARCHAR',
                'constraint' => 4000,
                'null' => true,
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'default' => 0,
            ],
            'stock' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'status' => [
                'type' => 'NVARCHAR',
                'constraint' => 20,
                'default' => 'active',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_product', true);
        $this->forge->addUniqueKey('slug');

        $this->forge->addForeignKey(
            'id_category',
            'categories',
            'id_category',
            'NO ACTION',
            'NO ACTION'
        );

        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
    }
}