<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(12);
        
        return view('blog-three-grid', ['posts' => $posts]);
    }

    public function twoGrid(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(10);
        
        return view('blog-two-grid', ['posts' => $posts]);
    }

    public function threeGrid(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(12);
        
        return view('blog-three-grid', ['posts' => $posts]);
    }

    public function fourGrid(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(16);
        
        return view('blog-four-grid', ['posts' => $posts]);
    }

    public function fullGrid(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(8);
        
        return view('blog-full-grid', ['posts' => $posts]);
    }

    public function fourGridLeftSidebar(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(12);
        
        return view('blog-four-grid-left-sidebar', ['posts' => $posts]);
    }

    public function fourGridRightSidebar(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(12);
        
        return view('blog-four-grid-right-sidebar', ['posts' => $posts]);
    }

    public function show(BlogPost $post): View
    {
        $post->increment('views_count');
        
        $relatedPosts = BlogPost::where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->where('is_published', true)
            ->limit(5)
            ->get();
        
        return view('single-blog-with', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function magazine(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->latest('published_at')
            ->paginate(12);
        
        return view('magazine', ['posts' => $posts]);
    }
}
