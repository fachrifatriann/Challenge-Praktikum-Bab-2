<?php
// File: routes/web.php

use Illuminate\Support\Facades\Route;

// =============================================================
// HALAMAN 1: BERANDA (/)
// =============================================================
Route::get('/', function () {
    $fitur = [
        [
            'icon'      => '🐘',
            'judul'     => 'PHP & Laravel',
            'deskripsi' => 'Framework PHP modern untuk membangun aplikasi web yang skalabel dan mudah di-maintain.',
            'level'     => 92,
        ],
        [
            'icon'      => '🎨',
            'judul'     => 'HTML & CSS',
            'deskripsi' => 'Membangun antarmuka web yang responsif dan menarik dengan HTML5 dan CSS3.',
            'level'     => 95,
        ],
        [
            'icon'      => '⚡',
            'judul'     => 'JavaScript',
            'deskripsi' => 'Membuat interaksi dinamis dan logika front-end dengan JavaScript modern.',
            'level'     => 80,
        ],
        [
            'icon'      => '🗄️',
            'judul'     => 'MySQL & Database',
            'deskripsi' => 'Merancang dan mengelola database relasional dengan MySQL dan Eloquent ORM.',
            'level'     => 85,
        ],
        [
            'icon'      => '🐙',
            'judul'     => 'Git & Version Control',
            'deskripsi' => 'Mengelola kode sumber dengan Git dan berkolaborasi menggunakan GitHub.',
            'level'     => 88,
        ],
        [
            'icon'      => '📱',
            'judul'     => 'Bootstrap & UI',
            'deskripsi' => 'Membangun tampilan responsif yang profesional menggunakan Bootstrap 5.',
            'level'     => 90,
        ],
    ];

    $stats = [
        'proyek'      => 35,
        'klien'       => 20,
        'pengalaman'  => 4,
    ];

    return view('pages.home', compact('fitur', 'stats'));
})->name('home');


// =============================================================
// HALAMAN 2: TENTANG (/tentang)
// =============================================================
Route::get('/tentang', function () {
    $profil = [
        'nama'    => 'Fachri Fatrian Nugraha',
        'jabatan' => 'Full Stack Web Developer',
        'lokasi'  => 'Cibiru, Jawa Barat',
        'email'   => 'fachri.fatriann10',
        'telepon' => '+62 899-6845-669',
        'cerita'  => [
            'Halo! Saya Fachri Fatrian Nugraha, seorang Full Stack Web Developer dengan pengalaman lebih dari 4 tahun dalam membangun aplikasi web yang modern dan fungsional. Saya lulus dari Teknik Informatika Universitas Bandung dan sejak saat itu terus mengasah kemampuan di bidang pengembangan web.',
            'Saya sangat passionate dalam dunia teknologi, khususnya framework Laravel untuk back-end dan Bootstrap untuk front-end. Saya percaya bahwa kode yang baik bukan hanya yang berjalan dengan benar, tetapi juga yang mudah dibaca dan di-maintain oleh orang lain.',
            'Di luar coding, saya aktif menulis artikel teknis di blog pribadi, berkontribusi pada proyek open-source, dan sesekali mengisi workshop pemrograman untuk mahasiswa. Saya percaya bahwa berbagi ilmu adalah cara terbaik untuk terus berkembang.',
        ],
    ];

    $skills = [
        ['nama' => 'PHP & Laravel', 'level' => 92],
        ['nama' => 'MySQL & Database Design', 'level' => 85],
        ['nama' => 'HTML5 & CSS3', 'level' => 95],
        ['nama' => 'JavaScript & jQuery', 'level' => 80],
        ['nama' => 'Bootstrap 5', 'level' => 90],
        ['nama' => 'Git & GitHub', 'level' => 88],
        ['nama' => 'REST API Development', 'level' => 78],
        ['nama' => 'Linux & Command Line', 'level' => 72],
    ];

    $pendidikan = [
        [
            'gelar'      => 'S1 Teknik Informatika',
            'institusi'  => 'Universitas Muhammadiyah Bandung',
            'tahun'      => '2023 - secepatnya',
            'deskripsi'  => 'Lulus dengan IPK 3.72(aamiin), fokus pada rekayasa perangkat lunak.',
        ],
        [
            'gelar'      => 'IPA',
            'institusi'  => 'MA YPPA CIPULUS',
            'tahun'      => '2017 - 2023',
            'deskripsi'  => 'Jurusan IPA yang nekat dengan teknologi',
        ],
    ];

    $pengalaman = [
        [
            'posisi'      => 'Full Stack Developer',
            'perusahaan'  => 'PT. Teknologi Maju',
            'tahun'       => '2027 - Sekarang',
            'deskripsi'   => 'Membangun dan memelihara sistem ERP berbasis Laravel untuk 50+ klien.',
        ],
        [
            'posisi'      => 'Junior PHP Developer',
            'perusahaan'  => 'CV. Digital Kreatif',
            'tahun'       => '2026 - Sekarang',
            'deskripsi'   => 'Mengembangkan website company profile dan toko online dengan CodeIgniter & Laravel.',
        ],
        [
            'posisi'      => 'Web Developer Intern',
            'perusahaan'  => 'Startup ABC',
            'tahun'       => '2026',
            'deskripsi'   => 'Magang 6 bulan, membantu pengembangan fitur dashboard admin.',
        ],
    ];

    $tim = [
        [
            'nama'     => 'Beben Santos',
            'peran'    => 'Lead Developer',
            'bio'      => 'Full stack developer dengan spesialisasi Laravel dan Vue.js',
            'keahlian' => ['Laravel', 'PHP', 'MySQL'],
        ],
        [
            'nama'     => 'Gita Mutia Nurahmawati',
            'peran'    => 'UI/UX Designer',
            'bio'      => 'Desainer kreatif yang fokus pada pengalaman pengguna yang intuitif',
            'keahlian' => ['Figma', 'CSS', 'Bootstrap'],
        ],
        [
            'nama'     => 'Pradita Kusuma',
            'peran'    => 'Backend Developer',
            'bio'      => 'Spesialis API dan database dengan pengalaman di sistem berskala besar',
            'keahlian' => ['PHP', 'API', 'Redis'],
        ],
        [
            'nama'     => 'Septrian Bagus Pratama',
            'peran'    => 'Project Manager',
            'bio'      => 'PM berpengalaman yang memastikan proyek selesai tepat waktu dan sesuai spesifikasi',
            'keahlian' => ['Scrum', 'Trello', 'Jira'],
        ],
    ];

    return view('pages.tentang', compact('profil', 'skills', 'pendidikan', 'pengalaman', 'tim'));
})->name('tentang');


