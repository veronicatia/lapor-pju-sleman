@extends('layouts.app')

@section('title', $report->code ?? 'Detail Laporan')

@section('content')

<div class="header-nav">
    <a href="{{ route('home') }}" class="btn btn-light btn-icon btn-back">
        <img src="{{ asset('assets/app/images/icons/ArrowLeft.svg') }}" alt="arrow-left">
    </a>
    <h1>Detail Laporan {{ $report->code ?? 'Tidak Diketahui' }}</h1>
</div>

@if($report->image)
    <img src="{{ asset('storage/' . $report->image) }}" alt="Gambar Laporan" class="report-image mt-5">
@endif

<h1 class="report-title mt-3">{{ $report->title ?? 'Tidak Ada Judul' }}</h1>

<div class="card card-report-information mt-4">
    <div class="card-body">
        <div class="card-title mb-4 fw-bold">Detail Informasi</div>

        <div class="row mb-3">
            <div class="col-4 text-secondary">Kode</div>
            <div class="col-8 d-flex">
                <span class="me-2">:</span>
                <p>{{ $report->code ?? 'N/A' }}</p>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-4 text-secondary">Tanggal</div>
            <div class="col-8 d-flex">
                <span class="me-2">:</span>
                <p>{{ $report->created_at?->format('d M Y H:i') ?? 'N/A' }}</p>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-4 text-secondary">Kategori</div>
            <div class="col-8 d-flex">
                <span class="me-2">:</span>
                <p>{{ $report->category?->name ?? 'Kategori Tidak Diketahui' }}</p>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-4 text-secondary">Lokasi</div>
            <div class="col-8 d-flex">
                <span class="me-2">:</span>
                <p>{{ $report->address ?? 'Alamat tidak tersedia' }}</p>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-4 text-secondary">Status</div>
            <div class="col-8 d-flex">
                <span class="me-2">:</span>

                @php
                    // ambil status terakhir (SAMA kayak di halaman list)
                    $lastStatus = optional(
                        $report->reportStatuses
                            ->sortByDesc('created_at')
                            ->first()
                    )->status ?? 'pending';

                    $statusMap = [
                        'pending'     => ['class' => 'badge-pending', 'icon' => 'CircleNotch.svg', 'text' => 'Terkirim'],
                        'in_progress' => ['class' => 'badge-pending', 'icon' => 'CircleNotch.svg', 'text' => 'Diproses'],
                        'completed'   => ['class' => 'badge-success', 'icon' => 'Checks.svg', 'text' => 'Selesai'],
                        'rejected'    => ['class' => 'badge-pending', 'icon' => null, 'text' => 'Ditolak'],
                    ];

                    $badge = $statusMap[$lastStatus] ?? $statusMap['pending'];
                @endphp

                <div class="{{ $badge['class'] }}">
                    @if ($badge['icon'])
                        <img src="{{ asset('assets/app/images/icons/' . $badge['icon']) }}" alt="{{ $badge['text'] }}">
                    @endif
                    <p>{{ $badge['text'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($report->reportStatuses && $report->reportStatuses->count() > 0)
<div class="card card-report-information mt-4">
    <div class="card-body">
        <div class="card-title mb-4 fw-bold">Riwayat Perkembangan</div>
        <ul class="timeline">
            @foreach ($report->reportStatuses->sortByDesc('created_at') as $status)
            <li class="timeline-item">
                <div class="timeline-item-content">
                    @if ($status->image)
                        <img src="{{ asset('storage/' . $status->image) }}" alt="status image" class="img-fluid">
                    @endif
                    <span class="timeline-date">{{ $status->created_at?->format('d M Y H:i') }}</span>
                    <span class="timeline-event">{{ $status->description }}</span>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@endsection