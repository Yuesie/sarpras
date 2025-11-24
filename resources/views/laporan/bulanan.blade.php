@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Bulanan</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam periode satu bulan terakhir (Per 1 Bulan).</p>

    {{-- CARD UNTUK FILTER TANGGAL --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
        </div>
        <div class="card-body">
            {{-- Form ini akan mengirimkan permintaan ke backend untuk memfilter data --}}
            <form class="form-inline" method="GET" action="{{ route('laporan.bulanan') }}">
                
                <label for="filterBulan" class="mr-2 font-weight-bold">Pilih Bulan & Tahun:</label>
                
                {{-- Input type="month" memudahkan pemilihan bulan/tahun di browser --}}
                <input type="month" id="filterBulan" name="periode" class="form-control mr-3" 
                       value="{{ request('periode', date('Y-m')) }}" required>
                
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
            </form>
        </div>
    </div>
    
    {{-- TOMBOL CETAK --}}
    <div class="row mb-3">
        <div class="col-12 text-right">
            <button class="btn btn-primary shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Bulanan
            </button>
        </div>
    </div>

    {{-- CARD DATA LAPORAN --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            {{-- Menggunakan PHP untuk menampilkan bulan dan tahun yang difilter (simulasi) --}}
            @php
                // Mengambil nilai filter, default ke bulan saat ini
                $currentMonth = request('periode') ? date('F Y', strtotime(request('periode'))) : date('F Y');
            @endphp
            <h6 class="m-0 font-weight-bold text-primary">Ringkasan Checklist Bulan {{ $currentMonth }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sarpras</th>
                            <th>Lokasi</th>
                            <th>Tanggal Cek</th>
                            <th>Kondisi</th>
                            <th>Petugas Cek</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Data statis ini akan diganti dengan Loop data dari Controller --}}
                        <tr>
                            <td>1</td>
                            <td>Kipas Angin Dinding</td>
                            <td>Ruang Kelas 1</td>
                            <td>2025-11-20</td>
                            <td>Bagus</td>
                            <td>Budi Santoso</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Gembok Gudang</td>
                            <td>Gudang Belakang</td>
                            <td>2025-11-21</td>
                            <td>Rusak</td>
                            <td>Ani Putri</td>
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