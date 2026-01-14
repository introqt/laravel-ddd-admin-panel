<?php

namespace Domain\Blog\Repositories;

use Domain\Shared\Contracts\RepositoryInterface;

/**
 * Interface CategoryRepositoryInterface
 *
 * Contract for Category repository
 */
interface CategoryRepositoryInterface extends RepositoryInterface
{
    /**
     * Find category by slug
     */
    public function findBySlug(string $slug): ?object;

    /**
     * Find category with posts count
     */
    public function findWithPostsCount();
}
