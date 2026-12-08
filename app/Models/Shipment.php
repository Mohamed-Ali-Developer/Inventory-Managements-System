<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    protected $table = 'shipments';

    protected $primaryKey = 'shipment_id';

    public $timestamps = false;

    protected $fillable = ['supplier_id', 'received_by', 'order_id', 'received_at'];

    protected function casts(): array
    {
        return ['received_at' => 'datetime'];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id')->withTrashed();
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'received_by', 'employee_id')->withTrashed();
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'order_id', 'order_id');
    }

    public function medicineBatches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class, 'shipment_id', 'shipment_id');
    }
}