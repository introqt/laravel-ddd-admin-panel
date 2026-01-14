<?php

namespace Domain\Blog\DTOs;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Optional;

/**
 * Class PostData
 *
 * Data Transfer Object for Post entity using spatie/laravel-data
 */
class PostData extends Data
{
    public function __construct(
        public int|Optional|null $id,
        #[Required, Max(255)]
        public string|Optional $title,
        #[Max(255)]
        public string|Optional|null $slug,
        #[Required]
        public string|Optional $content,
        #[Max(500)]
        public string|Optional|null $excerpt,
        public string|Optional|null $featured_image,
        public string|Optional $status,
        public bool|Optional $is_featured,
        public string|Optional|null $published_at,
        public int|Optional|null $author_id,
        public int|Optional|null $category_id,
        #[Max(60)]
        public string|Optional|null $seo_title,
        #[Max(160)]
        public string|Optional|null $seo_description,
        public int|Optional $view_count,
        public array|Optional|null $tags,
    ) {
    }
}
