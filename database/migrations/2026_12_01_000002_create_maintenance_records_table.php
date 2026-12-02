<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->morphs('equipment');
            $table->date('reported_at');
            $table->text('issue');
            $table->text('action_taken')->nullable();
            $table->string('status')->default('Open');
            $table->date('completed_at')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->timestamps();
            $table->index(['status', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
