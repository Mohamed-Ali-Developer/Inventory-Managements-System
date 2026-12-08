<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpiryAlert extends Model
{
    use HasFactory;

    protected $table = 'expiry_alerts';

    protected $primaryKey = 'alert_id';

    public $timestamps = false;

    protected $fillable = ['batch_id', 'alert_type', 'triggered_at', 'acknowledged_by', 'acknowledged_at'];

    protected function casts(): array
    {
        return [
            'triggered_at' => 'datetime',
            'acknowledged_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(MedicineBatch::class, 'batch_id', 'batch_id')->withTrashed();
    }

    public function acknowledgingEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'acknowledged_by', 'employee_id')->withTrashed();
    }
}