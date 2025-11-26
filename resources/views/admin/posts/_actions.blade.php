<a href="{{ route('admin.posts.comments.index', $post->id) }}" 
       class="btn btn-sm btn-info text-white" 
       title="View Comments">
        <i class="fas fa-eye"></i>
    </a>

<a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-success">
    <i class="fa fa-edit"></i> 
</a>

<form action="{{ route('admin.posts.destroy', $post->id) }}"
      method="POST"
      style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="btn btn-sm btn-danger"
            onclick="return confirm('Are you sure?')">
        <i class="fa fa-trash"></i> 
    </button>
</form>
