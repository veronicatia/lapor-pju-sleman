@extends('layouts.app')

@section('title', 'Profil Saya')

@php
    use App\Models\Report;
    use Illuminate\Support\Facades\Auth;

    $residentId = Auth::user()->resident->id;

    // laporan aktif (status terakhir = pending / process)
    $laporanAktif = Report::where('resident_id', $residentId)
        ->whereHas('reportStatuses', function ($q) {
            $q->whereIn('status', ['pending', 'process'])
                ->whereIn('id', function ($sub) {
                    $sub->selectRaw('MAX(id)')
                        ->from('report_statuses')
                        ->groupBy('report_id');
                });
        })
        ->count();

    // laporan selesai (status terakhir = done)
    $laporanSelesai = Report::where('resident_id', $residentId)
        ->whereHas('reportStatuses', function ($q) {
            $q->where('status', 'done')
                ->whereIn('id', function ($sub) {
                    $sub->selectRaw('MAX(id)')
                        ->from('report_statuses')
                        ->groupBy('report_id');
                });
        })
        ->count();
@endphp


@section('content')
    <div class="d-flex flex-column justify-content-center align-items-center gap-2">
        <img src="{{ asset('storage/' . Auth::user()->resident->avatar) }}" 
        alt="avatar" class="avatar">
        <h5>{{ Auth::user()->name }}</h5>
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <div class="card profile-stats">
                <div class="card-body">
                    <h5 class="card-title">{{ $laporanAktif }}</h5>
                    <p class="card-text">Laporan Aktif</p>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card profile-stats">
                <div class="card-body">
                    <h5 class="card-title">{{ $laporanSelesai }}</h5>
                    <p class="card-text">Laporan Selesai</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="list-group list-group-flush">
            <!-- <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <i class="fa-solid fa-question-circle"></i>
                    <p class="fw-light">Bantuan dan dukungan</p>
                </div>
                <i class="fa-solid fa-chevron-right"></i>
            </a> -->
        </div>


    </div>

    {{-- FAQ SECTION --}}
    <div class="mt-4">
        <h6 class="fw-semibold mb-3">Pertanyaan yang Sering Diajukan (FAQ)</h6>

        <div class="accordion accordion-flush" id="faqAccordion">

            {{-- FAQ 1 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqOne">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqOneContent">
                        Apa itu laporan PJU Mati?
                    </button>
                </h2>
                <div id="faqOneContent" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Laporan <strong>PJU Mati</strong> digunakan untuk melaporkan lampu
                        penerangan jalan yang tidak berfungsi atau rusak.
                    </div>
                </div>
            </div>

            {{-- FAQ 2 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqTwoContent">
                        Apa itu laporan Area Gelap?
                    </button>
                </h2>
                <div id="faqTwoContent" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <strong>Area Gelap</strong> adalah lokasi yang belum memiliki
                        penerangan jalan dan berpotensi membahayakan pengguna jalan.
                    </div>
                </div>
            </div>

            {{-- FAQ 3 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqThreeContent">
                        Bagaimana status laporan diproses?
                    </button>
                </h2>
                <div id="faqThreeContent" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Setiap laporan akan diproses secara bertahap mulai dari
                        <em>pending</em>, <em>diproses</em>, hingga <em>selesai</em>
                        oleh pihak terkait.
                    </div>
                </div>
            </div>

            {{-- FAQ 4 --}}
            <div class="accordion-item">
                <h2 class="accordion-header" id="faqFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#faqFourContent">
                        Apakah saya bisa melihat perkembangan laporan?
                    </button>
                </h2>
                <div id="faqFourContent" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Ya. Kamu dapat memantau perkembangan laporan melalui menu
                        <strong>Laporan Saya</strong> di aplikasi.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-4">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <button class="btn btn-outline-danger w-100 rounded-pill"
            onClick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Keluar
        </button>
    </div>

@endsection