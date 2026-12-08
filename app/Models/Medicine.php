<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'medicines';

    protected $primaryKey = 'medicine_id';

    public $timestamps = false;

    protected $fillable = ['name', 'is_controlled', 'unit_price', 'reorder_level'];

    protected function casts(): array
    {
        return [
            'is_controlled' => 'boolean',
            'unit_price' => 'decimal:2',
            'reorder_level' => 'integer',
        ];
    }

    public function batches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class, 'medicine_id', 'medicine_id');
    }

    public function orderAlerts(): HasMany
    {
        return $this->hasMany(OrderAlert::class, 'medicine_id', 'medicine_id');
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'medicine_id', 'medicine_id');
    }
}