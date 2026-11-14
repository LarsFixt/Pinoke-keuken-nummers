<x-layouts::guest>
    @push('meta')
        <meta name="robots" content="noindex">
    @endpush

    <flux:main class="px-4! py-4! sm:p-6!">
        <div class="mx-auto flex w-full max-w-2xl flex-col gap-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('home') }}">{{ __('All orders') }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ __('Privacy policy') }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            @include(app()->getLocale() === 'nl' ? 'partials.privacy.nl' : 'partials.privacy.en', [
                'controllerName' => config('privacy.controller_name'),
                'contactEmail' => config('privacy.contact_email'),
                'processorName' => config('privacy.processor_name'),
                'lastUpdated' => \Illuminate\Support\Carbon::parse(config('privacy.last_updated'))->locale(app()->getLocale())->isoFormat('D MMMM YYYY'),
                'readyTimeout' => \App\Jobs\CompleteExpiredReadyOrders::READY_TIMEOUT_MINUTES,
                'reuseHours' => \App\Models\Order::NUMBER_REUSE_AFTER_HOURS,
            ])
        </div>
    </flux:main>
</x-layouts::guest>
