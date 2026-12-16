<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table = 'product_images';
    protected $primaryKey = 'id_image';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_product',
        'image_path',
        'is_primary',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    public function getImages($productId)
    {
        return $this
            ->where('id_product', $productId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('id_image', 'ASC')
            ->findAll();
    }

    public function getPrimaryImage($productId)
    {
        return $this
            ->where('id_product', $productId)
            ->where('is_primary', 1)
            ->first();
    }

    public function setPrimaryImage($productId, $imageId): bool
    {
        $image = $this
            ->where('id_product', $productId)
            ->where('id_image', $imageId)
            ->first();

        if (!$image) {
            return false;
        }

        $this->db->transStart();

        $this->where('id_product', $productId)
            ->set(['is_primary' => 0])
            ->update();

        $this->update($imageId, [
            'is_primary' => 1,
        ]);

        $this->db->transComplete();

        return $this->db->transStatus();
    }
}