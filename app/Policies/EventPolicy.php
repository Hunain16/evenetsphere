<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view events list
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Event $event): bool
    {
        // Published events can be viewed by anyone
        if ($event->status === 'published') {
            return true;
        }

        // Draft events can only be viewed by organizer or admin
        return $user->isAdmin() || $event->organizer_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->canOrganizeEvents();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Event $event): bool
    {
        // Admin can update any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can update their own events
        return $event->organizer_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Event $event): bool
    {
        // Admin can delete any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can delete their own events if no registrations exist
        return $event->organizer_id === $user->id && $event->registered_count === 0;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can publish the event.
     */
    public function publish(User $user, Event $event): bool
    {
        // Admin can publish any event
        if ($user->isAdmin()) {
            return true;
        }

        // Organizer can publish their own events
        return $event->organizer_id === $user->id;
    }

    /**
     * Determine whether the user can manage registrations.
     */
    public function manageRegistrations(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->organizer_id === $user->id;
    }
}
