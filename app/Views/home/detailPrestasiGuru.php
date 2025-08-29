<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container text-center mt-5">
    <div class="image-container">
        <img src="<?= base_url('uploads/prestasi/guru/' . $prestasiGuru['gambar']) ?>" class="img-fluid mb-4" alt="<?= esc($prestasiGuru['nama']) ?>">
    </div>
    <h2><?= esc($prestasiGuru['nama']) ?></h2>
    <div class="conten text-center">
        <p><?= html_entity_decode($prestasiGuru['deskripsi']) ?></p>
    </div>
</div>

<style>
    .conten {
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
