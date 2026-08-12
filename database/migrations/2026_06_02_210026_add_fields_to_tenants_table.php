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
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('occupation')->nullable()->after('id_type');
            $table->string('employer_name')->nullable()->after('occupation');
            $table->string('employer_phone', 20)->nullable()->after('employer_name');
            $table->text('employer_address')->nullable()->after('employer_phone');
            $table->string('photo')->nullable()->after('emergency_contact_phone');
            $table->date('date_of_birth')->nullable()->after('photo');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['occupation', 'employer_name', 'employer_phone', 'employer_address', 'photo', 'date_of_birth', 'gender']);
        });
    }
};
