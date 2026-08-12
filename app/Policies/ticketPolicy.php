<?php

namespace App\Policies;

use App\Models\User;
use App\Models\tickets;
use Illuminate\Auth\Access\Response;

class ticketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, tickets $tickets): bool
    {
        return $user->id === $tickets->user_id || $user->id === $tickets->event->organizer_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, tickets $tickets): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, tickets $tickets): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, tickets $tickets): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, tickets $tickets): bool
    {
        return false;
    }

    // Can this user scan/validate this ticket at the gate?
    // Must be the organizer who owns the event — not just any organizer.
    public function validate(User $user, Tickets $tickets): bool
    {
        return $user->id === $tickets->event->organizer_id;
    }
}
