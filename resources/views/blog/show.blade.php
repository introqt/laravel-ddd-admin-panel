@extends('layouts.blog')

@section('title', $post->seo_title ?: $post->title)

@push('meta')
    @if($post->seo_description)
    <meta name="description" content="{{ $post->seo_description }}">
    @endif
    @if($post->seo_keywords)
    <meta name="keywords" content="{{ $post->seo_keywords }}">
    @endif
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <header class="mb-8">
        <div class="flex items-center text-sm text-gray-500 mb-4">
            @if($post->category)
            <a href="{{ route('blog.category', $post->category->slug) }}" class="text-blue-600 hover:text-blue-800">
                {{ $post->category->name }}
            </a>
            <span class="mx-2">&middot;</span>
            @endif
            <time datetime="{{ $post->published_at }}">{{ $post->published_at?->format('F d, Y') }}</time>
            <span class="mx-2">&middot;</span>
            <span>{{ $post->view_count }} views</span>
        </div>
        
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
        
        @if($post->excerpt)
        <p class="text-xl text-gray-600">{{ $post->excerpt }}</p>
        @endif

        @if($post->author)
        <div class="flex items-center mt-6">
            <div class="text-sm">
                <p class="text-gray-900 font-medium">{{ $post->author->name }}</p>
                <p class="text-gray-500">{{ $post->published_at?->diffForHumans() }}</p>
            </div>
        </div>
        @endif
    </header>

    @if($post->featured_image)
    <div class="mb-8">
        <img src="/storage/{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-lg">
    </div>
    @endif

    <div class="prose prose-lg max-w-none mb-8">
        {!! $post->content !!}
    </div>

    @if($post->tags->isNotEmpty())
    <div class="border-t border-b border-gray-200 py-6 mb-8">
        <div class="flex items-center flex-wrap gap-2">
            <span class="text-sm font-medium text-gray-700">Tags:</span>
            @foreach($post->tags as $tag)
            <a href="{{ route('blog.tag', $tag->slug) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">
                {{ $tag->name }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($relatedPosts->isNotEmpty())
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $relatedPost)
            <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                @if($relatedPost->featured_image)
                <img src="/storage/{{ $relatedPost->featured_image }}" alt="{{ $relatedPost->title }}" class="w-full h-40 object-cover">
                @endif
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <a href="{{ route('blog.show', $relatedPost->slug) }}" class="hover:text-blue-600">
                            {{ $relatedPost->title }}
                        </a>
                    </h3>
                    <p class="text-sm text-gray-600">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
    @endif

    <div class="mt-8">
        <a href="{{ route('blog.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to Blog
        </a>
    </div>
</article>
@endsection
