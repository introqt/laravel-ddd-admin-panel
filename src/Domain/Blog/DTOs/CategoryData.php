<?php

namespace Domain\Blog\DTOs;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Optional;

/**
 * Class CategoryData
 *
 * Data Transfer Object for Category entity using spatie/laravel-data
 */
class CategoryData extends Data
{
    public function __construct(
        public int|Optional|null $id,
        #[Required, Max(255)]
        public string|Optional $name,
        #[Max(255)]
        public string|Optional|null $slug,
        public string|Optional|null $description,
    ) {
    }
}
