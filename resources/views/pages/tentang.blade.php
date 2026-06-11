{{-- File: resources/views/pages/tentang.blade.php --}}
@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <span class="badge-tag mb-2 d-inline-block">
                <i class="bi bi-person me-1"></i> Tentang Saya
            </span>
            <h1 class="fw-bold mb-1">Mengenal Lebih Dekat</h1>
            <p class="text-white-50 mb-0">Siapa saya dan apa yang saya lakukan</p>
        </div>
    </div>

    <div class="container pb-5">

        {{-- ===== PROFIL UTAMA ===== --}}
        <div class="row g-5 mb-5">
            <div class="col-lg-4 text-center">
                <div class="profile-card p-4">
                    <div class="profile-avatar mx-auto mb-3">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h4 class="fw-bold">{{ $profil['nama'] }}</h4>
                    <p class="text-danger fw-semibold mb-1">{{ $profil['jabatan'] }}</p>
                    <p class="text-muted small">{{ $profil['lokasi'] }}</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <span class="badge bg-dark">PHP</span>
                        <span class="badge bg-danger">Laravel</span>
                        <span class="badge bg-primary">Bootstrap</span>
                    </div>
                    <hr>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-envelope-fill text-danger me-2"></i>
                            <small>{{ $profil['email'] }}</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-telephone-fill text-danger me-2"></i>
                            <small>{{ $profil['telepon'] }}</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                            <small>{{ $profil['lokasi'] }}</small>
                        </div>
                    </div>
                    <a href="{{ route('kontak') }}" class="btn btn-danger w-100 mt-3">
                        <i class="bi bi-chat-dots me-2"></i>Hubungi Saya
                    </a>
                </div>
            </div>

            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Cerita Singkat Saya</h2>
                @foreach ($profil['cerita'] as $paragraf)
                    <p class="text-muted lh-lg">{{ $paragraf }}</p>
                @endforeach

                {{-- Skill Bars --}}
                <h5 class="fw-bold mt-4 mb-3">Keahlian Teknis</h5>
                @foreach ($skills as $skill)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold small">{{ $skill['nama'] }}</span>
                        <span class="text-muted small">{{ $skill['level'] }}%</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar bg-danger" style="width: {{ $skill['level'] }}%; border-radius: 10px;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== PENDIDIKAN & PENGALAMAN ===== --}}
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <h4 class="fw-bold mb-4"><i class="bi bi-mortarboard-fill text-danger me-2"></i>Pendidikan</h4>
                @foreach ($pendidikan as $item)
                <div class="timeline-item mb-4">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content card p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $item['gelar'] }}</h6>
                                <p class="text-danger small mb-1">{{ $item['institusi'] }}</p>
                                <p class="text-muted small mb-0">{{ $item['deskripsi'] }}</p>
                            </div>
                            <span class="badge bg-dark-subtle text-dark ms-2 text-nowrap">{{ $item['tahun'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="col-md-6">
                <h4 class="fw-bold mb-4"><i class="bi bi-briefcase-fill text-danger me-2"></i>Pengalaman</h4>
                @foreach ($pengalaman as $item)
                <div class="timeline-item mb-4">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content card p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $item['posisi'] }}</h6>
                                <p class="text-danger small mb-1">{{ $item['perusahaan'] }}</p>
                                <p class="text-muted small mb-0">{{ $item['deskripsi'] }}</p>
                            </div>
                            <span class="badge bg-dark-subtle text-dark ms-2 text-nowrap">{{ $item['tahun'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== TIM ===== --}}
        <div class="mb-2">
            <h4 class="fw-bold mb-4"><i class="bi bi-people-fill text-danger me-2"></i>Tim Kami</h4>
            <div class="row g-4">
                @foreach ($tim as $anggota)
                <div class="col-sm-6 col-lg-3">
                    <div class="card text-center p-3">
                        <div class="team-avatar mx-auto mb-3">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h6 class="fw-bold mb-1">{{ $anggota['nama'] }}</h6>
                        <p class="text-danger small mb-2">{{ $anggota['peran'] }}</p>
                        <p class="text-muted x-small mb-3" style="font-size:0.78rem;">{{ $anggota['bio'] }}</p>
                        <div class="d-flex justify-content-center gap-2">
                            @foreach ($anggota['keahlian'] as $skill)
                                <span class="badge bg-secondary-subtle text-secondary" style="font-size:0.7rem;">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

@endsection

@push('styles')
<style>
    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        position: sticky;
        top: 80px;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #e3342f, #c0271f);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: rgba(255,255,255,0.4);
        border: 4px solid #f8e8e8;
    }

    .team-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: rgba(255,255,255,0.3);
    }

    /* Timeline */
    .timeline-item {
        position: relative;
        padding-left: 20px;
        border-left: 2px solid #f0f0f0;
    }

    .timeline-dot {
        position: absolute;
        left: -7px;
        top: 12px;
        width: 12px;
        height: 12px;
        background: #e3342f;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e3342f;
    }

    .timeline-content {
        margin-left: 10px;
    }
</style>
@endpush
