<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            background-color: #ffffff;
            margin: 50px auto;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            background-color: #fafafa;
            transition: border-color 0.3s;
        }

        input:focus {
            border-color: #0066cc;
            outline: none;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #0066cc;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #004999;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            color: white;
            font-weight: 500;
        }

        .alert.success {
            background-color: #28a745;
        }

        .alert.error {
            background-color: #dc3545;
        }

        ul {
            margin: 0;
            padding-left: 20px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Form Input Mahasiswa</h1>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert error">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/form/submit" method="post">
        <label for="nama">Nama</label>
        <input type="text" name="nama" id="nama" value="<?= old('nama') ?>" required>

        <label for="nim">NIM</label>
        <input type="text" name="nim" id="nim" value="<?= old('nim') ?>" required>

        <label for="kelas">Kelas</label>
        <input type="text" name="kelas" id="kelas" value="<?= old('kelas') ?>" required>

        <label for="mata_kuliah">Mata Kuliah</label>
        <input type="text" name="mata_kuliah" id="mata_kuliah" value="<?= old('mata_kuliah') ?>" required>

        <label for="dosen_pengampu">Dosen Pengampu</label>
        <input type="text" name="dosen_pengampu" id="dosen_pengampu" value="<?= old('dosen_pengampu') ?>" required>

        <label for="asisten_praktikum">Asisten Praktikum</label>
        <input type="text" name="asisten_praktikum" id="asisten_praktikum" value="<?= old('asisten_praktikum') ?>" required>

        <button type="submit" class="btn-submit">Simpan Data</button>
    </form>
</div>

</body>
</html>
