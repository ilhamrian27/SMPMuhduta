<?= $this->extend('templateAdmin') ?>

<?= $this->section('content') ?>

<h3><i class="fas fa-newspaper"></i> Daftar Berita</h3>
<hr>

<!-- Tambol Tambah Berita -->
<div class="mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBerita">
        <i class="fas fa-plus"></i> Tambah Berita
    </button>
</div>

<!-- Tabel Berita -->
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Konten</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($berita)): ?>
                <?php $no = 1 + (5 * ($pager->getCurrentPage() - 1)); foreach ($berita as $b): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($b['judul']) ?></td>
                        <td><div class="content-preview"><?= html_entity_decode($b['konten']) ?></div></td>
                        <td><img src="<?= base_url('uploads/berita/' . esc($b['gambar'])) ?>" alt="<?= esc($b['judul']) ?>" width="100"></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditBerita<?= $b['id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- Tombol Delete -->
                            <form action="<?= base_url('berita/delete/' . $b['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete(event, '<?= esc($b['judul']) ?>')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Berita -->
                    <div class="modal fade" id="modalEditBerita<?= $b['id'] ?>" tabindex="-1" aria-labelledby="modalEditBeritaLabel<?= $b['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalEditBeritaLabel<?= $b['id'] ?>">Edit Berita: <?= esc($b['judul']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?= base_url('berita/update/' . $b['id']) ?>" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="judul" class="form-label">Judul Berita</label>
                                            <input type="text" class="form-control" id="judul" name="judul" value="<?= esc($b['judul']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="konten" class="form-label">Konten Berita</label>
                                            <textarea class="form-control summernote" id="kontenEdit<?= $b['id'] ?>" name="konten" required><?= esc($b['konten']) ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="gambar" class="form-label">Upload Gambar</label>
                                            <input type="file" class="form-control" id="gambar" name="gambar">
                                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Tidak ada berita yang tersedia.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-center ">
    <?= $pager->links('default', 'bootstrap'); ?>
</div>

<!-- Modal Tambah Berita -->
<div class="modal fade" id="modalTambahBerita" tabindex="-1" aria-labelledby="modalTambahBeritaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahBeritaLabel">Tambah Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('berita/create') ?>" method="post" enctype="multipart/form-data" onsubmit="return confirmCreate(event)">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Berita</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="konten" class="form-label">Konten Berita</label>
                        <textarea class="form-control summernote" id="konten" name="konten" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Upload Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah Berita</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Menambahkan CSS untuk konten -->
<style>
    .content-preview {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<!-- Menyertakan JS dan CSS yang diperlukan -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if(session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: '<?= session()->getFlashdata('success'); ?>',
                timer: 1500,
                showConfirmButton: false
            });
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: '<?= implode(', ', session()->getFlashdata('errors')); ?>',
                timer: 1500,
                showConfirmButton: false
            });
        <?php endif; ?>
    });

    function confirmCreate(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menambahkan berita ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }

    function confirmDelete(event, title) {
        event.preventDefault();
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menghapus berita "' + title + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }
</script>

<?= $this->endSection() ?>
