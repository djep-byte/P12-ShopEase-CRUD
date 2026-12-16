<?= $this->extend('management/layout') ?>

<?= $this->section('content') ?>

<div class="stat-grid">

    <?php
    $cards = [
        'Total Produk' => $stats['total'],
        'Total Kategori' => $totalCategories,
        'Produk Aktif' => $stats['active'],
        'Produk Nonaktif' => $stats['inactive'],
        'Stok Menipis' => $stats['low_stock'],
        'Stok Habis' => $stats['out_of_stock'],
        'Stok Aman' => $stats['available'],
    ];
    ?>

    <?php foreach ($cards as $label => $value): ?>

        <div class="stat">
            <small><?= esc($label) ?></small>
            <strong><?= esc($value) ?></strong>
        </div>

    <?php endforeach ?>

</div>

<section class="panel">

    <h2>Ringkasan Inventory</h2>

    <p>
        Pantau ketersediaan produk dan kelola stok melalui
        halaman Product Management.
    </p>

    <div class="actions">

        <a class="button"
           href="<?= site_url('manage/products?stock=low') ?>">
            Lihat Stok Menipis
        </a>

        <a class="button btn-danger"
           href="<?= site_url('manage/products?stock=empty') ?>">
            Lihat Stok Habis
        </a>

    </div>

</section>

<?= $this->endSection() ?>