@extends('frontend.layouts.frontend')

@section('content')
    @if (view()->exists("frontend.themes.{$activeTheme}.partials.header"))
        @include("frontend.themes.{$activeTheme}.partials.header")
    @endif

    <main class="custom-uploaded-theme custom-theme-fallback-page min-h-[65vh] px-6 py-24 md:py-28">
        <div class="mx-auto max-w-4xl space-y-10">
            <div class="space-y-4">
                <span class="inline-block rounded-full px-3.5 py-1 text-xs font-semibold uppercase tracking-widest"
                    style="background-color: rgba(var(--theme-primary-rgb), 0.14); color: var(--uploaded-accent-ink, var(--theme-primary)); border: 1px solid rgba(var(--theme-primary-rgb), 0.35);">
                    {{ $settings['site_name'] ?? $settings['site_title'] ?? config('app.name', 'Portfolio Studio') }}
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight" style="color: var(--uploaded-text);">
                    {{ $pageTitle ?? 'Page' }}
                </h1>
                @if (! empty($pageSubtitle))
                    <p class="text-base md:text-lg leading-relaxed" style="color: var(--uploaded-muted);">
                        {{ $pageSubtitle }}
                    </p>
                @endif
            </div>

            @if (($pageSlug ?? '') === 'services' && isset($services) && $services->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($services as $service)
                        <div class="custom-theme-surface rounded-2xl p-6 border space-y-3"
                            style="background-color: var(--uploaded-surface); border-color: var(--uploaded-border);">
                            <h2 class="text-xl font-bold" style="color: var(--uploaded-text);">{{ $service->title }}</h2>
                            <p class="text-sm leading-relaxed" style="color: var(--uploaded-muted);">{{ $service->description }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="custom-theme-surface rounded-2xl p-8 border space-y-4 leading-relaxed"
                    style="background-color: var(--uploaded-surface); border-color: var(--uploaded-border); color: var(--uploaded-muted);">
                    <p>
                        This page is managed dynamically for
                        <strong style="color: var(--uploaded-text);">{{ $settings['site_name'] ?? $settings['site_title'] ?? config('app.name', 'Portfolio Studio') }}</strong>.
                        For questions, partnerships, or requests related to {{ strtolower($pageTitle ?? 'this page') }}, please reach out directly.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('contact') }}" class="custom-theme-btn inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold">
                            Contact Us
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold border"
                            style="border-color: var(--uploaded-border); color: var(--uploaded-text);">
                            Back to Home
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </main>

    @if (view()->exists("frontend.themes.{$activeTheme}.partials.footer"))
        @include("frontend.themes.{$activeTheme}.partials.footer")
    @endif
@endsection
