@extends('layouts.app')

@section('title', 'سجل العمليات')

@section('content')
<div class="page-header animate-fade-in-up">
    <h3><i class="fas fa-history text-primary"></i> سجل العمليات</h3>
</div>

<div class="filter-section animate-fade-in-up stagger-1">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">نوع العملية</label>
            <select name="action" class="form-select">
                <option value="">كل العمليات</option>
                <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>إضافة</option>
                <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>تعديل</option>
                <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>حذف</option>
                <option value="restored" {{ request('action') == 'restored' ? 'selected' : '' }}>استرجاع</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">النموذج</label>
            <select name="model" class="form-select">
                <option value="">كل النماذج</option>
                <option value="Customer" {{ request('model') == 'Customer' ? 'selected' : '' }}>زبون</option>
                <option value="Transaction" {{ request('model') == 'Transaction' ? 'selected' : '' }}>حركة توريد</option>
                <option value="Payment" {{ request('model') == 'Payment' ? 'selected' : '' }}>دفعة</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="fas fa-filter"></i> فلترة
            </button>
            <a href="{{ route('audit-logs.index') }}" class="btn btn-light flex-grow-1">
                <i class="fas fa-undo"></i> إعادة تعيين
            </a>
        </div>
    </form>
</div>

<div class="card animate-fade-in-up stagger-2">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>التاريخ والوقت</th>
                        <th>المستخدم</th>
                        <th>العملية</th>
                        <th>النموذج</th>
                        <th>رقم السجل</th>
                        <th>عنوان IP</th>
                        <th style="width: 80px;">التفاصيل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap">
                                <i class="far fa-clock text-muted me-1"></i>
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td>{{ $log->user?->name ?? 'النظام' }}</td>
                            <td>
                                <span class="badge bg-{{ ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger', 'restored' => 'info'][$log->action] ?? 'secondary' }} bg-opacity-10 text-{{ ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger', 'restored' => 'info'][$log->action] ?? 'secondary' }}">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td><small class="text-muted">{{ $log->model_label }}</small></td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $log->auditable_id }}</span>
                            </td>
                            <td><small class="text-muted">{{ $log->ip_address ?: '-' }}</small></td>
                            <td>
                                <button class="btn btn-soft-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#log{{ $log->id }}" title="عرض التفاصيل">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr class="collapse" id="log{{ $log->id }}">
                            <td colspan="7" class="bg-light p-3">
                                <div class="row g-3">
                                    @if($log->old_values)
                                        <div class="col-md-6">
                                            <div class="card border-danger">
                                                <div class="card-header bg-danger bg-opacity-10 text-danger py-1 px-3">
                                                    <small><i class="fas fa-arrow-down"></i> القيم القديمة</small>
                                                </div>
                                                <div class="card-body p-2">
                                                    <code class="small" style="white-space: pre-wrap;">{{ json_encode($log->old_values, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</code>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if($log->new_values)
                                        <div class="col-md-6">
                                            <div class="card border-success">
                                                <div class="card-header bg-success bg-opacity-10 text-success py-1 px-3">
                                                    <small><i class="fas fa-arrow-up"></i> القيم الجديدة</small>
                                                </div>
                                                <div class="card-body p-2">
                                                    <code class="small" style="white-space: pre-wrap;">{{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</code>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state py-4">
                                    <div class="empty-icon"><i class="fas fa-history"></i></div>
                                    <div class="empty-title">لا توجد سجلات</div>
                                    <div class="empty-text">لم يتم تسجيل أي عمليات بعد</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(method_exists($logs, 'hasPages') && $logs->hasPages())
        <div class="card-footer bg-white">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection