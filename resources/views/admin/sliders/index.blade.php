@extends('admin.layout')

@section('title', 'Manage Sliders')
@section('page_title', 'Hero Sliders Manager')
@section('page_subtitle', 'Group: Website • Theme-Scoped Hero Slides')

@section('content')
    @php
        $themesList = $themes ?? \App\Models\SiteSetting::getAvailableThemes();
        $themeSliders = $sliders->filter(fn ($s) => $s->theme !== 'all');
        $globalSliders = $sliders->filter(fn ($s) => $s->theme === 'all');
        $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        $slidersById = $sliders->keyBy('id')->map(fn ($s) => [
            'id' => $s->id,
            'theme' => $s->theme,
            'tag' => $s->tag,
            'title_line1' => $s->title_line1,
            'title_line2' => $s->title_line2,
            'title_line3' => $s->title_line3,
            'subtitle' => $s->subtitle,
            'description' => $s->description,
            'cta_text' => $s->cta_text,
            'cta_url' => $s->cta_url,
            'cta2_text' => $s->cta2_text,
            'cta2_url' => $s->cta2_url,
            'badge_text' => $s->badge_text,
            'tags_input' => is_array($s->tags_json) ? implode(', ', $s->tags_json) : '',
            'image' => $s->image,
            'image_url' => $s->image_url,
            'is_active' => (bool) $s->is_active,
        ]);
    @endphp

    <div class="space-y-6" x-data="sliderManager()" x-cloak>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Home Hero Sliders</h1>
                <p class="text-xs text-slate-400 mt-1">
                    Manage animated multi-side hero slides for all 7 portfolio themes. Drag cards to reorder display sequence.
                </p>
            </div>
            <button type="button" @click="openCreate()"
                class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>New Hero Slide</span>
            </button>
        </div>

        <!-- TOP THEME FILTER COMPONENT -->
        @include('admin.components.theme-filter', ['elementName' => 'Hero Slides'])

        <!-- 1. Theme-Specific Hero Slides -->
        <div id="activeThemeSection" data-datalist-preloader="Loading sliders..." class="space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Theme Slides: <span class="text-cyan-300" id="activeThemeSectionLabel">{{ $selectedThemeMeta['name'] ?? 'Active Theme' }}</span>
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400">Drag handle to reorder</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="slider" id="activeSlidersGrid">
                @forelse($themeSliders as $slider)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($slider->theme);
                        $payload = $slidersById[$slider->id] ?? [];
                    @endphp
                    <div data-id="{{ $slider->id }}" data-theme="{{ $slider->theme }}"
                        class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden flex flex-col justify-between hover:border-indigo-500/40 transition-all duration-300 group">
                        <div>
                            <!-- Visual Banner Preview -->
                            <div class="relative h-40 w-full bg-[#060a14] overflow-hidden border-b border-white/5">
                                @if($slider->image_url)
                                    <img src="{{ $slider->image_url }}" alt="{{ $slider->title_line1 }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-500 font-mono text-xs gap-1.5"
                                        style="background: radial-gradient(circle at top right, {{ $themeMeta['color'] ?? '#6366f1' }}25, #060a14);">
                                        <span class="px-2.5 py-1 rounded bg-white/5 border border-white/10 text-[10px]">TEXT / COMPONENT SLIDE</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#09101d] via-transparent to-black/40 pointer-events-none"></div>

                                <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border bg-black/70 backdrop-blur {{ $themeMeta['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                        <span>{{ $themeMeta['short'] }}</span>
                                    </span>
                                </div>

                                <form action="{{ route('admin.sliders.toggleActive', $slider) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    <button type="submit"
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold border backdrop-blur cursor-pointer transition-all {{ $slider->is_active ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40' : 'bg-rose-500/20 text-rose-300 border-rose-500/40' }}">
                                        {{ $slider->is_active ? 'ACTIVE' : 'HIDDEN' }}
                                    </button>
                                </form>
                            </div>

                            <!-- Copy Summary -->
                            <div class="p-5 space-y-2.5">
                                @if($slider->tag)
                                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-indigo-400 block truncate">{{ $slider->tag }}</span>
                                @endif
                                <h3 class="text-base font-bold text-white leading-snug">
                                    {{ $slider->title_line1 }}
                                    @if($slider->title_line2)
                                        <span class="text-cyan-300">{{ $slider->title_line2 }}</span>
                                    @endif
                                    @if($slider->title_line3)
                                        <span>{{ $slider->title_line3 }}</span>
                                    @endif
                                </h3>
                                @if($slider->description)
                                    <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">{{ $slider->description }}</p>
                                @endif
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @if($slider->cta_text)
                                        <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-[10px] font-mono text-slate-300">{{ $slider->cta_text }}</span>
                                    @endif
                                    @if($slider->cta2_text)
                                        <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-[10px] font-mono text-slate-400">{{ $slider->cta2_text }}</span>
                                    @endif
                                    @if($slider->badge_text)
                                        <span class="px-2 py-0.5 rounded bg-indigo-500/15 border border-indigo-500/30 text-[10px] font-mono text-indigo-300">{{ $slider->badge_text }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 border-t border-white/5 flex items-center justify-between text-xs bg-black/20">
                            <div class="flex items-center gap-2">
                                <button type="button" class="drag-handle p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[11px] text-slate-400">Order: #{{ $slider->sort_order }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click='openEdit(@json($payload))' title="Edit"
                                    class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST"
                                    onsubmit="return confirm('Delete this hero slide?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete"
                                        class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/30 transition-all cursor-pointer">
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
                    <div class="col-span-3 text-center py-8 text-slate-400 text-xs">No theme-specific hero slides configured yet.</div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global Slides (theme = all) -->
        <div id="globalThemeSection" class="space-y-4 pt-6">
            <div class="flex items-center justify-between pb-2 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider font-mono">
                        Global Slides (Fallback Across Themes)
                    </h2>
                </div>
                <span class="text-[11px] font-mono text-slate-400">{{ $globalSliders->count() }} global item(s)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="slider" id="globalSlidersGrid">
                @forelse($globalSliders as $slider)
                    @php $payload = $slidersById[$slider->id] ?? []; @endphp
                    <div data-id="{{ $slider->id }}" data-theme="all"
                        class="p-5 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl flex flex-col justify-between space-y-4 hover:border-indigo-500/40 transition-all">
                        <div class="space-y-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-slate-700/40 text-slate-300">All Themes</span>
                            <h3 class="text-base font-bold text-white">{{ $slider->title_line1 }} {{ $slider->title_line2 }}</h3>
                            <p class="text-xs text-slate-400 line-clamp-2">{{ $slider->description }}</p>
                        </div>
                        <div class="pt-3 border-t border-white/5 flex items-center justify-between text-xs">
                            <span class="order-badge font-mono text-[11px] text-slate-400">Order: #{{ $slider->sort_order }}</span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click='openEdit(@json($payload))' class="text-indigo-400 hover:text-white font-semibold cursor-pointer">Edit</button>
                                <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-white font-semibold cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-6 text-slate-500 text-xs font-mono">
                        No global fallback slides added. Theme-specific slides are displayed above.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- CREATE / EDIT MODAL -->
        <div x-show="open" x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm overflow-y-auto">
            <div @click.away="closeModal()"
                class="w-full max-w-3xl my-8 rounded-3xl bg-[#0b1324] border border-white/15 shadow-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-white/[0.02]">
                    <h3 class="text-base font-bold text-white" x-text="mode === 'edit' ? 'Edit Hero Slide' : 'Create New Hero Slide'"></h3>
                    <button type="button" @click="closeModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 cursor-pointer">
                        &#10005;
                    </button>
                </div>

                <form :action="formAction" method="POST" enctype="multipart/form-data" class="p-6 space-y-5 max-h-[82vh] overflow-y-auto">
                    @csrf
                    <template x-if="mode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Target Theme *</label>
                            <select name="theme" x-model="form.theme" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-semibold focus:border-indigo-500 focus:outline-none">
                                @foreach($themesList as $tKey => $tMeta)
                                    <option value="{{ $tKey }}">{{ $tMeta['name'] }}</option>
                                @endforeach
                                <option value="all">All Themes (Global Fallback)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Top Eyebrow Tag</label>
                            <input type="text" name="tag" x-model="form.tag" placeholder="e.g. // LEAD SOFTWARE ARCHITECT"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Title Line 1 *</label>
                            <input type="text" name="title_line1" x-model="form.title_line1" required placeholder="Headline Line 1"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-bold focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Title Line 2 (Accent)</label>
                            <input type="text" name="title_line2" x-model="form.title_line2" placeholder="Highlighted Line 2"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-bold focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Title Line 3</label>
                            <input type="text" name="title_line3" x-model="form.title_line3" placeholder="Optional Line 3"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-bold focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Subtitle / Role Label</label>
                            <input type="text" name="subtitle" x-model="form.subtitle" placeholder="e.g. Mobile Architect • Cloud Engineer"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs focus:border-indigo-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Floating Badge Text</label>
                            <input type="text" name="badge_text" x-model="form.badge_text" placeholder="e.g. 10+ YRS EXP"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs focus:border-indigo-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-mono text-slate-400 mb-1.5">Slide Description</label>
                        <textarea name="description" rows="3" x-model="form.description" placeholder="Brief summary shown below hero headline..."
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs focus:border-indigo-500 focus:outline-none"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3.5 rounded-2xl bg-black/30 border border-white/5 space-y-2.5">
                            <span class="text-[10px] font-mono uppercase text-cyan-400 font-bold block">Primary Button (CTA 1)</span>
                            <input type="text" name="cta_text" x-model="form.cta_text" placeholder="Button Label (e.g. Hire Me)"
                                class="w-full px-3 py-2 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs">
                            <input type="text" name="cta_url" x-model="form.cta_url" placeholder="URL (e.g. #contact or /portfolio)"
                                class="w-full px-3 py-2 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-mono">
                        </div>
                        <div class="p-3.5 rounded-2xl bg-black/30 border border-white/5 space-y-2.5">
                            <span class="text-[10px] font-mono uppercase text-purple-400 font-bold block">Secondary Button (CTA 2)</span>
                            <input type="text" name="cta2_text" x-model="form.cta2_text" placeholder="Button Label (e.g. View Works)"
                                class="w-full px-3 py-2 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs">
                            <input type="text" name="cta2_url" x-model="form.cta2_url" placeholder="URL (e.g. #portfolio)"
                                class="w-full px-3 py-2 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-mono">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-mono text-slate-400 mb-1.5">Feature / Stack Chips (Comma-separated)</label>
                        <input type="text" name="tags_input" x-model="form.tags_input" placeholder="Laravel 12, PHP 8.3, MySQL, Tailwind CSS"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-mono focus:border-indigo-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Upload Hero Image</label>
                            <input type="file" name="image_file" accept="image/*"
                                class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/20 file:text-indigo-300 hover:file:bg-indigo-600/30 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-slate-400 mb-1.5">Or Image Path / External URL</label>
                            <input type="text" name="image" x-model="form.image" placeholder="https://... or images/..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#060b13] border border-white/10 text-white text-xs font-mono">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-white/10">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
                                class="rounded bg-black/50 border-white/20 text-indigo-500 focus:ring-indigo-500">
                            <span>Slide is Active &amp; Visible</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="closeModal()"
                                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-white/5 hover:bg-white/10 cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg cursor-pointer">
                                <span x-text="mode === 'edit' ? 'Save Slide Changes' : 'Create Hero Slide'"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function sliderManager() {
            const storeUrl = @json(route('admin.sliders.store'));
            const updateBase = @json(url('/admin/sliders'));
            const initialTheme = @json($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
            const slidesMap = @json($slidersById);

            return {
                open: false,
                mode: 'create',
                editId: null,
                form: {
                    theme: initialTheme === 'everything' ? 'graphic_designer' : initialTheme,
                    tag: '',
                    title_line1: '',
                    title_line2: '',
                    title_line3: '',
                    subtitle: '',
                    description: '',
                    cta_text: '',
                    cta_url: '#contact',
                    cta2_text: '',
                    cta2_url: '#portfolio',
                    badge_text: '',
                    tags_input: '',
                    image: '',
                    is_active: true,
                },
                get formAction() {
                    return this.mode === 'edit' && this.editId ? `${updateBase}/${this.editId}` : storeUrl;
                },
                openCreate() {
                    this.mode = 'create';
                    this.editId = null;
                    const themeFilterSelect = document.getElementById('globalThemeFilterSelect');
                    const picked = themeFilterSelect ? themeFilterSelect.value : initialTheme;
                    this.form = {
                        theme: (picked && picked !== 'everything') ? picked : 'graphic_designer',
                        tag: '',
                        title_line1: '',
                        title_line2: '',
                        title_line3: '',
                        subtitle: '',
                        description: '',
                        cta_text: 'Get Started',
                        cta_url: '#contact',
                        cta2_text: 'View Works',
                        cta2_url: '#portfolio',
                        badge_text: '',
                        tags_input: '',
                        image: '',
                        is_active: true,
                    };
                    this.open = true;
                },
                openEdit(slide) {
                    if (!slide || !slide.id) return;
                    this.mode = 'edit';
                    this.editId = slide.id;
                    this.form = {
                        theme: slide.theme || 'graphic_designer',
                        tag: slide.tag || '',
                        title_line1: slide.title_line1 || '',
                        title_line2: slide.title_line2 || '',
                        title_line3: slide.title_line3 || '',
                        subtitle: slide.subtitle || '',
                        description: slide.description || '',
                        cta_text: slide.cta_text || '',
                        cta_url: slide.cta_url || '',
                        cta2_text: slide.cta2_text || '',
                        cta2_url: slide.cta2_url || '',
                        badge_text: slide.badge_text || '',
                        tags_input: slide.tags_input || '',
                        image: slide.image || '',
                        is_active: slide.is_active !== false,
                    };
                    this.open = true;
                },
                closeModal() {
                    this.open = false;
                },
                init() {
                    const params = new URLSearchParams(window.location.search);
                    const editId = params.get('edit');
                    if (editId && slidesMap[editId]) {
                        this.openEdit(slidesMap[editId]);
                    }
                }
            };
        }
    </script>
@endpush
