<!-- =========================================================================
     GRAPHIC DESIGNER HEADER — Studio Capsule Pill Architecture (Poppins + Inter)
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $gdEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me');
    $gdPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 (555) 382-9012');
    $gdTagline = strip_tags($settings['hero_tag'] ?? 'Visual & Brand Studio');
    $gdCtaText = $settings['hero_cta2_text'] ?? ($settings['contact_cta_text'] ?? "Let's Talk");
    $gdCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Cosmic Studio Top Strip -->
<div class="bg-[#080614] border-b border-[var(--theme-primary,#7c3aed)]/20 py-2 text-xs text-slate-400 hidden lg:block font-['Inter']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <a href="mailto:{{ $gdEmail }}" class="flex items-center gap-2 hover:text-[var(--theme-primary,#a855f7)] transition-colors">
                <span class="text-[var(--theme-primary,#a855f7)]">&#9993;</span>
                <span>{{ $gdEmail }}</span>
            </a>
            <span class="text-white/15">|</span>
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $gdPhone) }}" class="flex items-center gap-2 hover:text-[var(--theme-primary,#a855f7)] transition-colors font-mono text-[11px]">
                <span class="text-[var(--theme-primary,#a855f7)]">&#9742;</span>
                <span>{{ $gdPhone }}</span>
            </a>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-3 pr-4 border-r border-white/10 text-slate-400">
                @if(!empty($settings['social_behance']))
                    <a href="{{ $settings['social_behance'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#a855f7)] transition-colors">Behance</a>
                @endif
                @if(!empty($settings['social_dribbble']))
                    <a href="{{ $settings['social_dribbble'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#a855f7)] transition-colors">Dribbble</a>
                @endif
                @if(!empty($settings['social_instagram']))
                    <a href="{{ $settings['social_instagram'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#a855f7)] transition-colors">Instagram</a>
                @endif
            </div>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/5 hover:bg-white/15 text-white border border-white/10 transition-all whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-[var(--theme-primary,#a855f7)] animate-pulse"></span>
                        <span>Admin Panel</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border border-[var(--theme-primary,#7c3aed)]/40 text-[var(--theme-primary,#c084fc)] hover:bg-[var(--theme-primary,#7c3aed)] hover:text-[var(--theme-on-primary,#ffffff)] font-semibold text-[11px] uppercase tracking-wider transition-all duration-300 whitespace-nowrap">
                <span>{{ $gdCvText }}</span>
                <span>&#8595;</span>
            </a>
        </div>
    </div>
</div>

<!-- Main Sticky Navigation: Frosted Studio Pill Dock -->
<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 py-3.5 bg-[#0c0a18]/90 backdrop-blur-xl border-b border-white/5 shadow-2xl shadow-black/40 font-['Inter']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4">

            <!-- Brand Logo: Geometric Flower Mark + Poppins Wordmark -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[var(--theme-primary,#7c3aed)] text-[var(--theme-on-primary,#ffffff)] flex items-center justify-center shadow-lg shadow-[var(--theme-primary-glow,rgba(124,58,237,0.4))] group-hover:rotate-45 transition-transform duration-500 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="font-bold text-base sm:text-xl tracking-tight text-white block leading-none font-['Poppins'] truncate">
                        @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                            <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-6 max-w-[140px] object-contain">
                        @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                            {{ $settings['logo_word_one'] ?? '' }} <span style="color: var(--theme-primary, #a855f7)">{{ $settings['logo_word_two'] ?? '' }}</span>
                        @else
                            {{ $settings['site_logo_text'] ?? 'Studio' }}
                        @endif
                    </span>
                    <span class="text-[10px] font-mono tracking-wider uppercase font-medium block mt-0.5 truncate max-w-[150px] sm:max-w-[180px]" style="color: var(--theme-primary, #c084fc)">{{ $gdTagline }}</span>
                </div>
            </a>

            <!-- Center Frosted Capsule Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-white/[0.04] border border-white/10 backdrop-blur-md text-[12.5px] font-medium font-['Inter']">
                @php
                    $gdLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Services', 'url' => route('home') . '#services', 'active' => false],
                        ['label' => 'Works', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Resume', 'url' => route('home') . '#resume', 'active' => false],
                        ['label' => 'Skills', 'url' => route('home') . '#skills', 'active' => false],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($gdLinks as $item)
                    <a href="{{ $item['url'] }}"
                        class="px-3 py-1.5 rounded-full transition-all duration-200 {{ $item['active'] ? 'nav-link-active bg-[var(--theme-primary,#7c3aed)] text-[var(--theme-on-primary,#ffffff)] font-semibold shadow-sm' : 'text-slate-300 hover:text-[var(--theme-primary,#c084fc)]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Header Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="gd-btn-primary desktop-header-cta group hidden sm:inline-flex py-2 px-4 sm:px-5 text-[11px] sm:text-xs whitespace-nowrap">
                    <span>{{ $gdCtaText }}</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>

                <button id="gdMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-full bg-[#181233] border border-white/10 text-[var(--theme-primary,#c084fc)] flex items-center justify-center hover:bg-[var(--theme-primary,#7c3aed)] hover:text-[var(--theme-on-primary,#ffffff)] transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" rx="1.5" x="1" y="1" />
                        <rect width="6" height="6" rx="1.5" x="9" y="1" />
                        <rect width="6" height="6" rx="1.5" x="1" y="9" />
                        <rect width="6" height="6" rx="1.5" x="9" y="9" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="gdMobileMenu" class="hidden lg:hidden pt-4 pb-4 border-t border-white/5 mt-3 space-y-1 font-['Inter']">
            <div class="mobile-menu-actions sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-full">
                    <span>{{ $gdCtaText }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-full">
                    <span>{{ $gdCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/5">Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">Works</a>
            <a href="{{ route('gallery') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">Gallery</a>
            <a href="{{ route('home') }}#resume" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/5">Resume</a>
            <a href="{{ route('home') }}#skills" class="block px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/5">Skills</a>
            <a href="{{ route('blog') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#7c3aed)]/20 text-[var(--theme-primary,#c084fc)]' : 'text-slate-300 hover:bg-white/5' }}">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-white/10 mt-2">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #7c3aed);"></span>
                            <span>Admin Panel</span>
                            <span class="opacity-75">&rarr;</span>
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</header>

<script>
    (function() {
        const toggleBtn = document.getElementById('gdMobileToggle');
        const mobileMenu = document.getElementById('gdMobileMenu');
        if (toggleBtn && mobileMenu && toggleBtn.dataset.bound !== '1') {
            toggleBtn.dataset.bound = '1';
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
                toggleBtn.setAttribute('aria-expanded', mobileMenu.classList.contains('hidden') ? 'false' : 'true');
            });
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }
    })();
</script>
