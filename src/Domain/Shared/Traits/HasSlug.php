<?php

namespace Domain\Shared\Traits;

use Illuminate\Support\Str;

/**
 * Trait HasSlug
 *
 * Automatically generates slugs from a specified attribute
 */
trait HasSlug
{
    /**
     * Boot the HasSlug trait
     */
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getSlugColumn()})) {
                $model->{$model->getSlugColumn()} = Str::slug($model->{$model->getSlugSourceColumn()});
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty($model->getSlugSourceColumn()) && empty($model->{$model->getSlugColumn()})) {
                $model->{$model->getSlugColumn()} = Str::slug($model->{$model->getSlugSourceColumn()});
            }
        });
    }

    /**
     * Get the column name for the slug
     */
    public function getSlugColumn(): string
    {
        return 'slug';
    }

    /**
     * Get the source column name for generating the slug
     */
    public function getSlugSourceColumn(): string
    {
        return 'title';
    }
}
