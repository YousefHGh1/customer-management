@extends('layouts.app')

@section('title', 'تفاصيل الزبون - ' . $customer->name)

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-user text-primary"></i> {{ $customer->name }}</h3>
    <div class="page-actions">
        <a href="{{ route('customers.statement', $customer) }}" class="btn btn-soft-primary">
            <i class="fas fa-file-invoice"></i> كشف الحساب
        </a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> تعديل
        </a>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
</div>

<!-- Customer Info Cards -->
<div class="row g-3 mb-4 animate-fade-in-up stagger-1">
    <div class="col-md-3 col-6">
        <div class="card p-3 text-center h-100 border-0 shadow-sm">
            <div class="text-muted small mb-1">
                <i class="fas fa-phone"></i> رقم الجوال
            </div>
            <div class="fs-5 fw-bold {{ $customer->phone ? '' : 'text-muted' }}">
                {{ $customer->phone ?: '—' }}
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-danger-gradient p-3">
            <i class="fas fa-arrow-up stat-icon"></i>
            <div class="stat-label">إجمالي الدين</div>
            <div class="stat-value">{{ number_format($customer->total_debt, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card bg-success-gradient p-3">
            <i class="fas fa-check-circle stat-icon"></i>
            <div class="stat-label">إجمالي المدفوع</div>
            <div class="stat-value">{{ number_format($customer->total_paid, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card {{ $customer->balance > 0 ? 'bg-warning-gradient' : ($customer->balance < 0 ? 'bg-info-gradient' : 'bg-dark-gradient') }} p-3">
            <i class="fas fa-scale-balanced stat-icon"></i>
            <div class="stat-label">الرصيد المتبقي</div>
            <div class="stat-value">{{ number_format($customer->balance, 2) }}</div>
        </div>
    </div>
</div>

@if($customer->notes)
    <div class="alert alert-light border-start border-4 border-primary mb-4 animate-fade-in-up stagger-2">
        <div class="d-flex align-items-start gap-3">
            <i class="fas fa-sticky-note text-primary mt-1"></i>
            <div>
                <strong>ملاحظات:</strong>
                <p class="mb-0 mt-1">{{ $customer->notes }}</p>
            </div>
        </div>
    </div>
@endif

<div class="row g-4 animate-fade-in-up stagger-3">
    <!-- Transactions Section -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-arrow-up text-danger"></i> حركات التوريد</span>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                    <i class="fas fa-plus"></i> إضافة حركة
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th class="text-center">العدد</th>
                                <th class="text-center">السعر</th>
                                <th class="text-center">المبلغ</th>
                                <th>بواسطة</th>
                                <th class="text-center no-print">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                                <tr>
                                    <td class="text-nowrap">
                                        <i class="far fa-calendar-alt text-muted me-1"></i>
                                        {{ $t->transaction_date->format('Y-m-d') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $t->phone_count }}</span>
                                    </td>
                                    <td class="text-center">{{ number_format($t->phone_price, 2) }}</td>
                                    <td class="text-center text-danger fw-bold">{{ number_format($t->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $t->user?->name }}</small></td>
                                    <td class="text-center">
                                        <div class="action-group justify-content-center">
                                            <button type="button" class="btn btn-soft-warning btn-sm btn-edit-transaction"
                                                data-id="{{ $t->id }}"
                                                data-count="{{ $t->phone_count }}"
                                                data-price="{{ $t->phone_price }}"
                                                data-date="{{ $t->transaction_date->format('Y-m-d') }}"
                                                data-notes="{{ $t->notes }}"
                                                title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @if(auth()->user()->isAdmin())
                                                <form id="delTrans{{ $t->id }}" action="{{ route('transactions.destroy', $t) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-soft-danger btn-sm btn-delete-trigger"
                                                    data-form-id="delTrans{{ $t->id }}"
                                                    data-message="سيتم حذف هذه الحركة"
                                                    title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state py-4">
                                            <div class="empty-icon"><i class="fas fa-box"></i></div>
                                            <div class="empty-title">لا توجد حركات توريد</div>
                                            <div class="empty-text">قم بإضافة أول حركة توريد لهذا الزبون</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($transactions->hasPages())
                    <div class="px-3 py-2 border-top">
                        {{ $transactions->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payments Section -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-arrow-down text-success"></i> دفعات السداد</span>
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                    <i class="fas fa-plus"></i> تسجيل دفعة
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>التاريخ</th>
                                <th class="text-center">المبلغ</th>
                                <th>ملاحظات</th>
                                <th class="text-center no-print">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $p)
                                <tr>
                                    <td class="text-nowrap">
                                        <i class="far fa-calendar-alt text-muted me-1"></i>
                                        {{ $p->payment_date->format('Y-m-d') }}
                                    </td>
                                    <td class="text-center text-success fw-bold">{{ number_format($p->amount, 2) }}</td>
                                    <td><small class="text-muted">{{ $p->notes ?: '-' }}</small></td>
                                    <td class="text-center">
                                        <div class="action-group justify-content-center">
                                            <button type="button" class="btn btn-soft-warning btn-sm btn-edit-payment"
                                                data-id="{{ $p->id }}"
                                                data-amount="{{ $p->amount }}"
                                                data-date="{{ $p->payment_date->format('Y-m-d') }}"
                                                data-notes="{{ $p->notes }}"
                                                title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @if(auth()->user()->isAdmin())
                                                <form id="delPay{{ $p->id }}" action="{{ route('payments.destroy', $p) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                <button type="button" class="btn btn-soft-danger btn-sm btn-delete-trigger"
                                                    data-form-id="delPay{{ $p->id }}"
                                                    data-message="سيتم حذف هذه الدفعة"
                                                    title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state py-4">
                                            <div class="empty-icon"><i class="fas fa-wallet"></i></div>
                                            <div class="empty-title">لا توجد دفعات سداد</div>
                                            <div class="empty-text">قم بتسجيل أول دفعة سداد لهذا الزبون</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($payments->hasPages())
                    <div class="px-3 py-2 border-top">
                        {{ $payments->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Transaction -->
<div class="modal fade" id="addTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> إضافة حركة توريد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">عدد الهواتف <span class="text-danger">*</span></label>
                            <input type="number" min="1" name="phone_count" id="add_phone_count" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">سعر الهاتف <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="phone_price" id="add_phone_price" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">المبلغ الإجمالي</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold" id="add_amount_preview">0.00</span>
                                <span class="input-group-text">ريال</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">تاريخ الحركة <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">ملاحظات</label>
                            <input type="text" name="notes" class="form-control" placeholder="اختياري">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ الحركة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Transaction -->
<div class="modal fade" id="editTransactionModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="editTransactionForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> تعديل حركة توريد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">عدد الهواتف</label>
                            <input type="number" min="1" name="phone_count" id="edit_phone_count" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">سعر الهاتف</label>
                            <input type="number" step="0.01" min="0" name="phone_price" id="edit_phone_price" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">تاريخ الحركة</label>
                            <input type="date" name="transaction_date" id="edit_transaction_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">ملاحظات</label>
                            <input type="text" name="notes" id="edit_transaction_notes" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Payment -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                <div class="modal-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> تسجيل دفعة سداد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">قيمة الدفعة <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                                <span class="input-group-text">ريال</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">تاريخ الدفعة <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="اختياري"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> حفظ الدفعة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Payment -->
<div class="modal fade" id="editPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="editPaymentForm">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> تعديل دفعة سداد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">قيمة الدفعة</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.01" name="amount" id="edit_payment_amount" class="form-control" required>
                                <span class="input-group-text">ريال</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">تاريخ الدفعة</label>
                            <input type="date" name="payment_date" id="edit_payment_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" id="edit_payment_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Live amount preview for new transaction
        function updateAmountPreview() {
            const count = parseFloat(document.getElementById('add_phone_count').value) || 0;
            const price = parseFloat(document.getElementById('add_phone_price').value) || 0;
            document.getElementById('add_amount_preview').innerText = (count * price).toFixed(2);
        }

        const addCount = document.getElementById('add_phone_count');
        const addPrice = document.getElementById('add_phone_price');
        if (addCount) addCount.addEventListener('input', updateAmountPreview);
        if (addPrice) addPrice.addEventListener('input', updateAmountPreview);

        // Edit Transaction - populate modal
        document.querySelectorAll('.btn-edit-transaction').forEach(function (btn) {
            btn.addEventListener('click', function () {
                $('#editTransactionForm').attr('action', '/transactions/' + this.dataset.id);
                $('#edit_phone_count').val(this.dataset.count);
                $('#edit_phone_price').val(this.dataset.price);
                $('#edit_transaction_date').val(this.dataset.date);
                $('#edit_transaction_notes').val(this.dataset.notes || '');
                new bootstrap.Modal(document.getElementById('editTransactionModal')).show();
            });
        });

        // Edit Payment - populate modal
        document.querySelectorAll('.btn-edit-payment').forEach(function (btn) {
            btn.addEventListener('click', function () {
                $('#editPaymentForm').attr('action', '/payments/' + this.dataset.id);
                $('#edit_payment_amount').val(this.dataset.amount);
                $('#edit_payment_date').val(this.dataset.date);
                $('#edit_payment_notes').val(this.dataset.notes || '');
                new bootstrap.Modal(document.getElementById('editPaymentModal')).show();
            });
        });
    });
</script>
@endpush