@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-chart-pie text-primary"></i> لوحة التحكم</h3>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4 animate-fade-in-up stagger-1">
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-primary-gradient p-3">
            <i class="fas fa-users stat-icon"></i>
            <div class="stat-label">عدد الزبائن</div>
            <div class="stat-value">{{ $totalCustomers }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-danger-gradient p-3">
            <i class="fas fa-arrow-up stat-icon"></i>
            <div class="stat-label">إجمالي الديون</div>
            <div class="stat-value">{{ number_format($totalDebts, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-success-gradient p-3">
            <i class="fas fa-check-circle stat-icon"></i>
            <div class="stat-label">إجمالي المدفوعات</div>
            <div class="stat-value">{{ number_format($totalPayments, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-warning-gradient p-3">
            <i class="fas fa-scale-balanced stat-icon"></i>
            <div class="stat-label">الرصيد المتبقي الكلي</div>
            <div class="stat-value">{{ number_format($totalBalance, 2) }}</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4 animate-fade-in-up stagger-2">
    <div class="col-md-6">
        <div class="card stat-card bg-mixed-1 p-3">
            <i class="fas fa-mobile-screen stat-icon"></i>
            <div class="stat-label">عدد الهواتف الموردة اليوم</div>
            <div class="stat-value">{{ $phonesToday }}</div>
            <div class="stat-sub">منذ بداية اليوم</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card bg-mixed-2 p-3">
            <i class="fas fa-calendar-week stat-icon"></i>
            <div class="stat-label">عدد الهواتف الموردة هذا الشهر</div>
            <div class="stat-value">{{ $phonesThisMonth }}</div>
            <div class="stat-sub">منذ بداية الشهر</div>
        </div>
    </div>
</div>

<!-- Activity Section -->
<div class="card animate-fade-in-up stagger-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-bolt text-primary"></i> آخر الحركات</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>الزبون</th>
                        <th class="text-center">المبلغ</th>
                        <th>بواسطة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lastActivity as $item)
                        <tr>
                            <td class="text-nowrap">
                                <i class="far fa-clock text-muted me-1"></i>
                                {{ $item['date']->format('Y-m-d H:i') }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $item['badge'] }} bg-opacity-10 text-{{ $item['badge'] }}">
                                    {{ $item['type'] }}
                                </span>
                            </td>
                            <td>
                                @if($item['customer_id'] > 0)
                                    <a href="{{ route('customers.show', $item['customer_id']) }}" class="text-decoration-none">
                                        {{ $item['customer'] }}
                                    </a>
                                @else
                                    <span class="text-muted">{{ $item['customer'] }}</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold">
                                <span class="{{ $item['type'] === 'توريد' ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($item['amount'], 2) }}
                                </span>
                            </td>
                            <td><small class="text-muted">{{ $item['user'] ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state py-4">
                                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                                    <div class="empty-title">لا توجد حركات بعد</div>
                                    <div class="empty-text">ابدأ بإضافة زبائن وتسجيل الحركات</div>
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