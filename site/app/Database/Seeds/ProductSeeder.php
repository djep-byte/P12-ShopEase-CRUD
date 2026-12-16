<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categoryModel = new CategoryModel();
        $productModel = new ProductModel();

        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik dan aksesoris.',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Produk fashion dan kebutuhan sehari-hari.',
            ],
            [
                'name' => 'Rumah',
                'slug' => 'rumah',
                'description' => 'Perlengkapan kebutuhan rumah.',
            ],
        ];

        $categoryIds = [];

        foreach ($categories as $category) {
            $existing = $categoryModel
                ->where('slug', $category['slug'])
                ->first();

            if ($existing) {
                $categoryIds[$category['slug']] =
                    $existing['id_category'];
            } else {
                $categoryIds[$category['slug']] =
                    $categoryModel->insert($category);
            }
        }

        $products = [
            [
                'id_category' => $categoryIds['elektronik'],
                'name' => 'Studio Headphones',
                'slug' => 'studio-headphones',
                'description' => 'Headphone dengan kualitas audio premium.',
                'price' => 349000,
                'stock' => 20,
                'status' => 'active',
            ],
            [
                'id_category' => $categoryIds['fashion'],
                'name' => 'Everyday Backpack',
                'slug' => 'everyday-backpack',
                'description' => 'Tas untuk kebutuhan sehari-hari.',
                'price' => 229000,
                'stock' => 15,
                'status' => 'active',
            ],
            [
                'id_category' => $categoryIds['fashion'],
                'name' => 'Classic Sneakers',
                'slug' => 'classic-sneakers',
                'description' => 'Sepatu kasual yang nyaman.',
                'price' => 399000,
                'stock' => 4,
                'status' => 'active',
            ],
            [
                'id_category' => $categoryIds['rumah'],
                'name' => 'Desk Lamp',
                'slug' => 'desk-lamp',
                'description' => 'Lampu meja minimalis.',
                'price' => 159000,
                'stock' => 12,
                'status' => 'active',
            ],
            [
                'id_category' => $categoryIds['elektronik'],
                'name' => 'Smart Watch',
                'slug' => 'smart-watch',
                'description' => 'Jam tangan pintar multifungsi.',
                'price' => 499000,
                'stock' => 0,
                'status' => 'active',
            ],
            [
                'id_category' => $categoryIds['rumah'],
                'name' => 'Ceramic Mug',
                'slug' => 'ceramic-mug',
                'description' => 'Gelas keramik minimalis.',
                'price' => 79000,
                'stock' => 3,
                'status' => 'inactive',
            ],
        ];

        foreach ($products as $product) {
            $existing = $productModel
                ->where('slug', $product['slug'])
                ->first();

            if (!$existing) {
                if (!$productModel->insert($product)) {
                    throw new \RuntimeException(
                        json_encode($productModel->errors())
                    );
                }
            }
        }

        echo "Product seeder completed.\n";
    }
}