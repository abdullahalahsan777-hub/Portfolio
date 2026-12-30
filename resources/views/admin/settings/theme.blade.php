@extends('admin.layout')

@section('title', 'Theme Settings')
@section('page_title', 'Theme Settings')
@section('page_subtitle', 'Visual Appearance & Layout')

@section('content')
    <div x-data="{
            uploadModalOpen: {{ $errors->hasAny(['theme_zip', 'theme_title']) ? 'true' : 'false' }},
            deleteModalOpen: false,
            deleteThemeKey: '',
            deleteThemeTitle: '',
            selectedZipName: '',
            uploadJobs: @js($themeUploadJobs ?? []),
            pollTimer: null,
            init() {
                if (this.hasActiveJobs()) {
                    this.startPolling();
                }
            },
            hasActiveJobs() {
                return this.uploadJobs.some(j => j.status === 'queued' || j.status === 'processing');
            },
            startPolling() {
                if (this.pollTimer) return;
                this.pollTimer = setInterval(async () => {
                    try {
                        const res = await fetch('{{ route('admin.settings.theme.jobsStatus') }}', { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();
                        const hadActive = this.hasActiveJobs();
                        this.uploadJobs = data.jobs || [];
                        if (typeof window.checkLiveNotifications === 'function') {
                            window.checkLiveNotifications();
                        }
                        if (hadActive && !this.hasActiveJobs()) {
                            clearInterval(this.pollTimer);
                            this.pollTimer = null;
                            window.location.reload();
                        }
                    } catch (e) {}
                }, 2000);
            },
            openDeleteModal(key, title) {
                this.deleteThemeKey = key;
                this.deleteThemeTitle = title;
                this.deleteModalOpen = true;
            }
        }"
        class="w-full space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Theme &amp; Visual Appearance</h1>
                <p class="text-xs text-slate-400 mt-1">Select the live aesthetic presented to visitors, upload HTML theme ZIP packages, and download or manage installed themes.</p>
            </div>
            <button type="button" @click="uploadModalOpen = true"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-sky-600 hover:bg-sky-500 text-white shadow-lg shadow-sky-600/25 transition-all cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Upload Theme (.zip)</span>
            </button>
        </div>

        <!-- UPLOAD THEME MODAL -->
        <div x-show="uploadModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div @click.away="uploadModalOpen = false"
                class="w-full max-w-xl rounded-3xl bg-[#09101d] border border-white/15 shadow-2xl overflow-hidden">
                <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-sky-400 font-bold">Theme Package Installer</span>
                        <h3 class="text-lg font-extrabold text-white mt-0.5">Upload HTML Theme (.zip)</h3>
                    </div>
                    <button type="button" @click="uploadModalOpen = false"
                        class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.settings.theme.upload') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-2">Theme ZIP File <span class="text-rose-400">*</span></label>
                        <label
                            class="flex flex-col items-center justify-center w-full p-5 rounded-2xl border-2 border-dashed border-sky-500/35 bg-black/40 hover:border-sky-400 cursor-pointer transition-colors">
                            <svg class="w-7 h-7 text-sky-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <span class="text-xs font-semibold text-white" x-text="selectedZipName ? selectedZipName : 'Choose a .zip theme package (max 50MB)'"></span>
                            <span class="text-[10px] text-slate-400 mt-1">HTML templates, CSS, JS, images, fonts, or exported theme ZIP</span>
                            <input type="file" name="theme_zip" accept=".zip,application/zip" required class="hidden"
                                @change="selectedZipName = $event.target.files[0] ? $event.target.files[0].name : ''">
                        </label>
                        @error('theme_zip')
                            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Theme Name <span class="text-rose-400">*</span></label>
                        <input type="text" name="theme_title" value="{{ old('theme_title') }}" required placeholder="e.g. Studio Noir"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-black/50 border border-white/15 text-white text-xs focus:border-sky-500 focus:outline-none">
                        @error('theme_title')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-3 border-t border-white/10 flex items-center justify-end gap-3">
                        <button type="button" @click="uploadModalOpen = false"
                            class="px-4 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors cursor-pointer">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-sky-600 hover:bg-sky-500 text-white shadow-lg shadow-sky-600/25 transition-all cursor-pointer">
                            Upload &amp; Install Theme
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- DELETE CONFIRMATION MODAL (Uploaded Themes Only) -->
        <div x-show="deleteModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
            <div @click.away="deleteModalOpen = false"
                class="w-full max-w-md rounded-3xl bg-[#09101d] border border-rose-500/30 shadow-2xl p-6 space-y-5">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-white">Delete Uploaded Theme?</h3>
                        <p class="text-xs text-slate-400 mt-1">
                            This will permanently remove <strong class="text-white" x-text="deleteThemeTitle"></strong> (<code class="text-rose-300" x-text="deleteThemeKey"></code>) including all views, CSS, JS, and uploaded assets.
                        </p>
                    </div>
                </div>
                <form :action="'{{ url('admin/settings/theme') }}/' + deleteThemeKey" method="POST" class="flex items-center justify-end gap-3 pt-2 border-t border-white/10">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="deleteModalOpen = false"
                        class="px-4 py-2 rounded-xl text-xs text-slate-400 hover:text-white cursor-pointer">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 rounded-xl font-bold text-xs uppercase tracking-wider bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/25 cursor-pointer">Delete Theme</button>
                </form>
            </div>
        </div>

        <form action="{{ route('admin.settings.theme.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- THEME SELECTION MODULE -->
            <div class="p-4 sm:p-6 lg:p-8 rounded-3xl bg-[#09101d] border border-white/10 space-y-6 shadow-xl">
                <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-mono font-bold text-sky-400 uppercase tracking-widest">Theme Customizer</span>
                        <h2 class="text-xl font-bold text-white mt-1">Select Active Portfolio Theme</h2>
                        <p class="text-xs text-slate-400">Choose which visual aesthetic is presented to visitors by default.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-300 text-[11px] font-mono">
                        <svg class="w-3.5 h-3.5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Controlled from Admin</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-950/40 border border-sky-500/20 text-xs text-sky-200 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-sky-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><strong>Active Theme Note:</strong> All frontend visitors immediately see the chosen theme layout, color tokens, and custom components upon saving.</span>
                </div>

                @php
                    $currentTheme = $settings['active_theme'] ?? 'developer';

                    $themeCards = [
                        'graphic_designer' => [
                            'title' => 'Graphic Designer',
                            'accent' => '#7c3aed',
                            'active_bg' => '#140f2b',
                            'desc_class' => 'text-[#a59cc0]',
                            'label_class' => 'text-purple-300',
                            'description' => 'Deep cosmic violet (<code class="text-purple-300">#0c0a18</code>), organic floral badge shape, electric violet &amp; neon fuchsia accents, "Crafting Intuitive Digital Experiences", stats ribbon, resume, skills, &amp; testimonials.',
                            'swatches' => ['#0c0a18', '#7c3aed', '#ec4899'],
                            'palette_name' => 'Electric Violet',
                        ],
                        'developer' => [
                            'title' => 'Developer Theme (GLINT)',
                            'accent' => '#00ff88',
                            'active_bg' => '#070707',
                            'desc_class' => 'text-neutral-400',
                            'label_class' => 'text-[#00ff88]',
                            'description' => 'Deep tech pitch black (<code class="text-[#00ff88]">#070707</code>), vibrant neon emerald green (<code class="text-[#00ff88]">#00ff88</code>), cube logo (<code class="text-[#00ff88]">&#11042; GLINT</code>), circular skill dials, and clean agency architecture.',
                            'swatches' => ['#070707', '#00ff88'],
                            'palette_name' => 'Neon Emerald',
                        ],
                        'uiux_designer' => [
                            'title' => 'UI/UX Designer',
                            'accent' => '#ccff00',
                            'active_bg' => '#121212',
                            'desc_class' => 'text-neutral-400',
                            'label_class' => 'text-[#ccff00]',
                            'description' => 'Pitch black &amp; onyx backdrop (<code class="text-[#ccff00]">#080808</code>), electric neon lime (<code class="text-[#ccff00]">#ccff00</code>), half-lime split circle, 01-06 service cards, and modern project showcases.',
                            'swatches' => ['#080808', '#ccff00'],
                            'palette_name' => 'Neon Lime',
                        ],
                        'app_developer' => [
                            'title' => 'App Developer',
                            'accent' => '#ff0033',
                            'active_bg' => '#140608',
                            'desc_class' => 'text-neutral-400',
                            'label_class' => 'text-[#ff0033]',
                            'description' => 'Pitch black backdrop (<code class="text-[#ff0033]">#070707</code>), vibrant crimson red accents (<code class="text-[#ff0033]">#ff0033</code>), bold condensed typography, 15k+ 3D red bar chart, and modern app architecture cards.',
                            'swatches' => ['#070707', '#ff0033', '#ffffff'],
                            'palette_name' => 'Crimson Red',
                        ],
                        'app_software_developer' => [
                            'title' => 'App & Software Developer',
                            'accent' => '#ff6b00',
                            'active_bg' => '#140b05',
                            'desc_class' => 'text-neutral-400',
                            'label_class' => 'text-[#ff6b00]',
                            'description' => 'Deep onyx charcoal (<code class="text-[#ff6b00]">#080808</code>), warm amber orange accents (<code class="text-[#ff6b00]">#ff6b00</code>), studio developer portrait with amber backlighting, [Services] brackets, and dark message module.',
                            'swatches' => ['#080808', '#ff6b00', '#ffffff'],
                            'palette_name' => 'Amber Orange',
                        ],
                        'digital_designer_illustrator' => [
                            'title' => 'Digital Designer & Illustrator',
                            'accent' => '#e26d9b',
                            'active_bg' => '#1a141b',
                            'desc_class' => 'text-neutral-400',
                            'label_class' => 'text-[#e26d9b]',
                            'description' => 'Refined silver-stone backdrop (<code class="text-[#e26d9b]">#cfd3d8</code>), delicate botanical watercolor poppy accents (<code class="text-[#e26d9b]">#e26d9b</code>), 3D floating business cards, and editorial design showcase.',
                            'swatches' => ['#cfd3d8', '#e26d9b', '#1f2127'],
                            'palette_name' => 'Rose Poppy & Stone',
                        ],
                        'laravel_developer' => [
                            'title' => 'Full-Stack Laravel Developer',
                            'accent' => '#00e5ff',
                            'active_bg' => '#071322',
                            'desc_class' => 'text-neutral-300',
                            'label_class' => 'text-[#00e5ff]',
                            'description' => 'High-tech obsidian cyber canvas (<code class="text-[#00e5ff]">#080c14</code>), vibrant electric cyan (<code class="text-[#00e5ff]">#00e5ff</code>), deep indigo, animated multi-part hero slider, AngularJS reactivity, and full resume integration for <strong class="text-white">Md. Abdullah Al Ahsan</strong>.',
                            'swatches' => ['#080c14', '#00e5ff', '#3d5afe', '#ff5722'],
                            'palette_name' => 'Cyber Cyan & Indigo',
                        ],
                    ];

                    foreach (\App\Models\SiteSetting::getCustomThemes() as $cKey => $cMeta) {
                        if (! isset($themeCards[$cKey])) {
                            $cAccent = $cMeta['color'] ?? ($cMeta['accent'] ?? '#38bdf8');
                            $themeCards[$cKey] = [
                                'title' => $cMeta['name'] ?? ucfirst(str_replace('_', ' ', $cKey)),
                                'accent' => $cAccent,
                                'active_bg' => $cMeta['active_bg'] ?? '#0f172a',
                                'desc_class' => 'text-slate-300',
                                'label_class' => 'text-sky-300',
                                'description' => $cMeta['description'] ?? 'Uploaded custom HTML portfolio theme.',
                                'swatches' => $cMeta['swatches'] ?? ['#09101d', $cAccent, '#ffffff'],
                                'palette_name' => $cMeta['palette_name'] ?? 'Custom Uploaded',
                                'is_custom' => true,
                                'pages' => $cMeta['pages'] ?? [],
                                'plugins' => $cMeta['plugins'] ?? [],
                                'seeder_file' => $cMeta['seeder_file'] ?? null,
                                'ai_review' => $cMeta['ai_review'] ?? null,
                                'default_mode' => $cMeta['default_mode'] ?? (! empty($cMeta['color_config']['is_dark']) ? 'dark' : 'light'),
                                'uploaded_by_name' => $cMeta['uploaded_by_name'] ?? null,
                                'uploaded_by_role' => $cMeta['uploaded_by_role'] ?? 'user',
                                'is_superadmin_protected' => (bool) ($cMeta['uploaded_by_superadmin'] ?? (($cMeta['uploaded_by_role'] ?? null) === 'superadmin')),
                            ];
                        }
                    }

                    $keysOrder = array_keys($themeCards);
                    $orderedThemeCards = collect($themeCards)
                        ->sortBy(function ($item, $key) use ($currentTheme, $keysOrder) {
                            return $key === $currentTheme ? -1 : array_search($key, $keysOrder, true);
                        })
                        ->all();
                @endphp

                <div x-data="{ selectedTheme: @js($currentTheme) }" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($orderedThemeCards as $themeKey => $theme)
                        @php
                            $isActive = $currentTheme === $themeKey;
                            $isCustomTheme = ! \App\Models\SiteSetting::isDefaultTheme($themeKey);
                            $isSuperadminProtected = $isCustomTheme && ! empty($theme['is_superadmin_protected']);
                            $canDeleteThisTheme = $isCustomTheme && (! $isSuperadminProtected || (auth()->check() && auth()->user()->isSuperAdmin()));
                        @endphp
                        <label
                            class="relative cursor-pointer rounded-2xl p-5 border-2 transition-all flex flex-col justify-between space-y-4 border-white/10 bg-black/40 hover:border-white/30"
                            :style="selectedTheme === '{{ $themeKey }}'
                                ? 'border-color: {{ $theme['accent'] }}; background-color: {{ $theme['active_bg'] }}; box-shadow: 0 20px 25px -5px {{ $theme['accent'] }}33;'
                                : ''"
                            style="{{ $isActive ? "border-color: {$theme['accent']}; background-color: {$theme['active_bg']}; box-shadow: 0 20px 25px -5px {$theme['accent']}33;" : '' }}">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3.5 h-3.5 rounded-full border-2 inline-block"
                                            style="background-color: {{ $theme['accent'] }}; border-color: {{ $theme['active_bg'] }};"></span>
                                        <span class="text-[9px] font-mono uppercase tracking-wider px-2 py-0.5 rounded-md border {{ $isCustomTheme ? 'bg-sky-500/15 border-sky-400/30 text-sky-300' : 'bg-white/5 border-white/10 text-slate-400' }}">
                                            {{ $isCustomTheme ? 'Uploaded' : 'Default' }}
                                        </span>
                                    </div>
                                    <input type="radio" name="active_theme" value="{{ $themeKey }}"
                                        x-model="selectedTheme"
                                        {{ $isActive ? 'checked' : '' }}
                                        style="color: {{ $theme['accent'] }};"
                                        class="focus:ring-0">
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-extrabold text-white text-base">{{ $theme['title'] }}</h3>
                                    @if ($isActive)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold border"
                                            style="background-color: {{ $theme['accent'] }}25; border-color: {{ $theme['accent'] }}55; color: {{ $theme['accent'] }};">
                                            Active
                                        </span>
                                    @endif
                                </div>
                                <p class="text-[11px] {{ $theme['desc_class'] }} leading-relaxed">
                                    {!! $theme['description'] !!}
                                </p>
                            </div>
                            <div class="space-y-2.5 pt-2 border-t border-white/10">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @foreach ($theme['swatches'] as $swatch)
                                        <span class="w-4 h-4 rounded-full border border-white/20"
                                            style="background-color: {{ $swatch }};"></span>
                                    @endforeach
                                    @if (! empty($theme['seeder_file']))
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/25 text-emerald-300" title="{{ $theme['seeder_file'] }}">
                                            {{ basename($theme['seeder_file']) }}
                                        </span>
                                    @endif
                                    @if (! empty($theme['plugins']))
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-violet-500/10 border border-violet-500/25 text-violet-300" title="{{ implode(', ', $theme['plugins']) }}">
                                            {{ count($theme['plugins']) }} {{ count($theme['plugins']) === 1 ? 'Plugin' : 'Plugins' }}
                                        </span>
                                    @endif
                                    @if ($isCustomTheme && ! empty($theme['ai_review']['personas_applied']))
                                        @php
                                            $personaNames = collect($theme['ai_review']['personas_applied'])
                                                ->map(fn ($p) => is_array($p) ? ($p['title'] ?? $p['id'] ?? '') : (string) $p)
                                                ->filter()
                                                ->implode(', ');
                                        @endphp
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded bg-cyan-500/10 border border-cyan-500/25 text-cyan-300" title="AI Personas Applied: {{ $personaNames }}">
                                            {{ count($theme['ai_review']['personas_applied']) }} AI Personas
                                        </span>
                                    @endif
                                    @if ($isCustomTheme && ! empty($theme['default_mode']))
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded {{ $theme['default_mode'] === 'light' ? 'bg-amber-500/10 border-amber-500/25 text-amber-300' : 'bg-slate-500/15 border-slate-400/25 text-slate-300' }} border uppercase" title="Auto-detected origin mode">
                                            {{ $theme['default_mode'] }} Mode
                                        </span>
                                    @endif
                                    @if ($isCustomTheme && ! empty($theme['uploaded_by_name']))
                                        <span class="text-[9px] font-mono px-1.5 py-0.5 rounded {{ $isSuperadminProtected ? 'bg-amber-500/10 border-amber-500/30 text-amber-300' : 'bg-white/5 border-white/10 text-slate-300' }} border" title="Uploaded by {{ $theme['uploaded_by_name'] }} ({{ $theme['uploaded_by_role'] }})">
                                            by {{ $theme['uploaded_by_name'] }}{{ $isSuperadminProtected ? ' (Superadmin)' : '' }}
                                        </span>
                                    @endif
                                    <span class="text-[10px] font-mono {{ $theme['label_class'] }} ml-auto">{{ $theme['palette_name'] }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-white/5">
                                    <a href="{{ route('admin.settings.theme.download', $themeKey) }}" @click.stop
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-sky-500/20 border border-white/10 hover:border-sky-400/40 text-slate-300 hover:text-sky-300 text-[11px] font-mono font-semibold transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>Download</span>
                                    </a>

                                    @if ($isCustomTheme && $canDeleteThisTheme)
                                        <button type="button"
                                            @click.stop.prevent="openDeleteModal('{{ $themeKey }}', @js($theme['title']))"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/25 border border-rose-500/25 text-rose-300 text-[11px] font-mono font-semibold transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Delete</span>
                                        </button>
                                    @elseif ($isSuperadminProtected)
                                        <span class="text-[10px] font-mono text-amber-300/90 inline-flex items-center gap-1" title="Uploaded by Super Admin. Only Super Admin can delete this theme.">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            <span>Superadmin Only</span>
                                        </span>
                                    @else
                                        <span class="text-[10px] font-mono text-slate-500 inline-flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                            </svg>
                                            <span>Protected</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- THEME MODE MODULE (Dark, Light, System) -->
            <div class="p-8 rounded-3xl bg-[#09101d] border border-white/10 space-y-6 shadow-xl">
                <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-mono font-bold text-amber-400 uppercase tracking-widest">Color Scheme Preference</span>
                        <h2 class="text-xl font-bold text-white mt-1">Theme Mode</h2>
                        <p class="text-xs text-slate-400">Configure how the active theme renders: strictly Dark, strictly Light, or automatically synced with the visitor's System preferences.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-300 text-[11px] font-mono">
                        <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <span>Applies Across Website</span>
                    </div>
                </div>

                @php
                    $currentMode = $settings['theme_mode'] ?? 'system';
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Option 1: Dark Mode -->
                    <label class="relative cursor-pointer rounded-2xl p-5 border-2 transition-all flex flex-col justify-between space-y-4 {{ $currentMode === 'dark' ? 'border-amber-400 bg-[#16130d] shadow-xl shadow-amber-500/20' : 'border-white/10 bg-black/40 hover:border-white/30' }}">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="w-9 h-9 rounded-xl bg-slate-900 border border-white/20 flex items-center justify-center text-amber-400 shadow-inner">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                    </svg>
                                </div>
                                <input type="radio" name="theme_mode" value="dark" {{ $currentMode === 'dark' ? 'checked' : '' }} class="text-amber-400 focus:ring-0">
                            </div>
                            <div>
                                <h3 class="font-extrabold text-white text-base flex items-center gap-2">
                                    <span>Dark Mode</span>
                                    @if($currentMode === 'dark')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 text-[10px] font-mono">Active</span>
                                    @endif
                                </h3>
                                <p class="text-[11px] text-slate-400 leading-relaxed mt-1">
                                    Forces a deep, high-contrast dark aesthetic across all cards, typography, and backgrounds. Perfect for modern dev portfolios.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-white/10 text-[11px] font-mono text-slate-400">
                            <span class="w-3.5 h-3.5 rounded-full bg-[#0b0c10] border border-white/30 inline-block"></span>
                            <span>Dark Backgrounds</span>
                        </div>
                    </label>

                    <!-- Option 2: Light Mode -->
                    <label class="relative cursor-pointer rounded-2xl p-5 border-2 transition-all flex flex-col justify-between space-y-4 {{ $currentMode === 'light' ? 'border-amber-400 bg-[#16130d] shadow-xl shadow-amber-500/20' : 'border-white/10 bg-black/40 hover:border-white/30' }}">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="w-9 h-9 rounded-xl bg-amber-400/20 border border-amber-400/30 flex items-center justify-center text-amber-300 shadow-inner">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <input type="radio" name="theme_mode" value="light" {{ $currentMode === 'light' ? 'checked' : '' }} class="text-amber-400 focus:ring-0">
                            </div>
                            <div>
                                <h3 class="font-extrabold text-white text-base flex items-center gap-2">
                                    <span>Light Mode</span>
                                    @if($currentMode === 'light')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 text-[10px] font-mono">Active</span>
                                    @endif
                                </h3>
                                <p class="text-[11px] text-slate-400 leading-relaxed mt-1">
                                    Renders a bright, editorial light aesthetic with crisp dark typography, soft frosted panels, and refined border contrast.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-white/10 text-[11px] font-mono text-slate-400">
                            <span class="w-3.5 h-3.5 rounded-full bg-[#f1f5f9] border border-slate-300 inline-block"></span>
                            <span>Light Backgrounds</span>
                        </div>
                    </label>

                    <!-- Option 3: System Mode (Adaptive) -->
                    <label class="relative cursor-pointer rounded-2xl p-5 border-2 transition-all flex flex-col justify-between space-y-4 {{ $currentMode === 'system' ? 'border-amber-400 bg-[#16130d] shadow-xl shadow-amber-500/20' : 'border-white/10 bg-black/40 hover:border-white/30' }}">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="w-9 h-9 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300 shadow-inner">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <input type="radio" name="theme_mode" value="system" {{ $currentMode === 'system' ? 'checked' : '' }} class="text-amber-400 focus:ring-0">
                            </div>
                            <div>
                                <h3 class="font-extrabold text-white text-base flex items-center gap-2">
                                    <span>System Default</span>
                                    @if($currentMode === 'system')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 text-[10px] font-mono">Active</span>
                                    @endif
                                </h3>
                                <p class="text-[11px] text-slate-400 leading-relaxed mt-1">
                                    Dynamically detects visitor's OS &amp; browser preference via <code class="text-amber-300">prefers-color-scheme</code>. Automatically updates in real-time.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-white/10 text-[11px] font-mono text-slate-400">
                            <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-r from-[#0b0c10] to-[#f1f5f9] border border-white/30 inline-block"></span>
                            <span>Auto Synced</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Bar matching previous design -->
            <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-between sm:justify-end gap-3 sticky bottom-4 sm:bottom-6 p-4 rounded-2xl bg-black/80 backdrop-blur-md border border-white/15 shadow-2xl">
                <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto text-center px-4 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white transition-colors">Cancel</a>
                <button type="submit" class="w-full sm:w-auto text-center px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all hover:scale-105">SAVE THEME</button>
            </div>
        </form>
    </div>
@endsection
