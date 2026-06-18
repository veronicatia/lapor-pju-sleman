@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Dashboard Operasional PJU</h1>
        </div>

        {{-- =======================
            SUMMARY STATISTICS CARDS
        ======================= --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small text-uppercase mb-2">Total Kategori Laporan</div>
                        <h2 class="fw-bold text-primary">{{ \App\Models\ReportCategory::count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small text-uppercase mb-2">Masyarakat Aktif</div>
                        <h2 class="fw-bold text-success">
                            {{ \App\Models\Resident::whereHas('user', fn($q) => $q->whereNull('deleted_at'))->count() }}
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small text-uppercase mb-2">Laporan Valid</div>
                        <h2 class="fw-bold text-info" id="total-reports-count">
                            {{ \App\Models\Report::whereNotNull('geom')->whereNull('deleted_at')->whereHas('resident', fn($q) => $q->whereNull('deleted_at')->whereHas('user', fn($q) => $q->whereNull('deleted_at')))->count() }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- =======================
            PRIORITY SUMMARY CARDS
        ======================= --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-danger text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2">Prioritas Tinggi</h6>
                        <h2 class="fw-bold" id="count-tinggi">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2">Prioritas Sedang</h6>
                        <h2 class="fw-bold" id="count-sedang">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2">Prioritas Rendah</h6>
                        <h2 class="fw-bold" id="count-rendah">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="card-subtitle mb-2 text-muted">Total Prioritas</h6>
                        <h2 class="fw-bold" id="count-total">0</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-moon text-dark me-2"></i>
                            Distribusi Prioritas Area Gelap
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <canvas id="areaGelapChart" height="180" width="180" style="max-width: 100%; height: auto;"></canvas>
                        <div class="mt-3 pt-2 border-top">
                            <div class="row g-2 text-center">
                                <div class="col-4">
                                    <span class="badge bg-danger d-block mb-1">Tinggi</span>
                                    <strong id="area-tinggi-total" class="fs-5">0</strong>
                                </div>
                                <div class="col-4">
                                    <span class="badge bg-warning d-block mb-1">Sedang</span>
                                    <strong id="area-sedang-total" class="fs-5">0</strong>
                                </div>
                                <div class="col-4">
                                    <span class="badge bg-success d-block mb-1">Rendah</span>
                                    <strong id="area-rendah-total" class="fs-5">0</strong>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="text-muted small">Total Laporan:</span>
                                <strong id="area-total" class="ms-1">0</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Distribusi Prioritas Gangguan PJU
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <canvas id="gangguanPjuChart" height="180" width="180" style="max-width: 100%; height: auto;"></canvas>
                        <div class="mt-3 pt-2 border-top">
                            <div class="row g-2 text-center">
                                <div class="col-4">
                                    <span class="badge bg-danger d-block mb-1">Tinggi</span>
                                    <strong id="pju-tinggi-total" class="fs-5">0</strong>
                                </div>
                                <div class="col-4">
                                    <span class="badge bg-warning d-block mb-1">Sedang</span>
                                    <strong id="pju-sedang-total" class="fs-5">0</strong>
                                </div>
                                <div class="col-4">
                                    <span class="badge bg-success d-block mb-1">Rendah</span>
                                    <strong id="pju-rendah-total" class="fs-5">0</strong>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="text-muted small">Total Laporan:</span>
                                <strong id="pju-total" class="ms-1">0</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-chart-line me-2"></i>
                            Statistik Laporan per Bulan
                        </h5>
                    </div>
                    <div class="card-body">
                        <canvas id="reportChart" height="180" style="max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-clipboard-list me-2"></i>
                            Kriteria Operasionalisasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fas fa-road text-primary fa-fw"></i>
                            <span class="small">Kategori Jalan</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fas fa-hospital text-success fa-fw"></i>
                            <span class="small">Kedekatan dengan fasilitas umum</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fas fa-users text-warning fa-fw"></i>
                            <span class="small">Kepadatan penduduk</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-handshake text-info fa-fw"></i>
                            <span class="small">Tingkat konsensus masyarakat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Tanggal Mulai</label>
                                <input type="date" id="start-date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Tanggal Akhir</label>
                                <input type="date" id="end-date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <button id="apply-filter" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-2"></i>Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Map 1: Area Gelap --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-layer-group me-2"></i>
                            Peta Prioritas Pemasangan PJU (Area Gelap)
                        </h5>
                        <button class="btn btn-sm btn-light" onclick="toggleCluster('mcda')">
                            <i class="fas fa-object-group"></i>
                        </button>
                        <button class="btn btn-sm btn-light" onclick="toggleHeatmap('mcda')">
                            <i class="fas fa-fire"></i>
                        </button>
                        <button class="btn btn-sm btn-light" onclick="exportCSV()">
                            <i class="fas fa-download me-1"></i>Unduh CSV
                        </button>
                        <button class="btn btn-sm btn-light" onclick="toggleFullscreen('map-mcda')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                    <div class="card-body p-0 position-relative">
                        <div id="map-mcda" style="min-height: 400px; width: 100%;"></div>
                        <div class="map-controls">
                            <div class="map-controls-header">
                                <strong class="d-block mb-2 small">Filter Prioritas</strong>
                            </div>
                            <div class="map-controls-content">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="filter-tinggi" checked data-priority="tinggi">
                                    <label class="form-check-label small" for="filter-tinggi">
                                        <span class="priority-dot bg-danger"></span> Tinggi
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="filter-sedang" checked data-priority="sedang">
                                    <label class="form-check-label small" for="filter-sedang">
                                        <span class="priority-dot bg-warning"></span> Sedang
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="filter-rendah" checked data-priority="rendah">
                                    <label class="form-check-label small" for="filter-rendah">
                                        <span class="priority-dot bg-success"></span> Rendah
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Map 2: Gangguan PJU --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fs-6">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Peta Indikasi Gangguan PJU
                        </h5>
                        <button class="btn btn-sm btn-light" onclick="toggleCluster('pju')">
                            <i class="fas fa-object-group"></i>
                        </button>
                        <button class="btn btn-sm btn-light" onclick="toggleHeatmap('pju')">
                            <i class="fas fa-fire"></i>
                        </button>
                        <button class="btn btn-sm btn-light" onclick="exportCSV_PJU()">
                            <i class="fas fa-download me-1"></i>Unduh CSV
                        </button>
                        <button class="btn btn-sm btn-light" onclick="toggleFullscreen('map-pju-mati')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                    <div class="card-body p-0 position-relative">
                        <div id="map-pju-mati" style="min-height: 400px; width: 100%;"></div>
                        <div class="map-controls">
                            <div class="map-controls-header">
                                <strong class="d-block mb-2 small">Filter Prioritas</strong>
                            </div>
                            <div class="map-controls-content">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="filter-pju-tinggi" checked>
                                    <label class="form-check-label small">
                                        <span class="priority-dot bg-danger"></span> Tinggi
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="filter-pju-sedang" checked>
                                    <label class="form-check-label small">
                                        <span class="priority-dot bg-warning"></span> Sedang
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="filter-pju-rendah" checked>
                                    <label class="form-check-label small">
                                        <span class="priority-dot bg-success"></span> Rendah
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <style>
        .map-controls {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: #ffffff;
            padding: 10px;
            border-radius: 8px;
            width: 150px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            z-index: 999;
        }
        .map-fullscreen {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 99999;
            background: white;
        }
        .map-close-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 100000;
            background: #fff;
            border: none;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .map-close-btn:hover {
            background: #f3f4f6;
        }
        .priority-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            border-radius: 8px;
        }
        .heatmap-legend {
            background: white;
            padding: 10px;
            border-radius: 8px;
            line-height: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            z-index: 1000;
        }
        .heat-gradient {
            width: 120px;
            height: 12px;
            border-radius: 4px;
            background: linear-gradient(to right, blue, cyan, lime, yellow, orange, red);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet.heat/dist/leaflet-heat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        // ==================================================
        // CONFIGURATION
        // ==================================================
        const MAP_CENTER = [-7.6904652, 110.3694001];
        const MAP_ZOOM = 11;
        const PRIORITY_COLORS = { tinggi: '#dc2626', sedang: '#f59e0b', rendah: '#10b981' };

        let areaGelapChart, gangguanPjuChart, monthlyBarChart;
        let mapMCDA = null, mapPJU = null;
        let mcdaCluster = null, pjuCluster = null;
        let currentStartDate = null, currentEndDate = null;
        
        let areaGelapData = { tinggi: 0, sedang: 0, rendah: 0, total: 0 };
        let gangguanPjuData = { tinggi: 0, sedang: 0, rendah: 0, total: 0 };
        let totalPriority = { tinggi: 0, sedang: 0, rendah: 0 };
        
        let mcdaMarkers = { tinggi: [], sedang: [], rendah: [] };
        let pjuMarkers = { tinggi: [], sedang: [], rendah: [] };
        
        let mcdaHeatLayer = null;
        let pjuHeatLayer = null;
        let mcdaHeatVisible = false;
        let pjuHeatVisible = false;
        
        let mcdaLegend, pjuLegend;

        // ==================================================
        // INITIALIZATION
        // ==================================================
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => initCharts(), 100);
            initMaps();
            
            const applyFilterBtn = document.getElementById('apply-filter');
            if (applyFilterBtn) applyFilterBtn.addEventListener('click', applyDateFilter);
        });

        function initCharts() {
            const areaCtx = document.getElementById('areaGelapChart')?.getContext('2d');
            if (areaCtx && !areaGelapChart) {
                areaGelapChart = new Chart(areaCtx, {
                    type: 'pie',
                    data: { labels: ['Tinggi', 'Sedang', 'Rendah'], datasets: [{ data: [0,0,0], backgroundColor: ['#dc2626','#f59e0b','#10b981'], borderWidth: 0 }] },
                    options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
                });
            }
            const gangguanCtx = document.getElementById('gangguanPjuChart')?.getContext('2d');
            if (gangguanCtx && !gangguanPjuChart) {
                gangguanPjuChart = new Chart(gangguanCtx, {
                    type: 'pie',
                    data: { labels: ['Tinggi', 'Sedang', 'Rendah'], datasets: [{ data: [0,0,0], backgroundColor: ['#dc2626','#f59e0b','#10b981'], borderWidth: 0 }] },
                    options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
                });
            }
            const reportCtx = document.getElementById('reportChart')?.getContext('2d');
            if (reportCtx && !monthlyBarChart && window.monthlyData) {
                monthlyBarChart = new Chart(reportCtx, {
                    type: 'bar',
                    data: { labels: window.monthLabels || [], datasets: [{ label: 'Jumlah Laporan', data: window.monthlyData || [], backgroundColor: '#0b2a5b', borderRadius: 4, barPercentage: 0.7 }] },
                    options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }, x: { ticks: { font: { size: 9 } } } } }
                });
            }
        }

        function initMaps() {
            const mcdaContainer = document.getElementById('map-mcda');
            if (mcdaContainer && !mapMCDA) {
                mapMCDA = createBaseMap('map-mcda');
                loadBoundary(mapMCDA);
                mcdaCluster = L.markerClusterGroup({ showCoverageOnHover: false, spiderfyOnMaxZoom: true, disableClusteringAtZoom: 17 });
                mapMCDA.addLayer(mcdaCluster);
                loadAreaGelapData();
                setupMcdaFilters();
            }
            const pjuContainer = document.getElementById('map-pju-mati');
            if (pjuContainer && !mapPJU) {
                mapPJU = createBaseMap('map-pju-mati');
                loadBoundary(mapPJU);
                pjuCluster = L.markerClusterGroup({ showCoverageOnHover: false, spiderfyOnMaxZoom: true, disableClusteringAtZoom: 17 });
                mapPJU.addLayer(pjuCluster);
                loadGangguanPjuData();
                setupPjuFilters();
            }
        }

        function createBaseMap(elementId) {
            const map = L.map(elementId).setView(MAP_CENTER, MAP_ZOOM);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors', maxZoom: 19 }).addTo(map);
            setTimeout(() => map.invalidateSize(), 300);
            return map;
        }

        function loadBoundary(map) {
            fetch("{{ asset('data/batas-sleman.geojson') }}")
                .then(res => res.json())
                .then(data => {
                    L.geoJSON(data, { style: { color: "#0b2a5b", weight: 2, fillColor: "#0b2a5b", fillOpacity: 0.05 } }).addTo(map);
                })
                .catch(err => console.error("Failed to load boundary:", err));
        }

        // ==================================================
        // AREA GELAP (MCDA) DATA LOADING
        // ==================================================
        function loadAreaGelapData() {
            if (!mcdaCluster) return;
            mcdaCluster.clearLayers();
            mcdaMarkers = { tinggi: [], sedang: [], rendah: [] };
            showLoading('map-mcda');

            let url = "{{ route('admin.map.area') }}";
            const params = [];
            if (currentStartDate) params.push(`start_date=${currentStartDate}`);
            if (currentEndDate) params.push(`end_date=${currentEndDate}`);
            if (params.length) url += '?' + params.join('&');

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (!data?.features) return;
                    
                    areaGelapData = { tinggi: 0, sedang: 0, rendah: 0, total: 0 };
                    const heatData = [];
                    
                    data.features.forEach(feature => {
                        if (!feature?.geometry?.coordinates || !feature?.properties?.priority) return;
                        const [lng, lat] = feature.geometry.coordinates;
                        if (!isValidCoordinate(lat, lng)) return;
                        
                        const priority = feature.properties.priority;
                        if (!['tinggi', 'sedang', 'rendah'].includes(priority)) return;
                        
                        areaGelapData[priority]++;
                        areaGelapData.total++;
                        
                        const marker = createMarker(lat, lng, priority, feature.properties);
                        marker.options.priority = priority;
                        mcdaCluster.addLayer(marker);
                        mcdaMarkers[priority].push(marker);
                        
                        // PAKAI DATA TITIK ASLI, TANPA MEMBUAT TITIK BARU
                        // Intensitas berdasarkan prioritas dan total_score
                        let intensity = 0.5; // intensitas default
                        if (priority === 'tinggi') intensity = 1.0;
                        else if (priority === 'sedang') intensity = 0.7;
                        else intensity = 0.5;
                        
                        // Jika ada total_score, gunakan sebagai intensitas
                        if (feature.properties.total_score) {
                            const score = parseFloat(feature.properties.total_score);
                            if (!isNaN(score)) {
                                intensity = Math.min(score / 10, 1.0);
                            }
                        }
                        
                        heatData.push([lat, lng, intensity]);
                    });
                    
                    console.log("MCDA Heat Data (titik asli):", heatData.length, "titik");
                    
                    // BUAT HEATMAP LAYER dengan radius besar agar lebih terlihat
                    if (heatData.length > 0 && mapMCDA) {
                        if (mcdaHeatLayer) mapMCDA.removeLayer(mcdaHeatLayer);
                        
                        mcdaHeatLayer = L.heatLayer(heatData, {
                            radius: 60,        // Radius lebih besar
                            blur: 30,          // Blur lebih besar
                            maxZoom: 19,
                            minOpacity: 0.4,
                            max: 1.0,
                            gradient: {
                                0.2: 'blue',
                                0.4: 'cyan',
                                0.6: 'lime',
                                0.8: 'yellow',
                                1.0: 'red'
                            }
                        });
                        
                        console.log("MCDA Heatmap layer siap");
                        
                        // AUTO TAMPILKAN HEATMAP
                        setTimeout(() => {
                            if (!mcdaHeatVisible && heatData.length > 0) {
                                toggleHeatmap('mcda');
                            }
                        }, 500);
                    } else {
                        console.warn("Tidak ada data heatmap untuk MCDA");
                    }
                    
                    updateAreaGelapTotals();
                    updateAreaGelapChart();
                    hideLoading('map-mcda');
                })
                .catch(err => {
                    console.error('Error:', err);
                    hideLoading('map-mcda');
                });
        }

        // ==================================================
        // GANGGUAN PJU DATA LOADING
        // ==================================================
        function loadGangguanPjuData() {
            if (!pjuCluster) return;
            pjuCluster.clearLayers();
            pjuMarkers = { tinggi: [], sedang: [], rendah: [] };
            showLoading('map-pju-mati');

            let url = "{{ route('admin.map.gangguan') }}";
            const params = [];
            if (currentStartDate) params.push(`start_date=${currentStartDate}`);
            if (currentEndDate) params.push(`end_date=${currentEndDate}`);
            if (params.length) url += '?' + params.join('&');

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (!data?.features) return;
                    
                    gangguanPjuData = { tinggi: 0, sedang: 0, rendah: 0, total: 0 };
                    const heatData = [];
                    
                    data.features.forEach(feature => {
                        if (!feature?.geometry?.coordinates || !feature?.properties?.priority) return;
                        const [lng, lat] = feature.geometry.coordinates;
                        if (!isValidCoordinate(lat, lng)) return;
                        
                        const priority = feature.properties.priority;
                        if (!['tinggi', 'sedang', 'rendah'].includes(priority)) return;
                        
                        gangguanPjuData[priority]++;
                        gangguanPjuData.total++;
                        
                        const marker = createMarker(lat, lng, priority, feature.properties);
                        marker.options.priority = priority;
                        pjuCluster.addLayer(marker);
                        pjuMarkers[priority].push(marker);
                        
                        // PAKAI DATA TITIK ASLI, TANPA MEMBUAT TITIK BARU
                        let intensity = 0.5;
                        if (priority === 'tinggi') intensity = 1.0;
                        else if (priority === 'sedang') intensity = 0.7;
                        else intensity = 0.5;
                        
                        if (feature.properties.total_score) {
                            const score = parseFloat(feature.properties.total_score);
                            if (!isNaN(score)) {
                                intensity = Math.min(score / 10, 1.0);
                            }
                        }
                        
                        heatData.push([lat, lng, intensity]);
                    });
                    
                    console.log("PJU Heat Data (titik asli):", heatData.length, "titik");
                    
                    if (heatData.length > 0 && mapPJU) {
                        if (pjuHeatLayer) mapPJU.removeLayer(pjuHeatLayer);
                        
                        pjuHeatLayer = L.heatLayer(heatData, {
                            radius: 60,
                            blur: 30,
                            maxZoom: 19,
                            minOpacity: 0.4,
                            max: 1.0,
                            gradient: {
                                0.2: 'blue',
                                0.4: 'cyan',
                                0.6: 'lime',
                                0.8: 'yellow',
                                1.0: 'red'
                            }
                        });
                        
                        console.log("PJU Heatmap layer siap");
                        
                        setTimeout(() => {
                            if (!pjuHeatVisible && heatData.length > 0) {
                                toggleHeatmap('pju');
                            }
                        }, 500);
                    }
                    
                    updateGangguanPjuTotals();
                    updateGangguanPjuChart();
                    updateCombinedPriorityCounters();
                    hideLoading('map-pju-mati');
                })
                .catch(err => {
                    console.error('Error:', err);
                    hideLoading('map-pju-mati');
                });
        }

        // ==================================================
        // UPDATE FUNCTIONS
        // ==================================================
        function updateAreaGelapTotals() {
            const el = (id, val) => { if(document.getElementById(id)) document.getElementById(id).innerText = val; };
            el('area-tinggi-total', areaGelapData.tinggi);
            el('area-sedang-total', areaGelapData.sedang);
            el('area-rendah-total', areaGelapData.rendah);
            el('area-total', areaGelapData.total);
        }

        function updateGangguanPjuTotals() {
            const el = (id, val) => { if(document.getElementById(id)) document.getElementById(id).innerText = val; };
            el('pju-tinggi-total', gangguanPjuData.tinggi);
            el('pju-sedang-total', gangguanPjuData.sedang);
            el('pju-rendah-total', gangguanPjuData.rendah);
            el('pju-total', gangguanPjuData.total);
        }

        function updateAreaGelapChart() {
            if (areaGelapChart) {
                areaGelapChart.data.datasets[0].data = [areaGelapData.tinggi, areaGelapData.sedang, areaGelapData.rendah];
                areaGelapChart.update();
            }
        }

        function updateGangguanPjuChart() {
            if (gangguanPjuChart) {
                gangguanPjuChart.data.datasets[0].data = [gangguanPjuData.tinggi, gangguanPjuData.sedang, gangguanPjuData.rendah];
                gangguanPjuChart.update();
            }
        }

        function updateCombinedPriorityCounters() {
            totalPriority.tinggi = areaGelapData.tinggi + gangguanPjuData.tinggi;
            totalPriority.sedang = areaGelapData.sedang + gangguanPjuData.sedang;
            totalPriority.rendah = areaGelapData.rendah + gangguanPjuData.rendah;
            const el = (id, val) => { if(document.getElementById(id)) document.getElementById(id).innerText = val; };
            el('count-tinggi', totalPriority.tinggi);
            el('count-sedang', totalPriority.sedang);
            el('count-rendah', totalPriority.rendah);
            el('count-total', totalPriority.tinggi + totalPriority.sedang + totalPriority.rendah);
        }

        // ==================================================
        // HELPER FUNCTIONS
        // ==================================================
        function isValidCoordinate(lat, lng) {
            return !isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180;
        }

        function createMarker(lat, lng, priority, properties) {
            const color = PRIORITY_COLORS[priority];
            const icon = L.divIcon({
                html: `<div style="background:${color}; width:14px; height:14px; border-radius:50%; border:2px solid #fff; box-shadow:0 1px 3px rgba(0,0,0,0.3);"></div>`,
                className: '', iconSize: [14, 14]
            });
            const popupContent = `
                <div style="min-width:320px">
                    <div style="display:flex; gap:10px; align-items:flex-start;">
                        <div style="flex:0 0 90px;">
                            ${properties.image ? `<img src="${properties.image}" style="width:90px; height:90px; object-fit:cover; border-radius:8px; cursor:pointer;" onclick="window.open('${properties.image}', '_blank')">` : `<div style="width:90px; height:90px; background:#e5e7eb; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:12px; color:#6b7280;">Tidak ada foto</div>`}
                        </div>
                        <div style="flex:1; font-size:13px;">
                            <h6 class="fw-bold mb-1">${escapeHtml(properties.title)}</h6>
                            <span class="badge bg-${getBadgeColor(priority)} mb-1">Prioritas ${priority.toUpperCase()}</span>
                            <div class="small text-muted mb-1"><i class="fas fa-star"></i> Skor: ${properties.total_score || '-'}</div>
                            <div class="small text-muted mb-1"><i class="far fa-calendar-alt"></i> ${properties.created_at || '-'}</div>
                            <div class="small text-muted"><i class="fas fa-map-marker-alt"></i> ${escapeHtml(properties.address) || '-'}</div>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:8px; margin-top:12px; padding-top:8px; border-top:1px solid #e5e7eb;">
                        <a class="btn btn-sm btn-outline-primary" target="_blank" href="https://www.google.com/maps?q=${lat},${lng}" style="min-width:140px;">📍 Google Maps</a>
                        <a class="btn btn-sm btn-outline-secondary" href="/admin/report/${properties.id}" style="min-width:140px;">📄 Detail</a>
                    </div>
                </div>
            `;
            return L.marker([lat, lng], { icon }).bindPopup(popupContent);
        }

        function getBadgeColor(priority) {
            return priority === 'tinggi' ? 'danger' : (priority === 'sedang' ? 'warning' : 'success');
        }

        function escapeHtml(str) {
            if (!str) return '';
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function setupMcdaFilters() {
            const f1 = document.getElementById('filter-tinggi'), f2 = document.getElementById('filter-sedang'), f3 = document.getElementById('filter-rendah');
            if (!f1) return;
            const apply = () => {
                if (!mcdaCluster) return;
                mcdaCluster.clearLayers();
                if (f1.checked) mcdaMarkers.tinggi.forEach(m => mcdaCluster.addLayer(m));
                if (f2.checked) mcdaMarkers.sedang.forEach(m => mcdaCluster.addLayer(m));
                if (f3.checked) mcdaMarkers.rendah.forEach(m => mcdaCluster.addLayer(m));
            };
            f1.addEventListener('change', apply);
            f2.addEventListener('change', apply);
            f3.addEventListener('change', apply);
            apply();
        }

        function setupPjuFilters() {
            const f1 = document.getElementById('filter-pju-tinggi'), f2 = document.getElementById('filter-pju-sedang'), f3 = document.getElementById('filter-pju-rendah');
            if (!f1) return;
            const apply = () => {
                if (!pjuCluster) return;
                pjuCluster.clearLayers();
                if (f1.checked) pjuMarkers.tinggi.forEach(m => pjuCluster.addLayer(m));
                if (f2.checked) pjuMarkers.sedang.forEach(m => pjuCluster.addLayer(m));
                if (f3.checked) pjuMarkers.rendah.forEach(m => pjuCluster.addLayer(m));
            };
            f1.addEventListener('change', apply);
            f2.addEventListener('change', apply);
            f3.addEventListener('change', apply);
            apply();
        }

        function applyDateFilter() {
            currentStartDate = document.getElementById('start-date').value;
            currentEndDate = document.getElementById('end-date').value;
            loadAreaGelapData();
            loadGangguanPjuData();
        }

        function showLoading(mapId) {
            const container = document.getElementById(mapId);
            if (!container) return;
            let loadingDiv = container.querySelector('.loading-overlay');
            if (!loadingDiv) {
                loadingDiv = document.createElement('div');
                loadingDiv.className = 'loading-overlay';
                loadingDiv.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
                container.style.position = 'relative';
                container.appendChild(loadingDiv);
            }
            loadingDiv.style.display = 'flex';
        }
        
        function hideLoading(mapId) {
            const container = document.getElementById(mapId);
            if (!container) return;
            const loadingDiv = container.querySelector('.loading-overlay');
            if (loadingDiv) loadingDiv.style.display = 'none';
        }

        function exportCSV() {
            let url = "{{ route('admin.map.area') }}";
            const params = [];
            if (currentStartDate) params.push(`start_date=${currentStartDate}`);
            if (currentEndDate) params.push(`end_date=${currentEndDate}`);
            if (params.length) url += '?' + params.join('&');
            fetch(url).then(r=>r.json()).then(data=>{
                if(!data?.features){alert('Tidak ada data');return;}
                let csv="Judul,Prioritas,Skor,Latitude,Longitude,Alamat,Tanggal\n";
                data.features.forEach(f=>{
                    if(!f.geometry?.coordinates)return;
                    const[lng,lat]=f.geometry.coordinates;
                    csv+=`"${escapeHtml(f.properties.title)}","${f.properties.priority}","${f.properties.total_score||''}",${lat},${lng},"${escapeHtml(f.properties.address)||'-'}","${f.properties.created_at||'-'}"\n`;
                });
                downloadCSV(csv,'area_gelap_data.csv');
            }).catch(()=>alert('Gagal ekspor'));
        }

        function exportCSV_PJU() {
            let url = "{{ route('admin.map.gangguan') }}";
            const params = [];
            if (currentStartDate) params.push(`start_date=${currentStartDate}`);
            if (currentEndDate) params.push(`end_date=${currentEndDate}`);
            if (params.length) url += '?' + params.join('&');
            fetch(url).then(r=>r.json()).then(data=>{
                if(!data?.features){alert('Tidak ada data');return;}
                let csv="Judul,Prioritas,Skor,Latitude,Longitude,Alamat,Tanggal\n";
                data.features.forEach(f=>{
                    if(!f.geometry?.coordinates)return;
                    const[lng,lat]=f.geometry.coordinates;
                    csv+=`"${escapeHtml(f.properties.title)}","${f.properties.priority}","${f.properties.total_score||''}",${lat},${lng},"${escapeHtml(f.properties.address)||'-'}","${f.properties.created_at||'-'}"\n`;
                });
                downloadCSV(csv,'gangguan_pju_data.csv');
            }).catch(()=>alert('Gagal ekspor'));
        }

        function downloadCSV(content, filename) {
            const blob = new Blob([content], { type: 'text/csv' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = filename;
            link.click();
            URL.revokeObjectURL(link.href);
        }

        window.monthLabels = @json($monthLabels ?? []);
        window.monthlyData = @json($monthlyData ?? []);
        
        function toggleFullscreen(id) {
            const el = document.getElementById(id);
            if (!el) return;
            if (!el.classList.contains('map-fullscreen')) {
                el.classList.add('map-fullscreen');
                let btn = document.createElement('button');
                btn.className = 'map-close-btn';
                btn.innerHTML = '<i class="fas fa-times"></i>';
                btn.onclick = () => toggleFullscreen(id);
                el.appendChild(btn);
                setTimeout(() => { if (id === 'map-mcda' && mapMCDA) mapMCDA.invalidateSize(); if (id === 'map-pju-mati' && mapPJU) mapPJU.invalidateSize(); }, 300);
            } else {
                el.classList.remove('map-fullscreen');
                const btn = el.querySelector('.map-close-btn');
                if (btn) btn.remove();
                setTimeout(() => { if (id === 'map-mcda' && mapMCDA) mapMCDA.invalidateSize(); if (id === 'map-pju-mati' && mapPJU) mapPJU.invalidateSize(); }, 300);
            }
        }

        let mcdaClusterEnabled = true, pjuClusterEnabled = true;
        function toggleCluster(type) {
            if (type === 'mcda') {
                mcdaClusterEnabled = !mcdaClusterEnabled;
                const all = Object.values(mcdaMarkers).flat();
                mcdaCluster.clearLayers();
                all.forEach(m => mapMCDA.removeLayer(m));
                if (mcdaClusterEnabled) all.forEach(m => mcdaCluster.addLayer(m));
                else all.forEach(m => mapMCDA.addLayer(m));
            }
            if (type === 'pju') {
                pjuClusterEnabled = !pjuClusterEnabled;
                const all = Object.values(pjuMarkers).flat();
                pjuCluster.clearLayers();
                all.forEach(m => mapPJU.removeLayer(m));
                if (pjuClusterEnabled) all.forEach(m => pjuCluster.addLayer(m));
                else all.forEach(m => mapPJU.addLayer(m));
            }
        }

        function createHeatLegend(map) {
            const legend = L.control({ position: 'bottomright' });
            legend.onAdd = function() {
                const div = L.DomUtil.create('div', 'heatmap-legend');
                div.innerHTML = `<strong>Kepadatan Laporan</strong><div class="heat-gradient my-1"></div><div style="display:flex; justify-content:space-between; font-size:10px;"><span>🔵 Rendah</span><span>🟢</span><span>🟡</span><span>🔴 Tinggi</span></div>`;
                return div;
            };
            return legend;
        }

        function toggleHeatmap(type) {
            if (type === 'mcda') {
                if (!mcdaHeatLayer) { 
                    console.warn('MCDA Heatmap layer not ready');
                    alert('Data heatmap belum siap. Silahkan refresh halaman.');
                    return; 
                }
                if (!mcdaHeatVisible) {
                    mcdaHeatLayer.addTo(mapMCDA);
                    if (!mcdaLegend) mcdaLegend = createHeatLegend(mapMCDA);
                    mcdaLegend.addTo(mapMCDA);
                    mapMCDA.invalidateSize();
                    console.log('✅ MCDA Heatmap VISIBLE');
                } else {
                    mapMCDA.removeLayer(mcdaHeatLayer);
                    if (mcdaLegend) mcdaLegend.remove();
                    console.log('❌ MCDA Heatmap HIDDEN');
                }
                mcdaHeatVisible = !mcdaHeatVisible;
            }
            if (type === 'pju') {
                if (!pjuHeatLayer) { 
                    console.warn('PJU Heatmap layer not ready');
                    alert('Data heatmap belum siap. Silahkan refresh halaman.');
                    return; 
                }
                if (!pjuHeatVisible) {
                    pjuHeatLayer.addTo(mapPJU);
                    if (!pjuLegend) pjuLegend = createHeatLegend(mapPJU);
                    pjuLegend.addTo(mapPJU);
                    mapPJU.invalidateSize();
                    console.log('✅ PJU Heatmap VISIBLE');
                } else {
                    mapPJU.removeLayer(pjuHeatLayer);
                    if (pjuLegend) pjuLegend.remove();
                    console.log('❌ PJU Heatmap HIDDEN');
                }
                pjuHeatVisible = !pjuHeatVisible;
            }
        }
    </script>
@endpush