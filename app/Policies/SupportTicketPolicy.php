<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    /**
     * Determine if the user can view the support ticket.
     * Users can view their own tickets, admins can view all.
     */
    public function view(User $user, SupportTicket $supportTicket): bool
    {
        return $user->id === $supportTicket->user_id || $user->role === 'admin';
    }

    /**
     * Determine if the user can update the support ticket.
     */
    public function update(User $user, SupportTicket $supportTicket): bool
    {
        return $user->id === $supportTicket->user_id || $user->role === 'admin';
    }

    /**
     * Determine if the user can delete the support ticket.
     */
    public function delete(User $user, SupportTicket $supportTicket): bool
    {
        return $user->role === 'admin';
    }
}
