@extends('layouts.blog')

@section('title', 'Blog')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($featuredPosts->isNotEmpty())
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredPosts as $post)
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
            @endforeach
        </div>
    </div>
    @endif

    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Latest Posts</h2>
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
                    <div class="flex items-center justify-between">
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            Read more →
                        </a>
                        <span class="text-sm text-gray-500">{{ $post->view_count }} views</span>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">No posts published yet.</p>
            </div>
            @endforelse
        </div>

        @if($posts->hasPages())
        <div class="mt-8">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
