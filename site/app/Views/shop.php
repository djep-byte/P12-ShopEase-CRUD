<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>ShopEase | <?= esc($title) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/shop.css') ?>">
</head>

<body>

<?= view('nav') ?>

<main>

    <?php if (session()->getFlashdata('success')): ?>

        <p class="notice">
            <?= esc(session()->getFlashdata('success')) ?>
        </p>

    <?php endif ?>

    <!-- Hero Section -->

    <section class="hero">

        <div>

            <small>THE EVERYDAY COLLECTION</small>

            <h1><?= esc($title) ?>.</h1>

            <p>
                Temukan pilihan produk untuk menemani aktivitas
                sehari-hari. Praktis, berkualitas, dan terjangkau.
            </p>

            <a class="button" href="<?= site_url('products') ?>">
                Jelajahi produk &rarr;
            </a>

        </div>

        <div class="art">
            SE<span>SHOP EASE / 01</span>
        </div>

    </section>

    <?php if ($about): ?>

        <!-- About Section -->

        <section>

            <h2>Tentang kami</h2>

            <p>
                ShopEase adalah prototipe toko online untuk
                latihan MVC dan routing CodeIgniter 4.
            </p>

        </section>

    <?php else: ?>

        <!-- Dynamic Categories -->

        <section>

            <h2>Belanja berdasarkan kategori</h2>

            <div class="categories">

                <?php foreach ($categories as $category): ?>

                    <a href="<?= site_url('category/' . $category['slug']) ?>">

                        <?= esc($category['name']) ?> &rarr;

                    </a>

                <?php endforeach ?>

            </div>

            <?php if (!$categories): ?>

                <p>Belum ada kategori.</p>

            <?php endif ?>

        </section>

        <!-- Product Catalog -->

        <section>

            <div class="heading">

                <h2>Pilihan produk</h2>

                <a href="<?= site_url('products') ?>">
                    Lihat semua
                </a>

            </div>

            <div class="grid">

                <?php foreach ($products as $p): ?>

                    <article>

                        <div class="photo">

                            <?php if (!empty($p['image'])): ?>

                                <img
                                    src="<?= base_url('uploads/products/' . $p['image']) ?>"
                                    alt="<?= esc($p['name']) ?>"
                                    style="width:100%;height:100%;object-fit:cover;border-radius:12px;"
                                >

                            <?php else: ?>

                                <?= esc($p['icon']) ?>

                            <?php endif ?>

                        </div>

                        <small>
                            <?= esc($p['category']) ?>
                        </small>

                        <h3>
                            <?= esc($p['name']) ?>
                        </h3>

                        <strong>
                            Rp<?= number_format($p['price'], 0, ',', '.') ?>
                        </strong>

                    </article>

                <?php endforeach ?>

            </div>

            <?php if (!$products): ?>

                <p>Produk tidak ditemukan.</p>

            <?php endif ?>

        </section>

    <?php endif ?>

</main>

<footer>

    ShopEase &copy; <?= date('Y') ?> &middot; PBKK &mdash; CodeIgniter 4

</footer>

</body>

</html>