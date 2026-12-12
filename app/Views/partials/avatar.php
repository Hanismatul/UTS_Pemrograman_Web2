<?php $p = config('Pribadi'); ?>
<div class="avatar <?= $class ?? '' ?>">
    <?php if (is_file(FCPATH . 'img/Hanismatul.jpeg')): ?>
        <img src="<?= base_url('img/Hanismatul.jpeg') ?>" alt="Foto <?= esc($p->nama) ?>">
    <?php else: ?>
        <span><?= esc(strtoupper(substr($p->nama, 0, 1))) ?></span>
    <?php endif; ?>
</div>
