<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EquipmentAsset extends Model
{
    protected $fillable = [
        'equipment_type', 'equipment_name', 'office', 'brand', 'model',
        'serial_number', 'capacity', 'interface', 'memory_type', 'speed',
        'processor', 'laptop_ram', 'laptop_ssd', 'laptop_hd', 'screen_size', 'resolution', 'status', 'remarks',
    ];

    public function assignments(): MorphMany { return $this->morphMany(Assignment::class, 'equipment', 'equipment_type', 'equipment_id'); }
    public function activeAssignments(): MorphMany { return $this->assignments()->whereNull('returned_at'); }
    public function maintenanceRecords(): MorphMany { return $this->morphMany(MaintenanceRecord::class, 'equipment')->latest('reported_at'); }
    public function transfers(): MorphMany { return $this->morphMany(EquipmentTransfer::class, 'equipment')->latest('transferred_at'); }
}
