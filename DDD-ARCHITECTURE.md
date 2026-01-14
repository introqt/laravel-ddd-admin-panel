# Laravel DDD Admin Panel with Filament

A Laravel 12 application implementing Domain-Driven Design (DDD) architecture with Filament v4 admin panel for managing blog content.

## Architecture Overview

This project follows Domain-Driven Design principles with clear separation between:
- **Domain Layer** (`src/Domain/`) - Business logic, models, and domain rules
- **Application Layer** (`app/`) - Framework integration and presentation (Filament resources)
- **Infrastructure Layer** - Database, external services

### DDD Structure

```
src/Domain/
├── Shared/
│   ├── Traits/
│   │   ├── HasSlug.php - Auto-generates slugs
│   │   ├── HasUuid.php - Auto-generates UUIDs
│   │   └── Publishable.php - Publishing functionality
│   └── Contracts/
│       └── RepositoryInterface.php - Base repository contract
│
└── Blog/
    ├── Models/
    │   ├── Post.php
    │   ├── Category.php
    │   └── Tag.php
    ├── DTOs/
    │   ├── PostData.php
    │   ├── CategoryData.php
    │   └── TagData.php
    ├── Enums/
    │   └── PostStatus.php (DRAFT, PUBLISHED, SCHEDULED)
    ├── Repositories/
    │   ├── PostRepositoryInterface.php
    │   ├── PostRepository.php
    │   ├── CategoryRepositoryInterface.php
    │   ├── CategoryRepository.php
    │   ├── TagRepositoryInterface.php
    │   └── TagRepository.php
    ├── Actions/
    │   ├── CreatePostAction.php
    │   ├── UpdatePostAction.php
    │   └── PublishPostAction.php
    ├── Events/
    │   ├── PostCreated.php
    │   └── PostPublished.php
    ├── Observers/
    │   └── PostObserver.php
    ├── Providers/
    │   └── BlogServiceProvider.php
    └── Database/Migrations/
        ├── 2026_01_14_000001_create_categories_table.php
        ├── 2026_01_14_000002_create_tags_table.php
        ├── 2026_01_14_000003_create_posts_table.php
        └── 2026_01_14_000004_create_post_tag_table.php
```

## Features

### Blog Domain
- **Posts** with rich content, featured images, SEO fields, publishing scheduling
- **Categories** for organizing posts
- **Tags** with many-to-many relationships
- **Auto-slug generation** from titles
- **UUID support** for all entities
- **Publishable trait** with draft/published/scheduled states
- **Repository pattern** for data access abstraction
- **Domain events** (PostCreated, PostPublished)
- **Actions** for encapsulated business logic

### Post Features
- Title, slug, content (rich text)
- Excerpt, featured image
- Status (draft, published, scheduled)
- Publishing scheduling with `published_at`
- Featured posts flag
- SEO title and description
- View counter
- Author (User relationship)
- Category relationship
- Tags (many-to-many)
- UUID for external APIs

## Installation & Setup

### Prerequisites
- Docker Desktop (running)
- WSL 2 (for Windows)
- Git

### Step 1: Install Dependencies

The packages needed are already configured in `composer.json`:
- `filament/filament ^4.0`
- `spatie/laravel-data ^4.12`
- `lorisleiva/laravel-actions ^2.8`

Install them:
```bash
# In WSL
cd ~/admin-demo
docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest composer install
```

### Step 2: Install Filament

```bash
docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest php artisan filament:install --panels
```

This creates the admin panel at `/admin`.

### Step 3: Start Docker Containers

```bash
cd ~/admin-demo
./vendor/bin/sail up -d
```

This starts:
- Laravel application (PHP 8.3)
- MySQL database
- Redis cache

### Step 4: Run Migrations

```bash
./vendor/bin/sail artisan migrate
```

This creates:
- `categories` table
- `tags` table
- `posts` table (with all fields: uuid, slug, content, seo fields, etc.)
- `post_tag` pivot table

### Step 5: Create Admin User

```bash
./vendor/bin/sail artisan make:filament-user
```

Enter:
- Name
- Email
- Password (min 8 characters)

### Step 6: Access Admin Panel

Navigate to: `http://localhost/admin`

Login with the credentials you created.

## Next Steps: Creating Filament Resources

To complete the admin panel, create Filament resources for managing Posts, Categories, and Tags:

```bash
# Post Resource with full CRUD
./vendor/bin/sail artisan make:filament-resource Post --generate

# Category Resource
./vendor/bin/sail artisan make:filament-resource Category --generate

# Tag Resource
./vendor/bin/sail artisan make:filament-resource Tag --generate
```

These resources should be placed in `app/Filament/Resources/Blog/` and configured to use the domain actions and repositories.

### Example Post Resource Structure

The PostResource should include:
- **Form with Tabs**:
  - Content Tab: Title, Slug, Content (RichEditor), Excerpt, Featured Image
  - SEO Tab: SEO Title, SEO Description
  - Settings Tab: Status (Select), Category (Select), Tags (MultiSelect), Is Featured (Toggle), Published At (DateTimePicker)
- **Table**:
  - Columns: Title, Status (Badge), Category, Featured (Icon), Published At
  - Filters: Status, Category, Date Range
  - Actions: View, Edit, Delete, Publish
  - Bulk Actions: Publish, Unpublish, Delete

## Repository Pattern Usage

Instead of direct Eloquent calls in Filament resources, use repositories:

```php
use Domain\Blog\Repositories\PostRepositoryInterface;
use Domain\Blog\Actions\CreatePostAction;

// In Filament Resource
public static function form(Form $form): Form
{
    return $form->schema([
        // form fields
    ]);
}

protected function handleRecordCreation(array $data): Model
{
    $action = app(CreatePostAction::class);
    return $action->execute(PostData::from($data));
}
```

## Domain Events

The application fires domain events that you can listen to:

- `PostCreated` - When a new post is created
- `PostPublished` - When a post is published

Create listeners in `app/Listeners/` or handle them in `EventServiceProvider`.

## Publishing Flow

Posts can be in three states:
1. **Draft** - `published_at` is NULL
2. **Published** - `published_at` is in the past
3. **Scheduled** - `published_at` is in the future

Use the `PublishPostAction` or model methods:
```php
$post->publish(); // Publish now
$post->publishAt(Carbon::tomorrow()); // Schedule
$post->unpublish(); // Revert to draft
```

## Coding Standards

- **PHP Version**: 8.2+
- **Indentation**: 4 spaces
- **Naming**:
  - Classes: PascalCase
  - Methods: camelCase
  - Constants: UPPER_CASE
- **Documentation**: PHPDoc for all classes and public methods
- **No inline comments** - Use PHPDoc only

## Project Location

- WSL: `~/admin-demo`
- Windows: `C:\Users\mykyta.kolotylo\code\work\git\admin-demo`

## Troubleshooting

### Docker Compose Issues
If `./vendor/bin/sail up -d` fails, try:
```bash
cd ~/admin-demo
docker compose up -d
```

### Permission Issues
```bash
chmod +x vendor/bin/sail
```

### Package Installation Issues
If Docker package installation fails, install PHP 8.3 locally and use:
```bash
composer install
composer require filament/filament:"^4.0"
```

## Technologies

- **Laravel 12** - Latest Laravel framework
- **Filament v4** - Admin panel framework
- **PHP 8.3** - Latest PHP via Docker
- **MySQL 8** - Database
- **Redis** - Caching
- **Docker/Sail** - Development environment
- **Livewire 3** - Frontend reactivity (via Filament)
- **Alpine.js** - JavaScript framework (via Filament)
- **Tailwind CSS** - Styling (via Filament)

## License

MIT
