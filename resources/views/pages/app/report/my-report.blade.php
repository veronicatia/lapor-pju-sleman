@extends('layouts.app')

@section('title', 'Laporanmu')

@section('content')

{{-- TAB STATUS --}}
<ul class="nav nav-tabs mb-3">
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
                'pending'     => ['label' => 'Terkirim', 'class' => 'badge-status on-process'],
                'in_progress' => ['label' => 'Diproses', 'class' => 'badge-status on-process'],
                'completed'   => ['label' => 'Selesai',  'class' => 'badge-status done'],
                'rejected'    => ['label' => 'Ditolak',  'class' => 'badge-status rejected'],
            ];

            $label = $statusMap[$lastStatus]['label'] ?? 'Terkirim';
            $class = $statusMap[$lastStatus]['class'] ?? 'badge-status on-process';
        @endphp

        <div class="card card-report border-0 shadow-none">
            <a href="{{ route('report.show', $report->code) }}"
               class="text-decoration-none text-dark">
                <div class="card-body p-0">
                    {{-- IMAGE + BADGE --}}
                    <div class="card-report-image position-relative mb-2">
                        @if ($report->image)
                            <img src="{{ asset('storage/' . $report->image) }}" alt="">
                        @endif
                        <div class="{{ $class }}">
                            {{ $label }}
                        </div>
                    </div>

                    {{-- LOKASI & TANGGAL --}}
                    <div class="d-flex justify-content-between align-items-end mb-2">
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
                    <h1 class="card-title">
                        {{ $report->title }}
                    </h1>
                </div>
            </a>
        </div>

    @empty
        <div class="d-flex flex-column justify-content-center align-items-center" 
        style="height: 75vh" id="no-reports">
            <div id="lottie"></div>
            <h5 class="mt-3">Belum ada laporan</h5>
            <a href="{{ route('report.take') }}" class="btn btn-primary py-2 px-4 mt-3">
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


