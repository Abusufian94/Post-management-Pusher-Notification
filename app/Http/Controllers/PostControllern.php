<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    protected PostService $posts;

    public function __construct(PostService $posts)
    {
        $this->middleware('auth');
        $this->posts = $posts;
    }

    

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'nullable'
        ]);

        $post = $this->posts->createForUser(Auth::id(), $data);

        return response()->json(['message' => 'Post created', 'post' => $post]);
    }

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

    public function destroy(Post $post)
    {
        return 'hi';
        $this->authorize('delete', $post);

        $this->posts->delete($post);

        return response()->json(['message' => 'Post deleted']);
    }

     public function datatable(Request $request)
    {
        $filters = [
            'user_id' => $request->get('user_id'),
        ];

        $query = $this->posts->dataTableQuery($filters);

        return DataTables::eloquent($query)
            ->addColumn('author', function (Post $post) {
                return optional($post->author)->name;
            })
            ->editColumn('created_at', function (Post $post) {
                return $post->created_at->diffForHumans();
            })
            ->addColumn('actions', function (Post $post) {
                return view('admin.posts._actions', compact('post'))->render();
            })
            ->rawColumns(['actions'])
            ->toJson();
    }
}
