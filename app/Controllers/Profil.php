<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Profil Mahasiswa',
            'menu'  => 'profil',
            'mhs' => [
                'nama'  => 'Quina Salsabila',
                'nim'   => '25.230.0053',
                'kelas' => '3P51',
                'prodi' => 'Sistem Informasi',
                'fakultas' => 'Teknologi Informasi',
                'kampus' => 'Institut Widya Pratama Pekalongan',
                'email' => 'quina.salsabila@mahasiswa.ac.id',
                'alamat' => 'Pekalongan, Jawa Tengah',
                'angkatan' => '2023',
                'status' => 'Aktif',
            ],
        ];

        return view('profil', $data);
    }
}
