@extends('layouts.app')

@section('title', 'تقرير حسب الزبون')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-file-invoice text-primary"></i> تقرير حسب الزبون</h3>
</div>

<div class="filter-section animate-fade-in-up stagger-1">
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
            <a href="{{ route('reports.customers') }}" class="btn btn-light flex-grow-1">
                <i class="fas fa-undo"></i> إعادة تعيين
            </a>
        </div>
    </form>
</div>

<div class="card animate-fade-in-up stagger-2">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="customersReportTable" class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>الزبون</th>
                        <th style="width: 120px;">رقم الجوال</th>
                        <th style="width: 100px;" class="text-center">عدد الحركات</th>
                        <th style="width: 130px;" class="text-danger">إجمالي الدين</th>
                        <th style="width: 130px;" class="text-success">إجمالي المدفوع</th>
                        <th style="width: 130px;">الرصيد المتبقي</th>
                        <th style="width: 100px;" class="text-center">كشف الحساب</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="text-decoration-none fw-semibold">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td>{{ $customer->phone ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $customer->transactions_count }}</span>
                            </td>
                            <td class="text-danger fw-bold">{{ number_format($customer->total_debt, 2) }}</td>
                            <td class="text-success fw-bold">{{ number_format($customer->total_paid, 2) }}</td>
                            <td>
                                @if($customer->balance > 0)
                                    <span class="text-danger fw-bold">{{ number_format($customer->balance, 2) }}</span>
                                @else
                                    <span class="text-success fw-bold">{{ number_format(abs($customer->balance), 2) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('customers.statement', ['customer' => $customer->id, 'from' => $from, 'to' => $to]) }}"
                                   class="btn btn-soft-primary btn-sm" title="كشف حساب">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state py-4">
                                    <div class="empty-icon"><i class="fas fa-users"></i></div>
                                    <div class="empty-title">لا توجد نتائج</div>
                                    <div class="empty-text">لا يوجد زبائن مطابقين لمعايير البحث</div>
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

@push('scripts')
<script>
    $(function () {
        $('#customersReportTable').DataTable({
            order: [[3, 'desc']],
            pageLength: 25,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "بحث...",
                lengthMenu: "عرض _MENU_ سجل",
                info: "عرض _START_ إلى _END_ من _TOTAL_ سجل",
                infoEmpty: "لا توجد سجلات",
                infoFiltered: "(من أصل _MAX_ سجل)",
                zeroRecords: "لا توجد نتائج مطابقة",
                emptyTable: "لا توجد بيانات",
                paginate: {
                    previous: "<i class='fas fa-chevron-right'></i>",
                    next: "<i class='fas fa-chevron-left'></i>"
                }
            },
            dom: '<"row"<"col-md-6"f><"col-md-6"l>>rt<"row mt-3"<"col-md-5"i><"col-md-7 d-flex justify-content-end"p>>'
        });
    });
</script>
@endpush