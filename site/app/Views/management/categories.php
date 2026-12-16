<?= $this->extend('management/layout') ?>

<?= $this->section('content') ?>

<section class="panel">

    <h2>Tambah Kategori</h2>

    <form method="post"
          action="<?= site_url('manage/categories/store') ?>">

        <?= csrf_field() ?>

        <label>
            Nama Kategori
            <input name="name" required maxlength="100">
        </label>

        <label>
            Deskripsi
            <textarea name="description" maxlength="1000"></textarea>
        </label>

        <button class="button">Tambah Kategori</button>

    </form>

</section>

<section class="panel">

    <h2>Daftar Kategori</h2>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($categories as $category): ?>

                <tr>
                    <td><?= esc($category['id_category']) ?></td>
                    <td><?= esc($category['name']) ?></td>
                    <td><?= esc($category['slug']) ?></td>
                    <td><?= esc($category['description']) ?></td>

                    <td>

                        <details>

                            <summary>Edit</summary>

                            <form method="post"
                                  action="<?= site_url('manage/categories/update/' . $category['id_category']) ?>">

                                <?= csrf_field() ?>

                                <label>
                                    Nama
                                    <input name="name"
                                           required
                                           maxlength="100"
                                           value="<?= esc($category['name']) ?>">
                                </label>

                                <label>
                                    Deskripsi
                                    <textarea name="description"
                                              maxlength="1000"><?= esc($category['description']) ?></textarea>
                                </label>

                                <button class="button">Simpan</button>

                            </form>

                        </details>

                        <form method="post"
                              action="<?= site_url('manage/categories/delete/' . $category['id_category']) ?>"
                              onsubmit="return confirm('Hapus kategori ini?')">

                            <?= csrf_field() ?>

                            <button class="button btn-danger">
                                Hapus
                            </button>

                        </form>

                    </td>
                </tr>

            <?php endforeach ?>

            </tbody>
        </table>

    </div>

</section>

<?= $this->endSection() ?>