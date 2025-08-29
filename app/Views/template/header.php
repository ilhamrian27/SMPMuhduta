<style>
    .sticky-navbar {
        position: -webkit-sticky;
        /* Safari */
        position: sticky;
        top: 0;
        z-index: 1020;
        /* agar navbar selalu berada di atas elemen lainnya */
    }

    /* Hover untuk link */
    a {
        color: #007bff;
        /* Warna teks tautan */
        text-decoration: none;
        transition: color 0.3s ease;
    }

    a:hover {
        color: #0056b3;
        /* Warna saat hover */
        text-decoration: underline;
    }

    .navbar {
        border: none !important;
        box-shadow: none !important;
    }

    .btn-outline-light {
        color: white;
        border-color: white;
    }

    /* Logo */
    .navbar-brand {
        font-size: 24px;
        /* Ukuran font */
        color: green;
        /* Warna hijau */
        font-weight: bold;
        /* Tebal */
    }

    /* Tombol dengan hover */
    .btn-primary {
        background-color: #007bff;
        border: none;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }

    /* Animasi untuk ikon media sosial */
    .btn-icon {
        background-color: #343a40;
        color: white;
        border-radius: 50%;
        padding: 10px;
        width: 40px;
        /* Atur lebar tombol */
        height: 40px;
        /* Atur tinggi tombol */
        display: inline-flex;
        /* Agar konten di dalam tombol fleksibel */
        align-items: center;
        /* Ikon ditengah vertikal */
        justify-content: center;
        /* Ikon ditengah horizontal */
        font-size: 18px;
        /* Atur ukuran ikon */
        transition: background-color 0.3s, transform 0.3s;
    }

    .btn-icon:hover {
        background-color: #007bff;
        transform: scale(1.1);
    }

    /* Card dengan animasi hover */
    .card {
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    /* Responsivitas */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }

        .card img {
            height: 200px;
            object-fit: cover;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark border sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('home'); ?>"><img src="<?= base_url('images/logo.png'); ?>"
                height="60" alt="NaevaScool" /></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
                class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-light active" aria-current="page"
                        href="<?= site_url('home'); ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="<?= site_url('ppdb'); ?>">PPDB</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link  text-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Tentang Kami</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('about'); ?>">Profil Sekolah</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('guru'); ?>">Tenaga Pendidik</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('visi'); ?>">Visi Misi</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('ekstrakulikuler'); ?>">Ekstrakurikuler</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link  text-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Blog</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= site_url('activities'); ?>">Kegiatan Sekolah</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('news'); ?>">Berita</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('prestasiSiswa'); ?>">Prestasi Anak</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('prestasiGuru'); ?>">Prestasi Guru</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link text-light" href="<?= site_url('contact'); ?>">Kontak
                        Kami</a></li>
            </ul>



            <form action="<?= base_url('Home/search') ?>" method="get" class="d-flex">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-secondary" type="submit">
                    <i class="fa-solid fa-magnifying-glass text-white"></i>
                </button>
            </form>



        </div>
    </div>
</nav>