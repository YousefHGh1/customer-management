<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * اسم مختصر وعربي لاسم الموديل، يستخدم في شاشة سجل العمليات
     */
    public function getModelLabelAttribute(): string
    {
        $labels = [
            'App\\Models\\Customer' => 'زبون',
            'App\\Models\\Transaction' => 'حركة توريد',
            'App\\Models\\Payment' => 'دفعة',
        ];

        return $labels[$this->auditable_type] ?? class_basename($this->auditable_type);
    }

    public function getActionLabelAttribute(): string
    {
        $labels = [
            'created' => 'إضافة',
            'updated' => 'تعديل',
            'deleted' => 'حذف',
            'restored' => 'استرجاع',
        ];

        return $labels[$this->action] ?? $this->action;
    }
}
