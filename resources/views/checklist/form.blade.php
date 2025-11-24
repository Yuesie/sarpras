@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            @php
    // =======================================================
    // PENGAMBILAN DATA DARI URL & TANGGAL
    // =======================================================
    $sarprasType = request()->get('sarpras_type', 'Pompa'); 
    // Nilai Kunci: Bulanan, Semesteran, atau Tahunan
    $jenisCek = request()->get('jenis_cek', 'Bulanan'); 
    
    // TANGGAL DAN WAKTU SAAT INI
    $todayDate = date('d F Y'); 
    
    $options = [
        'Baik' => 'Ö', 
        'Cukup' => '-', 
        'Kurang' => 'X', 
        'Tidak Ada' => 'N/A'
    ];

    $checklistItems = [];
    $assetName = "Aset Tidak Dikenal";
    
    // =======================================================
    // --- DEFINISI CHECKLISTS BERDASARKAN FREKUENSI ---
    // =======================================================
    
    if ($sarprasType == 'Pompa') {
        $assetName = "Pompa P1 (Pompa Product IT Tanjungwangi)";

        // POMPA
        $dailyItems = [
            'Lakukan inspeksi visual dan perbaiki kalau ada rembesan (Daily)',
            'Visual cek kondisi baut pondasi (Daily)',
            'Periksa tingkat noise "kebisingan" (Daily)',
            'Catat putaran motor (rpm). Pastikan rpm stabil (Daily)',
        ];
        $weeklyItems = [
            'Periksa kondisi di sekitar kopling apakah ada gram / sisa karet aus yang jatuh. (Weekly)',
            'Lakukan pemeriksaan kondisi kopling jika ditemukan gram. (Weekly)',
            'Lakukan pengukuran vibrasi. Maksimum 2.8 mm/s (RMS) berdasarkan ISO 10816:1-1995 (Weekly)',
        ];
        $monthlyItems = [
            'Cek kondisi strainer dan bersihkan bila kotor (Monthly)',
        ];
        // Asumsi cek mayor Semesteran/Tahunan untuk Pompa
        $mayorItems = [
            'Cek kondisi bearing motor dan pompa (Semesteran/Tahunan)', 
            'Ukur ketahanan isolasi motor (Tahunan)'
        ];

        
    } elseif ($sarprasType == 'Tangki') {
        $assetName = "Tangki T1 (Tangki IT Tanjungwangi)";
        
        // TANGKI
        $dailyItems = [
            'Sounding air setiap hari dan drain jika terdapat air dalam tanki (Daily)',
        ];
        $weeklyItems = [
            'Bersihkan Free Vent (tanki fame, pertadex, mfo dan solar) (Weekly)',
            'Bersihkan Vacum Valve (tanki pertalite/pertamax) (Weekly)',
            'Bersihkan Pressure Valve (tanki pertalite/pertamax) (Weekly)',
            'Visual kondisi eksternal tanki (Weekly)',
        ];
        $monthlyItems = [
            'Earthing bosses (grounding system) (Monthly)',
        ];
        $mayorItems = [
            'Cek kalibrasi level sensor (Tahunan)',
        ];
        
    } elseif ($sarprasType == 'Meter') {
        $assetName = "Meter Arus MA 01 (Meter Arus IT Banjarmasin)";
        
        // METER ARUS (SEMUA ITEM DI FILE ANDA ADALAH BULANAN)
        $dailyItems = [];
        $weeklyItems = [];
        $monthlyItems = [
            'Bersihkan strainer secara berkala (Monthly)',
            'Bersihkan pelampung (floater dan seal) pada air separator agar tidak bocor. (Monthly)',
            'Drain water secara rutin (Monthly)',
            'Bersihkan preset valve dan piston valve secara berkala.(Monthly)',
            'Bersihkan kotoran pada pelatuk dan spring, pada saat jadwal preset valve dibersihkan (Monthly)',
        ];
        $mayorItems = [
            'Cek kalibrasi meter (Tahunan)',
        ];

    } elseif ($sarprasType == 'Genset') {
        $assetName = "Genset Diesel G1 (Genset IT Banjarmasin)";
        
        // GENSET
        $dailyItems = [
            'Start engine setiap hari 15 menit (untuk pemanasan) (Daily)',
            'Check level fuel tank (min. ¼ kapasitas tanki) (Daily)',
            'Cek tegangan accu (ada indikator di panel, min. 24 volt) (Daily)',
            'Visual cek level air radiator, asap putih, dan kondisi tanki. (Daily)',
            'Periksa level oli pelumas (Daily)',
            'Visual cek kondisi V-belt dan fan blade (Daily)',
            'Periksa kebisingan dan kondisi di sekitar kopling apakah ada gram / sisa logam aus yang jatuh. Lakukan pemeriksaan kondisi kopling jika ditemukan gram (Daily)',
            'Drain air secara teratur di fuel tank (Daily)',
        ];
        $weeklyItems = [];
        $monthlyItems = [
            'Bersihkan fuel filter (Monthly)',
        ];
        $mayorItems = [
            'Ganti oli dan filter oli (Semesteran)',
            'Cek alternator dan bearing (Tahunan)',
        ];
    }
    
    // =======================================================
    // --- LOGIKA PENENTUAN DAFTAR CHECKLIST FINAL ---
    // =======================================================
    
    // Gabungkan item berdasarkan jenis cek yang dipilih
    if ($jenisCek == 'Bulanan') {
        // Cek Bulanan mencakup Daily, Weekly, dan Monthly
        $checklistItems = array_merge($dailyItems, $weeklyItems, $monthlyItems);
    } elseif ($jenisCek == 'Semesteran') {
        // Cek Semesteran mencakup Bulanan + Item Mayor Semesteran
        $checklistItems = array_merge($dailyItems, $weeklyItems, $monthlyItems, $mayorItems);
    } elseif ($jenisCek == 'Tahunan') {
        // Cek Tahunan mencakup semua item
        $checklistItems = array_merge($dailyItems, $weeklyItems, $monthlyItems, $mayorItems); 
    } else {
        // Default (Misal, jika user langsung ke link tanpa parameter, kita tampilkan Daily/Harian saja)
        $checklistItems = $dailyItems; 
        $jenisCek = 'Harian';
    }
    
    $formTitle = "Formulir Pengecekan " . $sarprasType . " (" . $jenisCek . ")";
