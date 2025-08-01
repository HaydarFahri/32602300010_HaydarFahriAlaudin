<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'tb_mahasiswa';
    protected $primaryKey       = 'nim';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nim', 'nama', 'prodi', 'universitas', 'no_hp'];

    // Hapus is_unique dari nim karena kita validasi di controller
    protected $validationRules = [
        'nim'         => 'required|min_length[3]|max_length[20]',
        'nama'        => 'required|max_length[100]',
        'prodi'       => 'required|max_length[100]',
        'universitas' => 'required|max_length[100]',
        'no_hp'       => 'required|max_length[20]'
    ];

    protected $validationMessages = [
        'nim' => [
            'required'   => 'NIM wajib diisi.',
            'min_length' => 'NIM minimal 3 karakter.',
            'max_length' => 'NIM maksimal 20 karakter.'
        ],
        'nama' => [
            'required' => 'Nama wajib diisi.',
            'max_length' => 'Nama maksimal 100 karakter.'
        ],
        'prodi' => [
            'required' => 'Program studi wajib diisi.',
            'max_length' => 'Prodi maksimal 100 karakter.'
        ],
        'universitas' => [
            'required' => 'Universitas wajib diisi.',
            'max_length' => 'Universitas maksimal 100 karakter.'
        ],
        'no_hp' => [
            'required' => 'Nomor HP wajib diisi.',
            'max_length' => 'Nomor HP maksimal 20 karakter.'
        ]
    ];
}
