<?php

namespace Domain\Blog\Events;

use Domain\Blog\Models\Post;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Class PostCreated
 *
 * Event fired when a new post is created
 */
class PostCreated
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
