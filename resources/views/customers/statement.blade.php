@extends('layouts.app')

@section('title', 'كشف حساب - ' . $customer->name)

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-file-invoice text-primary"></i> كشف حساب: {{ $customer->name }}</h3>
    <div class="page-actions no-print">
        <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
        <button onclick="window.print()" class="btn btn-outline-dark">
            <i class="fas fa-print"></i> طباعة
        </button>
        <a href="{{ route('customers.statement.pdf', ['customer' => $customer->id, 'from' => $from, 'to' => $to]) }}" target="_blank" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('customers.statement.excel', ['customer' => $customer->id, 'from' => $from, 'to' => $to]) }}" class="btn btn-success">
            <i class="fas fa-file-excel"></i> Excel
        </a>
    </div>
</div>

<!-- Filter -->
<div class="filter-section no-print animate-fade-in-up stagger-1">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">من تاريخ</label>
            <input type="date" name="from" value="{{ $from }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">إلى تاريخ</label>
            <input type="date" name="to" value="{{ $to }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="fas fa-filter"></i> فلترة
            </button>
            <a href="{{ route('customers.statement', $customer) }}" class="btn btn-light flex-grow-1">
                <i class="fas fa-undo"></i> إعادة تعيين
            </a>
        </div>
    </form>
</div>

<!-- Statement Info -->
<div class="card animate-fade-in-up stagger-2">
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary p-2"><i class="fas fa-user"></i></span>
                    <span class="fw-bold">{{ $customer->name }}</span>
                </div>
                <div class="text-muted small">
                    <i class="fas fa-phone ms-1"></i> {{ $customer->phone ?: '-' }}
                </div>
            </div>
            <div class="col-md-6">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="bg-light rounded p-2 text-center">
                            <div class="small text-muted">الرصيد الافتتاحي</div>
                            <div class="fw-bold fs-5">{{ number_format($statement['opening_balance'], 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light rounded p-2 text-center">
                            <div class="small text-muted">الرصيد الختامي</div>
                            <div class="fw-bold fs-5 {{ $statement['closing_balance'] > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($statement['closing_balance'], 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>التاريخ</th>
                        <th>نوع الحركة</th>
                        <th>التفاصيل</th>
                        <th class="text-center text-danger">مدين (دين)</th>
                        <th class="text-center text-success">دائن (دفعة)</th>
                        <th class="text-center">الرصيد بعد الحركة</th>
                        <th>بواسطة</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary">
                        <td colspan="5"><strong>الرصيد الافتتاحي</strong></td>
                        <td class="text-center fw-bold">{{ number_format($statement['opening_balance'], 2) }}</td>
                        <td>-</td>
                    </tr>
                    @forelse($statement['rows'] as $row)
                        <tr>
                            <td class="text-nowrap">{{ optional($row['date'])->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge bg-{{ $row['type'] === 'transaction' ? 'danger' : 'success' }} bg-opacity-10 text-{{ $row['type'] === 'transaction' ? 'danger' : 'success' }}">
                                    {{ $row['type_label'] }}
                                </span>
                            </td>
                            <td>{{ $row['details'] }}</td>
                            <td class="text-center text-danger">{{ $row['debit'] ? number_format($row['debit'], 2) : '-' }}</td>
                            <td class="text-center text-success">{{ $row['credit'] ? number_format($row['credit'], 2) : '-' }}</td>
                            <td class="text-center fw-bold">{{ number_format($row['balance'], 2) }}</td>
                            <td><small class="text-muted">{{ $row['user'] ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">لا توجد حركات في هذه الفترة</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="fw-bold">الإجمالي</th>
                        <th class="text-center text-danger">{{ number_format($statement['total_debt'], 2) }}</th>
                        <th class="text-center text-success">{{ number_format($statement['total_paid'], 2) }}</th>
                        <th class="text-center fw-bold">{{ number_format($statement['closing_balance'], 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection