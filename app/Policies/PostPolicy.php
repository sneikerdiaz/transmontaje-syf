<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isAdmin($user) || $user->can('posts.viewAny');
    }

    public function view(User $user, Post $post): bool
    {
        return $this->isAdmin($user) || $user->can('posts.view');
    }

    public function create(User $user): bool
    {
        return $this->isAdmin($user) || $user->can('posts.create');
    }

    public function update(User $user, Post $post): bool
    {
        return $this->isAdmin($user) || $user->can('posts.update');
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->isAdmin($user) || $user->can('posts.delete');
    }

    private function isAdmin(User $user): bool
    {
        return $user->hasRole('Administrador') || $user->hasRole('admin');
    }
}