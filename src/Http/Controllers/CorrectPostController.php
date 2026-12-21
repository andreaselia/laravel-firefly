<?php

namespace Firefly\Http\Controllers;

use Firefly\Models\Discussion;
use Firefly\Models\Post;
use Firefly\Services\DiscussionService;
use Firefly\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CorrectPostController extends Controller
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
     * @param  DiscussionService  $service
     */
    public function __construct(PostService $postService)
    {
        $this->middleware('auth');

        $this->postService = $postService;
    }

    /**
     * Mark the post as "correct".
     *
     * @param  Discussion  $discussion
     * @param  $slug
     * @return RedirectResponse
     */
    public function store(Request $request, Post $post)
    {
        $this->authorize('mark', $post);

        $this->postService->setCorrect($post);

        return redirect()->route('firefly.discussion.show', [$post->discussion->id, $post->discussion->slug]);
    }

    /**
     * Unmark the post as correct.
     *
     * @param  Discussion  $discussion
     * @param  $slug
     * @param  Discussion  $discussion
     * @return RedirectResponse
     */
    public function delete(Request $request, Post $post)
    {
        $this->authorize('unmark', $post);

        $this->postService->unsetCorrect($post);

        return redirect()->route('firefly.discussion.show', [$post->discussion->id, $post->discussion->slug]);
    }
}
