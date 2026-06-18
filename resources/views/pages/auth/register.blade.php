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
            <div class="position-relative">
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" 
                       placeholder="contoh@email.com" required>
            </div>
            <div id="email-feedback" class="mt-2 small"></div>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">
                Password <span class="text-danger">*</span>
            </label>
            <div class="password-wrapper">
                <input
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    required>
                <button type="button" class="password-toggle" data-target="password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            
            <!-- Live password requirements checker -->
            <div id="password-requirements" class="mt-2 small">
                <div id="length-check" class="requirement-item text-danger">
                    <i class="fas fa-times-circle me-1"></i> Minimal 8 karakter
                </div>
                <div id="uppercase-check" class="requirement-item text-danger">
                    <i class="fas fa-times-circle me-1"></i> Mengandung huruf besar (A-Z)
                </div>
                <div id="lowercase-check" class="requirement-item text-danger">
                    <i class="fas fa-times-circle me-1"></i> Mengandung huruf kecil (a-z)
                </div>
                <div id="number-check" class="requirement-item text-danger">
                    <i class="fas fa-times-circle me-1"></i> Mengandung angka (0-9)
                </div>
                <div id="special-check" class="requirement-item text-danger">
                    <i class="fas fa-times-circle me-1"></i> Mengandung karakter khusus (!@#$%^&*)
                </div>
            </div>
            
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Konfirmasi Password
                <span class="text-danger">*</span>
            </label>
            <div class="password-wrapper">
                <input
                    type="password"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required>
                <button type="button" class="password-toggle" data-target="password_confirmation">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div id="confirm-feedback" class="mt-2 small"></div>
            @error('password_confirmation')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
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
    
    <style>
        .requirement-item {
            margin-bottom: 5px;
            font-size: 12px;
            transition: all 0.2s ease;
        }
        
        .requirement-item.text-success {
            color: #198754 !important;
        }
        
        .requirement-item.text-danger {
            color: #dc3545 !important;
        }
        
        .password-strength {
            margin-top: 8px;
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        .strength-weak {
            background-color: #dc3545;
            width: 33%;
        }
        
        .strength-medium {
            background-color: #ffc107;
            width: 66%;
        }
        
        .strength-strong {
            background-color: #198754;
            width: 100%;
        }
        
        .strength-text {
            font-size: 11px;
            margin-top: 4px;
        }
        
        /* Password wrapper styling */
        .password-wrapper {
            position: relative;
            width: 100%;
        }
        
        .password-wrapper input {
            width: 100%;
            padding-right: 45px !important;
        }
        
        /* Tombol toggle password */
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: #6c757d;
            font-size: 1.1rem;
            z-index: 10;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        
        .password-toggle:hover {
            color: #495057;
        }
        
        .password-toggle:focus {
            outline: none;
        }
        
        /* Hilangkan semua icon default dari browser dan Bootstrap */
        .form-control::-ms-reveal,
        .form-control::-ms-clear {
            display: none;
        }
        
        .form-control {
            -webkit-appearance: none;
            appearance: none;
        }
        
        /* Matikan background image Bootstrap untuk validasi */
        .form-control.is-valid,
        .form-control.is-invalid {
            background-image: none !important;
        }
        
        /* Custom valid/invalid styles */
        .form-control.is-valid {
            border-color: #198754;
            padding-right: 45px !important;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
            padding-right: 45px !important;
        }
        
        /* Feedback message styling */
        .feedback-success {
            color: #198754;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .feedback-error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .feedback-warning {
            color: #ffc107;
            font-size: 12px;
            margin-top: 5px;
        }
        
        /* Animasi spinner */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .fa-spin {
            animation: spin 1s linear infinite;
        }
        
        /* Menghilangkan outline pada focus untuk button */
        .password-toggle:focus {
            outline: none;
            box-shadow: none;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Handle password toggles dengan button element
            const toggleButtons = document.querySelectorAll(".password-toggle");
            
            toggleButtons.forEach(function(button) {
                // Hapus event listener yang mungkin sudah ada
                const newButton = button.cloneNode(true);
                button.parentNode.replaceChild(newButton, button);
                
                newButton.addEventListener("click", function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const targetId = this.getAttribute("data-target");
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector("i");
                    
                    if (input) {
                        if (input.type === "password") {
                            input.type = "text";
                            icon.classList.remove("fa-eye");
                            icon.classList.add("fa-eye-slash");
                        } else {
                            input.type = "password";
                            icon.classList.remove("fa-eye-slash");
                            icon.classList.add("fa-eye");
                        }
                        input.focus();
                    }
                });
            });
            
            // Hilangkan default password reveal browser
            const passwordInputs = document.querySelectorAll('input[type="password"]');
            passwordInputs.forEach(input => {
                input.setAttribute('autocomplete', 'new-password');
            });

            // Email validation function
            function validateEmailFormat(email) {
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                return emailRegex.test(email);
            }
            
            // Email availability check
            const emailInput = document.getElementById("email");
            const emailFeedback = document.getElementById("email-feedback");
            let emailCheckTimeout;
            
            if (emailInput) {
                emailInput.addEventListener("input", function () {
                    const email = this.value.trim();
                    
                    clearTimeout(emailCheckTimeout);
                    
                    if (email === "") {
                        emailFeedback.innerHTML = '';
                        this.classList.remove("is-valid", "is-invalid");
                        return;
                    }
                    
                    if (!validateEmailFormat(email)) {
                        emailFeedback.innerHTML = '<span class="feedback-error"><i class="fas fa-times-circle me-1"></i> Format email tidak valid (contoh: nama@domain.com)</span>';
                        this.classList.add("is-invalid");
                        this.classList.remove("is-valid");
                        return;
                    }
                    
                    emailFeedback.innerHTML = '<span class="feedback-warning"><i class="fas fa-spinner fa-spin me-1"></i> Memeriksa ketersediaan email...</span>';
                    this.classList.remove("is-valid", "is-invalid");
                    
                    emailCheckTimeout = setTimeout(() => {
                        fetch("{{ route('check.email') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json"
                            },
                            body: JSON.stringify({ email: email })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.exists) {
                                emailFeedback.innerHTML = '<span class="feedback-error"><i class="fas fa-times-circle me-1"></i> Email sudah terdaftar. Gunakan email lain.</span>';
                                emailInput.classList.add("is-invalid");
                                emailInput.classList.remove("is-valid");
                            } else {
                                emailFeedback.innerHTML = '<span class="feedback-success"><i class="fas fa-check-circle me-1"></i> Email tersedia</span>';
                                emailInput.classList.remove("is-invalid");
                                emailInput.classList.add("is-valid");
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            emailFeedback.innerHTML = '<span class="feedback-error"><i class="fas fa-exclamation-circle me-1"></i> Gagal memeriksa email. Silakan coba lagi.</span>';
                        });
                    }, 500);
                });
            }
            
            // Password validation function
            function validatePassword(password) {
                const checks = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /\d/.test(password),
                    special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
                };
                return checks;
            }
            
            // Update password requirements UI
            function updateRequirementsUI(checks) {
                const requirements = {
                    length: document.getElementById('length-check'),
                    uppercase: document.getElementById('uppercase-check'),
                    lowercase: document.getElementById('lowercase-check'),
                    number: document.getElementById('number-check'),
                    special: document.getElementById('special-check')
                };
                
                for (const [key, element] of Object.entries(requirements)) {
                    if (element) {
                        if (checks[key]) {
                            element.classList.remove('text-danger');
                            element.classList.add('text-success');
                            const text = element.textContent.replace(/[✓✖]/g, '').trim();
                            element.innerHTML = `<i class="fas fa-check-circle me-1"></i> ${text}`;
                        } else {
                            element.classList.remove('text-success');
                            element.classList.add('text-danger');
                            const text = element.textContent.replace(/[✓✖]/g, '').trim();
                            element.innerHTML = `<i class="fas fa-times-circle me-1"></i> ${text}`;
                        }
                    }
                }
            }
            
            // Calculate password strength
            function calculateStrength(checks) {
                let score = 0;
                if (checks.length) score++;
                if (checks.uppercase) score++;
                if (checks.lowercase) score++;
                if (checks.number) score++;
                if (checks.special) score++;
                
                if (score <= 2) return 'weak';
                if (score <= 4) return 'medium';
                return 'strong';
            }
            
            // Add strength indicator to DOM
            function addStrengthIndicator() {
                const requirementsDiv = document.getElementById('password-requirements');
                if (requirementsDiv && !document.getElementById('password-strength-container')) {
                    const strengthDiv = document.createElement('div');
                    strengthDiv.id = 'password-strength-container';
                    strengthDiv.innerHTML = `
                        <div class="password-strength"></div>
                        <div class="strength-text"></div>
                    `;
                    requirementsDiv.parentNode.insertBefore(strengthDiv, requirementsDiv.nextSibling);
                }
            }
            
            // Update strength indicator
            function updateStrengthIndicator(strength) {
                const strengthBar = document.querySelector('.password-strength');
                const strengthText = document.querySelector('.strength-text');
                
                if (!strengthBar) return;
                
                strengthBar.className = 'password-strength';
                if (strength === 'weak') {
                    strengthBar.classList.add('strength-weak');
                    if (strengthText) strengthText.innerHTML = '<span class="text-danger">Kekuatan password: Lemah</span>';
                } else if (strength === 'medium') {
                    strengthBar.classList.add('strength-medium');
                    if (strengthText) strengthText.innerHTML = '<span class="text-warning">Kekuatan password: Sedang</span>';
                } else {
                    strengthBar.classList.add('strength-strong');
                    if (strengthText) strengthText.innerHTML = '<span class="text-success">Kekuatan password: Kuat</span>';
                }
            }
            
            // Initialize strength indicator
            addStrengthIndicator();
            
            // Password input live validation
            const passwordInput = document.getElementById("password");
            const confirmInput = document.getElementById("password_confirmation");
            
            if (passwordInput) {
                passwordInput.addEventListener("input", function () {
                    const password = this.value;
                    const checks = validatePassword(password);
                    
                    updateRequirementsUI(checks);
                    const strength = calculateStrength(checks);
                    updateStrengthIndicator(strength);
                    
                    const allValid = checks.length && checks.uppercase && checks.lowercase && 
                                    checks.number && checks.special;
                    
                    if (allValid && password.length > 0) {
                        this.classList.add("is-valid");
                        this.classList.remove("is-invalid");
                    } else if (password.length > 0) {
                        this.classList.remove("is-valid");
                        this.classList.add("is-invalid");
                    } else {
                        this.classList.remove("is-valid", "is-invalid");
                    }
                    
                    if (confirmInput && confirmInput.value.length > 0) {
                        validateConfirmation(password, confirmInput.value);
                    }
                });
            }
            
            // Password confirmation validation
            function validateConfirmation(password, confirm) {
                const confirmFeedback = document.getElementById('confirm-feedback');
                
                if (confirm === password && confirm !== "") {
                    confirmInput.classList.add("is-valid");
                    confirmInput.classList.remove("is-invalid");
                    if (confirmFeedback) {
                        confirmFeedback.innerHTML = '<span class="feedback-success"><i class="fas fa-check-circle me-1"></i> Password cocok</span>';
                    }
                    return true;
                } else if (confirm !== "" && confirm !== password) {
                    confirmInput.classList.add("is-invalid");
                    confirmInput.classList.remove("is-valid");
                    if (confirmFeedback) {
                        confirmFeedback.innerHTML = '<span class="feedback-error"><i class="fas fa-times-circle me-1"></i> Password tidak cocok</span>';
                    }
                    return false;
                } else {
                    confirmInput.classList.remove("is-valid", "is-invalid");
                    if (confirmFeedback) {
                        confirmFeedback.innerHTML = '';
                    }
                    return false;
                }
            }
            
            if (confirmInput) {
                confirmInput.addEventListener("input", function () {
                    const password = passwordInput ? passwordInput.value : "";
                    const confirm = this.value;
                    validateConfirmation(password, confirm);
                });
            }
            
            // Form submission validation
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const password = passwordInput ? passwordInput.value : "";
                    const checks = validatePassword(password);
                    const isPasswordValid = checks.length && checks.uppercase && checks.lowercase && 
                                           checks.number && checks.special;
                    const isConfirmValid = confirmInput ? validateConfirmation(password, confirmInput.value) : false;
                    const email = emailInput ? emailInput.value : "";
                    
                    if (!validateEmailFormat(email)) {
                        e.preventDefault();
                        alert('Format email tidak valid!');
                        if (emailInput) emailInput.focus();
                    } else if (emailInput && !emailInput.classList.contains('is-valid')) {
                        e.preventDefault();
                        alert('Email sudah terdaftar atau belum diverifikasi!');
                        if (emailInput) emailInput.focus();
                    } else if (!isPasswordValid) {
                        e.preventDefault();
                        alert('Password harus memenuhi semua persyaratan keamanan!');
                        if (passwordInput) passwordInput.focus();
                    } else if (!isConfirmValid) {
                        e.preventDefault();
                        alert('Konfirmasi password tidak cocok!');
                        if (confirmInput) confirmInput.focus();
                    }
                });
            }
        });
    </script>
@endsection

@push('scripts')
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush