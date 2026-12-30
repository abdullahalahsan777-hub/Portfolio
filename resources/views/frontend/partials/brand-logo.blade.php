@php
    $variant = $variant ?? 'header';
    $softwareLogo = ! empty($settings['software_logo'] ?? null) ? asset($settings['software_logo']) : null;
    $miniLogo = ! empty($settings['mini_logo'] ?? null) ? asset($settings['mini_logo']) : null;
    $wordLogoImg = ! empty($settings['two_word_logo_image'] ?? null) ? asset($settings['two_word_logo_image']) : null;
    $wordOne = trim((string) ($settings['logo_word_one'] ?? ''));
    $wordTwo = trim((string) ($settings['logo_word_two'] ?? ''));
    $brandText = (string) ($settings['site_logo_text'] ?? $settings['site_name'] ?? $settings['site_title'] ?? config('app.name', 'Portfolio Studio'));
    $imgHeightClass = $variant === 'footer' ? 'h-9' : 'h-8 md:h-9';
@endphp
<span class="site-brand-lockup inline-flex items-center gap-2.5">
    @if ($miniLogo && $variant === 'header')
        <img src="{{ $miniLogo }}" alt="{{ $brandText }}" class="site-mini-logo h-7 w-7 rounded-md object-contain md:hidden">
    @endif
    @if ($softwareLogo)
        <img src="{{ $softwareLogo }}" alt="{{ $brandText }}" class="site-main-logo {{ $imgHeightClass }} w-auto max-w-[180px] object-contain {{ $miniLogo && $variant === 'header' ? 'hidden md:inline-block' : '' }}">
    @elseif ($wordLogoImg)
        <img src="{{ $wordLogoImg }}" alt="{{ $brandText }}" class="site-word-logo {{ $imgHeightClass }} w-auto max-w-[200px] object-contain {{ $miniLogo && $variant === 'header' ? 'hidden md:inline-block' : '' }}">
    @elseif ($wordOne !== '' || $wordTwo !== '')
        @if ($miniLogo && $variant === 'footer')
            <img src="{{ $miniLogo }}" alt="{{ $brandText }}" class="site-mini-logo h-7 w-7 rounded-md object-contain">
        @endif
        <span class="site-word-logo-text font-extrabold tracking-tight leading-none {{ $miniLogo && $variant === 'header' ? 'hidden md:inline' : '' }}">
            <span style="color: var(--uploaded-text, currentColor);">{{ $wordOne }}</span>@if ($wordTwo !== '') <span style="color: var(--uploaded-accent-ink, var(--theme-primary));">{{ $wordTwo }}</span>@endif
        </span>
    @else
        @if ($miniLogo && $variant === 'footer')
            <img src="{{ $miniLogo }}" alt="{{ $brandText }}" class="site-mini-logo h-7 w-7 rounded-md object-contain">
        @endif
        <span class="site-brand-text font-extrabold tracking-tight leading-none {{ $miniLogo && $variant === 'header' ? 'hidden md:inline' : '' }}" style="color: var(--uploaded-text, currentColor);">{{ $brandText }}</span>
    @endif
</span>
