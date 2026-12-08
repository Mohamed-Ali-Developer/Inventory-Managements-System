<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamageRecord extends Model
{
    use HasFactory;

    protected $table = 'damage_records';

    protected $primaryKey = 'damage_id';

    public $timestamps = false;

    protected $fillable = ['batch_id', 'employee_id', 'count_item_id', 'quantity', 'reason', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(MedicineBatch::class, 'batch_id', 'batch_id')->withTrashed();
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id')->withTrashed();
    }

    public function countItem(): BelongsTo
    {
        return $this->belongsTo(StockCountItem::class, 'count_item_id', 'count_item_id');
    }
}