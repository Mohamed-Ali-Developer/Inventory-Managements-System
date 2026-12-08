<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicineBatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'medicine_batches';

    protected $primaryKey = 'batch_id';

    public $timestamps = false;

    protected $fillable = ['shipment_id', 'medicine_id', 'location_id', 'batch_number', 'expiry_date', 'received_quantity', 'quantity', 'status'];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'received_quantity' => 'integer',
            'quantity' => 'integer',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id', 'shipment_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id')->withTrashed();
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'location_id')->withTrashed();
    }

    public function stockTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'batch_id', 'batch_id');
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class, 'batch_id', 'batch_id');
    }

    public function damageRecords(): HasMany
    {
        return $this->hasMany(DamageRecord::class, 'batch_id', 'batch_id');
    }

    public function stockCountItems(): HasMany
    {
        return $this->hasMany(StockCountItem::class, 'batch_id', 'batch_id');
    }

    public function expiryAlerts(): HasMany
    {
        return $this->hasMany(ExpiryAlert::class, 'batch_id', 'batch_id');
    }
}