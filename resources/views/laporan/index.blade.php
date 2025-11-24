@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Pusat Laporan Kondisi Sarpras</h1>
    <p class="mb-4">Lihat dan cetak semua hasil checklist yang telah dilakukan oleh pegawai. [cite: 7, 8]</p>

    <h5 class="h5 mt-5 mb-3 text-gray-800">Laporan Berdasarkan Periode Checklist</h5>
    <div class="row">
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-primary text-uppercase mb-1">
                                Bulanan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Checklist Per 1 Bulan [cite: 9]</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('laporan.bulanan') }}" class="btn btn-sm btn-primary mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-info text-uppercase mb-1">
                                Semesteran
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Checklist Per 6 Bulan [cite: 9]</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('laporan.semester') }}" class="btn btn-sm btn-info mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-warning text-uppercase mb-1">
                                Tahunan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Checklist Per 1 Tahun [cite: 9]</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('laporan.tahunan') }}" class="btn btn-sm btn-warning mt-3">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>

    <h5 class="h5 mt-5 mb-3 text-gray-800">Laporan Berdasarkan Kondisi Aset</h5>
    <div class="row">
        
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-danger text-uppercase mb-1">
                                Laporan Rusak [cite: 18]
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">12 Aset Perlu Perbaikan</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-frown fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('laporan.rusak') }}" class="btn btn-sm btn-danger mt-3">Lihat Daftar Rusak</a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-md font-weight-bold text-success text-uppercase mb-1">
                                Laporan Kondisi Bagus [cite: 19]
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">158 Aset Kondisi Baik</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <a href="{{ route('laporan.bagus') }}" class="btn btn-sm btn-success mt-3">Lihat Daftar Bagus</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection