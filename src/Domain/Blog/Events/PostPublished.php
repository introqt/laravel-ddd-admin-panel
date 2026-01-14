<?php

namespace Domain\Blog\Events;

use Domain\Blog\Models\Post;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Class PostPublished
 *
 * Event fired when a post is published
 */
class PostPublished
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance
     */
    public function __construct(
        public Post $post
    ) {
    }
}
