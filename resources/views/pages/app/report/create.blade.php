@extends('layouts.no-nav')

@section('title', 'Tambah Laporan')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
/* FIX 1: Ensure map container has proper height */
#map {
    height: 450px !important;
    width: 100% !important;
    border-radius: 16px;
    margin-bottom: 6px;
    border: 1px solid #e2e8f0;
    background-color: #f0f0f0; /* Fallback background */
}

/* Ensure map tiles load properly */
.leaflet-container {
    background-color: #f0f0f0;
}

.accuracy-label {
    font-size: 12px;
    color: #64748b;
    margin-top: 8px;
    padding: 5px 10px;
    background: #f8fafc;
    border-radius: 8px;
}

.location-warning {
    color: #dc2626;
    font-size: 12px;
    margin-top: 5px;
    display: none;
    padding: 8px 12px;
    background: #fee2e2;
    border-radius: 8px;
}

.location-warning.show {
    display: block;
}

.location-valid {
    color: #10b981;
    font-size: 12px;
    margin-top: 5px;
    display: none;
    padding: 8px 12px;
    background: #d1fae5;
    border-radius: 8px;
}

.location-valid.show {
    display: block;
}

.btn-submit:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    background-color: #94a3b8;
}

.current-location-btn {
    margin-bottom: 10px;
}

.coord-info {
    font-size: 11px;
    color: #64748b;
    margin-top: 5px;
    text-align: center;
}

/* FIX 2: Better image preview styling */
.image-preview-wrapper {
    position: relative;
    cursor: pointer;
}

#image-preview {
    width: 100%;
    max-height: 260px;
    object-fit: cover;
    cursor: pointer;
    transition: opacity 0.3s;
}

#image-preview:hover {
    opacity: 0.9;
}

#image-placeholder {
    cursor: pointer;
    transition: all 0.3s;
}

#image-placeholder:hover {
    background-color: #e9ecef;
    border-color: #0d6efd !important;
}

/* Camera button styling */
.camera-button {
    margin-top: 8px;
}

@media (max-width: 768px) {
    #map {
        height: 350px !important;
    }
}
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<h3 class="mb-3">Laporkan segera masalahmu di sini!</h3>
<p class="text-description mb-4">
    Isi form dengan benar agar laporan dapat diverifikasi dan ditangani dengan cepat.
</p>

<form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data" id="reportForm">
@csrf

<input type="hidden" id="lat" name="latitude">
<input type="hidden" id="lng" name="longitude">
<input type="hidden" id="is_in_sleman" name="is_in_sleman" value="0">

<div class="mb-3">
    <label class="form-label">Judul Laporan <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" placeholder="Contoh: LPJU Rusak di Jalan Kaliurang" required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori Laporan <span class="text-danger">*</span></label>
    <select name="report_category_id" class="form-select" required>
        <option value="" selected disabled>-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>

{{-- BUKTI LAPORAN --}}
<div class="mb-3">
    <label class="form-label">
        Bukti Laporan
        <span class="text-danger">*</span>
    </label>

    {{-- FIX 3: Add camera capture button --}}
    <!--<div class="mb-2">-->
    <!--    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="captureFromCamera()">-->
    <!--        <i class="fas fa-camera"></i> Ambil Foto-->
    <!--    </button>-->
    <!--    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="uploadFromGallery()">-->
    <!--        <i class="fas fa-folder-open"></i> Pilih dari Galeri-->
    <!--    </button>-->
    <!--    <small class="text-muted ms-2">Format: JPG/PNG, Max 5MB</small>-->
    <!--</div>-->

    {{-- hidden input --}}
    <input
        type="file"
        id="image"
        name="image"
        accept="image/*"
        required
        style="display:none"
    >

    {{-- preview image --}}
    <div class="image-preview-wrapper">
        <img
            id="image-preview"
            class="img-fluid rounded-3 border"
            style="
                width: 100%;
                max-height: 260px;
                object-fit: cover;
                display: none;
                cursor: pointer;
            "
            alt="Preview foto laporan"
        >

        <div
            id="image-placeholder"
            class="text-center text-muted py-4 border rounded-3"
            style="cursor: pointer;"
        >
            <i class="fas fa-camera fa-2x mb-2"></i>
            <div>
                Belum ada foto laporan
            </div>
            <small>
                Klik untuk mengambil atau memilih foto
            </small>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi Laporan <span class="text-danger">*</span></label>
    <textarea name="description" rows="4" class="form-control" 
        placeholder="Ceritakan secara detail masalah yang terjadi..." required></textarea>
