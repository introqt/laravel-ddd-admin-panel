<?php

namespace Domain\Shared\Contracts;

use Illuminate\Database\Eloquent\Collection;

/**
 * Interface RepositoryInterface
 *
 * Base repository contract for data access layer
 */
interface RepositoryInterface
{
    /**
     * Find a model by its primary key
     */
    public function find(int $id);

    /**
     * Find all models
     */
    public function all(): Collection;

    /**
     * Create a new model
     */
    public function create(array $data);

    /**
     * Update an existing model
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a model
     */
    public function delete(int $id): bool;

    /**
     * Find models by attribute
     */
    public function findBy(string $attribute, $value): Collection;

    /**
     * Paginate models
     */
    public function paginate(int $perPage = 15);
}
