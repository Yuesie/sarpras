@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800 page-title">Tambah Aset Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir Aset & Penentuan Lokasi Peta</h6>
        </div>
        <div class="card-body">

            <form action="{{ route('sarpras.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- LEFT SIDE --}}
                    <div class="col-md-12 col-lg-6 border-right">
                        <h6 class="text-primary mb-3">Detail Aset</h6>

                        <div class="form-group">
                            <label for="kode_aset">Kode Aset / QR Code</label>
                            <input type="text" name="kode" id="kode_aset" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_aset">Nama Aset</label>
                            <input type="text" name="nama" id="nama_aset" class="form-control" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="lokasi_teks">Lokasi Penempatan (Teks)</label>
                            <input type="text" name="lokasi" id="lokasi_teks" class="form-control" required>
                            <small class="text-muted">Nama lokasi untuk laporan tabel.</small>
                        </div>
                    </div>

                    {{-- RIGHT SIDE: MAP --}}
                    <div class="col-md-12 col-lg-6">
                        <h6 class="text-primary mb-3">Tentukan Titik di Peta (Wajib Klik)</h6>

                        <div class="map-wrapper mb-3" id="mapArea">
                            <img 
                                id="mapImage" 
                                src="https://placehold.co/900x600?text=Denah+Perusahaan+Anda" 
                                alt="Denah Perusahaan">
                            
                            <div id="pinMarker" class="pin-marker"></div>
                        </div>

                        <small class="text-danger">*</small> Klik pada denah di atas untuk menyimpan koordinat.

                        <div class="mt-2 p-3 bg-light rounded shadow-sm" id="coordinateDisplay">
                            Koordinat saat ini: <strong>X: 0%</strong>, <strong>Y: 0%</strong>
                        </div>

                    </div>
                </div>

                <hr class="mt-4 mb-4">

                {{-- HIDDEN INPUT --}}
                <input type="hidden" id="koordinat_x" name="koordinat_x" value="0">
                <input type="hidden" id="koordinat_y" name="koordinat_y" value="0">

                <button class="btn btn-success mr-2">
                    <i class="fas fa-save"></i> Simpan Aset & Lokasi
                </button>

                <a href="{{ route('sarpras.index') }}" class="btn btn-secondary">Batal</a>

            </form>

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* Memberi jarak antara topbar dan judul halaman */
    .page-title {
        margin-top: 35px !important;
        display: block;
    }

    /* Area Map Responsive */
    .map-wrapper {
        width: 100%;
        aspect-ratio: 16/9;
        position: relative;
        overflow: hidden;
        background: #f8f9fa;
        border: 1px solid #ccc;
    }

    /* Gambar */
    #mapImage {
        width: 100%;
        height: 100%;
        object-fit: contain;
        cursor: crosshair;
        transform-origin: center center;
        transition: transform 0.2s ease-out;
    }

    /* Pin Marker */
    .pin-marker {
        position: absolute;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: red;
        border: 3px solid #fff;
        display: none;
        transform: translate(-50%, -50%);
        z-index: 10;
    }
</style>
@endpush


@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {

    const mapArea = document.getElementById('mapArea');
    const mapImage = document.getElementById('mapImage');
    const pinMarker = document.getElementById('pinMarker');
    const inputX = document.getElementById('koordinat_x');
    const inputY = document.getElementById('koordinat_y');
    const display = document.getElementById('coordinateDisplay');

    let scale = 1;
    let posX = 0, posY = 0;
    let isDragging = false;
    let startX, startY;

    /* CLICK → SET PIN LOCATION */
    mapArea.addEventListener("click", (e) => {

        const rect = mapImage.getBoundingClientRect();

        const x = (e.clientX - rect.left) / rect.width * 100;
        const y = (e.clientY - rect.top) / rect.height * 100;

        /* Show Pin */
        pinMarker.style.left = x + "%";
        pinMarker.style.top = y + "%";
        pinMarker.style.display = "block";

        /* Save */
        inputX.value = x.toFixed(2);
        inputY.value = y.toFixed(2);

        /* UI */
        display.innerHTML = 
            `Koordinat saat ini: 
            <strong>X: ${x.toFixed(2)}%</strong>, 
            <strong>Y: ${y.toFixed(2)}%</strong>`;
    });

    /* ZOOM */
    mapArea.addEventListener("wheel", (e) => {
        e.preventDefault();

        scale += e.deltaY * -0.001;
        scale = Math.min(Math.max(1, scale), 5);

        mapImage.style.transform = `scale(${scale}) translate(${posX}px, ${posY}px)`;
    });

    /* DRAG START */
    mapImage.addEventListener("mousedown", (e) => {
        isDragging = true;
        startX = e.clientX - posX;
        startY = e.clientY - posY;
        mapImage.style.cursor = "grabbing";
    });

    /* DRAG MOVE */
    document.addEventListener("mousemove", (e) => {
        if (!isDragging) return;

        posX = e.clientX - startX;
        posY = e.clientY - startY;

        mapImage.style.transform = `scale(${scale}) translate(${posX}px, ${posY}px)`;
    });

    /* DRAG END */
    document.addEventListener("mouseup", () => {
        isDragging = false;
        mapImage.style.cursor = "grab";
    });

});
</script>
@endpush
