<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'employees';

    protected $primaryKey = 'employee_id';

    public $timestamps = false;

    protected $fillable = ['name', 'role'];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'employee_id', 'employee_id');
    }

    public function receivedShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'received_by', 'employee_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'employee_id', 'employee_id');
    }

    public function stockTransfers(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'employee_id', 'employee_id');
    }

    public function damageRecords(): HasMany
    {
        return $this->hasMany(DamageRecord::class, 'employee_id', 'employee_id');
    }

    public function stockCounts(): HasMany
    {
        return $this->hasMany(StockCount::class, 'employee_id', 'employee_id');
    }

    public function approvedStockCountItems(): HasMany
    {
        return $this->hasMany(StockCountItem::class, 'approved_by', 'employee_id');
    }

    public function acknowledgedExpiryAlerts(): HasMany
    {
        return $this->hasMany(ExpiryAlert::class, 'acknowledged_by', 'employee_id');
    }

    public function acknowledgedOrderAlerts(): HasMany
    {
        return $this->hasMany(OrderAlert::class, 'acknowledged_by', 'employee_id');
    }

    public function createdPurchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'created_by', 'employee_id');
    }

    public function approvedPurchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'approved_by', 'employee_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'employee_id', 'employee_id');
    }
}