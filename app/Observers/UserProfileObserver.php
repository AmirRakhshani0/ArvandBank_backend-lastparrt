<?php

namespace App\Observers;

use App\Models\userprofile;

class UserProfileObserver
{
    /**
     * Handle the userprofile "created" event.
     */

    public function creating(userprofile $userprofile)
    {
            $userprofile->UserCode = mt_rand('1000','9999');
    }

    public function created(userprofile $userprofile): void
    {
        //
    }

    /**
     * Handle the userprofile "updated" event.
     */
    public function updated(userprofile $userprofile): void
    {
        //
    }

    /**
     * Handle the userprofile "deleted" event.
     */
    public function deleted(userprofile $userprofile): void
    {
        //
    }

    /**
     * Handle the userprofile "restored" event.
     */
    public function restored(userprofile $userprofile): void
    {
        //
    }

    /**
     * Handle the userprofile "force deleted" event.
     */
    public function forceDeleted(userprofile $userprofile): void
    {
        //
    }
}
