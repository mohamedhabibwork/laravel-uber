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
            $table->string('pickup_location')->nullable()->after('vehicle_id');
            $table->string('dropoff_location')->nullable()->after('pickup_location');
            $table->datetime('pickup_time')->nullable()->after('dropoff_location');
            $table->datetime('dropoff_time')->nullable()->after('pickup_time');
            $table->decimal('fare_amount', 8, 2)->nullable()->after('dropoff_time');
            $table->integer('duration')->nullable()->after('fare_amount');
            $table->string('payment_method')->nullable()->after('duration');
            $table->string('payment_status')->nullable()->after('payment_method');
            $table->string('cancelled_by')->nullable()->after('payment_status');
            $table->datetime('cancelled_at')->nullable()->after('cancelled_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'pickup_location',
                'dropoff_location',
                'pickup_time',
                'dropoff_time',
                'fare_amount',
                'duration',
                'payment_method',
                'payment_status',
                'cancelled_by',
                'cancelled_at',
            ]);
        });
    }
};
