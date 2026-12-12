
<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="page-head">
    <div class="wrap">
        <h1><?= esc($artikel['judul']) ?></h1>
        <p><?= esc($artikel['tgl']) ?></p>
    </div>
</section>

<section class="wrap section narrow-sm">
    <article class="artikel-detail">

        <div class="artikel-isi">
            <?= nl2br(esc($artikel['isi'])) ?>
        </div>

        <p>
            <a class="more" href="<?= base_url('artikel') ?>">
                &larr; Kembali ke Daftar Artikel
            </a>
        </p>

    </article>
</section>

<?= $this->endSection() ?>
