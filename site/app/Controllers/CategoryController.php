<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    public function index()
    {
        return view('management/categories', [
            'title' => 'Manajemen Kategori',
            'categories' => (new CategoryModel())->getCategories(),
        ]);
    }

    public function store()
    {
        return $this->saveCategory();
    }

    public function update($id)
    {
        return $this->saveCategory($id);
    }

    private function saveCategory($id = null)
    {
        helper('text');

        $model = new CategoryModel();

        if ($id !== null && !$model->find($id)) {
            return redirect()->back()
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true);

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
        ];

        $existing = $model->where('slug', $slug)->first();

        if ($existing && (int) $existing['id_category'] !== (int) $id) {
            return redirect()->back()
                ->with('error', 'Nama kategori sudah digunakan.');
        }

        $result = $id === null
            ? $model->insert($data)
            : $model->update($id, $data);

        if (!$result) {
            return redirect()->back()
                ->with('error', implode(', ', $model->errors()));
        }

        return redirect()->to(site_url('manage/categories'))
            ->with('success', 'Kategori berhasil disimpan.');
    }

    public function delete($id)
    {
        $categoryModel = new CategoryModel();
        $productModel = new ProductModel();

        if ($productModel->where('id_category', $id)->countAllResults() > 0) {
            return redirect()->back()
                ->with('error', 'Kategori masih memiliki produk.');
        }

        if (!$categoryModel->find($id)) {
            return redirect()->back()
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $categoryModel->delete($id);

        return redirect()->back()
            ->with('success', 'Kategori berhasil dihapus.');
    }
}