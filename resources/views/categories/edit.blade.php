@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title mb-0">تعديل الفئة</h3>
        </div>
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">اسم الفئة:</label>
                    <input type="text" name="name" id="name" value="{{ $category->name }}" 
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="parent_id" class="form-label">الفئة الأب (اختياري):</label>
                    <select name="parent_id" id="parent_id" class="form-select">
                        <option value="">بدون</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">
                        تحديث
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
