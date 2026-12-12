<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $p = config('Pribadi'); ?>

<section class="page-head"><div class="wrap"><h1>Profile</h1><p>Mengenal saya lebih dekat</p></div></section>

<section class="wrap section two">
    <aside class="card center">
        <?= view('partials/avatar', ['class' => 'mid']) ?>
        <h3><?= esc($p->nama) ?></h3>
        <p class="muted"><?= esc($p->prodi) ?></p>
        <ul class="info">
            <li><span>NIM</span><b><?= esc($p->nim) ?></b></li>
            <li><span>Semester</span><b><?= esc($p->semester) ?></b></li>
            <li><span>Kampus</span><b><?= esc($p->kampus) ?></b></li>
            <li><span>Email</span><b><?= esc($p->email) ?></b></li>
        </ul>
    </aside>

    <div>
        <div class="card">
            <h3>Keahlian</h3>
            <?php foreach ($p->skills as $nama => $nilai): ?>
                <div class="skill">
                    <div class="skill-top"><span><?= esc($nama) ?></span><span><?= (int) $nilai ?>%</span></div>
                    <div class="bar"><i style="width:<?= (int) $nilai ?>%"></i></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card" style="margin-top:20px">
            <h3>Pendidikan</h3>
            <ul class="timeline">
                <?php foreach ($p->pendidikan as $e): ?>
                    <li>
                        <small><?= esc($e['tahun']) ?></small>
                        <b><?= esc($e['judul']) ?></b>
                        <span><?= esc($e['Mojosari-Loceret-Nganjuk']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
