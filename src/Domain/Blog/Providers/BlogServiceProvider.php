<?php

namespace Domain\Blog\Providers;

use Domain\Blog\Models\Post;
use Domain\Blog\Observers\PostObserver;
use Domain\Blog\Repositories\PostRepository;
use Domain\Blog\Repositories\PostRepositoryInterface;
use Domain\Blog\Repositories\CategoryRepository;
use Domain\Blog\Repositories\CategoryRepositoryInterface;
use Domain\Blog\Repositories\TagRepository;
use Domain\Blog\Repositories\TagRepositoryInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Class BlogServiceProvider
 *
 * Service provider for Blog domain
 */
class BlogServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        Post::observe(PostObserver::class);

        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }
}
