<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<section class="page-head"><div class="wrap"><h1>Portofolio</h1><p>Beberapa proyek yang pernah saya kerjakan</p></div></section>

<section class="wrap section">
    <div class="grid2">
        <?php foreach ($proyek as $i => $x): ?>
            <article class="card project">
                <div class="thumb t<?= $i % 4 ?>"><?= esc(strtoupper(substr($x['judul'], 0, 1))) ?></div>
                <h3><?= esc($x['judul']) ?></h3>
                <p><?= esc($x['ket']) ?></p>
                <div class="tags"><?php foreach ($x['tags'] as $t): ?><span><?= esc($t) ?></span><?php endforeach; ?></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
