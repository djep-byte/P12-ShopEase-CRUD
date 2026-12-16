<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Shop extends BaseController
{
    public function index()
    {
        return $this->render();
    }

    public function products()
    {
        return $this->render('Katalog produk');
    }

    public function category($slug)
    {
        $category = (new CategoryModel())
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->render(
            'Kategori: ' . $category['name'],
            $category['id_category']
        );
    }

    public function about()
    {
        return $this->render('Tentang ShopEase', null, true);
    }

    private function render(
        $title = 'Belanja lebih mudah',
        $category = null,
        $about = false
    ) {
        $products = (new ProductModel())->all();

        if ($category !== null) {
            $products = array_filter(
                $products,
                fn($p) => (int) $p['id_category'] === (int) $category
            );
        }

        return view('shop', [
            'products' => $products,
            'categories' => (new CategoryModel())->getCategories(),
            'title' => $title,
            'about' => $about,
        ]);
    }
}