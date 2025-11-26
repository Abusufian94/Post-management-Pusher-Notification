<?php

namespace App\Events;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Broadcasting\Channel;                
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;


class CommentCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Comment $comment;
    public User $user;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
        $this->user = $comment->user;
    }

    public function broadcastOn()
    { 
         return new Channel('admin.notifications');
    }

    public function broadcastAs()
    {
        return 'comment.created';
    }
}
