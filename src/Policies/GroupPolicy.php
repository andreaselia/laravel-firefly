<?php

namespace Firefly\Policies;

use Firefly\Models\Group;
use Illuminate\Auth\Access\HandlesAuthorization;

class GroupPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the group.
     *
     * @return mixed
     */
    public function view($user, Group $group)
    {
        return true;
    }

    /**
     * Determine whether the user can create groups.
     *
     * @return mixed
     */
    public function create($user)
    {
        return true;
    }

    /**
     * Determine whether the user can update the group.
     *
     * @return mixed
     */
    public function update($user, Group $group)
    {
        return true;
    }

    /**
     * Determine whether the user can delete the group.
     *
     * @return mixed
     */
    public function delete($user, Group $group)
    {
        return true;
    }

    /**
     * Determine whether the user can restore the group.
     *
     * @return mixed
     */
    public function restore($user, Group $group)
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the group.
     *
     * @return mixed
     */
    public function forceDelete($user, Group $group)
    {
        return true;
    }
}
