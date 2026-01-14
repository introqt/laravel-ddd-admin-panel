<?php

namespace Domain\Blog\Actions;

use Domain\Blog\DTOs\PostData;
use Domain\Blog\Models\Post;
use Domain\Blog\Repositories\PostRepositoryInterface;
use Domain\Blog\Events\PostCreated;
use Lorisleiva\Actions\Concerns\AsAction;

/**
 * Class CreatePostAction
 *
 * Action for creating new blog posts using lorisleiva/laravel-actions
 */
class CreatePostAction
{
    use AsAction;

    public function __construct(
        private PostRepositoryInterface $postRepository
    ) {
    }

    /**
     * Execute the action
     */
    public function handle(PostData $data): Post
    {
        $post = $this->postRepository->create($data->toArray());

        if (isset($data->tags) && $data->tags) {
            $this->postRepository->syncTags($post->id, $data->tags);
        }

        event(new PostCreated($post));

        return $post;
    }

    /**
     * Get validation rules
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published,scheduled'],
        ];
    }
}
