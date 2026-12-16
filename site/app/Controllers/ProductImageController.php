<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductImageModel;

class ProductImageController extends BaseController
{
    public function index($id)
    {
        $product = (new ProductModel())->find($id);

        if (!$product) {
            return redirect()->to(site_url('manage/products'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        return view('management/gallery', [
            'title' => 'Galeri Produk',
            'product' => $product,
            'images' => (new ProductImageModel())->getImages($id),
        ]);
    }

    public function upload($id)
    {
        if (!(new ProductModel())->find($id)) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        if (!$this->validate([
            'images' => [
                'rules' => 'uploaded[images]|is_image[images]|mime_in[images,image/jpg,image/jpeg,image/png,image/webp]|ext_in[images,jpg,jpeg,png,webp]|max_size[images,2048]',
            ],
        ])) {
            return redirect()->back()
                ->with('error', 'Gunakan gambar JPG, PNG, atau WEBP maksimal 2 MB per file.');
        }

        $model = new ProductImageModel();
        $files = $this->request->getFileMultiple('images');
        $hasPrimary = (bool) $model->getPrimaryImage($id);
        $uploaded = 0;

        foreach ($files ?? [] as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            $filename = $file->getRandomName();

            $file->move(
                FCPATH . 'uploads/products',
                $filename
            );

            $data = [
                'id_product' => $id,
                'image_path' => $filename,
                'is_primary' => $hasPrimary ? 0 : 1,
            ];

            if ($model->insert($data)) {
                $hasPrimary = true;
                $uploaded++;
            } else {
                unlink(FCPATH . 'uploads/products/' . $filename);
            }
        }

        if ($uploaded === 0) {
            return redirect()->back()
                ->with('error', 'Tidak ada gambar yang berhasil diunggah.');
        }

        return redirect()->back()
            ->with('success', $uploaded . ' gambar berhasil diunggah.');
    }

    public function primary($productId, $imageId)
    {
        $model = new ProductImageModel();

        if (!$model->setPrimaryImage($productId, $imageId)) {
            return redirect()->back()
                ->with('error', 'Gagal menentukan gambar utama.');
        }

        return redirect()->back()
            ->with('success', 'Gambar utama berhasil diperbarui.');
    }

    public function delete($productId, $imageId)
    {
        $model = new ProductImageModel();

        $image = $model
            ->where('id_product', $productId)
            ->where('id_image', $imageId)
            ->first();

        if (!$image) {
            return redirect()->back()
                ->with('error', 'Gambar tidak ditemukan.');
        }

        if (!$model->delete($imageId)) {
            return redirect()->back()
                ->with('error', 'Gambar gagal dihapus.');
        }

        $path = FCPATH . 'uploads/products/'
            . basename($image['image_path']);

        if (is_file($path)) {
            unlink($path);
        }

        if ($image['is_primary']) {
            $remaining = $model->getImages($productId);

            if ($remaining) {
                $model->setPrimaryImage(
                    $productId,
                    $remaining[0]['id_image']
                );
            }
        }

        return redirect()->back()
            ->with('success', 'Gambar berhasil dihapus.');
    }
}