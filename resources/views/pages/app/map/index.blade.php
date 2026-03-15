@extends('layouts.app')

@section('content')
    <!-- HEADER -->
    <div class="map-header">
        <h5>Peta Interaktif PJU</h5>
        <p>Visualisasi data laporan penerangan jalan</p>
    </div>
    <!-- FILTER -->
    <div class="map-filter">
        <button class="filter-btn active" data-category="all">Semua</button>
        <button class="filter-btn" data-category="3">PJU Mati</button>
        <button class="filter-btn" data-category="7">Area Gelap</button>
    </div>
    <!-- MAP -->
    <div class="map-wrapper">
        <div id="map"></div>
        <!-- LEGEND FLOAT -->
        <div class="map-legend">
            <strong>Legenda</strong>
            @foreach ($categories as $category)
                <div class="legend-item">
                    <img src="{{ asset('storage/' . $category->image) }}" 
                    alt="{{ $category->name }}" class="legend-icon">
                    {{ $category->name }}
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* ===== HEADER ===== */
        .map-header {
            background: linear-gradient(135deg, #0b2a5b, #0a1f44);
            color: #fff;
            padding: 18px 16px 14px;
            border-radius: 14px;
        }

        .map-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .map-header p {
            margin: 4px 0 0;
            font-size: 13px;
            opacity: 0.85;
        }

        /* ===== FILTER ===== */
        .map-filter {
            display: flex;
            gap: 8px;
            padding: 10px 4px;
            overflow-x: auto;
        }

        .filter-btn {
            border: none;
            padding: 6px 16px;
            border-radius: 999px;
            background: #f1f3f5;
            font-size: 13px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .filter-btn.active {
            background: #0b2a5b;
            color: #fff;
        }

        /* ===== MAP ===== */
        .map-wrapper {
            position: relative;
        }

        #map {
            height: calc(100vh - 220px);
            border-radius: 16px;
            overflow: hidden;
        }

        /* ===== LEGEND ===== */
        .map-legend {
            position: absolute;
            bottom: 16px;
            left: 16px;
            background: #fff;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .map-legend strong {
            display: block;
            margin-bottom: 6px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4px;
        }

        .legend-icon {
            width: 18px;
            height: 18px;
            object-fit: contain;
        }

        /* ===== MARKER ICON ===== */
        .marker-icon {
            font-size: 18px;
        }

        .text-red {
            color: #dc2626;
        }

        .text-blue {
            color: #2563eb;
        }

        .text-yellow {
            color: #facc15;
        }

        /* ===== MOBILE SAFE ===== */
        @media (max-width: 576px) {
            #map {
                height: calc(100vh - 240px);
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            /* MAP INIT */
            const map = L.map('map', { zoomControl: false })
                .setView([-7.6904652,110.3694001], 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            /* ICON */
            function createIcon(iconUrl) {
                return L.icon({
                    iconUrl: iconUrl,
                    iconSize: [30, 30],
                    iconAnchor: [15, 30],
                    popupAnchor: [0, -30],
                });
            }


            let markers = [];

            /* FETCH DATA - HANYA LAPORAN DENGAN KOORDINAT DAN MASYARAKAT AKTIF */
            fetch("{{ route('app.map.data') }}")
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        if (!item.geometry) return;
                        const geo = JSON.parse(item.geometry);
                        const lat = geo.coordinates[1];
                        const lng = geo.coordinates[0];
                        const marker = L.marker([lat, lng], {
                            icon: createIcon(item.category_icon)
                        }).addTo(map);
                        marker.category = item.report_category_id;
                        markers.push(marker);
                        marker.bindPopup(`
                                <strong>${item.title}</strong><br>
                                <em>${item.category_name}</em><br>
                                ${item.description ?? ''}
                            `);
                    });
                })
                .catch(error => {
                    console.error('Error loading map data:', error);
                });

            /* FILTER */
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const cat = this.dataset.category;

                    markers.forEach(marker => {
                        if (cat === 'all' || marker.category == cat) {
                            map.addLayer(marker);
                        } else {
                            map.removeLayer(marker);
                        }
                    });
                });
            });

        });
    </script>
@endpush