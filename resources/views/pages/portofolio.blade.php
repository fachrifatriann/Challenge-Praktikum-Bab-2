{{-- File: resources/views/pages/portofolio.blade.php --}}
@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <span class="badge-tag mb-2 d-inline-block">
                <i class="bi bi-grid me-1"></i> Portofolio
            </span>
            <h1 class="fw-bold mb-1">Proyek Saya</h1>
            <p class="text-white-50 mb-0">Kumpulan karya yang pernah saya kerjakan</p>
        </div>
    </div>

    <div class="container pb-5">

        {{-- ===== FILTER KATEGORI ===== --}}
        <div class="d-flex gap-2 flex-wrap mb-4">
            @foreach ($kategori as $kat)
            <button class="btn btn-sm {{ $loop->first ? 'btn-danger' : 'btn-outline-secondary' }} rounded-pill filter-btn"
                    data-filter="{{ $kat }}">
                {{ $kat }}
            </button>
            @endforeach
        </div>

        {{-- ===== GRID PROYEK ===== --}}
        <div class="row g-4" id="portofolio-grid">
            @foreach ($proyek as $item)
            <div class="col-md-6 col-lg-4 portofolio-item" data-kategori="{{ $item['kategori'] }}">
                <div class="card h-100 overflow-hidden">
                    {{-- Thumbnail --}}
                    <div class="project-thumbnail" style="background: {{ $item['warna'] }};">
                        <div class="project-thumb-icon">
                            <span>{{ $item['icon'] }}</span>
                        </div>
                        <div class="project-overlay">
                            <a href="{{ $item['link'] }}" class="btn btn-light btn-sm me-2" target="_blank">
                                <i class="bi bi-eye me-1"></i>Demo
                            </a>
                            <a href="{{ $item['github'] }}" class="btn btn-dark btn-sm" target="_blank">
                                <i class="bi bi-github me-1"></i>Code
                            </a>
                        </div>
                    </div>
                    {{-- Info --}}
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title fw-bold mb-0">{{ $item['judul'] }}</h6>
                            <span class="badge bg-danger-subtle text-danger ms-2 text-nowrap">{{ $item['kategori'] }}</span>
                        </div>
                        <p class="card-text text-muted small mb-3">{{ $item['deskripsi'] }}</p>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach ($item['teknologi'] as $tech)
                            <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.72rem;">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top px-4 py-2">
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ $item['tahun'] }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ===== STATISTIK ===== --}}
        <div class="row g-3 mt-5">
            <div class="col-12">
                <h5 class="fw-bold mb-4 text-center">Ringkasan Portofolio</h5>
            </div>
            @foreach ($statistik as $stat)
            <div class="col-6 col-md-3">
                <div class="card text-center p-3">
                    <div class="stat-icon mb-2">{{ $stat['icon'] }}</div>
                    <div class="fw-bold fs-3 text-danger">{{ $stat['nilai'] }}</div>
                    <small class="text-muted">{{ $stat['label'] }}</small>
                </div>
            </div>
            @endforeach
        </div>

    </div>

@endsection

@push('styles')
<style>
    .project-thumbnail {
        height: 180px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .project-thumb-icon {
        font-size: 4rem;
        opacity: 0.7;
        transition: opacity 0.3s;
    }

    .project-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .card:hover .project-overlay { opacity: 1; }
    .card:hover .project-thumb-icon { opacity: 0.3; }

    .stat-icon { font-size: 2rem; }

    .filter-btn { transition: all 0.2s; }

    .portofolio-item.hidden {
        display: none;
    }
</style>
@endpush

@push('scripts')
<script>
    // Filter portofolio berdasarkan kategori
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update button state
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('btn-danger');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-danger');

            const filter = this.dataset.filter;
            document.querySelectorAll('.portofolio-item').forEach(item => {
                if (filter === 'Semua' || item.dataset.kategori === filter) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });
</script>
@endpush
