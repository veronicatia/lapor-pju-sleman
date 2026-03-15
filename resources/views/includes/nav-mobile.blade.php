<div class="floating-button-container d-flex"
     onclick="window.location.href = '{{ route('report.take') }}'">
    <button class="floating-button">
        <i class="fa-solid fa-camera"></i>
    </button>
</div>

<nav class="nav-mobile d-flex">
    <!-- Beranda -->
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="fas fa-house"></i>
        Beranda
    </a>
    
    <!-- Map -->
    <a href="{{ route('app.map') }}"
        class="{{ request()->routeIs('app.map*') ? 'active' : '' }}">
        <i class="fas fa-map"></i>
        Peta
    </a>

    <!-- Spacer untuk floating button -->
    <div></div>
    <div></div>
    <div></div>
    <div></div>
    
    <!-- Laporanmu -->
    <a href="{{ route('report.myreport') }}?status=pending" 
       class="{{ request()->routeIs('report.myreport') || request()->is('my-report*') ? 'active' : '' }}">
        <i class="fas fa-solid fa-clipboard-list"></i>
        Laporanmu
    </a>

    @auth
        <!-- Profil -->
        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') || request()->is('profile*') ? 'active' : '' }}">
            <i class="fas fa-user"></i>
            Profil
        </a>
    @else
        <!-- Daftar/Login -->
        <a href="{{ route('register') }}" class="{{ request()->routeIs('register') || request()->is('register*') ? 'active' : '' }}">    
            <i class="fas fa-right-to-bracket"></i>
            Daftar   
        </a>
    @endauth
</nav>

