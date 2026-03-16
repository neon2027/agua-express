<?php

use App\Models\WaterRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('My Orders')] class extends Component {
    /** @return \Illuminate\Database\Eloquent\Collection<int, WaterRequest> */
    #[Computed]
    public function orders(): \Illuminate\Database\Eloquent\Collection
    {
        return WaterRequest::with(['branch', 'orderItems.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
    }
};

?>

<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">My Orders</h1>
            <p class="text-sm mt-0.5 text-sky-500 dark:text-sky-400">Track all your water delivery requests</p>
        </div>
        <a href="{{ route('orders.create') }}"
           wire:navigate
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white font-semibold text-sm shadow-lg hover:shadow-xl transition-all hover:scale-105"
           style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
            <flux:icon.plus class="size-4" />
            New Order
        </a>
    </div>

    @if($this->orders->isEmpty())
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center flex-1 py-20 text-center">
            <div class="flex items-center justify-center size-20 rounded-2xl mb-5 bg-sky-100 dark:bg-sky-900/30">
                <flux:icon.clipboard-document-list class="size-10 text-sky-600 dark:text-sky-400" />
            </div>
            <h3 class="font-bold text-lg mb-2 text-zinc-900 dark:text-white">No orders yet</h3>
            <p class="text-sm mb-6 max-w-xs text-sky-500 dark:text-sky-400">
                You haven't placed any water delivery orders. Start by placing your first order!
            </p>
            <a href="{{ route('orders.create') }}"
               wire:navigate
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-white font-semibold text-sm shadow hover:shadow-md transition-all hover:scale-105"
               style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                <flux:icon.plus class="size-4" />
                Place Your First Order
            </a>
        </div>
    @else
        @php
            $statusConfig = [
                'pending'    => ['label' => 'Pending',    'classes' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400',       'icon' => 'clock'],
                'confirmed'  => ['label' => 'Confirmed',  'classes' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',           'icon' => 'check-circle'],
                'delivering' => ['label' => 'On the Way', 'classes' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400',               'icon' => 'truck'],
                'delivered'  => ['label' => 'Delivered',  'classes' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400', 'icon' => 'check-badge'],
                'cancelled'  => ['label' => 'Cancelled',  'classes' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',               'icon' => 'x-circle'],
            ];
        @endphp

        <div class="flex flex-col gap-4">
            @foreach($this->orders as $order)
                @php
                    $sc = $statusConfig[$order->status] ?? $statusConfig['pending'];
                    $orderTotal = $order->orderItems->sum(fn($item) => $item->quantity * $item->unit_price);
                @endphp

                <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-sky-100 dark:border-zinc-700 overflow-hidden">

                    {{-- Order Header --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 border-b border-sky-100 dark:border-zinc-700 bg-sky-50 dark:bg-zinc-700/50">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center size-9 rounded-xl shrink-0"
                                 style="background: linear-gradient(135deg, #0096c7, #023e8a);">
                                <flux:icon.droplet class="size-4 text-white" />
                            </div>
                            <div>
                                <div class="font-bold text-sm text-zinc-900 dark:text-white">
                                    Order #{{ $order->id }}
                                </div>
                                <div class="text-xs text-sky-500 dark:text-sky-400">
                                    {{ $order->branch->name }} · {{ $order->created_at->format('M d, Y g:i A') }}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full {{ $sc['classes'] }}">
                                <flux:icon :name="$sc['icon']" class="size-3.5" />
                                {{ $sc['label'] }}
                            </span>
                            <div class="text-sm font-bold text-sky-600 dark:text-sky-400">
                                ₱{{ number_format($orderTotal, 2) }}
                            </div>
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="px-5 py-4">
                        <div class="flex flex-wrap gap-3 mb-4">
                            @foreach($order->orderItems as $item)
                                <div class="flex items-center gap-3 rounded-xl border border-sky-100 dark:border-zinc-600 p-2 pr-3 bg-slate-50 dark:bg-zinc-700/50">
                                    <div class="size-12 rounded-lg overflow-hidden shrink-0 border border-sky-100 dark:border-zinc-600 bg-white dark:bg-zinc-700">
                                        @if($item->product->image)
                                            <img src="{{ asset($item->product->image) }}"
                                                 alt="{{ $item->product->name }}"
                                                 class="w-full h-full object-cover" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <flux:icon.beaker class="size-5 text-sky-200 dark:text-sky-700" />
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-zinc-900 dark:text-white">{{ $item->product->name }}</div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-xs font-bold px-1.5 py-0.5 rounded bg-sky-100 dark:bg-sky-900/40 text-sky-700 dark:text-sky-400">×{{ $item->quantity }}</span>
                                            <span class="text-xs text-slate-400 dark:text-slate-500">₱{{ number_format($item->unit_price * $item->quantity, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3 border-t border-sky-100 dark:border-zinc-700 text-sm">
                            <div class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400">
                                <flux:icon.map-pin class="size-4 shrink-0 text-sky-500 dark:text-sky-400" />
                                <span class="truncate">{{ $order->delivery_address }}</span>
                            </div>
                            @if($order->notes)
                                <div class="flex items-center gap-1.5 shrink-0 text-slate-400 dark:text-slate-500">
                                    <flux:icon.chat-bubble-left-ellipsis class="size-4 shrink-0" />
                                    <span class="text-xs italic truncate max-w-xs">{{ $order->notes }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
