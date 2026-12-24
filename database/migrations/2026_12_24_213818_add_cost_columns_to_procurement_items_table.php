<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('procurement_items', function (Blueprint $table) {
            if (!Schema::hasColumn('procurement_items', 'quantity')) {
                $table->integer('quantity')->default(1)->after('product_id');
            }
            if (!Schema::hasColumn('procurement_items', 'unit_cost')) {
                $table->decimal('unit_cost', 15, 2)->default(0)->after('quantity');
            }
            if (!Schema::hasColumn('procurement_items', 'allocated_extra')) {
                $table->decimal('allocated_extra', 15, 2)->default(0)->after('unit_cost');
            }
            if (!Schema::hasColumn('procurement_items', 'unit_landed_cost')) {
                $table->decimal('unit_landed_cost', 15, 2)->default(0)->after('allocated_extra');
            }
            if (!Schema::hasColumn('procurement_items', 'line_total')) {
                $table->decimal('line_total', 15, 2)->default(0)->after('unit_landed_cost');
            }
        });
    }

    public function down(): void
    {
        Schema::table('procurement_items', function (Blueprint $table) {
            $columns = ['quantity', 'unit_cost', 'allocated_extra', 'unit_landed_cost', 'line_total'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('procurement_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};