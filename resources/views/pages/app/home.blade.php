@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- ===== HEADER ===== -->
<div class="home-header">

    <p class="greeting">
        Hi, {{ Auth::user()->name ?? 'Pengguna' }} 👋
    </p>

    <h4>
        Laporkan Area Gelap<br>
        dan Gangguan Lampu Jalan
    </h4>

    <p class="header-desc">
    Sistem pelaporan Lampu Penerangan Jalan Umum (PJU)
    untuk meningkatkan keamanan dan kenyamanan masyarakat.
</p>

<button id="installBtn" class="install-btn" style="display:none;">
    <i class="fa-solid fa-download"></i>
    Install Aplikasi
</button>

</div>




<!-- ===== QUICK INFO BUTTON ===== -->
<div class="quick-info">

    <div class="info-button" onclick="toggleInfo('about')">
        <i class="fa-solid fa-circle-info"></i>
        <span>Tentang</span>
    </div>

    <div class="info-button" onclick="toggleInfo('jenis')">
        <i class="fa-solid fa-lightbulb"></i>
        <span>Jenis Laporan</span>
    </div>

    <div class="info-button" onclick="toggleInfo('akun')">
        <i class="fa-solid fa-circle-question"></i>
        <span>Cara Lapor</span>
    </div>

</div>


<!-- ===== INFO CONTENT ===== -->

<div id="about" class="info-content">
    Aplikasi ini digunakan untuk melaporkan area gelap yang belum memiliki penerangan jalan umum dan area gelap yang sudah ada PJU tetapi memiliki gangguan.
</div>

<div id="jenis" class="info-content">

    <ul>
        <li>Indikasi gangguan PJU: Area gelap yang sudah ada PJU tetapi memiliki gangguan (contoh: mati, redup, berkedip, dan lain-lain)</li>
        <li>Area gelap: Area gelap yang belum memiliki penerangan jalan</li>
    </ul>

</div>

<div id="akun" class="info-content">
    <p>
        Buat akun atau masuk ke aplikasi, klik tombol kamera untuk mengambil atau mengunggah foto, 
        lengkapi data laporan, lalu kirim. Anda dapat memantau perkembangan penanganan laporan 
        secara langsung melalui aplikasi.
    </p>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('login') }}" class="btn btn-primary">
            🔐 Login
        </a>
        <a href="{{ route('register') }}" class="btn btn-outline-secondary">
            ✍️ Daftar
        </a>
    </div>
</div>



<!-- ===== CATEGORY ===== -->

<div class="section-header">

    <h6>Kategori Laporan</h6>

</div>

<div class="category-wrapper">

    @foreach ($categories as $category)

        <a href="{{ route('report.index', ['category' => $category->name]) }}"
           class="category-card">

            <div class="category-icon">

                <img src="{{ asset('storage/' . $category->image) }}">

            </div>

            <span>
                {{ $category->name }}
            </span>

        </a>

    @endforeach

</div>



<!-- ===== LATEST REPORT ===== -->

<div class="report-section">

    <div class="section-header">

        <h6>Pengaduan Terbaru</h6>

        @if ($reports->count())

            <a href="{{ route('report.index') }}">
                Lihat semua
            </a>

        @endif

    </div>


    <div class="report-list">

        @foreach ($reports as $report)

            <a href="{{ route('report.show', $report->code) }}"
               class="report-card">

                <div class="report-image">

                    <img src="{{ asset('storage/' . $report->image) }}">

                    @php

                        $lastStatus = optional(
                            $report->reportStatuses
                            ->sortByDesc('created_at')
                            ->first()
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


                    <h5>
                        {{ $report->title }}
                    </h5>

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
}

.header-desc {
    font-size: 13px;
    opacity: 0.9;
    margin-top: 6px;
}



/* ===== QUICK INFO ===== */

.quick-info {
    display: flex;
    gap: 10px;
    margin-bottom: 14px;
}

.info-button {
    flex: 1;
    background: #fff;
    border-radius: 14px;

    /* CENTER ALL */
    display: flex;
    flex-direction: column;
    justify-content: center;   /* atas bawah */
    align-items: center;       /* kiri kanan */
    text-align: center;

    padding: 14px 10px;
    cursor: pointer;

    box-shadow: 0 4px 14px rgba(0,0,0,0.08);

    min-height: 90px; /* supaya tinggi konsisten */
}

.info-button img {
    width: 34px;
    margin-bottom: 6px;
}

.info-button span {
    font-size: 12px;
    font-weight: 500;
}



/* ===== INFO CONTENT ===== */

.info-content {
    display: none;
    background: #fff;
    padding: 14px;
    border-radius: 14px;
    margin-bottom: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}



/* ===== CATEGORY ===== */

.category-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 14px;
    padding: 6px 2px 18px;
}

.category-card {
    background: #fff;
    border-radius: 16px;
    padding: 14px 10px;
    text-align: center;
    text-decoration: none;
    color: #000;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}

.category-icon img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.category-card span {
    font-size: 13px;
}



/* ===== REPORT ===== */

.report-section {
    padding-bottom: 90px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header a {
    font-size: 13px;
    color: #2563eb;
    text-decoration: none;
}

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

.report-image {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #f1f5f9;
}

.report-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
}

.install-btn {
    margin-top: 12px;
    width: 100%;

    padding: 12px;
    border: none;
    border-radius: 12px;

    background: #22c55e;
    color: white;

    font-size: 14px;
    font-weight: 600;

    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.install-btn:hover {
    background: #16a34a;
}
</style>

@endpush



@push('scripts')

<script>

function toggleInfo(id) {

    let element = document.getElementById(id);

    if (element.style.display === "block") {

        element.style.display = "none";

    } else {

        document
            .querySelectorAll('.info-content')
            .forEach(el => el.style.display = "none");

        element.style.display = "block";

    }

}

document.addEventListener("DOMContentLoaded", () => {

   let deferredPrompt;

window.addEventListener('beforeinstallprompt', (e) => {

    // WAJIB: hentikan banner default browser
    e.preventDefault();

    // simpan event
    deferredPrompt = e;

    console.log("Custom install ready");

    // tampilkan button install kamu
    const btn = document.getElementById("installBtn");

    if (btn) {
        btn.style.display = "flex";
    }

});

    document
        .getElementById("installBtn")
        .addEventListener("click", async () => {

            if (!deferredPrompt) return;

            deferredPrompt.prompt();

            const { outcome } =
                await deferredPrompt.userChoice;

            deferredPrompt = null;

            document
                .getElementById("installBtn")
                .style.display = "none";

        });
        

});
</script>

@endpush