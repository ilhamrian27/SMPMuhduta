<?php

namespace App\Controllers;
use App\Models\KegiatanModel;
use App\Models\VisiMisiModel; // Import VisiMisiModel
use App\Models\PegawaiModel;
use App\Models\beritaModel;
use App\Models\PpdbModel;
use App\Models\SiswaModel;
use App\Models\guruModel;

class Home extends BaseController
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
        $this->pegawaiModel = new PegawaiModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->visiMisiModel = new VisiMisiModel();
        $this->beritaModel = new BeritaModel();
        $this->ppdbModel = new PpdbModel();
        $this->siswaModel = new SiswaModel();
        $this->guruModel = new guruModel();
    }

    public function visi()
    {
        // Ambil data visi dan misi dari database
        $keyword = $this->request->getVar('keyword');
        $visiMisi = $this->visiMisiModel->first();

        // Cek apakah data ditemukan
        if (!$visiMisi) {
            return redirect()->back()->with('error', 'Data Visi dan Misi tidak ditemukan.');
        }

        $data = [
            'showBerita' => false,
            'visi_misi' => $visiMisi, // Kirim data visi misi ke view
            'activePage' => 'visi'
        ];

        return view('home/visi', $data);
    }

    public function home()
{
    // Mengambil 5 kegiatan terbaru
    $data['kegiatan'] = $this->kegiatanModel->orderBy('created_at', 'DESC')->findAll(4);

    return view('home/homepage.html', $data);
}

    public function ekstrakulikuler()
    {

        return view('home/ekstrakulikuler');
    }
    public function news()
{
    $keyword = $this->request->getVar('keyword');
    $perPage = 6; // Jumlah berita per halaman
    $page = $this->request->getVar('page') ?? 1; // Ambil nomor halaman dari URL, default ke 1

    // Melakukan pencarian jika ada kata kunci
    if ($keyword) {
        $searchResults = $this->beritaModel->groupStart()
            ->like('judul', $keyword)
            ->orLike('konten', $keyword)
            ->groupEnd()
            ->orderBy('created_at', 'DESC') // Urutkan berdasarkan tanggal terbaru
            ->paginate($perPage, 'default', $page); // Gunakan paginate
    } else {
        $searchResults = $this->beritaModel->orderBy('created_at', 'DESC')->paginate($perPage, 'default', $page); // Ambil semua data berita terbaru
    }

    $data = [
        'berita' => $searchResults,
        'pager' => $this->beritaModel->pager, // Simpan pager untuk tampilan
        'activePage' => 'news',
    ];

    return view('home/news', $data); // Kirim data ke view
}






public function activities()
{
    $data['kegiatan'] = $this->kegiatanModel->orderBy('created_at', 'DESC')->paginate(6);
    $data['pager'] = $this->kegiatanModel->pager;

    $data['showBerita'] = false;
    $data['activePage'] = 'activities';

    return view('home/activities', $data); 
}




    public function ppdb()
    {
        $data['ppdb'] = $this->ppdbModel->findAll();
        $data['activePage'] = 'ppdb';
        return view('home/ppdb', $data);
    }


    public function guru()
    {
        // Ambil semua pegawai dari model
        $pegawai = $this->pegawaiModel->findAll();

        // Pisahkan data Kepala Sekolah, Wakil Kepala Sekolah, dan guru lainnya
        $kepalaSekolah = null;
        $wakilKepalaSekolah = null;
        $guruLain = [];

        foreach ($pegawai as $item) {
            if (strtolower($item['jabatan']) == 'kepala sekolah') {
                $kepalaSekolah = $item;
            } elseif (strtolower($item['jabatan']) == 'wakil kepala sekolah') {
                $wakilKepalaSekolah = $item;
            } else {
                $guruLain[] = $item;
            }
        }

        // Siapkan data untuk dikirim ke view
        $data['kepalaSekolah'] = $kepalaSekolah;
        $data['wakilKepalaSekolah'] = $wakilKepalaSekolah;
        $data['guruLain'] = $guruLain;
        $data['activePage'] = 'guru';

        return view('home/guru', $data);
    }


    public function about()
    {
        $data = [
            'showBerita' => false,
            // Data lain untuk view guru
        ];
        $data['activePage'] = 'about';
        return view('home/about', $data);
    }

    public function contact()
    {
        $data = [
            'showBerita' => false,
            // Data lain untuk view guru
        ];
        $data['activePage'] = 'contact';
        return view('home/contact', $data);
    }
    public function prestasiSiswa()
    {
        $data['prestasiSiswa'] = $this->siswaModel->findAll();
        $data['showBerita'] = false;
        $data['activePage'] = 'contact';
        return view('home/prestasiSiswa', $data);
    }


    public function prestasiGuru()
    {
        $data['prestasiGuru'] = $this->guruModel->findAll();
        $data['showBerita'] = false;
        $data['activePage'] = 'contact';

        return view('home/prestasiPengajar', $data);
    }
    
   
    public function search()
{
    $keyword = $this->request->getVar('keyword');
    
    // Set jumlah data per halaman
    $perPage = 6;

    // Jika keyword mengandung kata "ppdb"
    if (stripos($keyword, 'ppdb') !== false) {
        // Melakukan pencarian di model PPDB
        $ppdb = $this->ppdbModel->groupStart()
            ->like('judul', $keyword)
            ->orLike('konten', $keyword)
            ->groupEnd()
            ->findAll();

        // Siapkan data untuk dikirim ke view
        $data = [
            'ppdb' => $ppdb,
            'keyword' => $keyword,
            'activePage' => 'search',
        ];

        // Arahkan ke halaman PPDB jika ditemukan
        return view('home/ppdb', $data);
    }

    // Melakukan pencarian di model berita
    $berita = $this->beritaModel->groupStart()
        ->like('judul', $keyword)
        ->orLike('konten', $keyword)
        ->groupEnd()
        ->findAll();

    // Melakukan pencarian di model kegiatan
    $kegiatan = $this->kegiatanModel->groupStart()
        ->like('judul', $keyword)
        ->orLike('konten', $keyword)
        ->groupEnd()
        ->paginate($perPage); // Gunakan paginate di sini

    // Ambil pager untuk kegiatan
    $pager = $this->kegiatanModel->pager;

    // Melakukan pencarian di model PPDB
    $ppdb = $this->ppdbModel->groupStart()
        ->like('judul', $keyword)
        ->orLike('konten', $keyword)
        ->groupEnd()
        ->findAll();
    
    $visiMisi = $this->visiMisiModel->groupStart()
        ->like('visi', $keyword)
        ->orLike('misi', $keyword)
        ->groupEnd()
        ->findAll();

    // Siapkan data untuk dikirim ke view
    $data = [
        'berita' => $berita,
        'kegiatan' => $kegiatan,
        'ppdb' => $ppdb,
        'keyword' => $keyword,
        'visi_misi' => $visiMisi,
        'pager' => $pager, // Pastikan pager juga dipassing ke view
        'activePage' => 'search',
    ];
    if (!empty($berita)) {
        return view('home/news', $data);
    }
    if (!empty($kegiatan)) {
        return view('home/activities', $data);
    }
    if (!empty($ppdb)) {
        return view('home/ppdb', $data);
    }
    if (!empty($visiMisi)) {
        return view('home/visi', $data);
    }
    
    return redirect()->to('/home')->with('error', 'Silahkan Cari dengan kata kunci lainnya');
}




}
