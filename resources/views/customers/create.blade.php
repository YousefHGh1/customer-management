@extends('layouts.app')

@section('title', 'إضافة زبون جديد')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-user-plus text-primary"></i> إضافة زبون جديد</h3>
    <div class="page-actions">
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
</div>

<div class="row justify-content-center animate-fade-in-up stagger-1">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <i class="fas fa-info-circle text-primary"></i> بيانات الزبون
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customers.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">
                            الاسم <span class="text-danger">*</span>
                            <i class="fas fa-user text-muted small ms-1"></i>
                        </label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" required autofocus placeholder="أدخل اسم الزبون">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            رقم الجوال
                            <i class="fas fa-phone text-muted small ms-1"></i>
                        </label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}" placeholder="05xxxxxxxx" dir="ltr">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            ملاحظات
                            <i class="fas fa-sticky-note text-muted small ms-1"></i>
                        </label>
                        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="أي ملاحظات إضافية (اختياري)">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> حفظ
                        </button>
                        <a href="{{ route('customers.index') }}" class="btn btn-light">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection