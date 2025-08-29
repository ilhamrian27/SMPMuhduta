<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('css/style.css'); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-wrap: nowrap;
            margin: 0;
            /* Menghilangkan margin agar tidak ada space yang tidak diinginkan */
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            /* Menetapkan tinggi sidebar 100% dari viewport */
            background-color: #28a745;
            color: white;
            transition: left 0.3s ease, top 0.3s ease;
            z-index: 1000;
            display: flex;
            /* Menggunakan flexbox untuk konten */
            flex-direction: column;
            /* Mengatur konten dalam kolom */
        }

        /* Media query untuk tampilan desktop */
        @media (min-width: 769px) {
            .sidebar {
                position: relative;
                top: 0;
                left: 0;
            }

            .btn-toggle {
                display: none;
            }
        }

        /* Media query untuk tampilan mobile */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
                /* Menyembunyikan sidebar di tampilan mobile */
            }

            .btn-toggle {
                position: absolute;
                top: 15px;
                right: 15px;
                z-index: 1001;
                background-color: transparent;
                border: none;
            }

            .dropdown-menu {
                background-color: #343a40;
                border-radius: 0.25rem;
                box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
                position: absolute;
                top: 50px;
                right: 15px;
                display: none;
                opacity: 0;
                transform: translateY(-10px);
                transition: opacity 0.3s ease, transform 0.3s ease;
            }

            .dropdown-menu.show {
                display: block;
                opacity: 1;
                transform: translateY(0);
            }

            .dropdown-item {
                color: white;
            }

            .dropdown-item:hover {
                background-color: #495057;
            }

            .dropdown-divider {
                border-color: rgba(255, 255, 255, 0.1);
            }
        }

        .sidebar .nav-link {
            color: white;
        }

        

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            font-weight: bold;
        }

        .content {
            flex-grow: 1;
            padding: 20px;
        }

        .toggle-icon {
            font-size: 1.5rem;
            color: black;
        }

        .sidebar .nav-item {
            margin-bottom: 15px;
        }
        .sidebar {
            box-sizing: border-box;
        }

    </style>
    <title>SMP MUHDUTA</title>
</head>

<body>

    <!-- Tombol Toggle untuk mobile -->
    <button class="btn btn-toggle d-md-none" id="sidebarToggle">
        <i class="fas fa-bars toggle-icon"></i>
    </button>

    <!-- Sidebar untuk desktop -->
    <div class="sidebar" id="sidebar" style="background: linear-gradient(to bottom, #07a967ff, #0e9577ff); padding: 15px;">
        <a href="<?= site_url('home'); ?>" class="d-flex align-items-center mb-3 text-decoration-none">
            <img src="<?= base_url('images/logo.png'); ?>" alt="SMP MUHDUTA" width="250" height="60" class="mt-2 me-2">

        </a>

        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="<?= site_url('admin/home'); ?>" class="nav-link <?= ($activePage == 'home') ? 'active' : ''; ?>">
                    <i class="fas fa-home me-2"></i>
                    Home
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/berita'); ?>" class="nav-link <?= ($activePage == 'berita') ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper me-2"></i>
                    Berita
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/kegiatan'); ?>" class="nav-link <?= ($activePage == 'kegiatan') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Kegiatan
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/ppdbAdmin'); ?>" class="nav-link <?= ($activePage == 'ppdbAdmin') ? 'active' : ''; ?>">
                    <i class="fas fa-user-graduate me-2"></i>
                    PPDB
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/prestasiSiswa'); ?>" class="nav-link <?= ($activePage == 'prestasiSiswa') ? 'active' : ''; ?>">
                    <i class="fas fa-trophy me-2"></i>
                    Prestasi Siswa
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/prestasiGuru'); ?>" class="nav-link <?= ($activePage == 'prestasiGuru') ? 'active' : ''; ?>">
                    <i class="fas fa-chalkboard-teacher me-2"></i>
                    Prestasi Guru
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/pegawai'); ?>" class="nav-link <?= ($activePage == 'pegawai') ? 'active' : ''; ?>">
                    <i class="fas fa-users me-2"></i>
                    Pegawai
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= site_url('admin/visiMisi'); ?>" class="nav-link <?= ($activePage == 'visiMisi') ? 'active' : ''; ?>">
                    <i class="fas fa-bullseye me-2"></i>
                    Visi Misi
                </a>
            </li>
        </ul>
        <hr>
        <ul>
            <li class="nav-item">
                <a href="<?= site_url('logout'); ?>" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Dropdown menu untuk mobile -->
    <div class="dropdown-menu dropdown-menu-dark text-small shadow" id="mobileMenu">
        <li><a class="dropdown-item" href="<?= site_url('admin/home'); ?>">Home</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/berita'); ?>">Berita</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/kegiatan'); ?>">Kegiatan</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/ppdbAdmin'); ?>">PPDB</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/prestasiSiswa'); ?>">Prestasi Siswa</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/prestasiGuru'); ?>">Prestasi Guru</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/pegawai'); ?>">Pegawai</a></li>
        <li><a class="dropdown-item" href="<?= site_url('admin/visiMisi'); ?>">Visi Misi</a></li>
        <li>
            <hr class="dropdown-divider">
        </li>
        <li><a class="dropdown-item" href="<?= site_url('logout'); ?>">Sign out</a></li>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleButton = document.getElementById('sidebarToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        toggleButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('show'); // Toggle dropdown untuk mobile
        });
    </script>
</body>

</html>