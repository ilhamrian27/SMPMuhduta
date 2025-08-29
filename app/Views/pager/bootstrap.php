<style>
    .pagination {
    margin: 0; /* Menghapus margin default pada pagination */
}

.pagination .page-item {
    margin: 0 3px; /* Mengatur jarak antar item */
}

.pagination .page-item .page-link {
    border-radius: 0.5rem; /* Membuat sudut yang lebih halus */
    transition: background-color 0.3s; /* Efek transisi saat hover */
}

.pagination .page-item .page-link:hover {
    background-color: rgba(0, 123, 255, 0.1); /* Efek hover yang lebih menonjol */
}

</style>
<?php if ($pager->getPageCount() > 1) : ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if ($pager->hasPreviousPage()) : ?>
                <li class="page-item">
                    <a class="page-link" href="<?= $pager->getPreviousPage() ?>" aria-label="Previous">
                        Halaman Sebelumnya
                    </a>
                </li>
            <?php endif; ?>

            <?php foreach ($pager->links() as $link) : ?>
                <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                    <a class="page-link <?= $link['active'] ? 'bg-primary text-white' : 'text-primary' ?>" href="<?= $link['uri'] ?>">
                        <?= $link['title'] ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <?php if ($pager->hasNextPage()) : ?>
                <li class="page-item">
                    <a class="page-link" href="<?= $pager->getNextPage() ?>" aria-label="Next">
                        Halaman Selanjutnya
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>
