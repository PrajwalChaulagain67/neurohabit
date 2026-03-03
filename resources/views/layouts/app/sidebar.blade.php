<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Platform')" class="grid">
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                    wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>
                @if (auth()->user()->role == 'admin')
                    <flux:sidebar.item icon="home" :href="route('users.index')"
                        :current="request()->routeIs('users.index')" wire:navigate>
                        {{ __('Users') }}
                    </flux:sidebar.item>
                @endif
                <flux:sidebar.item icon="home" :href="route('habits.index')"
                    :current="request()->routeIs('habits.index') || request()->routeIs('habits.show')" wire:navigate>
                    {{ __('Habit') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="home" :href="route('habits.schedule.index')"
                    :current="request()->routeIs('habits.schedule.index')" wire:navigate>
                    {{ __('Schedule Habit') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="home" :href="route('habits.pending.index')"
                    :current="request()->routeIs('habits.pending.index')" wire:navigate>
                    {{ __('Pending Habit') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="home" :href="route('habits.complete.index')"
                    :current="request()->routeIs('habits.complete.index')" wire:navigate>
                    {{ __('Complete Habit') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="home" :href="route('habits.missed.index')"
                    :current="request()->routeIs('habits.missed.index')" wire:navigate>
                    {{ __('Missed Habit') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="home" :href="route('habits.notification.index')"
                    :current="request()->routeIs('habits.notification.index')" wire:navigate>
                    {{ __('Notification') }}
                </flux:sidebar.item>
            </flux:sidebar.group>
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
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 8000)"
            class="fixed top-6 right-6 z-50 w-full max-w-sm"
            style="margin-left: 56rem !important; margin-top:2rem !important">
            <div class="flex items-center p-4 rounded-xl shadow-lg border
                   bg-white dark:bg-neutral-900
                   border-neutral-200 dark:border-neutral-700
                   text-neutral-900 dark:text-neutral-100"
                role="alert">

                <!-- Icon -->
                <div
                    class="flex items-center justify-center w-8 h-8 rounded-lg
                       bg-green-100 dark:bg-green-800
                       text-green-600 dark:text-green-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <!-- Message -->
                <div class="ml-3 text-sm font-medium">
                    {{ session('success') }}
                </div>

                <!-- Close -->
                <button @click="show = false"
                    class="ml-auto text-neutral-400 hover:text-neutral-700 dark:hover:text-white">
                    ✕
                </button>

            </div>
        </div>
    @endif

</body>

</html>
