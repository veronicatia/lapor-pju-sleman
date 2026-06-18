@extends('layouts.no-nav')

@section('title', 'Masuk')

@section('content')
<div class="login-container">

    <h5 class="fw-bold mt-5">
        Selamat datang di Lapor PJU 👋
    </h5>

    <p class="text-muted mt-2">
        Silahkan masuk untuk melanjutkan
    </p>

    <form action="{{ route('login.store') }}" method="POST" class="mt-4">
        @csrf

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control">
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="form-label">
                Password
            </label>

            <div class="password-wrapper">

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control">

                <i
                    class="fas fa-eye toggle-password"
                    data-target="password">
                </i>

            </div>

        </div>

        <!-- BUTTON -->
        <button
            type="submit"
            class="btn btn-primary w-100 btn-login">

            Masuk

        </button>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('register') }}">
                Belum punya akun?
            </a>

            <a href="{{ route('password.request') }}">
                Lupa Password
            </a>
        </div>

    </form>

</div>
    <style>
.password-wrapper {
    position: relative; /* WAJIB supaya icon masuk ke dalam */
}

.password-wrapper input {
    padding-right: 40px; /* ruang untuk icon mata */
}

.toggle-password {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    font-size: 16px;
    z-index: 2;
}

.login-container {
    max-width: 420px;
    margin: 0 auto;
}

.btn-login {
    height: 48px;
    border-radius: 12px;
    font-weight: 500;
}

form {
    margin-bottom: 20px;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const toggles =
        document.querySelectorAll(".toggle-password");

    toggles.forEach(function (icon) {

        icon.addEventListener("click", function () {

            const targetId =
                this.getAttribute("data-target");

            const input =
                document.getElementById(targetId);

            if (input.type === "password") {

                input.type = "text";

                this.classList.remove("fa-eye");

                this.classList.add("fa-eye-slash");

            }

            else {

                input.type = "password";

                this.classList.remove("fa-eye-slash");

                this.classList.add("fa-eye");

            }

        });

    });

});
</script>
@endsection

