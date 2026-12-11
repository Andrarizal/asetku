<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(1);
?>

<nav aria-label="Halaman daftar aset">
    <ul class="pagination pagination-aset justify-content-center justify-content-sm-end mb-0">
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item"><a class="page-link" href="<?= $pager->getFirst() ?>">Awal</a></li>
            <li class="page-item"><a class="page-link" href="<?= $pager->getPrevious() ?>" rel="prev">Sebelumnya</a></li>
        <?php endif ?>

        <?php foreach ($pager->links() as $tautan) : ?>
            <li class="page-item<?= $tautan['active'] ? ' active' : '' ?>">
                <a class="page-link" href="<?= $tautan['uri'] ?>"<?= $tautan['active'] ? ' aria-current="page"' : '' ?>>
                    <?= $tautan['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li class="page-item"><a class="page-link" href="<?= $pager->getNext() ?>" rel="next">Berikutnya</a></li>
            <li class="page-item"><a class="page-link" href="<?= $pager->getLast() ?>">Akhir</a></li>
        <?php endif ?>
    </ul>
</nav>
