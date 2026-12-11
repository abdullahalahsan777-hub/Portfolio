@extends('frontend.layouts.frontend')

@section('content')
    <style>
        :root {
            --theme-primary: #00e5ff;
            --theme-primary-hover: #00b4d8;
            --theme-primary-glow: rgba(0, 229, 255, 0.25);
            --theme-on-primary: #000000;
        }

        /* Staggered Part-by-Part Hero Slide Animations */
        @keyframes partSlideDown {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes partSlideLeft {
            0% {
                opacity: 0;
                transform: translateX(-40px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes partSlideRight {
            0% {
                opacity: 0;
                transform: translateX(40px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes partFadeUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes partScaleIn {
            0% {
                opacity: 0;
                transform: scale(0.92);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes partBounceIn {
            0% {
                opacity: 0;
                transform: scale(0.7);
            }

            70% {
                transform: scale(1.05);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .slide-active .anim-part-1 {
            animation: partSlideDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.1s;
            opacity: 0;
        }

        .slide-active .anim-part-2 {
            animation: partSlideLeft 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.25s;
            opacity: 0;
        }

        .slide-active .anim-part-3 {
            animation: partSlideRight 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.4s;
            opacity: 0;
        }

        .slide-active .anim-part-4 {
            animation: partFadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.55s;
            opacity: 0;
        }

        .slide-active .anim-part-5 {
            animation: partFadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.7s;
            opacity: 0;
        }

        .slide-active .anim-part-6 {
            animation: partScaleIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.35s;
            opacity: 0;
        }

        .slide-active .anim-part-7 {
            animation: partBounceIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.85s;
            opacity: 0;
        }

        /* Slider Progress Bar Animation */
        @keyframes progressTimer {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .slider-progress-running {
            animation: progressTimer 3s linear infinite;
        }

        /* Hero Section Fixed Height to prevent jumping between slides */
        .hero-fixed-container {
            height: 880px;
            min-height: 880px;
        }

        @media (min-width: 640px) {
            .hero-fixed-container {
                height: 780px;
                min-height: 780px;
            }
        }

        @media (min-width: 768px) {
            .hero-fixed-container {
                height: 720px;
                min-height: 720px;
            }
        }

        @media (min-width: 1024px) {
            .hero-fixed-container {
                height: 560px;
                min-height: 560px;
            }
        }

        @media (min-width: 1280px) {
            .hero-fixed-container {
                height: 540px;
                min-height: 540px;
            }
        }

        /* Testimonials Progress Bar Animation (5s) */
        @keyframes testimonialProgressTimer {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .testimonial-progress-active {
            animation: testimonialProgressTimer 5s linear infinite;
        }
    </style>

    <!-- Load AngularJS -->
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>

    <div ng-app="laravelPortfolioApp" ng-controller="LaravelPortfolioController"
        class="laravel-dev-wrapper bg-slate-50 dark:bg-[#070b14] text-slate-900 dark:text-slate-100 min-h-screen selection:bg-[var(--theme-primary)] selection:text-black font-['Plus_Jakarta_Sans'] transition-colors duration-300 relative">

        <!-- Header Partial -->
        @include('frontend.themes.laravel_developer.partials.header')

        <!-- =========================================================================
                                         1. HERO SECTION: ANIMATED SLIDER (ANIMATED PART BY PART VIA ANGULARJS)
                                         ========================================================================= -->
        <section id="heroSlider"
            class="relative pt-8 sm:pt-12 pb-16 sm:pb-24 overflow-hidden border-b border-slate-200 dark:border-white/5"
            ng-mouseenter="pauseSlider()" ng-mouseleave="resumeSlider()">

            <!-- Ambient Cyber Background Grid & Lighting -->
            <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none"
                style="background-image: radial-gradient(var(--theme-primary) 1px, transparent 1px); background-size: 32px 32px;">
            </div>
            <div
                class="absolute -top-32 left-1/4 w-[500px] h-[500px] bg-[var(--theme-primary)]/10 rounded-full blur-[160px] pointer-events-none -z-10">
            </div>
            <div
                class="absolute top-1/2 right-10 w-[450px] h-[450px] bg-blue-600/10 rounded-full blur-[160px] pointer-events-none -z-10">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

                <!-- Dynamic Slide Container from DB Sliders table with FIXED HEIGHT to prevent layout jumping -->
                <div class="hero-fixed-container w-full relative flex items-center">
                    @php
                        $laravelPillColors = ['text-[var(--theme-primary)]', 'text-cyan-400', 'text-blue-400', 'text-indigo-400', 'text-emerald-400', 'text-amber-400'];
                    @endphp
                    @forelse($heroSlides as $sIdx => $slide)
                        <div ng-show="currentSlide === {{ $sIdx }}" class="w-full h-full flex items-center slide-active">
                            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                                <!-- Left Column (7 cols): Staggered Animated Elements -->
                                <div class="lg:col-span-7 space-y-6">
                                    <!-- Part 1: Top Tag -->
                                    @if($slide->tag)
                                        <div
                                            class="anim-part-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-500/10 border border-[var(--theme-primary)]/30 text-[var(--theme-primary)] text-xs font-mono font-bold">
                                            <span class="w-2 h-2 rounded-full bg-[var(--theme-primary)] animate-ping"></span>
                                            <span>// {{ $slide->tag }}</span>
                                        </div>
                                    @endif

                                    <!-- Part 2 & 3: Headline with Dual Lines -->
                                    <h1
                                        class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 dark:text-white font-['Outfit'] uppercase leading-[1.08]">
                                        <span
                                            class="anim-part-2 block text-transparent bg-clip-text"
                                            style="background-image: linear-gradient(90deg, var(--theme-primary, #06b6d4), #3b82f6, #6366f1);">
                                            {{ $slide->title_line1 ?: ($settings['hero_title_line1'] ?? 'SCALABLE BACKENDS') }}
                                        </span>
                                        @if($slide->title_line2)
                                            <span class="anim-part-3 block text-slate-800 dark:text-slate-100">
                                                {{ $slide->title_line2 }}
                                            </span>
                                        @endif
                                        @if($slide->title_line3)
                                            <span class="anim-part-3 block text-slate-700 dark:text-slate-300 text-2xl sm:text-4xl mt-1">
                                                {{ $slide->title_line3 }}
                                            </span>
                                        @endif
                                    </h1>

                                    <!-- Part 4: Description -->
                                    @if($slide->description)
                                        <p class="anim-part-4 text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl">
                                            {{ $slide->description }}
                                        </p>
                                    @endif

                                    <!-- Part 5: Tech Pills & CTAs -->
                                    <div class="anim-part-5 space-y-6">
                                        @if(is_array($slide->tags_json) && count($slide->tags_json))
                                            <div class="flex flex-wrap items-center gap-2">
                                                @foreach($slide->tags_json as $tIdx => $tagItem)
                                                    <span
                                                        class="px-3 py-1 rounded-lg bg-slate-200 dark:bg-white/5 border border-slate-300 dark:border-white/10 text-xs font-mono {{ $laravelPillColors[$tIdx % count($laravelPillColors)] }} font-bold">{{ $tagItem }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-4">
                                            @if($slide->cta_text)
                                                <a href="{{ $slide->cta_url ?: '#contact' }}"
                                                    class="theme-action-btn px-6 py-3.5 rounded-full bg-[var(--theme-primary,#06b6d4)] text-[var(--theme-on-primary,#ffffff)] font-bold text-xs sm:text-sm uppercase tracking-wider shadow-lg active:scale-95 transition-all flex items-center gap-2">
                                                    <span>{{ $slide->cta_text }}</span>
                                                    <span>➔</span>
                                                </a>
                                            @endif
                                            @if($slide->cta2_text)
                                                @if(($slide->cta2_url ?? '') === '#palette')
                                                    <button type="button" onclick="togglePaletteMenu()"
                                                        class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full border-2 border-[var(--theme-primary)]/40 hover:border-[var(--theme-primary)] text-slate-800 dark:text-white font-bold text-xs sm:text-sm uppercase tracking-wider hover:bg-white/5 active:scale-95 transition-all cursor-pointer">
                                                        <span class="text-[var(--theme-primary)]">◐</span>
                                                        <span>{{ $slide->cta2_text }}</span>
                                                    </button>
                                                @else
                                                    <a href="{{ $slide->cta2_url ?: '#portfolio' }}"
                                                        class="theme-outline-btn px-6 py-3.5 rounded-full border-2 border-slate-300 dark:border-white/20 hover:border-[var(--theme-primary)] text-slate-800 dark:text-white font-bold text-xs sm:text-sm uppercase tracking-wider hover:bg-white/5 active:scale-95 transition-all">
                                                        <span>{{ $slide->cta2_text }}</span>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column (5 cols): Visual Terminal / Dashboard / Slide Image -->
                                <div class="lg:col-span-5 relative">
                                    @if($slide->image_url)
                                        <div
                                            class="anim-part-6 rounded-2xl border border-slate-300 dark:border-white/10 bg-slate-900 shadow-2xl overflow-hidden relative backdrop-blur-xl">
                                            <div class="flex items-center justify-between px-4 py-3 border-b border-white/10 text-[11px] text-slate-400 font-mono">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                                                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                                                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                                                    <span class="ml-2 font-bold text-slate-300">{{ $slide->subtitle ?: 'Showcase.blade.php' }}</span>
                                                </div>
                                                <span class="text-[10px] text-emerald-400 font-bold">● LIVE</span>
                                            </div>
                                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title_line1 }}"
                                                class="w-full h-72 sm:h-80 object-cover object-top">
                                        </div>
                                    @elseif($sIdx % 3 === 0)
                                        <!-- Live Code Terminal Simulator -->
                                        <div
                                            class="anim-part-6 rounded-2xl border border-slate-300 dark:border-white/10 bg-slate-900 shadow-2xl p-4 sm:p-5 font-mono text-xs text-slate-300 space-y-3 relative overflow-hidden backdrop-blur-xl">
                                            <div
                                                class="flex items-center justify-between pb-3 border-b border-white/10 text-[11px] text-slate-400">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                                                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                                                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                                                    <span class="ml-2 font-bold text-slate-300">{{ $slide->subtitle ?: 'OrderInvoiceService.php' }}</span>
                                                </div>
                                                <span
                                                    class="text-[10px] text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20 font-bold">●
                                                    200 OK — 24ms</span>
                                            </div>
                                            <pre class="text-[11px] sm:text-xs leading-relaxed overflow-x-auto text-slate-300"><span class="text-indigo-400">&lt;?php</span>
<span class="text-rose-400">namespace</span> App\Services\Devzet;

<span class="text-cyan-400">class</span> <span class="text-amber-300">OrderInvoiceEngine</span> {
    <span class="text-rose-400">public function</span> <span class="text-blue-400">generate</span>(Order $order): InvoicePdf {
        <span class="text-slate-500">// RBAC Authentication Verification</span>
        $user = auth()-&gt;user();
        abort_unless($user-&gt;can(<span class="text-emerald-300">'manage_invoices'</span>), <span class="text-amber-300">403</span>);

        <span class="text-slate-500">// Dynamic PDF Render &amp; Storage</span>
        $pdf = Pdf::loadView(<span class="text-emerald-300">'invoices.client'</span>, [
            <span class="text-cyan-300">'order'</span> =&gt; $order,
            <span class="text-cyan-300">'developer'</span> =&gt; <span class="text-emerald-300">'{{ $settings['name'] ?? 'Lead Architect' }}'</span>
        ]);

        DispatchInvoiceQueue::dispatch($pdf);
        <span class="text-rose-400">return</span> $pdf-&gt;stream();
    }
}</pre>
                                        </div>
                                    @elseif($sIdx % 3 === 1)
                                        <!-- Visual Dashboard Preview Card -->
                                        <div
                                            class="anim-part-6 rounded-2xl border border-emerald-500/30 bg-slate-900 p-6 shadow-2xl space-y-4 font-mono text-xs text-slate-300">
                                            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                                                <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider">{{ $slide->subtitle ?: 'Enterprise POS & ERP Node' }}</span>
                                                <span class="text-[10px] font-bold text-white bg-emerald-600 px-2.5 py-0.5 rounded-full">ACTIVE NODE</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-3 pt-1">
                                                <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                                    <div class="text-[10px] text-slate-400 uppercase">Orders Processed</div>
                                                    <div class="text-xl font-bold text-white mt-1">12,450+</div>
                                                    <div class="text-[9px] text-emerald-400">PDF Engine</div>
                                                </div>
                                                <div class="p-3 rounded-xl bg-white/5 border border-white/10">
                                                    <div class="text-[10px] text-slate-400 uppercase">ERP Modules</div>
                                                    <div class="text-xl font-bold text-white mt-1">3,200+</div>
                                                    <div class="text-[9px] text-cyan-400">Coordinator Pattern</div>
                                                </div>
                                            </div>
                                            <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-1.5">
                                                <div class="flex justify-between text-[11px]">
                                                    <span>System Uptime Reliability</span>
                                                    <span class="text-emerald-400 font-bold">99.98%</span>
                                                </div>
                                                <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                                                    <div class="h-full bg-gradient-to-r from-emerald-400 to-cyan-400 rounded-full" style="width: 99.98%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Interactive UI Component Deck -->
                                        <div
                                            class="anim-part-6 rounded-2xl border border-indigo-500/30 bg-slate-900 p-6 shadow-2xl space-y-4">
                                            <div class="flex items-center justify-between pb-3 border-b border-white/10">
                                                <span class="text-xs font-mono font-bold text-indigo-400 uppercase">{{ $slide->subtitle ?: 'Dynamic Component Deck' }}</span>
                                                <span class="text-[10px] font-mono text-purple-400">AngularJS Reactive</span>
                                            </div>
                                            <div class="space-y-3">
                                                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 flex items-center justify-between">
                                                    <div class="flex items-center gap-3">
                                                        <span class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold">⚡</span>
                                                        <div>
                                                            <div class="text-xs font-bold text-white">Instant Reactive Filter</div>
                                                            <div class="text-[10px] text-slate-400">Zero page refresh</div>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-mono text-emerald-400 font-bold">&lt; 15ms</span>
                                                </div>
                                                <div class="p-3.5 rounded-xl bg-white/5 border border-white/10 flex items-center justify-between">
                                                    <div class="flex items-center gap-3">
                                                        <span class="w-8 h-8 rounded-lg bg-pink-500/20 text-pink-400 flex items-center justify-center font-bold">🎨</span>
                                                        <div>
                                                            <div class="text-xs font-bold text-white">Dynamic Material Color System</div>
                                                            <div class="text-[10px] text-slate-400">CSS Custom Properties</div>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-mono text-indigo-400 font-bold">Live Synced</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @if($slide->badge_text || $sIdx === 0)
                                        <!-- Part 7: Floating Metric Badge -->
                                        <div
                                            class="anim-part-7 absolute bottom-3 left-3 sm:-bottom-4 sm:-left-4 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-2xl bg-white/95 dark:bg-[#0c1220]/95 border border-[var(--theme-primary)]/40 shadow-xl backdrop-blur-md flex items-center gap-2.5 sm:gap-3">
                                            <span
                                                class="w-8 h-8 rounded-xl bg-[var(--theme-primary)]/20 text-[var(--theme-primary)] flex items-center justify-center font-bold text-base">⬡</span>
                                            <div>
                                                <div
                                                    class="text-xs font-black font-['Outfit'] text-slate-900 dark:text-white uppercase">
                                                    {{ $slide->badge_text ?: '8+ YEARS EXPERIENCE' }}</div>
                                                <div class="text-[10px] font-mono text-emerald-400 font-bold">PROVEN PRODUCTION CODE</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>

                @if($heroSlides->count() > 1)
                    <!-- Slider Navigation Controls: Prev, Next, Dots & Progress Counter -->
                    <div
                        class="mt-8 pt-6 border-t border-slate-200 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">

                        <!-- Slide Indicators & Progress Timer -->
                        <div class="flex items-center gap-3">
                            @foreach($heroSlides as $sIdx => $slide)
                                <button type="button" ng-click="setSlide({{ $sIdx }})"
                                    class="w-10 h-2 rounded-full transition-all cursor-pointer"
                                    ng-class="currentSlide === {{ $sIdx }} ? 'bg-[var(--theme-primary)] w-14' : 'bg-slate-300 dark:bg-white/20'"
                                    aria-label="Go to slide {{ $sIdx + 1 }}"></button>
                            @endforeach
                            <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400 ml-2">
                                @{{ currentSlide + 1 }} / {{ $heroSlides->count() }}
                            </span>
                        </div>

                        <!-- Prev / Next Control Buttons -->
                        <div class="flex items-center gap-2">
                            <button type="button" ng-click="prevSlide()" title="Previous slide"
                                class="w-10 h-10 rounded-xl border border-slate-300 dark:border-white/10 hover:border-[var(--theme-primary)] bg-white dark:bg-white/5 hover:text-[var(--theme-primary)] flex items-center justify-center font-bold text-sm shadow-sm active:scale-95 transition-all cursor-pointer">
                                ←
                            </button>
                            <button type="button" ng-click="nextSlide()" title="Next slide"
                                class="w-10 h-10 rounded-xl border border-slate-300 dark:border-white/10 hover:border-[var(--theme-primary)] bg-white dark:bg-white/5 hover:text-[var(--theme-primary)] flex items-center justify-center font-bold text-sm shadow-sm active:scale-95 transition-all cursor-pointer">
                                ➔
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </section>

        <!-- =========================================================================
                                         2. QUICK METRIC STATS RIBBON
                                         ========================================================================= -->
        <section class="py-10 bg-slate-100 dark:bg-[#060a12] border-b border-slate-200 dark:border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div
                        class="p-4 rounded-2xl bg-white dark:bg-white/[0.02] border border-slate-200 dark:border-white/5 shadow-sm">
                        <div class="text-3xl sm:text-4xl font-black text-[var(--theme-primary)] font-['Outfit']"
                            data-counter-target="{{ $settings['experience_years'] ?? '8' }}"
                            data-counter-suffix="+">{{ $settings['experience_years'] ?? '8' }}+</div>
                        <div
                            class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mt-1">
                            Years Experience</div>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-white dark:bg-white/[0.02] border border-slate-200 dark:border-white/5 shadow-sm">
                        <div class="text-3xl sm:text-4xl font-black text-cyan-400 font-['Outfit']"
                            data-counter-target="{{ $settings['completed_projects'] ?? '45' }}"
                            data-counter-suffix="+">{{ $settings['completed_projects'] ?? '45' }}+</div>
                        <div
                            class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mt-1">
                            Production Projects</div>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-white dark:bg-white/[0.02] border border-slate-200 dark:border-white/5 shadow-sm">
                        <div class="text-3xl sm:text-4xl font-black text-emerald-400 font-['Outfit']"
                            data-counter-target="{{ $settings['satisfied_clients'] ?? '30' }}"
                            data-counter-suffix="+">{{ $settings['satisfied_clients'] ?? '30' }}+</div>
                        <div
                            class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mt-1">
                            Satisfied Clients</div>
                    </div>
                    <div
                        class="p-4 rounded-2xl bg-white dark:bg-white/[0.02] border border-slate-200 dark:border-white/5 shadow-sm">
                        <div class="text-3xl sm:text-4xl font-black text-amber-400 font-['Outfit']">Level-3</div>
                        <div
                            class="text-xs font-mono font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mt-1">
                            NSDA National Cert</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         3. ABOUT THE DEVELOPER (MD. ABDULLAH AL AHSAN - FROM PDF)
                                         ========================================================================= -->
        <section id="about" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                    <!-- Left Column (5 cols): Verified Profile Card & Personal Info -->
                    <div class="lg:col-span-5 space-y-6">
                        <div
                            class="rounded-3xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0a0f1d] p-6 sm:p-8 shadow-xl space-y-6">
                            <div class="flex items-center gap-4 pb-6 border-b border-slate-100 dark:border-white/10">
                                <div
                                    class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-[var(--theme-primary)] via-blue-600 to-indigo-700 text-white flex items-center justify-center font-bold text-2xl font-mono shadow-md">
                                    AA
                                </div>
                                <div>
                                    <h3
                                        class="text-lg font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                                        {{ $settings['profile_name'] ?? ($settings['site_name'] ?? 'Developer Profile') }}</h3>
                                    <p class="text-xs font-mono text-[var(--theme-primary)] font-bold">{{ strip_tags($settings['hero_tag'] ?? 'Full-Stack Developer') }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{!! $settings['profile_address'] ?? ($settings['about_address'] ?? ($settings['contact_location'] ?? '')) !!}</p>
                                </div>
                            </div>

                            <!-- Personal Information Table (Dynamic from Database Settings) -->
                            <div class="space-y-3 text-xs">
                                <h4
                                    class="font-mono font-bold uppercase tracking-wider text-[var(--theme-primary)] text-[11px]">
                                    {{ $settings['about_badge_text'] ?? 'Personal Profile' }}</h4>
                                <div class="grid grid-cols-2 gap-2 text-slate-600 dark:text-slate-400">
                                    @if(!empty($settings['about_father']))
                                        <div><span class="text-slate-400">Father's Name:</span></div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $settings['about_father'] }}</div>
                                    @endif

                                    @if(!empty($settings['profile_dob'] ?? $settings['about_dob']))
                                        <div><span class="text-slate-400">Date of Birth:</span></div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200 font-mono">{{ $settings['profile_dob'] ?? $settings['about_dob'] }}</div>
                                    @endif

                                    @if(!empty($settings['profile_language']))
                                        <div><span class="text-slate-400">Languages:</span></div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $settings['profile_language'] }}</div>
                                    @endif

                                    @if(!empty($settings['profile_freelance']))
                                        <div><span class="text-slate-400">Status:</span></div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $settings['profile_freelance'] }}</div>
                                    @endif

                                    @if(!empty($settings['about_blood_group']))
                                        <div><span class="text-slate-400">Blood Group:</span></div>
                                        <div class="font-semibold text-rose-500 font-bold font-mono">{{ $settings['about_blood_group'] }}</div>
                                    @endif

                                    <div><span class="text-slate-400">Mobile Phone:</span></div>
                                    <div class="font-semibold text-[var(--theme-primary)] font-mono">
                                        {{ $settings['profile_phone'] ?? ($settings['contact_phone'] ?? '') }}
                                    </div>

                                    <div><span class="text-slate-400">Email Address:</span></div>
                                    <div
                                        class="font-semibold text-slate-800 dark:text-slate-200 font-mono text-[11px] break-all">
                                        {{ $settings['profile_email'] ?? ($settings['contact_email'] ?? '') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Download CV Action -->
                            <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                                <a href="{{ route('cv.download') }}" download
                                    class="theme-action-btn group w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-on-primary,#000000)] font-bold text-xs uppercase tracking-wider active:scale-95 transition-all duration-300">
                                    <span>DOWNLOAD OFFICIAL RESUME (PDF)</span>
                                    <span class="transition-transform duration-300 group-hover:translate-y-0.5">↓</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (7 cols): Professional Biography & Core Strengths -->
                    <div class="lg:col-span-7 space-y-6">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                            <span>{{ $settings['about_tag'] ?? 'About The Developer' }}</span>
                        </div>

                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit'] leading-tight">
                            {{ $settings['about_narrative_title'] ?? 'CRAFTING RESILIENT ARCHITECTURES & BUSINESS ENGINES' }}
                        </h2>

                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ $settings['about_description'] ?? ($settings['about_narrative_description'] ?? '') }}
                        </p>

                        @if(!empty($settings['about_bio_extended']))
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                {{ $settings['about_bio_extended'] }}
                            </p>
                        @endif

                        <!-- Core Strengths from Resume -->
                        <div class="pt-4 space-y-3">
                            <h4
                                class="font-mono font-bold uppercase tracking-wider text-xs text-slate-900 dark:text-white">
                                Core Strengths &amp; Work Ethic</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div
                                    class="p-3.5 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-start gap-3">
                                    <span class="text-[var(--theme-primary)] text-base font-bold">✔</span>
                                    <div class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                                        <strong>Precision &amp; Accuracy:</strong> Strong attention to detail and accuracy
                                        in handling mission-critical and sensitive data.
                                    </div>
                                </div>
                                <div
                                    class="p-3.5 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-start gap-3">
                                    <span class="text-[var(--theme-primary)] text-base font-bold">✔</span>
                                    <div class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                                        <strong>High Pressure Agility:</strong> Proven ability to execute under pressure and
                                        deliver projects within tight production deadlines.
                                    </div>
                                </div>
                                <div
                                    class="p-3.5 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-start gap-3">
                                    <span class="text-[var(--theme-primary)] text-base font-bold">✔</span>
                                    <div class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                                        <strong>Fast Learner &amp; Adaptable:</strong> Rapidly master new frameworks,
                                        architectural patterns, and cloud infrastructures.
                                    </div>
                                </div>
                                <div
                                    class="p-3.5 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-start gap-3">
                                    <span class="text-[var(--theme-primary)] text-base font-bold">✔</span>
                                    <div class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                                        <strong>Team Player &amp; Communicator:</strong> Effective collaborator with
                                        transparent communication and training abilities.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 flex flex-wrap items-center gap-4">
                            <a href="#contact"
                                class="px-6 py-3 rounded-full bg-[var(--theme-primary)] text-slate-950 font-bold text-xs uppercase tracking-wider hover:opacity-90 active:scale-95 transition-all shadow-md">
                                Get In Touch
                            </a>
                            <a href="#resume"
                                class="px-6 py-3 rounded-full border border-slate-300 dark:border-white/20 hover:border-[var(--theme-primary)] text-slate-800 dark:text-white font-bold text-xs uppercase tracking-wider hover:bg-white/5 active:scale-95 transition-all">
                                View Career Timeline
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         4. ENGINEERED SERVICES & CAPABILITIES
                                         ========================================================================= -->
        <section id="services"
            class="py-20 bg-slate-100/70 dark:bg-[#060a12]/80 border-y border-slate-200 dark:border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                    <span
                        class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                        Services &amp; Capabilities
                    </span>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                        FULL-SPECTRUM <span class="text-[var(--theme-primary)]">DEVELOPMENT</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Delivering end-to-end web engineering, from database architecture and backend business logic to
                        reactive client-side interfaces.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($services as $service)
                        <div
                            class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 hover:border-[var(--theme-primary)]/50 shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-500/20 to-blue-600/20 text-[var(--theme-primary)] flex items-center justify-center text-2xl border border-cyan-500/30 group-hover:scale-110 transition-transform">
                                    ⬢
                                </div>
                                <span
                                    class="text-[10px] font-mono font-bold text-[var(--theme-primary)] uppercase tracking-wider block">
                                    {{ $service->category }}
                                </span>
                                <h3
                                    class="text-lg font-bold text-slate-900 dark:text-white font-['Outfit'] uppercase group-hover:text-[var(--theme-primary)] transition-colors">
                                    {{ $service->title }}
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                    {{ $service->description }}
                                </p>
                            </div>
                            <div
                                class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs font-mono font-bold text-slate-500 dark:text-slate-400">
                                <span>0{{ $loop->iteration }}</span>
                                <a href="#contact"
                                    class="hover:text-[var(--theme-primary)] flex items-center gap-1 transition-colors">
                                    <span>Inquire</span>
                                    <span>➔</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         5. REAL-WORLD PROJECTS & PORTFOLIO (WITH ANGULARJS CATEGORY FILTER)
                                         ========================================================================= -->
        <section id="portfolio" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <span
                            class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                            Production Portfolio
                        </span>
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit'] mt-2">
                            FEATURED <span class="text-[var(--theme-primary)]">PROJECTS</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 max-w-xl">
                            Real-world software built for companies, educational institutions, and e-commerce platforms.
                        </p>
                    </div>

                    <!-- AngularJS Filter Buttons -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" ng-click="setProjectFilter('all')"
                            class="px-4 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider transition-all cursor-pointer"
                            ng-class="selectedCategory === 'all' ? 'bg-[var(--theme-primary)] text-slate-950 shadow-md' : 'bg-slate-200 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:text-white'">
                            All
                        </button>
                        <button type="button" ng-click="setProjectFilter('ERP')"
                            class="px-4 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider transition-all cursor-pointer"
                            ng-class="selectedCategory === 'ERP' ? 'bg-[var(--theme-primary)] text-slate-950 shadow-md' : 'bg-slate-200 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:text-white'">
                            ERP &amp; POS
                        </button>
                        <button type="button" ng-click="setProjectFilter('Laravel')"
                            class="px-4 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider transition-all cursor-pointer"
                            ng-class="selectedCategory === 'Laravel' ? 'bg-[var(--theme-primary)] text-slate-950 shadow-md' : 'bg-slate-200 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:text-white'">
                            Laravel Backend
                        </button>
                        <button type="button" ng-click="setProjectFilter('Commerce')"
                            class="px-4 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider transition-all cursor-pointer"
                            ng-class="selectedCategory === 'Commerce' ? 'bg-[var(--theme-primary)] text-slate-950 shadow-md' : 'bg-slate-200 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:text-white'">
                            E-Commerce
                        </button>
                    </div>
                </div>

                <!-- Project Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        <div class="project-card group rounded-3xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0a0f1d] overflow-hidden shadow-lg hover:border-[var(--theme-primary)]/50 transition-all duration-300 flex flex-col justify-between"
                            data-category="{{ $project->category }}"
                            ng-show="isProjectVisible('{{ $project->category }}')">

                            <!-- Image Container -->
                            <div class="relative h-56 overflow-hidden bg-slate-900">
                                <img src="{{ $project->image_url }}" alt="{{ $project->title }}"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#0a0f1d] via-transparent to-transparent opacity-80">
                                </div>

                                <!-- Badges -->
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="px-3 py-1 rounded-full bg-slate-950/80 backdrop-blur-md border border-cyan-500/30 text-[10px] font-mono font-bold text-[var(--theme-primary)] uppercase">
                                        {{ $project->category }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 sm:p-7 space-y-3 flex-1 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="text-[11px] font-mono text-cyan-400 font-bold uppercase">
                                        {{ $project->subtitle }}
                                    </div>
                                    <h3
                                        class="text-base font-bold text-slate-900 dark:text-white font-['Outfit'] uppercase group-hover:text-[var(--theme-primary)] transition-colors">
                                        {{ $project->title }}
                                    </h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                        {{ $project->description }}
                                    </p>
                                </div>

                                <!-- Tags & Action -->
                                <div class="pt-4 border-t border-slate-100 dark:border-white/10 space-y-3">
                                    <div
                                        class="flex flex-wrap gap-1.5 text-[10px] font-mono text-slate-500 dark:text-slate-400">
                                        @foreach (explode(',', $project->tags ?? '') as $tag)
                                            @if (trim($tag))
                                                <span
                                                    class="px-2 py-0.5 rounded bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10">
                                                    #{{ trim($tag) }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                    <a href="{{ route('portfolio') }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-mono font-bold text-[var(--theme-primary)] hover:underline">
                                        <span>View Architecture Specs</span>
                                        <span>➔</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('portfolio') }}"
                        class="group inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full border-2 border-[var(--theme-primary,#00e5ff)] text-[var(--theme-primary,#00e5ff)] hover:bg-[var(--theme-primary,#00e5ff)] hover:text-[var(--theme-on-primary,#000000)] hover:shadow-xl hover:shadow-[var(--theme-primary,#00e5ff)]/30 font-bold text-xs uppercase tracking-wider transition-all duration-300">
                        <span>View All Portfolio Works</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">➔</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         6. TECHNICAL PROFICIENCIES & SKILLS MATRIX
                                         ========================================================================= -->
        <section id="skills"
            class="py-20 bg-slate-100/70 dark:bg-[#060a12]/80 border-y border-slate-200 dark:border-white/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                    <span
                        class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                        Core Technical Stack
                    </span>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                        SKILLS &amp; <span class="text-[var(--theme-primary)]">COMPETENCIES</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                        Comprehensive proficiencies in backend frameworks, relational databases, frontend styling, and
                        document automation.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($skills as $skill)
                        <div
                            class="p-6 rounded-2xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-slate-900 dark:text-white font-['Outfit'] uppercase">
                                    {{ $skill->name }}
                                </span>
                                <span class="text-xs font-mono font-bold text-[var(--theme-primary)]">
                                    {{ $skill->percentage }}%
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-cyan-400 to-blue-600 rounded-full transition-all duration-1000"
                                    style="width: {{ $skill->percentage }}%;"></div>
                            </div>
                            <span class="text-[10px] font-mono text-slate-500 uppercase tracking-wider block">
                                {{ $skill->category }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         7. WORK EXPERIENCE & EDUCATION TIMELINE (CHRONOLOGICAL FROM RESUME)
                                         ========================================================================= -->
        <section id="resume" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                    <span
                        class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                        Career Journey
                    </span>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                        WORK EXPERIENCE <span class="text-[var(--theme-primary)]">&amp; EDUCATION</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                        Chronological career history, institutional achievements, and professional certifications from 2010
                        to 2025.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

                    <!-- Work Experience Column -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-200 dark:border-white/10">
                            <span
                                class="w-8 h-8 rounded-xl bg-cyan-500/20 text-[var(--theme-primary)] flex items-center justify-center font-bold">💼</span>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">Work
                                Experience</h3>
                        </div>

                        <div class="space-y-6">
                            @foreach ($resumeExperience as $exp)
                                <div
                                    class="p-6 rounded-3xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 hover:border-cyan-500/40 transition-all space-y-3 shadow-md">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span
                                            class="px-3 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold">
                                            {{ $exp->period }}
                                        </span>
                                        <span class="text-xs font-mono text-slate-500">{{ $exp->grade }}</span>
                                    </div>
                                    <h4
                                        class="text-base font-bold text-slate-900 dark:text-white font-['Outfit'] uppercase">
                                        {{ $exp->title }}
                                    </h4>
                                    <div class="text-xs font-mono text-cyan-400 font-bold">
                                        {{ $exp->company }}
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                        {{ $exp->description }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Education & Certifications Column -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-200 dark:border-white/10">
                            <span
                                class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold">🎓</span>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                                Education &amp; Training</h3>
                        </div>

                        <div class="space-y-6">
                            @foreach ($resumeEducation as $edu)
                                <div
                                    class="p-6 rounded-3xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 hover:border-blue-500/40 transition-all space-y-3 shadow-md">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span
                                            class="px-3 py-1 rounded-full bg-blue-500/10 text-blue-400 font-mono text-xs font-bold">
                                            {{ $edu->period }}
                                        </span>
                                        <span
                                            class="text-xs font-mono text-emerald-400 font-bold">{{ $edu->grade }}</span>
                                    </div>
                                    <h4
                                        class="text-base font-bold text-slate-900 dark:text-white font-['Outfit'] uppercase">
                                        {{ $edu->title }}
                                    </h4>
                                    <div class="text-xs font-mono text-slate-400 font-bold">
                                        {{ $edu->institution }}
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                        {{ $edu->description }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         7. CLIENT TESTIMONIALS (AUTO SLIDER: 5s INTERVAL, 1 ITEM PER STEP)
                                         ========================================================================= -->
        <section id="testimonials"
            class="py-20 bg-slate-100/70 dark:bg-[#060a12]/80 border-t border-slate-200 dark:border-white/5 relative overflow-hidden"
            onmouseenter="pauseTestimonialsSlider()" onmouseleave="resumeTestimonialsSlider()">

            <!-- Ambient Cyber Background Glow -->
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[350px] bg-[var(--theme-primary)]/5 rounded-full blur-[140px] pointer-events-none">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

                <!-- Section Header: Title -->
                <div class="mb-12 text-center sm:text-left space-y-3">
                    <span
                        class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider inline-block">
                        // CLIENT REPUTATION
                    </span>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                        WHAT DIRECTORS &amp; <span class="text-[var(--theme-primary)]">COLLABORATORS SAY</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl">
                        Direct feedback from engineering leads, institutional directors, and enterprise clients who scaled
                        on my backend architectures.
                    </p>
                </div>

                <!-- Testimonials Slider Track Container (Clips overflow) -->
                <div id="testimonialsSliderContainer"
                    class="relative overflow-hidden py-2 -mx-3 select-none cursor-grab active:cursor-grabbing">
                    <div id="testimonialsTrack" class="flex transition-transform duration-500 ease-out"
                        style="transform: translateX(0%);">

                        @php
                            $uniqueCount = count($testimonials);
                            // Repeat loop so there are always enough cards to slide continuously
                            $repeatPasses = $uniqueCount < 4 ? 3 : 2;
                        @endphp

                        @for ($pass = 0; $pass < $repeatPasses; $pass++)
                            @foreach ($testimonials as $idx => $t)
                                <div class="testimonial-slide-item w-full md:w-1/2 lg:w-1/3 flex-shrink-0 px-3 box-border"
                                    data-index="{{ $idx }}">
                                    <div
                                        class="h-full p-6 sm:p-8 rounded-3xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 shadow-sm hover:border-[var(--theme-primary)]/50 hover:shadow-xl dark:hover:shadow-cyan-500/5 transition-all duration-300 flex flex-col justify-between group">
                                        <div class="space-y-4">
                                            <!-- Star Rating -->
                                            <div class="flex items-center gap-1 text-[var(--theme-primary)] text-sm">
                                                @for ($i = 0; $i < ($t->rating ?? 5); $i++)
                                                    <span>★</span>
                                                @endfor
                                            </div>

                                            <!-- Quote Content -->
                                            <p
                                                class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                                                "{{ strip_tags($t->content) }}"
                                            </p>
                                        </div>

                                        <!-- Client Identity -->
                                        <div
                                            class="pt-6 mt-6 border-t border-slate-100 dark:border-white/10 flex items-center gap-3.5">
                                            <img src="{{ !empty($t->avatar) ? (str_starts_with($t->avatar, 'http') ? $t->avatar : asset($t->avatar)) : 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80' }}"
                                                alt="{{ $t->client_name }}"
                                                class="w-11 h-11 rounded-full object-cover border border-cyan-500/30 flex-shrink-0">
                                            <div class="min-w-0">
                                                <h4
                                                    class="font-bold text-sm text-slate-900 dark:text-white font-['Outfit'] truncate">
                                                    {{ $t->client_name }}
                                                </h4>
                                                <p class="text-[11px] font-mono text-[var(--theme-primary)] truncate">
                                                    {{ $t->client_role }} @if (!empty($t->company))
                                                        • <span class="text-slate-400">{{ $t->company }}</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor

                    </div>
                </div>

                <!-- Bottom Pagination Dots & Auto-Slide Progress Bar -->
                <div class="mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Dots Pagination -->
                    <div id="testimonialDots" class="flex items-center gap-2">
                        @foreach ($testimonials as $idx => $t)
                            <button type="button" onclick="goToTestimonialSlide({{ $idx }})"
                                class="testimonial-dot-btn h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-8 bg-[var(--theme-primary)]' : 'w-2.5 bg-slate-300 dark:bg-white/20 hover:bg-slate-400' }}"
                                data-dot="{{ $idx }}" aria-label="Go to testimonial {{ $idx + 1 }}">
                            </button>
                        @endforeach
                    </div>

                    <!-- 5-Second Timer Progress Bar -->
                    <div class="flex items-center gap-3">
                        <div class="text-[10px] font-mono text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Next slide in 5s
                        </div>
                        <div class="w-24 sm:w-32 h-1.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                            <div id="testimonialProgressBar"
                                class="h-full bg-[var(--theme-primary)] rounded-full testimonial-progress-active"></div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Testimonials Slider Controller Script -->
        <script>
            (function() {
                const totalUnique = {{ count($testimonials) }};
                if (totalUnique === 0) return;

                let currentIndex = 0;
                let isTransitioning = false;
                let autoSlideTimer = null;
                let isHovered = false;

                function getVisibleCount() {
                    if (window.innerWidth >= 1024) return 3;
                    if (window.innerWidth >= 768) return 2;
                    return 1;
                }

                function updateSliderPosition(animate = true) {
                    const track = document.getElementById('testimonialsTrack');
                    if (!track) return;

                    const visibleCount = getVisibleCount();
                    const stepPercent = 100 / visibleCount;

                    if (animate) {
                        track.style.transition = 'transform 0.5s cubic-bezier(0.2, 1, 0.3, 1)';
                    } else {
                        track.style.transition = 'none';
                    }

                    track.style.transform = 'translateX(-' + (currentIndex * stepPercent) + '%)';
                    updateDots(currentIndex % totalUnique);
                    resetProgressBar();
                }

                function updateDots(activeIdx) {
                    const dots = document.querySelectorAll('.testimonial-dot-btn');
                    dots.forEach((dot, i) => {
                        if (i === activeIdx) {
                            dot.classList.remove('w-2.5', 'bg-slate-300', 'dark:bg-white/20');
                            dot.classList.add('w-8', 'bg-[var(--theme-primary)]');
                        } else {
                            dot.classList.remove('w-8', 'bg-[var(--theme-primary)]');
                            dot.classList.add('w-2.5', 'bg-slate-300', 'dark:bg-white/20');
                        }
                    });
                }

                function resetProgressBar() {
                    const bar = document.getElementById('testimonialProgressBar');
                    if (!bar) return;
                    bar.classList.remove('testimonial-progress-active');
                    void bar.offsetWidth; // Force CSS reflow
                    if (!isHovered) {
                        bar.classList.add('testimonial-progress-active');
                    }
                }

                window.nextTestimonialSlide = function() {
                    if (isTransitioning) return;
                    isTransitioning = true;
                    currentIndex++;
                    updateSliderPosition(true);

                    // When we have reached the end of the first loop, silently reset to index 0 after transition
                    if (currentIndex >= totalUnique) {
                        setTimeout(() => {
                            currentIndex = 0;
                            updateSliderPosition(false);
                            isTransitioning = false;
                        }, 520);
                    } else {
                        setTimeout(() => {
                            isTransitioning = false;
                        }, 520);
                    }
                };

                window.prevTestimonialSlide = function() {
                    if (isTransitioning) return;
                    isTransitioning = true;

                    if (currentIndex === 0) {
                        currentIndex = totalUnique;
                        updateSliderPosition(false);
                        const track = document.getElementById('testimonialsTrack');
                        if (track) void track.offsetWidth;
                        setTimeout(() => {
                            currentIndex = totalUnique - 1;
                            updateSliderPosition(true);
                            setTimeout(() => {
                                isTransitioning = false;
                            }, 520);
                        }, 20);
                    } else {
                        currentIndex--;
                        updateSliderPosition(true);
                        setTimeout(() => {
                            isTransitioning = false;
                        }, 520);
                    }
                };

                window.goToTestimonialSlide = function(idx) {
                    if (isTransitioning) return;
                    currentIndex = idx % totalUnique;
                    updateSliderPosition(true);
                };

                function startAutoSlide() {
                    if (autoSlideTimer) clearInterval(autoSlideTimer);
                    autoSlideTimer = setInterval(() => {
                        if (!isHovered) {
                            window.nextTestimonialSlide();
                        }
                    }, 3000);
                }

                window.pauseTestimonialsSlider = function() {
                    isHovered = true;
                    const bar = document.getElementById('testimonialProgressBar');
                    if (bar) bar.style.animationPlayState = 'paused';
                };

                window.resumeTestimonialsSlider = function() {
                    isHovered = false;
                    const bar = document.getElementById('testimonialProgressBar');
                    if (bar) bar.style.animationPlayState = 'running';
                };

                // Window resize handler: recalculate slide width
                window.addEventListener('resize', () => {
                    updateSliderPosition(false);
                });

                // Mouse Drag & Touch Drag to Slide support
                let isDragging = false;
                let startX = 0;
                let currentX = 0;
                let hasMoved = false;

                const container = document.getElementById('testimonialsSliderContainer');
                const track = document.getElementById('testimonialsTrack');

                function getCurrentOffsetPercent() {
                    const visibleCount = getVisibleCount();
                    return -(currentIndex * (100 / visibleCount));
                }

                if (container && track) {
                    // Prevent native image dragging
                    container.addEventListener('dragstart', (e) => e.preventDefault());

                    // Mouse down
                    container.addEventListener('mousedown', (e) => {
                        if (e.button !== 0 || isTransitioning) return;
                        isDragging = true;
                        hasMoved = false;
                        startX = e.clientX;
                        currentX = e.clientX;
                        container.classList.add('cursor-grabbing');
                        container.classList.remove('cursor-grab');
                        pauseTestimonialsSlider();
                    });

                    // Mouse move
                    window.addEventListener('mousemove', (e) => {
                        if (!isDragging) return;
                        currentX = e.clientX;
                        const diffX = currentX - startX;
                        if (Math.abs(diffX) > 6) {
                            hasMoved = true;
                        }
                        const basePercent = getCurrentOffsetPercent();
                        track.style.transition = 'none';
                        track.style.transform = `translateX(calc(${basePercent}% + ${diffX}px))`;
                    });

                    function handleDragFinish() {
                        if (!isDragging) return;
                        isDragging = false;
                        container.classList.remove('cursor-grabbing');
                        container.classList.add('cursor-grab');
                        const diffX = startX - currentX;

                        if (hasMoved && Math.abs(diffX) > 40) {
                            if (diffX > 0) {
                                window.nextTestimonialSlide();
                            } else {
                                window.prevTestimonialSlide();
                            }
                        } else {
                            updateSliderPosition(true);
                        }
                        resumeTestimonialsSlider();
                    }

                    window.addEventListener('mouseup', handleDragFinish);

                    // Touch support
                    container.addEventListener('touchstart', (e) => {
                        if (isTransitioning) return;
                        isDragging = true;
                        hasMoved = false;
                        startX = e.touches[0].clientX;
                        currentX = e.touches[0].clientX;
                        pauseTestimonialsSlider();
                    }, {
                        passive: true
                    });

                    container.addEventListener('touchmove', (e) => {
                        if (!isDragging) return;
                        currentX = e.touches[0].clientX;
                        const diffX = currentX - startX;
                        if (Math.abs(diffX) > 6) {
                            hasMoved = true;
                        }
                        const basePercent = getCurrentOffsetPercent();
                        track.style.transition = 'none';
                        track.style.transform = `translateX(calc(${basePercent}% + ${diffX}px))`;
                    }, {
                        passive: true
                    });

                    container.addEventListener('touchend', handleDragFinish, {
                        passive: true
                    });

                    // Suppress click on card content if drag occurred
                    container.addEventListener('click', (e) => {
                        if (hasMoved) {
                            e.preventDefault();
                            e.stopPropagation();
                            hasMoved = false;
                        }
                    }, true);
                }

                // Start slider on load
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', () => {
                        updateSliderPosition(false);
                        startAutoSlide();
                    });
                } else {
                    updateSliderPosition(false);
                    startAutoSlide();
                }
            })();
        </script>

        <!-- =========================================================================
                                         8. TECHNICAL ARTICLES & BLOG (INSIGHTS ON SOFTWARE ARCHITECTURE)
                                         ========================================================================= -->
        <section id="blog" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-14">
                    <div class="space-y-2 text-center sm:text-left">
                        <span
                            class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider inline-block">
                            // TECHNICAL DISPATCHES
                        </span>
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                            LATEST <span class="text-[var(--theme-primary)]">ENGINEERING ARTICLES</span>
                        </h2>
                    </div>
                    <a href="{{ route('blog') }}"
                        class="px-5 py-2.5 rounded-full border border-slate-200 dark:border-white/10 hover:border-[var(--theme-primary)] text-xs font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-white hover:text-[var(--theme-primary)] transition-all flex items-center gap-2">
                        <span>VIEW ALL ARTICLES</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($blogPosts->take(4) as $post)
                        <article
                            class="p-5 rounded-3xl bg-white dark:bg-[#0a0f1d] border border-slate-200 dark:border-white/10 shadow-sm hover:border-[var(--theme-primary)]/50 hover:shadow-xl dark:hover:shadow-cyan-500/5 transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-slate-900 mb-4 relative">
                                    <img src="{{ !empty($post->image) ? (str_starts_with($post->image, 'http') ? $post->image : asset($post->image)) : 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80' }}"
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span
                                        class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[9px] font-mono font-bold bg-slate-950/80 backdrop-blur-md text-[var(--theme-primary)] border border-cyan-500/30">
                                        {{ $post->category }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 text-[10px] font-mono text-slate-400 mb-2">
                                    <span>{{ $post->date }}</span>
                                    <span>•</span>
                                    <span>{{ $post->read_time }}</span>
                                </div>

                                <h3
                                    class="text-base font-bold font-['Outfit'] text-slate-900 dark:text-white group-hover:text-[var(--theme-primary)] transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('blog.detail', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>

                            <div
                                class="pt-4 mt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs font-mono">
                                <div class="flex items-center gap-2 min-w-0">
                                    @if (!empty($post->author_avatar))
                                        <img src="{{ str_starts_with($post->author_avatar, 'http') ? $post->author_avatar : asset($post->author_avatar) }}"
                                            alt="{{ $post->author }}"
                                            class="w-5 h-5 rounded-full object-cover border border-cyan-500/30 shrink-0">
                                    @endif
                                    <span class="text-slate-400 text-[11px] truncate">{{ $post->author }}</span>
                                </div>
                                <a href="{{ route('blog.detail', $post->slug) }}"
                                    class="text-[var(--theme-primary)] font-bold hover:underline shrink-0">
                                    Read →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         8.5. ARCHITECTURE & SYSTEM GALLERY (PHOTO SHOWCASE WITH LIGHTBOX3)
                                         ========================================================================= -->
        <section id="gallery"
            class="py-20 border-b border-slate-200 dark:border-white/5 relative overflow-hidden bg-slate-50/50 dark:bg-[#070b14]/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                    <div>
                        <span
                            class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider inline-block mb-3">
                            &lt;visual:gallery&gt; // PHOTO &amp; SYSTEM SHOWCASE
                        </span>
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                            SYSTEM &amp; WORKSPACE <span class="text-[var(--theme-primary)]">GALLERY</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2 max-w-xl">
                            Visual documentation of high-concurrency database schemas, queue worker dashboards, workstation
                            rigs, and certifications.
                        </p>
                    </div>

                    <a href="{{ route('gallery') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-cyan-500/30 bg-cyan-500/10 hover:bg-cyan-500/20 text-[var(--theme-primary)] font-mono font-bold text-xs uppercase tracking-wider transition-all self-start md:self-auto group">
                        <span>View All Photos</span>
                        <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </a>
                </div>

                <!-- Photos Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($recentGalleries->take(8) as $item)
                        <a href="{{ $item->image_url }}"
                            class="gallery-item-card rounded-2xl bg-white dark:bg-[#0b101e] border border-slate-200 dark:border-white/10 overflow-hidden shadow-md hover:border-cyan-500/50 hover:shadow-cyan-500/10 transition-all duration-300 group cursor-pointer flex flex-col justify-between"
                            data-lightbox="home-gallery" data-title="{{ $item->title }}"
                            data-alt="{{ $item->title }}">

                            <div>
                                <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                        onerror="this.closest('.gallery-item-card')?.remove();">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-90 transition-opacity">
                                    </div>

                                    <div class="absolute top-2.5 left-2.5 z-10">
                                        <span
                                            class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-black/75 text-cyan-300 border border-cyan-500/30 backdrop-blur">
                                            {{ $item->category }}
                                        </span>
                                    </div>

                                    <!-- Lightbox3 Quick-View Hover Badge -->
                                    <div
                                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                        <span
                                            class="px-3 py-1.5 rounded-full bg-cyan-400 text-black text-xs font-bold font-mono tracking-wider uppercase shadow-lg shadow-cyan-500/30 flex items-center gap-1.5 transition-opacity duration-300">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <line x1="21" y1="21" x2="16.65" y2="16.65">
                                                </line>
                                                <line x1="11" y1="8" x2="11" y2="14">
                                                </line>
                                                <line x1="8" y1="11" x2="14" y2="11">
                                                </line>
                                            </svg>
                                            <span>Lightbox3</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="p-4 space-y-1">
                                    <h3
                                        class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-[var(--theme-primary)] transition-colors line-clamp-2">
                                        {{ $item->title }}
                                    </h3>
                                </div>
                            </div>

                            <div
                                class="px-4 pb-3 pt-0 flex items-center justify-between text-[10px] font-mono text-slate-400 border-t border-slate-100 dark:border-white/5 pt-2 mt-1">
                                <span class="text-[var(--theme-primary)]">#{{ $item->sort_order }}</span>
                                <span class="group-hover:text-[var(--theme-primary)] transition-colors">View Photo
                                    &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         9. FREQUENTLY ASKED QUESTIONS (ACCORDION POWERED BY ANGULARJS)
                                         ========================================================================= -->
        <section id="faqs"
            class="py-20 bg-slate-100/70 dark:bg-[#060a12]/80 border-y border-slate-200 dark:border-white/5">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center space-y-3 mb-14">
                    <span
                        class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                        Common Questions
                    </span>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                        FREQUENTLY ASKED <span class="text-[var(--theme-primary)]">QUESTIONS</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                        Straightforward answers about development process, architecture standards, delivery, and support.
                    </p>
                </div>

                <div class="space-y-4" ng-init="activeFaq = 0">
                    @foreach ($faqs as $faq)
                        <div
                            class="rounded-2xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0a0f1d] overflow-hidden shadow-sm transition-all">
                            <button type="button"
                                ng-click="activeFaq = (activeFaq === {{ $loop->index }} ? -1 : {{ $loop->index }})"
                                class="w-full p-5 sm:p-6 text-left flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 dark:text-white font-['Outfit'] uppercase hover:text-[var(--theme-primary)] transition-colors cursor-pointer">
                                <span>{{ $faq->question }}</span>
                                <span class="text-lg font-mono text-[var(--theme-primary)]"
                                    ng-bind="activeFaq === {{ $loop->index }} ? '−' : '+'">+</span>
                            </button>
                            <div ng-show="activeFaq === {{ $loop->index }}"
                                class="px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed border-t border-slate-100 dark:border-white/5 pt-4">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- =========================================================================
                                         9. DIRECT CONTACT & INQUIRY FORM (CONNECTED TO BACKEND)
                                         ========================================================================= -->
        <section id="contact" class="py-20 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                    <!-- Contact Information Details -->
                    <div class="lg:col-span-5 space-y-6">
                        <span
                            class="px-3.5 py-1 rounded-full bg-cyan-500/10 text-[var(--theme-primary)] font-mono text-xs font-bold uppercase tracking-wider">
                            Get In Touch
                        </span>
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white uppercase font-['Outfit'] leading-tight">
                            LET'S DISCUSS YOUR <span class="text-[var(--theme-primary)]">NEXT SYSTEM</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Have an upcoming enterprise Laravel project, custom ERP system, or need technical leadership?
                            Send an inquiry and I will review and reply within 24 hours.
                        </p>

                        <div class="space-y-4 pt-4">
                            <div
                                class="p-4 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-center gap-4">
                                <span
                                    class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-[var(--theme-primary)] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-[var(--theme-primary)]" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-[10px] font-mono text-slate-400 uppercase">Email Directly</div>
                                    <a href="mailto:{{ $settings['contact_email'] ?? 'abdullahalahsan@hotmail.com' }}"
                                        class="text-xs font-mono font-bold text-slate-900 dark:text-white hover:text-[var(--theme-primary)]">
                                        {{ $settings['contact_email'] ?? 'abdullahalahsan@hotmail.com' }}
                                    </a>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-center gap-4">
                                <span
                                    class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-[var(--theme-primary)] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-[var(--theme-primary)]" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-[10px] font-mono text-slate-400 uppercase">Direct Mobile &amp;
                                        WhatsApp</div>
                                    <a href="tel:{{ $settings['contact_phone'] ?? '+8801718926673' }}"
                                        class="text-xs font-mono font-bold text-slate-900 dark:text-white hover:text-[var(--theme-primary)]">
                                        {{ $settings['contact_phone'] ?? '+8801718926673' }}
                                    </a>
                                </div>
                            </div>

                            <div
                                class="p-4 rounded-2xl bg-white dark:bg-white/[0.03] border border-slate-200 dark:border-white/10 flex items-center gap-4">
                                <span
                                    class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 text-[var(--theme-primary)] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-[var(--theme-primary)]" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-[10px] font-mono text-slate-400 uppercase">Present &amp; Permanent
                                        Address</div>
                                    <div class="text-xs font-medium text-slate-900 dark:text-white">
                                        {!! $settings['contact_location'] ?? 'Sherpur Town,<br>Bangladesh' !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Message Form -->
                    <div class="lg:col-span-7">
                        <div
                            class="p-8 sm:p-10 rounded-3xl border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0a0f1d] shadow-xl space-y-6">
                            <div class="space-y-1">
                                <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase font-['Outfit']">
                                    Send A Project Message</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Fill in your specifications and
                                    requirements below.</p>
                            </div>

                            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label
                                            class="text-[11px] font-mono uppercase text-slate-600 dark:text-slate-400">Your
                                            Full Name *</label>
                                        <input type="text" name="name" required placeholder="e.g. John Doe"
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:border-[var(--theme-primary)] transition-all">
                                    </div>
                                    <div class="space-y-1">
                                        <label
                                            class="text-[11px] font-mono uppercase text-slate-600 dark:text-slate-400">Email
                                            Address *</label>
                                        <input type="email" name="email" required placeholder="john@company.com"
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:border-[var(--theme-primary)] transition-all">
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <label
                                        class="text-[11px] font-mono uppercase text-slate-600 dark:text-slate-400">Subject
                                        / Project Category *</label>
                                    <input type="text" name="subject" required
                                        placeholder="e.g. Enterprise ERP / Custom Laravel Backend"
                                        class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:border-[var(--theme-primary)] transition-all">
                                </div>

                                <div class="space-y-1">
                                    <label
                                        class="text-[11px] font-mono uppercase text-slate-600 dark:text-slate-400">Project
                                        Requirements &amp; Details *</label>
                                    <textarea name="message" rows="5" required
                                        placeholder="Tell me about your timeline, scope, existing infrastructure..."
                                        class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 text-xs sm:text-sm text-slate-900 dark:text-white focus:outline-none focus:border-[var(--theme-primary)] transition-all resize-none"></textarea>
                                </div>

                                <button type="submit"
                                    class="theme-action-btn group w-full py-4 rounded-xl bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-on-primary,#000000)] font-bold text-xs uppercase tracking-wider active:scale-95 transition-all duration-300 cursor-pointer inline-flex items-center justify-center gap-2">
                                    <span>SEND MESSAGE DIRECTLY</span>
                                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Footer Partial -->
        @include('frontend.themes.laravel_developer.partials.footer')

    </div>

    <!-- AngularJS Controller Definition -->
    <script>
        var app = angular.module('laravelPortfolioApp', []);

        app.controller('LaravelPortfolioController', function($scope, $interval) {
            $scope.currentSlide = 0;
            $scope.totalSlides = {{ max(1, $heroSlides->count()) }};
            $scope.selectedCategory = 'all';
            var autoSlideTimer = null;

            // Slide navigation
            $scope.nextSlide = function() {
                $scope.currentSlide = ($scope.currentSlide + 1) % $scope.totalSlides;
            };

            $scope.prevSlide = function() {
                $scope.currentSlide = ($scope.currentSlide - 1 + $scope.totalSlides) % $scope.totalSlides;
            };

            $scope.setSlide = function(idx) {
                $scope.currentSlide = idx;
            };

            // Autoplay timer
            function startAutoSlider() {
                autoSlideTimer = $interval(function() {
                    $scope.nextSlide();
                }, 3000);
            }

            $scope.pauseSlider = function() {
                if (autoSlideTimer) {
                    $interval.cancel(autoSlideTimer);
                }
            };

            $scope.resumeSlider = function() {
                startAutoSlider();
            };

            startAutoSlider();

            // Project filter logic
            $scope.setProjectFilter = function(category) {
                $scope.selectedCategory = category;
            };

            $scope.isProjectVisible = function(projectCategory) {
                if ($scope.selectedCategory === 'all') return true;
                return (projectCategory || '').toLowerCase().indexOf($scope.selectedCategory.toLowerCase()) !==
                    -1;
            };

            // Keyboard arrow listener for slider
            window.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowRight') {
                    $scope.$apply(function() {
                        $scope.nextSlide();
                    });
                } else if (e.key === 'ArrowLeft') {
                    $scope.$apply(function() {
                        $scope.prevSlide();
                    });
                }
            });
        });
    </script>
@endsection
