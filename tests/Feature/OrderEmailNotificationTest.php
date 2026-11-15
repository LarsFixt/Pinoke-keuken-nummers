<?php

use App\Events\OrderReady;
use App\Events\OrdersUpdated;
use App\Jobs\CompleteExpiredReadyOrders;
use App\Jobs\ForgetStaleNotificationEmails;
use App\Jobs\SendOrderReadyEmail;
use App\Mail\OrderReadyMail;
use App\Models\KitchenTicket;
use App\Models\Order;
use App\Models\User;
use App\OrderStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

it('stores the email address encrypted on the tracked order', function () {
    Livewire::test('pages::track')
        ->call('startWatching', '42')
        ->set('notificationEmail', 'guest@example.com')
        ->call('subscribeToEmail')
        ->assertHasNoErrors()
        ->assertSet('emailSubscribed', true)
        ->assertSet('notificationEmail', '');

    $order = Order::currentWithNumber('42')->first();

    expect($order->notification_email)->toBe('guest@example.com')
        ->and(DB::table('orders')->value('notification_email'))->not->toContain('guest@example.com');
});

it('rejects an invalid email address', function () {
    Livewire::test('pages::track')
        ->call('startWatching', '42')
        ->set('notificationEmail', 'not-an-email')
        ->call('subscribeToEmail')
        ->assertHasErrors(['notificationEmail' => 'email'])
        ->assertSet('emailSubscribed', false);
});

it('limits how often one visitor can sign up an email address', function () {
    $component = Livewire::test('pages::track')->call('startWatching', '42');

    foreach (range(1, 5) as $attempt) {
        $component->set('notificationEmail', "guest{$attempt}@example.com")->call('subscribeToEmail')->assertHasNoErrors();
    }

    $component->set('notificationEmail', 'guest6@example.com')
        ->call('subscribeToEmail')
        ->assertHasErrors('notificationEmail');

    expect(Order::currentWithNumber('42')->first()->notification_email)->toBe('guest5@example.com');
});

it('forgets the email address when the guest removes it or cancels tracking', function (string $action) {
    Livewire::test('pages::track')
        ->call('startWatching', '42')
        ->set('notificationEmail', 'guest@example.com')
        ->call('subscribeToEmail')
        ->call($action)
        ->assertSet('emailSubscribed', false);

    expect(Order::currentWithNumber('42')->first()->notification_email)->toBeNull();
})->with(['forgetEmail', 'stopTracking']);

it('emails the guest when the kitchen calls the order and then deletes the address', function () {
    Mail::fake();
    Event::fake([OrderReady::class]);
    $order = Order::factory()->create(['number' => '42', 'status' => OrderStatus::Pending]);
    $order->forceFill(['notification_email' => 'guest@example.com'])->save();

    Livewire::actingAs(User::factory()->create(['is_admin' => true]))
        ->test('pages::kitchen')
        ->call('markReady', $order->id);

    Mail::assertSent(OrderReadyMail::class, fn (OrderReadyMail $mail): bool => $mail->hasTo('guest@example.com'));
    expect($order->fresh()->notification_email)->toBeNull();
});

it('also emails guests when every order is called at once', function () {
    Mail::fake();
    Event::fake([OrdersUpdated::class]);
    $order = Order::factory()->has(KitchenTicket::factory(), 'kitchenTickets')->create(['status' => OrderStatus::Pending]);
    $order->forceFill(['notification_email' => 'guest@example.com'])->save();

    Livewire::actingAs(User::factory()->create(['is_admin' => true]))
        ->test('pages::kitchen')
        ->call('markAllReady');

    Mail::assertSent(OrderReadyMail::class);
    expect($order->fresh()->notification_email)->toBeNull();
});

it('deletes the address when sending keeps failing', function () {
    $order = Order::factory()->create();
    $order->forceFill(['notification_email' => 'guest@example.com'])->save();

    (new SendOrderReadyEmail($order))->failed(new RuntimeException('SMTP down'));

    expect($order->fresh()->notification_email)->toBeNull();
});

it('never exposes the email address in the broadcast payload', function () {
    $order = Order::factory()->create();
    $order->forceFill(['notification_email' => 'guest@example.com'])->save();

    expect(json_encode($order->fresh()->toArray()))->not->toContain('guest@example.com');
});

it('forgets the address when an order is picked up or expires uncalled', function () {
    Event::fake([OrdersUpdated::class]);
    $expired = Order::factory()->create(['status' => OrderStatus::Ready, 'ready_at' => now()->subHour()]);
    $pickedUp = Order::factory()->create(['status' => OrderStatus::Ready]);
    $stale = Order::factory()->create(['status' => OrderStatus::Pending, 'created_at' => now()->subHours(Order::NUMBER_REUSE_AFTER_HOURS + 1)]);
    $waiting = Order::factory()->create(['status' => OrderStatus::Pending]);

    foreach ([$expired, $pickedUp, $stale, $waiting] as $order) {
        $order->forceFill(['notification_email' => 'guest@example.com'])->save();
    }

    $pickedUp->markCompleted();
    (new CompleteExpiredReadyOrders)->handle();
    (new ForgetStaleNotificationEmails)->handle();

    expect($expired->fresh()->notification_email)->toBeNull()
        ->and($pickedUp->fresh()->notification_email)->toBeNull()
        ->and($stale->fresh()->notification_email)->toBeNull()
        ->and($waiting->fresh()->notification_email)->toBe('guest@example.com');
});

it('shows the privacy policy in the language of the browser', function (string $language, string $heading) {
    $this->get(route('privacy'), ['Accept-Language' => $language])
        ->assertOk()
        ->assertSee($heading);
})->with([
    ['nl', 'Privacyverklaring'],
    ['en', 'Privacy policy'],
]);

it('renders the ready email with the order number, privacy link and powered by footer', function () {
    $order = Order::factory()->create(['number' => '0042']);

    (new OrderReadyMail($order))
        ->assertSeeInHtml('0042')
        ->assertSeeInHtml(route('privacy'))
        ->assertSeeInHtml('assets/mail/pinoke-logo.png')
        ->assertSeeInHtml('Powered by')
        ->assertSeeInText('0042');
});

it('sends the ready email in the language the guest used on the track page', function () {
    Mail::fake();
    $order = Order::factory()->create(['number' => '42']);
    $order->forceFill(['notification_email' => 'guest@example.com', 'notification_locale' => 'en'])->save();

    (new SendOrderReadyEmail($order))->handle();

    Mail::assertSent(OrderReadyMail::class, fn (OrderReadyMail $mail): bool => $mail->locale === 'en');
});
