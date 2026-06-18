@extends('layouts.app')

@section('title', 'التقرير اليومي')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-calendar-day text-primary"></i> التقرير اليومي</h3>
</div>

<div class="filter-section animate-fade-in-up stagger-1">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">اختار التاريخ</label>
            <input type="date" name="date" value="{{ $date }}" class="form-control">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> عرض
            </button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4 animate-fade-in-up stagger-2">
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-info-gradient p-3">
            <i class="fas fa-mobile-screen stat-icon"></i>
            <div class="stat-label">عدد الهواتف</div>
            <div class="stat-value">{{ $totals['phones'] }}</div>
            <div class="stat-sub">تم توريدها اليوم</div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-danger-gradient p-3">
            <i class="fas fa-arrow-up stat-icon"></i>
            <div class="stat-label">إجمالي الديون المضافة</div>
            <div class="stat-value">{{ number_format($totals['debt'], 2) }}</div>
            <div class="stat-sub">حركات توريد جديدة</div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-success-gradient p-3">
            <i class="fas fa-check-circle stat-icon"></i>
            <div class="stat-label">إجمالي المدفوعات</div>
            <div class="stat-value">{{ number_format($totals['paid'], 2) }}</div>
            <div class="stat-sub">دفعات سداد</div>
        </div>
    </div>
</div>

<div class="row g-4 animate-fade-in-up stagger-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <i class="fas fa-arrow-up text-danger"></i> حركات التوريد بتاريخ {{ $date }}
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>الزبون</th><th class="text-center">العدد</th><th class="text-center">السعر</th><th class="text-center">المبلغ</th><th>بواسطة</th></tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                                <tr>
                                    <td><a href="{{ route('customers.show', $t->customer_id) }}" class="text-decoration-none">{{ $t->customer->name }}</a></td>
                                    <td class="text-center"><span class="badge bg-primary bg-opacity-10 text-primary">{{ $t->phone_count }}</span></td>
                                    <td class="text-center">{{ number_format($t->phone_price, 2) }}</td>
                                    <td class="text-center text-danger fw-bold">{{ number_format($t->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $t->user?->name }}</small></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">لا توجد حركات في هذا اليوم</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <i class="fas fa-arrow-down text-success"></i> دفعات السداد بتاريخ {{ $date }}
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>الزبون</th><th class="text-center">المبلغ</th><th>ملاحظات</th><th>بواسطة</th></tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $p)
                                <tr>
                                    <td><a href="{{ route('customers.show', $p->customer_id) }}" class="text-decoration-none">{{ $p->customer->name }}</a></td>
                                    <td class="text-center text-success fw-bold">{{ number_format($p->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $p->notes ?: '-' }}</small></td>
                                    <td><small class="text-muted">{{ $p->user?->name }}</small></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">لا توجد دفعات في هذا اليوم</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection