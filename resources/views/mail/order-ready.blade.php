<x-mail::message>
# {{ __('Your order is ready!') }}

{{ __('Number') }} **{{ $order->number }}** - {{ __('Come pick up your food!') }}

<x-mail::button :url="$trackUrl">
{{ __('Track your order') }}
</x-mail::button>

{{ __('We removed your email address right after sending this message.') }}
[{{ __('Privacy policy') }}]({{ route('privacy') }})
</x-mail::message>
