<?php

namespace App\Traits;

use App\Models\Review;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasReviews
{
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function approvedReviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable')->where('is_approved', true);
    }

    public function pendingReviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable')->where('is_approved', false);
    }

    public function averageRating(): float
    {
        return $this->approvedReviews()->avg('rating') ?? 0.0;
    }

    public function totalReviews(): int
    {
        return $this->approvedReviews()->count();
    }

    public function totalPendingReviews(): int
    {
        return $this->pendingReviews()->count();
    }

    public function hasReviewFrom($user): bool
    {
        return $this->reviews()->where('reviewer_id', $user->id)->exists();
    }

    public function getReviewFrom($user): ?Review
    {
        return $this->reviews()->where('reviewer_id', $user->id)->first();
    }

    public function addReview(array $data, $reviewer): Review
    {
        return $this->reviews()->create([
            'reviewer_id' => $reviewer->id,
            'rating' => $data['rating'] ?? 0.0,
            'comment' => $data['comment'] ?? null,
            'title' => $data['title'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    public function updateReview(array $data, $reviewer): ?Review
    {
        $review = $this->getReviewFrom($reviewer);
        
        if ($review) {
            $review->update([
                'rating' => $data['rating'] ?? $review->rating,
                'comment' => $data['comment'] ?? $review->comment,
                'title' => $data['title'] ?? $review->title,
                'metadata' => $data['metadata'] ?? $review->metadata,
            ]);
        }

        return $review;
    }

    public function deleteReview($reviewer): bool
    {
        $review = $this->getReviewFrom($reviewer);
        
        return $review ? $review->delete() : false;
    }
} 