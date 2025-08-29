<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Berita Terbaru</h2>
    <p>Informasi terkini akan selalu kami perbarui.</p>

    <div class="row">
        <?php if (!empty($berita) && is_array($berita)): ?>
            <?php foreach ($berita as $beritaItem): ?>
                <div class="col-md-4 mb-5"> <!-- Menambahkan margin bawah pada kolom -->
                    <!-- Membungkus seluruh card dengan tautan -->
                    <a href="<?= base_url('berita/detail/' . $beritaItem['id']) ?>" class="text-decoration-none text-dark">
                        <div class="card h-100">
                            <img src="<?= base_url('uploads/berita/' . $beritaItem['gambar']) ?>" class="card-img-top" alt="<?= esc($beritaItem['judul']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= esc($beritaItem['judul']) ?></h5>
                                <div class="card-text konten-terbatas">
                                    <?= $beritaItem['konten'] ?>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada berita terbaru saat ini.</p>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= $pager->links('default', 'bootstrap'); ?>
    </div>
</div>

<style>
    .card-img-top {
        width: 100%;
        height: 350px; /* Sesuaikan tinggi gambar untuk konsistensi */
        object-fit: cover; /* Memastikan gambar tetap proporsional */
    }

    .konten-terbatas {
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Batasi teks hingga 2 baris */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Menghapus dekorasi link pada card */
    a.text-decoration-none {
        color: inherit;
    }
</style>

<?= $this->endSection() ?>
