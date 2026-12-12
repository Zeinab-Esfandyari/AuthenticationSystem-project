<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }


    public function create()
    // public function create(Post $post)
    {
        // Gate::authorize('create-post');
        // Gate::authorize('create', Post::class);
        // Gate::authorize('create', $post);


        // if (!Gate::allows('create-post')) {
        //     // abort(403);
        //     return redirect()->route('home');
        // }

        if (!Gate::allows('create-post', Post::class)) {

            return redirect()->route('home');
        }
        dd("Create Post");
    }
}
