<?= $this->extend('home/index') ?>

<?= $this->section('content') ?>
<div class="container">
    <!-- Judul Halaman -->
    <div class="text-center my-5">
        <h2 class="mt-3 display-4">Profil SMP Muhammadiyah 2 Kartasura</h2>
        <p class="lead text-muted">Sekolahnya Umat Membangun Peradaban</p>
        <hr class="w-25 mx-auto" style="border-top: 3px solid #4caf50;">
    </div>

    <!-- Tentang Sekolah -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-6">
            <img src="<?= base_url('images/sekolah/fotosekolah.jpg') ?>" alt="Foto SMP Muhammadiyah 2 Kartasura" class="img-fluid rounded shadow-lg" style="transition: transform 0.3s; max-height: 400px;">
        </div>
        <div class="col-md-6">
            <h3 class="mt-3">Sejarah Sekolah</h3>
            <p>SMP Muhammadiyah 2 Kartasura berdiri pada tahun [tahun berdiri], dan sejak saat itu telah mengalami banyak perkembangan. Dengan dukungan tenaga pengajar yang profesional dan fasilitas yang memadai, sekolah ini terus berkembang dan menjadi salah satu sekolah unggulan di daerah Kartasura.</p>
        </div>
    </div>

    <!-- 7 Strategic Program -->
    <div class="bg-light p-5 rounded shadow-lg mb-5">
        <h3 class="text-center text-success">7 Strategic Program</h3>
        <div class="row justify-content-center mt-4">
            <?php
            $programs = [
                ["icon" => "fas fa-quran", "color" => "text-primary", "title" => "Islamic Comprehensive Guidance"],
                ["icon" => "fas fa-user-shield", "color" => "text-success", "title" => "Leadership dengan Pendekatan Kepanduan"],
                ["icon" => "fas fa-briefcase", "color" => "text-warning", "title" => "Entrepreneurship dengan Pengembangan Vokasi Siswa"],
                ["icon" => "fas fa-language", "color" => "text-info", "title" => "Penguatan 3 Bahasa Berbasis Terapan"],
                ["icon" => "fas fa-palette", "color" => "text-danger", "title" => "Penguatan Seni dan Budaya Berbasis Terapan"],
                ["icon" => "fas fa-laptop", "color" => "text-secondary", "title" => "Hybrid Class Berbasis ICT"],
                ["icon" => "fas fa-hands-helping", "color" => "text-dark", "title" => "Penguatan Akhlakul Karimah Berbasis Pengabdian"]
            ];
            ?>
            <?php foreach ($programs as $program): ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-3" style="transition: transform 0.3s;">
                        <div class="card-body">
                            <i class="<?= $program['icon'] ?> fa-2x mb-3 <?= $program['color'] ?>"></i>
                            <h5 class="card-title"><?= $program['title'] ?></h5>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Visi dan Misi -->
    <div class="bg-primary text-white p-5 rounded shadow-lg mb-5">
        <h3 class="text-center">Visi dan Misi</h3>
        <p class="mt-3 text-center"><strong>Visi:</strong> Mewujudkan cendekiawan muslim yang beradab, berjiwa wirausaha, peduli terhadap lingkungan, pembelajar, dan berwawasan internasional untuk mengembangkan diri dan keluarganya dalam rangka membangun umat dan bangsa.</p>

        <p class="mt-3"><strong>Misi:</strong></p>
        <ul class="list-unstyled">
            <li>1. Mewujudkan sistem pendidikan yang bertumpu pada Iman dan Taqwa (IMTAQ) serta Ilmu Pengetahuan, Teknologi, dan Seni (IPTEKS).</li>
            <li>2. Menyelenggarakan pendidikan berwawasan internasional dengan tetap menjunjung tinggi kearifan lokal, mengimplementasikan adab dan beradaptasi dengan teknologi informasi.</li>
            <li>3. Menghasilkan lulusan berkualitas tinggi, berakhlaqul karimah, sehat jasmani dan rohani, berjiwa wirausaha, pelestari lingkungan hidup serta mampu mengintegrasikan pengetahuan dan nilai-nilai adab dalam kehidupan sehari-hari.</li>
            <li>4. Mewujudkan sekolah unggulan yang menjadi rujukan dalam kualitas lulusan dan kualitas metode pembelajaran.</li>
            <li>5. Menyebarluaskan pendidikan yang dijiwai nilai-nilai Islam melalui teknologi, pendidik, dan tenaga kependidikan yang berkualitas.</li>
        </ul>
    </div>

    <!-- Tenaga Pendidik -->
    <div class="p-4 rounded shadow-lg text-center">
        <h3>Tenaga Pendidik</h3>
        <p>SMP Muhammadiyah 2 Kartasura didukung oleh tenaga pendidik yang berkompeten dan berpengalaman dalam mendidik generasi muda, dengan latar belakang pendidikan yang sesuai dengan bidang masing-masing.</p>
    </div>

</div>
<?= $this->endSection() ?>
