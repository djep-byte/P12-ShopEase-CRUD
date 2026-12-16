<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;

class ProductController extends BaseController
{
    public function index()
    {
        $model = new ProductModel();

        $filters = [
            'keyword' => $this->request->getGet('keyword'),
            'category' => $this->request->getGet('category'),
            'status' => $this->request->getGet('status'),
            'stock' => $this->request->getGet('stock'),
        ];

        $products = $model->filterProducts(
            $filters['keyword'],
            $filters['category'],
            $filters['status'],
            $filters['stock']
        )->paginate(6);

        return view('management/products', [
            'title' => 'Manajemen Produk',
            'products' => $products,
            'pager' => $model->pager,
            'categories' => (new CategoryModel())->getCategories(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return view('management/product_form', [
            'title' => 'Tambah Produk',
            'product' => null,
            'categories' => (new CategoryModel())->getCategories(),
        ]);
    }

    public function store()
    {
        return $this->saveProduct();
    }

    public function edit($id)
    {
        $product = (new ProductModel())->find($id);

        if (!$product) {
            return redirect()->to(site_url('manage/products'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        return view('management/product_form', [
            'title' => 'Edit Produk',
            'product' => $product,
            'categories' => (new CategoryModel())->getCategories(),
        ]);
    }

    public function update($id)
    {
        return $this->saveProduct($id);
    }

    private function saveProduct($id = null)
    {
        helper('text');

        $model = new ProductModel();

        if ($id !== null && !$model->find($id)) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true);

        $data = [
            'id_category' => $this->request->getPost('id_category'),
            'name' => $name,
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'status' => $this->request->getPost('status'),
        ];

        $existing = $model->where('slug', $slug)->first();

        if ($existing && (int) $existing['id_product'] !== (int) $id) {
            return redirect()->back()->withInput()
                ->with('error', 'Nama produk sudah digunakan.');
        }

        $result = $id === null
            ? $model->insert($data)
            : $model->update($id, $data);

        if (!$result) {
            return redirect()->back()->withInput()
                ->with('error', implode(', ', $model->errors()));
        }

        return redirect()->to(site_url('manage/products'))
            ->with('success', 'Produk berhasil disimpan.');
    }

    public function delete($id)
    {
        $model = new ProductModel();

        if (!$model->find($id)) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        $images = (new ProductImageModel())->getImages($id);

        if (!$model->delete($id)) {
            return redirect()->back()
                ->with('error', 'Produk gagal dihapus.');
        }

        foreach ($images as $image) {
            $path = FCPATH . 'uploads/products/'
                . basename($image['image_path']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function updateStock($id)
    {
        if (!$this->validate([
            'stock' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[2147483647]',
        ])) {
            return redirect()->back()
                ->with('error', 'Jumlah stok tidak valid.');
        }

        $model = new ProductModel();

        if (!$model->find($id)) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        if (!$model->update($id, [
            'stock' => $this->request->getPost('stock'),
        ])) {
            return redirect()->back()
                ->with('error', implode(', ', $model->errors()));
        }

        return redirect()->back()
            ->with('success', 'Stok berhasil diperbarui.');
    }

    public function dashboard()
    {
        return view('management/dashboard', [
            'title' => 'Dashboard Product Management',
            'stats' => (new ProductModel())->getStatistics(),
            'totalCategories' => (new CategoryModel())->countAllResults(),
        ]);
    }
}