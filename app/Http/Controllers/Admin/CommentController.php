<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCommentRequest;
use App\Http\Requests\Admin\UpdateCommentRequest;
use App\Repositories\CommentRepositoryInterface;
use App\Repositories\PostRepositoryInterface;
use App\Repositories\UserRepositoryInterface;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommentController extends Controller
{
    public function __construct(
        protected CommentRepositoryInterface $comments,
        protected PostRepositoryInterface $posts,
        protected UserRepositoryInterface $users,
    ) {}

    /**
     * List comments for a given post (page with DataTable).
     */
    public function index(int $postId)
    {
        $post = $this->posts->find($postId);
        abort_unless($post, 404);

        // for optional filter by author
        $authors = $this->users->dataTableQuery([])->select('id', 'name')->distinct()->get();

        return view('admin.comments.index', compact('post', 'authors'));
    }

    /**
     * DataTable JSON endpoint for comments of a post.
     */
    public function datatable(Request $request, int $postId)
    {
        $post = $this->posts->find($postId);
        //return $post;
        // abort_unless($post, 404);

        $filters = [
            'post_id' => $postId,
            'user_id' => $request->get('user_id'),
        ];

        $query = $this->comments->dataTableQuery($filters);

          return DataTables::eloquent($query)
        ->addColumn('user', fn(Comment $comment) => optional($comment->user)->name)
        ->editColumn('created_at', fn(Comment $comment) => $comment->created_at->diffForHumans())
        ->addColumn('actions', function (Comment $comment) use ($post) {
            return view('admin.comments._actions', compact('comment', 'post'))->render();
        })

        ->rawColumns(['actions'])
        ->toJson();
    }


    /**
     * Show create comment form.
     */
    public function create(int $postId)
    {
        $post = $this->posts->find($postId);
        abort_unless($post, 404);

        $comment = $this->comments->make(['post_id' => $postId]);
        $users   = $this->users->dataTableQuery([])->select('id', 'name')->get();

        return view('admin.comments.create', compact('post', 'comment', 'users'));
    }

    /**
     * Store new comment.
     */
    public function store(StoreCommentRequest $request, int $postId)
    {
        
        $post = $this->posts->find($postId);
      
        $data = $request->validated();
        $data['post_id'] = $post->id; // enforce post_id from route

        $this->comments->create($data);

        return redirect()
            ->route('admin.posts.comments.index', $post->id)
            ->with('success', 'Comment created successfully.');
    }

    /**
     * Edit comment.
     */
    public function edit(int $postId, int $commentId)
    {
        $post    = $this->posts->find($postId);
        $comment = $this->comments->find($commentId);

        abort_unless($post && $comment && $comment->post_id === $post->id, 404);

        $users = $this->users->dataTableQuery([])->select('id', 'name')->get();

        return view('admin.comments.edit', compact('post', 'comment', 'users'));
    }

    /**
     * Update comment.
     */
    public function update(UpdateCommentRequest $request, int $postId, int $commentId)
    {
        $post    = $this->posts->find($postId);
        $comment = $this->comments->find($commentId);

        abort_unless($post && $comment && $comment->post_id === $post->id, 404);

        $data = $request->validated();
        $data['post_id'] = $post->id;

        $this->comments->update($comment, $data);

        return redirect()
            ->route('admin.posts.comments.index', $post->id)
            ->with('success', 'Comment updated successfully.');
    }

    /**
     * Delete comment.
     */
    public function destroy(int $postId, int $commentId)
    {
        $post    = $this->posts->find($postId);
        $comment = $this->comments->find($commentId);

        abort_unless($post && $comment && $comment->post_id === $post->id, 404);

        $this->comments->delete($comment);

        return redirect()
            ->route('admin.posts.comments.index', $post->id)
            ->with('success', 'Comment deleted successfully.');
    }
}
