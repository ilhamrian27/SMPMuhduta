<?= $this->extend('templateAdmin') ?>

<?= $this->section('content') ?>

<h3><i class="fas fa-calendar-alt"></i> Daftar Kegiatan</h3>
<hr>

<div class="mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
        <i class="fas fa-plus"></i> Tambah Kegiatan
    </button>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Konten</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1 + (6 * ($pager->getCurrentPage() - 1)); // Ubah 2 sesuai jumlah data per halaman ?>
            <?php foreach ($kegiatan as $item): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($item['judul']) ?></td>
                    <td><?= esc($item['tanggal']) ?></td>
                    <td><div class="content-preview"><?= html_entity_decode($item['konten']) ?></td>
                    <td><img src="<?= base_url('uploads/kegiatan/' . esc($item['gambar'])) ?>" width="100"></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditKegiatan<?= $item['id'] ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <a href="#" class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $item['id'] ?>)">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center ">
    <?= $pager->links('default', 'bootstrap'); ?>
</div>

<!-- Modal Tambah Kegiatan -->
<div class="modal fade" id="modalTambahKegiatan" tabindex="-1" aria-labelledby="modalTambahKegiatanLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahKegiatanLabel">Tambah Kegiatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('admin/kegiatan/save'); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Kegiatan</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label for="konten" class="form-label">Konten Kegiatan</label>
                        <textarea class="form-control summernote" id="konten" name="konten" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Upload Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Tambah Kegiatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kegiatan -->
<?php foreach ($kegiatan as $item): ?>
    <div class="modal fade" id="modalEditKegiatan<?= $item['id'] ?>" tabindex="-1" aria-labelledby="modalEditKegiatanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditKegiatanLabel">Edit Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= site_url('admin/kegiatan/update/' . $item['id']); ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Kegiatan</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="<?= esc($item['judul']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal Kegiatan</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= esc($item['tanggal']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten Kegiatan</label>
                            <textarea class="form-control summernote" id="kontenEdit<?= $item['id'] ?>" name="konten" rows="5" required><?= esc($item['konten']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Upload Gambar</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Update Kegiatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<!-- Menambahkan CSS untuk konten -->


<!-- CSS untuk pagination -->
<style>
    .pagination {
        margin: 0;
        padding: 10px 0;
    }
    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
    }
    .pagination .page-link {
        border-radius: 0.5rem;
        transition: background-color 0.3s ease;
    }
    .pagination .page-link:hover {
        background-color: #0056b3;
        color: white;
    }
</style>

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

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data kegiatan ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "<?= site_url('admin/kegiatan/delete/'); ?>" + id;
            }
        });
    }
</script>

<?= $this->endSection() ?>
