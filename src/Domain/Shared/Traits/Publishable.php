<?php

namespace Domain\Shared\Traits;

use Carbon\Carbon;

/**
 * Trait Publishable
 *
 * Manages published_at timestamp for publishable models
 */
trait Publishable
{
    /**
     * Check if the model is published
     */
    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    /**
     * Check if the model is draft
     */
    public function isDraft(): bool
    {
        return $this->published_at === null;
    }

    /**
     * Check if the model is scheduled for publishing
     */
    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->isFuture();
    }

    /**
     * Publish the model now
     */
    public function publish(): bool
    {
        $this->published_at = Carbon::now();
        return $this->save();
    }

    /**
     * Unpublish the model
     */
    public function unpublish(): bool
    {
        $this->published_at = null;
        return $this->save();
    }

    /**
     * Schedule the model for publishing
     */
    public function publishAt(Carbon $dateTime): bool
    {
        $this->published_at = $dateTime;
        return $this->save();
    }

    /**
     * Scope to only published models
     */
    public function scopePublished($query)
    {
        return $query->where('published_at', '<=', Carbon::now());
    }

    /**
     * Scope to only draft models
     */
    public function scopeDraft($query)
    {
        return $query->whereNull('published_at');
    }

    /**
     * Scope to only scheduled models
     */
    public function scopeScheduled($query)
    {
        return $query->where('published_at', '>', Carbon::now());
    }
}
