<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use CodeIgniter\Controller;

class BeritaController extends Controller
{
    protected $beritaModel;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
    }

    // Read: Tampilkan daftar berita
    public function index()
    {
        $data['berita'] = $this->beritaModel->findAll();

        // Debug: Cek apakah data berita ada
        if (empty($data['berita'])) {
            log_message('debug', 'Tidak ada data berita ditemukan.');
        } else {
            log_message('debug', 'Data Berita: ' . print_r($data['berita'], true));
        }

        return view('admin/berita', $data);
    }

    // Tambah Berita
    public function create()
    {
        // Validasi file dan input lainnya
        if ($this->validate([
            'judul' => 'required',
            'konten' => 'required',
            'gambar' => [
                'uploaded[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'max_size[gambar,2048]',
            ],
        ])) {
            // Mengambil file gambar yang diunggah
            $file = $this->request->getFile('gambar');
            $fileName = $file->getRandomName();
            
            // Pindahkan file ke direktori uploads/berita
            $file->move('uploads/berita', $fileName);

            // Simpan data berita ke database
            $data = [
                'judul' => $this->request->getPost('judul'),
                'konten' => $this->request->getPost('konten'),
                'gambar' => $fileName,
            ];
            $this->beritaModel->save($data);

            // Set flashdata untuk sukses
            return redirect()->to('admin/berita')->with('success', 'Berita berhasil ditambahkan.');
        } else {
            // Jika validasi gagal, kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    }

    // Edit Berita
    public function update($id)
    {
        $existingBerita = $this->beritaModel->find($id);
        
        if ($this->validate([
            'judul' => 'required|max_length[255]',
            'konten' => 'required',
            'gambar' => 'if_exist|is_image[gambar]|max_size[gambar,2048]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
        ])) {
            // Menghapus gambar lama jika ada gambar baru yang diupload
            $gambar = $this->uploadGambar($existingBerita['gambar']);
            
            // Jika ada gambar baru, hapus gambar lama
            if ($gambar !== $existingBerita['gambar']) {
                if (file_exists('uploads/berita/' . $existingBerita['gambar'])) {
                    unlink('uploads/berita/' . $existingBerita['gambar']);
                }
            }

            $this->beritaModel->update($id, [
                'judul' => $this->request->getPost('judul'),
                'konten' => $this->request->getPost('konten'),
                'gambar' => $gambar,
            ]);

            // Set flashdata untuk sukses
            return redirect()->to('admin/berita')->with('success', 'Berita berhasil diperbarui.');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    }

    // Hapus Berita
    public function delete($id)
    {
        $existingBerita = $this->beritaModel->find($id);
        
        // Hapus gambar dari file system
        if ($existingBerita && file_exists('uploads/berita/' . $existingBerita['gambar'])) {
            unlink('uploads/berita/' . $existingBerita['gambar']);
        }

        $this->beritaModel->delete($id);
        
        // Set flashdata untuk sukses
        return redirect()->to('admin/berita')->with('success', 'Berita berhasil dihapus.');
    }

    // Fungsi upload gambar
    private function uploadGambar($oldGambar = null)
    {
        $gambar = $this->request->getFile('gambar');
        if ($gambar->isValid() && !$gambar->hasMoved()) {
            $newName = $gambar->getRandomName();
            $gambar->move('uploads/berita', $newName);
            return $newName;
        }

        return $oldGambar;
    }
    public function detail($id)
{
    // Ambil data berita berdasarkan ID
    $berita = $this->beritaModel->find($id);

    // Jika berita tidak ditemukan, tampilkan error 404
    if (!$berita) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException("Berita dengan ID $id tidak ditemukan");
    }

    // Ambil berita lain untuk sidebar
    $beritaLain = $this->beritaModel
        ->where('id !=', $id)
        ->orderBy('created_at', 'DESC')
        ->findAll(5);

    // Kirim data berita ke view
    return view('home/detailNews', [
        'berita' => $berita,
        'berita_lain' => $beritaLain
    ]);
}

}
