<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    /* Route : GET /dashboard — nom : dashboard.index */
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'users' => User::count(),
            'categories' => Category::count(),
        ];
        $recentPosts = Post::with(['category', 'user'])->latest('id')->limit(7)->get();

        return view('dashboard.index', compact('stats', 'recentPosts'));
    }

    /* Route : GET /dashboard/articles — nom : dashboard.articles */
    public function articles()
    {
        $articles = Post::with(['category', 'user'])->latest('id')->limit(10)->get();
        return view('dashboard.articles', compact('articles'));
    }

    /* Route : GET /dashboard/categories — nom : dashboard.categories */
    public function categories()
    {
        $categories = Category::withCount('posts')->get();
        return view('dashboard.categories', compact('categories'));
    }

    /* Route : GET /dashboard/utilisateurs — nom : dashboard.users */
    public function users()
    {
        $users = User::all();
        return view('dashboard.users', compact('users'));
    }

    /* Route : GET /dashboard/commentaires — nom : dashboard.comments */
    public function comments()
    {
        $comments = Comment::with(['post', 'user'])->latest('id')->get();
        return view('dashboard.comments', compact('comments'));
    }

    /* Route : GET /dashboard/reglages — nom : dashboard.settings */
    public function settings()
    {
        return view('dashboard.settings');
    }
}
