<?php

use App\Models\Driver;
use App\Models\ServiceType;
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
        Schema::create('driver_service_types', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Driver::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(ServiceType::class)->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            // Unique constraint to prevent duplicate relationships
            $table->unique(['driver_id', 'service_type_id']);
            // Indexes
            $table->index(['driver_id']);
            $table->index(['service_type_id']);
            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_service_types');
    }
};
