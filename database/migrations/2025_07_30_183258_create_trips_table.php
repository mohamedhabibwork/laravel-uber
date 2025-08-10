<?php

use App\Models\Driver;
use App\Models\ServiceType;
use App\Models\User;
use App\Models\Vehicle;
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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'passenger_id')->constrained();
            $table->foreignIdFor(Driver::class)->nullable()->constrained();
            $table->foreignIdFor(Vehicle::class)->nullable()->constrained();
            $table->string('trip_number')->index();
            $table->string('status')->default('requested')->index(); // ['requested', 'accepted', 'in_progress', 'completed', 'cancelled']
            $table->string('pin_code', 6)->nullable(); // 6-digit pin for trip acceptance
            $table->decimal('distance', 8, 2)->nullable(); // in kilometers
            $table->decimal('fare', 10, 2)->nullable(); // total fare
            $table->decimal('driver_earnings', 10, 2)->nullable(); // driver earnings
            $table->decimal('platform_fee', 10, 2)->nullable(); // platform fee
            $table->timestampTz('requested_at'); // trip requested at
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignIdFor(ServiceType::class)->nullable()->constrained()->onDelete('set null');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['trip_number', 'deleted_at']);
            $table->index(['service_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
