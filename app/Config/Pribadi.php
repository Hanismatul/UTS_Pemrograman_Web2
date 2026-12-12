<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * DATA PRIBADI - cukup ubah isi file ini, semua halaman ikut berubah.
 * Foto (opsional): simpan sebagai public/img/foto.jpg
 */
class Pribadi extends BaseConfig
{
    public string $nama     = 'Hanismatul';
    public string $nim      = '202457202026';
    public string $prodi    = 'Sistem Informasi';
    public string $semester = 'V';
    public string $kampus   = 'Institut Teknologi Mojosari';
    public string $email    = 'isma86756@gmail.com';
    public string $github   = 'https://github.com/Hanismatul';
    public string $instagram = 'https://www.instagram.com/hanismatul_beauty?fqnt=aW52dWQ2MWkzajRv';
    public string $tiktok    = 'https://www.tiktok.com/@hanismatul_beauty?_r=1&_t=ZS-9CAGeiCH9D4';
    public string $youtube   = 'https://youtube.com/@hanismatul?si=1SSCFl4wx2YoNHAd';
    public string $tagline  = 'Mahasiswa Sistem Informasi & Web Developer Pemula';
    public string $bio      = 'Saya suka membangun aplikasi web yang rapi, cepat, dan mudah dipakai.';

    public array $skills = [
        'PHP'         => 80,
        'CodeIgniter' => 65,
        'HTML & CSS'  => 85,
        'MySQL'       => 70,
    ];

    public array $minat = ['Web Development', 'Basis Data', 'UI Design', 'Sistem Informasi', 'Open Source'];

    public array $pendidikan = [
        ['tahun' => '2024 - sekarang', 'judul' => 'S1 Sistem Informasi',  'Mojosari-Loceret-Nganjuk' => 'Institut Teknologi Mojosari'],
        ['tahun' => '2021 - 2024',     'judul' => 'Multimedia', 'Mojosari-Loceret-Nganjuk' => 'SMK Al-Basthomi Loceret'],
    ];
}
