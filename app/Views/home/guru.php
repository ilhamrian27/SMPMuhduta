<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<head>
    <style>
        .teacher-card {
            display: flex;
            align-items: center;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
        }
        .teacher-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        .teacher-details {
            flex-grow: 1;
        }
        .teacher-name {
            font-size: 1.1rem;
            font-weight: bold;
            margin: 0;
        }
        .teacher-position {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
        }
        .container h2 {
            font-weight: bold;
            margin-bottom: 30px;
        }
    </style>
</head>
<div class="container mt-4">
    <h2>Daftar Guru dan Tendik SMP Muhammadiyah 2 Kartasura</h2>
    
    <div class="row">
        <!-- Kepala Sekolah -->
        <?php if (!empty($kepalaSekolah)): ?>
            <div class="col-md-4 mt-4">
                <div class="teacher-card">
                    <img src="<?= base_url('uploads/pegawai/' . $kepalaSekolah['foto']) ?>" alt="Kepala Sekolah">
                    <div class="teacher-details">
                        <p class="teacher-name"><?= esc($kepalaSekolah['nama']) ?></p>
                        <p class="teacher-position"><?= esc($kepalaSekolah['jabatan']) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Wakil Kepala Sekolah -->
        <?php if (!empty($wakilKepalaSekolah)): ?>
            <div class="col-md-4 mt-4">
                <div class="teacher-card">
                    <img src="<?= base_url('uploads/pegawai/' . $wakilKepalaSekolah['foto']) ?>" alt="Wakil Kepala Sekolah">
                    <div class="teacher-details">
                        <p class="teacher-name"><?= esc($wakilKepalaSekolah['nama']) ?></p>
                        <p class="teacher-position"><?= esc($wakilKepalaSekolah['jabatan']) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Guru Lainnya -->
        <?php if (!empty($guruLain)): ?>
            <?php foreach ($guruLain as $guru): ?>
                <div class="col-md-4 mt-4">
                    <div class="teacher-card">
                        <img src="<?= base_url('uploads/pegawai/' . $guru['foto']) ?>" alt="<?= esc($guru['nama']) ?>">
                        <div class="teacher-details">
                            <p class="teacher-name"><?= esc($guru['nama']) ?></p>
                            <p class="teacher-position"><?= esc($guru['jabatan']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
