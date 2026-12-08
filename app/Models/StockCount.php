<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class StockCount extends Model
{
    use HasFactory;

    protected $table = 'stock_counts';

    protected $primaryKey = 'count_id';

    public $timestamps = false;

    protected $fillable = ['employee_id', 'counted_at'];

    protected function casts(): array
    {
        return ['counted_at' => 'datetime'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id')->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockCountItem::class, 'count_id', 'count_id');
    }


}