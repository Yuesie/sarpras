@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Checklist Sarpras Tahunan</h1>
    <p class="mb-4">Daftar semua sarpras yang telah dicek dalam periode satu tahun terakhir (Per 1 Tahun).</p>

    {{-- CARD UNTUK FILTER TAHUNAN --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">Filter Periode Tahunan</h6>
        </div>
        <div class="card-body">
            {{-- Form untuk memilih tahun --}}
            <form class="form-inline" method="GET" action="{{ route('laporan.tahunan') }}">
                
                <label for="filterYear" class="mr-2 font-weight-bold">Pilih Tahun:</label>
                {{-- Input type="number" untuk tahun --}}
                <input type="number" id="filterYear" name="tahun" class="form-control mr-3" 
                       min="2020" max="{{ date('Y') + 1 }}" 
                       value="{{ request('tahun', date('Y')) }}" required style="width: 100px;">
                
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-filter mr-1"></i> Tampilkan Laporan
                </button>
            </form>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12 text-right">
            <button class="btn btn-warning shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Tahunan
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            @php
                // Simulasi display tahun berdasarkan input filter
                $currentYear = request('tahun', date('Y'));
            @endphp
            <h6 class="m-0 font-weight-bold text-warning">Ringkasan Checklist Tahunan ({{ $currentYear }})</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sarpras</th>
                            <th>Kode Aset</th>
                            <th>Tanggal Cek Tahunan Terakhir</th>
                            <th>Kondisi Akhir</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Meja Komputer Ruang A</td>
                            <td>MKA-001</td>
                            <td>2025-01-05</td>
                            <td>Bagus</td>
                            <td><a href="#">Lihat Riwayat</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>AC Split Ruang Server</td>
                            <td>ASR-001</td>
                            <td>2025-01-05</td>
                            <td>Rusak Berat</td>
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