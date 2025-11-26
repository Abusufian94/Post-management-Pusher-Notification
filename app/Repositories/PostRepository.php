<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
class PostRepository implements PostRepositoryInterface
{

    public function find(int $id): ?Post
    {
        return Post::find($id);
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        return $post->fresh();
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }

    public function count(): int
    {
        return Post::count();
    }

    public function dataTableQuery(array $filters = []): Builder
    {
        $query = Post::with('author')
            ->select('id', 'title', 'user_id', 'created_at')  // select base columns first
            ->withCount('comments');                         // then append comments_count

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query;
    }
}
