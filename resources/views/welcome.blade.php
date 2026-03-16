<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AguaExpress — Fresh Water Delivered in Albay</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css','resources/js/app.js'])
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-18px); }
            }
            @keyframes bubble-rise {
                0% { transform: translateY(0) scale(0.8); opacity: 0; }
                20% { opacity: 0.6; }
                100% { transform: translateY(-110vh) scale(1.2); opacity: 0; }
            }
            @keyframes wave-slide {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .float-drop { animation: float 5s ease-in-out infinite; }
            .bubble { animation: bubble-rise linear infinite; }
            .wave-bg { animation: wave-slide 12s linear infinite; }
        </style>
    </head>
    <body class="antialiased" style="font-family: 'Instrument Sans', sans-serif; background-color: #f0f9ff;">

        {{-- ===== NAVBAR ===== --}}
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-sky-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    {{-- Logo --}}
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center size-10 rounded-xl shadow-lg"
                             style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                            <flux:icon.droplet class="size-5 text-white" />
                        </div>
                        <div class="leading-tight">
                            <span class="text-lg font-bold" style="color: #0077b6;">Agua</span><span class="text-lg font-bold" style="color: #00b4d8;">Express</span>
                            <div class="text-xs" style="color: #0096c7;">Albay, Philippines</div>
                        </div>
                    </div>

                    {{-- Auth Links --}}
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="px-5 py-2 rounded-full text-white text-sm font-semibold shadow hover:shadow-md transition-all hover:scale-105"
                               style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 text-sm font-medium transition-colors"
                               style="color: #0077b6;">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}"
                               class="px-5 py-2 rounded-full text-white text-sm font-semibold shadow hover:shadow-md transition-all hover:scale-105"
                               style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        {{-- ===== HERO SECTION ===== --}}
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16"
                 style="background: linear-gradient(180deg, #48cae4 0%, #0096c7 40%, #023e8a 100%);">

            {{-- Animated Bubbles --}}
            <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
                @foreach([
                    ['left' => '10%', 'delay' => '0s', 'duration' => '8s', 'size' => '12px'],
                    ['left' => '20%', 'delay' => '2s', 'duration' => '10s', 'size' => '8px'],
                    ['left' => '35%', 'delay' => '4s', 'duration' => '7s', 'size' => '16px'],
                    ['left' => '55%', 'delay' => '1s', 'duration' => '9s', 'size' => '10px'],
                    ['left' => '70%', 'delay' => '3s', 'duration' => '11s', 'size' => '14px'],
                    ['left' => '80%', 'delay' => '5s', 'duration' => '8s', 'size' => '6px'],
                    ['left' => '90%', 'delay' => '2.5s', 'duration' => '9s', 'size' => '12px'],
                ] as $b)
                    <div class="bubble absolute bottom-0 rounded-full"
                         style="left: {{ $b['left'] }}; width: {{ $b['size'] }}; height: {{ $b['size'] }}; background: rgba(255,255,255,0.2); animation-delay: {{ $b['delay'] }}; animation-duration: {{ $b['duration'] }};"></div>
                @endforeach
            </div>

            {{-- Hero Content --}}
            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto py-16">

                {{-- Floating Water Drop Icon --}}
                <div class="flex justify-center mb-8">
                    <div class="float-drop relative">
                        <div class="flex items-center justify-center w-28 h-28 rounded-full border-2 shadow-2xl backdrop-blur-sm"
                             style="background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.35);">
                            <flux:icon.droplet class="w-16 h-16 text-white drop-shadow-lg" />
                        </div>
                        <div class="absolute inset-0 rounded-full border-2 border-white/30 animate-ping"></div>
                    </div>
                </div>

                <h1 class="text-6xl md:text-8xl font-bold text-white drop-shadow-xl mb-4 tracking-tight">
                    Agua<span style="color: #90e0ef;">Express</span>
                </h1>
                <p class="text-2xl md:text-3xl font-semibold mb-3" style="color: #caf0f8;">
                    Fresh Water, Delivered Fast <flux:icon.droplet class="inline size-6 ml-1 -mt-1" />
                </p>
                <p class="text-base md:text-lg mb-10 max-w-2xl mx-auto leading-relaxed" style="color: #90e0ef;">
                    Order pure, clean drinking water from our stations across <strong class="text-white">Albay, Philippines</strong>.
                    Pick a branch near you and get water delivered right to your doorstep.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-10 py-4 rounded-full text-lg font-bold shadow-xl hover:shadow-2xl transition-all hover:scale-105"
                           style="background: white; color: #0077b6;">
                            <flux:icon.truck class="size-5" /> Order Water Now
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-10 py-4 rounded-full text-lg font-bold shadow-xl hover:shadow-2xl transition-all hover:scale-105"
                           style="background: white; color: #0077b6;">
                            <flux:icon.truck class="size-5" /> Order Water Now
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-10 py-4 rounded-full text-lg font-bold border-2 transition-all hover:scale-105"
                           style="background: rgba(255,255,255,0.12); color: white; border-color: rgba(255,255,255,0.45);">
                            Sign In
                        </a>
                    @endauth
                </div>

                {{-- Stats Row --}}
                <div class="mt-16 inline-grid grid-cols-3 gap-0 rounded-2xl overflow-hidden shadow-xl"
                     style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                    @foreach([
                        ['value' => $branches->count().'+', 'label' => 'Branches in Albay'],
                        ['value' => 'Same Day', 'label' => 'Delivery'],
                        ['value' => '100%', 'label' => 'Pure Water'],
                    ] as $loop_stat)
                        <div class="px-8 py-5 text-center" style="{{ !$loop->first ? 'border-left: 1px solid rgba(255,255,255,0.2);' : '' }}">
                            <div class="text-2xl font-bold text-white">{{ $loop_stat['value'] }}</div>
                            <div class="text-xs mt-1" style="color: #90e0ef;">{{ $loop_stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Wave Divider --}}
            <div class="absolute bottom-0 left-0 right-0 leading-none" style="line-height: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 90" preserveAspectRatio="none" class="w-full block">
                    <path fill="#f0f9ff" d="M0,45 C240,90 480,0 720,45 C960,90 1200,0 1440,45 L1440,90 L0,90 Z"/>
                </svg>
            </div>
        </section>

        {{-- ===== HOW IT WORKS ===== --}}
        <section class="py-24" style="background: #f0f9ff;">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold mb-4"
                          style="background: #e0f2fe; color: #0077b6;">Simple Process</span>
                    <h2 class="text-4xl md:text-5xl font-bold mb-4" style="color: #03045e;">How It Works</h2>
                    <p class="text-lg max-w-xl mx-auto" style="color: #0096c7;">Get fresh water delivered in 3 easy steps</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach([
                        ['icon' => 'map-pin',       'step' => '01', 'title' => 'Choose a Branch', 'desc' => 'Select from 8+ AguaExpress water stations across Albay — Legazpi, Daraga, Tabaco, and more.'],
                        ['icon' => 'shopping-cart', 'step' => '02', 'title' => 'Place Your Order', 'desc' => 'Pick your water container size and quantity. Schedule a delivery time that works for you.'],
                        ['icon' => 'truck',         'step' => '03', 'title' => 'We Deliver!',      'desc' => 'Our delivery team brings fresh water straight to your door. Fast, reliable, every time.'],
                    ] as $item)
                        <div class="relative bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-shadow border"
                             style="border-color: #e0f2fe;">
                            <div class="absolute -top-4 -left-4 w-10 h-10 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-lg"
                                 style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                                {{ $item['step'] }}
                            </div>
                            <div class="mb-5 flex items-center justify-center size-14 rounded-2xl"
                                 style="background: #e0f2fe;">
                                <flux:icon :name="$item['icon']" class="size-7" style="color: #0077b6;" />
                            </div>
                            <h3 class="text-xl font-bold mb-2" style="color: #03045e;">{{ $item['title'] }}</h3>
                            <p class="leading-relaxed" style="color: #0096c7;">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== BRANCHES SECTION ===== --}}
        <section class="py-24 relative overflow-hidden" style="background: white;">
            <div class="absolute inset-0 opacity-30" style="background: radial-gradient(ellipse at top, #e0f2fe, transparent 70%);"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-4 py-1.5 rounded-full text-sm font-semibold mb-4"
                          style="background: #dbeafe; color: #0077b6;">Albay, Philippines</span>
                    <h2 class="text-4xl md:text-5xl font-bold mb-4" style="color: #03045e;">Our Water Stations</h2>
                    <p class="text-lg max-w-xl mx-auto" style="color: #0096c7;">Find your nearest AguaExpress branch across Albay</p>
                </div>

                @php
                    $municipalityMeta = [
                        'Legazpi City' => ['icon' => 'building-office-2', 'from' => '#0077b6', 'to' => '#03045e', 'badge' => 'Main Hub'],
                        'Daraga'       => ['icon' => 'leaf',              'from' => '#0096c7', 'to' => '#0077b6', 'badge' => 'Branch'],
                        'Camalig'      => ['icon' => 'mountain',          'from' => '#00b4d8', 'to' => '#0096c7', 'badge' => 'Branch'],
                        'Guinobatan'   => ['icon' => 'wheat',             'from' => '#06d6a0', 'to' => '#0077b6', 'badge' => 'Branch'],
                        'Ligao City'   => ['icon' => 'sparkles',          'from' => '#48cae4', 'to' => '#023e8a', 'badge' => 'Branch'],
                        'Tabaco City'  => ['icon' => 'sun',               'from' => '#0096c7', 'to' => '#03045e', 'badge' => 'Branch'],
                        'Polangui'     => ['icon' => 'waves',             'from' => '#00b4d8', 'to' => '#023e8a', 'badge' => 'Branch'],
                        'Tiwi'         => ['icon' => 'fire',              'from' => '#48cae4', 'to' => '#0077b6', 'badge' => 'Branch'],
                    ];
                @endphp

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($branches as $branch)
                        @php
                            $meta = $municipalityMeta[$branch->municipality] ?? ['icon' => 'droplet', 'from' => '#0096c7', 'to' => '#0077b6', 'badge' => 'Branch'];
                        @endphp
                        <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all hover:-translate-y-1 border"
                             style="border-color: #e0f2fe;">
                            {{-- Card header gradient --}}
                            <div class="h-20 flex items-center justify-between px-5"
                                 style="background: linear-gradient(135deg, {{ $meta['from'] }}, {{ $meta['to'] }});">
                                <flux:icon :name="$meta['icon']" class="size-8 text-white" />
                                <span class="text-xs font-semibold px-3 py-1 rounded-full"
                                      style="background: rgba(255,255,255,0.2); color: white; backdrop-filter: blur(4px);">
                                    {{ $meta['badge'] }}
                                </span>
                            </div>

                            {{-- Card body --}}
                            <div class="p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide mb-1" style="color: #0096c7;">
                                    {{ $branch->municipality }}
                                </p>
                                <h3 class="font-bold text-base leading-snug mb-2" style="color: #03045e;">{{ $branch->name }}</h3>
                                <p class="text-xs mb-3 flex items-start gap-1.5" style="color: #0096c7;">
                                    <flux:icon.map-pin class="size-3 shrink-0 mt-0.5" />
                                    {{ $branch->address }}
                                </p>
                                @if($branch->phone)
                                    <p class="text-xs mb-2 flex items-center gap-1.5" style="color: #0077b6;">
                                        <flux:icon.phone class="size-3 shrink-0" />
                                        {{ $branch->phone }}
                                    </p>
                                @endif
                                <a href="{{ $branch->googleMapsUrl() }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 text-xs font-semibold mb-3 hover:underline transition-colors"
                                   style="color: #0077b6;">
                                    <flux:icon.map class="size-3.5" />
                                    View on Google Maps
                                </a>
                                <div class="flex items-center gap-1.5 text-xs font-medium" style="color: #059669;">
                                    <span class="inline-block w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                                    Open Now
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-14">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-10 py-4 rounded-full text-lg font-bold text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                            <flux:icon.droplet class="size-5" /> Order from a Branch
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-10 py-4 rounded-full text-lg font-bold text-white shadow-xl hover:shadow-2xl transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                            <flux:icon.droplet class="size-5" /> Start Ordering Today
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- ===== FEATURES SECTION ===== --}}
        <section class="py-24 relative overflow-hidden"
                 style="background: linear-gradient(180deg, #023e8a 0%, #03045e 100%);">

            {{-- Top wave --}}
            <div class="absolute top-0 left-0 right-0 leading-none rotate-180" style="line-height: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none" class="w-full block">
                    <path fill="white" d="M0,35 C240,70 480,0 720,35 C960,70 1200,0 1440,35 L1440,70 L0,70 Z"/>
                </svg>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
                <div class="text-center mb-14">
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Why Choose AguaExpress?</h2>
                    <p class="text-lg max-w-xl mx-auto" style="color: #90e0ef;">Your trusted water delivery partner across Albay</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach([
                        ['icon' => 'droplet',             'title' => 'Pure & Clean',      'desc' => 'Multi-stage filtered water meeting strict DOH health and safety standards.'],
                        ['icon' => 'bolt',                'title' => 'Fast Delivery',      'desc' => 'Same-day delivery available across all Albay branches. We\'re on the way!'],
                        ['icon' => 'device-phone-mobile', 'title' => 'Easy Online Orders', 'desc' => 'Order anytime, anywhere from your phone or computer — quick and hassle-free.'],
                        ['icon' => 'shield-check',        'title' => 'Trusted Quality',    'desc' => 'DOH-accredited stations with regular water quality testing. Drink with confidence.'],
                        ['icon' => 'banknotes',           'title' => 'Affordable Prices',  'desc' => 'Competitive pricing with discounts for bulk orders and regular customers.'],
                        ['icon' => 'map',                 'title' => 'All Over Albay',     'desc' => 'Serving Legazpi, Daraga, Tabaco, Ligao, Tiwi, Polangui, and more!'],
                    ] as $feature)
                        <div class="rounded-2xl p-6 border transition-colors hover:border-sky-400"
                             style="background: rgba(255,255,255,0.07); border-color: rgba(255,255,255,0.15); backdrop-filter: blur(4px);">
                            <flux:icon :name="$feature['icon']" class="size-10 mb-4" style="color: #90e0ef;" />
                            <h3 class="text-xl font-bold text-white mb-2">{{ $feature['title'] }}</h3>
                            <p class="leading-relaxed" style="color: #90e0ef;">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Bottom wave --}}
            <div class="absolute bottom-0 left-0 right-0 leading-none" style="line-height: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 70" preserveAspectRatio="none" class="w-full block">
                    <path fill="#f0f9ff" d="M0,35 C240,70 480,0 720,35 C960,70 1200,0 1440,35 L1440,70 L0,70 Z"/>
                </svg>
            </div>
        </section>

        {{-- ===== CTA SECTION ===== --}}
        <section class="py-28 text-center" style="background: #f0f9ff;">
            <div class="max-w-2xl mx-auto px-4">
                <div class="flex justify-center mb-6">
                    <flux:icon.waves class="size-20" style="color: #00b4d8;" />
                </div>
                <h2 class="text-4xl md:text-5xl font-bold mb-4" style="color: #03045e;">Ready to Stay Hydrated?</h2>
                <p class="text-lg mb-10 leading-relaxed" style="color: #0096c7;">
                    Join hundreds of happy households in Albay who trust AguaExpress for their daily water needs.
                </p>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-12 py-5 rounded-full text-xl font-bold text-white shadow-2xl hover:shadow-sky-200 transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #00b4d8, #0077b6); box-shadow: 0 8px 32px rgba(0,119,182,0.35);">
                        <flux:icon.rocket-launch class="size-6" /> Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 px-12 py-5 rounded-full text-xl font-bold text-white shadow-2xl transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #00b4d8, #0077b6); box-shadow: 0 8px 32px rgba(0,119,182,0.35);">
                        <flux:icon.rocket-launch class="size-6" /> Create Free Account
                    </a>
                @endauth
            </div>
        </section>

        {{-- ===== FOOTER ===== --}}
        <footer style="background: #03045e; color: #90e0ef;" class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    {{-- Logo --}}
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center size-10 rounded-xl shadow"
                             style="background: linear-gradient(135deg, #00b4d8, #0077b6);">
                            <flux:icon.droplet class="size-5 text-white" />
                        </div>
                        <div>
                            <span class="text-lg font-bold text-white">Agua</span><span class="text-lg font-bold" style="color: #48cae4;">Express</span>
                            <div class="text-xs" style="color: #48cae4;">Albay, Philippines</div>
                        </div>
                    </div>

                    <p class="text-sm text-center" style="color: #48cae4;">
                        &copy; {{ date('Y') }} AguaExpress. Fresh Water for Everyone in Albay. <flux:icon.droplet class="inline size-4 -mt-0.5" />
                    </p>

                    <div class="flex gap-5 text-sm">
                        @auth
                            <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-white transition-colors">Sign In</a>
                            <a href="{{ route('register') }}" class="hover:text-white transition-colors">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </footer>

    </body>
</html>
