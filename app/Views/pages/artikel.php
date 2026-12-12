<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<section class="page-head"><div class="wrap"><h1>Artikel</h1><p>Catatan belajar dan tulisan saya</p></div></section>

<section class="wrap section">
    <div class="grid3">
        <?php foreach ($artikel as $slug => $a): ?>
            <article class="card">
                <small class="muted"><?= esc($a['tgl']) ?></small>
                <h3><?= esc($a['judul']) ?></h3>
                <p><?= esc(mb_strimwidth($a['isi'], 0, 100, '...')) ?></p>
                <a class="more" href="<?= base_url('artikel/' . $slug) ?>">Baca selengkapnya &rarr;</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
