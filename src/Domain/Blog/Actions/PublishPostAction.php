<?php

namespace Domain\Blog\Actions;

use Domain\Blog\Models\Post;
use Domain\Blog\Repositories\PostRepositoryInterface;
use Domain\Blog\Events\PostPublished;
use Carbon\Carbon;
use Lorisleiva\Actions\Concerns\AsAction;

/**
 * Class PublishPostAction
 *
 * Action for publishing blog posts using lorisleiva/laravel-actions
 */
class PublishPostAction
{
    use AsAction;

    public function __construct(
        private PostRepositoryInterface $postRepository
    ) {
    }

    /**
     * Execute the action
     */
    public function handle(int $postId, ?Carbon $publishAt = null): bool
    {
        $post = $this->postRepository->find($postId);

        if (!$post) {
            return false;
        }

        if ($publishAt) {
            $post->publishAt($publishAt);
        } else {
            $post->publish();
        }

        event(new PostPublished($post));

        return true;
    }

    /**
     * Get action as invokable controller
     */
    public function asController(Post $post, ?string $publishAt = null): bool
    {
        $date = $publishAt ? Carbon::parse($publishAt) : null;
        return $this->handle($post->id, $date);
    }
}
