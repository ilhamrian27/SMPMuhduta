<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <h2>Prestasi Siswa</h2>
    <div class="row mt-4">
        <?php foreach ($prestasiSiswa as $prestasiItem): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="<?= base_url('uploads/prestasi/siswa/' . esc($prestasiItem['gambar'])) ?>" class="card-img-top" alt="<?= esc($prestasiItem['nama']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($prestasiItem['nama']) ?></h5>
                        <div class="card-text konten-terbatas"><?= $prestasiItem['deskripsi'] ?></div>
                        <a href="<?= base_url('prestasiSiswa/detail/' . $prestasiItem['id']) ?>" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .card-img-top {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .konten-terbatas {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<?= $this->endSection() ?>
