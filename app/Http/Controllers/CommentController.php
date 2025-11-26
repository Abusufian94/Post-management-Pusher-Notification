<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CommentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class CommentController extends Controller
{
    use AuthorizesRequests;
    protected CommentService $comments;

    public function __construct(CommentService $comments)
    {
       // $this->middleware('auth');
        $this->comments = $comments;
    }

    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = $this->comments->createForPost($post, Auth::id(), $validated);
        $comment['url'] = route('admin.posts.comments.edit', ['post'=>$comment->post_id, 'comment'=>$comment->id]);
                

       event(new \App\Events\PostCreated($post));


        event(new \App\Events\CommentCreated($comment));

        // Redirect to post show with message
        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your comment has been added.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment); // keep CommentPolicy or similar

        $this->comments->delete($comment);

        return back()->with('success', 'Comment deleted successfully.');

    }

    public function update(Request $request, Comment $comment)
    {
       
        $this->authorize('update', $comment);

        $data = $request->validate([
           
            'body' => 'nullable'
        ]);

        $updated = $this->comments->update($comment, $data);

        return response()->json(['message' => 'Comment updated', 'comment' => $updated]);
    }

}
