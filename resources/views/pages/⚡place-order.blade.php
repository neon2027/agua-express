<?php

use App\Models\Branch;
use App\Models\Product;
use App\Models\WaterRequest;
use App\Notifications\NewWaterRequestNotification;
use App\Notifications\WaterRequestConfirmationNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Place Order')] class extends Component {
    public int $branchId = 0;
    public string $deliveryAddress = '';
    public string $notes = '';
    public string $activeType = 'all';

    /** @var array<int, int> */
    public array $quantities = [];

    public function mount(): void
    {
        Product::where('is_available', true)->each(function (Product $product): void {
            $this->quantities[$product->id] = 0;
        });
    }

    public function increment(int $productId): void
    {
        $this->quantities[$productId] = ($this->quantities[$productId] ?? 0) + 1;
    }

    public function decrement(int $productId): void
    {
        if (($this->quantities[$productId] ?? 0) > 0) {
            $this->quantities[$productId]--;
        }
    }

    public function setType(string $type): void
    {
        $this->activeType = $type;
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, Branch> */
    #[Computed]
    public function branches(): \Illuminate\Database\Eloquent\Collection
    {
        return Branch::where('is_active', true)->orderBy('municipality')->orderBy('name')->get();
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, Product> */
    #[Computed]
    public function products(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('is_available', true)->orderBy('type')->orderBy('price')->get();
    }

    /** @return \Illuminate\Support\Collection<int, Product> */
    #[Computed]
    public function filteredProducts(): \Illuminate\Support\Collection
    {
        return $this->activeType === 'all'
            ? $this->products
            : $this->products->where('type', $this->activeType)->values();
    }

    /** @return \Illuminate\Support\Collection<int, Product> */
    #[Computed]
    public function cartItems(): \Illuminate\Support\Collection
    {
        return $this->products->filter(fn (Product $p): bool => ($this->quantities[$p->id] ?? 0) > 0);
    }

    #[Computed]
    public function cartTotal(): float
    {
        return (float) $this->products->sum(fn (Product $p): float => ($this->quantities[$p->id] ?? 0) * (float) $p->price);
    }

    #[Computed]
    public function cartCount(): int
    {
        return (int) array_sum($this->quantities);
    }

    public function placeOrder(): void
    {
        $this->validate([
            'branchId' => 'required|integer|exists:branches,id',
            'deliveryAddress' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($this->cartTotal <= 0) {
            $this->addError('quantities', 'Please add at least one product to your cart.');
            return;
        }

        $waterRequest = WaterRequest::create([
            'user_id' => Auth::id(),
            'branch_id' => $this->branchId,
            'delivery_address' => $this->deliveryAddress,
            'quantity' => (int) array_sum($this->quantities),
            'notes' => $this->notes ?: null,
            'status' => 'pending',
        ]);

        foreach ($this->quantities as $productId => $quantity) {
            if ($quantity > 0) {
                $product = $this->products->find($productId);
                $waterRequest->orderItems()->create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
            }
        }

        $branch = Branch::find($this->branchId);
        $branch->notify(new NewWaterRequestNotification($waterRequest));
        Auth::user()->notify(new WaterRequestConfirmationNotification($waterRequest));

        session()->flash('order_placed', 'Your order has been placed successfully!');
        $this->redirect(route('dashboard'), navigate: true);
    }
};

?>

<div class="flex flex-col min-h-full bg-zinc-100 dark:bg-zinc-950" x-data="{ cartOpen: false }">

    {{-- ── Sticky Top Header ── --}}
    <div class="sticky top-0 z-20 bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 shadow-sm">
        <div class="flex items-center gap-3 px-4 py-3 max-w-6xl mx-auto">
            <a href="{{ route('dashboard') }}" wire:navigate
               class="flex items-center justify-center size-9 rounded-xl bg-zinc-100 dark:bg-zinc-800 hover:bg-sky-50 dark:hover:bg-zinc-700 transition-colors shrink-0">
                <flux:icon.arrow-left class="size-5 text-zinc-600 dark:text-zinc-300" />
            </a>
            <div class="flex-1 min-w-0">
                <h1 class="text-base font-bold text-zinc-900 dark:text-white leading-tight truncate">Place a Water Order</h1>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 hidden sm:block">Select a branch, pick products, and checkout</p>
            </div>
            {{-- Mobile cart badge --}}
            @if($this->cartCount > 0)
                <button @click="cartOpen = true"
                        class="lg:hidden flex items-center gap-1.5 bg-sky-600 text-white text-xs font-bold px-3 py-2 rounded-full shadow-md shrink-0">
                    <flux:icon.shopping-cart class="size-3.5" />
                    <span>{{ $this->cartCount }}</span>
                    <span class="hidden xs:inline">· ₱{{ number_format($this->cartTotal, 0) }}</span>
                </button>
            @endif
        </div>
    </div>

    {{-- ── Main Body ── --}}
    <div class="flex-1 w-full max-w-6xl mx-auto">
        <div class="lg:flex lg:gap-5 lg:px-4 lg:py-5 lg:items-start">

            {{-- ── LEFT: Browse ── --}}
            <div class="flex-1 flex flex-col gap-4 px-3 pt-4 pb-4 lg:px-0 lg:pt-0 lg:min-w-0">

                {{-- Branch Selector --}}
                <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center justify-center size-7 rounded-lg bg-sky-100 dark:bg-sky-900/40 shrink-0">
                            <flux:icon.map-pin class="size-3.5 text-sky-600 dark:text-sky-400" />
                        </div>
                        <h2 class="font-bold text-sm text-zinc-900 dark:text-white">Select Branch</h2>
                    </div>
                    <flux:select wire:model.live="branchId" placeholder="Choose a water station near you…">
                        @foreach($this->branches->groupBy('municipality') as $municipality => $branchGroup)
                            <flux:select.option value="" disabled>— {{ $municipality }} —</flux:select.option>
                            @foreach($branchGroup as $branch)
                                <flux:select.option value="{{ $branch->id }}">{{ $branch->name }}</flux:select.option>
                            @endforeach
                        @endforeach
                    </flux:select>
                    <flux:error name="branchId" />
                </div>

                {{-- Category Tabs --}}
                @php
                    $tabs = [
                        'all'    => ['label' => 'All',     'icon' => 'squares-2x2'],
                        'gallon' => ['label' => 'Gallons', 'icon' => 'beaker'],
                        'jug'    => ['label' => 'Jugs',    'icon' => 'archive-box'],
                        'refill' => ['label' => 'Refills', 'icon' => 'arrow-path'],
                    ];
                @endphp
                <div class="flex gap-2 overflow-x-auto" style="scrollbar-width:none; -webkit-overflow-scrolling:touch;">
                    @foreach($tabs as $type => $tab)
                        <button wire:click="setType('{{ $type }}')"
                                class="flex items-center gap-1.5 whitespace-nowrap px-4 py-2 rounded-full text-sm font-semibold transition-all shrink-0
                                    {{ $activeType === $type
                                        ? 'bg-sky-600 text-white shadow-md'
                                        : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700' }}">
                            <flux:icon :name="$tab['icon']" class="size-3.5" />
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>

                {{-- Cart error --}}
                @if($errors->has('quantities'))
                    <div class="flex items-center gap-2 rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20 px-4 py-3 text-sm text-red-700 dark:text-red-400">
                        <flux:icon.exclamation-circle class="size-4 shrink-0" />
                        {{ $errors->first('quantities') }}
                    </div>
                @endif

                {{-- ── Product Grid ── --}}
                <div class="grid grid-cols-2 gap-3">
                    @foreach($this->filteredProducts as $product)
                        @php $qty = $quantities[$product->id] ?? 0; @endphp

                        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border overflow-hidden transition-all
                                    {{ $qty > 0
                                        ? 'border-sky-400 dark:border-sky-600 ring-2 ring-sky-100 dark:ring-sky-900/40'
                                        : 'border-zinc-200 dark:border-zinc-800' }}">

                            {{-- Image --}}
                            <div class="relative w-full aspect-square overflow-hidden bg-slate-50 dark:bg-zinc-800">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover" />
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <flux:icon.beaker class="size-10 text-sky-200 dark:text-sky-800" />
                                    </div>
                                @endif

                                {{-- Size badge --}}
                                <span class="absolute top-2 left-2 text-xs font-bold px-2 py-0.5 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm text-sky-700 dark:text-sky-400 shadow-sm">
                                    {{ $product->size_label }}
                                </span>

                                {{-- Quantity badge --}}
                                @if($qty > 0)
                                    <span class="absolute top-2 right-2 flex items-center justify-center size-5 rounded-full bg-sky-600 text-white text-xs font-bold shadow">
                                        {{ $qty }}
                                    </span>
                                @endif
                            </div>

                            {{-- Card body --}}
                            <div class="p-2.5">
                                <div class="text-xs font-bold text-zinc-900 dark:text-white leading-tight mb-0.5 line-clamp-2">
                                    {{ $product->name }}
                                </div>
                                <div class="flex items-center justify-between gap-1 mt-2">
                                    <span class="text-sm font-extrabold text-sky-600 dark:text-sky-400 shrink-0">
                                        ₱{{ number_format($product->price, 0) }}
                                    </span>

                                    {{-- Add / Stepper --}}
                                    @if($qty === 0)
                                        <button wire:click="increment({{ $product->id }})"
                                                class="flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition-colors shadow-sm shrink-0">
                                            <flux:icon.plus class="size-3" />
                                            Add
                                        </button>
                                    @else
                                        <div class="flex items-center gap-1 bg-sky-50 dark:bg-sky-900/30 rounded-full px-1 py-0.5 border border-sky-200 dark:border-sky-700 shrink-0">
                                            <button wire:click="decrement({{ $product->id }})"
                                                    class="flex items-center justify-center size-5 rounded-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-600 text-zinc-700 dark:text-zinc-200 hover:text-red-500 transition-colors">
                                                <flux:icon.minus class="size-2.5" />
                                            </button>
                                            <span class="w-4 text-center text-xs font-bold tabular-nums text-sky-700 dark:text-sky-300">{{ $qty }}</span>
                                            <button wire:click="increment({{ $product->id }})"
                                                    class="flex items-center justify-center size-5 rounded-full bg-sky-600 hover:bg-sky-700 text-white transition-colors">
                                                <flux:icon.plus class="size-2.5" />
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

            {{-- ── RIGHT: Cart + Checkout (desktop sticky, mobile below) ── --}}
            <div id="checkout" class="w-full lg:w-80 lg:shrink-0 flex flex-col gap-4 px-3 pb-24 lg:px-0 lg:pb-0 lg:sticky lg:top-20">

                {{-- Cart Summary --}}
                <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                    <div class="flex items-center justify-between px-4 py-3 border-b border-zinc-100 dark:border-zinc-800"
                         style="background: linear-gradient(135deg, #0096c7, #023e8a);">
                        <div class="flex items-center gap-2 text-white">
                            <flux:icon.shopping-cart class="size-4" />
                            <span class="font-bold text-sm">Your Cart</span>
                        </div>
                        @if($this->cartCount > 0)
                            <span class="text-xs font-bold bg-white/20 text-white px-2 py-0.5 rounded-full">
                                {{ $this->cartCount }} item{{ $this->cartCount !== 1 ? 's' : '' }}
                            </span>
                        @endif
                    </div>

                    @if($this->cartItems->isEmpty())
                        <div class="flex flex-col items-center justify-center py-8 px-4 text-center">
                            <div class="size-12 rounded-2xl bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center mb-2">
                                <flux:icon.shopping-cart class="size-6 text-zinc-300 dark:text-zinc-600" />
                            </div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Cart is empty</p>
                            <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-0.5">Tap <strong>Add</strong> on any product</p>
                        </div>
                    @else
                        <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach($this->cartItems as $item)
                                @php $qty = $quantities[$item->id] ?? 0; @endphp
                                <div class="flex items-center gap-3 px-4 py-3">
                                    <div class="size-10 rounded-lg overflow-hidden shrink-0 bg-slate-50 dark:bg-zinc-800 border border-zinc-100 dark:border-zinc-700">
                                        @if($item->image)
                                            <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <flux:icon.beaker class="size-4 text-sky-300" />
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-semibold text-zinc-900 dark:text-white truncate">{{ $item->name }}</div>
                                        <div class="text-xs text-zinc-400 dark:text-zinc-500">{{ $item->size_label }} × {{ $qty }}</div>
                                    </div>
                                    <div class="text-xs font-bold text-sky-600 dark:text-sky-400 shrink-0">
                                        ₱{{ number_format($item->price * $qty, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between px-4 py-3 bg-sky-50 dark:bg-sky-900/20 border-t border-sky-100 dark:border-sky-900/40">
                            <span class="text-sm font-bold text-zinc-900 dark:text-white">Total</span>
                            <span class="text-lg font-extrabold text-sky-600 dark:text-sky-400">₱{{ number_format($this->cartTotal, 2) }}</span>
                        </div>
                    @endif
                </div>

                {{-- Delivery Details --}}
                <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200 dark:border-zinc-800 p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="flex items-center justify-center size-7 rounded-lg bg-sky-100 dark:bg-sky-900/40 shrink-0">
                            <flux:icon.truck class="size-3.5 text-sky-600 dark:text-sky-400" />
                        </div>
                        <h2 class="font-bold text-sm text-zinc-900 dark:text-white">Delivery Details</h2>
                    </div>
                    <div class="flex flex-col gap-3">
                        <flux:field>
                            <flux:label>Delivery Address</flux:label>
                            <flux:textarea
                                wire:model="deliveryAddress"
                                placeholder="House No., Street, Barangay, Municipality, Albay"
                                rows="3" />
                            <flux:error name="deliveryAddress" />
                        </flux:field>
                        <flux:field>
                            <flux:label>
                                Notes
                                <span class="text-xs font-normal opacity-50 ml-1">(optional)</span>
                            </flux:label>
                            <flux:textarea
                                wire:model="notes"
                                placeholder="e.g. Leave by the gate, call before delivery…"
                                rows="2" />
                            <flux:error name="notes" />
                        </flux:field>
                    </div>
                </div>

                {{-- Place Order Button --}}
                <button wire:click="placeOrder"
                        wire:loading.attr="disabled"
                        class="w-full flex items-center justify-center gap-2 py-4 rounded-2xl font-bold text-white text-sm shadow-lg hover:shadow-xl transition-all hover:scale-[1.01] disabled:opacity-60 disabled:cursor-not-allowed"
                        style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                    <span wire:loading.remove class="flex items-center gap-2">
                        <flux:icon.check-circle class="size-5" />
                        <span>
                            Place Order
                            @if($this->cartTotal > 0)
                                · ₱{{ number_format($this->cartTotal, 2) }}
                            @endif
                        </span>
                    </span>
                    <span wire:loading class="flex items-center gap-2">
                        <flux:icon.arrow-path class="size-5 animate-spin" />
                        Placing Order…
                    </span>
                </button>

                <p class="text-xs text-center text-zinc-400 dark:text-zinc-500 pb-2">
                    Same-day delivery available for orders before 2PM.
                </p>
            </div>

        </div>
    </div>

    {{-- ── Mobile Sticky Bottom Bar ── --}}
    @if($this->cartCount > 0)
        <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 p-3 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md border-t border-zinc-200 dark:border-zinc-800 shadow-2xl">
            <a href="#checkout"
               class="flex items-center justify-between gap-3 w-full px-5 py-3.5 rounded-2xl text-white font-bold text-sm shadow-xl"
               style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                <span class="flex items-center gap-2">
                    <span class="flex items-center justify-center size-6 rounded-full bg-white/25 text-xs font-bold shrink-0">
                        {{ $this->cartCount }}
                    </span>
                    View Cart &amp; Checkout
                </span>
                <span class="font-extrabold">₱{{ number_format($this->cartTotal, 2) }}</span>
            </a>
        </div>
    @endif

</div>
