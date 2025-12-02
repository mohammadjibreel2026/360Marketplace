@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Page Header -->
    <div class="mb-5 text-center">
        <h2 class="display-5 fw-bold">الملف الشخصي</h2>
        <p class="text-muted">يمكنك تحديث معلوماتك الشخصية، تغيير كلمة المرور أو حذف الحساب</p>
    </div>

    <!-- Update Profile Information -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>تحديث معلومات الملف الشخصي</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" class="mx-auto" style="max-width: 600px;">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                </div>

                <button type="submit" class="btn btn-primary text-white fw-bold w-100">تحديث المعلومات</button>
            </form>
        </div>
    </div>

    <!-- Update Password -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0"><i class="bi bi-key-fill me-2"></i>تحديث كلمة المرور</h5>
        </div>
        <div class="card-body">
    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                    <input type="password" name="current_password" id="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-warning text-white fw-bold w-100">تحديث كلمة المرور</button>
            </form>
        </div>
    </div>

    <!-- Delete Account -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-trash-fill me-2"></i>حذف الحساب</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('profile.destroy') }}" method="POST" class="mx-auto" style="max-width: 600px;">
                @csrf
                @method('DELETE')
                <p class="text-muted mb-3">بعد حذف الحساب، لن تتمكن من استرجاع بياناتك.</p>
                <button type="submit" class="btn btn-danger fw-bold w-100">حذف الحساب</button>
            </form>
        </div>
    </div>

</div>
@endsection
