<x-mail::message>
# {{ __('Your order is ready!') }}

{{ __('Your order number') }}

<x-mail::order-number>
{{ $order->number }}
</x-mail::order-number>

{{ __('Come pick up your food at the kitchen. Enjoy your meal!') }}

<x-mail::button :url="$trackUrl">
{{ __('View your order') }}
</x-mail::button>

<x-mail::subcopy>
{{ __('You get this email because you asked for it on the order tracker. We removed your email address right after sending this message, so you will not hear from us again.') }}
</x-mail::subcopy>
</x-mail::message>
