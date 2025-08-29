<?php

namespace App\Controllers;

use App\Models\GuruModel;
use CodeIgniter\Controller;

class GuruController extends Controller
{
    protected $guruModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
    }

    // Menampilkan daftar prestasi guru
    public function index()
    {
        $data['prestasiGuru'] = $this->guruModel->findAll();
        return view('admin/prestasiGuru', $data); // Menampilkan view prestasi guru
    }

    // Menambah data prestasi baru
    public function create()
    {
        // Validasi inputan
        if (!$this->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'gambar' => [
                'uploaded[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'max_size[gambar,2048]', // Maksimal 2MB
            ],
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Upload gambar
        $gambar = $this->request->getFile('gambar');
        $gambarName = $gambar->getRandomName(); // Generate nama file acak
        $gambar->move('uploads/prestasi/guru/', $gambarName); // Simpan gambar

        // Simpan data ke database
        $this->guruModel->save([
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            
            'gambar' => $gambarName,
        ]);

        return redirect()->to('admin/prestasiGuru')->with('success', 'Prestasi siswa berhasil ditambahkan.');
    }

    // Menampilkan data prestasi untuk diedit
    public function edit($id)
    {
        $data['prestasi'] = $this->guruModel->find($id);

        if (!$data['prestasi']) {
            return redirect()->to(base_url('guru'))->with('error', 'Prestasi guru tidak ditemukan.');
        }

        return view('admin/edit_prestasi_guru', $data);
    }

    // Memperbarui data prestasi guru
    public function update($id)
{
    // Validasi inputan
    if (!$this->validate([
        'nama' => 'required',
        'deskripsi' => 'required',
        'gambar' => [
            'is_image[gambar]',
            'mime_in[gambar,image/jpg,image/jpeg,image/png]',
            'max_size[gambar,2048]', // Maksimal 2MB
        ],
    ])) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // Cek apakah ada gambar baru di-upload
    $gambar = $this->request->getFile('gambar');
    if ($gambar && $gambar->isValid()) {
        $prestasiLama = $this->guruModel->find($id);

        // Hapus gambar lama jika ada
        if ($prestasiLama['gambar']) {
            $pathGambarLama = 'uploads/prestasi/guru/' . $prestasiLama['gambar'];
            if (file_exists($pathGambarLama)) {
                unlink($pathGambarLama); // Hapus file gambar lama
            }
        }

        // Simpan gambar baru
        $gambarName = $gambar->getRandomName();
        $gambar->move('uploads/prestasi/guru/', $gambarName);

        // Simpan perubahan data dengan gambar baru
        $this->guruModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar' => $gambarName,
        ]);
    } else {
        // Jika tidak ada gambar baru, tetap simpan data yang lain
        $this->guruModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ]);
    }

    return redirect()->to('admin/prestasiGuru')->with('success', 'Prestasi guru berhasil diperbarui.');
}


    // Menghapus data prestasi guru
    // Menghapus data prestasi guru
    public function delete($id)
{
    $prestasi = $this->guruModel->find($id);
    
    if (!$prestasi) {
        return redirect()->to('admin/prestasiGuru')->with('error', 'Prestasi guru tidak ditemukan.');
    }

    // Hapus gambar jika ada
    if ($prestasi['gambar']) {
        $pathGambar = 'uploads/prestasi/guru/' . $prestasi['gambar'];
        if (file_exists($pathGambar)) {
            unlink($pathGambar); // Hapus file gambar
        }
    }

    // Hapus data dari database
    $this->guruModel->delete($id);

    return redirect()->to('admin/prestasiGuru')->with('success', 'Prestasi guru berhasil dihapus.');
}

    public function detail($id)
    {
    $prestasiGuru = $this->guruModel->find($id);

    // Jika berita tidak ditemukan, tampilkan error 404
    if (!$prestasiGuru) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Kirim data berita ke view detailNews
    $data['prestasiGuru'] = $prestasiGuru;
    return view('home/detailPrestasiGuru', $data);
}
}
