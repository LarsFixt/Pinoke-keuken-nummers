<?php

namespace App\Jobs;

use App\Mail\OrderReadyMail;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the guest that their order is ready and then forgets the address.
 * The job only carries the order id, so the address never ends up in the queue or the failed jobs table.
 */
class SendOrderReadyEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public bool $deleteWhenMissingModels = true;

    public int $backoff = 10;

    public function __construct(public Order $order) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $email = $this->order->notification_email;

        if (! $email) {
            return;
        }

        Mail::to($email)
            ->locale($this->order->notification_locale ?? config('app.locale'))
            ->send(new OrderReadyMail($this->order));

        $this->order->forgetNotificationEmail();
    }

    /**
     * Also forget the address when sending keeps failing.
     */
    public function failed(?Throwable $exception): void
    {
        $this->order->forgetNotificationEmail();
    }
}
