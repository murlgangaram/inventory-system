<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Computer extends Model
{
    protected $fillable = [
        'computer_name',
        'office',
        'ram',
        'cpu',
        'ssd',
        'hd',
        'brand',
        'model',
        'serial_number',
        'mac_address',
        'status',
        'remarks',
        'purchase_date', 'supplier', 'purchase_price', 'warranty_expiration_date', 'invoice_path',
    ];

    protected static function booted(): void
    {
        static::created(function (self $equipment): void {
            $equipment->forceFill([
                'asset_tag' => sprintf('IT-CMP-%s-%06d', $equipment->created_at?->format('Y') ?? now()->format('Y'), $equipment->getKey()),
            ])->saveQuietly();
        });
    }

    public function maintenanceRecords(): MorphMany
    {
        return $this->morphMany(MaintenanceRecord::class, 'equipment')->latest('reported_at');
    }

    public function transfers(): MorphMany
    {
        return $this->morphMany(EquipmentTransfer::class, 'equipment')->latest('transferred_at');
    }

    // Assignment history for this computer
    public function assignments(): MorphMany
    {
        return $this->morphMany(Assignment::class, 'equipment');
    }

    // Current active assignment
    public function activeAssignments(): MorphMany
    {
        return $this->assignments()
            ->whereNull('returned_at');
    }

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiration_date' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

}
