<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipment_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('from_employee_id')->nullable()->after('to_office');
            $table->unsignedBigInteger('to_employee_id')->nullable()->after('from_employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('equipment_transfers', function (Blueprint $table) {
            $table->dropColumn(['from_employee_id', 'to_employee_id']);
        });
    }
};
