<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderAlert extends Model
{
    use HasFactory;

    protected $table = 'order_alerts';

    protected $primaryKey = 'alert_id';

    public $timestamps = false;

    protected $fillable = ['medicine_id', 'reason', 'current_stock', 'triggered_at', 'acknowledged_by', 'acknowledged_at'];

    protected function casts(): array
    {
        return [
            'current_stock' => 'integer',
            'triggered_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id')->withTrashed();
    }

    public function acknowledgingEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'acknowledged_by', 'employee_id')->withTrashed();
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'alert_id', 'alert_id');
    }
}