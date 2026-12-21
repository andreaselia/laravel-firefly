<?php

namespace Firefly\Http\Controllers;

use Firefly\Features;
use Firefly\Http\Requests\StoreDiscussionRequest;
use Firefly\Http\Requests\UpdateDiscussionRequest;
use Firefly\Models\Discussion;
use Firefly\Models\Group;
use Firefly\Services\DiscussionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscussionController extends Controller
{
    /**
     * Instance of the discussion service.
     *
     * @var DiscussionService
     */
    public $discussionService;

    /**
     * Create a new instance of the controller.
     *
     * @param  DiscussionService  $service
     */
    public function __construct(DiscussionService $discussionService)
    {
        $this->middleware('auth')->except('show');

        $this->discussionService = $discussionService;
    }

    /**
     * Show the form for creating a new discussion.
     *
     * @return View
     */
    public function create(Group $group)
    {
        $this->authorize('create', Discussion::class);

        return view('firefly::discussions.create')->withGroup($group);
    }

    /**
     * Store the new discussion.
     *
     * @return RedirectResponse
     */
    public function store(StoreDiscussionRequest $request, Group $group)
    {
        $this->authorize('create', Discussion::class);

        $discussion = $this->discussionService->make($request, $group);

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }

    /**
     * Show the specified discussion.
     *
     * @return View
     */
    public function show(Discussion $discussion, Request $request)
    {
        $posts = $discussion->posts()
            ->withSearch($request->get('search'))
            ->when(Features::enabled('correct_posts'), fn ($query) => $query->orderBy('is_initial_post', 'desc')->orderBy('corrected_at', 'desc')->orderBy('created_at', 'asc'))
            ->paginate(config('firefly.pagination.posts'));

        return view('firefly::discussions.show')
            ->withDiscussion($discussion)
            ->with('search', $request->get('search'))
            ->withPosts($posts);
    }

    /**
     * Show the form for editing a discussion.
     *
     * @return View
     */
    public function edit(Group $group, Discussion $discussion)
    {
        $this->authorize('update', $discussion);

        return view('firefly::discussions.edit')->with(compact('group', 'discussion'));
    }

    /**
     * Update the specified discussion.
     *
     * @return RedirectResponse
     */
    public function update(UpdateDiscussionRequest $request, Discussion $discussion)
    {
        $this->authorize('update', $discussion);

        $discussion = $this->discussionService->update($request, $discussion);

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }

    /**
     * Delete the specified discussion.
     *
     * @return RedirectResponse
     */
    public function delete(Request $request, Discussion $discussion)
    {
        $this->authorize('delete', $discussion);

        $this->discussionService->delete($discussion);

        return redirect()->route('firefly.index');
    }

    /**
     * Lock the specified discussion.
     *
     * @return RedirectResponse
     */
    public function lock(Request $request, Discussion $discussion)
    {
        $this->authorize('lock', $discussion);

        $this->discussionService->updateState($discussion, 'lock');

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }

    /**
     * Unlock the specified discussion.
     *
     * @return RedirectResponse
     */
    public function unlock(Request $request, Discussion $discussion)
    {
        $this->authorize('unlock', $discussion);

        $this->discussionService->updateState($discussion, 'unlock');

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }

    /**
     * Pin the specified discussion.
     *
     * @return RedirectResponse
     */
    public function pin(Request $request, Discussion $discussion)
    {
        $this->authorize('pin', $discussion);

        $this->discussionService->updateState($discussion, 'pin');

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }

    /**
     * Unpin the specified discussion.
     *
     * @return RedirectResponse
     */
    public function unpin(Request $request, Discussion $discussion)
    {
        $this->authorize('unpin', $discussion);

        $this->discussionService->updateState($discussion, 'unpin');

        return redirect()->route('firefly.discussion.show', [$discussion->id, $discussion->slug]);
    }
}
