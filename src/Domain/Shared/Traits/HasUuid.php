<?php

namespace Domain\Shared\Traits;

use Illuminate\Support\Str;

/**
 * Trait HasUuid
 *
 * Automatically generates UUIDs for models
 */
trait HasUuid
{
    /**
     * Boot the HasUuid trait
     */
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getUuidColumn()})) {
                $model->{$model->getUuidColumn()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the column name for the UUID
     */
    public function getUuidColumn(): string
    {
        return 'uuid';
    }
}
