<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Data mahasiswa (dummy/bebas)
        $mahasiswa = [
            [
                'nim'      => '202301001',
                'nama'     => 'Ahmad Ropaldo',
                'prodi'    => 'Informatika',
                'sks'      => 110,
                'ipk'      => 3.85,
                'status'   => 'Aktif',
                'kategori' => 'Reguler'
            ],
            [
                'nim'      => '202301002',
                'nama'     => 'Siti Rahmawati',
                'prodi'    => 'Sistem Informasi',
                'sks'      => 98,
                'ipk'      => 3.40,
                'status'   => 'Aktif',
                'kategori' => 'Non Reguler'
            ],
            [
                'nim'      => '202301003',
                'nama'     => 'Dodi Setiawan',
                'prodi'    => 'Teknik Komputer',
                'sks'      => 120,
                'ipk'      => 3.20,
                'status'   => 'Cuti',
                'kategori' => 'Reguler'
            ]
        ];

        // Mengirim data ke view dashboard.blade.php
        return view('index', compact('mahasiswa'));
    }
}
