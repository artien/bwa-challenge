<?php

namespace App\Policies;

use App\Models\RentReport;
use App\Models\User;

class RentReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Isi daftar dibatasi oleh RentReport::visibleTo().
    }

    public function view(User $user, RentReport $report): bool
    {
        if (! $user->isOwner()) {
            return true;
        }

        return ! $report->isDraft() && $report->property->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, RentReport $report): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, RentReport $report): bool
    {
        return $user->isAdmin();
    }
}
