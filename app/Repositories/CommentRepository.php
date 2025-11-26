<?php

namespace App\Repositories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder;

class CommentRepository implements CommentRepositoryInterface
{
    public function find(int $id): ?Comment
    {
        return Comment::with(['post', 'user'])->find($id);
    }

    public function create(array $data): Comment
    {
        return Comment::create($data);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment->fresh();
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    public function countForPost(int $postId): int
    {
        return Comment::where('post_id', $postId)->count();
    }

    public function dataTableQuery(array $filters = []): Builder
    {
        $query = Comment::with(['user', 'post'])
            ->select('id', 'post_id', 'user_id', 'body', 'created_at');

        if (!empty($filters['post_id'])) {
            $query->where('post_id', $filters['post_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query;
    }

    public function make(array $attributes = []): Comment
    {
        return new Comment($attributes);
    }
}
