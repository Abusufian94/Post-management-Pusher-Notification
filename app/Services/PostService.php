<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\Cache;


class PostService
{
    // Return paginated posts for the current user
    public function listForUser(int $userId, ?string $search = null, int $perPage = 10)
    {
        $query = Post::where('user_id', $userId)->orderByDesc('created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    // Create new post
    public function createForUser(int $userId, array $data): Post
    {
        $data['user_id'] = $userId;

        $this->clearPostListCache();

        return Post::create($data);
        

    }

    // Update existing post
    public function update(Post $post, array $data): Post
    {
        $post->update($data);
        
        $this->clearPostListCache();

        return $post->fresh();
    }

    // Delete post
    public function delete(Post $post): void
    {
        $this->clearPostListCache();

        $post->delete();
    }

    public function getPost(string $id): ?Post
    {
        return Post::find($id);
    }


    protected function clearPostListCache(): void
    {
        // Adjust number of pages if needed
        $maxPages = 10;

        for ($page = 1; $page <= $maxPages; $page++) {
            Cache::forget("posts_page_{$page}");
        }
    }
}
