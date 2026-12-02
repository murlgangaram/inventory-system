<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('user_id_number')->nullable()->unique();
            $table->string('full_name')->nullable();
            $table->string('position')->nullable();
            $table->text('job_description')->nullable();
            $table->string('office')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['user_id_number']);
            $table->dropColumn(['user_id_number', 'full_name', 'position', 'job_description', 'office']);
        });
    }
};
