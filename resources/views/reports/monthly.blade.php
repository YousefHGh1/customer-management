@extends('layouts.app')

@section('title', 'التقرير الشهري')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-calendar-alt text-primary"></i> التقرير الشهري</h3>
</div>

<div class="filter-section animate-fade-in-up stagger-1">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">الشهر</label>
            <select name="month" class="form-select">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">السنة</label>
            <input type="number" name="year" value="{{ $year }}" class="form-control" placeholder="السنة">
        </div>
        <div class="col-md-3">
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
            <div class="stat-label">عدد الهواتف هذا الشهر</div>
            <div class="stat-value">{{ $totals['phones'] }}</div>
            <div class="stat-sub">إجمالي الهواتف الموردة</div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-danger-gradient p-3">
            <i class="fas fa-arrow-up stat-icon"></i>
            <div class="stat-label">إجمالي الديون المضافة</div>
            <div class="stat-value">{{ number_format($totals['debt'], 2) }}</div>
            <div class="stat-sub">حركات توريد</div>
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

<div class="card animate-fade-in-up stagger-3">
    <div class="card-header bg-white">
        <i class="fas fa-list text-primary"></i> التفاصيل اليومية خلال الشهر
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>اليوم</th><th class="text-center">عدد الهواتف</th><th class="text-center">إجمالي الديون</th><th class="text-center">إجمالي المدفوعات</th></tr>
                </thead>
                <tbody>
                    @forelse($byDay as $day)
                        <tr>
                            <td><i class="far fa-calendar-alt text-muted me-1"></i> {{ $day['date'] }}</td>
                            <td class="text-center"><span class="badge bg-primary bg-opacity-10 text-primary">{{ $day['phones'] }}</span></td>
                            <td class="text-center text-danger fw-bold">{{ number_format($day['debt'], 2) }}</td>
                            <td class="text-center text-success fw-bold">{{ number_format($day['paid'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">لا توجد حركات في هذا الشهر</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection