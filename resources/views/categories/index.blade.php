@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">جميع الفئات</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        إنشاء فئة جديدة
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">
    @foreach($categories as $category)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $category->name }}</h5>

                    @if($category->children->count())
                        <ul class="list-group list-group-flush mb-3">
                            @foreach($category->children as $child)
                                <li class="list-group-item py-1">{{ $child->name }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm flex-grow-1">
                            تعديل
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف الفئة؟');" class="flex-grow-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
