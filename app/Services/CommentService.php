<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Support\Facades\Cache;

class CommentService
{
    /**
     * Create a comment for a post by a user.
     *
     * @param Post $post
     * @param int $userId
     * @param array $data  // expects ['body' => '...']
     * @return Comment
     */
    public function createForPost(Post $post, int $userId, array $data): Comment
    {
        $comment = $post->comments()->create([
            'body' => $data['body'],
            'user_id' => $userId,
        ]);

        // Clear list/index cache (same key you had earlier)
        Cache::forget('posts.index');

        return $comment;
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);      // this returns bool, but we ignore it
        return $comment->fresh();     // reload from DB (or just return $comment)
    }

    /**
     * Delete a comment.
     *
     * @param Comment $comment
     * @return void
     */
    public function delete(Comment $comment): void
    {
        $comment->delete();

        // Optionally clear any relevant cache
        Cache::forget('posts.index');
    }
}
