<?php

use App\Models\Driver;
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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Driver::class)->constrained();
            $table->string('make');
            $table->string('model');
            $table->string('year');
            $table->string('color');
            $table->string('license_plate')->unique();
            $table->string('vin')->unique();
            $table->string('vehicle_type')->default('sedan'); // ['sedan', 'suv', 'luxury', 'van']
            $table->integer('capacity')->default(4);
            $table->boolean('is_active')->default(true);
            $table->date('registration_expiry');
            $table->date('insurance_expiry');
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
