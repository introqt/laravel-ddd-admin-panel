<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class BlogManagement extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.blog-management';

    protected static ?string $navigationLabel = 'Blog Posts';

    protected static ?int $navigationSort = 1;
}
