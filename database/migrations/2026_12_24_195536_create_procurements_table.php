<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('procurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['PENDING', 'ORDERED', 'PARTIALLY_RECEIVED', 'RECEIVED'])->default('PENDING');
            $table->decimal('shipping_cost', 15, 2)->default(0.00);
            $table->decimal('customs_cost', 15, 2)->default(0.00);
            $table->decimal('other_landed_cost', 15, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurements');
    }
};
