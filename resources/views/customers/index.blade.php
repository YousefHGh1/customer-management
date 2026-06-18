@extends('layouts.app')

@section('title', 'الزبائن')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-users text-primary"></i> الزبائن</h3>
    <div class="page-actions">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('customers.trashed') }}" class="btn btn-soft-warning">
                <i class="fas fa-trash-alt"></i> الزبائن المحذوفون
            </a>
        @endif
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة زبون جديد
        </a>
    </div>
</div>

<!-- Search & Filters -->
<div class="filter-section animate-fade-in-up stagger-1">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" class="form-control" placeholder="بحث عن زبون...">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label">حالة الرصيد</label>
            <select id="balanceFilter" class="form-select">
                <option value="">الكل</option>
                <option value="debt">عليهم ديون</option>
                <option value="paid">مسددين بالكامل</option>
                <option value="credit">لهم رصيد دائن</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">عدد السجلات</label>
            <select id="pageLength" class="form-select">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="-1">الكل</option>
            </select>
        </div>
        <div class="col-md-2">
            <button id="resetFilters" class="btn btn-soft-primary w-100">
                <i class="fas fa-undo"></i> إعادة تعيين
            </button>
        </div>
    </div>
</div>

<!-- Customers Stats -->
<div class="row g-3 mb-4 animate-fade-in-up stagger-2">
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-primary-gradient p-3">
            <i class="fas fa-users stat-icon"></i>
            <div class="stat-label">إجمالي الزبائن</div>
            <div class="stat-value" id="totalCustomers">{{ $customers->count() }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-danger-gradient p-3">
            <i class="fas fa-arrow-up stat-icon"></i>
            <div class="stat-label">إجمالي الديون</div>
            <div class="stat-value" id="totalDebts">{{ number_format($customers->sum('total_debt'), 0) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-success-gradient p-3">
            <i class="fas fa-check-circle stat-icon"></i>
            <div class="stat-label">إجمالي المدفوعات</div>
            <div class="stat-value" id="totalPaid">{{ number_format($customers->sum('total_paid'), 0) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-warning-gradient p-3">
            <i class="fas fa-scale-balanced stat-icon"></i>
            <div class="stat-label">الرصيد المتبقي</div>
            <div class="stat-value" id="totalBalance">{{ number_format($customers->sum('balance'), 0) }}</div>
        </div>
    </div>
</div>

<!-- Main Table -->
<div class="card animate-fade-in-up stagger-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="customersTable" class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>الاسم</th>
                        <th style="width: 120px;">رقم الجوال</th>
                        <th style="width: 130px;" class="text-danger">إجمالي الدين</th>
                        <th style="width: 130px;" class="text-success">إجمالي المدفوع</th>
                        <th style="width: 130px;">الرصيد المتبقي</th>
                        <th style="width: 140px;" class="no-print">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr class="customer-row" data-balance="{{ $customer->balance }}" data-debt="{{ $customer->total_debt }}" data-paid="{{ $customer->total_paid }}">
                            <td class="fw-bold text-muted">{{ $customer->id }}</td>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="text-decoration-none fw-semibold d-flex align-items-center gap-2">
                                    <span class="avatar-initials rounded-circle d-inline-flex align-items-center justify-content-center"
                                          style="width: 36px; height: 36px; background: {{ $customer->balance > 0 ? 'linear-gradient(135deg, #667eea, #764ba2)' : 'linear-gradient(135deg, #11998e, #38ef7d)' }}; color: #fff; font-size: 0.8rem; font-weight: 700; flex-shrink: 0;">
                                        {{ mb_substr($customer->name, 0, 1) }}
                                    </span>
                                    <span>{{ $customer->name }}</span>
                                </a>
                            </td>
                            <td dir="ltr" class="text-start">{{ $customer->phone ?: '-' }}</td>
                            <td class="text-danger fw-bold">{{ number_format($customer->total_debt, 2) }}</td>
                            <td class="text-success fw-bold">{{ number_format($customer->total_paid, 2) }}</td>
                            <td>
                                @if($customer->balance > 0)
                                    <span class="badge bg-danger bg-opacity-10 text-danger fw-bold fs-6 px-3 py-2">
                                        <i class="fas fa-arrow-up me-1"></i> {{ number_format($customer->balance, 2) }}
                                    </span>
                                @elseif($customer->balance < 0)
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold fs-6 px-3 py-2">
                                        <i class="fas fa-arrow-down me-1"></i> {{ number_format(abs($customer->balance), 2) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                        <i class="fas fa-check me-1"></i> 0.00
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-soft-info btn-sm" title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-soft-warning btn-sm" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <form id="deleteForm{{ $customer->id }}" action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" class="btn btn-soft-danger btn-sm btn-delete-trigger"
                                            data-form-id="deleteForm{{ $customer->id }}"
                                            data-message="سيتم حذف الزبون: {{ $customer->name }}"
                                            title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('customers.statement', $customer) }}" class="btn btn-soft-primary btn-sm" title="كشف حساب">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="empty-title">لا يوجد زبائن بعد</div>
                                    <div class="empty-text">قم بإضافة أول زبون لبدء العمل</div>
                                    <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> إضافة زبون جديد
                                    </a>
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
        var table = $('#customersTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'الكل']],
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
                },
                loadingRecords: "جاري التحميل...",
                processing: "جاري المعالجة..."
            },
            dom: '<"d-none"l>rt<"row mt-3"<"col-md-5"i><"col-md-7 d-flex justify-content-end"p>>',
            drawCallback: function() {
                // Update stats based on filtered data
                var api = this.api();
                var totalDebt = 0, totalPaid = 0, totalBalance = 0;
                api.rows({ search: 'applied' }).every(function() {
                    var data = this.data();
                    // Get the debt and paid from the row data
                    var row = $(this.node());
                    var debt = parseFloat(row.find('td:eq(3)').text().replace(/,/g, '')) || 0;
                    var paid = parseFloat(row.find('td:eq(4)').text().replace(/,/g, '')) || 0;
                    totalDebt += debt;
                    totalPaid += paid;
                });
                totalBalance = totalDebt - totalPaid;
                $('#totalCustomers').text(api.rows({ search: 'applied' }).count());
                $('#totalDebts').text(totalDebt.toLocaleString('ar-SA', { minimumFractionDigits: 0 }));
                $('#totalPaid').text(totalPaid.toLocaleString('ar-SA', { minimumFractionDigits: 0 }));
                $('#totalBalance').text(totalBalance.toLocaleString('ar-SA', { minimumFractionDigits: 0 }));
            }
        });

        // Custom search box
        $('#tableSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Page length selector
        $('#pageLength').on('change', function() {
            table.page.len(parseInt(this.value)).draw();
        });

        // Reset filters
        $('#resetFilters').on('click', function() {
            $('#tableSearch').val('');
            $('#balanceFilter').val('');
            $('#pageLength').val('10');
            table.search('').page.len(10).draw();
        });

        // Balance filter
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var filterVal = $('#balanceFilter').val();
            if (filterVal === '') return true;

            var row = table.row(dataIndex).node();
            var balance = parseFloat($(row).data('balance')) || 0;

            switch(filterVal) {
                case 'debt': return balance > 0;
                case 'paid': return balance === 0;
                case 'credit': return balance < 0;
                default: return true;
            }
        });

        $('#balanceFilter').on('change', function() {
            table.draw();
        });
    });
</script>
@endpush
