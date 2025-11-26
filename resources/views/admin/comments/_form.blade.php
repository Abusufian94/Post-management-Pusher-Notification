@csrf

<input type="hidden" name="post_id" value="{{ $post->id }}">

<div class="mb-3">
    <label class="form-label">Author</label>
    <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ (int) old('user_id', $comment->user_id ?? 0) === $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Content</label>
    <textarea name="body" rows="4"
              class="form-control @error('content') is-invalid @enderror">{{ old('body', $comment->body ?? '') }}</textarea>
    @error('conbodytent') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ $comment->exists ? 'Update Comment' : 'Create Comment' }}
</button>
