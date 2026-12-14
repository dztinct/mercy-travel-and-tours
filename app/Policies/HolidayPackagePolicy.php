<?php

namespace App\Policies;

use App\Models\HolidayPackage;
use App\Models\User;

class HolidayPackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function view(User $user, HolidayPackage $package): bool
    {
        return $user->is_admin === true;
    }

    public function create(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function update(User $user, HolidayPackage $package): bool
    {
        return $user->is_admin && ! $package->trashed();
    }

    public function delete(User $user, HolidayPackage $package): bool
    {
        return $this->update($user, $package);
    }

    public function deleteAny(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function restore(User $user, HolidayPackage $package): bool
    {
        return $user->is_admin && $package->trashed();
    }

    public function restoreAny(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function forceDelete(User $user, HolidayPackage $package): bool
    {
        return $this->restore($user, $package);
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function reorder(User $user): bool
    {
        return $user->is_admin === true;
    }

    public function publish(User $user, HolidayPackage $package): bool
    {
        return $this->update($user, $package);
    }

    public function unpublish(User $user, HolidayPackage $package): bool
    {
        return $this->update($user, $package);
    }

    public function feature(User $user, HolidayPackage $package): bool
    {
        return $this->update($user, $package);
    }
}
