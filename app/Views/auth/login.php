<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<section class="wrap section narrow-sm">
    <div class="card">
        <h3 style="text-align:center">Silahkan Login</h3>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post" class="form">
            <?= csrf_field() ?>
            <label>Username
                <input type="text" name="username" value="<?= esc(old('username')) ?>" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button class="btn full" type="submit">Submit</button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
