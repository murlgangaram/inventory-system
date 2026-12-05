<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->date('purchase_date')->nullable();
                $table->string('supplier')->nullable();
                $table->decimal('purchase_price', 12, 2)->nullable();
                $table->date('warranty_expiration_date')->nullable();
                $table->string('invoice_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn([
                    'purchase_date', 'supplier', 'purchase_price',
                    'warranty_expiration_date', 'invoice_path',
                ]);
            });
        }
    }
};
