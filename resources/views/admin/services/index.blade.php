@extends('admin.layout')

@section('title', 'Manage Services')
@section('page_title', 'Services Offered')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Services Catalog</h1>
                <p class="text-xs text-slate-400 mt-1">Offerings shown in the services section across all portfolio themes.</p>
            </div>
            <button type="button" onclick="openServiceCreateModal()"
                class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span> New Service</span>
            </button>
        </div>

        <!-- TOP THEME FILTER COMPONENT (Select2 / Selectpicker / AngularJS Style) -->
        @include('admin.components.theme-filter')

        @php
            $themeServices = $services->filter(fn($s) => $s->theme !== 'all');
            $globalServices = $services->filter(fn($s) => $s->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        @endphp

        <!-- 1. Active Theme Specific Services Section -->
        <div id="activeThemeSection" data-datalist-preloader="Loading services..." class="space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Theme Elements: <span class="text-cyan-300" id="activeThemeSectionLabel">{{ $selectedThemeMeta['name'] ?? 'Active Theme' }}</span>
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                    </svg>
                    Drag to reorder
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="service" id="activeServicesGrid">
                @forelse($themeServices as $service)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($service->theme);
                        $servicePayload = [
                            'id' => $service->id,
                            'title' => $service->title,
                            'description' => $service->description,
                            'category' => $service->category,
                            'theme' => $service->theme,
                        ];
                    @endphp
                    <div data-id="{{ $service->id }}" data-theme="{{ $service->theme }}"
                        class="p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl flex flex-col justify-between space-y-4 hover:border-indigo-500/40 transition-all duration-300 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-indigo-500/20 text-indigo-300">{{ $service->category }}</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-white">{{ $service->title }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ $service->description }}</p>
                        </div>

                        <div class="pt-4 border-t border-white/5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <button type="button" class="drag-handle p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[11px] text-slate-400">Order: #{{ $service->sort_order }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                    onclick='openServiceEditModal(@json($servicePayload))'
                                    title="Edit"
                                    class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                    onsubmit="return confirm('Delete this service?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete"
                                        class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/30 transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8 text-slate-400 text-xs">No theme-specific services configured yet.</div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global Services Section (All Themes) -->
        <div id="globalThemeSection" data-datalist-preloader="Loading global services..." class="space-y-4 pt-6">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Global Elements: <span class="text-indigo-300">Shared Across All Themes</span>
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                    </svg>
                    Drag to reorder
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="service" id="globalServicesGrid">
                @forelse($globalServices as $service)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                        $servicePayload = [
                            'id' => $service->id,
                            'title' => $service->title,
                            'description' => $service->description,
                            'category' => $service->category,
                            'theme' => $service->theme,
                        ];
                    @endphp
                    <div data-id="{{ $service->id }}" data-theme="all"
                        class="p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl flex flex-col justify-between space-y-4 hover:border-indigo-500/40 transition-all duration-300 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-indigo-500/20 text-indigo-300">{{ $service->category }}</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-white">{{ $service->title }}</h3>
                            <p class="text-xs text-slate-400 leading-relaxed">{{ $service->description }}</p>
                        </div>

                        <div class="pt-4 border-t border-white/5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <button type="button" class="drag-handle p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[11px] text-slate-400">Order: #{{ $service->sort_order }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                    onclick='openServiceEditModal(@json($servicePayload))'
                                    title="Edit"
                                    class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                    onsubmit="return confirm('Delete this service?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete"
                                        class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/30 transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-8 text-slate-400 text-xs">No global services configured yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    @php
        $modalCategoryOptions = collect($categories ?? \App\Models\Service::getCategories())
            ->merge($services->pluck('category'))
            ->map(fn($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $modalFallbackCategory = $modalCategoryOptions->first() ?? 'General';
        $modalThemesList = [
            'all' => ['label' => 'All Themes (Shared Globally)', 'color' => '#6366f1'],
            'developer' => ['label' => 'Developer (GLINT)', 'color' => '#00ff88'],
            'graphic_designer' => ['label' => 'Graphic Designer', 'color' => '#7c3aed'],
            'uiux_designer' => ['label' => 'UI/UX Designer', 'color' => '#ccff00'],
            'app_developer' => ['label' => 'App Developer', 'color' => '#ff0033'],
            'app_software_developer' => ['label' => 'App & Software Developer', 'color' => '#ff6b00'],
            'digital_designer_illustrator' => ['label' => 'Digital Designer & Illustrator', 'color' => '#e26d9b'],
            'laravel_developer' => ['label' => 'Full-Stack Laravel Developer', 'color' => '#00e5ff'],
        ];
    @endphp

    <!-- Unified Alpine.js + Select2 Create / Edit Service Popup Modal -->
    <div id="serviceModal" x-data="serviceModalController()" x-cloak x-show="open"
        @open-service-create.window="openCreate($event.detail || {})"
        @open-service-edit.window="openEdit($event.detail || {})"
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        role="dialog" aria-modal="true" aria-labelledby="serviceModalTitle"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
        <div id="serviceModalDialog" x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <!-- Modal Top Highlight Rim -->
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 py-4 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0">
                        <svg x-show="mode === 'create'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <svg x-show="mode === 'edit'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="serviceModalTitle" x-text="modalTitle" class="text-base sm:text-lg font-extrabold text-white truncate"></h2>
                        <p id="serviceModalSubtitle" x-text="modalSubtitle" class="text-[11px] font-mono text-slate-400 truncate"></p>
                    </div>
                </div>

                <button type="button" @click="closeModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body & Form -->
            <form id="serviceModalForm" :action="formAction" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" :value="formMethod">
                <input type="hidden" name="_service_modal_mode" :value="mode">
                <input type="hidden" name="_service_edit_id" :value="editId">

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <span>Validation Error</span>
                        </div>
                        <ul class="list-disc list-inside text-[11px] font-mono text-rose-300/90 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Service Title -->
                    <div class="md:col-span-2">
                        <label for="serviceModalTitleInput" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Service Title *
                        </label>
                        <input type="text" id="serviceModalTitleInput" name="title" x-model="title" x-ref="titleInput" required maxlength="150"
                            placeholder="e.g. Website Development"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                        @error('title')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category Select2 (Select or Type New) -->
                    <div>
                        <label for="serviceModalCategorySelect" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Category * (Select or Type New)
                        </label>
                        <div class="relative custom-category-wrapper">
                            <select name="category" id="serviceModalCategorySelect" required
                                class="no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                                data-placeholder="Select or type a category...">
                                @foreach ($modalCategoryOptions as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('category')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Display Theme (Select2 + Alpine Sync) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="serviceModalTheme" class="block text-xs font-mono text-slate-300 font-semibold">
                                Display Theme *
                            </label>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-400">
                                <span class="w-2 h-2 rounded-full" :style="'background-color: ' + activeThemeColor"></span>
                                <span x-text="theme"></span>
                            </span>
                        </div>
                        <div class="relative custom-category-wrapper">
                            <select id="serviceModalTheme" name="theme" required
                                class="no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                                data-placeholder="Select display theme...">
                                @foreach ($modalThemesList as $tKey => $tData)
                                    <option value="{{ $tKey }}" data-color="{{ $tData['color'] }}">{{ $tData['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('theme')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fresh Textarea Description (rows=4, No Summernote) -->
                    <div class="md:col-span-2">
                        <label for="serviceModalDescription" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Description *
                        </label>
                        <textarea id="serviceModalDescription" name="description" x-model="description" rows="4" required
                            placeholder="Describe what clients receive..."
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all leading-relaxed resize-y"></textarea>
                        @error('description')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer Actions -->
                <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-white/10">
                    <button type="button" @click="closeModal()"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" x-text="submitLabel"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $servicesByIdMap = $services->keyBy('id')->map(fn($s) => [
            'id' => $s->id,
            'title' => $s->title,
            'description' => $s->description,
            'category' => $s->category,
            'theme' => $s->theme,
        ]);
        $activeDefaultThemeValue = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();
        $oldThemeFallback = old('theme', $activeDefaultThemeValue);
        $oldCategoryFallback = old('category', $modalFallbackCategory);
        $oldTitleVal = old('title', '');
        $oldDescriptionVal = old('description', '');
        $oldModalModeVal = old('_service_modal_mode', 'create');
        $oldEditIdVal = old('_service_edit_id');
    @endphp
    <script>
        (function() {
            const storeUrl = "{{ route('admin.services.store') }}";
            const updateUrlTemplate = "{{ route('admin.services.update', '__ID__') }}";
            const defaultActiveTheme = "{{ $activeDefaultThemeValue }}";
            const fallbackCategory = @json($modalFallbackCategory);
            const servicesById = @json($servicesByIdMap);
            const themeColorsMap = @json(collect($modalThemesList)->mapWithKeys(fn($item, $k) => [$k => $item['color']]));

            function getCurrentFilterTheme() {
                const urlParams = new URLSearchParams(window.location.search);
                const t = urlParams.get('theme');
                if (t && t !== 'everything' && themeColorsMap[t]) return t;
                return defaultActiveTheme;
            }

            window.serviceModalController = function() {
                return {
                    open: false,
                    mode: 'create',
                    editId: '',
                    title: '',
                    description: '',
                    theme: defaultActiveTheme,
                    category: fallbackCategory,

                    get activeThemeColor() {
                        return themeColorsMap[this.theme] || '#06b6d4';
                    },
                    get modalTitle() {
                        return this.mode === 'edit'
                            ? ('Edit Service: ' + (this.title || ''))
                            : 'Create New Service';
                    },
                    get modalSubtitle() {
                        return this.mode === 'edit'
                            ? 'Update service details, display theme, and category'
                            : 'Add a service offering to your portfolio catalog';
                    },
                    get submitLabel() {
                        return this.mode === 'edit' ? 'Update Service' : 'Save Service';
                    },
                    get formAction() {
                        return (this.mode === 'edit' && this.editId)
                            ? updateUrlTemplate.replace('__ID__', this.editId)
                            : storeUrl;
                    },
                    get formMethod() {
                        return this.mode === 'edit' ? 'PUT' : 'POST';
                    },

                    initSelect2Fields() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;

                        const self = this;
                        const $modal = jQuery('#serviceModal');
                        const $themeEl = jQuery('#serviceModalTheme');
                        const $catEl = jQuery('#serviceModalCategorySelect');

                        if (!$themeEl.hasClass('select2-hidden-accessible')) {
                            const formatThemeOption = function(state) {
                                if (!state.id) return state.text;
                                const color = themeColorsMap[state.id] || '#06b6d4';
                                return jQuery(
                                    '<span class="inline-flex items-center gap-2">' +
                                    '<span style="width:8px;height:8px;border-radius:9999px;display:inline-block;background-color:' + color + ';flex-shrink:0;"></span>' +
                                    '<span>' + jQuery('<div>').text(state.text).html() + '</span>' +
                                    '</span>'
                                );
                            };

                            $themeEl.select2({
                                width: '100%',
                                dropdownParent: $modal,
                                minimumResultsForSearch: 4,
                                placeholder: 'Select display theme...',
                                templateResult: formatThemeOption,
                                templateSelection: formatThemeOption
                            });

                            $themeEl.on('change', function() {
                                self.theme = jQuery(this).val() || defaultActiveTheme;
                            });
                            $themeEl.on('select2:open', function() {
                                const dropdownEl = document.querySelector('#serviceModal .select2-dropdown');
                                if (dropdownEl) dropdownEl.style.zIndex = '9999';
                            });
                        }

                        if (!$catEl.hasClass('select2-hidden-accessible')) {
                            $catEl.select2({
                                tags: true,
                                width: '100%',
                                dropdownParent: $modal,
                                placeholder: 'Select or type a category...',
                                allowClear: false
                            });

                            $catEl.on('change', function() {
                                self.category = jQuery(this).val() || fallbackCategory;
                            });
                            $catEl.on('select2:open', function() {
                                const dropdownEl = document.querySelector('#serviceModal .select2-dropdown');
                                if (dropdownEl) dropdownEl.style.zIndex = '9999';
                            });
                        }
                    },

                    syncSelect2Values() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;

                        const $themeEl = jQuery('#serviceModalTheme');
                        if ($themeEl.length) {
                            $themeEl.val(this.theme).trigger('change.select2');
                        }

                        const $catEl = jQuery('#serviceModalCategorySelect');
                        if ($catEl.length) {
                            const catVal = this.category || fallbackCategory;
                            if ($catEl.find('option').filter((_, o) => o.value === catVal).length === 0) {
                                $catEl.append(new Option(catVal, catVal, true, true));
                            }
                            $catEl.val(catVal).trigger('change.select2');
                        }
                    },

                    openCreate(prefill) {
                        this.mode = 'create';
                        this.editId = '';
                        this.title = (prefill && prefill.title) || '';
                        this.description = (prefill && prefill.description) || '';
                        this.theme = (prefill && prefill.theme) || getCurrentFilterTheme();
                        this.category = (prefill && prefill.category) || fallbackCategory;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    openEdit(service) {
                        if (!service || !service.id) return;
                        this.mode = 'edit';
                        this.editId = String(service.id);
                        this.title = service.title || '';
                        this.description = service.description || '';
                        this.theme = service.theme || defaultActiveTheme;
                        this.category = service.category || fallbackCategory;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    closeModal() {
                        this.open = false;
                        document.body.classList.remove('overflow-hidden');
                        if (typeof jQuery !== 'undefined') {
                            if (jQuery('#serviceModalTheme').hasClass('select2-hidden-accessible')) {
                                jQuery('#serviceModalTheme').select2('close');
                            }
                            if (jQuery('#serviceModalCategorySelect').hasClass('select2-hidden-accessible')) {
                                jQuery('#serviceModalCategorySelect').select2('close');
                            }
                        }
                    },

                    init() {
                        this.$nextTick(() => this.initSelect2Fields());
                    }
                };
            };

            window.openServiceCreateModal = function(prefill) {
                window.dispatchEvent(new CustomEvent('open-service-create', { detail: prefill || {} }));
            };

            window.openServiceEditModal = function(service) {
                window.dispatchEvent(new CustomEvent('open-service-edit', { detail: service || {} }));
            };

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    const oldMode = @json($oldModalModeVal);
                    const oldEditId = @json($oldEditIdVal);
                    const oldPayload = {
                        id: oldEditId,
                        title: @json($oldTitleVal),
                        description: @json($oldDescriptionVal),
                        theme: @json($oldThemeFallback),
                        category: @json($oldCategoryFallback),
                    };
                    setTimeout(() => {
                        if (oldMode === 'edit' && oldEditId) {
                            window.openServiceEditModal(oldPayload);
                        } else {
                            window.openServiceCreateModal(oldPayload);
                        }
                    }, 50);
                @else
                    const urlParams = new URLSearchParams(window.location.search);
                    const modalParam = urlParams.get('modal');
                    const editParam = urlParams.get('edit');
                    if (modalParam === 'create') {
                        setTimeout(() => window.openServiceCreateModal(), 50);
                    } else if (editParam && servicesById[editParam]) {
                        setTimeout(() => window.openServiceEditModal(servicesById[editParam]), 50);
                    }
                @endif
            });
        })();
    </script>
@endpush
