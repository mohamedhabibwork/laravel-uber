<?php

use App\Models\User;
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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->string('license_number')->unique();
            $table->date('license_expiry');
            $table->string('status')->default('pending'); // ['active', 'inactive', 'suspended', 'pending', 'rejected', 'banned']
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('total_trips')->default(0);
            $table->decimal('total_earnings', 10, 2)->default(0.00);
            $table->geometry('current_location', subtype: 'point', srid: 4326)->nullable();
            $table->boolean('is_online')->default(false);
            $table->timestampTz('last_online_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
