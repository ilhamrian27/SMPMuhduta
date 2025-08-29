<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Kegiatan Sekolah</h2>
    <div class="row">
        <?php foreach ($kegiatan as $kegiatanItem): ?>
            <div class="col-md-4 mb-5"> <!-- Menambahkan margin bawah pada kolom -->
                <!-- Membungkus seluruh card dengan tautan -->
                <a href="<?= base_url('activities/detail/' . $kegiatanItem['id']) ?>" class="text-decoration-none text-dark">
                    <div class="card h-100">
                        <img src="<?= base_url('uploads/kegiatan/' . $kegiatanItem['gambar']) ?>" class="card-img-top" alt="<?= esc($kegiatanItem['judul']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($kegiatanItem['judul']) ?></h5>
                            <!-- Render konten HTML dengan cara aman -->
                            <div class="card-text konten-terbatas"><?= $kegiatanItem['konten'] ?></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        <?= $pager->links('default', 'bootstrap'); ?>
    </div>
</div>

<style>
    .card-img-top {
        width: 100%;
        height: 350px; /* Sesuaikan tinggi gambar */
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
        color: inherit; /* Sesuaikan warna teks */
    }
</style>

<?= $this->endSection() ?>
