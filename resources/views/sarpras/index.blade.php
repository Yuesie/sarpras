@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Judul Halaman --}}
    <h1 class="h3 mb-4 text-gray-800">Master Data Aset Sarpras</h1>

    {{-- Pesan Sukses (Setelah Tambah Aset) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Aset</h6>
            {{-- Tombol Tambah Aset --}}
            <a href="{{ route('sarpras.create') }}" class="btn btn-primary btn-sm btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah Aset Baru</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Lokasi (Teks)</th>
                            <th>Koordinat Peta (X, Y)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Logika untuk menampilkan data dari Controller akan dimasukkan di sini --}}
                        {{-- Contoh data dummy: --}}
                        <tr>
                            <td>1</td>
                            <td>GENS-001</td>
                            <td>Genset Utama G1</td>
                            <td>Ruang Panel Belakang</td>
                            <td>25.5%, 70.1%</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        {{-- Akhir contoh data dummy --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection