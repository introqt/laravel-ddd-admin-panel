# Laravel DDD Admin Panel - Quick Start

Complete Laravel 12 application with Domain-Driven Design and Filament v4 admin panel.

## 🎯 What's Included

### ✅ Fully Implemented DDD Architecture
- **Domain Layer** with Blog domain (Posts, Categories, Tags)
- **Shared Traits** (HasSlug, HasUuid, Publishable)
- **Repository Pattern** with interfaces and implementations
- **Action Pattern** (CreatePost, UpdatePost, PublishPost)
- **Domain Events** (PostCreated, PostPublished)
- **DTOs** for data transfer
- **Enums** (PostStatus: draft/published/scheduled)

### ✅ Complete Filament Resources
- **PostResource** - Rich editor, image uploads, SEO fields, tabs, filters, bulk actions
- **CategoryResource** - Manage post categories
- **TagResource** - Manage post tags

### ✅ Database Schema
- Posts table with 15+ fields (uuid, slug, content, seo, etc.)
- Categories, Tags, and pivot tables
- Foreign keys and indexes

## 🚀 Quick Setup (Choose One Method)

### Method 1: Automated Setup Script
```bash
cd ~/admin-demo
chmod +x setup.sh
./setup.sh
```

### Method 2: Manual Steps
```bash
cd ~/admin-demo

# 1. Install Filament
docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest \
  composer require filament/filament:"^4.0"

docker run --rm -v ~/admin-demo:/opt -w /opt laravelsail/php83-composer:latest \
  php artisan filament:install --panels

# 2. Start Docker
docker compose up -d

# 3. Run migrations
./vendor/bin/sail artisan migrate

# 4. Create admin user
./vendor/bin/sail artisan make:filament-user
```

## 🌐 Access

**Admin Panel:** http://localhost/admin

## 📖 Features Showcase

### Post Management
- **Content Tab**: Title, slug (auto-generated), rich text editor, excerpt, featured image
- **SEO Tab**: Meta title, meta description  
- **Settings Tab**: Status, category, tags, featured toggle, publish scheduling, author

### Advanced Features
- 🔍 Search & filters (status, category, featured, date range)
- 📊 Table with badges, icons, images
- ⚡ Bulk actions (publish, unpublish, delete)
- 📈 Navigation badges showing draft count
- 🎨 Image editor for featured images
- 📅 DateTime picker for scheduling
- 🏷️ Multi-select tags with create option
- 📂 Category select with inline creation

## 🏗️ Architecture Highlights

### DDD Structure
```
src/Domain/Blog/
├── Models/          # Post, Category, Tag
├── Repositories/    # Data access layer
├── Actions/         # Business logic
├── DTOs/           # Data transfer objects
├── Events/         # Domain events
├── Enums/          # PostStatus enum
└── Observers/      # Model observers
```

### Separation of Concerns
- **Domain Layer**: Pure business logic (src/Domain/)
- **Application Layer**: Filament resources (app/Filament/)
- **Infrastructure**: Migrations, database

## 📝 Example Usage

### Publishing Flow
```php
// Posts can be:
- Draft (published_at = NULL)
- Published (published_at <= now)  
- Scheduled (published_at > now)

// Using Publishable trait:
$post->publish();                    // Publish now
$post->publishAt(Carbon::tomorrow()); // Schedule
$post->unpublish();                  // Back to draft
```

### Repository Pattern
```php
use Domain\Blog\Repositories\PostRepositoryInterface;

$repo = app(PostRepositoryInterface::class);
$published = $repo->findPublished();
$featured = $repo->findFeatured();
```

## 🛠️ Tech Stack
- Laravel 12
- Filament v4
- PHP 8.3
- MySQL 8
- Redis
- Docker/Sail
- Livewire 3
- Alpine.js
- Tailwind CSS

## 📚 Documentation
See [DDD-ARCHITECTURE.md](DDD-ARCHITECTURE.md) for complete documentation.

## 🎨 Customization

### Adding More Fields
Edit [PostResource.php](app/Filament/Resources/Blog/PostResource.php) and add to form schema.

### Custom Actions
Add to PostResource table actions or create new action classes in Domain layer.

### Dashboard Widgets
Run: `./vendor/bin/sail artisan make:filament-widget PostStats`

## 🐛 Troubleshooting

### Docker Issues
```bash
# Fix permissions
chmod +x vendor/bin/sail

# Restart containers
docker compose down
docker compose up -d
```

### Database Connection
Check `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
```

## ✨ Next Steps
1. Add more domain features (Comments, Authors)
2. Create dashboard widgets
3. Implement roles & permissions
4. Add API endpoints
5. Create frontend views

Enjoy your DDD-powered Laravel admin panel! 🎉
