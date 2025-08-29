<?= $this->extend('templateAdmin') ?>

<?= $this->section('content') ?>

<h3><i class="fas fa-trophy"></i> Daftar Prestasi Guru</h3>
<hr>

<!-- Tombol Tambah Prestasi -->
<div class="mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPrestasi">
        <i class="fas fa-plus"></i> Tambah Prestasi
    </button>
</div>

<!-- Tabel Prestasi -->
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($prestasiGuru)): ?>
                <?php $no = 1; foreach ($prestasiGuru as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($p['nama']) ?></td>
                        <td><?= html_entity_decode($p['deskripsi']) ?></td>
                        <td><img src="<?= base_url('uploads/prestasi/guru/' . esc($p['gambar'])) ?>" alt="<?= esc($p['nama']) ?>" width="100"></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditPrestasi<?= $p['id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <!-- Tombol Delete -->
                            <form action="<?= base_url('prestasiGuru/delete/' . $p['id']) ?>" method="post" style="display:inline;" onsubmit="return confirmDelete(event, '<?= esc($p['nama']) ?>')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Prestasi -->
                    <div class="modal fade" id="modalEditPrestasi<?= $p['id'] ?>" tabindex="-1" aria-labelledby="modalEditPrestasiLabel<?= $p['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalEditPrestasiLabel<?= $p['id'] ?>">Edit Prestasi: <?= esc($p['nama']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="<?= base_url('prestasiGuru/update/' . $p['id']) ?>" method="post" enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Guru</label>
                                            <input type="text" class="form-control" id="nama" name="nama" value="<?= esc($p['nama']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="deskripsi" class="form-label">Deskripsi Prestasi</label>
                                            <textarea class="form-control summernote" id="deskripsi" name="deskripsi" rows="5" required><?= esc($p['deskripsi']) ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="gambar" class="form-label">Upload Foto</label>
                                            <input type="file" class="form-control" id="gambar" name="gambar">
                                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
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
                    <td colspan="6">Tidak ada prestasi guru yang tersedia.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Prestasi -->
<div class="modal fade" id="modalTambahPrestasi" tabindex="-1" aria-labelledby="modalTambahPrestasiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahPrestasiLabel">Tambah Prestasi Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('prestasiGuru/create') ?>" method="post" enctype="multipart/form-data" onsubmit="return confirmCreate(event)">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Guru</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Prestasi</label>
                        <textarea class="form-control summernote" id="deskripsi" name="deskripsi" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Upload Foto</label>
                        <input type="file" class="form-control" id="gambar" name="gambar" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah Prestasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include Summernote CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    function confirmDelete(event, name) {
        event.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus prestasi "' + name + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }

    function confirmCreate(event) {
        return confirm('Apakah Anda yakin ingin menambahkan prestasi ini?');
    }
</script>

<?= $this->endSection() ?>
