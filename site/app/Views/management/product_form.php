<?= $this->extend('management/layout') ?>

<?= $this->section('content') ?>

<section class="panel">

    <form method="post"
          action="<?= $product
              ? site_url('manage/products/update/' . $product['id_product'])
              : site_url('manage/products/store') ?>">

        <?= csrf_field() ?>

        <label>
            Nama Produk

            <input name="name"
                   required
                   maxlength="150"
                   value="<?= esc(old('name', $product['name'] ?? '')) ?>">
        </label>

        <label>
            Kategori

            <select name="id_category" required>

                <option value="">Pilih Kategori</option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= esc($category['id_category']) ?>"
                        <?= (string) old('id_category', $product['id_category'] ?? '') === (string) $category['id_category'] ? 'selected' : '' ?>>

                        <?= esc($category['name']) ?>

                    </option>

                <?php endforeach ?>

            </select>
        </label>

        <label>
            Deskripsi

            <textarea name="description"
                      rows="5"
                      maxlength="4000"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
        </label>

        <label>
            Harga (Rp)

            <input type="number"
                   name="price"
                   min="0"
                   max="9999999999999.99"
                   step="0.01"
                   required
                   value="<?= esc(old('price', $product['price'] ?? 0)) ?>">
        </label>

        <label>
            Stok

            <input type="number"
                   name="stock"
                   min="0"
                   max="2147483647"
                   required
                   value="<?= esc(old('stock', $product['stock'] ?? 0)) ?>">
        </label>

        <label>
            Status

            <select name="status">

                <option value="active"
                    <?= old('status', $product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>
                    Aktif
                </option>

                <option value="inactive"
                    <?= old('status', $product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>
                    Nonaktif
                </option>

            </select>
        </label>

        <div class="actions">

            <button class="button">
                Simpan Produk
            </button>

            <a class="button btn-secondary"
               href="<?= site_url('manage/products') ?>">
                Batal
            </a>

        </div>

    </form>

</section>

<?= $this->endSection() ?>