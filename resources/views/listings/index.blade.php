@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">جميع الإعلانات</h1>
    <a href="{{ route('listing.create') }}" class="btn btn-primary">إنشاء إعلان جديد</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">
    @foreach($listings as $listing)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if($listing->image)
                    <img src="{{ asset('storage/' . $listing->image) }}" class="card-img-top" alt="{{ $listing->title }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $listing->title }}</h5>
                    <p class="card-text fw-bold text-primary">{{ number_format($listing->price, 2) }} JD</p>
                    
                    <div class="mt-auto">
                        <a href="{{ route('listing.show', $listing->id) }}" class="btn btn-outline-primary w-100">
                            عرض الإعلان
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $listings->links('pagination::bootstrap-5') }}
</div>
@endsection
