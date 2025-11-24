@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-cubes mr-2"></i> Pilih Jenis Sarpras yang Akan Dicek
                    </h6>
                </div>
                <div class="card-body text-center">
                    
                    <div class="alert alert-info shadow-sm mb-4">
                        QR Code Terpindai: **LOKASI GUDANG UTAMA**
                        <br><small>Silakan pilih jenis aset yang ingin Anda cek di lokasi ini.</small>
                    </div>
                    
                    <p class="mb-4 font-weight-bold">Pilih Jenis Checklist:</p>

                    <div class="row">
                        
                        <div class="col-lg-4 col-md-6 mb-3">
                            {{-- PERUBAHAN: Mengarah ke 'checklist.frequency' --}}
                            <a href="{{ route('checklist.frequency', ['sarpras_type' => 'Pompa']) }}" class="card btn btn-outline-danger h-100 py-3">
                                <h5><i class="fas fa-tint mr-2"></i> Checklist POMPA</h5>
                                <small>Langkah selanjutnya: Pilih Frekuensi.</small>
                            </a>
                        </div>
                        
                        <div class="col-lg-4 col-md-6 mb-3">
                            {{-- PERUBAHAN: Mengarah ke 'checklist.frequency' --}}
                            <a href="{{ route('checklist.frequency', ['sarpras_type' => 'Tangki']) }}" class="card btn btn-outline-warning h-100 py-3">
                                <h5><i class="fas fa-drum mr-2"></i> Checklist TANGKI</h5>
                                <small>Langkah selanjutnya: Pilih Frekuensi.</small>
                            </a>
                        </div>
                        
                        <div class="col-lg-4 col-md-6 mb-3">
                            {{-- PERUBAHAN: Mengarah ke 'checklist.frequency' --}}
                            <a href="{{ route('checklist.frequency', ['sarpras_type' => 'Meter']) }}" class="card btn btn-outline-info h-100 py-3">
                                <h5><i class="fas fa-tachometer-alt mr-2"></i> Checklist METER ARUS</h5>
                                <small>Langkah selanjutnya: Pilih Frekuensi.</small>
                            </a>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            {{-- PERUBAHAN: Mengarah ke 'checklist.frequency' --}}
                            <a href="{{ route('checklist.frequency', ['sarpras_type' => 'Genset']) }}" class="card btn btn-outline-success h-100 py-3">
                                <h5><i class="fas fa-power-off mr-2"></i> Checklist GENSET</h5>
                                <small>Langkah selanjutnya: Pilih Frekuensi.</small>
                            </a>
                        </div>
                        
                    </div>

                    <hr>
                    <a href="{{ route('checklist.scan') }}" class="btn btn-sm btn-secondary mt-2">Scan Ulang Barcode</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection