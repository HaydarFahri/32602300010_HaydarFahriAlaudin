<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Crud extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }

    // 1. Tampilkan semua data
    public function index(): string
    {
        $data['mahasiswa'] = $this->db->findAll();
        return view('crud/view', $data);
    }

    // 2. Tambah data mahasiswa
    public function upload()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return view('crud/upload');
        }

        $data = [
            'nim'         => $this->request->getPost('nim'),
            'nama'        => $this->request->getPost('nama'),
            'prodi'       => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'no_hp'       => $this->request->getPost('no_hp'),
        ];

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nim'         => 'required',
            'nama'        => 'required',
            'prodi'       => 'required',
            'universitas' => 'required',
            'no_hp'       => 'required|numeric',
        ]);

        if (!$validation->run($data)) {
            return view('crud/upload', [
                'errors'  => $validation->getErrors(),
                'success' => null,
            ]);
        }

        $this->db->insert($data);
        return view('crud/upload', [
            'errors'  => null,
            'success' => '✅ Data berhasil disimpan!',
        ]);
    }

    // 3. Tampilkan form edit\

    public function edit($nim)
    {
        $data = $this->db->find($nim);

        if (!$data) {
            return redirect()->to('/crud')->with('error', 'Data tidak ditemukan.');
        }

        return view('crud/edit', ['edit' => $data]);
    }

    public function editNim($nim)
    {
        $mahasiswa = $this->db->find($nim);

        if (!$mahasiswa) {
            return redirect()->to('/crud')->with('error', 'Data tidak ditemukan.');
        }

        return view('crud/edit-nim', ['mahasiswa' => $mahasiswa]);
    }

    public function updateNim()
    {
        $nimLama = $this->request->getPost('nim');
        $nimBaru = $this->request->getPost('newNim');

        if (!$nimLama || !$nimBaru) {
            return redirect()->to('/crud')->with('error', 'Data tidak lengkap.');
        }

        // Ubah nim lama ke nim baru
        $this->db->where(['nim' => $nimLama])->set(['nim' => $nimBaru])->update();

        return redirect()->to('/crud')->with('success', '✅ NIM berhasil diperbarui.');
    }



    // 4. Proses update data
    public function update($nim)
    {
        $data = [
            'nama'        => $this->request->getPost('nama'),
            'prodi'       => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'no_hp'       => $this->request->getPost('no_hp'),
        ];

        if (!$this->db->update($nim, $data)) {
            return redirect()->back()->withInput()->with('error', '❌ Gagal update data.');
        }

        return redirect()->to('/crud')->with('success', '✅ Data berhasil diperbarui');
    }

    // 5. Hapus data
    public function hapus($nim)
    {
        if (!$this->db->find($nim)) {
            return redirect()->to('/crud')->with('error', '❌ Data tidak ditemukan.');
        }

        $this->db->delete($nim);
        return redirect()->to('/crud')->with('success', '✅ Data berhasil dihapus.');
    }
}
