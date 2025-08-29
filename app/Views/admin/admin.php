<?= $this->extend('templateAdmin') ?> 

<?= $this->section('content') ?> 
<h3><i class="fas fa-tachometer-alt mr-2"></i> DASHBOARD</h3>
<hr>

<div class="row">
    <div class="col-md-3 mt-2">
        <a href="<?= site_url('admin/prestasiSiswa') ?>" class="text-decoration-none">
            <div class="card shadow-sm" style="border: 2px solid #07a967ff; border-radius: 10px; transition: all 0.3s ease-in-out;">
                <div class="card-body text-center">
                    <i class="fas fa-user-graduate icon" style="color: #07a967ff; font-size: 36px;"></i>
                    <h5 class="card-title" style="color: #07a967ff; font-size: 20px;">Prestasi Siswa</h5>
                    <p class="card-text" style="color: #07a967ff; font-size: 14px;"><?= $totalPrestasiSiswa ?> prestasi siswa tercatat</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mt-2">
        <a href="<?= site_url('admin/berita') ?>" class="text-decoration-none">
            <div class="card shadow-sm" style="border: 2px solid #07a967ff; border-radius: 10px; transition: all 0.3s ease-in-out;">
                <div class="card-body text-center">
                    <i class="fas fa-newspaper icon" style="color: #07a967ff; font-size: 36px;"></i>
                    <h5 class="card-title" style="color: #07a967ff; font-size: 20px;">Total Berita</h5>
                    <p class="card-text" style="color: #07a967ff; font-size: 14px;"><?= $totalBerita ?> berita diposting</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mt-2">
        <a href="<?= site_url('admin/kegiatan') ?>" class="text-decoration-none">
            <div class="card shadow-sm" style="border: 2px solid #07a967ff; border-radius: 10px; transition: all 0.3s ease-in-out;">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-alt icon" style="color: #07a967ff; font-size: 36px;"></i>
                    <h5 class="card-title" style="color: #07a967ff; font-size: 20px;">Total Kegiatan</h5>
                    <p class="card-text" style="color: #07a967ff; font-size: 14px;"><?= $totalKegiatan ?> kegiatan terdaftar</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mt-2">
        <a href="<?= site_url('admin/prestasiGuru') ?>" class="text-decoration-none">
            <div class="card shadow-sm" style="border: 2px solid #07a967ff; border-radius: 10px; transition: all 0.3s ease-in-out;">
                <div class="card-body text-center">
                    <i class="fas fa-chalkboard-teacher icon" style="color: #07a967ff; font-size: 36px;"></i>
                    <h5 class="card-title" style="color: #07a967ff; font-size: 20px;">Prestasi Guru</h5>
                    <p class="card-text" style="color: #07a967ff; font-size: 14px;"><?= $totalPrestasiGuru ?> prestasi guru tercatat</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="mt-4">
    <h2>Aktivitas Terbaru</h2>
    
    <!-- Berita Terbaru -->
    <div class="card mb-3">
        <div class="card-header">
            <h4>Berita Terbaru</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($beritaTerbaru)) : ?>
                <ul class="list-group">
                    <?php foreach ($beritaTerbaru as $berita): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="#" class="text-decoration-none text-dark">
                                <i class="fas fa-newspaper icon"></i> <?= esc($berita['judul']) ?>
                            </a>
                            <span class="badge bg-light text-dark"><?= date('d M Y', strtotime($berita['created_at'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada berita terbaru.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kegiatan Terbaru -->
    <div class="card mb-3">
        <div class="card-header">
            <h4>Kegiatan Terbaru</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($kegiatanTerbaru)) : ?>
                <ul class="list-group">
                    <?php foreach ($kegiatanTerbaru as $kegiatan): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="#" class="text-decoration-none text-dark">
                                <i class="fas fa-calendar-alt icon"></i> <?= esc($kegiatan['judul']) ?>
                            </a>
                            <span class="badge bg-light text-dark"><?= date('d M Y', strtotime($kegiatan['tanggal'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada kegiatan terbaru.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Prestasi Siswa Terbaru -->
    <!-- <div class="card mb-3">
        <div class="card-header">
            <h4>Prestasi Siswa Terbaru</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($prestasiSiswaTerbaru)) : ?>
                <ul class="list-group">
                    <?php foreach ($prestasiSiswaTerbaru as $prestasiSiswa): ?>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none text-dark">
                                <?= esc($prestasiSiswa['nama_prestasi']); ?> - <?= esc($prestasiSiswa['tanggal']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada prestasi siswa terbaru.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Prestasi Guru Terbaru -->
    <!--<div class="card mb-3">
        <div class="card-header">
            <h4>Prestasi Guru Terbaru</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($prestasiGuruTerbaru)) : ?>
                <ul class="list-group">
                    <?php foreach ($prestasiGuruTerbaru as $prestasiGuru): ?>
                        <li class="list-group-item">
                            <a href="#" class="text-decoration-none text-dark">
                                <?= esc($prestasiGuru['nama_prestasi']); ?> - <?= esc($prestasiGuru['tanggal']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Belum ada prestasi guru terbaru.</p>
            <?php endif; ?>
        </div>
    </div> -->
</div>

<style>
    h3 {
        font-size: 24px;
        font-weight: bold;

    }



    .card-title {
        font-size: 20px;
        color: #07a967ff;
    }
    .card-text {
        font-size: 14px;
        color: #07a967ff;
    }
    .icon {
        font-size: 36px; 
        transition: transform 0.3s ease-in-out;
    }
    .card:hover .icon {
        transform: scale(1.1); 
    }
    .list-group-item {
        font-size: 14px;
        color: #555;
    }
    .list-group-item-light {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 10px; 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        transition: transform 0.3s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px); 
    }
    h2 {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin-bottom: 20px;
    }

    .card-header {
        background-color: #07a967ff;
        color: white;
    }

    .card-header h4 {
        font-size: 20px;
    }

    .list-group-item {
        font-size: 16px;
        color: #555;
        padding: 15px;
        transition: background-color 0.3s ease;
    }

    .list-group-item:hover {
        background-color: #f1f1f1;
    }

    .badge {
        font-size: 12px;
    }

    .icon {
        font-size: 20px;
        margin-right: 10px;
        transition: transform 0.3s ease-in-out;
    }

    .card-body .list-group-item a:hover .icon {
        transform: scale(1.1);
    }

    .card {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out;
    }

    .card:hover {
        transform: translateY(-5px);
    }
</style>

<?= $this->endSection() ?> 
