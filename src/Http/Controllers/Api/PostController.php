<?php

namespace Firefly\Http\Controllers\Api;

use Firefly\Http\Controllers\Controller;
use Firefly\Http\Requests\StorePostRequest;
use Firefly\Http\Requests\UpdatePostRequest;
use Firefly\Models\Discussion;
use Firefly\Models\Post;
use Firefly\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PostController extends Controller
{
    /**
     * Instance of the post service.
     *
     * @var PostService
     */
    public $postService;

    /**
     * Create a new instance of the controller.
     *
     * @param  PostService  $service
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Store the new post.
     *
     * @return Response
     */
    public function store(StorePostRequest $request, Discussion $discussion)
    {
        $this->authorize('reply', $discussion);

        $post = $this->postService->make($request, $discussion);

        return response()->json($post);
    }

    /**
     * Update the specified post.
     *
     * @return Response
     */
    public function update(UpdatePostRequest $request, Discussion $discussion, $slug, Post $post)
    {
        $this->authorize('update', $post);

        $this->postService->update($request, $post);

        return response()->json($post->fresh());
    }

    /**
     * Delete the specified post.
     *
     * @return Response
     */
    public function delete(Request $request, Discussion $discussion, $slug, Post $post)
    {
        $this->authorize('delete', $post);

        $this->postService->delete($post);

        return response()->json('OK');
    }
}
