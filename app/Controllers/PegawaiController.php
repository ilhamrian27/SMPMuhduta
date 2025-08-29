<?php

namespace App\Controllers;

use App\Models\PegawaiModel;
use CodeIgniter\Controller;

class PegawaiController extends Controller
{
    protected $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index()
    {
        $data['pegawai'] = $this->pegawaiModel->findAll();
        return view('admin/pegawai', $data);
    }

    public function create()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = date('Ymd') . '_' . $fileFoto->getName();
        $fileFoto->move('uploads/pegawai/', $namaFoto);

        $this->pegawaiModel->save([
            'nama' => $this->request->getPost('nama'),
            'jabatan' => $this->request->getPost('jabatan'),
            'foto' => $namaFoto
        ]);

        return redirect()->to('/admin/pegawai')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        return view('admin/edit_pegawai', ['pegawai' => $pegawai]);
    }

    public function update($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $pegawai['foto'];

        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Hapus foto lama jika ada
            if ($pegawai['foto'] && file_exists('uploads/pegawai/' . $pegawai['foto'])) {
                unlink('uploads/pegawai/' . $pegawai['foto']);
            }

            // Simpan foto baru dengan format tanggal_namaasli
            $namaFoto = date('Ymd') . '_' . $fileFoto->getName();
            $fileFoto->move('uploads/pegawai/', $namaFoto);
        }

        $this->pegawaiModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'jabatan' => $this->request->getPost('jabatan'),
            'foto' => $namaFoto
        ]);

        return redirect()->to('/admin/pegawai')->with('success', 'Pegawai berhasil diperbarui!');
    }

    public function delete($id)
    {
        $pegawai = $this->pegawaiModel->find($id);

        if ($pegawai) {
            // Hapus foto jika ada
            if ($pegawai['foto'] && file_exists('uploads/pegawai/' . $pegawai['foto'])) {
                unlink('uploads/pegawai/' . $pegawai['foto']);
            }

            $this->pegawaiModel->delete($id);
        }

        return redirect()->to('/admin/pegawai')->with('success', 'Pegawai berhasil dihapus!');
    }
}
