<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;

class MediaPolicy
{
    public function viewAny(User $user): bool  { return $user->can('view_media'); }
    public function view(User $user, Media $media): bool { return $user->can('view_media'); }
    public function create(User $user): bool   { return $user->can('create_media'); }
    public function update(User $user, Media $media): bool
    {
        if ($user->can('edit_any_media')) return true;
        return $user->can('edit_media') && $media->uploaded_by === $user->id;
    }
    public function delete(User $user, Media $media): bool
    {
        if ($user->can('delete_any_media')) return true;
        return $user->can('delete_media') && $media->uploaded_by === $user->id;
    }
}
