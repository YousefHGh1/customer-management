@extends('layouts.app')

@section('title', 'تعديل بيانات الزبون')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-user-edit text-warning"></i> تعديل بيانات الزبون</h3>
    <div class="page-actions">
        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
</div>

<div class="row justify-content-center animate-fade-in-up stagger-1">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <i class="fas fa-edit text-warning"></i> تعديل: {{ $customer->name }}
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">
                            الاسم <span class="text-danger">*</span>
                            <i class="fas fa-user text-muted small ms-1"></i>
                        </label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $customer->name) }}" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            رقم الجوال
                            <i class="fas fa-phone text-muted small ms-1"></i>
                        </label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $customer->phone) }}" dir="ltr">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            ملاحظات
                            <i class="fas fa-sticky-note text-muted small ms-1"></i>
                        </label>
                        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $customer->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> حفظ التعديلات
                        </button>
                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-light">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection