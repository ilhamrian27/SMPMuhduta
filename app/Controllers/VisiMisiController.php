<?php

namespace App\Controllers;

use App\Models\VisiMisiModel;
use CodeIgniter\Controller;

class VisiMisiController extends Controller
{
    protected $visiMisiModel;

    public function __construct()
    {
        $this->visiMisiModel = new VisiMisiModel();
    }

    public function index()
    {
        $data['visi_misi'] = $this->visiMisiModel->findAll();
        return view('admin/visiMisi', $data); 
    }

    public function save()
    {
        if (!$this->validate([
            'visi' => 'required',
            'misi' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Isi semua data dengan benar.');
        }

        $this->visiMisiModel->save([
            'visi' => $this->request->getPost('visi'),
            'misi' => $this->request->getPost('misi')
        ]);

        return redirect()->to('admin/visiMisi')->with('success', 'Visi dan Misi berhasil ditambahkan!');
    }

    public function update($id)
    {
        if (!$this->validate([
            'visi' => 'required',
            'misi' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Isi semua data dengan benar.');
        }

        $this->visiMisiModel->update($id, [
            'visi' => $this->request->getPost('visi'),
            'misi' => $this->request->getPost('misi')
        ]);

        return redirect()->to('admin/visiMisi')->with('success', 'Visi dan Misi berhasil diperbarui!');
    }

    public function delete($id)
{
    if ($this->visiMisiModel->delete($id)) {
        session()->setFlashdata('success', 'Visi dan Misi berhasil dihapus!');
    } else {
        session()->setFlashdata('error', 'Terjadi kesalahan saat menghapus data.');
    }
    return redirect()->back();
}


}
