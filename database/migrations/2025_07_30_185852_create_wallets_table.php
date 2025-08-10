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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->morphs('walletable'); // Polymorphic relationship
            $table->string('currency', 3)->default('USD');
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->decimal('total_credited', 15, 2)->nullable()->default(0.00);
            $table->decimal('total_debited', 15, 2)->nullable()->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('last_transaction_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
