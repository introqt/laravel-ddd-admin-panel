<?php

namespace Domain\Blog\Repositories;

use Domain\Blog\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class TagRepository
 *
 * Eloquent implementation of TagRepositoryInterface
 */
class TagRepository implements TagRepositoryInterface
{
    /**
     * Find a model by its primary key
     */
    public function find(int $id)
    {
        return Tag::find($id);
    }

    /**
     * Find all models
     */
    public function all(): Collection
    {
        return Tag::all();
    }

    /**
     * Create a new model
     */
    public function create(array $data)
    {
        return Tag::create($data);
    }

    /**
     * Update an existing model
     */
    public function update(int $id, array $data): bool
    {
        $tag = Tag::find($id);
        return $tag ? $tag->update($data) : false;
    }

    /**
     * Delete a model
     */
    public function delete(int $id): bool
    {
        $tag = Tag::find($id);
        return $tag ? $tag->delete() : false;
    }

    /**
     * Find models by attribute
     */
    public function findBy(string $attribute, $value): Collection
    {
        return Tag::where($attribute, $value)->get();
    }

    /**
     * Paginate models
     */
    public function paginate(int $perPage = 15)
    {
        return Tag::paginate($perPage);
    }

    /**
     * Find tag by slug
     */
    public function findBySlug(string $slug): ?Tag
    {
        return Tag::where('slug', $slug)->first();
    }

    /**
     * Find or create tag by name
     */
    public function findOrCreateByName(string $name)
    {
        return Tag::firstOrCreate(['name' => $name]);
    }
}
