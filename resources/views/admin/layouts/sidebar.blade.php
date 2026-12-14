<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin">
        <div class="sidebar-brand-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-brand-text mx-2">PMB STT PATI</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('admin') ? 'active' : '' }}">
        <a class="nav-link" href="/admin">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data Pendaftar
    </div>

    <!-- Nav Item - Data Calon Mahasiswa -->
    <li class="nav-item {{ Request::is('admin/mendaftar') || Request::is('admin/diterima') || Request::is('admin/gagal') || Request::is('admin/detail/*') || Request::is('admin/editdata/*') || Request::is('admin/tambahdata') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-users"></i>
            <span>Calon Mahasiswa</span>
        </a>
        <div id="collapseTwo" class="collapse {{ Request::is('admin/mendaftar') || Request::is('admin/diterima') || Request::is('admin/gagal') ? 'show' : '' }}"
            aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="collapse-inner rounded">
                <h6 class="collapse-header">Status Data Nilai:</h6>
                <a class="collapse-item {{ Request::is('admin/mendaftar') ? 'active' : '' }}" href="/admin/mendaftar">
                    Semua Pendaftar</a>
                <a class="collapse-item {{ Request::is('admin/diterima') ? 'active' : '' }}" href="/admin/diterima">
                    Data Lengkap</a>
                <a class="collapse-item {{ Request::is('admin/gagal') ? 'active' : '' }}" href="/admin/gagal">
                    Belum Lengkap</a>
            </div>
        </div>
    </li>

    <!-- TAMBAHAN: Nav Item - Verifikasi Pembayaran -->
    <li class="nav-item {{ Request::is('admin/pembayaran') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/pembayaran">
            <i class="fas fa-fw fa-money-check-alt"></i>
            <span>Verifikasi Pembayaran</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Metode SAW &middot; Beasiswa
    </div>

    <!-- Nav Item - Kriteria -->
    <li class="nav-item {{ Request::is('admin/kategori*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/kategori">
            <i class="fas fa-fw fa-sliders-h"></i>
            <span>Kriteria Penilaian</span></a>
    </li>

    <!-- Nav Item - Bobot Beasiswa -->
    <li class="nav-item {{ Request::is('admin/beasiswa*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/beasiswa">
            <i class="fas fa-fw fa-award"></i>
            <span>Bobot Beasiswa</span></a>
    </li>

    <!-- Nav Item - Perhitungan -->
    <li class="nav-item {{ Request::is('admin/perhitungan') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/perhitungan">
            <i class="fas fa-fw fa-calculator"></i>
            <span>Perhitungan</span></a>
    </li>

    <!-- Nav Item - Data Nilai -->
    <li class="nav-item {{ Request::is('admin/penilaian') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/penilaian">
            <i class="fas fa-fw fa-table"></i>
            <span>Data Nilai</span></a>
    </li>

    <!-- Nav Item - Rank -->
    <li class="nav-item {{ Request::is('admin/rank') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/rank">
            <i class="fas fa-fw fa-trophy"></i>
            <span>Ranking</span></a>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-3">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>