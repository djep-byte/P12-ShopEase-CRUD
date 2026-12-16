<?= $this->extend('management/layout') ?>

<?= $this->section('content') ?>

<section class="panel">

    <h2><?= esc($product['name']) ?></h2>

    <p>Kelola foto dan gambar utama produk.</p>

    <form method="post"
          enctype="multipart/form-data"
          action="<?= site_url(
              'manage/products/gallery/'
              . $product['id_product']
              . '/upload'
          ) ?>">

        <?= csrf_field() ?>

        <label>
            Pilih gambar produk

            <input type="file"
                   name="images[]"
                   accept="image/jpeg,image/png,image/webp"
                   multiple
                   required>
        </label>

        <p>Format JPG, PNG, WEBP. Maksimal 2 MB per gambar.</p>

        <button class="button">Upload Gambar</button>

        <a class="button btn-secondary"
           href="<?= site_url('manage/products') ?>">
            Kembali
        </a>

    </form>

</section>

<section class="panel">

    <h2>Galeri Gambar</h2>

    <div class="grid">

        <?php foreach ($images as $image): ?>

            <article>

                <img
                    src="<?= base_url(
                        'uploads/products/'
                        . $image['image_path']
                    ) ?>"
                    alt="<?= esc($product['name']) ?>"
                    style="width:100%;height:220px;object-fit:cover;border-radius:12px;"
                >

                <?php if ($image['is_primary']): ?>

                    <p>
                        <span class="status active">
                            Gambar Utama
                        </span>
                    </p>

                <?php else: ?>

                    <form method="post"
                          action="<?= site_url(
                              'manage/products/gallery/'
                              . $product['id_product']
                              . '/primary/'
                              . $image['id_image']
                          ) ?>">

                        <?= csrf_field() ?>

                        <button class="button">
                            Jadikan Utama
                        </button>

                    </form>

                <?php endif ?>

                <form method="post"
                      style="margin-top:10px"
                      action="<?= site_url(
                          'manage/products/gallery/'
                          . $product['id_product']
                          . '/delete/'
                          . $image['id_image']
                      ) ?>"
                      onsubmit="return confirm('Hapus gambar ini?')">

                    <?= csrf_field() ?>

                    <button class="button btn-danger">
                        Hapus Gambar
                    </button>

                </form>

            </article>

        <?php endforeach ?>

    </div>

    <?php if (!$images): ?>

        <p>Belum ada gambar produk.</p>

    <?php endif ?>

</section>

<?= $this->endSection() ?>