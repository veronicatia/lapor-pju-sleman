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
    <div id="imageModal"
     style="
        display:none;
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.9);
        z-index:9999;
        justify-content:center;
        align-items:center;
     "
     onclick="closeImageModal()">

    <img
        id="modalImage"
        style="
            max-width:95%;
            max-height:95%;
            border-radius:10px;
            box-shadow:0 4px 20px rgba(0,0,0,0.5);
        "
    >

</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />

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
            height: calc(100vh - 300px);
            border-radius: 16px;
            overflow: hidden;
        }

        /* ===== LEGEND ===== */
        .map-legend {
            position: absolute;
            top: 16px;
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

        /* ===== CLUSTER CUSTOM STYLES ===== */
        .marker-cluster-custom {
            background-color: #0b2a5b;
            border-radius: 50%;
            color: #fff;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        .marker-cluster-custom div {
            background-color: #1e3a8a;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        /* ===== SLEMAN BOUNDARY STYLE ===== */
        .sleman-boundary {
            color: #0b5e2a;
            weight: 3;
            fillColor: #0b5e2a;
            fillOpacity: 0.1;
            opacity: 0.8;
        }

        /* ===== MOBILE SAFE ===== */
        @media (max-width: 576px) {
            #map {
                height: calc(100vh - 230px);
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            /* MAP INIT */
            const map = L.map('map', { zoomControl: false })
                .setView([-7.6904652, 110.3694001], 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.control.zoom({ position: 'bottomright' }).addTo(map);

            /* VARIABLES FOR BOUNDARY */
            let slemanBoundary = null;
            let slemanPolygon = null;

            /* LOAD SLEMAN BOUNDARY FROM GEOJSON */
            async function loadSlemanBoundary() {
                try {
                    const response = await fetch('/data/batas-sleman.geojson');
                    
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: File not found`);
                    }
                    
                    const geojson = await response.json();
                    
                    // Extract coordinates and add to map
                    if (geojson.features && geojson.features.length > 0) {
                        const feature = geojson.features[0];
                        
                        let boundaryCoordinates = [];
                        
                        if (feature.geometry.type === 'Polygon') {
                            boundaryCoordinates = feature.geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
                        } else if (feature.geometry.type === 'MultiPolygon') {
                            // Take the first polygon of the multipolygon
                            boundaryCoordinates = feature.geometry.coordinates[0][0].map(coord => [coord[1], coord[0]]);
                        }
                        
                        if (boundaryCoordinates.length > 0) {
                            // Add polygon to map
                            slemanPolygon = L.polygon(boundaryCoordinates, {
                                color: '#0b5e2a',
                                weight: 3,
                                fillColor: '#0b5e2a',
                                fillOpacity: 0.15,
                                opacity: 0.8,
                                className: 'sleman-boundary'
                            }).addTo(map);
                            
                            // Add tooltip
                            slemanPolygon.bindTooltip('Kabupaten Sleman', {
                                permanent: false,
                                direction: 'center',
                                className: 'sleman-tooltip'
                            });
                            
                            // Fit map to boundary bounds
                            const bounds = L.latLngBounds(boundaryCoordinates);
                            map.fitBounds(bounds);
                            
                            console.log('✓ Sleman boundary loaded successfully');
                        }
                    }
                    
                } catch (error) {
                    console.error('Error loading Sleman boundary:', error);
                    // If boundary fails to load, show default view
                    map.setView([-7.68, 110.41], 11);
                }
            }

            /* ICON */
            function createIcon(iconUrl) {
                return L.icon({
                    iconUrl: iconUrl,
                    iconSize: [30, 30],
                    iconAnchor: [15, 30],
                    popupAnchor: [0, -30],
                });
            }

            /* INISIALISASI MARKER CLUSTER */
            const allMarkers = L.markerClusterGroup({
                iconCreateFunction: function(cluster) {
                    const count = cluster.getChildCount();
                    return L.divIcon({
                        html: '<div><span>' + count + '</span></div>',
                        className: 'marker-cluster-custom',
                        iconSize: L.point(34, 34)
                    });
                },
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false,
                zoomToBoundsOnClick: true,
                maxClusterRadius: 50 // Jarak maksimal marker untuk di-cluster (dalam pixel)
            });

            // Objek untuk menyimpan marker berdasarkan kategori
            const markersByCategory = {
                all: L.markerClusterGroup({
                    iconCreateFunction: function(cluster) {
                        const count = cluster.getChildCount();
                        return L.divIcon({
                            html: '<div><span>' + count + '</span></div>',
                            className: 'marker-cluster-custom',
                            iconSize: L.point(34, 34)
                        });
                    }
                })
            };

            let allMarkersList = []; // Untuk menyimpan semua marker beserta kategorinya

            /* FETCH DATA - HANYA LAPORAN DENGAN KOORDINAT DAN MASYARAKAT AKTIF */
            fetch("{{ route('app.map.data') }}")
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        if (!item.geometry) return;
                        
                        const geo = JSON.parse(item.geometry);
                        const lat = geo.coordinates[1];
                        const lng = geo.coordinates[0];
                        
                        // Buat marker
                        const marker = L.marker([lat, lng], {
                            icon: createIcon(item.category_icon)
                        });
                        
                        // Simpan data kategori ke marker
                        marker.category = item.report_category_id;
                        
                        // Tambahkan popup
                        marker.bindPopup(`

<div style="
    display:flex;
    gap:10px;
    width:260px;
">

    ${
        item.image
        ? `
        <img
            src="${item.image}"
            onclick="openImageModal('${item.image}')"
            style="
                width:80px;
                height:100px;
                object-fit:cover;
                border-radius:8px;
                cursor:pointer;
                flex-shrink:0;
            "
        >
        `
        : ""
    }

    <div style="
        flex:1;
        font-size:12px;
        line-height:1.3;
    ">

        <strong style="
            font-size:13px;
            display:block;
        ">
            ${item.title}
        </strong>

        <span style="
            color:#0b2a5b;
            font-weight:500;
            font-size:12px;
        ">
            ${item.category_name}
        </span>

        <div style="
            margin-top:4px;
            color:#555;
        ">
            ${item.description ?? ""}
        </div>

        <div style="
            margin-top:6px;
            font-size:11px;
            color:#333;
        ">
            📍 ${item.address ?? "-"}
        </div>

        <div style="
            font-size:10px;
            color:#888;
            margin-top:2px;
        ">
            ${item.created_at ?? ""}
        </div>

    </div>

</div>

`);
                        // Tambahkan ke array semua marker
                        allMarkersList.push(marker);
                        
                        // Tambahkan ke cluster "all"
                        markersByCategory.all.addLayer(marker);
                        
                        // Buat cluster per kategori jika belum ada
                        if (!markersByCategory[item.report_category_id]) {
                            markersByCategory[item.report_category_id] = L.markerClusterGroup({
                                iconCreateFunction: function(cluster) {
                                    const count = cluster.getChildCount();
                                    return L.divIcon({
                                        html: '<div><span>' + count + '</span></div>',
                                        className: 'marker-cluster-custom',
                                        iconSize: L.point(34, 34)
                                    });
                                }
                            });
                        }
                        
                        // Tambahkan marker ke cluster kategorinya
                        markersByCategory[item.report_category_id].addLayer(marker);
                    });
                    
                    // Tampilkan semua marker di awal
                    map.addLayer(markersByCategory.all);
                })
                .catch(error => {
                    console.error('Error loading map data:', error);
                });

            /* FILTER MENGGUNAKAN CLUSTER */
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const cat = this.dataset.category;
                    
                    // Hapus semua cluster dari map
                    if (map.hasLayer(markersByCategory.all)) {
                        map.removeLayer(markersByCategory.all);
                    }
                    
                    // Hapus cluster kategori dari map
                    Object.keys(markersByCategory).forEach(key => {
                        if (key !== 'all' && map.hasLayer(markersByCategory[key])) {
                            map.removeLayer(markersByCategory[key]);
                        }
                    });
                    
                    // Tambahkan cluster yang sesuai dengan filter
                    if (cat === 'all') {
                        map.addLayer(markersByCategory.all);
                    } else if (markersByCategory[cat]) {
                        map.addLayer(markersByCategory[cat]);
                    }
                });
            });

            // Fungsi untuk mencari lokasi user (opsional)
            function locateUser() {
                map.locate({setView: true, maxZoom: 16});
            }

            // Event ketika lokasi user ditemukan
            map.on('locationfound', function(e) {
                L.marker(e.latlng, {
                    icon: L.divIcon({
                        html: '<i class="fas fa-circle text-blue" style="font-size: 16px;"></i>',
                        className: 'marker-icon'
                    })
                }).addTo(map)
                .bindPopup('Lokasi Anda saat ini')
                .openPopup();
            });

            // Event ketika lokasi user tidak ditemukan
            map.on('locationerror', function(e) {
                console.log('Location access denied or not available');
            });

            // Load Sleman boundary after map is initialized
            loadSlemanBoundary();

        });

        // Global functions for image modal
        function openImageModal(src) {
            const modal = document.getElementById("imageModal");
            const img = document.getElementById("modalImage");
            img.src = src;
            modal.style.display = "flex";
        }

        function closeImageModal() {
            document.getElementById("imageModal").style.display = "none";
        }
    </script>
    
    <!-- Font Awesome untuk ikon (jika diperlukan) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush