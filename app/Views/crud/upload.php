<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<main>
    <div class="title">
        <h1>Tambah Data Mahasiswa</h1>
    </div>

    <?php if (!empty($errors)) : ?>
        <div class="alert error" style="color: red;">
            <ul>
                <?php foreach ($errors as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif (!empty($success)) : ?>
        <div class="alert success" style="color: green;">
            <?= esc($success); ?>
        </div>
    <?php endif; ?>

    <div class="form">
        <form action="/crud/upload" method="post">
            <?= csrf_field() ?>

            <div class="input">
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" required>
            </div>

            <div class="input">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" required>
            </div>

            <div class="input">
                <label for="prodi">Prodi</label>
                <input type="text" name="prodi" id="prodi" required>
            </div>

            <div class="input">
                <label for="universitas">Universitas</label>
                <input type="text" name="universitas" id="universitas" required>
            </div>

            <div class="input">
                <label for="no_hp">Nomor Handphone</label>
                <input type="text" name="no_hp" id="no_hp" required>
            </div>

            <div class="button">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</main>

<?= $this->endSection(); ?>
