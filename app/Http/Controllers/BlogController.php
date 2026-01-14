<?php

namespace App\Http\Controllers;

use Domain\Blog\Repositories\PostRepositoryInterface;
use Domain\Blog\Repositories\CategoryRepositoryInterface;
use Domain\Blog\Repositories\TagRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private PostRepositoryInterface $postRepository,
        private CategoryRepositoryInterface $categoryRepository,
        private TagRepositoryInterface $tagRepository,
    ) {}

    public function index(): View
    {
        $posts = $this->postRepository->findPublished(perPage: 12);
        $featuredPosts = $this->postRepository->findFeatured(limit: 3);
        
        return view('blog.index', [
            'posts' => $posts,
            'featuredPosts' => $featuredPosts,
        ]);
    }

    public function show(string $slug): View
    {
        $post = $this->postRepository->findBySlug($slug);
        
        if (!$post || !$post->isPublished()) {
            abort(404);
        }

        $post->incrementViewCount();
        
        $relatedPosts = $this->postRepository->findByCategory($post->category_id, limit: 3)
            ->where('id', '!=', $post->id);
        
        return view('blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function category(string $slug): View
    {
        $category = $this->categoryRepository->findBySlug($slug);
        
        if (!$category) {
            abort(404);
        }

        $posts = $this->postRepository->findByCategory($category->id, perPage: 12);
        
        return view('blog.category', [
            'category' => $category,
            'posts' => $posts,
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = $this->tagRepository->findBySlug($slug);
        
        if (!$tag) {
            abort(404);
        }

        $posts = $this->postRepository->findByTag($tag->id, perPage: 12);
        
        return view('blog.tag', [
            'tag' => $tag,
            'posts' => $posts,
        ]);
    }

    public function search(Request $request): View
    {
        $query = $request->input('q');
        $posts = $this->postRepository->search($query, perPage: 12);
        
        return view('blog.search', [
            'query' => $query,
            'posts' => $posts,
        ]);
    }
}
