{{-- File: resources/views/demo-components.blade.php --}}
{{-- Halaman demo penggunaan semua Blade Component --}}
@extends('layouts.app')

@section('title', 'Demo Blade Components')

@section('content')

<div class="container py-4">

    {{-- Breadcrumb --}}
    <x-breadcrumb :items="[
        ['label' => 'Beranda', 'url' => '/'],
        ['label' => 'Demo Components', 'url' => ''],
    ]" />

    <h2 class="fw-bold mb-1">Blade Component Library</h2>
    <p class="text-muted mb-5">Demo penggunaan 5 Blade Component yang reusable</p>

    {{-- ========== 1. ALERT ========== --}}
    <section class="mb-5">
        <h5 class="fw-bold border-bottom pb-2 mb-3">1. &lt;x-alert&gt;</h5>
        <x-alert type="success">Data berhasil disimpan.</x-alert>
        <x-alert type="danger" title="Error!">Terjadi kesalahan, coba lagi.</x-alert>
        <x-alert type="warning" title="Perhatian:">Sesi Anda akan segera berakhir.</x-alert>
        <x-alert type="info" :dismissible="false">Fitur baru telah tersedia.</x-alert>
    </section>

    {{-- ========== 2. CARD ========== --}}
    <section class="mb-5">
        <h5 class="fw-bold border-bottom pb-2 mb-3">2. &lt;x-card&gt;</h5>
        <div class="row g-3">

            {{-- Card dengan title prop --}}
            <div class="col-md-4">
                <x-card title="Card Sederhana" shadow>
                    Ini adalah konten card menggunakan slot default.
                </x-card>
            </div>

            {{-- Card dengan named slot header & footer --}}
            <div class="col-md-4">
                <x-card>
                    <x-slot name="header">
                        <strong>Header Custom</strong>
                    </x-slot>
                    Konten card dengan header dan footer menggunakan named slot.
                    <x-slot name="footer">
                        Diperbarui 1 jam lalu
                    </x-slot>
                </x-card>
            </div>

            {{-- Card tanpa border --}}
            <div class="col-md-4">
                <x-card title="Card Tanpa Border" :border="false" shadow>
                    Card ini tidak memiliki border, hanya shadow.
                </x-card>
            </div>

        </div>
    </section>

    {{-- ========== 3. BADGE ========== --}}
    <section class="mb-5">
        <h5 class="fw-bold border-bottom pb-2 mb-3">3. &lt;x-badge&gt;</h5>
        <div class="d-flex flex-wrap gap-2">
            <x-badge color="primary">Primary</x-badge>
            <x-badge color="danger">Danger</x-badge>
            <x-badge color="success">Success</x-badge>
            <x-badge color="warning">Warning</x-badge>
            <x-badge color="secondary">Secondary</x-badge>
            <x-badge color="dark">Dark</x-badge>
            <x-badge color="primary" pill>Pill Primary</x-badge>
            <x-badge color="danger" pill>Pill Danger</x-badge>
            <x-badge color="success" outline>Outline</x-badge>
            <x-badge color="danger" outline pill>Outline Pill</x-badge>
        </div>
    </section>

    {{-- ========== 4. BUTTON ========== --}}
    <section class="mb-5">
        <h5 class="fw-bold border-bottom pb-2 mb-3">4. &lt;x-button&gt;</h5>

        <p class="text-muted small mb-2">Variant:</p>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <x-button>Primary</x-button>
            <x-button variant="secondary">Secondary</x-button>
            <x-button variant="outline">Outline</x-button>
            <x-button variant="danger">Danger</x-button>
            <x-button variant="success">Success</x-button>
        </div>

        <p class="text-muted small mb-2">Ukuran:</p>
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <x-button size="lg">Large</x-button>
            <x-button>Normal</x-button>
            <x-button size="sm">Small</x-button>
        </div>

        <p class="text-muted small mb-2">Dengan Icon & Link:</p>
        <div class="d-flex flex-wrap gap-2">
            <x-button icon="bi-plus-circle">Tambah Data</x-button>
            <x-button variant="danger" icon="bi-trash">Hapus</x-button>
            <x-button variant="outline" href="/" icon="bi-house">Beranda</x-button>
        </div>
    </section>

    {{-- ========== 5. BREADCRUMB ========== --}}
    <section class="mb-5">
        <h5 class="fw-bold border-bottom pb-2 mb-3">5. &lt;x-breadcrumb&gt;</h5>

        <p class="text-muted small mb-1">Dua level:</p>
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => '/'],
            ['label' => 'Blog',    'url' => ''],
        ]" />

        <p class="text-muted small mb-1">Tiga level:</p>
        <x-breadcrumb :items="[
            ['label' => 'Beranda',    'url' => '/'],
            ['label' => 'Portofolio', 'url' => '/portofolio'],
            ['label' => 'Detail',     'url' => ''],
        ]" />
    </section>

</div>

@endsection
