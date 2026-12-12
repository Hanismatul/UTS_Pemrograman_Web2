<?php $p = config('Pribadi'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Web Pribadi') ?> | <?= esc($p->nama) ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<!-- HEADER + NAVIGASI -->
<header class="nav">
    <div class="wrap nav-in">
        <a class="brand" href="<?= base_url('/') ?>">
            <span class="logo"><?= esc(strtoupper(substr($p->nama, 0, 1))) ?></span>
            <?= esc($p->nama) ?>
        </a>

        <input type="checkbox" id="toggle" class="toggle">
        <label for="toggle" class="burger" aria-label="Menu">&#9776;</label>

        <nav class="links">
            <a href="<?= base_url('/') ?>"          class="<?= url_is('/') ? 'on' : '' ?>">Beranda</a>
            <a href="<?= base_url('profile') ?>"    class="<?= url_is('profile') ? 'on' : '' ?>">Profile</a>
            <a href="<?= base_url('portofolio') ?>" class="<?= url_is('portofolio') ? 'on' : '' ?>">Portofolio</a>
            <a href="<?= base_url('artikel') ?>"    class="<?= url_is('artikel*') ? 'on' : '' ?>">Artikel</a>
            <a href="<?= base_url('about') ?>"      class="<?= url_is('about') ? 'on' : '' ?>">About Me</a>
            <?php if (session()->get('login')): ?>
                <a class="btn-nav" href="<?= base_url('logout') ?>">Logout (<?= esc(session()->get('username')) ?>)</a>
            <?php else: ?>
                <a class="btn-nav" href="<?= base_url('login') ?>">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- ISI HALAMAN (berbeda setiap menu) -->
<main>
    <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="wrap">
        <div class="social">
            <a href="mailto:<?= esc($p->email) ?>">Email</a>
            <a href="<?= esc($p->github) ?>" target="_blank" rel="noopener">GitHub</a>
            <a href="<?= esc($p->instagram) ?>" target="_blank" rel="noopener">Instagram</a>
            <a href="<?= esc($p->tiktok) ?>" target="_blank" rel="noopener">Tiktok</a>
            <a href="<?= esc($p->youtube) ?>" target="_blank" rel="noopener">YouTube</a>
        </div>
        <p>&copy; <?= date('Y') ?> <?= esc($p->nama) ?> &middot; Dibuat oleh Hanismatul</p>
    </div>
</footer>

</body>
</html>
