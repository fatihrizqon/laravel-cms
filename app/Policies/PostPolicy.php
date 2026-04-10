<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Enum\RolesEnum;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_post');
    }

    public function view(User $user, Post $post): bool
    {
        return $user->can('view_post');
    }

    public function create(User $user): bool
    {
        return $user->can('create_post');
    }

    public function update(User $user, Post $post): bool
    {
        if ($user->can('edit_any_post')) return true;

        return $user->can('edit_post') && $post->author_id === $user->id;
    }

    public function delete(User $user, Post $post): bool
    {
        if ($user->can('delete_any_post')) return true;

        return $user->can('delete_post') && $post->author_id === $user->id;
    }
}
