<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Data Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .action-link {
            display: inline-block;
            padding: 10px 16px;
            margin-bottom: 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .action-link:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 14px 18px;
            border-bottom: 1px solid #f0f0f0;
            text-align: left;
        }

        th {
            background-color: #f7f9fc;
            color: #333;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #999;
            font-style: italic;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background-color: white;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
                border-radius: 6px;
                overflow: hidden;
            }

            td {
                padding: 10px;
                border: none;
                display: flex;
                justify-content: space-between;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #555;
            }
        }
    </style>
</head>
<body>

<h1>Daftar Data Mahasiswa</h1>

<a href="<?= site_url('form') ?>" class="action-link">➕ Tambah Data Baru</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Kelas</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Asisten</th>
            <th>Waktu Input</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($list_data_mahasiswa) && is_array($list_data_mahasiswa)) : ?>
            <?php foreach ($list_data_mahasiswa as $key => $item) : ?>
                <tr>
                    <td data-label="No."><?= $key + 1 ?></td>
                    <td data-label="Nama"><?= esc($item->nama) ?></td>
                    <td data-label="NIM"><?= esc($item->nim) ?></td>
                    <td data-label="Kelas"><?= esc($item->kelas) ?></td>
                    <td data-label="Mata Kuliah"><?= esc($item->mata_kuliah) ?></td>
                    <td data-label="Dosen"><?= esc($item->dosen_pengampu) ?></td>
                    <td data-label="Asisten"><?= esc($item->asisten_praktikum) ?></td>
                    <td data-label="Waktu Input"><?= esc($item->created_at) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="8" class="no-data">Belum ada data yang disimpan.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
