<?php

namespace Domain\Blog\Repositories;

use Domain\Blog\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class PostRepository
 *
 * Eloquent implementation of PostRepositoryInterface
 */
class PostRepository implements PostRepositoryInterface
{
    /**
     * Find a model by its primary key
     */
    public function find(int $id)
    {
        return Post::find($id);
    }

    /**
     * Find all models
     */
    public function all(): Collection
    {
        return Post::all();
    }

    /**
     * Create a new model
     */
    public function create(array $data)
    {
        return Post::create($data);
    }

    /**
     * Update an existing model
     */
    public function update(int $id, array $data): bool
    {
        $post = Post::find($id);
        return $post ? $post->update($data) : false;
    }

    /**
     * Delete a model
     */
    public function delete(int $id): bool
    {
        $post = Post::find($id);
        return $post ? $post->delete() : false;
    }

    /**
     * Find models by attribute
     */
    public function findBy(string $attribute, $value): Collection
    {
        return Post::where($attribute, $value)->get();
    }

    /**
     * Paginate models
     */
    public function paginate(int $perPage = 15)
    {
        return Post::paginate($perPage);
    }

    /**
     * Find published posts
     */
    public function findPublished(?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = Post::published();
        return $perPage ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Find post by slug
     */
    public function findBySlug(string $slug): ?Post
    {
        return Post::where('slug', $slug)->first();
    }

    /**
     * Find posts by category
     */
    public function findByCategory(int $categoryId, ?int $perPage = null, ?int $limit = null): Collection|LengthAwarePaginator
    {
        $query = Post::where('category_id', $categoryId)->published();
        
        if ($limit && !$perPage) {
            return $query->limit($limit)->get();
        }
        
        return $perPage ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Find posts by tag
     */
    public function findByTag(int $tagId, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = Post::whereHas('tags', function ($query) use ($tagId) {
            $query->where('tags.id', $tagId);
        })->published();
        
        return $perPage ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Find featured posts
     */
    public function findFeatured(?int $limit = null): Collection
    {
        $query = Post::where('is_featured', true)->published();
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    /**
     * Search posts by term
     */
    public function search(string $term, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = Post::where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('content', 'like', "%{$term}%")
              ->orWhere('excerpt', 'like', "%{$term}%");
        })->published();
        
        return $perPage ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Sync tags to post
     */
    public function syncTags(int $postId, array $tagIds): void
    {
        $post = Post::find($postId);
        if ($post) {
            $post->tags()->sync($tagIds);
        }
    }
}
