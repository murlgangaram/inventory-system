<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentTransfer extends Model
{
    protected $fillable = [
        'from_office', 'to_office', 'transferred_at', 'remarks',
        'from_employee_id', 'to_employee_id',
    ];

    protected function casts(): array
    {
        return ['transferred_at' => 'date'];
    }

    public function equipment(): MorphTo
    {
        return $this->morphTo();
    }

    public function fromEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'from_employee_id');
    }

    public function toEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'to_employee_id');
    }
}
