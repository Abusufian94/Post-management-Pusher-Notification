<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use Illuminate\Pagination\Paginator;

use App\Models\Post;


class HomeController extends Controller
{
    public function index()
{
    $page = request()->get('page', 1);
    $cacheKey = "posts_page_{$page}";

    $posts = Cache::remember($cacheKey, 60, function () use ($page) {
        return Post::with('author')
            ->withCount('comments')
            ->latest()
            ->paginate(8, ['*'], 'page', $page);
    });
    //return $posts;

    return view('post.index', compact('posts'));
}

public function show(Post $post)
{
    
    $post->load(['author', 'comments.user']);

    return view('post.show', compact('post'));
}

}
