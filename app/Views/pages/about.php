<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $p = config('Pribadi'); ?>
<section class="page-head"><div class="wrap"><h1>About Me</h1><p>Sedikit cerita tentang saya</p></div></section>

<section class="wrap section narrow">
    <div class="card">
        <h3>Halo, saya <?= esc($p->nama) ?> &#128075;</h3>
        <p class="read"><?= esc($p->bio) ?></p>
        <p class="read">Saya mahasiswa <?= esc($p->prodi) ?> semester <?= esc($p->semester) ?> yang sedang belajar Pemrograman Web 2 menggunakan CodeIgniter 4.</p>

        <h4>Minat</h4>
        <div class="tags big"><?php foreach ($p->minat as $m): ?><span><?= esc($m) ?></span><?php endforeach; ?></div>

        <blockquote>"Belajar sedikit demi sedikit yang penting konsisten."</blockquote>

        <div class="actions">
            <a class="btn" href="mailto:<?= esc($p->email) ?>">Hubungi Saya</a>
            <a class="btn ghost" href="<?= esc($p->github) ?>" target="_blank" rel="noopener">GitHub</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
