@extends('layouts.app')

@section('title', 'Laporanmu')

@section('content')

{{-- TAB STATUS --}}
<ul class="nav nav-tabs mb-3 status-tabs">

    <li class="nav-item">
        <a class="nav-link {{ request('status', 'pending') == 'pending' ? 'active' : '' }}"
           href="{{ route('report.myreport', ['status' => 'pending']) }}">
            Terkirim
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request('status') == 'in_progress' ? 'active' : '' }}"
           href="{{ route('report.myreport', ['status' => 'in_progress']) }}">
            Diproses
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request('status') == 'completed' ? 'active' : '' }}"
           href="{{ route('report.myreport', ['status' => 'completed']) }}">
            Selesai
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request('status') == 'rejected' ? 'active' : '' }}"
           href="{{ route('report.myreport', ['status' => 'rejected']) }}">
            Ditolak
        </a>
    </li>

</ul>

<style>

/* ===== TAB STATUS ===== */

.status-tabs {
    display: flex;
    flex-wrap: nowrap;
}

.status-tabs .nav-item {
    flex: 1;
}

.status-tabs .nav-link {
    text-align: center;
    font-size: 14px;
    padding: 8px 4px;
    white-space: normal;
    color: #64748b;
}

.status-tabs .nav-link.active {
    font-weight: 600;
    border-bottom: 3px solid #0F2A71;
    color: #0F2A71;
}


/* ===== CARD ===== */

.card-report {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}


/* ===== IMAGE ===== */

.card-report-image {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
}

.card-report-image img {
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    display: block;
}


/* ===== BADGE ===== */

.badge {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    z-index: 2;
}

/* TERKIRIM */
.badge-sent {
    background: #f59e0b;
    color: #fff;
}

/* DIPROSES */
.badge-process {
    background: #facc15;
    color: #000;
}

/* SELESAI */
.badge-done {
    background: #22c55e;
    color: #fff;
}

/* DITOLAK */
.badge-reject {
    background: #ef4444;
    color: #fff;
}


/* ===== CONTENT ===== */

.card-title {
    font-size: 15px;
    font-weight: 600;
    margin-top: 4px;
    margin-bottom: 0;
}

.city {
    font-size: 13px;
    font-weight: 500;
}

.date {
    font-size: 12px;
}

.icon {
    width: 14px;
    height: 14px;
}

</style>

{{-- LIST LAPORAN --}}
<div class="d-flex flex-column gap-3 mt-3">

    @forelse ($reports as $report)

        @php

            $lastStatus = optional(
                $report->reportStatuses
                    ->sortByDesc('created_at')
                    ->first()
            )->status;

            $statusMap = [

                'pending' => [
                    'label' => 'Terkirim',
                    'class' => 'badge-sent'
                ],

                'in_progress' => [
                    'label' => 'Diproses',
                    'class' => 'badge-process'
                ],

                'completed' => [
                    'label' => 'Selesai',
                    'class' => 'badge-done'
                ],

                'rejected' => [
                    'label' => 'Ditolak',
                    'class' => 'badge-reject'
                ],

            ];

            $label = $statusMap[$lastStatus]['label'] ?? 'Terkirim';
            $class = $statusMap[$lastStatus]['class'] ?? 'badge-sent';

        @endphp

        <div class="card card-report border-0">

            <a href="{{ route('report.show', $report->code) }}"
               class="text-decoration-none text-dark">

                <div class="card-body p-0">

                    {{-- IMAGE + BADGE --}}
                    <div class="card-report-image mb-2">

                        @if ($report->image)
                            <img src="{{ asset('storage/' . $report->image) }}" alt="">
                        @endif

                        <span class="badge {{ $class }}">
                            {{ $label }}
                        </span>

                    </div>

                    {{-- LOKASI & TANGGAL --}}
                    <div class="d-flex justify-content-between align-items-end mb-2 px-2">

                        <div class="d-flex align-items-center">

                            <img src="{{ asset('assets/app/images/icons/MapPin.png') }}"
                                 alt="map pin"
                                 class="icon me-2">

                            <p class="text-primary city mb-0">
                                {{ \Str::limit($report->address, 20) }}
                            </p>

                        </div>

                        <p class="text-secondary date mb-0">
                            {{ $report->created_at->format('d M Y H:i') }}
                        </p>

                    </div>

                    {{-- JUDUL --}}
                    <div class="px-2 pb-2">
                        <h1 class="card-title">
                            {{ $report->title }}
                        </h1>
                    </div>

                </div>

            </a>

        </div>

    @empty

        <div class="d-flex flex-column justify-content-center align-items-center"
             style="height: 75vh"
             id="no-reports">

            <div id="lottie"></div>

            <h5 class="mt-3">Belum ada laporan</h5>

            <a href="{{ route('report.take') }}"
               class="btn btn-primary py-2 px-4 mt-3">
                Buat Laporan
            </a>

        </div>

    @endforelse

</div>

@endsection

@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.12.2/lottie.min.js"></script>

<script>

    var animation = bodymovin.loadAnimation({

        container: document.getElementById('lottie'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: "{{ asset('assets/app/lottie/not-found.json') }}"

    })

</script>

@endsection