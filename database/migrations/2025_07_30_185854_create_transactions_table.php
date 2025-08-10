<?php

use App\Models\Wallet;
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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Wallet::class)->constrained()->onDelete('cascade');
            $table->string('transaction_number')->index();
            $table->string('type'); // deposit, withdrawal, transfer, payment, refund, fee, bonus
            $table->string('status')->default('pending'); // pending, completed, failed, cancelled
            $table->string('reference')->nullable(); // External reference number
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_before', 15, 2);
            $table->decimal('balance_after', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Additional transaction data
            $table->morphs('transactionable'); // Polymorphic relationship for related models
            $table->timestampTz('processed_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['transaction_number', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
