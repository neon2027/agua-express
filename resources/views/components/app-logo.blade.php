@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="AguaExpress" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-xl"
                style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
            <flux:icon.droplet class="size-5 text-white" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="AguaExpress" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-xl"
                style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
            <flux:icon.droplet class="size-5 text-white" />
        </x-slot>
    </flux:brand>
@endif
