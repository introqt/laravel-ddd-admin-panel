<?php

namespace Domain\Blog\Observers;

use Domain\Blog\Models\Post;
use Illuminate\Support\Str;

/**
 * Class PostObserver
 *
 * Observer for Post model lifecycle events
 */
class PostObserver
{
    /**
     * Handle the Post "creating" event
     */
    public function creating(Post $post): void
    {
        if (empty($post->uuid)) {
            $post->uuid = (string) Str::uuid();
        }

        if (empty($post->slug) && !empty($post->title)) {
            $post->slug = Str::slug($post->title);
        }
    }

    /**
     * Handle the Post "updating" event
     */
    public function updating(Post $post): void
    {
        if ($post->isDirty('title') && empty($post->slug)) {
            $post->slug = Str::slug($post->title);
        }
    }
}
