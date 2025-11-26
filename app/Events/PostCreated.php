<?php

namespace App\Events;

use App\Models\Post;
use Illuminate\Broadcasting\Channel;                
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class PostCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Post $post;
    public $author;

    public function __construct(Post $post)
    {
        $this->post   = $post;
        $this->author = $post->author;
    }

    public function broadcastOn()
    {
        return new Channel('admin.notifications');
    }

    public function broadcastAs()
    {
        return 'post.created';
    }
}
