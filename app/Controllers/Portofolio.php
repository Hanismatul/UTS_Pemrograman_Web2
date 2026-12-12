<?php

namespace App\Controllers;

class Portofolio extends BaseController
{
    public function index()
    {
        $data = [
            'title'  => 'Portofolio',
            'proyek' => [
                ['judul' => 'Aplikasi Login Sederhana', 'tags' => ['PHP', 'Session'],      'ket' => 'Form login dengan session, validasi user, dan menu navigasi antar halaman.'],
                ['judul' => 'Halaman Cookie',           'tags' => ['PHP', 'Cookie'],       'ket' => 'Mendeteksi kunjungan pertama dan kunjungan kembali memakai cookie.'],
                ['judul' => 'Web Pribadi Semester 4',   'tags' => ['HTML', 'CSS', 'PHP'],  'ket' => 'Website pribadi dengan header dan footer terpisah menggunakan include.'],
                ['judul' => 'Web Pribadi CodeIgniter 4','tags' => ['CI4', 'MVC'],          'ket' => 'Versi berorientasi objek dengan Routing, Controller, View, dan Layout.'],
            ],
        ];

        return view('pages/portofolio', $data);
    }
}
