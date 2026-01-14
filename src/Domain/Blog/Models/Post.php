<?php

namespace Domain\Blog\Models;

use Domain\Shared\Traits\HasSlug;
use Domain\Shared\Traits\HasUuid;
use Domain\Shared\Traits\Publishable;
use Domain\Blog\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Post
 *
 * Blog post entity
 */
class Post extends Model
{
    use HasFactory, HasSlug, HasUuid, Publishable;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'status',
        'is_featured',
        'published_at',
        'author_id',
        'category_id',
        'seo_title',
        'seo_description',
        'view_count',
        'uuid',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'view_count' => 'integer',
        'status' => PostStatus::class,
    ];

    /**
     * Get the author of the post
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    /**
     * Get the category of the post
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the tags associated with the post
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    /**
     * Increment view count
     */
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    /**
     * Get the slug source column
     */
    public function getSlugSourceColumn(): string
    {
        return 'title';
    }
}
