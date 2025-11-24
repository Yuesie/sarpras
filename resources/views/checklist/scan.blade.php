@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary text-center">
                        <i class="fas fa-qrcode mr-2"></i> Mulai Checklist Sarpras
                    </h6>
                </div>
                <div class="card-body text-center">
                    
                    <p class="mb-4 text-muted">Langkah pertama: **Pindai QR Code** yang ada pada aset Sarpras.</p>

                    <div class="bg-light p-5 rounded d-flex align-items-center justify-content-center border" style="height: 300px;">
                        <i class="fas fa-camera fa-7x text-secondary"></i>
                    </div>
                    
                    <h5 class="mt-4 text-gray-800">Siap Melakukan Pengecekan</h5>
                    
                    <a href="{{ route('checklist.menu') }}" class="btn btn-primary btn-lg btn-block mt-4">
                        <i class="fas fa-arrow-right mr-2"></i> Simulasikan Scan & Lanjut ke Menu
                    </a>
                    
                    <small class="text-muted mt-2 d-block">Klik tombol di atas untuk langsung menguji pengisian formulir.</small>
                    
                </div>
            </div>
        </div>
    </div>
</div>

@endsection