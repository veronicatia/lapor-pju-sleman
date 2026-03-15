@extends('layouts.no-nav')

@section('title', 'Daftar')

@section('content')
    <h5 class="fw-bold mt-5">Daftar sebagai pengguna baru</h5>
    <p class="text-muted mt-2">Silahkan mengisi form dibawah ini untuk mendaftar</p>
    <form action="{{ route('register.store') }}" method="POST" class="mt-4" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                   id="name" name="name" value="{{ old('name') }}" 
                   placeholder="Masukkan nama lengkap" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" 
                   placeholder="contoh@email.com" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                   id="password" name="password" placeholder="Minimal 8 karakter" required>
            <small class="form-text text-muted">
                Password harus mengandung huruf dan angka
            </small>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>  
            @enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                   id="password_confirmation" name="password_confirmation" 
                   placeholder="Ulangi password" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="avatar" class="form-label">Foto Profil <small>(Opsional)</small></label>
            <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                   id="avatar" name="avatar" accept="image/*">
            <small class="form-text text-muted">
                Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.
            </small>
            @error('avatar')
                <div class="invalid-feedback">{{ $message }}</div>  
            @enderror
            
            {{-- Preview gambar jika ada error atau ingin preview --}}
            @if(old('avatar_preview'))
                <div class="mt-2">
                    <img src="{{ old('avatar_preview') }}" alt="Preview" class="img-thumbnail" width="100">
                </div>
            @endif
        </div>

        <button class="btn btn-primary w-100 mt-2" type="submit" id="btn-register">
            Daftar
        </button>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('login') }}" class="text-decoration-none text-primary">
                Sudah punya akun? Login
            </a>
        </div>
    </form>

    {{-- Script untuk preview gambar --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarInput = document.getElementById('avatar');
            const avatarPreview = document.createElement('div');
            avatarPreview.className = 'mt-2';
            
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                
                // Hapus preview sebelumnya
                avatarPreview.innerHTML = '';
                
                if (file) {
                    // Validasi ukuran file (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file maksimal 2MB');
                        avatarInput.value = '';
                        return;
                    }
                    
                    // Validasi tipe file
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format file harus JPEG, PNG, JPG, atau GIF');
                        avatarInput.value = '';
                        return;
                    }
                    
                    // Buat preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Preview';
                        img.className = 'img-thumbnail';
                        img.style.maxWidth = '100px';
                        avatarPreview.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
                
                // Tambahkan preview setelah input file
                if (!avatarInput.nextElementSibling || !avatarInput.nextElementSibling.classList.contains('mt-2')) {
                    avatarInput.parentNode.insertBefore(avatarPreview, avatarInput.nextSibling);
                }
            });
            
            // Validasi password strength (optional)
            const passwordInput = document.getElementById('password');
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const hasLetter = /[A-Za-z]/.test(password);
                const hasNumber = /\d/.test(password);
                
                if (password.length >= 8 && hasLetter && hasNumber) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                }
            });
            
            // Validasi konfirmasi password
            const confirmInput = document.getElementById('password_confirmation');
            confirmInput.addEventListener('input', function() {
                if (this.value === passwordInput.value && this.value !== '') {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                }
            });
        });
    </script>
    @endpush
@endsection