<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;

class MainController extends Controller
{
    /** Route : GET / — nom : home — Vue : public/index.blade.php */
    public function index()
    {
        $articles = Post::with(['category', 'user'])->withCount('comments')->latest('id')->limit(3)->get();
        $categories = Category::limit(5)->get();
        $stats = [
            'posts' => Post::count(),
            'categories' => Category::count(),
            'comments' => Comment::count(),
        ];

        return view('public.index', compact('articles', 'categories', 'stats'));
    }

    /** Route : GET /articles — nom : articles.index */
    public function articles()
    {
        $articles = Post::with(['category', 'user'])->withCount('comments')->latest('id')->limit(10)->get();
        $categories = Category::withCount('posts')->get();
        $totalArticles = Post::count();
        $totalCategories = Category::count();

        return view('public.articles', compact('articles', 'categories', 'totalArticles', 'totalCategories'));
    }

    /**
     * Route : GET /articles/{slug} — nom : articles.show
     
     */
    public function article(string $slug)
    {
       
        return view('public.article', compact('slug'));
    }

    /** Route : GET /categories — nom : categories.index */
    public function categories()
    {
        $categories = Category::withCount('posts')->get();
        return view('public.categories', compact('categories'));
    }

    /** Route : GET /about — nom : about */
    public function about()
    {
        $users = \App\Models\User::withCount('posts')->get();
        $stats = [
            'posts' => Post::count(),
            'users' => \App\Models\User::count(),
            'comments' => Comment::count(),
        ];
        return view('public.about', compact('users', 'stats'));
    }
}
