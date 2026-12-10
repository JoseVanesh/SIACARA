<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->created_by === $user->id;
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->isAdmin() || $event->created_by === $user->id;
    }

    public function manage(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }
}
