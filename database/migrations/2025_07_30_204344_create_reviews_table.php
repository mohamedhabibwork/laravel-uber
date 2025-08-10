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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->morphs('reviewable');
            $table->foreignIdFor(User::class, 'reviewer_id')->constrained()->onDelete('cascade');
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->text('comment')->nullable();
            $table->string('title')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestampTz('approved_at')->nullable();
            $table->foreignIdFor(User::class, 'approved_by')->nullable()->constrained()->onDelete('set null');
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['reviewable_type', 'reviewable_id', 'reviewer_id'], 'unique_review');
            $table->index(['reviewer_id']);
            $table->index(['rating']);
            $table->index(['is_approved']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
