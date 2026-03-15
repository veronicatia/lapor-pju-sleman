@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- ===== HEADER ===== -->
<div class="home-header">
    <p class="greeting">
        Hi, {{ Auth::user()->name ?? 'Pengguna' }} 👋
    </p>
    <h4>
        Laporkan masalahmu dan<br>
        kami segera atasi itu
    </h4>
</div>

<!-- ===== CATEGORY ===== -->
<div class="category-wrapper">
    @foreach ($categories as $category)
        <a href="{{ route('report.index', ['category' => $category->name]) }}"
           class="category-card">
            <div class="category-icon">
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
            </div>
            <span>{{ $category->name }}</span>
        </a>
    @endforeach
</div>

<!-- ===== LATEST REPORT ===== -->
<div class="report-section">
    <div class="section-header">
        <h6>Pengaduan terbaru</h6>
        @if ($reports->count())
            <a href="{{ route('report.index') }}">Lihat semua</a>
        @endif
    </div>

    <div class="report-list">
        @foreach ($reports as $report)
            <a href="{{ route('report.show', $report->code) }}" class="report-card">
                <!-- IMAGE -->
                <div class="report-image">
                    <img src="{{ asset('storage/' . $report->image) }}" alt="">

                    @php
                        $lastStatus = optional(
                            $report->reportStatuses->sortByDesc('created_at')->first()
                        )->status;

                        $statusLabel = [
                            'pending' => 'Terkirim',
                            'in_progress' => 'Diproses',
                            'completed' => 'Selesai',
                            'rejected' => 'Ditolak',
                        ][$lastStatus] ?? 'Terkirim';

                        $statusClass = [
                            'pending' => 'badge-sent',
                            'in_progress' => 'badge-process',
                            'completed' => 'badge-done',
                            'rejected' => 'badge-reject',
                        ][$lastStatus] ?? 'badge-sent';
                    @endphp

                    <span class="badge {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <!-- CONTENT -->
                <div class="report-content">
                    <div class="report-meta">
                        <div class="location">
                            <img src="{{ asset('assets/app/images/icons/MapPin.png') }}">
                            {{ \Str::limit($report->address, 22) }}
                        </div>
                        <span class="date">
                            {{ $report->created_at->format('d M Y H:i') }}
                        </span>
                    </div>

                    <h5>{{ $report->title }}</h5>
                </div>
            </a>
        @endforeach
    </div>
</div>

@endsection

@push('styles')
<style>
/* ===== HEADER ===== */
.home-header {
    background: linear-gradient(135deg, #0b2a5b, #081a38);
    color: #fff;
    padding: 22px 18px;
    border-radius: 18px;
    margin-bottom: 16px;
}

.home-header .greeting {
    font-size: 13px;
    opacity: 0.85;
    margin-bottom: 6px;
}

.home-header h4 {
    font-size: 20px;
    font-weight: 600;
    line-height: 1.4;
}

/* ===== CATEGORY ===== */
.category-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 14px;
    padding: 6px 2px 18px;
}


.category-card {
    min-width: 96px;
    background: #fff;
    border-radius: 16px;
    padding: 14px 10px;
    text-align: center;
    text-decoration: none;
    color: #000;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}

.category-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto;
}


.category-icon img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.category-card span {
    font-size: 13px;
}

/* ===== REPORT SECTION ===== */
.report-section {
    padding-bottom: 90px; /* aman dari bottom navbar */
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header h6 {
    margin: 0;
}

.section-header a {
    font-size: 13px;
    color: #2563eb;
    text-decoration: none;
}

/* ===== REPORT CARD ===== */
.report-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 12px;
}

.report-card {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    text-decoration: none;
    color: #000;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* === REPORT IMAGE FIX === */
.report-image {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;   /* ⬅️ bikin proporsional */
    overflow: hidden;
    background: #f1f5f9;   /* fallback kalau image lambat */
}

.report-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;     /* ⬅️ crop rapi */
    object-position: center;
    display: block;
}


.badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 999px;
    color: #fff;
}

.badge-sent { background: #f59e0b; }
.badge-process { background: #fb923c; }
.badge-done { background: #22c55e; }
.badge-reject { background: #ef4444; }

.report-content {
    padding: 12px 14px;
}

.report-meta {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 6px;
}

.report-meta .location {
    display: flex;
    align-items: center;
    gap: 4px;
}

.report-meta img {
    width: 14px;
}

.report-content h5 {
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
}
</style>
@endpush
