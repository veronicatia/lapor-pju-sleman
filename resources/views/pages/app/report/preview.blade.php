@extends('layouts.no-nav')

@section('title', 'Preview Foto')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center">
    <img id="image-preview" class="img-fluid rounded-2 mb-3" alt="Preview">

    <div class="d-flex justify-content-center mt-3 gap-3">
        <a href="{{ route('report.take') }}" class="btn btn-outline-primary">
            Ulangi Foto
        </a>
        <a href="{{ route('report.create') }}" class="btn btn-outline-primary">
            Gunakan Foto
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const image = localStorage.getItem('image');
    const imagePreview = document.getElementById('image-preview');

    if (image) {
        imagePreview.src = image;
    } else {
        alert('Gambar tidak ditemukan, silakan ambil foto ulang.');
        window.location.href = "{{ route('report.take') }}";
    }
</script>
@endsection
