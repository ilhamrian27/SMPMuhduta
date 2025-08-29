<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use CodeIgniter\Controller;

class SiswaController extends Controller
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    // Menampilkan daftar prestasi siswa
    public function index()
    {
        $data['prestasi'] = $this->siswaModel->findAll();

        return view('admin/prestasiSiswa', $data);
    }

    // Menampilkan form tambah prestasi siswa
    

    // Menyimpan data prestasi siswa yang baru
    public function create()
    {
        // Validasi input
        $validation = $this->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'gambar' => [
                'uploaded[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/png]',
            ]
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload gambar
        $gambar = $this->request->getFile('gambar');
        $gambarName = $gambar->getRandomName();
        $gambar->move('uploads/prestasi/siswa', $gambarName);

        // Simpan data ke database
        $this->siswaModel->save([
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar' => $gambarName
        ]);

        return redirect()->to('admin/prestasiSiswa')->with('success', 'Prestasi siswa berhasil ditambahkan.');
    }

    // Menampilkan form edit prestasi siswa
    public function edit($id)
    {
        $data['prestasi'] = $this->siswaModel->find($id);

        return view('admin/editPrestasi', $data);
    }

    // Memperbarui data prestasi siswa
    public function update($id)
{
    // Validasi input
    $validation = $this->validate([
        'nama' => 'required',
        'deskripsi' => 'required',
        'gambar' => [
            'mime_in[gambar,image/jpg,image/jpeg,image/png]',
            'max_size[gambar,2048]',
        ]
    ]);

    if (!$validation) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // Ambil data prestasi lama
    $prestasi = $this->siswaModel->find($id);

    // Cek apakah ada gambar baru yang diupload
    $gambar = $this->request->getFile('gambar');
    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
        // Jika ada gambar baru, upload dan ganti nama file
        $gambarName = $gambar->getRandomName();
        $gambar->move('uploads/prestasi/siswa', $gambarName);

        // Hapus gambar lama jika ada
        if (file_exists('uploads/prestasi/siswa/' . $prestasi['gambar'])) {
            unlink('uploads/prestasi/siswa/' . $prestasi['gambar']);
        }
    } else {
        // Jika tidak ada gambar baru, gunakan gambar lama
        $gambarName = $prestasi['gambar'];
    }

    // Update data di database
    $this->siswaModel->update($id, [
        'nama' => $this->request->getPost('nama'),
        'deskripsi' => $this->request->getPost('deskripsi'),
        'gambar' => $gambarName
    ]);

    return redirect()->to('admin/prestasiSiswa')->with('success', 'Prestasi siswa berhasil diperbarui.');
}


    // Menghapus prestasi siswa
    public function delete($id)
    {
        // Hapus data dari database
        $prestasi = $this->siswaModel->find($id);
        $this->siswaModel->delete($id);

        // Hapus gambar dari server
        if (file_exists('uploads/prestasi/siswa/' . $prestasi['gambar'])) {
            unlink('uploads/prestasi/siswa/' . $prestasi['gambar']);
        }

        return redirect()->to('admin/prestasiSiswa')->with('success', 'Prestasi siswa berhasil dihapus.');
    }
    public function detail($id)
    {
    $prestasiSiswa = $this->siswaModel->find($id);

    // Jika berita tidak ditemukan, tampilkan error 404
    if (!$prestasiSiswa) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Kirim data berita ke view detailNews
    $data['prestasiSiswa'] = $prestasiSiswa;
    return view('home/detailPrestasiSiswa', $data);
}
}
