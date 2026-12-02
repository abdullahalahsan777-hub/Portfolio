@extends('admin.layout')

@section('title', 'Manage Blog Articles')
@section('page_title', 'Articles & Insights')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Blog Articles &amp; Publications</h1>
                <p class="text-xs text-slate-400 mt-1">Manage thought leadership, case study posts, and technical articles shown across all themes.</p>
            </div>
            <a href="{{ route('admin.blog.create') }}"
                class="theme-aware-create-btn w-full sm:w-auto justify-center px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span> Write Article</span>
            </a>
        </div>

        <!-- TOP THEME FILTER COMPONENT (Select2 / Selectpicker / AngularJS Style) -->
        @include('admin.components.theme-filter')

        @php
            $themePosts = $posts->filter(fn($p) => $p->theme !== 'all');
            $globalPosts = $posts->filter(fn($p) => $p->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        @endphp

        <!-- 1. Active Theme Specific Articles Section -->
        <div id="activeThemeSection" data-datalist-preloader="Loading articles..." class="space-y-4">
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="blog" id="activeBlogGrid">
                @forelse($themePosts as $post)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails($post->theme);
                    @endphp
                    <div data-id="{{ $post->id }}" data-theme="{{ $post->theme }}"
                        class="rounded-3xl bg-[#09101d] border border-white/10 overflow-hidden flex flex-col justify-between shadow-xl group hover:border-indigo-500/40 transition-all duration-300">
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-900">
                            @if (!empty($post->image))
                                <a href="{{ $post->image }}" data-lightbox="admin-blog-global" data-title="{{ $post->title }}" data-alt="{{ $post->title }}" class="block w-full h-full group/img">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-600 font-mono text-xs">No Cover Image</div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-black/70 backdrop-blur-md text-indigo-300 border border-white/10">
                                    {{ $post->category }}
                                </span>

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-black/80 backdrop-blur border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            @if (!$post->is_published)
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-amber-500/80 text-black">
                                    Draft
                                </span>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center gap-2 text-[11px] font-mono text-slate-400 mb-2">
                                    <span>{{ $post->date }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->read_time }}</span>
                                </div>
                                <h3 class="text-base font-bold text-white leading-snug line-clamp-2 hover:text-indigo-300 transition-colors">
                                    {{ $post->title }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>

                            <!-- Author Dossier Pill -->
                            <div class="flex items-center gap-2.5 pt-3 border-t border-white/5">
                                @if (!empty($post->author_avatar))
                                    <img src="{{ $post->author_avatar }}" alt="{{ $post->author }}"
                                        class="w-6 h-6 rounded-full object-cover border border-white/20 shrink-0">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-[10px] font-bold shrink-0">
                                        {{ strtoupper(substr($post->author ?: 'A', 0, 1)) }}
                                    </div>
                                @endif
                                <span class="text-xs text-slate-300 font-medium truncate">{{ $post->author }}</span>
                            </div>

                            <div class="pt-3 border-t border-white/5 flex items-center justify-between text-[11px] font-mono text-slate-400">
                                <div class="flex items-center gap-2">
                                    <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                        </svg>
                                    </button>
                                    <span class="order-badge">Order: #{{ $post->sort_order }}</span>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.blog.edit', $post) }}" title="Edit"
                                        class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.blog.destroy', $post) }}" method="POST"
                                        onsubmit="return confirm('Delete this article?')">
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
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 bg-[#09101d] rounded-3xl border border-white/5 text-slate-400 text-xs">
                        No theme-specific articles published yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 2. Global Articles Section (All Themes) -->
        <div id="globalThemeSection" data-datalist-preloader="Loading global articles..." class="space-y-4 pt-6">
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-sortable-grid="blog" id="globalBlogGrid">
                @forelse($globalPosts as $post)
                    @php
                        $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                    @endphp
                    <div data-id="{{ $post->id }}" data-theme="all"
                        class="rounded-3xl bg-[#09101d] border border-white/10 overflow-hidden flex flex-col justify-between shadow-xl group hover:border-indigo-500/40 transition-all duration-300">
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-900">
                            @if (!empty($post->image))
                                <a href="{{ $post->image }}" data-lightbox="admin-blog-global" data-title="{{ $post->title }}" data-alt="{{ $post->title }}" class="block w-full h-full group/img">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-600 font-mono text-xs">No Cover Image</div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-black/70 backdrop-blur-md text-indigo-300 border border-white/10">
                                    {{ $post->category }}
                                </span>

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-black/80 backdrop-blur border {{ $themeMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                    <span>{{ $themeMeta['short'] }}</span>
                                </span>
                            </div>

                            @if (!$post->is_published)
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold bg-amber-500/80 text-black">
                                    Draft
                                </span>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center gap-2 text-[11px] font-mono text-slate-400 mb-2">
                                    <span>{{ $post->date }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->read_time }}</span>
                                </div>
                                <h3 class="text-base font-bold text-white leading-snug line-clamp-2 hover:text-indigo-300 transition-colors">
                                    {{ $post->title }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-2 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>

                            <!-- Author Dossier Pill -->
                            <div class="flex items-center gap-2.5 pt-3 border-t border-white/5">
                                @if (!empty($post->author_avatar))
                                    <img src="{{ $post->author_avatar }}" alt="{{ $post->author }}"
                                        class="w-6 h-6 rounded-full object-cover border border-white/20 shrink-0">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-indigo-500/20 text-indigo-300 flex items-center justify-center text-[10px] font-bold shrink-0">
                                        {{ strtoupper(substr($post->author ?: 'A', 0, 1)) }}
                                    </div>
                                @endif
                                <span class="text-xs text-slate-300 font-medium truncate">{{ $post->author }}</span>
                            </div>

                            <div class="pt-3 border-t border-white/5 flex items-center justify-between text-[11px] font-mono text-slate-400">
                                <div class="flex items-center gap-2">
                                    <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                        </svg>
                                    </button>
                                    <span class="order-badge">Order: #{{ $post->sort_order }}</span>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.blog.edit', $post) }}" title="Edit"
                                        class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.blog.destroy', $post) }}" method="POST"
                                        onsubmit="return confirm('Delete this article?')">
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
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 bg-[#09101d] rounded-3xl border border-white/5 text-slate-400 text-xs">
                        No global blog articles published yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
