@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Laporan Sarpras Rusak</h1>
    <p class="mb-4">Daftar sarpras yang teridentifikasi dalam kondisi rusak berdasarkan hasil checklist.</p>

    <div class="row mb-3">
        <div class="col-12 text-right">
            <button class="btn btn-danger shadow-sm" onclick="window.print()">
                <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan Rusak
            </button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-danger">Daftar Sarpras Rusak (Total: 12 Item)</h6>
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
                            <th>Keterangan Rusak</th>
                            <th>Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>AC Split Ruang Server</td>
                            <td>Ruang Server</td>
                            <td>2025-11-20</td>
                            <td>Kompresor mati, tidak bisa mendinginkan.</td>
                            <td><a href="#">Lihat Foto</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Kursi Ergonomis</td>
                            <td>Ruang SDM</td>
                            <td>2025-11-15</td>
                            <td>Roda patah, sandaran miring.</td>
                            <td><a href="#">Lihat Foto</a></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Proyektor Unit B</td>
                            <td>Ruang Meeting Kecil</td>
                            <td>2025-11-01</td>
                            <td>Lampu redup, perlu diganti.</td>
                            <td><a href="#">Lihat Foto</a></td>
                        </tr>
                        </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    // Inisialisasi DataTables jika scriptnya sudah dimuat
    // $(document).ready(function() {
    //     $('#dataTable').DataTable();
    // });
</script>
@endpush