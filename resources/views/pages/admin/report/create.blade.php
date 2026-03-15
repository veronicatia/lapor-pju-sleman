@extends('layouts.admin')

@section('title', 'Tambah Data Laporan')

@section('content')
<a href="{{ route('admin.report.index') }}" class="btn btn-danger mb-3">Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Data Laporan</h6>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.report.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- KODE --}}
            <div class="form-group">
                <label>Kode</label>
                <input type="text" class="form-control" value="AUTO" disabled>
            </div>

            {{-- PELAPOR --}}
            <div class="form-group">
                <label>Pelapor / Masyarakat</label>
                <select name="resident_id" class="form-control @error('resident_id') is-invalid @enderror">
                    @foreach ($residents as $resident)
                        @if ($resident->user)
                            <option value="{{ $resident->id }}" @selected(old('resident_id') == $resident->id)>
                                {{ $resident->user->email }} - {{ $resident->user->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('resident_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- KATEGORI --}}
            <div class="form-group">
                <label>Kategori Laporan</label>
                <select name="report_category_id" class="form-control @error('report_category_id') is-invalid @enderror">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('report_category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('report_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- JUDUL --}}
            <div class="form-group">
                <label>Judul Laporan</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- DESKRIPSI --}}
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="4"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- IMAGE --}}
            <div class="form-group">
                <label>Bukti Laporan</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- MAP --}}
            <div class="form-group">
                <label>Lokasi Laporan</label>
                <div id="map" style="height:350px;border-radius:8px;"></div>
                <small class="text-muted">Klik peta atau geser marker untuk menentukan lokasi</small>
            </div>

            {{-- HIDDEN LAT LNG --}}
            <input type="hidden" id="lat" name="latitude" value="{{ old('latitude') }}">
            <input type="hidden" id="lng" name="longitude" value="{{ old('longitude') }}">

            {{-- ALAMAT --}}
            <div class="form-group">
                <label>Alamat</label>
                <textarea id="address" name="address" rows="3"
                    class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const defaultLat = -7.7956;
    const defaultLng = 110.3695;

    const latInput = document.getElementById('lat');
    const lngInput = document.getElementById('lng');
    const addressInput = document.getElementById('address');

    const map = L.map('map').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;

    function updateLatLng(lat, lng) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    }

    function reverseGeocode(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data.display_name) {
                    addressInput.value = data.display_name;
                }
            });
    }

    function setMarker(lat, lng) {
        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', e => {
                const pos = e.target.getLatLng();
                updateLatLng(pos.lat, pos.lng);
                reverseGeocode(pos.lat, pos.lng);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }
    }

    map.on('click', e => {
        const { lat, lng } = e.latlng;
        setMarker(lat, lng);
        updateLatLng(lat, lng);
        reverseGeocode(lat, lng);
    });

    // restore old value jika validasi gagal
    if (latInput.value && lngInput.value) {
        setMarker(latInput.value, lngInput.value);
        map.setView([latInput.value, lngInput.value], 15);
    }
});
</script>
@endpush
