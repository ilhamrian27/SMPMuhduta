<?php

namespace App\Controllers;

use App\Models\KegiatanModel;

class KegiatanController extends BaseController
{
    protected $kegiatanModel;

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
    }

    public function index()
    {
        $data['kegiatan'] = $this->kegiatanModel->findAll();
        return view('admin/kegiatan', $data);
    }

    public function save()
    {
        if (!$this->validate([
            'judul'   => 'required',
            'tanggal' => 'required',
            'konten'  => 'required',
            'gambar'  => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gambar = $this->request->getFile('gambar');
        $namaGambar = date('Ymd') . '_' . $gambar->getName(); // Format tanggal_namaasli.ext
        $gambar->move('uploads/kegiatan', $namaGambar);

        $this->kegiatanModel->save([
            'judul'   => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'konten'  => $this->request->getPost('konten'),
            'gambar'  => $namaGambar,
        ]);

        return redirect()->to('admin/kegiatan')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data['kegiatan'] = $this->kegiatanModel->find($id);
        if (empty($data['kegiatan'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data kegiatan tidak ditemukan.');
        }
        return view('admin/edit_kegiatan', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'judul'   => 'required',
            'tanggal' => 'required',
            'konten'  => 'required',
            'gambar'  => 'is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->to('admin/kegiatan')->with('error', 'Kegiatan tidak ditemukan!');
        }

        $gambar = $this->request->getFile('gambar');
        $namaGambar = $kegiatan['gambar']; // Gunakan nama gambar lama secara default

        // Cek apakah ada gambar baru
        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $namaGambar = date('Ymd') . '_' . $gambar->getName(); // Format tanggal_namaasli.ext
            $gambar->move('uploads/kegiatan', $namaGambar);

            // Hapus gambar lama jika ada
            if ($kegiatan['gambar'] && file_exists('uploads/kegiatan/' . $kegiatan['gambar'])) {
                unlink('uploads/kegiatan/' . $kegiatan['gambar']);
            }
        }

        $this->kegiatanModel->update($id, [
            'judul'   => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'konten'  => $this->request->getPost('konten'),
            'gambar'  => $namaGambar,
        ]);

        return redirect()->to('admin/kegiatan')->with('success', 'Kegiatan berhasil diupdate!');
    }

    public function delete($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if ($kegiatan) {
            // Hapus gambar sebelum menghapus data
            if ($kegiatan['gambar'] && file_exists('uploads/kegiatan/' . $kegiatan['gambar'])) {
                unlink('uploads/kegiatan/' . $kegiatan['gambar']);
            }

            $this->kegiatanModel->delete($id);
            return redirect()->to('admin/kegiatan')->with('success', 'Kegiatan berhasil dihapus!');
        } else {
            return redirect()->to('admin/kegiatan')->with('error', 'Kegiatan tidak ditemukan!');
        }
    }

    public function detail($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kegiatan dengan ID $id tidak ditemukan");
        }

        $kegiatanLain = $this->kegiatanModel
            ->where('id !=', $id)
            ->orderBy('tanggal', 'DESC')
            ->findAll(5);

        return view('home/detailActivities', [
            'kegiatan' => $kegiatan,
            'kegiatan_lain' => $kegiatanLain
        ]);
    }
}
