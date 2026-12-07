<!-- =========================================================================
     TOP INFO BAR & STICKY MAIN HEADER (UI/UX Designer Theme - Portfo.)
     Desktop Top Info Bar with Admin Panel shortcut & Download CV, Sticky
     navigation bar with neon lime accents, active route detection, and mobile drawer.
     ========================================================================= -->
<!-- Top Info Bar (Desktop) -->
<div class="bg-[#0a0a0a] border-b border-white/5 py-2 text-xs text-neutral-400 hidden lg:block font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="mailto:{{ $settings['contact_email'] ?? 'hello@portfolio.me' }}" class="flex items-center gap-2 hover:text-[#ccff00] transition-colors">
                <span class="text-[#ccff00]">✉</span>
                <span>{{ $settings['contact_email'] ?? 'hello@portfolio.me' }}</span>
            </a>
            <a href="tel:{{ $settings['contact_phone'] ?? '+15553829012' }}" class="flex items-center gap-2 hover:text-[#ccff00] transition-colors font-mono">
                <span class="text-[#ccff00]">☎</span>
                <span>{{ $settings['contact_phone'] ?? '+1 (555) 382-9012' }}</span>
            </a>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-3 pr-4 border-r border-white/10 text-neutral-400">
                <a href="{{ $settings['social_github'] ?? 'https://github.com' }}" target="_blank" class="hover:text-[#ccff00] transition-colors">GitHub</a>
                <span>•</span>
                <a href="{{ $settings['social_linkedin'] ?? 'https://linkedin.com' }}" target="_blank" class="hover:text-[#ccff00] transition-colors">LinkedIn</a>
                <span>•</span>
                <a href="{{ $settings['social_twitter'] ?? 'https://twitter.com' }}" target="_blank" class="hover:text-[#ccff00] transition-colors">Twitter</a>
            </div>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/15 transition-all whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#ccff00]"></span>
                        <span>Admin Panel</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download class="theme-action-btn group inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[var(--theme-primary,#ccff00)] text-[var(--theme-on-primary,#080808)] font-bold text-[11px] uppercase tracking-wider transition-all duration-300 whitespace-nowrap">
                <span>DOWNLOAD CV</span>
                <span class="transition-transform duration-300 group-hover:translate-y-0.5">↓</span>
            </a>
        </div>
    </div>
</div>

<!-- Main Sticky Navigation Bar -->
<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 py-4 bg-[#080808]/95 backdrop-blur-xl border-b border-white/5 shadow-2xl shadow-black/80 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            
            <!-- Brand Logo: Portfo with Lime Star -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                <span class="text-[#ccff00] text-xl font-bold font-mono group-hover:rotate-45 transition-transform">✦</span>
                @php
                    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
                @endphp
                <span class="font-extrabold text-2xl tracking-tight text-white font-['Outfit']">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-8 max-w-[160px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? 'Portfo' }}<span class="text-[#ccff00] ml-1">{{ $settings['logo_word_two'] ?? 'lio' }}.</span>
                    @else
                        Portfo<span class="text-[#ccff00]">.</span>
                    @endif
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold tracking-wide font-['Outfit']">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">About</a>
                <a href="{{ route('home') }}#services" class="text-neutral-400 hover:text-[#ccff00] transition-colors">Services</a>
                <a href="{{ route('home') }}#tools" class="text-neutral-400 hover:text-[#ccff00] transition-colors">Tools</a>
                <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">Portfolio</a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">Gallery</a>
                <a href="{{ route('home') }}#pricing" class="text-neutral-400 hover:text-[#ccff00] transition-colors">Pricing</a>
                <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog*') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">Blog</a>
                <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">FAQ</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-[#ccff00] font-bold' : 'text-neutral-400 hover:text-[#ccff00]' }} transition-colors">Contact</a>
            </nav>

            <!-- Header Actions (CTA) -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="uiux-btn-primary group py-1.5 px-3 sm:py-2 sm:px-5 text-[11px] sm:text-xs whitespace-nowrap">
                    <span>Let's Talk</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Mobile Menu Hamburger Button -->
                <button id="uiuxMobileToggle" type="button" class="md:hidden w-9 h-9 rounded-lg bg-[#141414] border border-white/10 text-[var(--theme-primary,#ccff00)] flex items-center justify-center hover:bg-[var(--theme-primary,#ccff00)] hover:text-[var(--theme-on-primary,#080808)] transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" rx="1" x="1" y="1"/>
                        <rect width="6" height="6" rx="1" x="9" y="1"/>
                        <rect width="6" height="6" rx="1" x="1" y="9"/>
                        <rect width="6" height="6" rx="1" x="9" y="9"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Responsive Mobile Drawer / Menu -->
        <div id="uiuxMobileMenu" class="hidden md:hidden pt-4 pb-2 border-t border-white/5 mt-3 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('home') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('about') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider text-neutral-300 hover:bg-white/5">Services</a>
            <a href="{{ route('home') }}#tools" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider text-neutral-300 hover:bg-white/5">Tools</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('portfolio') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">Portfolio</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('gallery') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">Gallery</a>
            <a href="{{ route('home') }}#pricing" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider text-neutral-300 hover:bg-white/5">Pricing</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('blog*') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('faq') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-xs font-bold uppercase tracking-wider {{ request()->routeIs('contact') ? 'bg-[#ccff00]/10 text-[#ccff00]' : 'text-neutral-300 hover:bg-white/5' }}">Contact</a>
        </div>

    </div>
</header>

<script>
    (function() {
        const toggleBtn = document.getElementById('uiuxMobileToggle');
        const mobileMenu = document.getElementById('uiuxMobileMenu');
        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });

            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                });
            });
        }
    })();
</script>
