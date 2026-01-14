<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Blog Management</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                    <div class="text-blue-600 dark:text-blue-400 text-sm font-semibold">Total Posts</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                        {{ \Domain\Blog\Models\Post::count() }}
                    </div>
                </div>
                
                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                    <div class="text-green-600 dark:text-green-400 text-sm font-semibold">Categories</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                        {{ \Domain\Blog\Models\Category::count() }}
                    </div>
                </div>
                
                <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                    <div class="text-purple-600 dark:text-purple-400 text-sm font-semibold">Tags</div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                        {{ \Domain\Blog\Models\Tag::count() }}
                    </div>
                </div>
            </div>

            <div class="prose dark:prose-invert max-w-none">
                <h3>Domain-Driven Design Architecture</h3>
                <p>This blog system is built using DDD principles with:</p>
                <ul>
                    <li><strong>Domain Layer:</strong> Models, Repositories, Actions, Events, DTOs in <code>src/Domain/Blog/</code></li>
                    <li><strong>Presentation Layer:</strong> Filament Resources in <code>app/Filament/Resources/Blog/</code></li>
                    <li><strong>Repository Pattern:</strong> Data access abstraction</li>
                    <li><strong>Action Pattern:</strong> Business logic encapsulation</li>
                    <li><strong>Event-Driven:</strong> Domain events for decoupled side effects</li>
                </ul>

                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-4">
                    <p class="text-yellow-800 dark:text-yellow-200 text-sm">
                        <strong>⚠️ Note:</strong> Full CRUD resources (Posts, Categories, Tags) are temporarily disabled due to PHP 8.5 strict typing compatibility with Filament v4.5.2. 
                        The domain code is complete and database is ready. Downgrade to PHP 8.3 to enable all features.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
