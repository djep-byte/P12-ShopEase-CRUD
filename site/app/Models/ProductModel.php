<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_product';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_category',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'status',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'id_category' => 'required|integer|is_not_unique[categories.id_category]',
        'name' => 'required|max_length[150]',
        'slug' => 'required|max_length[200]',
        'description' => 'permit_empty|max_length[4000]',
        'price' => 'required|decimal|greater_than_equal_to[0]',
        'stock' => 'required|integer|greater_than_equal_to[0]',
        'status' => 'required|in_list[active,inactive]',
    ];

    public function withCategory()
    {
        return $this
            ->select('products.*, categories.name AS category')
            ->join(
                'categories',
                'categories.id_category = products.id_category',
                'left'
            );
    }

    public function getProducts()
    {
        return $this->withCategory()
            ->orderBy('products.id_product', 'DESC')
            ->findAll();
    }

    public function getProduct($id)
    {
        return $this->withCategory()
            ->where('products.id_product', $id)
            ->first();
    }

    public function filterProducts(
        $keyword = null,
        $category = null,
        $status = null,
        $stock = null
    ) {
        $this->withCategory();

        if ($keyword !== null && $keyword !== '') {
            $this->like('products.name', $keyword);
        }

        if ($category !== null && $category !== '') {
            $this->where('products.id_category', $category);
        }

        if ($status !== null && $status !== '') {
            $this->where('products.status', $status);
        }

        if ($stock === 'low') {
            $this->where('products.stock >', 0);
            $this->where('products.stock <=', 5);
        }

        if ($stock === 'empty') {
            $this->where('products.stock', 0);
        }

        if ($stock === 'available') {
            $this->where('products.stock >', 5);
        }

        return $this->orderBy('products.id_product', 'DESC');
    }

    public function all(): array
{
    $products = $this->withCategory()
        ->where('products.status', 'active')
        ->orderBy('products.id_product', 'DESC')
        ->findAll();

    $imageModel = new ProductImageModel();

    foreach ($products as &$product) {
        $image = $imageModel->getPrimaryImage(
            $product['id_product']
        );

        $product['id'] = $product['id_product'];
        $product['icon'] = '📦';
        $product['image'] = $image['image_path'] ?? null;
    }

    unset($product);

    return $products;
}

    public function getStatistics(): array
    {
        return [
            'total' => $this->countAllResults(),

            'active' => $this
                ->where('status', 'active')
                ->countAllResults(),

            'inactive' => $this
                ->where('status', 'inactive')
                ->countAllResults(),

            'low_stock' => $this
                ->where('stock >', 0)
                ->where('stock <=', 5)
                ->countAllResults(),

            'out_of_stock' => $this
                ->where('stock', 0)
                ->countAllResults(),

            'available' => $this
                ->where('stock >', 5)
                ->countAllResults(),
        ];
    }
}