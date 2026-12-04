@extends('admin.layout')

@section('title', 'Manage Photo Gallery')
@section('page_title', 'Photo Gallery')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Top Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white flex items-center gap-3">
                    <span
                        class="w-10 h-10 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center text-lg shadow-lg shadow-cyan-500/10 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </span>
                    <span>Photo Gallery Manager</span>
                </h1>
                <p class="text-xs text-slate-400 mt-1">
                    Manage visual showcase items across all themes with categories, home featured status, and high-res
                    Lightbox3 preview.
                </p>
            </div>
            <!-- Header Action Buttons in One Single Line -->
            <div class="flex items-center gap-2.5 shrink-0 flex-nowrap">
                <a href="{{ route('gallery') }}" target="_blank"
                    class="whitespace-nowrap shrink-0 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition-all inline-flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="whitespace-nowrap">Frontend View</span>
                </a>
                <button type="button" onclick="openGalleryCreateModal()"
                    class="whitespace-nowrap shrink-0 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-lg shadow-cyan-500/20 transition-all inline-flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="whitespace-nowrap">Add New Photo</span>
                </button>
            </div>
        </div>

        <!-- TOP THEME FILTER COMPONENT -->
        @include('admin.components.theme-filter')

        <!-- Theme-Specific Categories Bar (Clean single-line pill design, no broken layout) -->
        <div id="categoryFilterContainer" class="p-3.5 rounded-2xl bg-[#09101d] border border-white/10 shadow-lg">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-xs flex-nowrap sm:flex-wrap"
                id="categoryFilterBar">
                <span
                    class="text-[11px] font-mono text-slate-400 uppercase tracking-wider font-semibold mr-1 shrink-0 inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Categories:</span>
                </span>

                <button type="button" onclick="filterGalleryCategory('all')" id="catBtn_all"
                    class="cat-filter-btn active whitespace-nowrap shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-mono text-xs font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 transition-all">
                    <span>All</span>
                    <span id="catCount_all"
                        class="px-1.5 py-0.2 rounded-full text-[10px] bg-cyan-500/30 text-white font-mono">0</span>
                </button>

                <div id="dynamicThemeCategories" class="inline-flex items-center gap-2 shrink-0 flex-nowrap sm:flex-wrap">
                    <!-- Populated dynamically for selected theme -->
                </div>
            </div>
        </div>

        @php
            $themeGalleries = $galleries->filter(fn($g) => $g->theme !== 'all');
            $globalGalleries = $galleries->filter(fn($g) => $g->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        @endphp

        <!-- 1. Active Theme Specific Galleries Section -->
        <div id="activeThemeSection" data-datalist-preloader="Loading gallery items..." class="space-y-4">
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" data-sortable-grid="gallery" id="activeGalleriesGrid">
                @forelse($themeGalleries as $item)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($item->theme);
                        $galleryPayload = [
                            'id' => $item->id,
                            'title' => $item->title,
                            'category' => $item->category,
                            'theme' => $item->theme,
                            'image_url' => $item->image_url,
                            'raw_image_url' => $item->getRawOriginal('image_url'),
                            'is_featured' => (bool) $item->is_featured,
                            'is_active' => (bool) $item->is_active,
                        ];
                    @endphp
                    <div data-id="{{ $item->id }}" data-theme="{{ $item->theme }}" data-category="{{ $item->category }}"
                        class="gallery-admin-card rounded-2xl bg-[#09101d] border border-white/10 overflow-hidden shadow-xl flex flex-col justify-between hover:border-cyan-500/40 transition-all duration-300 group">

                        <!-- Image Showcase Area with Lightbox3 Trigger -->
                        <a href="{{ $item->image_url }}"
                            class="relative block w-full h-52 sm:h-56 bg-slate-900 overflow-hidden cursor-pointer group/img shrink-0"
                            data-lightbox="theme-{{ $item->theme }}"
                            data-title="{{ $item->title }} — {{ $item->category }}"
                            data-alt="{{ $item->title }}">

                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                class="absolute inset-0 w-full h-full object-cover block transition-transform duration-500 group-hover/img:scale-110 z-0"
                                onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'600\' height=\'400\' viewBox=\'0 0 600 400\'%3E%3Crect width=\'600\' height=\'400\' fill=\'%230b101e\'/%3E%3Ccircle cx=\'300\' cy=\'180\' r=\'40\' fill=\'%2306b6d4\' opacity=\'0.2\'/%3E%3Ctext x=\'50%25\' y=\'65%25\' text-anchor=\'middle\' fill=\'%2364748b\' font-family=\'sans-serif\' font-size=\'14\'%3EImage Preview%3C/text%3E%3C/svg%3E';">

                            <!-- Top Floating Theme Badge -->
                            <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5 flex-wrap z-10 pointer-events-none">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-black/80 backdrop-blur border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                        style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            <!-- Top Right Status Badges -->
                            <div class="absolute top-2.5 right-2.5 flex items-center gap-1 z-10 pointer-events-none">
                                @if ($item->is_featured)
                                    <span title="Featured on Home Page"
                                        class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/40 backdrop-blur flex items-center gap-1">
                                        ★ Home
                                    </span>
                                @endif
                                <span
                                    class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase {{ $item->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30' }} backdrop-blur">
                                    {{ $item->is_active ? 'Live' : 'Hidden' }}
                                </span>
                            </div>

                            <!-- Hover Lightbox3 Preview Pill -->
                            <div
                                class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity z-10 pointer-events-none bg-black/30">
                                <span
                                    class="px-3 py-1.5 rounded-full bg-cyan-500 text-black text-xs font-bold tracking-wider uppercase font-mono shadow-lg shadow-cyan-500/30 flex items-center gap-1.5 transform translate-y-2 group-hover/img:translate-y-0 transition-transform">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        <line x1="11" y1="8" x2="11" y2="14"></line>
                                        <line x1="8" y1="11" x2="14" y2="11"></line>
                                    </svg>
                                    <span>Lightbox3 View</span>
                                </span>
                            </div>

                            <!-- Image Title overlaid at bottom of image with blur background -->
                            <div
                                class="absolute bottom-0 inset-x-0 p-3 bg-gradient-to-t from-black/95 via-black/80 to-transparent backdrop-blur-md border-t border-white/10 z-10 flex flex-col gap-1">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0">
                                        {{ $item->category }}
                                    </span>
                                </div>
                                <h3 class="text-xs sm:text-sm font-bold text-white truncate drop-shadow leading-snug"
                                    title="{{ $item->title }}">
                                    {{ $item->title }}
                                </h3>
                            </div>
                        </a>

                        <!-- Footer Action Controls -->
                        <div class="p-3 bg-[#09101d] border-t border-white/5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[10px] text-slate-500">Order: #{{ $item->sort_order }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <!-- Toggle Featured -->
                                <form action="{{ route('admin.galleries.toggleFeatured', $item) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit"
                                        title="{{ $item->is_featured ? 'Remove from Home Showcase' : 'Feature on Home Showcase' }}"
                                        class="p-1.5 rounded-lg {{ $item->is_featured ? 'text-amber-400 bg-amber-500/10 hover:bg-amber-500/20' : 'text-slate-500 hover:text-amber-300 hover:bg-white/5' }} transition-all">
                                        <svg class="w-4 h-4" fill="{{ $item->is_featured ? 'currentColor' : 'none' }}"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                    </button>
                                </form>

                                <!-- Toggle Active -->
                                <form action="{{ route('admin.galleries.toggleActive', $item) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit" title="{{ $item->is_active ? 'Hide Photo' : 'Publish Photo' }}"
                                        class="p-1.5 rounded-lg {{ $item->is_active ? 'text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20' : 'text-slate-500 hover:text-emerald-300 hover:bg-white/5' }} transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $item->is_active ? 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' : 'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18' }}" />
                                        </svg>
                                    </button>
                                </form>

                                <!-- Edit -->
                                <button type="button" onclick='openGalleryEditModal(@json($galleryPayload))' title="Edit Photo"
                                    class="p-1.5 rounded-lg text-cyan-400 hover:text-white hover:bg-cyan-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>

                                <!-- Delete -->
                                <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this photo?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Photo"
                                        class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-600/30 transition-all">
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
                    <div class="col-span-full py-8 text-center text-xs text-slate-400">No theme-specific photos configured yet.</div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global Galleries Section (All Themes) -->
        <div id="globalThemeSection" data-datalist-preloader="Loading global gallery items..." class="space-y-4 pt-6">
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" data-sortable-grid="gallery" id="globalGalleriesGrid">
                @forelse($globalGalleries as $item)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                        $galleryPayload = [
                            'id' => $item->id,
                            'title' => $item->title,
                            'category' => $item->category,
                            'theme' => $item->theme,
                            'image_url' => $item->image_url,
                            'raw_image_url' => $item->getRawOriginal('image_url'),
                            'is_featured' => (bool) $item->is_featured,
                            'is_active' => (bool) $item->is_active,
                        ];
                    @endphp
                    <div data-id="{{ $item->id }}" data-theme="all" data-category="{{ $item->category }}"
                        class="gallery-admin-card rounded-2xl bg-[#09101d] border border-white/10 overflow-hidden shadow-xl flex flex-col justify-between hover:border-cyan-500/40 transition-all duration-300 group">

                        <a href="{{ $item->image_url }}"
                            class="relative block w-full h-52 sm:h-56 bg-slate-900 overflow-hidden cursor-pointer group/img shrink-0"
                            data-lightbox="theme-all"
                            data-title="{{ $item->title }} — {{ $item->category }}"
                            data-alt="{{ $item->title }}">

                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                class="absolute inset-0 w-full h-full object-cover block transition-transform duration-500 group-hover/img:scale-110 z-0"
                                onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'600\' height=\'400\' viewBox=\'0 0 600 400\'%3E%3Crect width=\'600\' height=\'400\' fill=\'%230b101e\'/%3E%3Ccircle cx=\'300\' cy=\'180\' r=\'40\' fill=\'%2306b6d4\' opacity=\'0.2\'/%3E%3Ctext x=\'50%25\' y=\'65%25\' text-anchor=\'middle\' fill=\'%2364748b\' font-family=\'sans-serif\' font-size=\'14\'%3EImage Preview%3C/text%3E%3C/svg%3E';">

                            <div class="absolute top-2.5 left-2.5 flex items-center gap-1.5 flex-wrap z-10 pointer-events-none">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-black/80 backdrop-blur border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                        style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            <div class="absolute top-2.5 right-2.5 flex items-center gap-1 z-10 pointer-events-none">
                                @if ($item->is_featured)
                                    <span title="Featured on Home Page"
                                        class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/40 backdrop-blur flex items-center gap-1">
                                        ★ Home
                                    </span>
                                @endif
                                <span
                                    class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase {{ $item->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30' }} backdrop-blur">
                                    {{ $item->is_active ? 'Live' : 'Hidden' }}
                                </span>
                            </div>

                            <div
                                class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity z-10 pointer-events-none bg-black/30">
                                <span
                                    class="px-3 py-1.5 rounded-full bg-cyan-500 text-black text-xs font-bold tracking-wider uppercase font-mono shadow-lg shadow-cyan-500/30 flex items-center gap-1.5 transform translate-y-2 group-hover/img:translate-y-0 transition-transform">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        <line x1="11" y1="8" x2="11" y2="14"></line>
                                        <line x1="8" y1="11" x2="14" y2="11"></line>
                                    </svg>
                                    <span>Lightbox3 View</span>
                                </span>
                            </div>

                            <div
                                class="absolute bottom-0 inset-x-0 p-3 bg-gradient-to-t from-black/95 via-black/80 to-transparent backdrop-blur-md border-t border-white/10 z-10 flex flex-col gap-1">
                                <div class="flex items-center justify-between gap-1.5">
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 shrink-0">
                                        {{ $item->category }}
                                    </span>
                                </div>
                                <h3 class="text-xs sm:text-sm font-bold text-white truncate drop-shadow leading-snug"
                                    title="{{ $item->title }}">
                                    {{ $item->title }}
                                </h3>
                            </div>
                        </a>

                        <div class="p-3 bg-[#09101d] border-t border-white/5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                    </svg>
                                </button>
                                <span class="order-badge font-mono text-[10px] text-slate-500">Order: #{{ $item->sort_order }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <form action="{{ route('admin.galleries.toggleFeatured', $item) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit"
                                        title="{{ $item->is_featured ? 'Remove from Home Showcase' : 'Feature on Home Showcase' }}"
                                        class="p-1.5 rounded-lg {{ $item->is_featured ? 'text-amber-400 bg-amber-500/10 hover:bg-amber-500/20' : 'text-slate-500 hover:text-amber-300 hover:bg-white/5' }} transition-all">
                                        <svg class="w-4 h-4" fill="{{ $item->is_featured ? 'currentColor' : 'none' }}"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                    </button>
                                </form>

                                <form action="{{ route('admin.galleries.toggleActive', $item) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit" title="{{ $item->is_active ? 'Hide Photo' : 'Publish Photo' }}"
                                        class="p-1.5 rounded-lg {{ $item->is_active ? 'text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20' : 'text-slate-500 hover:text-emerald-300 hover:bg-white/5' }} transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ $item->is_active ? 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' : 'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18' }}" />
                                        </svg>
                                    </button>
                                </form>

                                <button type="button" onclick='openGalleryEditModal(@json($galleryPayload))' title="Edit Photo"
                                    class="p-1.5 rounded-lg text-cyan-400 hover:text-white hover:bg-cyan-600/30 transition-all cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>

                                <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this photo?')"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete Photo"
                                        class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-600/30 transition-all">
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
                    <div class="col-span-full py-8 text-center text-xs text-slate-400">No global photos configured yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Category Filter & Reactive Theme Category Script -->
    <script>
        let currentActiveCategory = 'all';
        let currentActiveTheme = '{{ $selectedTheme ?? $activeTheme }}';

        function getCurrentFilterTheme() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('theme') || '{{ $selectedTheme ?? $activeTheme }}';
        }

        // Dynamically compute and refresh category buttons for the active/selected theme
        function refreshCategoriesForTheme(themeKey) {
            currentActiveTheme = themeKey || getCurrentFilterTheme();
            window.currentActiveTheme = currentActiveTheme;
            const cards = document.querySelectorAll('.gallery-admin-card');
            const catCounts = {};
            let totalThemeCount = 0;

            cards.forEach(card => {
                const cardTheme = (card.getAttribute('data-theme') || '').toLowerCase().trim();
                const cardCat = card.getAttribute('data-category') || 'General';

                let match = false;
                if (currentActiveTheme === 'everything') {
                    match = true;
                } else if (currentActiveTheme === 'all') {
                    match = (cardTheme === 'all');
                } else {
                    match = (cardTheme === currentActiveTheme || cardTheme === 'all');
                }

                if (match) {
                    totalThemeCount++;
                    catCounts[cardCat] = (catCounts[cardCat] || 0) + 1;
                }
            });

            // Update "All" counter
            const allCountEl = document.getElementById('catCount_all');
            if (allCountEl) allCountEl.textContent = totalThemeCount;

            // Render theme-only category pill buttons
            const container = document.getElementById('dynamicThemeCategories');
            if (!container) return;
            container.innerHTML = '';

            const sortedCats = Object.keys(catCounts).sort();
            sortedCats.forEach(cat => {
                const count = catCounts[cat];
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className =
                    'cat-filter-btn whitespace-nowrap shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-mono text-xs font-medium bg-[#060b13] text-slate-300 border border-white/10 hover:border-cyan-500/40 hover:text-white transition-all';
                btn.setAttribute('data-category', cat);
                btn.onclick = function() {
                    filterGalleryCategory(cat);
                };
                btn.innerHTML =
                    `<span>${cat}</span><span class="cat-pill-count px-1.5 py-0.2 rounded-full text-[10px] bg-white/10 text-slate-400 font-mono">${count}</span>`;
                container.appendChild(btn);
            });
        }

        // Filter cards by category within the current theme
        function filterGalleryCategory(cat) {
            currentActiveCategory = cat;
            const cards = document.querySelectorAll('.gallery-admin-card');
            const buttons = document.querySelectorAll('.cat-filter-btn');

            buttons.forEach(b => {
                b.classList.remove('bg-cyan-500/20', 'text-cyan-300', 'border-cyan-500/40', 'font-bold');
                b.classList.add('bg-[#060b13]', 'text-slate-300', 'border-white/10');
            });

            if (cat === 'all') {
                const allBtn = document.getElementById('catBtn_all');
                if (allBtn) {
                    allBtn.classList.add('bg-cyan-500/20', 'text-cyan-300', 'border-cyan-500/40', 'font-bold');
                    allBtn.classList.remove('bg-[#060b13]', 'text-slate-300', 'border-white/10');
                }
            } else {
                const activeBtn = document.querySelector(`.cat-filter-btn[data-category="${cat}"]`);
                if (activeBtn) {
                    activeBtn.classList.add('bg-cyan-500/20', 'text-cyan-300', 'border-cyan-500/40', 'font-bold');
                    activeBtn.classList.remove('bg-[#060b13]', 'text-slate-300', 'border-white/10');
                }
            }

            cards.forEach(card => {
                const cardTheme = (card.getAttribute('data-theme') || '').toLowerCase().trim();
                const cardCat = card.getAttribute('data-category');

                let themeMatch = false;
                if (currentActiveTheme === 'everything') {
                    themeMatch = true;
                } else if (currentActiveTheme === 'all') {
                    themeMatch = (cardTheme === 'all');
                } else {
                    themeMatch = (cardTheme === currentActiveTheme || cardTheme === 'all');
                }

                const catMatch = (cat === 'all' || cardCat === cat);

                if (themeMatch && catMatch) {
                    card.style.display = '';
                    card.classList.remove('hidden');
                } else {
                    card.style.display = 'none';
                    card.classList.add('hidden');
                }
            });
        }

        // Initialize and listen to theme switch
        document.addEventListener('DOMContentLoaded', function() {
            const initialTheme = getCurrentFilterTheme();
            refreshCategoriesForTheme(initialTheme);
            filterGalleryCategory('all');

            // Hook into window.selectTheme to update categories when theme changes
            if (typeof window.selectTheme === 'function') {
                const originalSelectTheme = window.selectTheme;
                window.selectTheme = function(themeKey) {
                    originalSelectTheme(themeKey);
                    refreshCategoriesForTheme(themeKey);
                    filterGalleryCategory('all');
                };
            }
        });
    </script>

    @php
        $modalCategoryOptions = collect($categories ?? \App\Models\Gallery::getCategories())
            ->merge($galleries->pluck('category'))
            ->map(fn($c) => trim((string) $c))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $modalFallbackCategory = $modalCategoryOptions->first() ?? 'Architecture & Systems';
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

    <!-- Unified Alpine.js + Select2 Create / Edit Gallery Photo Modal -->
    <div id="galleryModal" x-data="galleryModalController()" x-cloak x-show="open"
        @open-gallery-create.window="openCreate($event.detail || {})"
        @open-gallery-edit.window="openEdit($event.detail || {})"
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 bg-black/80 backdrop-blur-md">
        <div id="galleryModalDialog" x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-3xl max-h-[96vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <!-- Modal Top Highlight Rim -->
            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-5 py-3 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div
                        class="w-9 h-9 rounded-xl bg-cyan-500/15 border border-cyan-500/30 text-cyan-400 flex items-center justify-center shrink-0">
                        <svg x-show="mode === 'create'" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <svg x-show="mode === 'edit'" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="galleryModalTitle" x-text="modalTitle" class="text-sm sm:text-base font-extrabold text-white truncate"></h2>
                        <p id="galleryModalSubtitle" x-text="modalSubtitle" class="text-[11px] font-mono text-slate-400 truncate"></p>
                    </div>
                </div>

                <button type="button" @click="closeModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body & Form (Ordered: Image Upload -> Title -> Category & Display Theme -> Options) -->
            <form id="galleryModalForm" :action="formAction" method="POST" enctype="multipart/form-data" class="p-4 sm:p-5 space-y-3.5">
                @csrf
                <input type="hidden" name="_method" :value="formMethod">
                <input type="hidden" name="_gallery_modal_mode" :value="mode">
                <input type="hidden" name="_gallery_edit_id" :value="editId">

                @if ($errors->any())
                    <div class="p-3 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 space-y-1">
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

                <!-- 1. Photo Asset Upload & Live Lightbox3 Preview (First) -->
                <div class="p-3.5 rounded-2xl bg-[#060b13] border border-white/10 space-y-2.5">
                    <div class="flex items-center justify-between pb-1.5 border-b border-white/5">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                            <label class="text-[11px] font-mono font-bold uppercase tracking-wider text-cyan-300">
                                Photo Asset (High-Resolution)
                            </label>
                        </div>
                        <span class="text-[10px] font-mono text-slate-500">Max 10MB &bull; Click preview for Lightbox3</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                        <!-- Preview Box -->
                        <div class="md:col-span-4">
                            <a :href="previewSrc || '#'"
                                :data-lightbox="previewSrc ? 'gallery-modal-preview' : null"
                                :data-title="title || 'Gallery Photo Preview'"
                                @click="if (!previewSrc) $event.preventDefault()"
                                class="relative w-full h-32 sm:h-36 rounded-xl bg-[#09101d] border border-white/10 flex items-center justify-center overflow-hidden group shadow-inner"
                                :class="previewSrc ? 'cursor-pointer' : 'cursor-default'">
                                <span x-text="previewBadge"
                                    class="absolute top-1.5 left-1.5 z-10 px-2 py-0.5 rounded text-[9px] font-mono font-bold bg-black/75 text-cyan-300 backdrop-blur border border-white/10">
                                </span>

                                <img x-show="previewSrc" :src="previewSrc" alt="Gallery Preview"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

                                <div x-show="previewSrc"
                                    class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/40 z-10 pointer-events-none">
                                    <span class="px-2.5 py-1 rounded-full bg-cyan-500 text-black text-[10px] font-bold tracking-wider uppercase font-mono shadow-lg">
                                        Lightbox3
                                    </span>
                                </div>

                                <div x-show="!previewSrc" class="text-center p-3 space-y-1.5">
                                    <svg class="w-8 h-8 mx-auto text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[10px] font-mono text-slate-500 block">Preview appears here</span>
                                </div>
                            </a>
                        </div>

                        <!-- File Upload & URL Inputs -->
                        <div class="md:col-span-8 space-y-2">
                            <div>
                                <label for="galleryModalFileInput" class="block text-[11px] font-mono text-slate-300 font-semibold mb-1">
                                    <span x-text="mode === 'edit' ? 'Replace Image File' : 'Upload File (Recommended)'"></span>
                                </label>
                                <input type="file" id="galleryModalFileInput" name="image_file" accept="image/*"
                                    x-ref="fileInput"
                                    @change="handleFileChange($event)"
                                    class="w-full px-3 py-1.5 rounded-xl bg-[#0c1424] border border-white/10 text-slate-300 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cyan-600/30 file:text-cyan-300 hover:file:bg-cyan-600/50 cursor-pointer">
                                @error('image_file')
                                    <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="h-px bg-white/10 flex-1"></span>
                                <span class="text-[9px] font-mono uppercase text-slate-500">OR Image Path / URL</span>
                                <span class="h-px bg-white/10 flex-1"></span>
                            </div>

                            <div>
                                <label for="galleryModalImageUrl" class="block text-[11px] font-mono text-slate-300 font-semibold mb-1">
                                    External Image URL / Asset Path
                                </label>
                                <input type="text" id="galleryModalImageUrl" name="image_url"
                                    x-model="imageUrlInput"
                                    @input="handleUrlInput()"
                                    placeholder="https://images.unsplash.com/photo-..."
                                    class="w-full px-3.5 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-white text-xs font-mono placeholder:text-slate-500 focus:outline-none focus:border-cyan-500">
                                @error('image_url')
                                    <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Title -->
                <div>
                    <label for="galleryModalTitleInput" class="block text-xs font-mono text-slate-300 font-semibold mb-1">
                        Photo Title *
                    </label>
                    <input type="text" id="galleryModalTitleInput" name="title" x-model="title" x-ref="titleInput" required maxlength="180"
                        placeholder="e.g. High-Concurrency Server Architecture Schema"
                        class="w-full px-4 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    @error('title')
                        <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Category & Display Theme (Selected) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    <!-- Category Select2 (Select or Type New) -->
                    <div>
                        <label for="galleryModalCategorySelect" class="block text-xs font-mono text-slate-300 font-semibold mb-1">
                            Category * (Select or Type New)
                        </label>
                        <div class="relative custom-category-wrapper">
                            <select name="category" id="galleryModalCategorySelect" required
                                class="no-select2 w-full px-4 py-2 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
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
                        <div class="flex items-center justify-between mb-1">
                            <label for="galleryModalTheme" class="block text-xs font-mono text-slate-300 font-semibold">
                                Display Theme *
                            </label>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-400">
                                <span class="w-2 h-2 rounded-full" :style="'background-color: ' + activeThemeColor"></span>
                                <span x-text="theme"></span>
                            </span>
                        </div>
                        <div class="relative custom-category-wrapper">
                            <select id="galleryModalTheme" name="theme" required
                                class="no-select2 w-full px-4 py-2 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                                data-placeholder="Select display theme...">
                                @foreach ($modalThemesList as $tKey => $tData)
                                    <option value="{{ $tKey }}" data-color="{{ $tData['color'] }}"
                                        {{ ($selectedTheme ?? $activeTheme) === $tKey ? 'selected' : '' }}>
                                        {{ $tData['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('theme')
                            <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 4. Others: Toggles (Featured & Active) -->
                <div class="flex flex-wrap items-center gap-5 px-4 py-2.5 rounded-xl bg-[#0c1424]/70 border border-white/10">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" x-model="isFeatured"
                            class="w-4 h-4 rounded text-cyan-600 focus:ring-cyan-500 bg-black/40 border-white/20">
                        <span class="text-xs font-mono text-slate-300 font-bold flex items-center gap-1.5">
                            <span class="text-amber-400">★</span> Feature on Home Page Gallery Section
                        </span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" x-model="isActive"
                            class="w-4 h-4 rounded text-cyan-600 focus:ring-cyan-500 bg-black/40 border-white/20">
                        <span class="text-xs font-mono text-slate-300 font-bold">
                            Publish to Live Gallery
                        </span>
                    </label>
                </div>

                <!-- Modal Footer Actions -->
                <div class="pt-3 flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5 border-t border-white/10">
                    <button type="button" @click="closeModal()"
                        class="w-full sm:w-auto px-5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" x-text="submitLabel"
                        class="w-full sm:w-auto px-7 py-2 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-lg shadow-cyan-500/20 transition-all cursor-pointer">
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $galleriesByIdMap = $galleries->keyBy('id')->map(fn($g) => [
            'id' => $g->id,
            'title' => $g->title,
            'category' => $g->category,
            'theme' => $g->theme,
            'image_url' => $g->image_url,
            'raw_image_url' => $g->getRawOriginal('image_url'),
            'is_featured' => (bool) $g->is_featured,
            'is_active' => (bool) $g->is_active,
        ]);
        $activeDefaultThemeValue = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();
        $oldThemeFallback = old('theme', $activeDefaultThemeValue);
        $oldCategoryFallback = old('category', $modalFallbackCategory);
        $oldTitleVal = old('title', '');
        $oldImageUrlVal = old('image_url', '');
        $oldIsFeaturedVal = (bool) old('is_featured', false);
        $oldIsActiveVal = (bool) old('is_active', true);
        $oldModalModeVal = old('_gallery_modal_mode', 'create');
        $oldEditIdVal = old('_gallery_edit_id');
        $modalThemeColorsMap = collect($modalThemesList)->mapWithKeys(fn($item, $k) => [$k => $item['color']]);
    @endphp
    <script>
        (function() {
            const storeUrl = "{{ route('admin.galleries.store') }}";
            const updateUrlTemplate = "{{ route('admin.galleries.update', '__ID__') }}";
            const defaultActiveTheme = "{{ $activeDefaultThemeValue }}";
            const fallbackCategory = @json($modalFallbackCategory);
            const galleriesById = @json($galleriesByIdMap);
            const themeColorsMap = @json($modalThemeColorsMap);

            function getSelectedGalleryTheme() {
                const candidate = window.currentActiveTheme || new URLSearchParams(window.location.search).get('theme');
                if (candidate && candidate !== 'everything' && themeColorsMap[candidate]) return candidate;
                return defaultActiveTheme;
            }

            window.galleryModalController = function() {
                return {
                    open: false,
                    mode: 'create',
                    editId: '',
                    title: '',
                    theme: defaultActiveTheme,
                    category: fallbackCategory,
                    imageUrlInput: '',
                    previewSrc: '',
                    previewBadge: 'No Photo Selected',
                    isFeatured: false,
                    isActive: true,

                    get activeThemeColor() {
                        return themeColorsMap[this.theme] || '#06b6d4';
                    },
                    get modalTitle() {
                        return this.mode === 'edit'
                            ? ('Edit Photo: ' + (this.title || ''))
                            : 'Upload Gallery Photo';
                    },
                    get modalSubtitle() {
                        return this.mode === 'edit'
                            ? 'Update photo asset, category, display theme, and visibility'
                            : 'Add a high-resolution photo to your gallery showcase';
                    },
                    get submitLabel() {
                        return this.mode === 'edit' ? 'Update Photo' : 'Save Photo';
                    },
                    get formAction() {
                        return (this.mode === 'edit' && this.editId)
                            ? updateUrlTemplate.replace('__ID__', this.editId)
                            : storeUrl;
                    },
                    get formMethod() {
                        return this.mode === 'edit' ? 'PUT' : 'POST';
                    },

                    handleFileChange(event) {
                        const input = event.target;
                        if (input && input.files && input.files[0]) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.previewSrc = e.target.result;
                                this.previewBadge = this.mode === 'edit' ? 'Selected Replacement' : 'Selected File';
                            };
                            reader.readAsDataURL(input.files[0]);
                        }
                    },

                    handleUrlInput() {
                        const val = (this.imageUrlInput || '').trim();
                        if (val.length > 4) {
                            if (val.startsWith('http://') || val.startsWith('https://') || val.startsWith('/')) {
                                this.previewSrc = val;
                            } else {
                                this.previewSrc = '/' + val.replace(/^\/+/, '');
                            }
                            this.previewBadge = this.mode === 'edit' ? 'Updated Asset URL' : 'Remote URL';
                        } else if (this.mode === 'create') {
                            this.previewSrc = '';
                            this.previewBadge = 'No Photo Selected';
                        }
                    },

                    initSelect2Fields() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;

                        const self = this;
                        const $modal = jQuery('#galleryModal');
                        const $themeEl = jQuery('#galleryModalTheme');
                        const $catEl = jQuery('#galleryModalCategorySelect');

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
                                const dropdownEl = document.querySelector('#galleryModal .select2-dropdown');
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
                                const dropdownEl = document.querySelector('#galleryModal .select2-dropdown');
                                if (dropdownEl) dropdownEl.style.zIndex = '9999';
                            });
                        }
                    },

                    syncSelect2Values() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;

                        const $themeEl = jQuery('#galleryModalTheme');
                        if ($themeEl.length) {
                            $themeEl.val(this.theme).trigger('change.select2');
                        }

                        const $catEl = jQuery('#galleryModalCategorySelect');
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
                        this.theme = (prefill && prefill.theme) || getSelectedGalleryTheme();
                        this.category = (prefill && prefill.category) || fallbackCategory;
                        this.imageUrlInput = (prefill && prefill.raw_image_url) || '';
                        this.previewSrc = (prefill && prefill.image_url) || '';
                        this.previewBadge = this.previewSrc ? 'Selected URL' : 'No Photo Selected';
                        this.isFeatured = prefill && typeof prefill.is_featured === 'boolean' ? prefill.is_featured : false;
                        this.isActive = prefill && typeof prefill.is_active === 'boolean' ? prefill.is_active : true;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    openEdit(item) {
                        if (!item || !item.id) return;
                        this.mode = 'edit';
                        this.editId = String(item.id);
                        this.title = item.title || '';
                        this.theme = item.theme || defaultActiveTheme;
                        this.category = item.category || fallbackCategory;
                        this.imageUrlInput = item.raw_image_url || '';
                        this.previewSrc = item.image_url || '';
                        this.previewBadge = this.previewSrc ? 'Current Asset' : 'No Photo Selected';
                        this.isFeatured = Boolean(item.is_featured);
                        this.isActive = item.is_active !== undefined ? Boolean(item.is_active) : true;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                            this.initSelect2Fields();
                            this.syncSelect2Values();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    closeModal() {
                        this.open = false;
                        document.body.classList.remove('overflow-hidden');
                        if (typeof jQuery !== 'undefined') {
                            if (jQuery('#galleryModalTheme').hasClass('select2-hidden-accessible')) {
                                jQuery('#galleryModalTheme').select2('close');
                            }
                            if (jQuery('#galleryModalCategorySelect').hasClass('select2-hidden-accessible')) {
                                jQuery('#galleryModalCategorySelect').select2('close');
                            }
                        }
                    },

                    init() {
                        this.$nextTick(() => this.initSelect2Fields());
                    }
                };
            };

            window.openGalleryCreateModal = function(prefill) {
                window.dispatchEvent(new CustomEvent('open-gallery-create', { detail: prefill || {} }));
            };

            window.openGalleryEditModal = function(item) {
                window.dispatchEvent(new CustomEvent('open-gallery-edit', { detail: item || {} }));
            };

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    const oldMode = @json($oldModalModeVal);
                    const oldEditId = @json($oldEditIdVal);
                    const existingItem = oldEditId && galleriesById[oldEditId] ? galleriesById[oldEditId] : null;
                    const oldPayload = {
                        id: oldEditId,
                        title: @json($oldTitleVal),
                        theme: @json($oldThemeFallback),
                        category: @json($oldCategoryFallback),
                        raw_image_url: @json($oldImageUrlVal),
                        image_url: existingItem ? existingItem.image_url : '',
                        is_featured: @json($oldIsFeaturedVal),
                        is_active: @json($oldIsActiveVal),
                    };
                    setTimeout(() => {
                        if (oldMode === 'edit' && oldEditId) {
                            window.openGalleryEditModal(oldPayload);
                        } else {
                            window.openGalleryCreateModal(oldPayload);
                        }
                    }, 50);
                @else
                    const urlParams = new URLSearchParams(window.location.search);
                    const modalParam = urlParams.get('modal');
                    const editParam = urlParams.get('edit');
                    if (modalParam === 'create') {
                        setTimeout(() => window.openGalleryCreateModal(), 50);
                    } else if (editParam && galleriesById[editParam]) {
                        setTimeout(() => window.openGalleryEditModal(galleriesById[editParam]), 50);
                    }
                @endif
            });
        })();
    </script>
@endpush
