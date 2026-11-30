<?php $pager->setSurroundCount(2); ?>
<nav aria-label="Navigasi halaman">
    <ul class="pagination justify-content-center gap-1 mb-0">
        <?php if ($pager->hasPrevious()): ?>
            <li class="page-item">
                <a class="page-link rounded text-dark border" href="<?= $pager->getPrevious() ?>" aria-label="Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link rounded <?= $link['active'] ? 'bg-dark border-dark text-white' : 'text-dark border' ?>" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNext()): ?>
            <li class="page-item">
                <a class="page-link rounded text-dark border" href="<?= $pager->getNext() ?>" aria-label="Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
