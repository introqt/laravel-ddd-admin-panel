@extends('layouts.blog')

@section('title', 'Search Results')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Search Results</h1>
        @if($query)
        <p class="mt-2 text-lg text-gray-600">Showing results for: <strong>{{ $query }}</strong></p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($posts as $post)
        <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            @if($post->featured_image)
            <img src="/storage/{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
            @endif
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-2">
                    @if($post->category)
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $post->category->name }}
                    </a>
                    <span class="mx-2">&middot;</span>
                    @endif
                    <time datetime="{{ $post->published_at }}">{{ $post->published_at?->format('M d, Y') }}</time>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                    <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-blue-600">
                        {{ $post->title }}
                    </a>
                </h3>
                <p class="text-gray-600 mb-4">{{ $post->excerpt }}</p>
                <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    Read more →
                </a>
            </div>
        </article>
        @empty
        <div class="col-span-3 text-center py-12">
            <p class="text-gray-500 text-lg">No posts found matching your search.</p>
            <a href="{{ route('blog.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
                Browse all posts
            </a>
        </div>
        @endforelse
    </div>

    @if($posts->hasPages())
    <div class="mt-8">
        {{ $posts->appends(['q' => $query])->links() }}
    </div>
    @endif

    <div class="mt-8">
        <a href="{{ route('blog.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Blog
        </a>
    </div>
</div>
@endsection
