<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        {{-- Order Success Flash --}}
        @if(session('order_placed'))
            <div class="flex items-center gap-3 rounded-xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20 px-5 py-3.5 text-sm font-medium text-emerald-800 dark:text-emerald-300">
                <flux:icon.check-circle class="size-5 shrink-0 text-emerald-600 dark:text-emerald-400" />
                {{ session('order_placed') }}
            </div>
        @endif

        {{-- Welcome Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Welcome back, {{ auth()->user()->name }}! 🌊
                </h1>
                <p class="mt-1 text-sm text-sky-500 dark:text-sky-400">
                    Ready to order fresh water? Choose a branch and place your order.
                </p>
            </div>
            <a href="{{ route('orders.create') }}"
               wire:navigate
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white font-semibold shadow-lg hover:shadow-xl transition-all hover:scale-105 text-sm"
               style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                <flux:icon.plus class="size-4" />
                New Water Order
            </a>
        </div>

        @php
            $userId = auth()->id();
            $totalOrders     = \App\Models\WaterRequest::where('user_id', $userId)->count();
            $pendingOrders   = \App\Models\WaterRequest::where('user_id', $userId)->whereIn('status', ['pending', 'confirmed', 'delivering'])->count();
            $deliveredOrders = \App\Models\WaterRequest::where('user_id', $userId)->where('status', 'delivered')->count();
            $totalBranchCount = \App\Models\Branch::where('is_active', true)->count();
        @endphp

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['label' => 'Total Orders',     'value' => $totalOrders,      'icon' => '📦', 'from' => '#0077b6', 'to' => '#023e8a', 'sub' => 'All time'],
                ['label' => 'Pending Delivery', 'value' => $pendingOrders,    'icon' => '🚚', 'from' => '#f59e0b', 'to' => '#d97706', 'sub' => 'In transit'],
                ['label' => 'Delivered',        'value' => $deliveredOrders,  'icon' => '✅', 'from' => '#059669', 'to' => '#047857', 'sub' => 'Completed'],
                ['label' => 'Nearest Branch',   'value' => $totalBranchCount, 'icon' => '📍', 'from' => '#00b4d8', 'to' => '#0077b6', 'sub' => 'Branches in Albay'],
            ] as $stat)
                <div class="relative rounded-2xl p-5 text-white shadow-md overflow-hidden"
                     style="background: linear-gradient(135deg, {{ $stat['from'] }}, {{ $stat['to'] }});">
                    <div class="absolute -right-3 -top-3 text-5xl opacity-20 select-none">{{ $stat['icon'] }}</div>
                    <div class="text-3xl font-bold mb-1">{{ $stat['value'] }}</div>
                    <div class="text-sm font-semibold opacity-90">{{ $stat['label'] }}</div>
                    <div class="text-xs opacity-60 mt-0.5">{{ $stat['sub'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- Main Content Grid --}}
        <div class="grid lg:grid-cols-3 gap-6">

            {{-- Recent Orders (2/3 width) --}}
            <div class="lg:col-span-2 bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-sky-100 dark:border-zinc-700 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-sky-100 dark:border-zinc-700">
                    <h2 class="font-bold text-base text-zinc-900 dark:text-white">Recent Orders</h2>
                    <a href="{{ route('orders.index') }}" wire:navigate class="text-xs font-medium hover:underline text-sky-500 dark:text-sky-400">View All</a>
                </div>

                @php
                    $recentOrders = \App\Models\WaterRequest::with(['branch', 'orderItems.product'])
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->limit(5)
                        ->get();
                    $statusConfig = [
                        'pending'    => ['label' => 'Pending',    'classes' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400'],
                        'confirmed'  => ['label' => 'Confirmed',  'classes' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400'],
                        'delivering' => ['label' => 'On the Way', 'classes' => 'bg-sky-100 text-sky-700 dark:bg-sky-900/30 dark:text-sky-400'],
                        'delivered'  => ['label' => 'Delivered',  'classes' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400'],
                        'cancelled'  => ['label' => 'Cancelled',  'classes' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'],
                    ];
                @endphp

                @if($recentOrders->isEmpty())
                    <div class="flex flex-col items-center justify-center py-20 px-6 text-center">
                        <div class="text-6xl mb-4">💧</div>
                        <h3 class="font-bold text-lg mb-2 text-zinc-900 dark:text-white">No orders yet</h3>
                        <p class="text-sm mb-6 max-w-xs text-sky-500 dark:text-sky-400">
                            Place your first water delivery order from any of our branches in Albay.
                        </p>
                        <a href="{{ route('orders.create') }}"
                           wire:navigate
                           class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-white font-semibold text-sm shadow hover:shadow-md transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                            Order Now
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-sky-100 dark:divide-zinc-700">
                        @foreach($recentOrders as $order)
                            @php
                                $sc = $statusConfig[$order->status] ?? $statusConfig['pending'];
                                $orderTotal = $order->orderItems->sum(fn($i) => $i->quantity * $i->unit_price);
                            @endphp
                            <div class="flex items-center gap-4 px-6 py-4 hover:bg-sky-50 dark:hover:bg-zinc-700/50 transition-colors">
                                <div class="flex items-center justify-center size-9 rounded-xl shrink-0"
                                     style="background: linear-gradient(135deg, #0096c7, #023e8a);">
                                    <flux:icon.droplet class="size-4 text-white" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-semibold text-zinc-900 dark:text-white">
                                        Order #{{ $order->id }} — {{ $order->branch->name }}
                                    </div>
                                    <div class="text-xs mt-0.5 truncate text-slate-400 dark:text-slate-500">
                                        {{ $order->orderItems->map(fn($i) => $i->product->name.' ×'.$i->quantity)->join(', ') }}
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $sc['classes'] }}">
                                        {{ $sc['label'] }}
                                    </span>
                                    <span class="text-xs font-bold text-sky-600 dark:text-sky-400">
                                        ₱{{ number_format($orderTotal, 2) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Branches Quick List (1/3 width) --}}
            <div class="bg-white dark:bg-zinc-800 rounded-2xl shadow-sm border border-sky-100 dark:border-zinc-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-sky-100 dark:border-zinc-700">
                    <h2 class="font-bold text-base text-zinc-900 dark:text-white">Branches Near You</h2>
                    <p class="text-xs mt-0.5 text-sky-500 dark:text-sky-400">Albay, Philippines</p>
                </div>

                @php
                    $dashBranches = \App\Models\Branch::where('is_active', true)->orderBy('municipality')->limit(6)->get();
                    $totalBranches = \App\Models\Branch::where('is_active', true)->count();
                @endphp

                <div class="divide-y divide-sky-100 dark:divide-zinc-700">
                    @foreach($dashBranches as $branch)
                        <a href="{{ $branch->googleMapsUrl() }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-3 px-5 py-3 hover:bg-sky-50 dark:hover:bg-zinc-700/50 transition-colors group">
                            <div class="flex items-center justify-center size-8 rounded-lg shrink-0 bg-sky-100 dark:bg-sky-900/30">
                                <flux:icon.droplet class="size-4 text-sky-600 dark:text-sky-400" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold truncate text-zinc-900 dark:text-white">{{ $branch->name }}</div>
                                <div class="text-xs text-sky-500 dark:text-sky-400">{{ $branch->municipality }}</div>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                                Open
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="px-5 py-3 border-t border-sky-100 dark:border-zinc-700">
                    <a href="#" class="text-xs font-medium hover:underline text-sky-500 dark:text-sky-400">
                        View all {{ $totalBranches }} branches →
                    </a>
                </div>
            </div>
        </div>

        {{-- Quick Order CTA Banner --}}
        <div class="relative rounded-2xl overflow-hidden px-8 py-8 text-white shadow-lg"
             style="background: linear-gradient(135deg, #0096c7 0%, #023e8a 100%);">
            <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 80" preserveAspectRatio="none" class="w-full h-full">
                    <path fill="white" d="M0,40 C40,80 80,0 120,40 C160,80 180,20 200,40 L200,80 L0,80 Z" opacity="0.5"/>
                    <path fill="white" d="M0,60 C30,20 70,80 110,50 C150,20 180,60 200,40 L200,80 L0,80 Z" opacity="0.3"/>
                </svg>
            </div>
            <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <div class="text-2xl font-bold mb-1">🚚 Need Water Delivered Today?</div>
                    <p class="text-sky-200 text-sm">Same-day delivery available from all Albay branches. Order before 2PM!</p>
                </div>
                <a href="{{ route('orders.create') }}"
                   wire:navigate
                   class="flex-shrink-0 px-7 py-3 rounded-xl font-bold text-sm shadow-xl hover:shadow-2xl transition-all hover:scale-105 bg-white dark:bg-zinc-900 text-sky-700 dark:text-sky-400">
                    Order Now
                </a>
            </div>
        </div>

    </div>
</x-layouts::app>
