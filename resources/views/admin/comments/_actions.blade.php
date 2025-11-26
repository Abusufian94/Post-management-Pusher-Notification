<a href="{{ route('admin.posts.comments.edit', [$post->id, $comment->id]) }}"
   class="btn btn-sm btn-success">
    <i class="fa fa-edit"></i> 
</a>

<form action="{{ route('admin.posts.comments.destroy', [$post->id, $comment->id]) }}"
      method="POST"
      style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="btn btn-sm btn-danger"
            onclick="return confirm('Delete this comment?')">
        <i class="fa fa-trash"></i> 
    </button>
</form>
