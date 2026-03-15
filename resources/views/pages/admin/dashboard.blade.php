@extends('layouts.admin')

@section('content')
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
        <!-- <div class="alert alert-info mb-0 py-2">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Data hanya menampilkan laporan dengan <strong>koordinat valid</strong> dari <strong>masyarakat aktif</strong>.
                                </div> -->
    </div>


    <!-- =======================
                                            SUMMARY STATISTICS
                                        ======================= -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-2">Total Kategori Laporan</div>
                    <h2 class="fw-bold text-primary">{{ \App\Models\ReportCategory::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-2">Total Masyarakat Aktif</div>
                    <h2 class="fw-bold text-success">
                        {{ \App\Models\Resident::whereHas('user', fn($q) => $q->whereNull('deleted_at'))->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-muted small mb-2">Total Laporan Valid</div>
                    <h2 class="fw-bold text-info">
                        {{ \App\Models\Report::whereNotNull('geom')
        ->whereNull('deleted_at')
        ->whereHas(
            'resident',
            fn($q) =>
            $q->whereNull('deleted_at')
                ->whereHas('user', fn($q) => $q->whereNull('deleted_at'))
        )->count() }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- =======================
                                            PRIORITY SUMMARY
                                        ======================= -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h6 class="card-subtitle mb-2">Prioritas Tinggi</h6>
                    <h2 class="fw-bold" id="count-tinggi">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h6 class="card-subtitle mb-2">Prioritas Sedang</h6>
                    <h2 class="fw-bold" id="count-sedang">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h6 class="card-subtitle mb-2">Prioritas Rendah</h6>
                    <h2 class="fw-bold" id="count-rendah">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-light border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <h6 class="card-subtitle mb-2 text-muted">Total Prioritas</h6>
                    <h2 class="fw-bold" id="count-total">0</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- =======================
                                            CHARTS SECTION
                                        ======================= -->
    <!-- =======================
                                            CHARTS SECTION
                                        ======================= -->
    <div class="row mb-4">
        <!-- DISTRIBUSI PRIORITAS -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Distribusi Prioritas</h5>
                </div>
                <div class="card-body">
                    <canvas id="priorityChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- STATISTIK LAPORAN PER BULAN -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Statistik Laporan per Bulan</h5>
                </div>
                <div class="card-body">
                    <canvas id="reportChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- KRITERIA OPERASIONALISASI -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Kriteria Operasionalisasi</h5>
                </div>
                <div class="card-body">

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="fas fa-road text-primary"></i>
                        <span>Kategori Jalan</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="fas fa-hospital text-success"></i>
                        <span>Kedekatan dengan fasilitas umum</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="fas fa-users text-warning"></i>
                        <span>Kepadatan penduduk</span>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="fas fa-handshake text-info"></i>
                        <span>Tingkat konsensus masyarakat</span>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- =======================
                                            MAP 2 - MCDA PRIORITY AREAS
                                        ======================= -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>
                        Peta Prioritas Pemasangan PJU (Area Gelap)
                    </h5>

                    <div class="btn-group">
                        <button class="btn btn-sm btn-light" onclick="exportMCDA()">PDF</button>
                        <button class="btn btn-sm btn-light" onclick="exportCSV()">CSV</button>
                    </div>
                </div>

                <div class="card-body p-0 position-relative">
                    <div id="map-mcda" style="min-height: 450px;"></div>

                    <!-- Map Controls -->
                    <div class="map-controls">
                        <div class="map-controls-header">
                            <strong class="d-block mb-2">Filter Prioritas</strong>
                        </div>

                        <div class="map-controls-content">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="filter-tinggi" checked
                                    data-priority="tinggi">
                                <label class="form-check-label" for="filter-tinggi">
                                    <span class="priority-dot bg-danger"></span>
                                    Tinggi
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="filter-sedang" checked
                                    data-priority="sedang">
                                <label class="form-check-label" for="filter-sedang">
                                    <span class="priority-dot bg-warning"></span>
                                    Sedang
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="filter-rendah" checked
                                    data-priority="rendah">
                                <label class="form-check-label" for="filter-rendah">
                                    <span class="priority-dot bg-success"></span>
                                    Rendah
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <!-- =======================
                                            MAP 1 - PJU MATI
                                        ======================= -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>
                        Peta Indikasi Gangguan PJU
                    </h5>

                    <div class="btn-group">
                        <button class="btn btn-sm btn-light" onclick="exportPJU()">PDF</button>
                        <button class="btn btn-sm btn-light" onclick="exportCSV_PJU()">CSV</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="map-pju-mati" style="min-height: 450px;"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* === MAP LEGEND (FILTER PRIORITAS) === */
        .map-controls {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: #ffffff;
            /* WAJIB solid biar ikut export */
            padding: 12px;
            border-radius: 8px;
            width: 190px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
            z-index: 999;
            /* di atas map & marker */
        }

        .priority-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
    </style>
@endpush


@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dom-to-image/2.6.0/dom-to-image.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-image/leaflet-image.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        /* ================= CONFIG ================= */
        const CENTER = [-7.8889, 110.3292];
        const ZOOM = 11;
        const PJU_MATI = 3;
        const COLORS = { tinggi: '#dc2626', sedang: '#f59e0b', rendah: '#10b981' };

        let chart = null;
        let mcdaData = [];
        let mapMCDA = null;
        let mapPJU = null;

        /* ================= INIT ================= */
        document.addEventListener('DOMContentLoaded', () => {
            initChart();
            initPJUMap();
            initMCDAMap();
        });

        /* ================= MAP BASE ================= */
        function mapBase(id) {
            const map = L.map(id, {
                zoomControl: true
            }).setView([-7.6904652, 110.3694001], 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            setTimeout(() => map.invalidateSize(), 300);

            return map;
        }

        const valid = (lat, lng) => !isNaN(lat) && !isNaN(lng);

        /* ================= POPUP ================= */
        function popupHTML(title, badge, lat, lng, id = null) {
            return `
                            <div style="min-width:220px">
                                <h6 class="fw-bold">${esc(title)}</h6>
                                ${badge}
                                <div class="d-grid gap-1 mt-2">
                                    <a class="btn btn-sm btn-outline-primary" target="_blank"
                                       href="https://www.google.com/maps?q=${lat},${lng}">
                                       📍 Google Maps
                                    </a>
                                    ${id ? `<a class="btn btn-sm btn-outline-secondary"
                                          href="/admin/report/${id}">
                                          📄 Detail Laporan</a>` : ''}
                                </div>
                            </div>`;
        }

        /* ================= MAP PJU MATI ================= */
        function initPJUMap() {
            mapPJU = mapBase('map-pju-mati');

            fetch("{{ route('app.map.data') }}")
                .then(r => r.json())
                .then(data => {
                    data.forEach(i => {
                        if (i.report_category_id != PJU_MATI || !i.geometry) return;

                        const g = JSON.parse(i.geometry);
                        const [lng, lat] = g.coordinates;
                        if (!valid(lat, lng)) return;

                        L.circleMarker([lat, lng], {
                            radius: 6,
                            fillColor: COLORS.tinggi,
                            color: '#000',
                            fillOpacity: .9
                        })
                            .bindPopup(
                                popupHTML(
                                    i.title,
                                    '<span class="badge bg-danger">PJU Mati</span>',
                                    lat, lng, i.id
                                )
                            )
                            .addTo(mapPJU);
                    });
                });
        }

        /* ================= MAP MCDA ================= */
        function initMCDAMap() {
            mapMCDA = mapBase('map-mcda');

            const layers = {
                tinggi: L.layerGroup().addTo(mapMCDA),
                sedang: L.layerGroup().addTo(mapMCDA),
                rendah: L.layerGroup().addTo(mapMCDA)
            };

            const count = { tinggi: 0, sedang: 0, rendah: 0 };

            fetch("{{ route('admin.map.data') }}")
                .then(r => r.json())
                .then(d => {
                    mcdaData = d.features;

                    d.features.forEach(f => {
                        if (!f.geometry || !f.properties) return;

                        const p = f.properties.priority;
                        const [lng, lat] = f.geometry.coordinates;
                        if (!layers[p] || !valid(lat, lng)) return;

                        count[p]++;

                        L.circleMarker([lat, lng], {
                            radius: 7,
                            fillColor: COLORS[p],
                            color: '#000',
                            fillOpacity: .9
                        })
                            .bindPopup(
                                popupHTML(
                                    f.properties.title,
                                    `<span class="badge bg-${badge(p)}">Prioritas ${p.toUpperCase()}</span>`,
                                    lat, lng, f.properties.id
                                )
                            )
                            .addTo(layers[p]);
                    });

                    updateCounter(count);
                    updateChart(count);
                    bindFilters(mapMCDA, layers);
                });
        }

        /* ================= CHART (30%) ================= */
        function initChart() {
            chart = new Chart(priorityChart, {
                type: 'pie',
                data: {
                    labels: ['Tinggi', 'Sedang', 'Rendah'],
                    datasets: [{
                        data: [0, 0, 0],
                        backgroundColor: Object.values(COLORS)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            priorityChart.parentElement.style.height = '180px'; // 🔥 30%
        }

        function updateChart(c) {
            chart.data.datasets[0].data = [c.tinggi, c.sedang, c.rendah];
            chart.update();
        }

        /* ================= COUNTER ================= */
        function updateCounter(c) {
            document.getElementById('count-tinggi').innerText = c.tinggi;
            document.getElementById('count-sedang').innerText = c.sedang;
            document.getElementById('count-rendah').innerText = c.rendah;
            document.getElementById('count-total').innerText = c.tinggi + c.sedang + c.rendah;
        }

        /* ================= FILTER ================= */
        function bindFilters(map, layers) {
            document.querySelectorAll('[data-priority]').forEach(cb => {
                cb.onchange = () => cb.checked
                    ? map.addLayer(layers[cb.dataset.priority])
                    : map.removeLayer(layers[cb.dataset.priority]);
            });
        }

        /* ================= EXPORT CSV (LENGKAP) ================= */
        function exportCSV() {
            let csv = "Judul,Prioritas,Skor,Latitude,Longitude,Alamat\n";
            mcdaData.forEach(f => {
                const [lng, lat] = f.geometry.coordinates;
                csv += `"${f.properties.title}","${f.properties.priority}","${f.properties.total_score}",${lat},${lng},"${f.properties.address || '-'}"\n`;
            });
            download(csv, 'prioritas_mcda.csv', 'text/csv');
        }
        function exportCSV_PJU() {

            let csv = "Judul,Kategori,Latitude,Longitude,Alamat\n";

            fetch("{{ route('app.map.data') }}")
                .then(r => r.json())
                .then(data => {

                    data.forEach(i => {

                        if (i.report_category_id != PJU_MATI || !i.geometry) return;

                        const g = JSON.parse(i.geometry);
                        const [lng, lat] = g.coordinates;

                        csv += `"${i.title}","Indikasi Gangguan PJU",${lat},${lng},"${i.address || '-'}"\n`;
                    });

                    download(csv, 'pju_mati.csv', 'text/csv');

                });

        }

        /* ================= EXPORT PDF MAP (MCDA) ================= */
        function exportMCDA() {
            printMap(mapMCDA, 'Peta Prioritas Pemasangan PJU (Area Gelap)');
        }

        /* ================= EXPORT PDF MAP (PJU MATI) ================= */
        function exportPJU() {
            printMap(mapPJU, 'Peta Persebaran PJU Mati');
        }

        /* ================= PRINT MAP CORE ================= */
        function printMap(map, title) {
            const mapEl = map.getContainer();

            domtoimage.toPng(mapEl, {
                quality: 1,
                bgcolor: '#ffffff'
            })
                .then(img => {
                    const w = window.open('');
                    w.document.write(`
                                    <html>
                                    <head>
                                        <title>${title}</title>
                                        <style>
                                            body{
                                                margin:0;
                                                font-family:Arial;
                                                text-align:center;
                                            }
                                            h3{ margin:12px; }
                                            img{
                                                width:100%;
                                                max-width:1100px;
                                                border:1px solid #ddd;
                                            }
                                        </style>
                                    </head>
                                    <body>
                                        <h3>${title}</h3>
                                        <img src="${img}">
                                    </body>
                                    </html>
                                `);
                    w.document.close();
                    w.focus();
                    setTimeout(() => w.print(), 200);
                })
                .catch(err => {
                    console.error(err);
                    alert('Gagal export peta');
                });
        }


        /* ================= UTIL ================= */
        const badge = p => p == 'tinggi' ? 'danger' : p == 'sedang' ? 'warning' : 'success';
        const esc = t => { const d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }
        const download = (c, n, t) => {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([c], { type: t }));
            a.download = n; a.click();
        };

        /* ================= CHARTS INITIALIZATION ================= */
        document.addEventListener('DOMContentLoaded', function () {
            // Inisialisasi Report Chart
            const reportCtx = document.getElementById('reportChart')?.getContext('2d');

            if (reportCtx) {
                new Chart(reportCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($monthLabels ?? []),
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: @json($monthlyData ?? []),
                                backgroundColor: '#0b2a5b',
                            borderRadius: 4,
                            barPercentage: 0.7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return `Jumlah: ${context.raw} laporan`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0
                                },
                                grid: {
                                    display: true,
                                    drawBorder: false
                                },
                                title: {
                                    display: true,
                                    text: 'Jumlah Laporan'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush