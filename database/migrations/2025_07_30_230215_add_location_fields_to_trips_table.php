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
        Schema::table('trips', function (Blueprint $table) {
            $table->json('pickup_coordinates')->nullable()->after('dropoff_location');
            $table->json('dropoff_coordinates')->nullable()->after('pickup_coordinates');
            $table->json('current_location')->nullable()->after('dropoff_coordinates');
            $table->json('route_polyline')->nullable()->after('current_location');
            
            // Indexes for location queries
            $table->index(['pickup_coordinates'], 'trips_pickup_coordinates_index');
            $table->index(['dropoff_coordinates'], 'trips_dropoff_coordinates_index');
            $table->index(['current_location'], 'trips_current_location_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropIndex('trips_pickup_coordinates_index');
            $table->dropIndex('trips_dropoff_coordinates_index');
            $table->dropIndex('trips_current_location_index');
            
            $table->dropColumn([
                'pickup_coordinates',
                'dropoff_coordinates',
                'current_location',
                'route_polyline',
            ]);
        });
    }
};
