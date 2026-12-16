<header>

    <nav>

        <a class="brand" href="<?= site_url('/') ?>">
            Shop<span>Ease.</span>
        </a>

        <div class="navlinks">

            <a href="<?= site_url('/') ?>">Beranda</a>

            <a href="<?= site_url('products') ?>">Produk</a>

            <a href="<?= site_url('about') ?>">Tentang</a>

            <a href="<?= site_url('contact') ?>">Kontak</a>

            <?php if (session('user_id')): ?>

                <a href="<?= site_url('akun') ?>">Akun</a>

                <?php if (in_array(session('role'), ['admin', 'operator'], true)): ?>

                    <a href="<?= site_url('manage') ?>">
                        Management
                    </a>

                <?php endif ?>

                <a href="<?= site_url(\App\Controllers\AuthController::destination(session('role'))) ?>">
                    Dashboard
                </a>

                <form method="post"
                      action="<?= site_url('logout') ?>">

                    <?= csrf_field() ?>

                    <button class="button">Keluar</button>

                </form>

            <?php else: ?>

                <a href="<?= site_url('login') ?>">Masuk</a>

                <a class="button"
                   href="<?= site_url('register') ?>">
                    Daftar
                </a>

            <?php endif ?>

        </div>

    </nav>

</header>