<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'notes',
        'total_debt',
        'total_paid',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'total_debt' => 'decimal:2',
            'total_paid' => 'decimal:2',
        ];
    }

    /**
     * الرصيد المتبقي = إجمالي الدين - إجمالي المدفوع
     */
    public function getBalanceAttribute(): float
    {
        return (float) $this->total_debt - (float) $this->total_paid;
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
