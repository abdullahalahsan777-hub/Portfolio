@extends('admin.layout')

@section('title', 'Manage Skills')
@section('page_title', 'Technical Skills')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Skills &amp; Competencies</h1>
                <p class="text-xs text-slate-400 mt-1">Manage tool proficiency percentages shown in the skills section across
                    all themes.</p>
            </div>
            <button type="button" onclick="openSkillCreateModal()"
                class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span> New Skill </span>
            </button>
        </div>

        <!-- TOP THEME FILTER COMPONENT (Select2 / Selectpicker / AngularJS Style) -->
        @include('admin.components.theme-filter')

        @php
            $themeSkills = $skills->filter(fn($s) => $s->theme !== 'all');
            $globalSkills = $skills->filter(fn($s) => $s->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails(
                $selectedTheme ?? \App\Models\SiteSetting::getActiveTheme(),
            );
        @endphp

        <!-- 1. Active Theme Specific Skills Section -->
        <div id="activeThemeSection" data-datalist-preloader="Loading skills..." class="space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Theme Elements: <span class="text-cyan-300"
                            id="activeThemeSectionLabel">{{ $selectedThemeMeta['name'] ?? 'Active Theme' }}</span>
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z">
                        </path>
                    </svg>
                    Drag to reorder
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" data-sortable-grid="skill"
                id="activeSkillsGrid">
                @forelse($themeSkills as $skill)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($skill->theme);
                        $skillPayload = [
                            'id' => $skill->id,
                            'name' => $skill->name,
                            'percentage' => $skill->percentage,
                            'theme' => $skill->theme,
                            'category' => $skill->category,
                        ];
                    @endphp
                    <div data-id="{{ $skill->id }}" data-theme="{{ $skill->theme }}"
                        class="p-5 rounded-2xl bg-[#09101d] border border-white/10 shadow-lg flex flex-col justify-between space-y-3 hover:border-indigo-500/40 transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-white truncate max-w-[140px]">{{ $skill->name }}</span>
                            <span
                                class="px-2 py-0.5 rounded font-mono text-xs font-bold bg-indigo-500/20 text-indigo-300">{{ $skill->percentage }}%</span>
                        </div>

                        <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                style="width: {{ $skill->percentage }}%; background-color: {{ $themeMeta['color'] }}"></div>
                        </div>

                        <div
                            class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                    class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing"
                                    title="Drag to reorder">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z">
                                        </path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[10px] text-slate-400">Order:
                                    #{{ $skill->sort_order }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold border {{ $themeMeta['badge'] }} mr-1">
                                    <span class="w-1 h-1 rounded-full"
                                        style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>

                                <button type="button"
                                    onclick='openSkillEditModal(@json($skillPayload))'
                                    title="Edit"
                                    class="p-1 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST"
                                    onsubmit="return confirm('Delete this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete"
                                        class="p-1 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/30 transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 text-xs text-slate-400">No theme-specific skills added yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global Skills Section (All Themes) -->
        <div id="globalThemeSection" data-datalist-preloader="Loading global skills..." class="space-y-4 pt-6">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Global Elements: <span class="text-indigo-300">Shared Across All Themes</span>
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z">
                        </path>
                    </svg>
                    Drag to reorder
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-sortable-grid="skill"
                id="globalSkillsGrid">
                @forelse($globalSkills as $skill)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                        $skillPayload = [
                            'id' => $skill->id,
                            'name' => $skill->name,
                            'percentage' => $skill->percentage,
                            'theme' => $skill->theme,
                            'category' => $skill->category,
                        ];
                    @endphp
                    <div data-id="{{ $skill->id }}" data-theme="all"
                        class="p-5 rounded-2xl bg-[#09101d] border border-white/10 shadow-lg flex flex-col justify-between space-y-3 hover:border-indigo-500/40 transition-all duration-300 group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-white truncate max-w-[140px]">{{ $skill->name }}</span>
                            <span
                                class="px-2 py-0.5 rounded font-mono text-xs font-bold bg-indigo-500/20 text-indigo-300">{{ $skill->percentage }}%</span>
                        </div>

                        <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                style="width: {{ $skill->percentage }}%; background-color: {{ $themeMeta['color'] }}">
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                    class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing"
                                    title="Drag to reorder">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z">
                                        </path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[10px] text-slate-400">Order:
                                    #{{ $skill->sort_order }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold border {{ $themeMeta['badge'] }} mr-1">
                                    <span class="w-1 h-1 rounded-full"
                                        style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>

                                <button type="button"
                                    onclick='openSkillEditModal(@json($skillPayload))'
                                    title="Edit"
                                    class="p-1 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST"
                                    onsubmit="return confirm('Delete this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete"
                                        class="p-1 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/30 transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 text-xs text-slate-400">No global skills added yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    @php
        $modalCategoryOptions = collect($categories ?? \App\Models\Skill::getCategories())
            ->merge($skills->pluck('category'))
            ->map(fn($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $modalQuickPills = collect($quickCategories ?? \App\Models\Skill::getQuickCategories());
        $modalFallbackCategory = $modalCategoryOptions->first() ?? 'General';
        $modalThemesList = [
            'all' => 'All Themes (Shared Globally)',
            'developer' => 'Developer (GLINT)',
            'graphic_designer' => 'Graphic Designer',
            'uiux_designer' => 'UI/UX Designer',
            'app_developer' => 'App Developer',
            'app_software_developer' => 'App & Software Developer',
            'digital_designer_illustrator' => 'Digital Designer & Illustrator',
            'laravel_developer' => 'Full-Stack Laravel Developer',
        ];
    @endphp

    <!-- Unified Create / Edit Skill Popup Modal -->
    <div id="skillModal" role="dialog" aria-modal="true" aria-labelledby="skillModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
        <div id="skillModalDialog"
            class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <!-- Modal Top Highlight Rim -->
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 py-4 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="skillModalIconBox"
                        class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0">
                        <svg id="skillModalIconPlus" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <svg id="skillModalIconEdit" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="skillModalTitle" class="text-base sm:text-lg font-extrabold text-white truncate">Create Skill Badge</h2>
                        <p id="skillModalSubtitle" class="text-[11px] font-mono text-slate-400 truncate">Add a tool or framework proficiency bar</p>
                    </div>
                </div>

                <button type="button" onclick="closeSkillModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body & Form -->
            <form id="skillModalForm" action="{{ route('admin.skills.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" id="skillModalMethod" value="POST">
                <input type="hidden" name="_skill_modal_mode" id="skillModalModeInput" value="create">
                <input type="hidden" name="_skill_edit_id" id="skillModalEditIdInput" value="">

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
                    <!-- Skill Name -->
                    <div class="md:col-span-2">
                        <label for="skillModalName" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Skill / Technology Name *
                        </label>
                        <input type="text" id="skillModalName" name="name" required maxlength="100"
                            value="{{ old('name') }}"
                            placeholder="e.g. Laravel 12 / PHP 8.3"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                        @error('name')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Proficiency Percentage + Interactive Slider -->
                    <div class="md:col-span-2 p-4 rounded-2xl bg-[#0c1424]/80 border border-white/10 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <label for="skillModalPercentage" class="text-xs font-mono text-slate-300 font-semibold">
                                Proficiency Percentage (1–100) *
                            </label>
                            <div class="flex items-center gap-2">
                                <input type="number" id="skillModalPercentage" name="percentage" min="1" max="100" required
                                    value="{{ old('percentage', 90) }}"
                                    oninput="syncSkillPercentage(this.value, 'number')"
                                    class="w-20 px-2.5 py-1 rounded-lg bg-[#09101d] border border-white/15 text-cyan-300 font-mono text-xs font-bold text-center focus:outline-none focus:border-cyan-500">
                                <span class="text-xs font-mono text-slate-400">%</span>
                            </div>
                        </div>

                        <input type="range" id="skillModalRange" min="1" max="100"
                            value="{{ old('percentage', 90) }}"
                            oninput="syncSkillPercentage(this.value, 'range')"
                            class="w-full accent-cyan-400 cursor-pointer h-1.5 bg-slate-800 rounded-lg">

                        <div class="w-full bg-slate-800/90 h-2 rounded-full overflow-hidden">
                            <div id="skillModalPreviewBar"
                                class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-indigo-500 transition-all duration-150"
                                style="width: {{ old('percentage', 90) }}%;"></div>
                        </div>
                        @error('percentage')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Display Theme -->
                    <div>
                        <label for="skillModalTheme" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Display Theme *
                        </label>
                        <select id="skillModalTheme" name="theme" required
                            class="no-select2 w-full px-3.5 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-xs font-medium focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 cursor-pointer">
                            @foreach ($modalThemesList as $tKey => $tLabel)
                                <option value="{{ $tKey }}" class="bg-[#0c1424] text-slate-200">{{ $tLabel }}</option>
                            @endforeach
                        </select>
                        @error('theme')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category Select2 + Quick Pills -->
                    <div>
                        <label for="skillModalCategorySelect" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Category * (Select or Type New)
                        </label>
                        <div class="relative custom-category-wrapper">
                            <select name="category" id="skillModalCategorySelect" required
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

                    @if ($modalQuickPills->isNotEmpty())
                        <div class="md:col-span-2 flex items-center gap-1.5 flex-wrap pt-0.5">
                            <span class="text-[10px] font-mono text-slate-500 uppercase tracking-wider shrink-0 mr-1">Quick Categories:</span>
                            @foreach ($modalQuickPills as $pill)
                                <button type="button"
                                    onclick="setSelectCategory('skillModalCategorySelect', '{{ addslashes($pill) }}')"
                                    title="{{ $pill }}"
                                    class="whitespace-nowrap shrink-0 px-2.5 py-1 rounded-full text-[10px] font-mono bg-white/5 hover:bg-cyan-500/20 text-slate-300 hover:text-cyan-300 border border-white/10 hover:border-cyan-500/30 transition-all cursor-pointer">
                                    {{ $pill }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Modal Footer Actions -->
                <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-white/10">
                    <button type="button" onclick="closeSkillModal()"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" id="skillModalSubmitBtn"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">
                        Save Skill
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $skillsByIdMap = $skills->keyBy('id')->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'percentage' => $s->percentage,
            'theme' => $s->theme,
            'category' => $s->category,
        ]);
        $activeDefaultThemeValue = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();
        $oldThemeFallback = old('theme', $activeDefaultThemeValue);
        $oldCategoryFallback = old('category', $modalFallbackCategory);
        $oldNameVal = old('name', '');
        $oldPercentageVal = old('percentage', 90);
        $oldModalModeVal = old('_skill_modal_mode', 'create');
        $oldEditIdVal = old('_skill_edit_id');
    @endphp
    <script>
        (function() {
            const storeUrl = "{{ route('admin.skills.store') }}";
            const updateUrlTemplate = "{{ route('admin.skills.update', '__ID__') }}";
            const defaultActiveTheme = "{{ $activeDefaultThemeValue }}";
            const fallbackCategory = @json($modalFallbackCategory);
            const skillsById = @json($skillsByIdMap);

            function initSkillCategorySelect2() {
                if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;
                const $el = jQuery('#skillModalCategorySelect');
                if ($el.hasClass('select2-hidden-accessible')) return;
                $el.select2({
                    tags: true,
                    width: '100%',
                    dropdownParent: jQuery('#skillModal'),
                    placeholder: 'Select or type a category...',
                    allowClear: false
                });
                $el.on('select2:open', function() {
                    const dropdownEl = document.querySelector('#skillModal .select2-dropdown');
                    if (dropdownEl) dropdownEl.style.zIndex = '9999';
                });
            }

            function getCurrentFilterTheme() {
                const urlParams = new URLSearchParams(window.location.search);
                const t = urlParams.get('theme');
                if (t && t !== 'everything') return t;
                return defaultActiveTheme;
            }

            window.syncSkillPercentage = function(val, source) {
                let num = parseInt(val, 10);
                if (isNaN(num)) num = 1;
                if (num < 1) num = 1;
                if (num > 100) num = 100;

                const numInput = document.getElementById('skillModalPercentage');
                const rangeInput = document.getElementById('skillModalRange');
                const previewBar = document.getElementById('skillModalPreviewBar');

                if (source !== 'number' && numInput) numInput.value = num;
                if (source !== 'range' && rangeInput) rangeInput.value = num;
                if (previewBar) previewBar.style.width = num + '%';
            };

            function showModalElement() {
                initSkillCategorySelect2();
                const modal = document.getElementById('skillModal');
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            window.closeSkillModal = function() {
                const modal = document.getElementById('skillModal');
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                if (typeof jQuery !== 'undefined' && jQuery('#skillModalCategorySelect').hasClass('select2-hidden-accessible')) {
                    jQuery('#skillModalCategorySelect').select2('close');
                }
            };

            window.openSkillCreateModal = function(prefill) {
                const form = document.getElementById('skillModalForm');
                const methodInput = document.getElementById('skillModalMethod');
                const modeInput = document.getElementById('skillModalModeInput');
                const editIdInput = document.getElementById('skillModalEditIdInput');
                const titleEl = document.getElementById('skillModalTitle');
                const subtitleEl = document.getElementById('skillModalSubtitle');
                const submitBtn = document.getElementById('skillModalSubmitBtn');
                const iconPlus = document.getElementById('skillModalIconPlus');
                const iconEdit = document.getElementById('skillModalIconEdit');

                if (form) form.action = storeUrl;
                if (methodInput) methodInput.value = 'POST';
                if (modeInput) modeInput.value = 'create';
                if (editIdInput) editIdInput.value = '';
                if (titleEl) titleEl.textContent = 'Create New Skill';
                if (subtitleEl) subtitleEl.textContent = 'Add a tool or framework proficiency bar';
                if (submitBtn) submitBtn.textContent = 'Save Skill';
                if (iconPlus) iconPlus.classList.remove('hidden');
                if (iconEdit) iconEdit.classList.add('hidden');

                const nameInput = document.getElementById('skillModalName');
                const themeSelect = document.getElementById('skillModalTheme');

                if (nameInput) nameInput.value = (prefill && prefill.name) || '';
                syncSkillPercentage((prefill && prefill.percentage) || 90, 'init');

                if (themeSelect) {
                    const targetTheme = (prefill && prefill.theme) || getCurrentFilterTheme();
                    themeSelect.value = targetTheme;
                }

                showModalElement();
                setSelectCategory('skillModalCategorySelect', (prefill && prefill.category) || fallbackCategory);
                setTimeout(() => nameInput?.focus(), 60);
            };

            window.openSkillEditModal = function(skill) {
                if (!skill || !skill.id) return;

                const form = document.getElementById('skillModalForm');
                const methodInput = document.getElementById('skillModalMethod');
                const modeInput = document.getElementById('skillModalModeInput');
                const editIdInput = document.getElementById('skillModalEditIdInput');
                const titleEl = document.getElementById('skillModalTitle');
                const subtitleEl = document.getElementById('skillModalSubtitle');
                const submitBtn = document.getElementById('skillModalSubmitBtn');
                const iconPlus = document.getElementById('skillModalIconPlus');
                const iconEdit = document.getElementById('skillModalIconEdit');

                if (form) form.action = updateUrlTemplate.replace('__ID__', skill.id);
                if (methodInput) methodInput.value = 'PUT';
                if (modeInput) modeInput.value = 'edit';
                if (editIdInput) editIdInput.value = skill.id;
                if (titleEl) titleEl.textContent = 'Edit Skill: ' + (skill.name || '');
                if (subtitleEl) subtitleEl.textContent = 'Update proficiency, theme scope, and category';
                if (submitBtn) submitBtn.textContent = 'Update Skill';
                if (iconPlus) iconPlus.classList.add('hidden');
                if (iconEdit) iconEdit.classList.remove('hidden');

                const nameInput = document.getElementById('skillModalName');
                const themeSelect = document.getElementById('skillModalTheme');

                if (nameInput) nameInput.value = skill.name || '';
                syncSkillPercentage(skill.percentage || 90, 'init');
                if (themeSelect) themeSelect.value = skill.theme || defaultActiveTheme;

                showModalElement();
                setSelectCategory('skillModalCategorySelect', skill.category || fallbackCategory);
                setTimeout(() => nameInput?.focus(), 60);
            };

            // Backdrop click & Escape key close
            const skillModal = document.getElementById('skillModal');
            if (skillModal) {
                skillModal.addEventListener('click', function(e) {
                    if (e.target === skillModal) closeSkillModal();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && skillModal && !skillModal.classList.contains('hidden')) {
                    closeSkillModal();
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                initSkillCategorySelect2();

                @if ($errors->any())
                    const oldMode = @json($oldModalModeVal);
                    const oldEditId = @json($oldEditIdVal);
                    const oldPayload = {
                        id: oldEditId,
                        name: @json($oldNameVal),
                        percentage: @json($oldPercentageVal),
                        theme: @json($oldThemeFallback),
                        category: @json($oldCategoryFallback),
                    };
                    if (oldMode === 'edit' && oldEditId) {
                        openSkillEditModal(oldPayload);
                    } else {
                        openSkillCreateModal(oldPayload);
                    }
                @else
                    const urlParams = new URLSearchParams(window.location.search);
                    const modalParam = urlParams.get('modal');
                    const editParam = urlParams.get('edit');
                    if (modalParam === 'create') {
                        openSkillCreateModal();
                    } else if (editParam && skillsById[editParam]) {
                        openSkillEditModal(skillsById[editParam]);
                    }
                @endif
            });
        })();
    </script>
@endpush
