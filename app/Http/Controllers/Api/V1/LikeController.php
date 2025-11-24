<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    use ApiResponse;
    public function toggle(Request $request, Blog $blog)
    {
        $user = $request->user();

        if (! $user) {
            return $this->errorResponse('unauthenticated', 401);
        }

        $existing = $blog->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
            $message = 'like_removed';
        } else {
            $blog->likes()->create([
                'user_id' => $user->id,
            ]);
            $liked = true;
            $message = 'like_added';
        }

        return $this->successResponse([
            'liked' => $liked,
            'likes_count' => $blog->likes()->count(),
        ], $message);
    }
}
