@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Sarpras Kondisi Bagus</h1>
    <p class="mb-4">Daftar sarpras yang teridentifikasi dalam kondisi **Bagus** berdasarkan hasil checklist.</p>

    <div class="row mb-3">
        <div class="col-12 text-right">
            <button class="btn btn-success shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Bagus
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Daftar Sarpras Kondisi Bagus (Total: 158 Item)</h6>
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
                            <th>Kondisi Bagus Sejak</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Meja Komputer Ruang A</td>
                            <td>Ruang Administrasi</td>
                            <td>2025-11-20</td>
                            <td>2024-05-01</td>
                            <td><a href="#">Lihat Detail</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Monitor LED 24 Inci</td>
                            <td>Ruang Keuangan</td>
                            <td>2025-11-20</td>
                            <td>2025-01-10</td>
                            <td><a href="#">Lihat Detail</a></td>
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