<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductImages extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_image' => [
                'type' => 'INT',
                'auto_increment' => true,
            ],
            'id_product' => [
                'type' => 'INT',
            ],
            'image_path' => [
                'type' => 'NVARCHAR',
                'constraint' => 255,
            ],
            'is_primary' => [
                'type' => 'BIT',
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_image', true);

        $this->forge->addForeignKey(
            'id_product',
            'products',
            'id_product',
            'NO ACTION',
            'CASCADE'
        );

        $this->forge->createTable('product_images');
    }

    public function down()
    {
        $this->forge->dropTable('product_images', true);
    }
}