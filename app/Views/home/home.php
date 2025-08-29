<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="section section-top">
        <h2>Berita Terkini</h2>
        <p>Informasi terkini akan selalu kami perbarui.</p>
        <?php if (isset($berita) && !empty($berita)): ?>
            <ul>
                <?php foreach ($berita as $item): ?>
                    <li><?= $item['judul'] ?> - <?= $item['tanggal'] ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Tidak ada berita terbaru.</p>
        <?php endif; ?>
    </div>

    <!-- Bagian Aktivitas Terbaru -->
    <div class="section section-middle">
        <h2>Aktivitas Terbaru</h2>
        <p>Berikut adalah aktivitas terbaru di sekolah.</p>
        <?php if (isset($aktivitas) && !empty($aktivitas)): ?>
            <ul>
                <?php foreach ($aktivitas as $item): ?>
                    <li><?= $item['nama_aktivitas'] ?> - <?= $item['tanggal'] ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Tidak ada aktivitas terbaru.</p>
        <?php endif; ?>
    </div>

    <!-- Bagian Informasi PPDB Terbaru -->
    <div class="section section-bottom">
        <h2>Informasi PPDB Terbaru</h2>
        <p>Berikut adalah informasi terbaru mengenai PPDB.</p>
        <?php if (isset($ppdb) && !empty($ppdb)): ?>
            <ul>
                <?php foreach ($ppdb as $item): ?>
                    <li><?= $item['judul'] ?> - <?= $item['tanggal'] ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Tidak ada informasi PPDB terbaru.</p>
        <?php endif; ?>
        <a href="#" class="btn btn-custom">Lihat Selengkapnya</a>
    </div>

<?= $this->endSection() ?>