// =============================================================
// HALAMAN 3: PORTOFOLIO (/portofolio)
// =============================================================
Route::get('/portofolio', function () {
    $proyek = [
        [
            'judul'      => 'Sistem Manajemen Sekolah',
            'deskripsi'  => 'Aplikasi lengkap untuk mengelola data siswa, guru, nilai, absensi, dan laporan akademik.',
            'kategori'   => 'Web App',
            'teknologi'  => ['Laravel 10', 'MySQL', 'Bootstrap 5', 'Livewire'],
            'icon'       => '🏫',
            'warna'      => '#4e54c8',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
        [
            'judul'      => 'E-Commerce Fashion',
            'deskripsi'  => 'Toko online fashion dengan fitur keranjang, pembayaran Midtrans, dan panel admin.',
            'kategori'   => 'E-Commerce',
            'teknologi'  => ['Laravel', 'Vue.js', 'Midtrans', 'MySQL'],
            'icon'       => '👗',
            'warna'      => '#e3342f',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
        [
            'judul'      => 'Sistem Klinik Digital',
            'deskripsi'  => 'Manajemen pasien, jadwal dokter, rekam medis, dan laporan klinik yang terintegrasi.',
            'kategori'   => 'Web App',
            'teknologi'  => ['Laravel', 'Bootstrap', 'Chart.js', 'MySQL'],
            'icon'       => '🏥',
            'warna'      => '#28a745',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
        [
            'judul'      => 'REST API Perpustakaan',
            'deskripsi'  => 'API lengkap untuk sistem perpustakaan dengan autentikasi JWT dan dokumentasi Swagger.',
            'kategori'   => 'API',
            'teknologi'  => ['Laravel', 'Sanctum', 'MySQL', 'Postman'],
            'icon'       => '📚',
            'warna'      => '#fd7e14',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
        [
            'judul'      => 'Landing Page Agency',
            'deskripsi'  => 'Website company profile modern untuk digital agency dengan animasi dan SEO-friendly.',
            'kategori'   => 'Landing Page',
            'teknologi'  => ['HTML5', 'CSS3', 'JavaScript', 'Bootstrap'],
            'icon'       => '🚀',
            'warna'      => '#6f42c1',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
        [
            'judul'      => 'Aplikasi Point of Sale',
            'deskripsi'  => 'Sistem kasir untuk UMKM dengan manajemen stok, laporan penjualan, dan cetak struk.',
            'kategori'   => 'Web App',
            'teknologi'  => ['Laravel', 'jQuery', 'MySQL', 'Bootstrap'],
            'icon'       => '🛒',
            'warna'      => '#20c997',
            'tahun'      => '2026',
            'link'       => '#',
            'github'     => '#',
        ],
    ];

    $kategori = ['Semua', 'Web App', 'E-Commerce', 'API', 'Landing Page'];

    $statistik = [
        ['icon' => '🏆', 'nilai' => '35+', 'label' => 'Total Proyek'],
        ['icon' => '😊', 'nilai' => '20+', 'label' => 'Klien Puas'],
        ['icon' => '⭐', 'nilai' => '4.9', 'label' => 'Rating Rata-rata'],
        ['icon' => '🔁', 'nilai' => '85%', 'label' => 'Repeat Client'],
    ];

    return view('pages.portofolio', compact('proyek', 'kategori', 'statistik'));
})->name('portofolio');


// =============================================================
// HALAMAN 4: BLOG (/blog)
// =============================================================
Route::get('/blog', function () {
    $artikel = [
        [
            'judul'       => 'Panduan Lengkap Laravel 13: Fitur Baru yang Wajib Kamu Tahu',
            'ringkasan'   => 'Laravel 13 hadir dengan berbagai fitur revolusioner yang mempermudah pengembangan aplikasi web modern. Dari improved routing hingga native TypeScript support.',
            'kategori'    => 'Laravel',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '10 Juni 2026',
            'waktu_baca'  => '8 menit',
            'icon'        => '🚀',
            'warna'       => '#e3342f',
        ],
        [
            'judul'       => 'Mengoptimalkan Query Eloquent untuk Performa Maksimal',
            'ringkasan'   => 'Pelajari teknik-teknik optimasi query di Laravel Eloquent yang bisa meningkatkan performa aplikasi hingga 10x lebih cepat.',
            'kategori'    => 'Database',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '5 Juni 2026',
            'waktu_baca'  => '12 menit',
            'icon'        => '🗄️',
            'warna'       => '#4e54c8',
        ],
        [
            'judul'       => 'Blade Components vs Livewire: Mana yang Harus Dipilih?',
            'ringkasan'   => 'Perbandingan mendalam antara Blade Components dan Livewire untuk membantu kamu membuat keputusan yang tepat dalam proyek Laravel.',
            'kategori'    => 'Tutorial',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '28 Mei 2026',
            'waktu_baca'  => '10 menit',
            'icon'        => '⚔️',
            'warna'       => '#28a745',
        ],
        [
            'judul'       => 'Membangun REST API Profesional dengan Laravel Sanctum',
            'ringkasan'   => 'Step-by-step tutorial membangun REST API yang aman dan terstruktur menggunakan Laravel Sanctum untuk autentikasi.',
            'kategori'    => 'API',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '20 Mei 2026',
            'waktu_baca'  => '15 menit',
            'icon'        => '🔐',
            'warna'       => '#fd7e14',
        ],
        [
            'judul'       => 'Bootstrap 5 Tips & Tricks yang Jarang Diketahui Developer',
            'ringkasan'   => 'Kumpulan tips dan trik Bootstrap 5 yang akan membuat UI kamu jauh lebih profesional tanpa banyak custom CSS.',
            'kategori'    => 'CSS & UI',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '12 Mei 2026',
            'waktu_baca'  => '7 menit',
            'icon'        => '🎨',
            'warna'       => '#6f42c1',
        ],
        [
            'judul'       => 'Git Workflow untuk Tim Developer: Best Practices 2026',
            'ringkasan'   => 'Panduan lengkap Git workflow yang digunakan oleh tim developer profesional untuk berkolaborasi secara efisien.',
            'kategori'    => 'DevOps',
            'penulis'     => 'Fachri Fatrian Nugraha',
            'tanggal'     => '3 Mei 2026',
            'waktu_baca'  => '9 menit',
            'icon'        => '🐙',
            'warna'       => '#20c997',
        ],
    ];

    $kategori_blog = [
        ['nama' => 'Laravel',    'jumlah' => 12],
        ['nama' => 'Database',   'jumlah' => 8],
        ['nama' => 'Tutorial',   'jumlah' => 15],
        ['nama' => 'API',        'jumlah' => 6],
        ['nama' => 'CSS & UI',   'jumlah' => 9],
        ['nama' => 'DevOps',     'jumlah' => 5],
    ];

    $tags = [
        'Laravel', 'PHP', 'MySQL', 'Bootstrap', 'JavaScript',
        'Git', 'API', 'CSS', 'Vue.js', 'Livewire', 'Artisan', 'Eloquent',
    ];

    return view('pages.blog', compact('artikel', 'kategori_blog', 'tags'));
})->name('blog');


// =============================================================
// HALAMAN 5: KONTAK (/kontak)
// =============================================================
Route::get('/kontak', function () {
    $info_kontak = [
        [
            'icon'  => 'bi-envelope-fill',
            'label' => 'Email',
            'nilai' => 'fachri.fatrian10@gmail.com',
            'sub'   => 'Balas dalam 1x24 jam',
        ],
        [
            'icon'  => 'bi-telephone-fill',
            'label' => 'Telepon / WhatsApp',
            'nilai' => '+62 899-6845-669',
            'sub'   => 'Senin - Jumat, 09.00 - 17.00',
        ],
        [
            'icon'  => 'bi-geo-alt-fill',
            'label' => 'Lokasi',
            'nilai' => 'Cibiru, Jawa Barat',
            'sub'   => 'Indonesia',
        ],
        [
            'icon'  => 'bi-globe',
            'label' => 'Website',
            'nilai' => 'www.fachrifatriannugraha.dev',
            'sub'   => '',
        ],
    ];

    $sosmed = [
        ['nama' => 'GitHub',    'icon' => 'bi-github',    'url' => '#'],
        ['nama' => 'LinkedIn',  'icon' => 'bi-linkedin',  'url' => '#'],
        ['nama' => 'Instagram', 'icon' => 'bi-instagram', 'url' => '#'],
        ['nama' => 'Twitter',   'icon' => 'bi-twitter-x', 'url' => '#'],
    ];

    $jam_kerja = [
        ['hari' => 'Senin - Jumat',  'waktu' => '09.00 - 17.00'],
        ['hari' => 'Sabtu',          'waktu' => '09.00 - 13.00'],
        ['hari' => 'Minggu',         'waktu' => 'Libur'],
    ];

    $subjek_options = [
        'Permintaan Harga / Penawaran',
        'Konsultasi Proyek',
        'Kerja Sama',
        'Pertanyaan Teknis',
        'Lain-lain',
    ];

    $budget_options = [
        '< Rp 1 Juta',
        'Rp 1 - 5 Juta',
        'Rp 5 - 20 Juta',
        '> Rp 20 Juta',
        'Belum tahu',
    ];

    $faq = [
        [
            'pertanyaan' => 'Berapa lama waktu pengerjaan sebuah website?',
            'jawaban'    => 'Tergantung kompleksitas proyek. Landing page sederhana bisa selesai 3-5 hari kerja, sedangkan aplikasi web kompleks bisa membutuhkan 1-3 bulan.',
        ],
        [
            'pertanyaan' => 'Apakah bisa revisi setelah proyek selesai?',
            'jawaban'    => 'Ya, saya memberikan masa garansi 30 hari setelah proyek selesai untuk revisi minor sesuai kesepakatan.',
        ],
        [
            'pertanyaan' => 'Metode pembayaran apa yang tersedia?',
            'jawaban'    => 'Transfer bank (BCA, Mandiri, BNI), GoPay, OVO, dan QRIS. Biasanya 50% di depan, 50% setelah selesai.',
        ],
        [
            'pertanyaan' => 'Apakah kamu menerima proyek remote/online?',
            'jawaban'    => 'Tentu! Sebagian besar proyek saya dikerjakan secara remote. Komunikasi via WhatsApp, email, atau video call.',
        ],
        [
            'pertanyaan' => 'Apakah ada biaya maintenance setelah proyek?',
            'jawaban'    => 'Ada paket maintenance opsional mulai dari Rp 200.000/bulan untuk update rutin dan monitoring server.',
        ],
        [
            'pertanyaan' => 'Teknologi apa yang biasa kamu gunakan?',
            'jawaban'    => 'Untuk back-end: Laravel (PHP). Untuk front-end: Bootstrap 5, Blade Template, sedikit Vue.js. Database: MySQL.',
        ],
    ];

    return view('pages.kontak', compact(
        'info_kontak',
        'sosmed',
        'jam_kerja',
        'subjek_options',
        'budget_options',
        'faq'
    ));
})->name('kontak');