</div>

<div class="mb-3">
    <label class="form-label d-block">
        Lokasi Kejadian <span class="text-danger">*</span>
    </label>

    <div class="current-location-btn">
        <button type="button" class="btn btn-outline-primary" onclick="getCurrentLocation()">
            <i class="fas fa-location-crosshairs"></i> Ambil Lokasi
        </button>
    </div>
    <br>

    {{-- FIX 4: Add a wrapper to ensure map renders properly --}}
    <div id="map-wrapper">
        <div id="map"></div>
    </div>
    
    <div id="accuracy" class="accuracy-label">
        <i class="fas fa-info-circle"></i> Klik tombol di atas atau klik peta untuk memilih lokasi
    </div>
    
    <div class="coord-info mt-2">
        <i class="fas fa-map-pin"></i> Koordinat: <span id="coord-display">Belum dipilih</span>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Alamat Lengkap</label>
    <textarea id="address" name="address" rows="3" class="form-control" 
        placeholder="Alamat akan terisi otomatis setelah memilih lokasi" required></textarea>
</div>

<button type="submit" class="btn btn-primary w-100 mt-3 btn-submit" id="submitBtn" disabled>
    <i class="fas fa-paper-plane"></i> Kirim Laporan
</button>

</form>

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// Use an IIFE to avoid variable conflicts
(function() {
    // Check if map is already initialized
    if (window.reportMapInitialized) {
        console.log('Map already initialized, skipping...');
        return;
    }
    
    // Mark that we're initializing
    window.reportMapInitialized = true;
    
    // Use unique variable names with a prefix to avoid conflicts
    let reportMap = null;
    let reportMarker = null;
    let reportAccuracyCircle = null;
    let reportSlemanBoundary = null;
    let reportSlemanPolygon = null;
    let reportIsBoundaryLoaded = false;
    let reportValidationWarningDiv = null;
    let reportValidationValidDiv = null;
    
    // FIX 5: Function to capture from camera
    window.captureFromCamera = function() {
        const imageInput = document.getElementById('image');
        // Set capture attribute to enable camera
        imageInput.setAttribute('capture', 'environment');
        imageInput.click();
        // Remove capture attribute after selection to allow gallery selection later
        setTimeout(() => {
            imageInput.removeAttribute('capture');
        }, 100);
    }
    
    // FIX 6: Function to upload from gallery
    window.uploadFromGallery = function() {
        const imageInput = document.getElementById('image');
        imageInput.removeAttribute('capture');
        imageInput.click();
    }
    
    // Function to check if point is inside polygon (Ray casting algorithm)
    function isPointInPolygon(point, polygon) {
        const x = point[0]; // latitude
        const y = point[1]; // longitude
        let inside = false;
        
        for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
            const xi = polygon[i][0], yi = polygon[i][1];
            const xj = polygon[j][0], yj = polygon[j][1];
            
            const intersect = ((yi > y) != (yj > y))
                && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
            if (intersect) inside = !inside;
        }
        
        return inside;
    }
    
    // Function to clear all validation messages
    function clearValidationMessages() {
        if (reportValidationValidDiv) {
            reportValidationValidDiv.classList.remove('show');
            reportValidationValidDiv.innerHTML = '';
        }
        if (reportValidationWarningDiv) {
            reportValidationWarningDiv.classList.remove('show');
            reportValidationWarningDiv.innerHTML = '';
        }
    }
    
    // Enhanced reverse geocoding with explicit Sleman Regency detection
    async function updateAddressWithValidation(lat, lng) {
        const addressField = document.getElementById('address');
        const submitBtn = document.getElementById('submitBtn');
        const isInSlemanInput = document.getElementById('is_in_sleman');
        
        // Clear previous messages first
        clearValidationMessages();
        
        // First, check polygon boundary (fast)
        let isInsidePolygon = false;
        if (reportSlemanBoundary && reportSlemanBoundary.length > 0) {
            isInsidePolygon = isPointInPolygon([lat, lng], reportSlemanBoundary);
        }
        
        // Show initial state based on polygon if available
        if (reportIsBoundaryLoaded && reportSlemanBoundary && reportSlemanBoundary.length > 0) {
            if (isInsidePolygon) {
                isInSlemanInput.value = '1';
                submitBtn.disabled = false;
            } else {
                isInSlemanInput.value = '0';
                submitBtn.disabled = true;
            }
        }
        
        // Perform reverse geocoding with explicit Sleman Regency detection
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&accept-language=id`);
            const data = await response.json();
            
            let fullAddress = data.display_name || `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            let isSlemanByAddress = false;
            
            // Check address components for Sleman Regency
            if (data.address) {
                const county = data.address.county || '';
                const district = data.address.district || '';
                const city = data.address.city || '';
                
                // Sleman Regency bisa muncul di county, district, atau city
                const slemanKeywords = ['sleman', 'kabupaten sleman', 'sleman regency'];
                const addressString = `${county} ${district} ${city}`.toLowerCase();
                
                for (const keyword of slemanKeywords) {
                    if (addressString.includes(keyword)) {
                        isSlemanByAddress = true;
                        break;
                    }
                }
                
                // Also check full display name
                if (fullAddress.toLowerCase().includes('sleman') || fullAddress.toLowerCase().includes('kabupaten sleman')) {
                    isSlemanByAddress = true;
                }
                
                // Enhanced formatting: add "Sleman Regency" explicitly if detected
                if (isSlemanByAddress && !fullAddress.toLowerCase().includes('sleman regency') && !fullAddress.toLowerCase().includes('kabupaten sleman')) {
                    fullAddress = `${fullAddress}, Sleman Regency`;
                }
            }
            
            // Combine validation: must be inside polygon AND address confirms Sleman
            let isValidLocation = false;
            let validationMessage = '';
            
            if (reportIsBoundaryLoaded && reportSlemanBoundary && reportSlemanBoundary.length > 0) {
                if (isInsidePolygon && isSlemanByAddress) {
                    isValidLocation = true;
                    validationMessage = 'Lokasi valid di Kabupaten Sleman (sesuai batas wilayah & alamat)';
                } else if (isInsidePolygon && !isSlemanByAddress) {
                    isValidLocation = false;
                    validationMessage = 'Lokasi berada dalam batas Sleman, tetapi alamat tidak terdeteksi sebagai Sleman. Verifikasi manual diperlukan.';
                    fullAddress = `${fullAddress} (Periksa: alamat mungkin tidak mencerminkan Sleman)`;
                } else if (!isInsidePolygon && isSlemanByAddress) {
                    isValidLocation = false;
                    validationMessage = 'Alamat menunjukkan Sleman, tetapi koordinat berada di luar batas wilayah. Pilih lokasi yang tepat.';
                } else {
                    isValidLocation = false;
                    validationMessage = 'Lokasi di luar Kabupaten Sleman. Hanya laporan dalam wilayah Sleman yang dapat diproses.';
                }
            } else {
                // Fallback when boundary not loaded yet: rely on address only
                isValidLocation = isSlemanByAddress;
                validationMessage = isValidLocation ? 
                    'Berdasarkan alamat, lokasi terdeteksi di Sleman (validasi batas sedang dimuat)' : 
                    'Alamat tidak terdeteksi di Kabupaten Sleman. Pastikan lokasi benar.';
            }
            
            // Update UI based on validation - ensure only one message shows
            if (isValidLocation) {
                submitBtn.disabled = false;
                isInSlemanInput.value = '1';
                if (reportMarker) {
                    reportMarker.setIcon(L.icon({
                        iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41]
                    }));
                }
                
                // Show only valid message
                if (reportValidationValidDiv) {
                    reportValidationValidDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${validationMessage}`;
                    reportValidationValidDiv.classList.add('show');
                }
                if (reportValidationWarningDiv) {
                    reportValidationWarningDiv.classList.remove('show');
                }
            } else {
                submitBtn.disabled = true;
                isInSlemanInput.value = '0';
                if (reportMarker) {
                    reportMarker.setIcon(L.icon({
                        iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41]
                    }));
                }
                
                // Show only warning message
                if (reportValidationWarningDiv) {
                    reportValidationWarningDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${validationMessage}`;
                    reportValidationWarningDiv.classList.add('show');
                }
                if (reportValidationValidDiv) {
                    reportValidationValidDiv.classList.remove('show');
                }
            }
            
            // Set address field
            addressField.value = fullAddress;
            
        } catch (error) {
            console.error('Reverse geocoding error:', error);
            addressField.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)} (Gagal mengambil alamat)`;
            
            // Fallback to polygon validation only
            if (reportIsBoundaryLoaded && reportSlemanBoundary && reportSlemanBoundary.length > 0) {
                const isValid = isPointInPolygon([lat, lng], reportSlemanBoundary);
                if (isValid) {
                    submitBtn.disabled = false;
                    isInSlemanInput.value = '1';
                    // Show only valid message
                    if (reportValidationValidDiv) {
                        reportValidationValidDiv.innerHTML = `<i class="fas fa-check-circle"></i> ✓ Lokasi dalam batas Sleman (validasi alamat sementara tidak tersedia)`;
                        reportValidationValidDiv.classList.add('show');
                    }
                    if (reportValidationWarningDiv) {
                        reportValidationWarningDiv.classList.remove('show');
                    }
                } else {
                    submitBtn.disabled = true;
                    isInSlemanInput.value = '0';
                    // Show only warning message
                    if (reportValidationWarningDiv) {
                        reportValidationWarningDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ❌ Lokasi di luar batas Kabupaten Sleman.`;
                        reportValidationWarningDiv.classList.add('show');
                    }
                    if (reportValidationValidDiv) {
                        reportValidationValidDiv.classList.remove('show');
                    }
                }
            }
        }
    }
    
    // Validate location and update UI
    function validateLocation(lat, lng) {
        const coordDisplay = document.getElementById('coord-display');
        coordDisplay.innerHTML = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        updateAddressWithValidation(lat, lng);
    }
    
    // Load GeoJSON boundary file
    async function loadSlemanBoundary() {
        try {
            const response = await fetch('/data/batas-sleman.geojson');
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: File not found`);
            }
            
            const geojson = await response.json();
            
            // Extract coordinates from GeoJSON
            if (geojson.features && geojson.features.length > 0) {
                const feature = geojson.features[0];
                
                if (feature.geometry.type === 'Polygon') {
                    reportSlemanBoundary = feature.geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
                } else if (feature.geometry.type === 'MultiPolygon') {
                    // Take the first polygon of the multipolygon
                    reportSlemanBoundary = feature.geometry.coordinates[0][0].map(coord => [coord[1], coord[0]]);
                }
            }
            
            if (!reportSlemanBoundary || reportSlemanBoundary.length === 0) {
                throw new Error('No valid boundary coordinates found');
            }
            
            // Add polygon to map
            if (reportMap && reportSlemanBoundary) {
                if (reportSlemanPolygon) {
                    reportMap.removeLayer(reportSlemanPolygon);
                }
                
                reportSlemanPolygon = L.polygon(reportSlemanBoundary, {
                    color: '#0b5e2a',
                    weight: 3,
                    fillColor: '#0b5e2a',
                    fillOpacity: 0.15,
                    opacity: 0.8
                }).addTo(reportMap);
                
                // Fit map to boundary bounds
                const bounds = L.latLngBounds(reportSlemanBoundary);
                reportMap.fitBounds(bounds);
                
                reportIsBoundaryLoaded = true;
                // console.log(`✓ Sleman boundary loaded: ${reportSlemanBoundary.length} points`);
                
                
                // Initial validation with center point
                const center = bounds.getCenter();
                validateLocation(center.lat, center.lng);
                
                document.getElementById('lat').value = center.lat;
                document.getElementById('lng').value = center.lng;
                reportMarker.setLatLng(center);
            }
            
        } catch (error) {
            console.error('Error loading boundary:', error);
            // Set default view to Sleman area
            if (reportMap) {
                reportMap.setView([-7.68, 110.41], 11);
            }
            reportIsBoundaryLoaded = true;
        }
    }
    
    // Get current location
    window.getCurrentLocation = function() {
        if (!navigator.geolocation) {
            alert("Browser Anda tidak mendukung GPS");
            return;
        }
        
        const accuracyElement = document.getElementById('accuracy');
        accuracyElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil lokasi...';
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const accuracy = position.coords.accuracy;
                
                reportMarker.setLatLng([lat, lng]);
                reportAccuracyCircle.setLatLng([lat, lng]);
                reportAccuracyCircle.setRadius(accuracy);
                reportMap.setView([lat, lng], 15);
                
                validateLocation(lat, lng);
                
                document.getElementById('lat').value = lat;
                document.getElementById('lng').value = lng;
                
                let accuracyText = `Akurasi: ±${Math.round(accuracy)} meter`;
                accuracyElement.innerHTML = `<i class="fas fa-crosshairs"></i> ${accuracyText}`;
            },
            function(error) {
                let message = "Gagal mendapatkan lokasi. Pastikan GPS aktif.";
                if (error.code === error.PERMISSION_DENIED) {
                    message = "Izin lokasi ditolak. Silakan izinkan akses lokasi.";
                } else if (error.code === error.TIMEOUT) {
                    message = "Waktu habis. Pastikan sinyal GPS kuat.";
                }
                accuracyElement.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
                alert(message);
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    };
    
    // Initialize map
    document.addEventListener("DOMContentLoaded", function() {
        // Check if map is already initialized
        if (window.reportMapInstance) {
            console.log('Map already initialized, skipping...');
            return;
        }
        
        // FIX 7: Ensure map container exists before initializing
        const mapContainer = document.getElementById('map');
        if (!mapContainer) {
            console.error('Map container not found!');
            return;
        }
        
        // Initialize map with Sleman center
        reportMap = L.map('map').setView([-7.68, 110.41], 11);
        window.reportMapInstance = reportMap; // Store reference to prevent reinitialization
        
        // FIX 8: Add tile layer with error handling
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19,
            errorTileUrl: 'https://via.placeholder.com/256?text=Map+Error' // Fallback for tile errors
        }).addTo(reportMap);
        
        // Add marker (draggable)
        reportMarker = L.marker([-7.68, 110.41], { draggable: true }).addTo(reportMap);
        
        // Add accuracy circle
        reportAccuracyCircle = L.circle([-7.68, 110.41], {
            radius: 0,
            color: '#3b82f6',
            weight: 2,
            fillColor: '#3b82f6',
            fillOpacity: 0.1
        }).addTo(reportMap);
        
        // Create validation message divs after map container
        const coordInfo = document.querySelector('.coord-info');
        if (coordInfo) {
            reportValidationWarningDiv = document.createElement('div');
            reportValidationWarningDiv.className = 'location-warning';
            reportValidationValidDiv = document.createElement('div');
            reportValidationValidDiv.className = 'location-valid';
            coordInfo.parentNode.insertBefore(reportValidationWarningDiv, coordInfo.nextSibling);
            coordInfo.parentNode.insertBefore(reportValidationValidDiv, reportValidationWarningDiv.nextSibling);
        }
        
        // FIX 9: Trigger map resize after initialization to ensure proper rendering
        setTimeout(() => {
            if (reportMap) {
                reportMap.invalidateSize();
            }
        }, 100);
        
        // Load boundary from GeoJSON
        loadSlemanBoundary();
        
        // Marker drag event
        reportMarker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            validateLocation(pos.lat, pos.lng);
            reportAccuracyCircle.setLatLng([pos.lat, pos.lng]).setRadius(5);
            document.getElementById('lat').value = pos.lat;
            document.getElementById('lng').value = pos.lng;
            document.getElementById('accuracy').innerHTML = '<i class="fas fa-map-marker-alt"></i> Lokasi diatur manual';
        });
        
        // Map click event
        reportMap.on('click', function(e) {
            reportMarker.setLatLng(e.latlng);
            validateLocation(e.latlng.lat, e.latlng.lng);
            reportAccuracyCircle.setLatLng(e.latlng).setRadius(5);
            document.getElementById('lat').value = e.latlng.lat;
            document.getElementById('lng').value = e.latlng.lng;
            document.getElementById('accuracy').innerHTML = '<i class="fas fa-mouse-pointer"></i> Lokasi dipilih dari peta';
        });
        
        // Form validation before submit
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            const lat = parseFloat(document.getElementById('lat').value);
            const lng = parseFloat(document.getElementById('lng').value);
            const isInSlemanVal = document.getElementById('is_in_sleman').value;
            
            if (isNaN(lat) || isNaN(lng)) {
                e.preventDefault();
                alert('Silakan pilih lokasi terlebih dahulu dengan mengklik peta atau menggunakan tombol "Ambil Lokasi"');
                return false;
            }
            
            if (!reportIsBoundaryLoaded) {
                e.preventDefault();
                alert('Sistem masih memuat data wilayah. Silakan tunggu sebentar atau refresh halaman.');
                return false;
            }
            
            if (isInSlemanVal !== '1') {
                e.preventDefault();
                alert('⚠️ Laporan hanya dapat dibuat untuk lokasi di Kabupaten Sleman!\n\nPastikan Anda memilih lokasi yang berada di dalam batas wilayah Sleman (area hijau pada peta) dan alamat lengkap menunjukkan "Sleman Regency".');
                return false;
            }
            
            // Show loading on submit button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim laporan...';
            submitBtn.disabled = true;
        });
        
        // FIX 10: Image upload handler with improved functionality
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const imagePlaceholder = document.getElementById('image-placeholder');
        
        // Click on preview to trigger file input
        if (imagePreview) {
            imagePreview.addEventListener('click', function() {
                uploadFromGallery();
            });
        }
        
        if (imagePlaceholder) {
            imagePlaceholder.addEventListener('click', function() {
                uploadFromGallery();
            });
        }
        
        // Handle file selection
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                if (!file.type.match('image/jpeg') && !file.type.match('image/png') && !file.type.match('image/jpg')) {
                    alert('Format file harus JPG atau PNG');
                    imageInput.value = '';
                    if (imagePreview) imagePreview.style.display = 'none';
                    if (imagePlaceholder) imagePlaceholder.style.display = 'block';
                    return;
                }
                
                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB');
                    imageInput.value = '';
                    if (imagePreview) imagePreview.style.display = 'none';
                    if (imagePlaceholder) imagePlaceholder.style.display = 'block';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (imagePreview) {
                        imagePreview.src = event.target.result;
                        imagePreview.style.display = 'block';
                    }
                    if (imagePlaceholder) {
                        imagePlaceholder.style.display = 'none';
                    }
                };
                reader.readAsDataURL(file);
            } else {
                if (imagePreview) {
                    imagePreview.style.display = 'none';
                    imagePreview.src = '';
                }
                if (imagePlaceholder) {
                    imagePlaceholder.style.display = 'block';
                }
            }
        });
        
        // Load image from localStorage
        const imageBase64 = localStorage.getItem('image');
        if (imageBase64 && imagePreview && imagePlaceholder) {
            try {
                imagePreview.src = imageBase64;
                imagePreview.style.display = 'block';
                if (imagePlaceholder) imagePlaceholder.style.display = 'none';
                
                // Convert base64 to file for form submission
                fetch(imageBase64)
                    .then(res => res.blob())
                    .then(blob => {
                        const file = new File([blob], 'image.jpg', { type: 'image/jpeg' });
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        imageInput.files = dt.files;
                    })
                    .catch(err => console.error("Gagal load image dari localStorage", err));
            } catch (err) {
                console.error("Gagal load image dari localStorage", err);
            }
        }
    });
    
    // FIX 11: Additional function to handle map resize on window resize
    window.addEventListener('resize', function() {
        if (reportMap) {
            setTimeout(() => {
                reportMap.invalidateSize();
            }, 100);
        }
    });
    
})(); // End of IIFE
</script>
@endsection