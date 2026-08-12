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
        Schema::table('properties', function (Blueprint $table) {
            $table->string('property_code', 50)->nullable()->after('name');
            $table->string('property_type', 50)->nullable()->after('category');
            $table->json('amenities')->nullable()->after('documents');
            $table->string('google_map_location')->nullable()->after('country');
            $table->foreignId('owner_id')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->json('images')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['property_code', 'property_type', 'amenities', 'google_map_location', 'owner_id', 'images']);
        });
    }
};
