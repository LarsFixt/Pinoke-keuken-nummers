<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ForgetStaleNotificationEmails implements ShouldQueue
{
    use Queueable;

    /**
     * Remove email addresses from orders that can no longer be called, e.g. a number that never got a ticket.
     * Normally the address is already removed right after the ready email was sent.
     */
    public function handle(): void
    {
        Order::whereNotNull('notification_email')
            ->where('created_at', '<=', now()->subHours(Order::NUMBER_REUSE_AFTER_HOURS))
            ->update(['notification_email' => null]);
    }
}
