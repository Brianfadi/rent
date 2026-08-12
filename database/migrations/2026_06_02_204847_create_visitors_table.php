<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_name');
            $table->string('phone', 20)->nullable();
            $table->string('id_number', 50)->nullable();
            $table->date('visit_date');
            $table->time('visit_time')->nullable();
            $table->text('purpose')->nullable();
            $table->string('pass_code')->nullable();
            $table->enum('status', ['pending', 'approved', 'checked_in', 'checked_out'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
