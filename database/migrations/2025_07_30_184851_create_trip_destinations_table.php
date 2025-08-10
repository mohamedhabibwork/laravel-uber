<?php

use App\Models\Trip;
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
        Schema::create('trip_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Trip::class)->constrained();
            $table->string('address');
            $table->geometry('location', subtype: 'point', srid: 4326);
            $table->integer('sequence')->default(0); // Order of destinations
            $table->string('type')->default('pickup'); // ['pickup', 'dropoff', 'waypoint']
            $table->timestampTz('arrived_at')->nullable();
            $table->timestampTz('departed_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_destinations');
    }
};
