<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipment_assets', function (Blueprint $table) {
            $table->id();
            $table->string('equipment_type'); // Laptop, SSD, HDD, RAM, Monitor
            $table->string('equipment_name');
            $table->string('office');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable()->unique();
            $table->string('capacity')->nullable();
            $table->string('interface')->nullable();
            $table->string('memory_type')->nullable();
            $table->string('speed')->nullable();
            $table->string('processor')->nullable();
            $table->string('laptop_ram')->nullable();
            $table->string('laptop_ssd')->nullable();
            $table->string('laptop_hd')->nullable();
            $table->string('screen_size')->nullable();
            $table->string('resolution')->nullable();
            $table->string('status')->default('Working');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['equipment_type', 'office', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('equipment_assets'); }
};
