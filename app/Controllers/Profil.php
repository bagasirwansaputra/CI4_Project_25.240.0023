<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Profil Mahasiswa',
            'mhs'   => [
                'nama'     => 'Bagas Irwan Saputra',
                'nim'      => '25.240.0023',
                'prodi'    => 'Teknik Informatika',
                'fakultas' => 'Fakultas Teknologi Informasi',
                'angkatan' => '2025',
                'email'    => 'ihirr888@gmail.com',
                'telepon'  => '08xxxxxxxxxx',
                'alamat'   => 'Batang, Jawa Tengah',
            ],
        ];

        return view('profil', $data);
    }
}
