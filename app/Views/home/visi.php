<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <h2 class="text-center">Visi & Misi</h2>

    <!-- Visi -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Visi</h5>
        </div>
        <div class="card-body">
            <p class="visi-content">
                <?= isset($visi_misi['visi']) ? $visi_misi['visi'] : 'Visi belum tersedia.' ?>
            </p>
        </div>
    </div>

    <!-- Misi -->
    <div class="card mt-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Misi</h5>
        </div>
        <div class="card-body">
            <p>
                <?= isset($visi_misi['misi']) ? ($visi_misi['misi']) : 'Misi belum tersedia.' ?>
            </p>
        </div>
    </div>
</div>



<?= $this->endSection() ?>
