<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title) ?> | ShopEase</title>

    <link rel="stylesheet" href="<?= base_url('assets/shop.css') ?>">

    <style>
        .manage-nav {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 24px 0;
        }

        .panel {
            background: white;
            padding: 24px;
            border: 1px solid #e2e5df;
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #edf1e9;
        }

        input, select, textarea {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: white;
        }

        label {
            display: block;
            margin-bottom: 16px;
        }

        .actions, .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .filters > * {
            flex: 1 1 140px;
        }

        .actions form {
            margin: 0;
        }

        .btn-danger {
            background: #b91c1c !important;
            color: white !important;
        }

        .btn-secondary {
            background: #e5e7eb !important;
            color: #172a24 !important;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }

        .stat {
            background: white;
            border: 1px solid #e2e5df;
            border-radius: 16px;
            padding: 24px;
        }

        .stat strong {
            display: block;
            font-size: 36px;
            margin-top: 12px;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .pagination {
            display: flex;
            list-style: none;
            gap: 12px;
            padding: 0;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

<?= view('nav') ?>

<main>

    <small>SHOP EASE / PRODUCT MANAGEMENT</small>
    <h1><?= esc($title) ?></h1>

    <p>Selamat datang, <?= esc(session('name')) ?>.</p>

    <div class="manage-nav">
        <a class="button" href="<?= site_url('manage') ?>">
            Dashboard
        </a>

        <a class="button" href="<?= site_url('manage/categories') ?>">
            Kategori
        </a>

        <a class="button" href="<?= site_url('manage/products') ?>">
            Produk & Inventory
        </a>
    </div>

    <?php foreach (['error', 'success'] as $key): ?>
        <?php if (session()->getFlashdata($key)): ?>
            <p class="notice <?= esc($key) ?>">
                <?= esc(session()->getFlashdata($key)) ?>
            </p>
        <?php endif ?>
    <?php endforeach ?>

    <?= $this->renderSection('content') ?>

</main>

<footer>
    ShopEase | PBKK - Product Management
</footer>

</body>
</html>