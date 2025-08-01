<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<h2 style="text-align: center; margin-bottom: 20px;">Edit Data Mahasiswa</h2>

<div style="max-width: 500px; margin: 0 auto; background: #f9f9f9; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <form action="/crud/update/<?= $edit['nim']; ?>" method="post">
        <div style="margin-bottom: 15px;">
            <label for="nim" style="display: block; margin-bottom: 5px;">NIM</label>
            <input type="text" name="nim" id="nim" value="<?= $edit['nim']; ?>" readonly style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="nama" style="display: block; margin-bottom: 5px;">Nama</label>
            <input type="text" name="nama" id="nama" value="<?= $edit['nama']; ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="prodi" style="display: block; margin-bottom: 5px;">Prodi</label>
            <input type="text" name="prodi" id="prodi" value="<?= $edit['prodi']; ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="universitas" style="display: block; margin-bottom: 5px;">Universitas</label>
            <input type="text" name="universitas" id="universitas" value="<?= $edit['universitas']; ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="no_hp" style="display: block; margin-bottom: 5px;">No HP</label>
            <input type="text" name="no_hp" id="no_hp" value="<?= $edit['no_hp']; ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <div style="text-align: center; margin-top: 15px;">
        <a href="/crud" style="color: #333; text-decoration: none;">← Kembali ke daftar</a>
    </div>
</div>

<?= $this->endSection(); ?>
