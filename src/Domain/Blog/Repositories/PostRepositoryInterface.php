<?php

namespace Domain\Blog\Repositories;

use Domain\Shared\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface PostRepositoryInterface
 *
 * Contract for Post repository
 */
interface PostRepositoryInterface extends RepositoryInterface
{
    /**
     * Find published posts
     */
    public function findPublished(?int $perPage = null): Collection|LengthAwarePaginator;

    /**
     * Find post by slug
     */
    public function findBySlug(string $slug): ?object;

    /**
     * Find posts by category
     */
    public function findByCategory(int $categoryId, ?int $perPage = null, ?int $limit = null): Collection|LengthAwarePaginator;

    /**
     * Find posts by tag
     */
    public function findByTag(int $tagId, ?int $perPage = null): Collection|LengthAwarePaginator;

    /**
     * Find featured posts
     */
    public function findFeatured(?int $limit = null): Collection;

    /**
     * Search posts by term
     */
    public function search(string $term, ?int $perPage = null): Collection|LengthAwarePaginator;

    /**
     * Sync tags to post
     */
    public function syncTags(int $postId, array $tagIds): void;
}
