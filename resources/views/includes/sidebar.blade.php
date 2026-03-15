<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-landmark"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Pelaporan Data PJU</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Data Master -->
    <div class="sidebar-heading">
        Data Master
    </div>

    <!-- Residents -->
    <li class="nav-item {{ Route::is(['admin.resident.*', 'admin.residents*']) ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.resident.index') }}">
            <i class="fas fa-fw fa-users"></i> 
            <span>Data Masyarakat</span>
        </a>
    </li>

    <!-- Report Categories -->
    <li class="nav-item {{ Route::is(['admin.report-category.*', 'admin.report.category*']) ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.report-category.index') }}">
            <i class="fas fa-fw fa-tags"></i> 
            <span>Kategori Laporan</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Pelaporan -->
    <div class="sidebar-heading">
        Pelaporan
    </div>

    <!-- Reports -->
    <li class="nav-item {{ Route::is(['admin.report.*', 'admin.reports*']) ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.report.index') }}">
            <i class="fas fa-fw fa-clipboard-list"></i> 
            <span>Data Laporan</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>