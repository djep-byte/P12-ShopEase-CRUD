<?= $this->extend('management/layout') ?>

<?= $this->section('content') ?>

<section class="panel">

    <div class="heading">
        <h2>Daftar Produk</h2>

        <a class="button"
           href="<?= site_url('manage/products/create') ?>">
            + Tambah Produk
        </a>
    </div>

    <form method="get"
          action="<?= site_url('manage/products') ?>"
          class="filters">

        <input name="keyword"
               placeholder="Cari nama produk..."
               value="<?= esc($filters['keyword'] ?? '') ?>">

        <select name="category">

            <option value="">Semua Kategori</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= esc($category['id_category']) ?>"
                    <?= (string) $filters['category'] === (string) $category['id_category'] ? 'selected' : '' ?>>

                    <?= esc($category['name']) ?>

                </option>

            <?php endforeach ?>

        </select>

        <select name="status">
            <option value="">Semua Status</option>

            <option value="active"
                <?= $filters['status'] === 'active' ? 'selected' : '' ?>>
                Aktif
            </option>

            <option value="inactive"
                <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>
                Nonaktif
            </option>
        </select>

        <select name="stock">

            <option value="">Semua Stok</option>

            <option value="low"
                <?= $filters['stock'] === 'low' ? 'selected' : '' ?>>
                Stok Menipis
            </option>

            <option value="empty"
                <?= $filters['stock'] === 'empty' ? 'selected' : '' ?>>
                Stok Habis
            </option>

            <option value="available"
                <?= $filters['stock'] === 'available' ? 'selected' : '' ?>>
                Stok Aman
            </option>

        </select>

        <button class="button">Filter</button>

        <a class="button btn-secondary"
           href="<?= site_url('manage/products') ?>">
            Reset
        </a>

    </form>

</section>

<section class="panel">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($products as $product): ?>

                <tr>

                    <td><?= esc($product['name']) ?></td>

                    <td><?= esc($product['category']) ?></td>

                    <td>
                        Rp<?= number_format($product['price'], 0, ',', '.') ?>
                    </td>

                    <td>

                        <form method="post"
                              class="actions"
                              action="<?= site_url('manage/products/stock/' . $product['id_product']) ?>">

                            <?= csrf_field() ?>

                            <input type="number"
                                   name="stock"
                                   min="0"
                                   required
                                   style="width:75px"
                                   value="<?= esc($product['stock']) ?>">

                            <button class="button">Update</button>

                        </form>

                        <?php if ($product['stock'] == 0): ?>

                            <small style="color:#b91c1c">Stok habis</small>

                        <?php elseif ($product['stock'] <= 5): ?>

                            <small style="color:#b45309">Stok menipis</small>

                        <?php endif ?>

                    </td>

                    <td>

                        <span class="status <?= esc($product['status']) ?>">
                            <?= $product['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                        </span>

                    </td>

                    <td>

                        <div class="actions">

                            <a class="button"
                               href="<?= site_url('manage/products/edit/' . $product['id_product']) ?>">
                                Edit
                            </a>
                            <a class="button btn-secondary"
                            href="<?= site_url(
                                'manage/products/gallery/'
                                . $product['id_product']
                            ) ?>">
                                Galeri
                            </a>
                            <form method="post"
                                  action="<?= site_url('manage/products/delete/' . $product['id_product']) ?>"
                                  onsubmit="return confirm('Hapus produk ini?')">

                                <?= csrf_field() ?>

                                <button class="button btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endforeach ?>

            <?php if (!$products): ?>

                <tr>
                    <td colspan="6">Produk tidak ditemukan.</td>
                </tr>

            <?php endif ?>

            </tbody>

        </table>

    </div>

    <?= $pager->links() ?>

</section>

<?= $this->endSection() ?>