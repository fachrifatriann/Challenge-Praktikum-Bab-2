{{-- File: resources/views/pages/blog.blade.php --}}
@extends('layouts.app')

@section('title', 'Blog')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <span class="badge-tag mb-2 d-inline-block">
                <i class="bi bi-journal-text me-1"></i> Blog
            </span>
            <h1 class="fw-bold mb-1">Artikel & Tulisan</h1>
            <p class="text-white-50 mb-0">Berbagi ilmu dan pengalaman seputar web development</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4">

            {{-- ===== DAFTAR ARTIKEL (Kolom Kiri) ===== --}}
            <div class="col-lg-8">

                {{-- Artikel Unggulan --}}
                @if (!empty($artikel))
                    @php $unggulan = $artikel[0]; @endphp
                    <div class="card mb-4 featured-card overflow-hidden">
                        <div class="featured-thumbnail" style="background: {{ $unggulan['warna'] }};">
                            <span class="featured-icon">{{ $unggulan['icon'] }}</span>
                            <span class="badge bg-danger featured-badge">Unggulan</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-danger-subtle text-danger">{{ $unggulan['kategori'] }}</span>
                                <span class="text-muted small d-flex align-items-center">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $unggulan['tanggal'] }}
                                </span>
                                <span class="text-muted small d-flex align-items-center">
                                    <i class="bi bi-clock me-1"></i>{{ $unggulan['waktu_baca'] }}
                                </span>
                            </div>
                            <h4 class="card-title fw-bold">{{ $unggulan['judul'] }}</h4>
                            <p class="card-text text-muted">{{ $unggulan['ringkasan'] }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="author-avatar-sm">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <small class="fw-semibold">{{ $unggulan['penulis'] }}</small>
                                </div>
                                <a href="#" class="btn btn-danger btn-sm px-3">
                                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Daftar Artikel Lainnya --}}
                <h5 class="fw-bold mb-3">Artikel Terbaru</h5>
                @foreach ($artikel as $index => $post)
                    @if ($index > 0)
                    <div class="card mb-3">
                        <div class="card-body p-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <div class="article-icon-box" style="background: {{ $post['warna'] }}20; color: {{ $post['warna'] }}">
                                        {{ $post['icon'] }}
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex gap-2 mb-1 flex-wrap">
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.72rem;">{{ $post['kategori'] }}</span>
                                        <span class="text-muted" style="font-size:0.75rem;">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $post['tanggal'] }}
                                        </span>
                                        <span class="text-muted" style="font-size:0.75rem;">
                                            <i class="bi bi-clock me-1"></i>{{ $post['waktu_baca'] }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $post['judul'] }}</h6>
                                    <p class="text-muted small mb-2">{{ $post['ringkasan'] }}</p>
                                    <a href="#" class="text-danger small fw-semibold text-decoration-none">
                                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach

            </div>

            {{-- ===== SIDEBAR ===== --}}
            <div class="col-lg-4">

                {{-- Search --}}
                <div class="card mb-4">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-search me-2 text-danger"></i>Cari Artikel</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Kata kunci...">
                            <button class="btn btn-danger">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="card mb-4">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-tag me-2 text-danger"></i>Kategori</h6>
                        <ul class="list-unstyled mb-0">
                            @foreach ($kategori_blog as $kat)
                            <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <a href="#" class="text-decoration-none text-dark hover-red">
                                    <i class="bi bi-chevron-right text-danger me-1" style="font-size:0.7rem;"></i>
                                    {{ $kat['nama'] }}
                                </a>
                                <span class="badge bg-danger-subtle text-danger">{{ $kat['jumlah'] }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Tag --}}
                <div class="card mb-4">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-danger"></i>Tag Populer</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($tags as $tag)
                            <a href="#" class="badge bg-light text-dark text-decoration-none border">{{ $tag }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Newsletter --}}
                <div class="card newsletter-card">
                    <div class="card-body p-4 text-white text-center">
                        <div class="fs-2 mb-2">📬</div>
                        <h6 class="fw-bold">Subscribe Newsletter</h6>
                        <p class="small text-white-50 mb-3">Dapatkan artikel terbaru langsung di inbox kamu</p>
                        <input type="email" class="form-control form-control-sm mb-2" placeholder="Email kamu...">
                        <button class="btn btn-light btn-sm w-100 fw-semibold">Subscribe</button>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection

@push('styles')
<style>
    .featured-thumbnail {
        height: 220px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .featured-icon { font-size: 5rem; opacity: 0.6; }

    .featured-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        font-size: 0.8rem;
    }

    .article-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .author-avatar-sm {
        width: 32px;
        height: 32px;
        background: #e3342f;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.6);
        font-size: 1rem;
    }

    .newsletter-card {
        background: linear-gradient(135deg, #1a1a2e, #e3342f);
        border: none;
    }

    .hover-red:hover { color: #e3342f !important; }
</style>
@endpush
