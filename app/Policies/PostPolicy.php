<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    // El editor solo puede tocar SUS notas, no las de otro editor
    public function update(User $user, Post $post): bool
    {
        return $user->esEditor() && $post->user_id === $user->id;
    }

    // Borrar: el autor o el admin (que modera todo)
    public function delete(User $user, Post $post): bool
    {
        return $user->esAdmin() || ($user->esEditor() && $post->user_id === $user->id);
    }

    // Ver una nota en borrador: solo el autor o el admin, al resto le da 404
    public function verBorrador(?User $user, Post $post): bool
    {
        if (!$user) {
            return false;
        }

        return $user->esAdmin() || $post->user_id === $user->id;
    }
}
