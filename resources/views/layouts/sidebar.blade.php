<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-fw fa-clipboard-check"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Sarpras App</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
        <a class="nav-link" href="/">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    {{-- =============================================================== --}}
    {{-- LOGIKA: Menu Scan HANYA untuk Pegawai Lapangan                  --}}
    {{-- =============================================================== --}}
    @if (auth()->check() && auth()->user()->role == 'Pegawai Lapangan')
        
        <div class="sidebar-heading">
            Aksi Utama
        </div>

        <li class="nav-item {{ Request::is('checklist/scan*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('checklist.scan') }}">
                <i class="fas fa-fw fa-qrcode"></i>
                <span>Mulai Checklist</span>
            </a>
        </li>

        <hr class="sidebar-divider">

    @endif

    {{-- =============================================================== --}}
    {{-- LOGIKA: Menu Master Data HANYA untuk Supervisor                 --}}
    {{-- =============================================================== --}}
    @if (auth()->check() && auth()->user()->role == 'Supervisor')
        
        <div class="sidebar-heading">
            Master Data
        </div>

        {{-- Menu Kelola Aset --}}
        <li class="nav-item {{ Request::is('sarpras*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('sarpras.index') }}">
                <i class="fas fa-fw fa-cubes"></i>
                <span>Data Aset Sarpras</span>
            </a>
        </li>

        <hr class="sidebar-divider">

    @endif
    {{-- =============================================================== --}}


    <div class="sidebar-heading">
        Laporan & Hasil
    </div>

    {{-- Menu Laporan: DIBUKA UNTUK SEMUA (Supervisor & Pegawai) --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
            aria-expanded="true" aria-controls="collapseLaporan">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Laporan Sarpras</span>
        </a>
        <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Berdasarkan Periode:</h6>
                <a class="collapse-item" href="{{ route('laporan.bulanan') }}">Bulanan</a>
                <a class="collapse-item" href="{{ route('laporan.semester') }}">Semesteran</a>
                <a class="collapse-item" href="{{ route('laporan.tahunan') }}">Tahunan</a>
                
                <div class="collapse-divider"></div>
                
                <h6 class="collapse-header">Berdasarkan Kondisi:</h6>
                <a class="collapse-item" href="{{ route('laporan.rusak') }}">Laporan Rusak</a>
                <a class="collapse-item" href="{{ route('laporan.bagus') }}">Laporan Bagus</a>
            </div>
        </div>
    </li>
    
    <hr class="sidebar-divider d-none d-md-block">

    {{-- TOMBOL TOGGLE BAWAH DIHAPUS --}}
    {{-- Karena fungsi toggle sudah dihandle oleh tombol di Topbar --}}

</ul>