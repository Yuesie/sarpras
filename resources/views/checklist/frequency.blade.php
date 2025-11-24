@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-calendar-alt mr-2"></i> Pilih Jenis Pengecekan
                    </h6>
                </div>
                <div class="card-body text-center">
                    
                    <div class="alert alert-info shadow-sm mb-4">
                        Aset Terpilih: **{{ $sarprasType ?? 'Aset Tidak Dikenal' }}**
                        <br><small>Tentukan frekuensi laporan yang akan Anda buat.</small>
                    </div>
                    
                    <p class="mb-4 font-weight-bold">Frekuensi Laporan:</p>

                    <div class="row justify-content-center">
                        
                        {{-- Opsi 1: Cek Bulanan --}}
                        <div class="col-md-4 mb-3">
                            {{-- Mengarahkan ke checklist.form sambil membawa sarpras_type DAN jenis_cek --}}
                            <a href="{{ route('checklist.form', ['sarpras_type' => $sarprasType, 'jenis_cek' => 'Bulanan']) }}" class="card btn btn-outline-primary h-100 py-4">
                                <h5><i class="fas fa-th-list mr-2"></i> Bulanan</h5>
                                <small>Laporan rutin (Daily, Weekly, Monthly).</small>
                            </a>
                        </div>
                        
                        {{-- Opsi 2: Cek Semesteran --}}
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('checklist.form', ['sarpras_type' => $sarprasType, 'jenis_cek' => 'Semesteran']) }}" class="card btn btn-outline-warning h-100 py-4">
                                <h5><i class="fas fa-calendar-check mr-2"></i> Semesteran</h5>
                                <small>Termasuk cek Mayor/Khusus.</small>
                            </a>
                        </div>
                        
                        {{-- Opsi 3: Cek Tahunan --}}
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('checklist.form', ['sarpras_type' => $sarprasType, 'jenis_cek' => 'Tahunan']) }}" class="card btn btn-outline-danger h-100 py-4">
                                <h5><i class="fas fa-calendar-day mr-2"></i> Tahunan</h5>
                                <small>Termasuk semua item Mayor (Overhaul).</small>
                            </a>
                        </div>
                        
                    </div>

                    <hr>
                    <a href="{{ route('checklist.menu') }}" class="btn btn-sm btn-secondary mt-2">Kembali Pilih Aset</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection