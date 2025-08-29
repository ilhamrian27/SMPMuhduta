<?php 

namespace App\Controllers;
use App\Models\KegiatanModel;
use App\Models\VisiMisiModel; // Import VisiMisiModel
use App\Models\PegawaiModel;
use App\Models\beritaModel;
use App\Models\PpdbModel;
use App\Models\SiswaModel;
use App\Models\guruModel;

class Admin extends BaseController
{
    protected $kegiatanModel;
    protected $visiMisiModel; // Deklarasi model visi misi
    protected $pegawaiModel;
    protected $beritaModel;
    protected $ppdbModel;
    protected $siswaModel;
    protected $guruModel;

    public function __construct()
    {
        // Inisialisasi model kegiatan dan visi misi
        $this->pegawaiModel = new PegawaiModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->visiMisiModel = new VisiMisiModel();
        $this->beritaModel = new BeritaModel(); 
        $this->ppdbModel = new PpdbModel();// Inisialisasi model visi misi
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new guruModel();
    }
    
    public function home()
{
    $data['activePage'] = 'home';

    // Mengambil data jumlah total untuk masing-masing entitas
    $data['totalPrestasiSiswa'] = $this->siswaModel->countAllResults(); // Jumlah total prestasi siswa
    $data['totalBerita'] = $this->beritaModel->countAllResults(); // Jumlah total berita
    $data['totalKegiatan'] = $this->kegiatanModel->countAllResults(); // Jumlah total kegiatan
    $data['totalPrestasiGuru'] = $this->guruModel->countAllResults(); // Jumlah total prestasi guru

    // Mengambil berita dan kegiatan terbaru
    $aktivitasTerbaru = $this->getAktivitasTerbaru();
    $data = array_merge($data, $aktivitasTerbaru);

    // Mengambil 3 prestasi terbaru siswa dan guru
    $data['prestasiSiswaTerbaru'] = $this->siswaModel->orderBy('created_at', 'DESC')->limit(3)->findAll();
    $data['prestasiGuruTerbaru'] = $this->guruModel->orderBy('created_at', 'DESC')->limit(3)->findAll();

    return view('admin/admin', $data); 
}


    public function getAktivitasTerbaru()
    {
    // Ambil 5 berita terbaru
    $data['beritaTerbaru'] = $this->beritaModel->orderBy('created_at', 'DESC')->limit(3)->findAll();
    
    // Ambil 5 kegiatan terbaru
    $data['kegiatanTerbaru'] = $this->kegiatanModel->orderBy('created_at', 'DESC')->limit(3)->findAll();

    return $data;
}


    public function berita()
    {
        $data['berita'] = $this->beritaModel->paginate(5); // Menampilkan 3 data per halaman
        $data['pager'] = $this->beritaModel->pager;
        $data['activePage'] = 'berita';

        // Debug: Cek apakah data berita ada
        if (empty($data['berita'])) {
            log_message('debug', 'Tidak ada data berita ditemukan.');
        } else {
            log_message('debug', 'Data Berita: ' . print_r($data['berita'], true));
        }

        return view('admin/berita', $data);
    }

    public function kegiatan()
{
    $model = new KegiatanModel();
    $data['kegiatan'] = $model->orderBy('created_at', 'DESC')->paginate(6); // Menampilkan data terbaru terlebih dahulu
    $data['pager'] = $model->pager; // Mendapatkan objek pager
    $data['activePage'] = 'kegiatan';
    
    return view('admin/kegiatan', $data);
}


    public function ppdbAdmin()
    {
        $data['activePage'] = 'ppdbAdmin';
        $data['ppdbAdmin'] = $this->ppdbModel->findAll();
        return view('admin/ppdbAdmin', $data); 
    }

    public function pegawai()
{
    $data['pegawai'] = $this->pegawaiModel->paginate(4); // Menampilkan 3 data per halaman
    $data['pager'] = $this->pegawaiModel->pager; // Mendapatkan objek pager untuk ditampilkan di view
    $data['activePage'] = 'pegawai';
    return view('admin/pegawai', $data); 
}


    public function prestasiSiswa()
    {
        $data['prestasiSiswa'] = $this->siswaModel->findAll();
        $data['activePage'] = 'prestasiSiswa';
        return view('admin/prestasiSiswa', $data); 
    }

    public function prestasiGuru()
    {
        $data['prestasiGuru'] = $this->guruModel->findAll();
        $data['activePage'] = 'prestasiGuru';
        return view('admin/prestasiGuru', $data); 
    }

    public function visiMisi()
    {
        // Ambil semua data visi dan misi
        $data['visi_misi'] = $this->visiMisiModel->findAll();
        $data['activePage'] = 'visiMisi';
        // Kirim data ke view
        return view('admin/visiMisi', $data); 
    }
    
}
