<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2 class="text-center mb-4">PPDB SMP Muhammadiyah 2 Kartasura Tahun Ajaran Baru</h2>

    <?php if (!empty($ppdb)): ?>
        <?php foreach ($ppdb as $item): ?>
            <div class="card mb-4">
                <div class="row g-0">
                    <?php if (!empty($item['gambar'])): ?>
                        <div class="col-12 col-md-4 d-flex justify-content-center align-items-center">
                            <img src="<?= base_url('uploads/ppdb/' . $item['gambar']) ?>" 
                                class="img-fluid rounded-start preview-img" 
                                alt="<?= esc($item['judul']) ?>"
                                data-bs-toggle="modal" 
                                data-bs-target="#imageModal" 
                                data-img-url="<?= base_url('uploads/ppdb/' . $item['gambar']) ?>"
                                style="max-width: 100%; height: auto; margin: 0 auto;">
                        </div>
                    <?php endif; ?>
                    <div class="col-12 col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($item['judul']) ?></h5>

                            <?php 
                            if (!empty(trim($item['konten']))): ?>
                                <!-- Render konten Summernote tanpa di-escape -->
                                <div class="card-text"><?= $item['konten'] ?></div>
                            <?php endif; ?>

                            <p class="mt-3">
                                <a href="<?= esc($item['link']) ?>" target="_blank" class="btn btn-primary">Daftar Sekarang</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">Belum ada informasi PPDB saat ini.</p>
    <?php endif; ?>
</div>

<!-- Modal untuk pratinjau gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Pratinjau Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid" alt="Pratinjau Gambar">
            </div>
            <div class="modal-footer">
                <a id="downloadLink" href="#" download class="btn btn-success">Download Gambar</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Ketika gambar diklik, update modal dengan URL gambar yang benar
    document.querySelectorAll('.preview-img').forEach(img => {
        img.addEventListener('click', function() {
            const imageUrl = this.getAttribute('data-img-url');
            document.getElementById('modalImage').src = imageUrl;
            document.getElementById('downloadLink').href = imageUrl;
        });
    });
</script>

<?= $this->endSection() ?>
