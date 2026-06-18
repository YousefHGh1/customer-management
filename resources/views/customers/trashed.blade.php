@extends('layouts.app')

@section('title', 'الزبائن المحذوفون')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-trash-alt text-warning"></i> الزبائن المحذوفون</h3>
    <div class="page-actions">
        <a href="{{ route('customers.index') }}" class="btn btn-primary">
            <i class="fas fa-arrow-right"></i> قائمة الزبائن
        </a>
    </div>
</div>

<div class="card animate-fade-in-up stagger-1">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>رقم الجوال</th>
                        <th>تاريخ الحذف</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="fw-bold text-muted">{{ $customer->id }}</td>
                            <td>
                                <span class="d-flex align-items-center gap-2">
                                    <span class="avatar-initials rounded-circle d-inline-flex align-items-center justify-content-center"
                                          style="width: 32px; height: 32px; background: #6c757d; color: #fff; font-size: 0.75rem; font-weight: 700;">
                                        {{ mb_substr($customer->name, 0, 1) }}
                                    </span>
                                    <span class="fw-semibold text-muted">{{ $customer->name }}</span>
                                </span>
                            </td>
                            <td>{{ $customer->phone ?: '-' }}</td>
                            <td class="text-nowrap text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $customer->deleted_at->format('Y-m-d H:i') }}
                            </td>
                            <td class="text-center">
                                <form action="{{ route('customers.restore', $customer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-soft-success btn-sm">
                                        <i class="fas fa-undo"></i> استرجاع
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state py-4">
                                    <div class="empty-icon"><i class="fas fa-check-circle text-success"></i></div>
                                    <div class="empty-title">لا يوجد زبائن محذوفون</div>
                                    <div class="empty-text">سلة المحذوفات فارغة</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection