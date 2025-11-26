<a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-success">
    <i class="fa fa-edit"></i> 
</a>

<form action="{{ route('admin.users.destroy', $user->id) }}"
      method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
        <i class="fa fa-trash"></i>
    </button>
</form>
