<?php

namespace Firefly\Services;

use Firefly\Models\Group;
use Illuminate\Http\Request;

class GroupService
{
    /**
     * Make a new group.
     *
     * @return mixed
     */
    public function make(Request $request)
    {
        $request->merge(['is_private' => $request->has('is_private')]);

        return Group::create($request->only(['name', 'color', 'is_private']));
    }

    /**
     * Update the specified group.
     *
     * @return bool
     */
    public function update(Request $request, Group $group)
    {
        $request->merge(['is_private' => $request->has('is_private')]);

        $group->update($request->only(['name', 'color', 'is_private']));

        return $group->refresh();
    }

    /**
     * Delete the speficied group.
     *
     * @return bool|null
     *
     * @throws \Exception
     */
    public function delete(Group $group)
    {
        return $group->delete();
    }
}
