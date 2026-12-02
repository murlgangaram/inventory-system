<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_transfers', function (Blueprint $table) {
            $table->id();
            $table->morphs('equipment');
            $table->string('from_office');
            $table->string('to_office');
            $table->date('transferred_at');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('transferred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_transfers');
    }
};
