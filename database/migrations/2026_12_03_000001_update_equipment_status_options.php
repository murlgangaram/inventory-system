<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $table) {
            DB::table($table)->where('status', 'Working')->update(['status' => 'Available']);
            DB::table($table)->where('status', 'For Maintenance')->update(['status' => 'Under Maintenance']);
            DB::table($table)->where('status', 'For Checking')->update(['status' => 'Under Inspection']);
        }
    }

    public function down(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $table) {
            DB::table($table)->where('status', 'Available')->update(['status' => 'Working']);
            DB::table($table)->where('status', 'Under Maintenance')->update(['status' => 'For Maintenance']);
            DB::table($table)->where('status', 'Under Inspection')->update(['status' => 'For Checking']);
        }
    }
};
