<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $p = config('Pribadi'); ?>

<section class="hero">
    <div class="wrap hero-in">
        <div class="hero-text">
            <span class="badge"><?= esc($sambutan) ?></span>
            <h1>Halo, saya <span class="grad"><?= esc($p->nama) ?></span></h1>
            <p class="lead"><?= esc($p->tagline) ?></p>
            <p class="muted"><?= esc($p->bio) ?></p>
            <div class="actions">
                <a class="btn" href="<?= base_url('portofolio') ?>">Lihat Portofolio</a>
                <a class="btn ghost" href="<?= base_url('about') ?>">Tentang Saya</a>
            </div>
        </div>
        <?= view('partials/avatar', ['class' => 'big']) ?>
    </div>
</section>

<section class="wrap section">
    <h2 class="title">Yang Telah Saya Pelajari</h2>
    <div class="grid3">
        <div class="card"><div class="ico">&lt;/&gt;</div><h3>PBO Dengan PHP</h3><p>Pemrograman Berorientasi Objek (PBO) adalah cara menyusun program berdasarkan objek, yang menggabungkan data dan fungsi dalam satu kesatuan. Dengan PBO, kode PHP menjadi lebih rapi, mudah dirawat, dan dapat digunakan kembali.</p></div>
        <div class="card"><div class="ico">&#9707;</div><h3>CONSTRUCTOR</h3><p>Constructor adalah method khusus yang otomatis dijalankan saat objek dibuat dengan new yang berfungsi untuk memberi nilai awal pada property.</p></div>
        <div class="card"><div class="ico">&#10022;</div><h3>Enskapsulasi</h3><p>Enkapsulasi adalah cara melindungi data di dalam class agar tidak diubah sembarangan dari luar. Data dibuat private, lalu diakses melalui method yang disediakan.</p></div>
    </div>
</section>

<section class="wrap section">
    <div class="stats">
        <div><b>3</b><span>Proyek</span></div>
        <div><b>3</b><span>Artikel</span></div>
        <div><b><?= count($p->skills) ?></b><span>Keahlian</span></div>
        <div><b>V</b><span>Semester</span></div>
    </div>
</section>
<?= $this->endSection() ?>
