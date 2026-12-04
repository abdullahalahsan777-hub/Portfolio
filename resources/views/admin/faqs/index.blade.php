@extends('admin.layout')

@section('title', 'Manage FAQs')
@section('page_title', 'Frequently Asked Questions')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Frequently Asked Questions</h1>
                <p class="text-xs text-slate-400 mt-1">Manage client questions and answers displayed in the accordion section across all themes.</p>
            </div>
            <button type="button" onclick="openFaqCreateModal()"
                class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span> Add FAQ Question</span>
            </button>
        </div>

        <!-- TOP THEME FILTER COMPONENT (Select2 / Selectpicker / AngularJS Style) -->
        @include('admin.components.theme-filter')

        @php
            $themeFaqs = $faqs->filter(fn($f) => $f->theme !== 'all');
            $globalFaqs = $faqs->filter(fn($f) => $f->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        @endphp

        <!-- 1. Active Theme Specific FAQs Section -->
        <div id="activeThemeSection" data-datalist-preloader="Loading FAQs..." class="space-y-4">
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

            <div class="space-y-4" data-sortable-grid="faq" id="activeFaqsList">
                @forelse($themeFaqs as $faq)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($faq->theme);
                        $faqPayload = [
                            'id' => $faq->id,
                            'question' => $faq->question,
                            'answer' => $faq->answer,
                            'category' => $faq->category,
                            'theme' => $faq->theme,
                            'is_published' => (bool) $faq->is_published,
                        ];
                    @endphp
                    <div data-id="{{ $faq->id }}" data-theme="{{ $faq->theme }}"
                        class="p-6 rounded-2xl bg-[#09101d] border border-white/10 hover:border-indigo-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg group">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing mr-1" title="Drag to reorder">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                        </svg>
                                    </button>
                                    <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">{{ $faq->category }}</span>

                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                        <span>{{ $themeMeta['short'] }}</span>
                                    </span>

                                    <span class="order-badge text-[11px] font-mono text-slate-400">Order: #{{ $faq->sort_order }}</span>
                                    @if (!$faq->is_published)
                                        <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-amber-500/20 text-amber-300">Hidden</span>
                                    @endif
                                </div>
                                <h3 class="text-base font-bold text-white pt-1">{{ $faq->question }}</h3>
                                <p class="text-xs text-slate-300 leading-relaxed pt-1">{{ $faq->answer }}</p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick='openFaqEditModal(@json($faqPayload))' title="Edit"
                                    class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST"
                                    onsubmit="return confirm('Delete this FAQ?')">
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

                        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                            <span>Visibility: <strong class="{{ $faq->is_published ? 'text-emerald-400' : 'text-amber-400' }}">{{ $faq->is_published ? 'Active Public' : 'Draft Hidden' }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 bg-[#09101d] rounded-2xl border border-white/5 text-slate-400 text-xs">
                        No theme-specific FAQs created yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global FAQs Section (All Themes) -->
        <div id="globalThemeSection" data-datalist-preloader="Loading global FAQs..." class="space-y-4 pt-6">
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

            <div class="space-y-4" data-sortable-grid="faq" id="globalFaqsList">
                @forelse($globalFaqs as $faq)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                        $faqPayload = [
                            'id' => $faq->id,
                            'question' => $faq->question,
                            'answer' => $faq->answer,
                            'category' => $faq->category,
                            'theme' => $faq->theme,
                            'is_published' => (bool) $faq->is_published,
                        ];
                    @endphp
                    <div data-id="{{ $faq->id }}" data-theme="all"
                        class="p-6 rounded-2xl bg-[#09101d] border border-white/10 hover:border-indigo-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg group">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing mr-1" title="Drag to reorder">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                        </svg>
                                    </button>
                                    <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">{{ $faq->category }}</span>

                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                        <span>{{ $themeMeta['short'] }}</span>
                                    </span>

                                    <span class="order-badge text-[11px] font-mono text-slate-400">Order: #{{ $faq->sort_order }}</span>
                                    @if (!$faq->is_published)
                                        <span class="px-2 py-0.5 rounded font-mono text-[10px] font-bold bg-amber-500/20 text-amber-300">Hidden</span>
                                    @endif
                                </div>
                                <h3 class="text-base font-bold text-white pt-1">{{ $faq->question }}</h3>
                                <p class="text-xs text-slate-300 leading-relaxed pt-1">{{ $faq->answer }}</p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick='openFaqEditModal(@json($faqPayload))' title="Edit"
                                    class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST"
                                    onsubmit="return confirm('Delete this FAQ?')">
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

                        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                            <span>Visibility: <strong class="{{ $faq->is_published ? 'text-emerald-400' : 'text-amber-400' }}">{{ $faq->is_published ? 'Active Public' : 'Draft Hidden' }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 bg-[#09101d] rounded-2xl border border-white/5 text-slate-400 text-xs">
                        No global FAQs created yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @php
        $modalCategoryOptions = collect($categories ?? \App\Models\Faq::getCategories())
            ->merge($faqs->pluck('category'))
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

    <!-- Unified Alpine.js + Select2 Create / Edit FAQ Popup Modal -->
    <div id="faqModal" x-data="faqModalController()" x-cloak x-show="open"
        @open-faq-create.window="openCreate($event.detail || {})"
        @open-faq-edit.window="openEdit($event.detail || {})"
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        role="dialog" aria-modal="true" aria-labelledby="faqModalTitle"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
        <div id="faqModalDialog" x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 py-4 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0">
                        <svg x-show="mode === 'create'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <svg x-show="mode === 'edit'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="faqModalTitle" x-text="modalTitle" class="text-base sm:text-lg font-extrabold text-white truncate"></h2>
                        <p id="faqModalSubtitle" x-text="modalSubtitle" class="text-[11px] font-mono text-slate-400 truncate"></p>
                    </div>
                </div>

                <button type="button" @click="closeModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body & Form (Order: Question -> Detailed Answer -> Category & Display Theme -> Visibility & Actions) -->
            <form id="faqModalForm" :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="formMethod">
                <input type="hidden" name="_faq_modal_mode" :value="mode">
                <input type="hidden" name="_faq_edit_id" :value="editId">

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                        <div class="font-bold">Validation Error</div>
                        <ul class="list-disc list-inside text-[11px] font-mono text-rose-300/90 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. Question -->
                <div>
                    <label for="faqModalQuestion" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                        Question *
                    </label>
                    <input type="text" id="faqModalQuestion" name="question" x-model="question" x-ref="questionInput" required maxlength="255"
                        placeholder="e.g. What is your typical project timeline?"
                        class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    @error('question')
                        <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Detailed Answer (Fresh Textarea, rows=4, No Summernote) -->
                <div>
                    <label for="faqModalAnswer" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                        Detailed Answer *
                    </label>
                    <textarea id="faqModalAnswer" name="answer" x-model="answer" rows="4" required
                        placeholder="Write the complete answer provided to clients..."
                        class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all leading-relaxed resize-y"></textarea>
                    @error('answer')
                        <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Category & Display Theme -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Category Select2 (Select or Type New) -->
                    <div>
                        <label for="faqModalCategorySelect" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Category * (Select or Type New)
                        </label>
                        <div class="relative custom-category-wrapper">
                            <select name="category" id="faqModalCategorySelect" required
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
                            <label for="faqModalTheme" class="block text-xs font-mono text-slate-300 font-semibold">
                                Display Theme *
                            </label>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-400">
                                <span class="w-2 h-2 rounded-full" :style="'background-color: ' + activeThemeColor"></span>
                                <span x-text="theme"></span>
                            </span>
                        </div>
                        <div class="relative custom-category-wrapper">
                            <select id="faqModalTheme" name="theme" required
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
                </div>

                <!-- 4. Rest of All: Published Toggle & Modal Actions -->
                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-white/10">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="is_published" value="1" x-model="isPublished"
                            class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 bg-[#0c1424] border-white/20">
                        <span class="text-xs font-mono text-slate-200 font-semibold">Published / Visible</span>
                    </label>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5">
                        <button type="button" @click="closeModal()"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" x-text="submitLabel"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $faqsByIdMap = $faqs->keyBy('id')->map(fn($f) => [
            'id' => $f->id,
            'question' => $f->question,
            'answer' => $f->answer,
            'category' => $f->category,
            'theme' => $f->theme,
            'is_published' => (bool) $f->is_published,
        ]);
        $activeDefaultThemeValue = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();
        $oldThemeFallback = old('theme', $activeDefaultThemeValue);
        $oldCategoryFallback = old('category', $modalFallbackCategory);
        $oldQuestionVal = old('question', '');
        $oldAnswerVal = old('answer', '');
        $oldIsPublishedVal = (bool) old('is_published', true);
        $oldModalModeVal = old('_faq_modal_mode', 'create');
        $oldEditIdVal = old('_faq_edit_id');
        $modalThemeColorsMap = collect($modalThemesList)->mapWithKeys(fn($item, $k) => [$k => $item['color']]);
    @endphp
    <script>
        (function() {
            const storeUrl = "{{ route('admin.faqs.store') }}";
            const updateUrlTemplate = "{{ route('admin.faqs.update', '__ID__') }}";
            const defaultActiveTheme = "{{ $activeDefaultThemeValue }}";
            const fallbackCategory = @json($modalFallbackCategory);
            const faqsById = @json($faqsByIdMap);
            const themeColorsMap = @json($modalThemeColorsMap);

            function getSelectedFaqTheme() {
                const candidate = window.currentActiveTheme || new URLSearchParams(window.location.search).get('theme');
                if (candidate && candidate !== 'everything' && themeColorsMap[candidate]) return candidate;
                return defaultActiveTheme;
            }

            window.faqModalController = function() {
                return {
                    open: false,
                    mode: 'create',
                    editId: '',
                    question: '',
                    answer: '',
                    category: fallbackCategory,
                    theme: defaultActiveTheme,
                    isPublished: true,

                    get activeThemeColor() {
                        return themeColorsMap[this.theme] || '#06b6d4';
                    },
                    get modalTitle() {
                        return this.mode === 'edit' ? 'Edit FAQ Question' : 'Create FAQ Question';
                    },
                    get modalSubtitle() {
                        return this.mode === 'edit'
                            ? 'Update FAQ question, answer, category, and display theme'
                            : 'Add a client question & answer for your portfolio FAQ accordion';
                    },
                    get submitLabel() {
                        return this.mode === 'edit' ? 'Update FAQ' : 'Save FAQ';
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
                        const $modal = jQuery('#faqModal');
                        const $themeEl = jQuery('#faqModalTheme');
                        const $catEl = jQuery('#faqModalCategorySelect');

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
                                const dropdownEl = document.querySelector('#faqModal .select2-dropdown');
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
                                const dropdownEl = document.querySelector('#faqModal .select2-dropdown');
                                if (dropdownEl) dropdownEl.style.zIndex = '9999';
                            });
                        }
                    },

                    syncSelect2Values() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;

                        const $themeEl = jQuery('#faqModalTheme');
                        if ($themeEl.length) {
                            $themeEl.val(this.theme).trigger('change.select2');
                        }

                        const $catEl = jQuery('#faqModalCategorySelect');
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
                        this.question = (prefill && prefill.question) || '';
                        this.answer = (prefill && prefill.answer) || '';
                        this.category = (prefill && prefill.category) || fallbackCategory;
                        this.theme = (prefill && prefill.theme) || getSelectedFaqTheme();
                        this.isPublished = prefill && typeof prefill.is_published === 'boolean' ? prefill.is_published : true;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.questionInput?.focus(), 60);
                        });
                    },

                    openEdit(faq) {
                        if (!faq || !faq.id) return;
                        this.mode = 'edit';
                        this.editId = String(faq.id);
                        this.question = faq.question || '';
                        this.answer = faq.answer || '';
                        this.category = faq.category || fallbackCategory;
                        this.theme = faq.theme || defaultActiveTheme;
                        this.isPublished = faq.is_published !== undefined ? Boolean(faq.is_published) : true;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.questionInput?.focus(), 60);
                        });
                    },

                    closeModal() {
                        this.open = false;
                        document.body.classList.remove('overflow-hidden');
                        if (typeof jQuery !== 'undefined') {
                            if (jQuery('#faqModalTheme').hasClass('select2-hidden-accessible')) {
                                jQuery('#faqModalTheme').select2('close');
                            }
                            if (jQuery('#faqModalCategorySelect').hasClass('select2-hidden-accessible')) {
                                jQuery('#faqModalCategorySelect').select2('close');
                            }
                        }
                    },

                    init() {
                        this.$nextTick(() => this.initSelect2Fields());
                    }
                };
            };

            window.openFaqCreateModal = function(prefill) {
                window.dispatchEvent(new CustomEvent('open-faq-create', { detail: prefill || {} }));
            };

            window.openFaqEditModal = function(faq) {
                window.dispatchEvent(new CustomEvent('open-faq-edit', { detail: faq || {} }));
            };

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    const oldMode = @json($oldModalModeVal);
                    const oldEditId = @json($oldEditIdVal);
                    const oldPayload = {
                        id: oldEditId,
                        question: @json($oldQuestionVal),
                        answer: @json($oldAnswerVal),
                        category: @json($oldCategoryFallback),
                        theme: @json($oldThemeFallback),
                        is_published: @json($oldIsPublishedVal),
                    };
                    setTimeout(() => {
                        if (oldMode === 'edit' && oldEditId) {
                            window.openFaqEditModal(oldPayload);
                        } else {
                            window.openFaqCreateModal(oldPayload);
                        }
                    }, 50);
                @else
                    const urlParams = new URLSearchParams(window.location.search);
                    const modalParam = urlParams.get('modal');
                    const editParam = urlParams.get('edit');
                    if (modalParam === 'create') {
                        setTimeout(() => window.openFaqCreateModal(), 50);
                    } else if (editParam && faqsById[editParam]) {
                        setTimeout(() => window.openFaqEditModal(faqsById[editParam]), 50);
                    }
                @endif
            });
        })();
    </script>
@endpush
