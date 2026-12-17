<?php
/**
 * bs_full.php - - Bootstrap 4.5.2 Pager Template.
 * @var \CodeIgniter\Pager\PagerRenderer $pager
 */
$pager->setSurroundCount(5);
?>
<ul class="pagination">
    <?php if ($pager->hasPreviousPage()) : ?>
        <li class="paginate_button previous">
            <a href="<?= str_replace("/index.php/index.php", "/index.php", $pager->getFirst()) ?>" aria-label="<?= lang('Pager.first') ?>">
                <span aria-hidden="true"><?= lang('Pager.first') ?></span>
            </a>
        </li>
        <li class="paginate_button previous">
            <a href="<?= str_replace("/index.php/index.php", "/index.php", $pager->getPreviousPage()) ?>" aria-label="<?= lang('Pager.previous') ?>">
                <span aria-hidden="true"><?= lang('Pager.previous') ?></span>
            </a>
        </li>
    <?php endif ?>

    <?php foreach ($pager->links() as $link) : ?>
        <li <?= $link['active']  ? 'class="paginate_button active"' : 'class="paginate_button"' ?>>
            <a href="<?= str_replace("/index.php/index.php", "/index.php", $link['uri']) ?>">
                <?= $link['title'] ?>
            </a>
        </li>
    <?php endforeach ?>

    <?php if ($pager->hasNextPage()) : ?>
        <li class="paginate_button next">
            <a href="<?= str_replace("/index.php/index.php", "/index.php", $pager->getNextPage()) ?>" aria-label="<?= lang('Pager.next') ?>">
                <span aria-hidden="true"><?= lang('Pager.next') ?></span>
            </a>
        </li>
        <li class="paginate_button next">
            <a href="<?= str_replace("/index.php/index.php", "/index.php", $pager->getLast()) ?>" aria-label="<?= lang('Pager.last') ?>">
                <span aria-hidden="true"><?= lang('Pager.last') ?></span>
            </a>
        </li>
    <?php endif ?>
</ul>