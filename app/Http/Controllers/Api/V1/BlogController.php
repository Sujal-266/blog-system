<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Http\Resources\BlogResource;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponse;
use App\Traits\FileManager;
use App\Http\Requests\BlogStoreRequest;
use App\Http\Requests\BlogUpdateRequest;

class BlogController extends Controller
{
    use ApiResponse, FileManager;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Blog::with('user')->search($request->query('search'));

        $sortOptions = [
            'most_liked' => 'mostLiked',
            'latest' => 'latestFirst',
        ];
        $sort = $request->query('sort');
        if (isset($sortOptions[$sort]) && method_exists($query, $sortOptions[$sort])) {
            $query = $query->{$sortOptions[$sort]}();
        } else {
            $query = $query->inRandomOrder();
        }

        $blogs = $query->paginate(10);
        return $this->successResponse(BlogResource::collection($blogs), 'blogs_fetched');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogStoreRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveFile($request->file('image'), 'blogs', $data['user_id']);
        }
        $blog = Blog::create($data);
        return $this->successResponse(new BlogResource($blog), 'blog_created', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $blog = Blog::with('user')->find($id);
        if (!$blog) {
            return $this->errorResponse('blog_not_found', 404);
        }
        return $this->successResponse(new BlogResource($blog), 'blog_fetched');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogUpdateRequest $request, $id)
    {
        $blog = Blog::find($id);
        if (!$blog) {
            return $this->errorResponse('blog_not_found', 404);
        }
        $this->authorize('update', $blog);

        $validated = $request->validated();
        $userId = Auth::id();
        if ($request->hasFile('image')) {
            $validated['image'] = $this->replaceFile($blog->image, $request->file('image'), 'blogs', $userId);
        }
        $blog->update($validated);
        return $this->successResponse(new BlogResource($blog), 'blog_updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::find($id);
        if (!$blog) {
            return $this->errorResponse('blog_not_found', 404);
        }
        $this->authorize('delete', $blog);
        // Delete image file if exists
        if ($blog->image) {
            // Remove only the path after storage/ if it's a URL
            $relativePath = str_replace(asset('storage/'), '', $blog->image);
            $this->deleteFile($relativePath);
        }
        $blog->delete();
        return $this->successResponse([], 'blog_deleted');
    }
}
