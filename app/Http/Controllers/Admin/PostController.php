<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Repositories\PostRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use App\Models\Post;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class PostController extends Controller
{
    public function __construct(
        protected PostRepositoryInterface $posts,
        protected UserRepositoryInterface $users,
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = $this->users->getUserNames();
        

        return view('admin.posts.index', compact('authors'));
    }

     public function datatable(Request $request)
    {
        $filters = [
            'user_id' => $request->get('user_id'),
        ];

        $query = $this->posts->dataTableQuery($filters);
       
        return DataTables::eloquent($query)
            ->addColumn('author', fn(Post $post) => optional($post->author)->name)
            ->addColumn('comments_count', fn(Post $post) => $post->comments_count) // ✅ uses eager-loaded value
            ->editColumn('created_at', fn(Post $post) => $post->created_at->diffForHumans())
            ->addColumn('actions', fn(Post $post) => view('admin.posts._actions', compact('post'))->render())
            ->rawColumns(['actions'])
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        

        return view('admin.posts.create', [
            'post'  => new Post(),
            'users' => [],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = $this->posts->create($request->validated());

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $post  = $this->posts->find($id);
        $users = $this->users->getUserNames();

        abort_unless($post, 404);

        return view('admin.posts.edit', compact('post', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, int $id)
    {
        $post = $this->posts->find($id);
        abort_unless($post, 404);

        $this->posts->update($post, $request->validated());

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $post = $this->posts->find($id);
        abort_unless($post, 404);

        $this->posts->delete($post);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}
