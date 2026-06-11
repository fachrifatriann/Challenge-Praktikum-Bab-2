{{-- File: resources/views/pages/kontak.blade.php --}}
@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

    {{-- ===== PAGE HEADER ===== --}}
    <div class="page-header">
        <div class="container">
            <span class="badge-tag mb-2 d-inline-block">
                <i class="bi bi-envelope me-1"></i> Kontak
            </span>
            <h1 class="fw-bold mb-1">Hubungi Saya</h1>
            <p class="text-white-50 mb-0">Punya pertanyaan atau ingin bekerja sama? Kirim pesan!</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-5">

            {{-- ===== INFO KONTAK ===== --}}
            <div class="col-lg-4">
                <h5 class="fw-bold mb-4">Informasi Kontak</h5>

                @foreach ($info_kontak as $info)
                <div class="kontak-item d-flex align-items-start mb-4">
                    <div class="kontak-icon me-3">
                        <i class="bi {{ $info['icon'] }}"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">{{ $info['label'] }}</h6>
                        <p class="text-muted small mb-0">{{ $info['nilai'] }}</p>
                        @if (!empty($info['sub']))
                            <p class="text-muted small mb-0">{{ $info['sub'] }}</p>
                        @endif
                    </div>
                </div>
                @endforeach

                {{-- Sosial Media --}}
                <h6 class="fw-bold mt-4 mb-3">Temukan Saya Di</h6>
                <div class="d-flex gap-2 flex-wrap">
                    @foreach ($sosmed as $sm)
                    <a href="{{ $sm['url'] }}" target="_blank"
                       class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                        <i class="bi {{ $sm['icon'] }}"></i>
                        {{ $sm['nama'] }}
                    </a>
                    @endforeach
                </div>

                {{-- Jam Kerja --}}
                <div class="card mt-4 border-0 bg-light">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-clock text-danger me-2"></i>Jam Kerja</h6>
                        @foreach ($jam_kerja as $jam)
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">{{ $jam['hari'] }}</small>
                            <small class="fw-semibold">{{ $jam['waktu'] }}</small>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ===== FORM KONTAK ===== --}}
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-2">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-1">Kirim Pesan</h5>
                        <p class="text-muted small mb-4">Isi form di bawah ini dan saya akan membalas dalam 1x24 jam.</p>

                        {{-- Catatan: form ini hanya tampilan, belum berfungsi --}}
                        <form>
                            @csrf
                            <div class="row g-3">
                                {{-- Nama --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-person text-danger me-1"></i>Nama Lengkap
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" placeholder="Masukkan nama lengkap Anda">
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-envelope text-danger me-1"></i>Email
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" placeholder="contoh@email.com">
                                </div>

                                {{-- Nomor HP --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-telephone text-danger me-1"></i>Nomor HP
                                    </label>
                                    <input type="tel" class="form-control" placeholder="08xx-xxxx-xxxx">
                                </div>

                                {{-- Subjek --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-tag text-danger me-1"></i>Subjek
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select">
                                        <option value="" disabled selected>Pilih subjek...</option>
                                        @foreach ($subjek_options as $opt)
                                        <option>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Budget (opsional) --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-cash-stack text-danger me-1"></i>Estimasi Budget
                                        <span class="text-muted fw-normal">(opsional)</span>
                                    </label>
                                    <div class="d-flex gap-2 flex-wrap">
                                        @foreach ($budget_options as $budget)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="budget" id="budget{{ $loop->index }}">
                                            <label class="form-check-label small" for="budget{{ $loop->index }}">{{ $budget }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Pesan --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-chat-text text-danger me-1"></i>Pesan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" rows="5"
                                        placeholder="Ceritakan kebutuhan atau pertanyaan Anda..."></textarea>
                                    <small class="text-muted">Minimal 20 karakter</small>
                                </div>

                                {{-- Lampiran --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-paperclip text-danger me-1"></i>Lampiran
                                        <span class="text-muted fw-normal">(opsional, maks. 5MB)</span>
                                    </label>
                                    <input type="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                                </div>

                                {{-- Checkbox Persetujuan --}}
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="setuju">
                                        <label class="form-check-label small text-muted" for="setuju">
                                            Saya menyetujui bahwa data ini akan digunakan untuk keperluan komunikasi.
                                        </label>
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="col-12">
                                    <button type="submit" class="btn btn-danger px-5 py-2 fw-semibold">
                                        <i class="bi bi-send me-2"></i>Kirim Pesan
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary px-4 py-2 ms-2">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        {{-- ===== FAQ ===== --}}
        <div class="mt-5">
            <h5 class="fw-bold text-center mb-4">Pertanyaan yang Sering Diajukan</h5>
            <div class="row g-3">
                @foreach ($faq as $index => $item)
                <div class="col-md-6">
                    <div class="accordion" id="faq{{ $index }}">
                        <div class="accordion-item border rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}">
                                    <i class="bi bi-question-circle text-danger me-2"></i>{{ $item['pertanyaan'] }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse">
                                <div class="accordion-body text-muted small">
                                    {{ $item['jawaban'] }}
                                </div>
                            </div>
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
    .kontak-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        background: rgba(227,52,47,0.08);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e3342f;
        font-size: 1.3rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #e3342f;
        box-shadow: 0 0 0 0.2rem rgba(227,52,47,0.15);
    }

    .form-check-input:checked {
        background-color: #e3342f;
        border-color: #e3342f;
    }

    .accordion-button:not(.collapsed) {
        color: #e3342f;
        background: rgba(227,52,47,0.05);
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 0.2rem rgba(227,52,47,0.15);
    }
</style>
@endpush
