<?php

namespace App\Repositories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder;

interface CommentRepositoryInterface
{
    public function find(int $id): ?Comment;

    public function create(array $data): Comment;

    public function update(Comment $comment, array $data): Comment;

    public function delete(Comment $comment): void;

    public function countForPost(int $postId): int;

    /**
     * Base query for DataTables.
     *
     * Supported filters:
     *   - 'post_id' => int (required)
     *   - 'user_id' => int|null
     */
    public function dataTableQuery(array $filters = []): Builder;

    /**
     * New unsaved comment instance.
     */
    public function make(array $attributes = []): Comment;
}
