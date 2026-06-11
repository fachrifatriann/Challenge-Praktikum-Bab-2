{{-- File: resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    {{-- ===== HERO SECTION ===== --}}
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-hero">
                <div class="col-lg-7">
                    <span class="badge-hero mb-3 d-inline-block">
                        <i></i> Selamat Datang !
                    </span>
                    <h1 class="hero-title">
                        Halo, Saya <span class="text-danger">Fachri Fatrian Nugraha</span> 👋
                    </h1>
                    <p class="hero-subtitle">
                        Seorang <strong>Web Developer</strong> yang bersemangat membangun aplikasi web modern
                        menggunakan <strong>Laravel</strong>, <strong>PHP</strong>, dan teknologi terkini.
                    </p>
                    <div class="d-flex gap-3 flex-wrap mt-4">
                        <a href="{{ route('portofolio') }}" class="btn btn-danger btn-lg px-4">
                            <i class="bi bi-grid me-2"></i>Lihat Portofolio
                        </a>
                        <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-envelope me-2"></i>Hubungi Saya
                        </a>
                    </div>
                    <div class="hero-stats mt-5 d-flex gap-4 flex-wrap">
                        <div class="stat-item text-center">
                            <div class="stat-number">{{ $stats['proyek'] }}+</div>
                            <div class="stat-label">Proyek Selesai</div>
                        </div>
                        <div class="divider-v d-none d-sm-block"></div>
                        <div class="stat-item text-center">
                            <div class="stat-number">{{ $stats['klien'] }}+</div>
                            <div class="stat-label">Klien Puas</div>
                        </div>
                        <div class="divider-v d-none d-sm-block"></div>
                        <div class="stat-item text-center">
                            <div class="stat-number">{{ $stats['pengalaman'] }}+</div>
                            <div class="stat-label">Tahun Pengalaman</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-5 mt-lg-0">
                    <div class="hero-avatar">
                        <div class="avatar-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="tech-badge badge-php">PHP</div>
                        <div class="tech-badge badge-laravel">Laravel</div>
                        <div class="tech-badge badge-js">JS</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FITUR / KEAHLIAN SECTION ===== --}}
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-2">Keahlian</span>
                <h2 class="fw-bold">Apa yang Saya Kuasai</h2>
                <p class="text-muted">Teknologi dan skill yang saya gunakan sehari-hari</p>
            </div>
            <div class="row g-4">
                @foreach ($fitur as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 p-1">
                        <div class="card-body p-4">
                            <div class="feature-icon mb-3">
                                <span class="fs-2">{{ $item['icon'] }}</span>
                            </div>
                            <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                            <p class="card-text text-muted">{{ $item['deskripsi'] }}</p>
                            <div class="progress mt-3" style="height: 6px;">
                                <div class="progress-bar bg-danger" style="width: {{ $item['level'] }}%"></div>
                            </div>
                            <small class="text-muted">Level: {{ $item['level'] }}%</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== CTA SECTION ===== --}}
    <section class="cta-section py-5">
        <div class="container">
            <div class="cta-box text-center p-5">
                <h2 class="fw-bold text-white mb-3">Punya Proyek? Ayo Bekerja Sama!</h2>
                <p class="text-white-50 mb-4">Saya siap membantu mewujudkan ide Anda menjadi aplikasi web yang luar biasa.</p>
                <a href="{{ route('kontak') }}" class="btn btn-danger btn-lg px-5">
                    <i class="bi bi-chat-dots me-2"></i>Mulai Diskusi
                </a>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
    /* ===== HERO ===== */
    .hero-section {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        color: white;
        padding: 5rem 0;
        min-height: 90vh;
        display: flex;
        align-items: center;
    }

    .badge-hero {
        background: rgba(227,52,47,0.15);
        color: #ff6b6b;
        border: 1px solid rgba(227,52,47,0.3);
        padding: 0.5rem 1.2rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1.2rem;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: rgba(255,255,255,0.75);
        line-height: 1.7;
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        color: #e3342f;
    }

    .stat-label {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.6);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .divider-v {
        width: 1px;
        background: rgba(255,255,255,0.2);
    }

    /* ===== HERO AVATAR ===== */
    .hero-avatar {
        position: relative;
        display: inline-block;
    }

    .avatar-placeholder {
        width: 300px;
        height: 300px;
        background: linear-gradient(135deg, #e3342f, #c0271f);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9rem;
        color: rgba(255,255,255,0.3);
        border: 4px solid rgba(255,255,255,0.15);
        margin: 0 auto;
    }

    .tech-badge {
        position: absolute;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        animation: float 3s ease-in-out infinite;
    }

    .badge-php {
        background: #6f42c1;
        color: white;
        top: 20px;
        right: 0;
    }

    .badge-laravel {
        background: #e3342f;
        color: white;
        bottom: 40px;
        right: -10px;
        animation-delay: 1s;
    }

    .badge-js {
        background: #f0db4f;
        color: #333;
        bottom: 20px;
        left: 0;
        animation-delay: 2s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    /* ===== FEATURE ICON ===== */
    .feature-icon {
        width: 60px;
        height: 60px;
        background: rgba(227,52,47,0.08);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .progress-bar {
        border-radius: 10px;
    }

    /* ===== CTA ===== */
    .cta-section {
        background: #f8f9fa;
    }

    .cta-box {
        background: linear-gradient(135deg, #1a1a2e, #e3342f);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(227,52,47,0.25);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title { font-size: 2rem; }
        .avatar-placeholder { width: 220px; height: 220px; font-size: 7rem; }
    }
</style>
@endpush