@endphp

            <h1 class="h3 mb-4 text-gray-800">{{ $formTitle }}</h1>
            
            <div class="alert alert-info border-left-info shadow-sm">
                <p class="mb-0 font-weight-bold">Sarpras Terpilih:</p>
                <h4 class="mb-0">{{ $assetName }}</h4>
                <small class="text-muted">Tanggal Pengecekan: **{{ $todayDate }}**</small> 
                <small class="text-muted d-block">ID QR Code: ASSET-{{ $sarprasType }}-2025</small>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Isi Status Pengecekan</h6>
                </div>
                <div class="card-body">
                    
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 50%;">Keterangan Pengecekan</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Loop ini hanya akan menampilkan item sesuai frekuensi cek yang dipilih --}}
                                    @foreach ($checklistItems as $index => $item)
                                    <tr>
                                        <td class="align-middle">
                                            <label class="font-weight-bold">{{ $index + 1 }}.</label> {{ $item }}
                                        </td>
                                        <td class="text-center align-middle">
                                            @foreach ($options as $label => $value)
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="item_{{ $index }}_{{ $value }}" name="item[{{ $index }}]" value="{{ $value }}" class="custom-control-input" required>
                                                    <label class="custom-control-label" for="item_{{ $index }}_{{ $value }}">{{ $value }} ({{ $label }})</label>
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <hr class="mt-4 mb-4">
                        
                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold">Keterangan / Kerusakan yang Diamati:</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="4" placeholder="Catat kerusakan atau tindakan yang telah dilakukan di sini."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="foto" class="font-weight-bold">Foto Kondisi Sarpras:</label>
                            <div class="custom-file">
                                <input type="file" class="form-control-file" id="foto" name="foto" accept="image/*" capture="environment" required>
                            </div>
                            <small class="form-text text-muted">Ambil foto kondisi sarpras saat ini sebagai bukti.</small>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg btn-block mt-4">
                            <i class="fas fa-check-circle mr-2"></i> Selesaikan Checklist
                        </button>
                        
                    </form>

                </div>
            </div>
            
        </div>
    </div>
</div>

@endsection