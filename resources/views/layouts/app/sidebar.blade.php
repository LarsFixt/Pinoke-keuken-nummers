<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky collapsible class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            @can(App\Permission::ManageKitchenOrders)
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                        wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ViewOrderHistory)
                <flux:sidebar.item icon="chart-bar" :href="route('orders')" :current="request()->routeIs('orders')"
                        wire:navigate>
                    {{ __('Orders') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ChangeMenuAvailability)
                <flux:sidebar.item icon="book-open" :href="route('menu-management')"
                        :current="request()->routeIs('menu-management')" wire:navigate>
                    {{ __('Menu') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ControlTv)
                <flux:sidebar.item icon="tv" :href="route('tv-control')" :current="request()->routeIs('tv-control')"
                        wire:navigate>
                    {{ __('TV Control') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ManageMessages)
                <flux:sidebar.item icon="megaphone" :href="route('messages')" :current="request()->routeIs('messages')"
                        wire:navigate>
                    {{ __('Messages') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ViewFeedback)
                <flux:sidebar.item icon="chat-bubble-left-right" :href="route('feedback')"
                        :current="request()->routeIs('feedback')" wire:navigate>
                    {{ __('Feedback') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ManageUsers)
                <flux:sidebar.item icon="user-group" :href="route('users')" :current="request()->routeIs('users')"
                        wire:navigate>
                    {{ __('Users') }}
                </flux:sidebar.item>
            @endcan
            @can(App\Permission::ManageSponsors)
                <flux:sidebar.item icon="megaphone" :href="route('sponsors.index')"
                        :current="request()->routeIs('sponsors.*')" wire:navigate>
                    {{ __('Sponsors') }}
                </flux:sidebar.item>
            @endcan
        </flux:sidebar.nav>

        <flux:spacer />
        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @persist('toast')
        <flux:toast />
    @endpersist

    @fluxScripts
</body>

</html>
