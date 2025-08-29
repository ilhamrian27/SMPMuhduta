<?php

namespace App\Controllers;

use App\Models\PpdbModel;
use CodeIgniter\Controller;

class PpdbController extends Controller
{
    protected $ppdbModel;

    public function __construct()
    {
        $this->ppdbModel = new PpdbModel();
        session();
    }

    // Menampilkan daftar PPDB
    public function index()
    {
        $data['ppdb'] = $this->ppdbModel->findAll();
        $data['session'] = session(); // Mengirim session ke view
        return view('admin/ppdb', $data);
    }

    // Tambah data PPDB
    public function create()
    {
        $data = [
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'konten' => $this->request->getPost('konten'),
            'gambar' => $this->uploadGambar(),
            'link' => $this->request->getPost('link')
        ];

        $this->ppdbModel->insert($data);
        
        // Flashdata untuk SweetAlert
        session()->setFlashdata('success', 'Data PPDB berhasil ditambahkan!');
        return redirect()->to('/admin/ppdbAdmin');
    }

    // Edit data PPDB
    public function edit($id)
    {
        $oldData = $this->ppdbModel->find($id);
        
        $data = [
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'konten' => $this->request->getPost('konten'),
            'link' => $this->request->getPost('link')
        ];

        // Cek jika ada gambar baru yang diupload
        $gambarBaru = $this->uploadGambar();
        if ($gambarBaru) {
            // Hapus gambar lama jika ada
            if ($oldData['gambar']) {
                $this->hapusGambar($oldData['gambar']);
            }
            $data['gambar'] = $gambarBaru;
        }

        $this->ppdbModel->update($id, $data);
        
        // Flashdata untuk SweetAlert
        session()->setFlashdata('success', 'Data PPDB berhasil diperbarui!');
        return redirect()->to('/admin/ppdbAdmin');
    }

    // Hapus data PPDB
    public function delete($id)
    {
        $ppdb = $this->ppdbModel->find($id);
        if ($ppdb && $ppdb['gambar']) {
            $this->hapusGambar($ppdb['gambar']);
        }
        
        $this->ppdbModel->delete($id);
        
        // Flashdata untuk SweetAlert
        session()->setFlashdata('success', 'Data PPDB berhasil dihapus!');
        return redirect()->to('/admin/ppdbAdmin');
    }

    // Fungsi untuk upload gambar
    private function uploadGambar()
    {
        $gambar = $this->request->getFile('gambar');
        if ($gambar && $gambar->isValid()) {
            $newName = $gambar->getRandomName();
            $gambar->move('uploads/ppdb/', $newName);
            return $newName;
        }
        return null;
    }

    // Fungsi untuk menghapus gambar
    private function hapusGambar($gambar)
    {
        $path = 'uploads/ppdb/' . $gambar;
        if (file_exists($path)) {
            unlink($path); // Hapus file gambar
        }
    }
}
