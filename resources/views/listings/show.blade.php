@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3>{{ $listing->title }}</h3>
        </div>
        <div class="card-body">
            <p>{{ $listing->description }}</p>
            <p>السعر: {{ number_format($listing->price,2) }} JD</p>
            <p>الموقع: {{ $listing->location }}</p>

            <hr>
            <h5>صورة 360 تفاعلية:</h5>
            <div id="viewer" style="width:100%;height:500px;"></div>

            <hr>
            <h5>QR Code للإعلان:</h5>
           @if($listing->qr_code && file_exists(public_path($listing->qr_code)))
    <img src="{{ asset($listing->qr_code) }}" style="max-width:200px;" alt="QR Code">
@else
    <p>QR Code غير موجود</p>
@endif

        </div>
    </div>
</div>

<!-- مكتبات PhotoSphereViewer وThree.js -->
<script src="https://cdn.jsdelivr.net/npm/three@0.153.0/build/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/uevent@2/browser.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/photo-sphere-viewer@4/dist/photo-sphere-viewer.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/photo-sphere-viewer@4/dist/photo-sphere-viewer.min.css"/>

<script>
window.addEventListener('load', function() {
    const viewerEl = document.getElementById('viewer');
    if (!viewerEl) {
        console.error('❌ عنصر #viewer غير موجود في DOM');
        return;
    }

    const panoramaUrl = @json(asset('storage/'.$listing->image_360));

    try {
        new PhotoSphereViewer.Viewer({
            container: viewerEl,
            panorama: panoramaUrl,
            navbar: ['zoom','fullscreen'],
            defaultLong: 0,
            defaultLat: 0,
            mousewheel: true,
            autorotateDelay: 1000,
            autorotateSpeed: '0.5rpm'
        });
    } catch(e) {
        console.error('❌ خطأ أثناء تهيئة عارض الصور 360:', e);
    }
});
</script>
@endsection
