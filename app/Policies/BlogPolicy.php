<?php

namespace App\Policies;


use App\Models\User;
use App\Models\Blog;
use Illuminate\Auth\Access\AuthorizationException;

class BlogPolicy
{
    /**
     * Create a new policy instance.
     */
    public function update(User $user, Blog $blog)
    {
        if ($user->id !== $blog->user_id) {
            throw new AuthorizationException(__('messages.blog_update_unauthorized'));
        }
        return true;
    }

    public function delete(User $user, Blog $blog)
    {
        if ($user->id !== $blog->user_id) {
            throw new AuthorizationException(__('messages.blog_delete_unauthorized'));
        }
        return true;
    }


}
