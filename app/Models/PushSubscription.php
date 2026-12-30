<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use NotificationChannels\WebPush\PushSubscription as BasePushSubscription;

/**
 * @property int $order_id
 */
class PushSubscription extends BasePushSubscription
{
    /**
     * Get the order related to the subscription.
     *
     * @return BelongsTo<Order, covariant $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
