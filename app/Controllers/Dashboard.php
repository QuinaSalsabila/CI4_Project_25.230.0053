<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'   => 'Dashboard',
            'menu'    => 'dashboard',
            'jumlahMahasiswa' => 32,
            'jumlahMatkul'    => 7,
            'jumlahTugas'     => 5,
            'jumlahSelesai'   => 3,
            'jadwal' => [
                ['hari' => 'Senin',  'matkul' => 'Pemrograman Web 2',    'ruang' => 'Lab 5', 'jam' => '08.00 - 10.30'],
                ['hari' => 'Selasa', 'matkul' => 'Basis Data Lanjut',    'ruang' => 'Lab 3', 'jam' => '10.30 - 13.00'],
                ['hari' => 'Rabu',   'matkul' => 'Komputer dan Masyarakat', 'ruang' => 'R. 201', 'jam' => '13.00 - 15.30'],
                ['hari' => 'Kamis',  'matkul' => 'Sistem Informasi Manajemen', 'ruang' => 'R. 105', 'jam' => '08.00 - 10.30'],
            ],
        ];

        return view('dashboard', $data);
    }
}
