<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Determine if the user can update (pay) the booking.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Allow if user is the booking owner
        if ($booking->user_id === $user->id) {
            return true;
        }

        // Allow if user is admin or staff
        if (in_array($user->role ?? '', ['admin', 'staff'])) {
            return true;
        }

        return false;
    }
}
