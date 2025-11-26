<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UserRepository implements UserRepositoryInterface
{
   
    public function getRoles()
    {
        return \App\Models\Role::all();
    }
    public function find(int $id): ?User
    {
        return User::find($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): void
    {
        $user->delete();
    }

    public function count(): int
    {
        return User::count();
    }

    public function dataTableQuery(array $filters = []): Builder
    {
        $query = User::with('role:id,name')
            ->select('id', 'name', 'email', 'created_at', 'role_id');

        // Example filter: only `user` role
        if (!empty($filters['role_name'])) {
            $query->whereHas('role', function ($q) use ($filters) {
                $q->where('name', $filters['role_name']); // 'user', 'admin', etc.
            });
        }

        return $query;
    }

    public function getUserNames()
    {
        return User::select('id', 'name','email')->orderBy('name')->get();
    }
}
