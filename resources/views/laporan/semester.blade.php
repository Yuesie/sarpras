@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Semesteran</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam periode enam bulan terakhir (Per 6 Bulan).</p>

    {{-- CARD UNTUK FILTER TANGGAL SEMESTERAN --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">Filter Periode Semester</h6>
        </div>
        <div class="card-body">
            {{-- Form untuk memilih rentang bulan --}}
            <form class="form-inline" method="GET" action="{{ route('laporan.semester') }}">
                
                <label for="startMonth" class="mr-2 font-weight-bold">Mulai Bulan:</label>
                {{-- Input type="month" untuk bulan dan tahun awal --}}
                <input type="month" id="startMonth" name="start_date" class="form-control mr-3" 
                       value="{{ request('start_date', date('Y-07')) }}" required>
                
                <label for="endMonth" class="mr-2 font-weight-bold">Sampai Bulan:</label>
                {{-- Input type="month" untuk bulan dan tahun akhir --}}
                <input type="month" id="endMonth" name="end_date" class="form-control mr-3" 
                       value="{{ request('end_date', date('Y-12')) }}" required>
                
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-filter mr-1"></i> Tampilkan Laporan
                </button>
            </form>
        </div>
    </div>
    
    <div class="row mb-3">
        <div class="col-12 text-right">
            <button class="btn btn-info shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Semesteran
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            @php
                // Simulasi display periode berdasarkan input filter
                $start = request('start_date') ? date('F Y', strtotime(request('start_date'))) : 'Juli 2025';
                $end = request('end_date') ? date('F Y', strtotime(request('end_date'))) : 'Desember 2025';
                $headerTitle = "Ringkasan Checklist Semester (" . $start . " - " . $end . ")";
            @endphp
            <h6 class="m-0 font-weight-bold text-info">{{ $headerTitle }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek Terakhir</th>
                            <th>Hasil Semester</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Projector Epson EB-X05</td>
                            <td>Ruang Kelas 5</td>
                            <td>2025-10-15</td>
                            <td>Bagus</td>
                            <td><a href="#">Lihat Riwayat</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Papan Tulis Whiteboard</td>
                            <td>Ruang Guru</td>
                            <td>2025-10-15</td>
                            <td>Perlu Perbaikan</td>
                            <td><a href="#">Lihat Riwayat</a></td>
                        </tr>
                        </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
@endpush