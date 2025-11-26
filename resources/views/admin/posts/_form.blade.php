@csrf

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control"
           value="{{ old('title', $post->title ?? '') }}">
    @error('title') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Content</label>
    <textarea name="content" class="form-control" rows="4">{{ old('content', $post->content ?? '') }}</textarea>
    @error('content') <div class="text-danger">{{ $message }}</div> @enderror
</div>
@if(isset($post) && $post->exists)
<div class="mb-3">
    <label class="form-label">Author</label>
    <select name="user_id" class="form-control">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ (old('user_id', $post->user_id ?? '') == $user->id) ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
            </option>
        @endforeach
    </select>
    @error('user_id') <div class="text-danger">{{ $message }}</div> @enderror
</div>
@else
<input type="hidden" name="user_id" value="{{ auth()->id() }}">
@endif

<button type="submit" class="btn btn-primary">
    {{ $post->exists ? 'Update' : 'Create' }} Post
</button>
