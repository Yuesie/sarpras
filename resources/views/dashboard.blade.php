@extends('layouts.app')

@section('content')

<div class="container-fluid">

    @php
        $userRole = auth()->user()->role ?? 'Guest';
        $userName = auth()->user()->nama ?? 'User';
        
        // DUMMY DATA (Nanti diganti dengan data dari Controller)
        $asetRusak = $asetRusak ?? 12;
        $sudahDicek = $sudahDicek ?? 45;
        $totalAset = $totalAset ?? 350;
        
        // Logika Persentase
        $persenBulan = $totalAset > 0 ? ($sudahDicek / $totalAset) * 100 : 0;
        
        // Dummy Harian Pegawai
        $targetHarian = 20; 
        $capaianHarian = 12;
        $persenHarian = ($capaianHarian / $targetHarian) * 100;
    @endphp

    {{-- Heading Halaman --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <h1 class="h3 mb-0 text-gray-800">Dashboard {{ $userRole }}</h1>
        
        @if($userRole == 'Supervisor')
            <a href="{{ route('laporan.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Laporan
            </a>
        @endif
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-left-success" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    <div class="row">

        {{-- ============================================================ --}}
        {{--                      TAMPILAN PEGAWAI LAPANGAN               --}}
        {{-- ============================================================ --}}
        @if ($userRole == 'Pegawai Lapangan')
            
            <!-- 1. PANEL AKSI UTAMA (JUMBOTRON) -->
            <div class="col-xl-8 col-lg-7 mb-4">
                <div class="card shadow mb-4 border-bottom-primary h-100">
                    <div class="card-body text-center p-4 d-flex flex-column justify-content-center align-items-center">
                        <img src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_posting_photo.svg" 
                             alt="Checklist" class="img-fluid mb-3 d-none d-md-block" style="max-height: 150px;">
                        
                        <h2 class="text-gray-900 font-weight-bold">Halo, {{ $userName }}!</h2>
                        <p class="lead text-gray-600 mb-4">
                            Siap bertugas? Gunakan tombol di bawah untuk memindai QR Code aset di lokasi.
                        </p>
                        <a href="{{ route('checklist.scan') }}" class="btn btn-primary btn-lg shadow px-5 py-3 rounded-pill pulse-button">
                            <i class="fas fa-qrcode fa-lg mr-2"></i> MULAI SCAN
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. STATISTIK & PROGRESS HARIAN -->
            <div class="col-xl-4 col-lg-5 mb-4">
                
                <!-- Card Progress Harian -->
                <div class="card shadow mb-4 border-left-info">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">Target Harian Anda</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="font-weight-bold text-gray-800">{{ $capaianHarian }} / {{ $targetHarian }} Lokasi</span>
                            <span class="text-xs font-weight-bold text-info">{{ number_format($persenHarian, 0) }}%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persenHarian }}%" aria-valuenow="{{ $persenHarian }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="small text-muted mb-0">Selesaikan 8 lokasi lagi untuk mencapai target hari ini.</p>
                    </div>
                </div>

                <!-- Card Ringkasan -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="row align-items-center mb-3">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Bulan Ini</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $sudahDicek }} Aset</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                        <hr>
                        <div class="row align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Laporan Rusak</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $asetRusak }} Item</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-tools fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. RIWAYAT (Tabel Sederhana) -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Riwayat Scan Terakhir (Perangkat Ini)</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Nama Aset</th>
                                        <th>Lokasi</th>
                                        <th>Hasil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>10:45 WIB</td>
                                        <td>Genset G1</td>
                                        <td>Ruang Genset</td>
                                        <td><span class="badge badge-success">Bagus</span></td>
                                    </tr>
                                    <tr>
                                        <td>09:30 WIB</td>
                                        <td>Pompa P3</td>
                                        <td>Area Taman</td>
                                        <td><span class="badge badge-danger">Rusak</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        {{-- ============================================================ --}}
        {{--                      TAMPILAN SUPERVISOR                     --}}
        {{-- ============================================================ --}}
        @elseif ($userRole == 'Supervisor')

            <!-- BARIS 1: KPI CARDS -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Aset Rusak / Kritis</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $asetRusak }} Item</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i></div>
                        </div>
                        <a href="{{ route('laporan.rusak') }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Progress Bulan Ini</div>
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ number_format($persenBulan, 0) }}%</div>
                                    </div>
                                    <div class="col">
                                        <div class="progress progress-sm mr-2">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persenBulan }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto"><i class="fas fa-clipboard-list fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Aset</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAset }} Unit</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-cubes fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Lokasi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalLokasi ?? 8 }} Area</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-map-marker-alt fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BARIS 2: AKTIVITAS & RASIO -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4"> 
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Live Feed: Checklist Terbaru</h6>
                        <a href="{{ route('laporan.bulanan') }}" class="text-xs font-weight-bold text-primary">Lihat Semua</a>
                    </div>
                    <!-- Membatasi tinggi tabel agar tidak memakan tempat terlalu banyak -->
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                                <thead class="bg-light sticky-top" style="z-index: 1;">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Aset & Lokasi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Data Dummy --}}
                                    <tr>
                                        <td class="small">10 mnt lalu<br><span class="text-muted">Tim Lapangan</span></td>
                                        <td><strong>Genset G1</strong><br><small>Rumah Genset</small></td>
                                        <td><span class="badge badge-success">Bagus</span></td>
                                    </tr>
                                    <tr>
                                        <td class="small">30 mnt lalu<br><span class="text-muted">Tim Lapangan</span></td>
                                        <td><strong>Pompa P2</strong><br><small>Area Parkir</small></td>
                                        <td><span class="badge badge-danger">Rusak</span></td>
                                    </tr>
                                    <tr>
                                        <td class="small">1 Jam lalu<br><span class="text-muted">Tim Lapangan</span></td>
                                        <td><strong>Tangki T5</strong><br><small>Gudang</small></td>
                                        <td><span class="badge badge-success">Bagus</span></td>
                                    </tr>
                                    <tr>
                                        <td class="small">2 Jam lalu<br><span class="text-muted">Tim Lapangan</span></td>
                                        <td><strong>AC Server</strong><br><small>R. Server</small></td>
                                        <td><span class="badge badge-warning">Perlu Service</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4"> 
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Rasio Kondisi</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2">
                            {{-- Placeholder Chart --}}
                            <div class="d-flex justify-content-center align-items-center h-100 position-relative">
                                <div style="width: 12rem; height: 12rem; border-radius: 50%; border: 15px solid #f8f9fc; border-top-color: #1cc88a; border-right-color: #e74a3b; border-bottom-color: #1cc88a; border-left-color: #1cc88a; display:flex; align-items:center; justify-content:center;">
                                    <span class="h4 font-weight-bold text-gray-800">92%</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-center small">
                            <span class="mr-2"><i class="fas fa-circle text-success"></i> Bagus</span>
                            <span class="mr-2"><i class="fas fa-circle text-danger"></i> Rusak</span>
                            <span class="mr-2"><i class="fas fa-circle text-warning"></i> Maintenance</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BARIS 3: PETA LOKASI -->
            <div class="col-xl-12 col-lg-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Sebaran Aset & Status</h6>
                    </div>
                    <div class="card-body p-0">
                        {{-- Container Peta dibuat Responsif --}}
                        <div style="position: relative; width: 100%; height: 0; padding-bottom: 40%; background: #eee; overflow: hidden;">
                            
                            {{-- Gambar Peta --}}
                            <img src="https://placehold.co/1200x500/6aa5b8/ffffff?text=DENAH+LOKASI+SARPRAS" 
                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
                            
                            {{-- Titik Aset (Menggunakan Persentase agar responsif di HP) --}}
                            <div title="Genset (Rusak)" 
                                 style="position: absolute; top: 70%; left: 20%; width: 3%; padding-bottom: 3%; background: red; border-radius: 50%; border: 2px solid white; cursor: pointer; box-shadow: 0 0 10px rgba(0,0,0,0.5);">
                            </div>
                            
                            <div title="Pompa (Bagus)" 
                                 style="position: absolute; top: 40%; left: 50%; width: 3%; padding-bottom: 3%; background: green; border-radius: 50%; border: 2px solid white; cursor: pointer; box-shadow: 0 0 10px rgba(0,0,0,0.5);">
                            </div>

                            <div title="AC Server (Warning)" 
                                 style="position: absolute; top: 30%; left: 80%; width: 3%; padding-bottom: 3%; background: orange; border-radius: 50%; border: 2px solid white; cursor: pointer; box-shadow: 0 0 10px rgba(0,0,0,0.5);">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endif

    </div>

</div>

@push('styles')
<style>
    /* Efek Pulse sederhana untuk tombol scan */
    .pulse-button {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(78, 115, 223, 0.7); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(78, 115, 223, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(78, 115, 223, 0); }
    }
</style>
@endpush

@endsection