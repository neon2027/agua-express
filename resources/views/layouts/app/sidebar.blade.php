<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-sky-50 dark:bg-zinc-950">
        <flux:sidebar sticky collapsible="mobile" class="border-e" style="background: #03045e; border-color: #023e8a;">

            {{-- Brand --}}
            <flux:sidebar.header class="py-4 px-4">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 group">
                    <div class="flex items-center justify-center size-9 rounded-xl shadow-md flex-shrink-0"
                         style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                        <flux:icon.droplet class="size-5 text-white" />
                    </div>
                    <div class="leading-tight">
                        <div class="text-base font-bold leading-none">
                            <span class="text-white">Agua</span><span style="color: #48cae4;">Express</span>
                        </div>
                        <div class="text-xs mt-0.5" style="color: #48cae4;">Albay, Philippines</div>
                    </div>
                </a>
                <flux:sidebar.collapse class="lg:hidden ml-auto text-white" />
            </flux:sidebar.header>

            {{-- Navigation --}}
            <flux:sidebar.nav class="px-2">

                <flux:sidebar.group class="grid gap-1">
                    <flux:sidebar.item
                        icon="home"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate
                        class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10 data-[current=true]:bg-white/15 data-[current=true]:text-white"
                    >
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="plus-circle"
                        :href="route('orders.create')"
                        :current="request()->routeIs('orders.create')"
                        wire:navigate
                        class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10 data-[current=true]:bg-white/15 data-[current=true]:text-white"
                    >
                        {{ __('New Order') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="clipboard-document-list"
                        :href="route('orders.index')"
                        :current="request()->routeIs('orders.index')"
                        wire:navigate
                        class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10 data-[current=true]:bg-white/15 data-[current=true]:text-white"
                    >
                        {{ __('My Orders') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="map-pin"
                        href="#"
                        class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10"
                    >
                        {{ __('Branches') }}
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="truck"
                        href="#"
                        class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10"
                    >
                        {{ __('Track Delivery') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

            </flux:sidebar.nav>

            <flux:spacer />

            {{-- Settings / Help --}}
            <flux:sidebar.nav class="px-2 pb-2">
                <flux:sidebar.item
                    icon="cog-6-tooth"
                    :href="route('profile.edit')"
                    wire:navigate
                    class="rounded-xl font-medium text-sky-100 hover:text-white hover:bg-white/10"
                >
                    {{ __('Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            {{-- Desktop User Menu --}}
            <div class="hidden lg:block border-t px-3 py-3" style="border-color: #023e8a;">
                <flux:dropdown position="top" align="start">
                    <button class="flex items-center gap-3 w-full rounded-xl px-3 py-2.5 text-left hover:bg-white/10 transition-colors group">
                        <flux:avatar
                            :name="auth()->user()->name"
                            :initials="auth()->user()->initials()"
                            class="size-8 flex-shrink-0"
                        />
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs truncate text-sky-300">{{ auth()->user()->email }}</div>
                        </div>
                        <flux:icon.chevron-up-down class="size-4 flex-shrink-0 text-sky-300" />
                    </button>

                    <flux:menu class="w-56">
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full cursor-pointer"
                                data-test="logout-button"
                            >
                                {{ __('Log out') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        {{-- Mobile Header --}}
        <flux:header class="lg:hidden border-b" style="background: #03045e; border-color: #023e8a;">
            <flux:sidebar.toggle class="lg:hidden text-white" icon="bars-2" inset="left" />

            <div class="flex items-center gap-2 mx-auto">
                <flux:icon.droplet class="size-5" style="color: #48cae4;" />
                <span class="font-bold text-white">Agua</span><span class="font-bold" style="color: #48cae4;">Express</span>
            </div>

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                    class="text-white"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />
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
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
