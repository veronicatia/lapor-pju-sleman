@extends('layouts.no-nav')

@section('title', 'Tambah Laporan')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
#map {
    height: 300px;
    border-radius: 16px;
    margin-bottom: 6px;
}
.accuracy-label {
    font-size: 12px;
    color: #64748b;
}
</style>
@endpush

@section('content')
<h3 class="mb-3">Laporkan segera masalahmu di sini!</h3>

<p class="text-description">
    Isi form dengan benar agar laporan dapat diverifikasi dan ditangani.
</p>

<form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="hidden" id="lat" name="latitude">
<input type="hidden" id="lng" name="longitude">

{{-- JUDUL --}}
<div class="mb-3">
    <label class="form-label">Judul Laporan</label>
    <input type="text" name="title" class="form-control">
</div>

{{-- KATEGORI --}}
<div class="mb-3">
    <label class="form-label">Kategori Laporan</label>
    <select name="report_category_id" class="form-control">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>

{{-- IMAGE --}}
<div class="mb-3">
    <label class="form-label">Bukti Laporan</label>
    <input type="file" id="image" name="image" class="form-control" style="display:none">
    <img id="image-preview" class="img-fluid rounded-2 border">
</div>

{{-- DESKRIPSI --}}
<div class="mb-3">
    <label class="form-label">Ceritakan Laporan Kamu</label>
    <textarea name="description" rows="4" class="form-control"></textarea>
</div>

{{-- MAP --}}
<div class="mb-3">
    <label class="form-label">Lokasi Laporan</label>
    <div id="map"></div>
    <div id="accuracy" class="accuracy-label">Akurasi lokasi: -</div>
</div>

{{-- ALAMAT --}}
<div class="mb-3">
    <label class="form-label">Alamat Lengkap</label>
    <textarea id="address" name="address" rows="3" class="form-control"
        placeholder="Alamat akan terisi otomatis"></textarea>
</div>

<button class="btn btn-primary w-100 mt-2">Laporkan</button>
</form>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const latInput = document.getElementById('lat');
    const lngInput = document.getElementById('lng');
    const addressInput = document.getElementById('address');
    const accuracyText = document.getElementById('accuracy');

    let lat = -7.7956;
    let lng = 110.3695;

    const map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    const accuracyCircle = L.circle([lat, lng], {
        radius: 0,
        color: '#0b2a5b',
        fillColor: '#0b2a5b',
        fillOpacity: 0.15
    }).addTo(map);

    function setLatLng(lat, lng) {
        latInput.value = lat;
        lngInput.value = lng;
    }

    // Reverse Geocoding (alamat otomatis)
    function updateAddress(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data.display_name) {
                    addressInput.value = data.display_name;
                }
            });
    }

    setLatLng(lat, lng);
    updateAddress(lat, lng);

    // GPS
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => {
                lat = pos.coords.latitude;
                lng = pos.coords.longitude;
                const accuracy = pos.coords.accuracy;

                marker.setLatLng([lat, lng]);
                accuracyCircle.setLatLng([lat, lng]);
                accuracyCircle.setRadius(accuracy);

                map.setView([lat, lng], 17);
                setLatLng(lat, lng);
                updateAddress(lat, lng);

                accuracyText.innerText = `Akurasi lokasi: ± ${Math.round(accuracy)} meter`;
            },
            () => accuracyText.innerText = 'Lokasi diatur manual'
        );
    }

    // Drag marker
    marker.on('dragend', e => {
        const pos = e.target.getLatLng();
        setLatLng(pos.lat, pos.lng);
        accuracyCircle.setLatLng(pos);
        accuracyCircle.setRadius(5);
        updateAddress(pos.lat, pos.lng);
        accuracyText.innerText = 'Lokasi diatur manual';
    });

    // Klik peta
    map.on('click', e => {
        marker.setLatLng(e.latlng);
        setLatLng(e.latlng.lat, e.latlng.lng);
        accuracyCircle.setLatLng(e.latlng);
        accuracyCircle.setRadius(5);
        updateAddress(e.latlng.lat, e.latlng.lng);
        accuracyText.innerText = 'Lokasi diatur manual';
    });
});
</script>

<script>
/* IMAGE FROM LOCAL STORAGE */
const imageBase64 = localStorage.getItem('image');
if (imageBase64) {
    const byteString = atob(imageBase64.split(',')[1]);
    const ab = new ArrayBuffer(byteString.length);
    const ia = new Uint8Array(ab);

    for (let i = 0; i < byteString.length; i++) {
        ia[i] = byteString.charCodeAt(i);
    }

    const blob = new Blob([ab], { type: 'image/jpeg' });
    const file = new File([blob], 'image.jpg', { type: 'image/jpeg' });

    const input = document.getElementById('image');
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;

    document.getElementById('image-preview').src = URL.createObjectURL(file);
}
</script>
@endsection
