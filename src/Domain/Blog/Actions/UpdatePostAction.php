<?php

namespace Domain\Blog\Actions;

use Domain\Blog\DTOs\PostData;
use Domain\Blog\Models\Post;
use Domain\Blog\Repositories\PostRepositoryInterface;
use Lorisleiva\Actions\Concerns\AsAction;

/**
 * Class UpdatePostAction
 *
 * Action for updating existing blog posts using lorisleiva/laravel-actions
 */
class UpdatePostAction
{
    use AsAction;

    public function __construct(
        private PostRepositoryInterface $postRepository
    ) {
    }

    /**
     * Execute the action
     */
    public function handle(int $postId, PostData $data): bool
    {
        $updated = $this->postRepository->update($postId, $data->toArray());

        if ($updated && isset($data->tags) && $data->tags !== null) {
            $this->postRepository->syncTags($postId, $data->tags);
        }

        return $updated;
    }

    /**
     * Get validation rules
     */
    public function rules(): array
    {
        return [
            'title' => ['string', 'max:255'],
            'content' => ['string'],
        ];
    }
}
