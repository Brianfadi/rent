<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('unit_number');
            $table->enum('unit_type', ['bedsitter', 'studio', '1_bedroom', '2_bedroom', '3_bedroom', '4_bedroom', 'commercial', 'other'])->default('bedsitter');
            $table->decimal('rent_amount', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('status', ['vacant', 'occupied', 'maintenance'])->default('vacant');
            $table->integer('floor')->nullable();
            $table->decimal('size_sqm', 10, 2)->nullable();
            $table->json('features')->nullable();
            $table->json('amenities')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'unit_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
