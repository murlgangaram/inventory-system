<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MaintenanceRecord extends Model
{
    protected $fillable = ['reported_at', 'issue', 'action_taken', 'status', 'completed_at', 'cost'];

    protected function casts(): array
    {
        return ['reported_at' => 'date', 'completed_at' => 'date', 'cost' => 'decimal:2'];
    }

    public function equipment(): MorphTo
    {
        return $this->morphTo();
    }
}
