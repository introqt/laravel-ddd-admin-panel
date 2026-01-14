<?php

namespace Domain\Blog\Repositories;

use Domain\Blog\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Domain\Shared\Contracts\RepositoryInterface;

/**
 * Interface TagRepositoryInterface
 *
 * Contract for Tag repository
 */
interface TagRepositoryInterface extends RepositoryInterface
{
    /**
     * Find tag by slug
     */
    public function findBySlug(string $slug): ?object;

    /**
     * Find or create tag by name
     */
    public function findOrCreateByName(string $name);
}
