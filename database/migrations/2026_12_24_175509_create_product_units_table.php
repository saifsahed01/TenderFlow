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
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('serial_number')->unique()->index();
            $table->enum('status', ['AVAILABLE', 'SOFT_RESERVED', 'DISPATCHED', 'SOLD', 'DEFECTIVE'])
                ->default('AVAILABLE')
                ->index();
            $table->foreignId('reserved_project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->decimal('unit_landed_cost', 15, 2)->default(0.00);
            $table->date('warranty_expiry_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
