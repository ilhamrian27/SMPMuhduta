<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row">
        <!-- Bagian Konten Utama -->
        <div class="col-md-8">
            <div class="text-center">
                <h2><?= esc($kegiatan['judul']) ?></h2>
                <p><?= date('d F Y', strtotime($kegiatan['tanggal'])) ?></p>

                <div class="image-container">
                    <img src="<?= base_url('uploads/kegiatan/' . $kegiatan['gambar']) ?>" class="img-fluid mb-4 activity-image" alt="<?= esc($kegiatan['judul']) ?>">
                </div>

                <div class="conten">
                    <p><?= html_entity_decode($kegiatan['konten']) ?></p>
                </div>
            </div>
        </div>

        <!-- Bagian Sidebar Kanan -->
        <div class="col-md-4">
            <!-- Tautan Menuju Berita dan Kegiatan -->
            <div class="sidebar-section mb-4 mt-5">
                <h5>Kategori Blog</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= site_url('news'); ?>">Berita</a></li>
                    <li><a href="<?= site_url('activities'); ?>">Kegiatan</a></li>
                    <li><a href="<?= site_url('prestasiSiswa'); ?>">Prestasi Anak</a></li>
                    <li><a href="<?= site_url('prestasiGuru'); ?>">Prestasi Guru</a></li>
                </ul>
            </div>

            <!-- Kegiatan Lainnya -->
            <div class="sidebar-section mb-4">
                <h5 class="mb-3" style="color: #28a745;">Kegiatan Lainnya</h5>
                <?php foreach ($kegiatan_lain as $item): ?>
                    <!-- Membungkus seluruh div dengan tautan agar seluruh bagian dapat diklik -->
                    <a href="<?= base_url('activities/detail/' . $item['id']) ?>" class="text-decoration-none text-dark">
                        <div class="d-flex align-items-center py-3 border-bottom small-event">
                            <div class="me-3">
                                <img src="<?= base_url('uploads/kegiatan/' . $item['gambar']) ?>" 
                                     alt="<?= esc($item['judul']) ?>" 
                                     class="rounded shadow-sm small-event-img">
                            </div>
                            <div>
                                <strong class="small-event-title"><?= esc($item['judul']) ?></strong>
                                <div class="small text-secondary"><?= date('d F Y', strtotime($item['tanggal'])) ?></div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
                <div class="pt-3 text-center">
                    <a class="btn btn-dark btn-sm rounded-pill" href="<?= site_url('activities'); ?>">Selengkapnya</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Gaya konten */
    .conten {
        text-indent: 55px;
    }

    .image-container {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    /* Gambar utama */
    .activity-image {
        max-width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: cover;
    }

    /* Gaya sidebar */
    .sidebar-section {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Judul kategori */
    .sidebar-section h5 {
        color: #28a745;
        font-weight: bold;
    }

    /* Tautan kategori */
    .sidebar-section ul li a {
        display: block;
        padding: 10px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 5px;
    }

    .sidebar-section ul li a:hover {
        background-color: #e8f5e9;
        color: #28a745;
    }

    /* Gaya event kecil */
    .small-event {
        transition: background-color 0.3s ease;
    }

    .small-event:hover {
        background-color: #e8f5e9;
        border-radius: 5px;
    }

    .small-event-img {
        width: 65px;
        height: 65px;
        object-fit: cover;
    }

    .small-event-title {
        transition: color 0.3s ease;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .small-event {
            flex-direction: column;
            text-align: center;
        }

        .small-event-img {
            width: 100%;
            max-width: 100px;
            margin-bottom: 10px;
        }
    }
</style>

<?= $this->endSection() ?>
