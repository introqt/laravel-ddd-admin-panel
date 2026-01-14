<?php

namespace Domain\Blog\DTOs;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Optional;

/**
 * Class TagData
 *
 * Data Transfer Object for Tag entity using spatie/laravel-data
 */
class TagData extends Data
{
    public function __construct(
        public int|Optional|null $id,
        #[Required, Max(255)]
        public string|Optional $name,
        #[Max(255)]
        public string|Optional|null $slug,
    ) {
    }
}
