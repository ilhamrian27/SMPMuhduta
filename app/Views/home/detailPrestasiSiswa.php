<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container text-center mt-5">
    <div class="image-container">
        <img src="<?= base_url('uploads/prestasi/siswa/' . $prestasiSiswa['gambar']) ?>" class="img-fluid mb-4" alt="<?= esc($prestasiSiswa['nama']) ?>">
    </div>
    <h2><?= esc($prestasiSiswa['nama']) ?></h2>
    <div class="content">
        <p><?= html_entity_decode($prestasiSiswa['deskripsi']) ?></p>
    </div>
</div>

<style>
    .content {
        text-indent: 55px;
    }

    .image-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
    }

    .img-fluid {
        width: auto;
        height: 100%;
        max-height: auto;
        object-fit: cover;
    }
</style>

<?= $this->endSection() ?>
