<?php

namespace Firefly\Http\Controllers;

use Firefly\Http\Requests\StoreGroupRequest;
use Firefly\Http\Requests\UpdateGroupRequest;
use Firefly\Models\Group;
use Firefly\Services\GroupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupController extends Controller
{
    /**
     * Instance of the group service.
     *
     * @var GroupService
     */
    public $groupService;

    /**
     * Create a new instance of the controller.
     *
     * @param  GroupService  $service
     */
    public function __construct(GroupService $groupService)
    {
        $this->middleware('auth')->except(['index', 'show']);

        $this->groupService = $groupService;
    }

    /**
     * Show the groups index.
     *
     * @return View
     */
    public function index()
    {
        $groups = Group::orderBy('name', 'asc')
            ->paginate(config('firefly.pagination.groups'));

        return view('firefly::groups.index')->withGroups($groups);
    }

    /**
     * Show the form for creating a new group.
     *
     * @return View
     */
    public function create()
    {
        return view('firefly::groups.create');
    }

    /**
     * Store the new group.
     *
     * @return RedirectResponse
     */
    public function store(StoreGroupRequest $request)
    {
        $this->authorize('create', Group::class);

        $group = $this->groupService->make($request);

        return redirect()->route('firefly.group.show', $group);
    }

    /**
     * Show the discussions for the specified group.
     *
     * @return View
     */
    public function show(Group $group, Request $request)
    {
        $discussions = $group->discussions()
            ->withIsBeingWatched($request->user())
            ->withSearch($request->get('search'))
            ->orderBy('pinned_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(config('firefly.pagination.discussions'));

        return view('firefly::groups.show')
            ->with(compact('group', 'discussions'))
            ->withSearch($request->get('search'));
    }

    /**
     * Show the form for editing a group.
     *
     * @return View
     */
    public function edit(Group $group)
    {
        $this->authorize('update', $group);

        return view('firefly::groups.edit')->withGroup($group);
    }

    /**
     * Update the specified group.
     *
     * @return RedirectResponse
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        $group = $this->groupService->update($request, $group);

        return redirect()->route('firefly.group.show', $group);
    }

    /**
     * Delete the specified group.
     *
     * @return RedirectResponse
     */
    public function delete(Request $request, Group $group)
    {
        $this->authorize('delete', $group);

        $this->groupService->delete($group);

        return redirect()->route('firefly.index');
    }
}
