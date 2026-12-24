<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('procurements', function (Blueprint $table) {
            if (!Schema::hasColumn('procurements', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('reference_no');
            }
            if (!Schema::hasColumn('procurements', 'shipping_cost')) {
                $table->decimal('shipping_cost', 15, 2)->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('procurements', 'customs_cost')) {
                $table->decimal('customs_cost', 15, 2)->default(0)->after('shipping_cost');
            }
            if (!Schema::hasColumn('procurements', 'other_cost')) {
                $table->decimal('other_cost', 15, 2)->default(0)->after('customs_cost');
            }
            if (!Schema::hasColumn('procurements', 'grand_total')) {
                $table->decimal('grand_total', 15, 2)->default(0)->after('other_cost');
            }
            if (!Schema::hasColumn('procurements', 'status')) {
                $table->string('status', 50)->default('RECEIVED')->after('grand_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('procurements', function (Blueprint $table) {
            $columns = ['subtotal', 'shipping_cost', 'customs_cost', 'other_cost', 'grand_total', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('procurements', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};