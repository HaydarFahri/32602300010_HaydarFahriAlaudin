<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;

class FormController extends BaseController
{
    // Tampilkan halaman form input
    public function index()
    {
        return view('form_mahasiswa');
    }

    // Proses form submit dan simpan ke database
    public function submit()
    {
        // Validasi input
        $rules = [
            'nama'              => 'required|max_length[255]',
            'nim'               => 'required|max_length[20]',
            'kelas'             => 'required',
            'mata_kuliah'       => 'required',
            'dosen_pengampu'    => 'required',
            'asisten_praktikum' => 'required',
        ];

        // Jika tidak valid, kembali ke form dengan error
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Koneksi database & builder tabel
        $db = Database::connect();
        $builder = $db->table('mahasiswa');

        // Data yang akan disimpan
        $data = [
            'nama'              => $this->request->getPost('nama'),
            'nim'               => $this->request->getPost('nim'),
            'kelas'             => $this->request->getPost('kelas'),
            'mata_kuliah'       => $this->request->getPost('mata_kuliah'),
            'dosen_pengampu'    => $this->request->getPost('dosen_pengampu'),
            'asisten_praktikum' => $this->request->getPost('asisten_praktikum'),
        ];

        // Simpan data ke database
        $result = $builder->insert($data);

        // Jika gagal, tampilkan pesan error dari DB
        if (!$result) {
            dd($db->error());
        }

        // Jika berhasil, kembali ke halaman form dengan pesan sukses
        return redirect()->to('/form')->with('success', 'Data berhasil disimpan ke database!');
    }

    // Tampilkan semua data mahasiswa
    public function data()
    {
        $db = Database::connect();
        $builder = $db->table('mahasiswa');

        $query = $builder->get();
        $data['list_data_mahasiswa'] = $query->getResult();

        return view('view_data', $data);
    }
}
