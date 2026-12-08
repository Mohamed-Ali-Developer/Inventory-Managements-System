<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Casts\Attribute;

class StockCountItem extends Model
{
    use HasFactory;

    protected $table = 'stock_count_items';

    protected $primaryKey = 'count_item_id';

    public $timestamps = false;

    protected $fillable = ['count_id', 'batch_id', 'system_quantity', 'actual_quantity', 'status', 'approved_by', 'approved_at'];

    protected function casts(): array
    {
        return [
            'system_quantity' => 'integer',
            'actual_quantity' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function stockCount(): BelongsTo
    {
        return $this->belongsTo(StockCount::class, 'count_id', 'count_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(MedicineBatch::class, 'batch_id', 'batch_id')->withTrashed();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'employee_id')->withTrashed();
    }

    public function damageRecord(): HasOne
    {
        return $this->hasOne(DamageRecord::class, 'count_item_id', 'count_item_id');
    }

        protected function discrepancy(): Attribute
    {
        return Attribute::get(fn (): int => $this->actual_quantity - $this->system_quantity);
    }
}