<!-- =========================================================================
     LARAVEL DEVELOPER HEADER — Cyber Command Architecture + Slide Drawer
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $larEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'abdullahalahsan@hotmail.com');
    $larPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+8801718926673');
    $larRoleTag = strip_tags($settings['hero_tag'] ?? 'FULL-STACK LARAVEL ARCHITECT');
    $larCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Top Cyber Command Status Bar (Desktop) -->
<div class="bg-slate-900/95 dark:bg-[#060a12]/95 border-b border-white/10 text-xs text-slate-300 dark:text-slate-400 hidden lg:block font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <a href="mailto:{{ $larEmail }}" class="flex items-center gap-2 hover:text-[var(--theme-primary,#00e5ff)] transition-colors group">
                <span class="w-5 h-5 rounded-md bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)] flex items-center justify-center text-[11px] font-mono">@</span>
                <span class="font-mono text-[11px]">{{ $larEmail }}</span>
            </a>
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $larPhone) }}" class="flex items-center gap-2 hover:text-[var(--theme-primary,#00e5ff)] transition-colors">
                <span class="font-mono text-[11px]">{{ $larPhone }}</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)] border border-[var(--theme-primary,#00e5ff)]/25 text-[10px] font-mono">
                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--theme-primary, #00e5ff);"></span>
                <span>{{ $settings['about_badge_text'] ?? 'Available for Enterprise Contracts' }}</span>
            </span>
        </div>

        <div class="flex items-center gap-3 text-xs">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" title="Open Admin Panel"
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-[var(--theme-primary,#00e5ff)]/30 bg-[var(--theme-primary,#00e5ff)]/10 hover:bg-[var(--theme-primary,#00e5ff)]/20 text-[var(--theme-primary,#00e5ff)] text-[11px] font-mono font-bold transition-all whitespace-nowrap">
                        <span>ADMIN PANEL</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download
                class="theme-action-btn inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full font-bold text-[10px] tracking-wider uppercase whitespace-nowrap">
                <span>{{ $larCvText }}</span>
                <span>&#8595;</span>
            </a>
        </div>
    </div>
</div>

<!-- Main Cyber Command Navigation Header -->
<header id="mainHeader" class="sticky top-0 z-40 w-full transition-all duration-300 py-3 bg-white/95 dark:bg-[#070b14]/95 backdrop-blur-xl border-b border-slate-200 dark:border-white/10 shadow-sm dark:shadow-2xl font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">

            <!-- Hexagon </> Emblem + Dynamic Brand Wordmark -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                <div class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-on-primary,#000000)] flex items-center justify-center font-black text-sm sm:text-base shadow-lg shadow-[var(--theme-primary-glow,rgba(0,229,255,0.25))] group-hover:scale-105 group-hover:rotate-3 transition-transform shrink-0">
                    <span class="font-mono tracking-tight">&lt;/&gt;</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-black text-base sm:text-xl tracking-tight text-slate-900 dark:text-white font-['Outfit'] uppercase leading-none truncate">
                        @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                            <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-7 max-w-[160px] object-contain">
                        @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                            {{ $settings['logo_word_one'] ?? '' }}<span class="ml-1" style="color: var(--theme-primary, #00e5ff)">.{{ strtoupper($settings['logo_word_two'] ?? 'DEV') }}</span>
                        @else
                            {{ $settings['site_logo_text'] ?? 'MD. ABDULLAH' }}<span style="color: var(--theme-primary, #00e5ff)">.DEV</span>
                        @endif
                    </span>
                    <span class="text-[9px] sm:text-[10px] font-mono tracking-wider sm:tracking-widest uppercase mt-0.5 font-bold truncate" style="color: var(--theme-primary, #00e5ff);">
                        {{ $larRoleTag }}
                    </span>
                </div>
            </a>

            <!-- Desktop Cyber Tab Nav -->
            <nav class="hidden md:flex items-center gap-5 lg:gap-7 text-xs font-bold tracking-wider uppercase font-['Outfit']">
                @php
                    $larLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Portfolio', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQs', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($larLinks as $item)
                    <a href="{{ $item['url'] }}"
                        class="{{ $item['active'] ? 'nav-link-active text-[var(--theme-primary,#00e5ff)]' : 'text-slate-600 dark:text-slate-300 hover:text-[var(--theme-primary,#00e5ff)]' }} transition-colors relative py-1">
                        {{ $item['label'] }}
                        @if($item['active'])
                            <span class="absolute bottom-0 left-0 w-full h-0.5 rounded-full" style="background-color: var(--theme-primary, #00e5ff);"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- Mobile Drawer Trigger -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <button type="button" onclick="toggleMobileDrawer()"
                    class="md:hidden p-2 rounded-xl border border-slate-200 dark:border-white/10 text-slate-800 dark:text-white hover:text-[var(--theme-primary,#00e5ff)] focus:outline-none cursor-pointer">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Slide Mobile Navigation Drawer -->
<div id="mobileDrawer" onclick="if (event.target === this) toggleMobileDrawer()" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md md:hidden transition-all duration-300">
    <div class="fixed inset-y-0 right-0 max-w-xs w-full bg-white dark:bg-[#0a0f1d] border-l border-slate-200 dark:border-white/10 p-6 flex flex-col justify-between shadow-2xl overflow-y-auto">
        <div class="space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-white/10">
                <span class="font-extrabold text-base text-slate-900 dark:text-white font-['Outfit'] uppercase">
                    {{ $settings['site_logo_text'] ?? 'PORTFOLIO' }}<span style="color: var(--theme-primary, #00e5ff)">.DEV</span>
                </span>
                <button type="button" onclick="toggleMobileDrawer()" class="p-1 rounded-lg text-slate-400 hover:text-rose-400 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="pb-3 border-b border-slate-100 dark:border-white/10 flex flex-wrap items-center gap-2">
                <a href="{{ route('contact') }}" onclick="toggleMobileDrawer()" class="theme-action-btn flex-1 text-center px-3 py-2.5 rounded-xl font-bold text-[11px] uppercase tracking-wider">Hire Me &rarr;</a>
                <a href="{{ route('cv.download') }}" download class="flex-1 text-center px-3 py-2.5 rounded-xl border border-[var(--theme-primary,#00e5ff)]/40 text-[var(--theme-primary,#00e5ff)] font-bold text-[11px] uppercase tracking-wider">{{ $larCvText }} &#8595;</a>
            </div>
            <nav class="flex flex-col space-y-2 font-['Outfit'] text-sm font-bold uppercase tracking-wider">
                <a href="{{ route('home') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">Home</a>
                <a href="{{ route('about') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">About</a>
                <a href="{{ route('portfolio') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">Portfolio</a>
                <a href="{{ route('gallery') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">Gallery</a>
                <a href="{{ route('blog') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">Blog</a>
                <a href="{{ route('faq') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">FAQs</a>
                <a href="{{ route('contact') }}" onclick="toggleMobileDrawer()" class="py-2 px-3 rounded-xl {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)]' : 'text-slate-700 dark:text-slate-300' }}">Contact</a>
            </nav>
        </div>
        @auth
            @if(auth()->user()->isAdmin())
                <div class="pt-4 border-t border-slate-100 dark:border-white/10 text-xs">
                    <a href="{{ route('admin.dashboard') }}" class="block text-center py-2 rounded-xl border border-[var(--theme-primary,#00e5ff)]/30 bg-[var(--theme-primary,#00e5ff)]/10 text-[var(--theme-primary,#00e5ff)] font-mono font-bold">
                        Admin Panel
                    </a>
                </div>
            @endif
        @endauth
    </div>
</div>

<script>
    function toggleMobileDrawer() {
        const drawer = document.getElementById('mobileDrawer');
        if (drawer) drawer.classList.toggle('hidden');
    }
</script>
