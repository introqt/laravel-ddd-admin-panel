<?php

namespace Domain\Blog\Repositories;

use Domain\Blog\Models\Category;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CategoryRepository
 *
 * Eloquent implementation of CategoryRepositoryInterface
 */
class CategoryRepository implements CategoryRepositoryInterface
{
    /**
     * Find a model by its primary key
     */
    public function find(int $id)
    {
        return Category::find($id);
    }

    /**
     * Find all models
     */
    public function all(): Collection
    {
        return Category::all();
    }

    /**
     * Create a new model
     */
    public function create(array $data)
    {
        return Category::create($data);
    }

    /**
     * Update an existing model
     */
    public function update(int $id, array $data): bool
    {
        $category = Category::find($id);
        return $category ? $category->update($data) : false;
    }

    /**
     * Delete a model
     */
    public function delete(int $id): bool
    {
        $category = Category::find($id);
        return $category ? $category->delete() : false;
    }

    /**
     * Find models by attribute
     */
    public function findBy(string $attribute, $value): Collection
    {
        return Category::where($attribute, $value)->get();
    }

    /**
     * Paginate models
     */
    public function paginate(int $perPage = 15)
    {
        return Category::paginate($perPage);
    }

    /**
     * Find category by slug
     */
    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->first();
    }

    /**
     * Find category with posts count
     */
    public function findWithPostsCount()
    {
        return Category::withCount('posts')->get();
    }
}
