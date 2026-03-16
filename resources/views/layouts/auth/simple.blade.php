<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen antialiased bg-gradient-to-b from-sky-100 to-sky-50 dark:from-zinc-950 dark:to-zinc-900">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-2">

                {{-- AguaExpress Auth Logo --}}
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 mb-2" wire:navigate>
                    <div class="flex items-center justify-center size-14 rounded-2xl shadow-lg"
                         style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                        <flux:icon.droplet class="size-8 text-white" />
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold leading-tight">
                            <span class="text-sky-600 dark:text-sky-400">Agua</span><span class="text-sky-400 dark:text-sky-300">Express</span>
                        </div>
                        <div class="text-xs text-sky-500 dark:text-sky-400">Albay, Philippines</div>
                    </div>
                </a>

                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
