<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <!-- HANYA UBAH: ms-auto menjadi w-100 justify-content-end -->
    <ul class="navbar-nav w-100 justify-content-end align-items-center" style="padding-right: 0 !important;">

    <li class="nav-item dropdown">
        <!-- HANYA UBAH: tambah style untuk hapus margin -->
        <a class="nav-link dropdown-toggle d-flex align-items-center"
           href="#"
           id="userDropdown"
           role="button"
           data-bs-toggle="dropdown"
           aria-expanded="false"
           style="margin-right: 0 !important;">
           
            <span class="me-2 d-none d-lg-inline text-gray-600">
                {{ Auth::user()->name }}
            </span>
            &nbsp;
            &nbsp;
            <i class="fas fa-user-circle fa-lg"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow"
            aria-labelledby="userDropdown">
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button class="dropdown-item text-danger" type="submit">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </li>
</ul>


</nav>

<!-- DEBUG SCRIPT -->
<script>
    console.log('Script loaded');
    console.log('Bootstrap:', typeof bootstrap);
    console.log('Dropdown elements:', document.querySelectorAll('.dropdown-toggle').length);
    
    // Manual dropdown toggle jika Bootstrap gagal
    document.querySelectorAll('.dropdown-toggle').forEach(function(dropdown) {
        dropdown.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Manual dropdown click');
            
            var menu = this.nextElementSibling;
            if (menu && menu.classList.contains('dropdown-menu')) {
                menu.classList.toggle('show');
                console.log('Toggled dropdown menu');
            }
        });
    });
</script>