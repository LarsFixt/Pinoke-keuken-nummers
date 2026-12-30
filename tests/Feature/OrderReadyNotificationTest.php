<?php

use App\Models\Order;
use App\Notifications\OrderReadyNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Minishlink\WebPush\VAPID;

uses(RefreshDatabase::class);

it('opens the tracked order with push utm tags when the notification is clicked', function () {
    $order = Order::factory()->create(['number' => '0042']);

    $message = (new OrderReadyNotification($order))->toWebPush($order, new stdClass)->toArray();

    $expectedUrl = route('track', [
        'order' => '0042',
        'utm_source' => 'push',
        'utm_medium' => 'notification',
        'utm_campaign' => 'order-ready',
    ]);

    expect($message['data']['url'])->toBe($expectedUrl)
        ->and($message['actions'][0]['action'])->toBe($expectedUrl);
});

it('sends the push message and drops subscriptions the push service no longer knows', function (string $encoding, int $status, int $subscriptionsLeft) {
    $serverKeys = VAPID::createVapidKeys();
    config([
        'webpush.vapid.subject' => 'mailto:test@example.com',
        'webpush.vapid.public_key' => $serverKeys['publicKey'],
        'webpush.vapid.private_key' => $serverKeys['privateKey'],
    ]);
    Http::fake(['push.example.com/*' => Http::response('', $status)]);

    $order = Order::factory()->create();
    $order->updatePushSubscription('https://push.example.com/device', VAPID::createVapidKeys()['publicKey'], 'AAAAAAAAAAAAAAAAAAAAAA', $encoding);

    $order->notify(new OrderReadyNotification($order));

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('TTL', '900') && $request->body() !== '');
    expect($order->pushSubscriptions()->count())->toBe($subscriptionsLeft);
})->with([
    'current encoding' => ['aes128gcm', 201, 1],
    'older encoding' => ['aesgcm', 201, 1],
    'expired subscription' => ['aes128gcm', 410, 0],
]);

it('accepts a subscription with an encoding it does not know', function () {
    $subscription = Order::factory()->create()->updatePushSubscription('https://push.example.com/device', 'key', 'token', 'unknown');

    expect($subscription->fresh()->content_encoding)->toBeNull();
});
