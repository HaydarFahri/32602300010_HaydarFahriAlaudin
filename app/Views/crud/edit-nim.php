<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<h2 style="text-align: center; margin-bottom: 20px;">Edit NIM Mahasiswa</h2>

<div style="max-width: 400px; margin: 0 auto; background: #f5f5f5; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <form action="/crud/update-nim" method="post">
        <?= csrf_field(); ?>
        
        <div style="margin-bottom: 15px;">
            <label for="nim" style="display: block; margin-bottom: 5px;">NIM Lama</label>
            <input type="text" name="nim" id="nim" value="<?= esc($mahasiswa['nim']); ?>" readonly
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="newNim" style="display: block; margin-bottom: 5px;">NIM Baru</label>
            <input type="text" name="newNim" id="newNim" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
        </div>

        <div style="text-align: center;">
            <button type="submit"
                    style="background-color: #007BFF; color: white; padding: 10px 20px; border: none; border-radius: 5px;">
                Ubah NIM
            </button>
        </div>
    </form>

    <div style="text-align: center; margin-top: 15px;">
        <a href="/crud" style="text-decoration: none; color: #333;">← Kembali ke daftar</a>
    </div>
</div>

<?= $this->endSection(); ?>
