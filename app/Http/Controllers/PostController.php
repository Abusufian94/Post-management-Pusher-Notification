<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PostService;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;



class PostController extends Controller
{
    use AuthorizesRequests;
    protected PostService $posts;

    public function __construct(PostService $posts)
    {
        $this->posts = $posts;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return response()->json(
            $this->posts->listForUser(Auth::id(), $request->search)
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $data = $request->validate([
            'title' => 'required',
            'content' => 'nullable'
        ]);

        $post = $this->posts->createForUser(Auth::id(), $data);
        $post['url'] = route('admin.posts.edit', $post->id);
       event(new \App\Events\PostCreated($post));



        return response()->json(['message' => 'Post created', 'post' => $post]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            $this->posts->getPost($id)
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, Post $post)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'title' => 'required',
            'content' => 'nullable'
        ]);

        $updated = $this->posts->update($post, $data);

        return response()->json(['message' => 'Post updated', 'post' => $updated]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $this->posts->delete($post);

        return response()->json(['message' => 'Post deleted']);
    }
}
