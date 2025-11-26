@csrf

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text"
           name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role_id"
            class="form-control @error('role_id') is-invalid @enderror">
        <option value="">-- Select Role --</option>
        @foreach($roles as $role)
            <option value="{{ $role->id }}"
                {{ (int) old('role_id', $user->role_id ?? 0) === $role->id ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
    @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">
        Password
        @if($user->exists)
            <small class="text-muted">(leave blank to keep current)</small>
        @endif
    </label>
    <input type="password"
           name="password"
           class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password"
           name="password_confirmation"
           class="form-control">
</div>

<button type="submit" class="btn btn-primary">
    {{ $user->exists ? 'Update User' : 'Create User' }}
</button>
