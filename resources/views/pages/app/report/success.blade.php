@extends('layouts.no-nav')

@section('title', 'Laporan Berhasil Dikirim')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center vh-75">
    <!-- Bootstrap Icon with Animation -->
    <div class="success-animation">
        <i class="bi bi-check-circle-fill"></i>
    </div>

    <h6 class="fw-bold text-center mb-2 mt-4">
        Yeay! Laporan Anda berhasil dibuat
    </h6>
    <p class="text-center mb-4">
        Anda bisa melihat laporan yang dibuat di halaman laporan
    </p>
    <p class="text-center mb-4">
        Laporan Anda akan diproses maksimal dalam 3 x 24 jam sejak diterima
    </p>

    <a href="{{ route('report.myreport', ['status' => 'pending']) }}"
       class="btn btn-primary py-2 px-4">
        Lihat Laporan
    </a>
</div>
@endsection

@section('styles')
<style>
    /* Add Bootstrap Icons if not already included */
    @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css");
    
    .success-animation {
        font-size: 5rem;
        color: #0b2a5b;
        animation: success-pulse 1.5s ease-in-out infinite;
    }
    
    .success-animation i {
        animation: success-scale 0.5s ease-in-out forwards,
                   success-rotate 0.8s ease-in-out 0.5s;
        display: inline-block;
        opacity: 0;
        transform: scale(0) rotate(0deg);
    }
    
    @keyframes success-scale {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        70% {
            transform: scale(1.2);
            opacity: 1;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    @keyframes success-rotate {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }
    
    @keyframes success-pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
    }
</style>
@endsection