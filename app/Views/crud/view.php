<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>

<main>
    <div class="title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Data Mahasiswa</h1>
        <a href="/crud/upload">
            <button style="padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 5px;">Tambah Data</button>
        </a>
    </div>

    <div class="table" style="overflow-x: auto;">
        <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; border-collapse: collapse; background-color: #fff;">
            <thead style="background-color: #007BFF; color: white;">
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Universitas</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)) : ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Tidak ada data</td>
                    </tr>
                <?php else : ?>
                    <?php $i = 1; ?>
                    <?php foreach ($mahasiswa as $m) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= esc($m['nim']); ?></td>
                            <td><?= esc($m['nama']); ?></td>
                            <td><?= esc($m['prodi']); ?></td>
                            <td><?= esc($m['universitas']); ?></td>
                            <td><?= esc($m['no_hp']); ?></td>
                            <td class="action">
                                <a href="/crud/edit/<?= esc($m['nim']); ?>">
                                    <button class="btn-update" style="margin: 2px; padding: 5px 10px;">Edit</button>
                                </a>
                                <a href="/crud/edit-nim/<?= esc($m['nim']); ?>">
                                    <button class="btn-update" style="margin: 2px; padding: 5px 10px;">Ubah NIM</button>
                                </a>
                                <a href="/crud/hapus/<?= esc($m['nim']); ?>" onclick="return confirm('Yakin ingin hapus NIM <?= esc($m['nim']); ?>?')">
                                    <button class="btn-delete" style="background-color: red; color: white; margin: 2px; padding: 5px 10px;">Hapus</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?= $this->endSection(); ?>
