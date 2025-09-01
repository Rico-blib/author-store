<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // fetch published posts, newest first, eager-load author to avoid N+1
        $posts = Post::published()
            ->with('user') // or ->with('author') depending on your Post relation name
            ->latest('published_at')
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(Post $post)
    {
        // ensure the post is published and visible
        if (! $post->is_published || ! $post->published_at || $post->published_at->gt(now())) {
            abort(404);
        }

        return view('blog.show', compact('post'));
    }
}
