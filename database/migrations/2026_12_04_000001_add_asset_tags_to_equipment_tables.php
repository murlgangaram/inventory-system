<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('asset_tag', 40)->nullable()->unique();
            });
        }

        $prefixes = [
            'computers' => 'CMP',
            'printers' => 'PRN',
            'equipment_assets' => 'AST',
        ];

        foreach ($prefixes as $tableName => $prefix) {
            DB::table($tableName)->orderBy('id')->get(['id', 'created_at'])->each(function ($row) use ($tableName, $prefix) {
                $year = $row->created_at ? date('Y', strtotime($row->created_at)) : date('Y');
                DB::table($tableName)->where('id', $row->id)->update([
                    'asset_tag' => sprintf('IT-%s-%s-%06d', $prefix, $year, $row->id),
                ]);
            });
        }
    }

    public function down(): void
    {
        foreach (['computers', 'printers', 'equipment_assets'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropUnique(['asset_tag']);
                $table->dropColumn('asset_tag');
            });
        }
    }
};
