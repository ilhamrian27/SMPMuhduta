<?= $this->extend('templateAdmin') ?>

<?= $this->section('content') ?>

<h3><i class="fas fa-user-graduate"></i> Informasi PPDB</h3>
<hr>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Konten</th>
                <th>Gambar</th>
                <th>Link</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($ppdbAdmin as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item['judul'] ?></td>
                    <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                    <td><?= $item['konten'] ?></td>
                    <td><img src="<?= base_url('uploads/ppdb/' . $item['gambar']) ?>" alt="Gambar PPDB" width="100"></td>
                    <td><a href="<?= $item['link'] ?>" target="_blank"><?= $item['link'] ?></a></td>
                    <td>
                        <!-- Tombol Edit -->
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditPPDB<?= $item['id'] ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </td>
                </tr>

                <!-- Modal Edit PPDB -->
                <div class="modal fade" id="modalEditPPDB<?= $item['id'] ?>" tabindex="-1" aria-labelledby="modalEditPPDBLabel<?= $item['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalEditPPDBLabel<?= $item['id'] ?>">Edit Informasi PPDB</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?= base_url('admin/ppdb/edit/' . $item['id']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul Informasi</label>
                                        <input type="text" class="form-control" id="judul" name="judul" value="<?= $item['judul'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal Informasi</label>
                                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= $item['tanggal'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="konten" class="form-label">Konten Informasi</label>
                                        <textarea class="form-control summernote" id="konten" name="konten" rows="5" required><?= $item['konten'] ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Upload Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar">
                                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="link" class="form-label">Link Google Form</label>
                                        <input type="url" class="form-control" id="link" name="link" value="<?= $item['link'] ?>" required>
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
        </tbody>
    </table>
</div>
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
                timer: 1500, // Menentukan waktu tutup otomatis (1,5 detik)
                showConfirmButton: false // Menyembunyikan tombol konfirmasi
            });
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: '<?= implode(', ', session()->getFlashdata('errors')); ?>',
                timer: 1500, // Menentukan waktu tutup otomatis (1,5 detik)
                showConfirmButton: false // Menyembunyikan tombol konfirmasi
            });
        <?php endif; ?>
    });
    function hapusPegawai(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus pegawai ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "/admin/pegawai/delete/" + id;
            }
        })
    }
</script>
<?= $this->endSection() ?>
