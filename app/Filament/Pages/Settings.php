<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Settings extends Page
{
    protected string $view = 'filament.pages.settings';
    
    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-cog-6-tooth';
    }
    
    public static function getNavigationLabel(): string
    {
        return 'Settings';
    }
}
