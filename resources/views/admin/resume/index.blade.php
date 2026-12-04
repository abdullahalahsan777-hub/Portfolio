@extends('admin.layout')

@section('title', 'Manage Resume')
@section('page_title', 'Education & Experience')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="space-y-6">

        <!-- Top Action Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-white">Resume & Career History</h1>
                <p class="text-xs text-slate-400 mt-1">Manage Education milestones and Work Experience timeline entries shown on the frontend.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                <button type="button" onclick="openEducationCreateModal()"
                    class="justify-center px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-violet-600 hover:bg-violet-500 text-white shadow-lg shadow-violet-600/25 transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>+ Add Education</span>
                </button>
                <button type="button" onclick="openExperienceCreateModal()"
                    class="justify-center px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/25 transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>+ Add Experience</span>
                </button>
            </div>
        </div>

        <!-- TOP THEME FILTER COMPONENT (Select2 / Selectpicker / AngularJS Style) -->
        @include('admin.components.theme-filter')

        @php
            $themeEdu = $education->filter(fn($e) => $e->theme !== 'all');
            $globalEdu = $education->filter(fn($e) => $e->theme === 'all');
            $themeExp = $experience->filter(fn($e) => $e->theme !== 'all');
            $globalExp = $experience->filter(fn($e) => $e->theme === 'all');
            $selectedThemeMeta = \App\Models\SiteSetting::getThemeDetails($selectedTheme ?? \App\Models\SiteSetting::getActiveTheme());
        @endphp

        <!-- Main 2-Column Grid (Education on Left, Experience on Right) -->
        <div id="resumeDatalistSection" data-datalist-preloader="Loading resume timeline..." class="grid grid-cols-1 lg:grid-cols-2 gap-8 rounded-3xl">

            <!-- Column 1: Education Section -->
            <div class="space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-violet-600/20 text-violet-400 border border-violet-500/30 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-white">Education Milestones</h2>
                            <span class="text-[11px] font-mono text-slate-400">Degrees, Diplomas &amp; Certifications</span>
                        </div>
                    </div>
                    <button type="button" onclick="openEducationCreateModal()"
                        class="text-xs text-violet-400 hover:text-violet-300 font-mono cursor-pointer">+ Add</button>
                </div>

                <!-- Theme Education Sub-group -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 font-mono pb-1 border-b border-white/5">
                        <span class="text-violet-300 font-bold">Theme Education</span>
                        <span class="text-[10px]">Drag to reorder</span>
                    </div>

                    <div class="space-y-3" data-sortable-grid="resume" id="activeEduList">
                        @forelse($themeEdu as $edu)
                            @php
                                $themeMeta = \App\Models\SiteSetting::getThemeDetails($edu->theme);
                                $eduPayload = [
                                    'id' => $edu->id,
                                    'type' => 'education',
                                    'title' => $edu->title,
                                    'institution' => $edu->institution,
                                    'period' => $edu->period,
                                    'grade' => $edu->grade,
                                    'description' => $edu->description,
                                    'theme' => $edu->theme,
                                ];
                            @endphp
                            <div data-id="{{ $edu->id }}" data-theme="{{ $edu->theme }}"
                                class="p-5 rounded-2xl bg-[#09101d] border border-white/10 hover:border-violet-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg relative group">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                            <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 inline-block">{{ $edu->period }}</span>
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[9px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                                <span>{{ $themeMeta['short'] }}</span>
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-bold text-white">{{ $edu->title }}</h3>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $edu->institution }}</p>
                                    </div>
                                    @if (!empty($edu->grade))
                                        <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 shrink-0">{{ $edu->grade }}</span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                            </svg>
                                        </button>
                                        <span class="order-badge text-slate-400">Order: #{{ $edu->sort_order }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick='openEducationEditModal(@json($eduPayload))' title="Edit"
                                            class="p-1.5 rounded-lg text-violet-400 hover:text-white hover:bg-violet-600/30 transition-all cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.resume.destroy', $edu) }}" method="POST"
                                            onsubmit="return confirm('Delete this education entry?')">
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
                            <div class="p-6 text-center bg-[#09101d] rounded-2xl border border-white/5 text-xs text-slate-400">
                                No theme education records yet.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Global Education Sub-group -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 font-mono pb-1 border-b border-white/5">
                        <span class="text-indigo-300 font-bold">Global Education (All Themes)</span>
                        <span class="text-[10px]">Drag to reorder</span>
                    </div>

                    <div class="space-y-3" data-sortable-grid="resume" id="globalEduList">
                        @forelse($globalEdu as $edu)
                            @php
                                $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                                $eduPayload = [
                                    'id' => $edu->id,
                                    'type' => 'education',
                                    'title' => $edu->title,
                                    'institution' => $edu->institution,
                                    'period' => $edu->period,
                                    'grade' => $edu->grade,
                                    'description' => $edu->description,
                                    'theme' => $edu->theme,
                                ];
                            @endphp
                            <div data-id="{{ $edu->id }}" data-theme="all"
                                class="p-5 rounded-2xl bg-[#09101d] border border-white/10 hover:border-violet-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg relative group">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                            <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-violet-500/20 text-violet-300 border border-violet-500/30 inline-block">{{ $edu->period }}</span>
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[9px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                                <span>{{ $themeMeta['short'] }}</span>
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-bold text-white">{{ $edu->title }}</h3>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $edu->institution }}</p>
                                    </div>
                                    @if (!empty($edu->grade))
                                        <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 shrink-0">{{ $edu->grade }}</span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                            </svg>
                                        </button>
                                        <span class="order-badge text-slate-400">Order: #{{ $edu->sort_order }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick='openEducationEditModal(@json($eduPayload))' title="Edit"
                                            class="p-1.5 rounded-lg text-violet-400 hover:text-white hover:bg-violet-600/30 transition-all cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.resume.destroy', $edu) }}" method="POST"
                                            onsubmit="return confirm('Delete this education entry?')">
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
                            <div class="p-6 text-center bg-[#09101d] rounded-2xl border border-white/5 text-xs text-slate-400">
                                No global education records yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Column 2: Experience Section -->
            <div class="space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-white">Work Experience</h2>
                            <span class="text-[11px] font-mono text-slate-400">Career Positions &amp; Key Roles</span>
                        </div>
                    </div>
                    <button type="button" onclick="openExperienceCreateModal()"
                        class="text-xs text-indigo-400 hover:text-indigo-300 font-mono cursor-pointer">+ Add</button>
                </div>

                <!-- Theme Experience Sub-group -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 font-mono pb-1 border-b border-white/5">
                        <span class="text-indigo-300 font-bold">Theme Experience</span>
                        <span class="text-[10px]">Drag to reorder</span>
                    </div>

                    <div class="space-y-3" data-sortable-grid="resume" id="activeExpList">
                        @forelse($themeExp as $exp)
                            @php
                                $themeMeta = \App\Models\SiteSetting::getThemeDetails($exp->theme);
                                $expPayload = [
                                    'id' => $exp->id,
                                    'type' => 'experience',
                                    'title' => $exp->title,
                                    'company' => $exp->company,
                                    'period' => $exp->period,
                                    'grade' => $exp->grade,
                                    'description' => $exp->description,
                                    'theme' => $exp->theme,
                                ];
                            @endphp
                            <div data-id="{{ $exp->id }}" data-theme="{{ $exp->theme }}"
                                class="p-5 rounded-2xl bg-[#09101d] border border-white/10 hover:border-indigo-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg relative group">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                            <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 inline-block">{{ $exp->period }}</span>
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[9px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                                <span>{{ $themeMeta['short'] }}</span>
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-bold text-white">{{ $exp->title }}</h3>
                                        <p class="text-xs font-semibold text-slate-300 mt-0.5">{{ $exp->company }}</p>
                                    </div>
                                </div>

                                @if (!empty($exp->description))
                                    <div class="text-xs text-slate-400 leading-relaxed max-h-24 overflow-y-auto">{!! $exp->description !!}</div>
                                @endif

                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                            </svg>
                                        </button>
                                        <span class="order-badge text-slate-400">Order: #{{ $exp->sort_order }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick='openExperienceEditModal(@json($expPayload))' title="Edit"
                                            class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.resume.destroy', $exp) }}" method="POST"
                                            onsubmit="return confirm('Delete this experience entry?')">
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
                            <div class="p-6 text-center bg-[#09101d] rounded-2xl border border-white/5 text-xs text-slate-400">
                                No theme experience records yet.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Global Experience Sub-group -->
                <div class="space-y-2 pt-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 font-mono pb-1 border-b border-white/5">
                        <span class="text-indigo-300 font-bold">Global Experience (All Themes)</span>
                        <span class="text-[10px]">Drag to reorder</span>
                    </div>

                    <div class="space-y-3" data-sortable-grid="resume" id="globalExpList">
                        @forelse($globalExp as $exp)
                            @php
                                $themeMeta = \App\Models\SiteSetting::getThemeDetails('all');
                                $expPayload = [
                                    'id' => $exp->id,
                                    'type' => 'experience',
                                    'title' => $exp->title,
                                    'company' => $exp->company,
                                    'period' => $exp->period,
                                    'grade' => $exp->grade,
                                    'description' => $exp->description,
                                    'theme' => $exp->theme,
                                ];
                            @endphp
                            <div data-id="{{ $exp->id }}" data-theme="all"
                                class="p-5 rounded-2xl bg-[#09101d] border border-white/10 hover:border-indigo-500/40 transition-all duration-300 flex flex-col justify-between space-y-3 shadow-lg relative group">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap mb-1.5">
                                            <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 inline-block">{{ $exp->period }}</span>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-mono font-bold border {{ $themeMeta['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $themeMeta['color'] }}"></span>
                                                <span>{{ $themeMeta['short'] }}</span>
                                            </span>
                                        </div>
                                        <h3 class="text-sm font-bold text-white">{{ $exp->title }}</h3>
                                        <p class="text-xs font-semibold text-slate-300 mt-0.5">{{ $exp->company }}</p>
                                    </div>
                                </div>

                                @if (!empty($exp->description))
                                    <div class="text-xs text-slate-400 leading-relaxed max-h-24 overflow-y-auto">{!! $exp->description !!}</div>
                                @endif

                                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 pt-2 border-t border-white/5">
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="drag-handle p-1 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-all cursor-grab active:cursor-grabbing" title="Drag to reorder">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-12a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"></path>
                                            </svg>
                                        </button>
                                        <span class="order-badge text-slate-400">Order: #{{ $exp->sort_order }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick='openExperienceEditModal(@json($expPayload))' title="Edit"
                                            class="p-1.5 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-600/30 transition-all cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.resume.destroy', $exp) }}" method="POST"
                                            onsubmit="return confirm('Delete this experience entry?')">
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
                            <div class="p-6 text-center bg-[#09101d] rounded-2xl border border-white/5 text-xs text-slate-400">
                                No global experience records yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

    </div>

    @php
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

    <!-- 1. Education Milestones Popup Modal (Dedicated Fields + Alpine.js + Select2 Display Theme) -->
    <div id="educationModal" x-data="resumeEducationModalController()" x-cloak x-show="open"
        @open-education-create.window="openCreate($event.detail || {})"
        @open-education-edit.window="openEdit($event.detail || {})"
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        role="dialog" aria-modal="true" aria-labelledby="educationModalTitle"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
        <div id="educationModalDialog" x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-violet-400/60 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 py-4 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-violet-500/15 border border-violet-500/30 text-violet-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="educationModalTitle" x-text="modalTitle" class="text-base sm:text-lg font-extrabold text-white truncate"></h2>
                        <p x-text="modalSubtitle" class="text-[11px] font-mono text-slate-400 truncate"></p>
                    </div>
                </div>
                <button type="button" @click="closeModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="formMethod">
                <input type="hidden" name="type" value="education">
                <input type="hidden" name="_resume_modal_type" value="education">
                <input type="hidden" name="_resume_modal_mode" :value="mode">
                <input type="hidden" name="_resume_edit_id" :value="editId">

                @if ($errors->any() && old('_resume_modal_type') === 'education')
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                        <div class="font-bold">Validation Error</div>
                        <ul class="list-disc list-inside text-[11px] font-mono text-rose-300/90 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Degree / Certificate Title -->
                    <div>
                        <label for="eduModalTitle" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Degree / Certificate Title *
                        </label>
                        <input type="text" id="eduModalTitle" name="title" x-model="title" x-ref="titleInput" required maxlength="150"
                            placeholder="e.g. Higher Secondary Certificate (HSC)"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/40 transition-all">
                    </div>

                    <!-- Institution / College / University -->
                    <div>
                        <label for="eduModalInstitution" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Institution / College / University *
                        </label>
                        <input type="text" id="eduModalInstitution" name="institution" x-model="organization" required maxlength="150"
                            placeholder="e.g. Sherpur Govt. University College"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/40 transition-all">
                    </div>

                    <!-- Passing Year / Period -->
                    <div>
                        <label for="eduModalPeriod" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Passing Year / Completion Period *
                        </label>
                        <input type="text" id="eduModalPeriod" name="period" x-model="period" required maxlength="100"
                            placeholder="e.g. 2017 - 2021 or Completed in 2010"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/40 transition-all">
                    </div>

                    <!-- Level / Certificate / Grade -->
                    <div>
                        <label for="eduModalGrade" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Grade / Certificate Level (Optional)
                        </label>
                        <input type="text" id="eduModalGrade" name="grade" x-model="grade" maxlength="100"
                            placeholder="e.g. CGPA 3.85 or NSDA Level-3"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/40 transition-all">
                    </div>

                    <!-- Display Theme (Select2 + Alpine Sync) -->
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="eduModalTheme" class="block text-xs font-mono text-slate-300 font-semibold">
                                Display Theme *
                            </label>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-400">
                                <span class="w-2 h-2 rounded-full" :style="'background-color: ' + activeThemeColor"></span>
                                <span x-text="theme"></span>
                            </span>
                        </div>
                        <div class="relative custom-category-wrapper">
                            <select id="eduModalTheme" name="theme" required
                                class="no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                                data-placeholder="Select display theme...">
                                @foreach ($modalThemesList as $tKey => $tData)
                                    <option value="{{ $tKey }}" data-color="{{ $tData['color'] }}">{{ $tData['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Fresh Textarea Overview (rows=4, No Summernote) -->
                    <div class="md:col-span-2">
                        <label for="eduModalDescription" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Course Overview / Academic Notes (Optional)
                        </label>
                        <textarea id="eduModalDescription" name="description" x-model="description" rows="4"
                            placeholder="Enter major subjects, honors, or coursework notes..."
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500/40 transition-all leading-relaxed resize-y"></textarea>
                    </div>
                </div>

                <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-white/10">
                    <button type="button" @click="closeModal()"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" x-text="submitLabel"
                        class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-violet-600 hover:bg-violet-500 text-white shadow-lg shadow-violet-600/30 transition-all cursor-pointer">
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Work Experience Popup Modal (Dedicated Fields + Alpine.js + Select2 Display Theme) -->
    <div id="experienceModal" x-data="resumeExperienceModalController()" x-cloak x-show="open"
        @open-experience-create.window="openCreate($event.detail || {})"
        @open-experience-edit.window="openEdit($event.detail || {})"
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        role="dialog" aria-modal="true" aria-labelledby="experienceModalTitle"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
        <div id="experienceModalDialog" x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-3xl bg-[#09101d] border border-white/10 shadow-[0_24px_70px_rgba(0,0,0,0.85)]">

            <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/60 to-transparent"></div>

            <!-- Modal Header -->
            <div class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 py-4 bg-[#09101d]/95 backdrop-blur-xl border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="experienceModalTitle" x-text="modalTitle" class="text-base sm:text-lg font-extrabold text-white truncate"></h2>
                        <p x-text="modalSubtitle" class="text-[11px] font-mono text-slate-400 truncate"></p>
                    </div>
                </div>
                <button type="button" @click="closeModal()" title="Close Modal"
                    class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="formMethod">
                <input type="hidden" name="type" value="experience">
                <input type="hidden" name="_resume_modal_type" value="experience">
                <input type="hidden" name="_resume_modal_mode" :value="mode">
                <input type="hidden" name="_resume_edit_id" :value="editId">

                @if ($errors->any() && old('_resume_modal_type') === 'experience')
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300 space-y-1">
                        <div class="font-bold">Validation Error</div>
                        <ul class="list-disc list-inside text-[11px] font-mono text-rose-300/90 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Job Title / Designation -->
                    <div>
                        <label for="expModalTitle" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Job Title / Designation *
                        </label>
                        <input type="text" id="expModalTitle" name="title" x-model="title" x-ref="titleInput" required maxlength="150"
                            placeholder="e.g. Senior Laravel Developer"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    </div>

                    <!-- Company / Organization -->
                    <div>
                        <label for="expModalCompany" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Company / Organization (Location) *
                        </label>
                        <input type="text" id="expModalCompany" name="company" x-model="organization" required maxlength="150"
                            placeholder="e.g. Devzet LLC (Dhaka)"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    </div>

                    <!-- Employment Duration / Period -->
                    <div>
                        <label for="expModalPeriod" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Employment Duration / Period *
                        </label>
                        <input type="text" id="expModalPeriod" name="period" x-model="period" required maxlength="100"
                            placeholder="e.g. 2023 - Present"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    </div>

                    <!-- Role Specialization / Level -->
                    <div>
                        <label for="expModalGrade" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Seniority / Role Tag (Optional)
                        </label>
                        <input type="text" id="expModalGrade" name="grade" x-model="grade" maxlength="100"
                            placeholder="e.g. Full-Time or Technical Lead"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    </div>

                    <!-- Display Theme (Select2 + Alpine Sync) -->
                    <div class="md:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="expModalTheme" class="block text-xs font-mono text-slate-300 font-semibold">
                                Display Theme *
                            </label>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-400">
                                <span class="w-2 h-2 rounded-full" :style="'background-color: ' + activeThemeColor"></span>
                                <span x-text="theme"></span>
                            </span>
                        </div>
                        <div class="relative custom-category-wrapper">
                            <select id="expModalTheme" name="theme" required
                                class="no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                                data-placeholder="Select display theme...">
                                @foreach ($modalThemesList as $tKey => $tData)
                                    <option value="{{ $tKey }}" data-color="{{ $tData['color'] }}">{{ $tData['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Fresh Textarea Description (rows=4, No Summernote) -->
                    <div class="md:col-span-2">
                        <label for="expModalDescription" class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                            Key Responsibilities &amp; Deliverables
                        </label>
                        <textarea id="expModalDescription" name="description" x-model="description" rows="4"
                            placeholder="Summarize responsibilities, key projects, and technical impact..."
                            class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all leading-relaxed resize-y"></textarea>
                    </div>
                </div>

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
        $resumeItemsByIdMap = $education->concat($experience)->keyBy('id')->map(fn($r) => [
            'id' => $r->id,
            'type' => $r->type,
            'title' => $r->title,
            'institution' => $r->institution,
            'company' => $r->company,
            'period' => $r->period,
            'grade' => $r->grade,
            'description' => $r->description,
            'theme' => $r->theme,
        ]);
        $activeDefaultThemeValue = $activeTheme ?? \App\Models\SiteSetting::getActiveTheme();
        $oldModalTypeVal = old('_resume_modal_type', 'education');
        $oldModalModeVal = old('_resume_modal_mode', 'create');
        $oldEditIdVal = old('_resume_edit_id');
        $oldTitleVal = old('title', '');
        $oldInstitutionVal = old('institution', '');
        $oldCompanyVal = old('company', '');
        $oldPeriodVal = old('period', '');
        $oldGradeVal = old('grade', '');
        $oldDescriptionVal = old('description', '');
        $oldThemeFallback = old('theme', $activeDefaultThemeValue);
        $modalThemeColorsMap = collect($modalThemesList)->mapWithKeys(fn($item, $k) => [$k => $item['color']]);
    @endphp
    <script>
        (function() {
            const storeUrl = "{{ route('admin.resume.store') }}";
            const updateUrlTemplate = "{{ route('admin.resume.update', '__ID__') }}";
            const defaultActiveTheme = "{{ $activeDefaultThemeValue }}";
            const resumeItemsById = @json($resumeItemsByIdMap);
            const themeColorsMap = @json($modalThemeColorsMap);

            function getSelectedResumeTheme() {
                const candidate = window.currentActiveTheme || new URLSearchParams(window.location.search).get('theme');
                if (candidate && candidate !== 'everything' && themeColorsMap[candidate]) return candidate;
                return defaultActiveTheme;
            }

            function initResumeThemeSelect2(selectSelector, modalSelector, controller) {
                if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;
                const $el = jQuery(selectSelector);
                const $modal = jQuery(modalSelector);
                if (!$el.length || $el.hasClass('select2-hidden-accessible')) return;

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

                $el.select2({
                    width: '100%',
                    dropdownParent: $modal,
                    minimumResultsForSearch: 4,
                    placeholder: 'Select display theme...',
                    templateResult: formatThemeOption,
                    templateSelection: formatThemeOption
                });

                $el.on('change', function() {
                    controller.theme = jQuery(this).val() || defaultActiveTheme;
                });
                $el.on('select2:open', function() {
                    const dropdownEl = document.querySelector(modalSelector + ' .select2-dropdown');
                    if (dropdownEl) dropdownEl.style.zIndex = '9999';
                });
            }

            function createResumeModalController(cfg) {
                return {
                    open: false,
                    mode: 'create',
                    editId: '',
                    title: '',
                    organization: '',
                    period: '',
                    grade: '',
                    description: '',
                    theme: defaultActiveTheme,

                    get activeThemeColor() {
                        return themeColorsMap[this.theme] || cfg.fallbackColor;
                    },
                    get modalTitle() {
                        return this.mode === 'edit'
                            ? (cfg.editTitlePrefix + ': ' + (this.title || ''))
                            : cfg.createTitle;
                    },
                    get modalSubtitle() {
                        return this.mode === 'edit' ? cfg.editSubtitle : cfg.createSubtitle;
                    },
                    get submitLabel() {
                        return this.mode === 'edit' ? cfg.editSubmit : cfg.createSubmit;
                    },
                    get formAction() {
                        return (this.mode === 'edit' && this.editId)
                            ? updateUrlTemplate.replace('__ID__', this.editId)
                            : storeUrl;
                    },
                    get formMethod() {
                        return this.mode === 'edit' ? 'PUT' : 'POST';
                    },

                    syncThemeSelect2() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;
                        const $el = jQuery(cfg.themeSelector);
                        if ($el.length) {
                            $el.val(this.theme).trigger('change.select2');
                        }
                    },

                    openCreate(prefill) {
                        this.mode = 'create';
                        this.editId = '';
                        this.title = (prefill && prefill.title) || '';
                        this.organization = (prefill && (prefill.institution || prefill.company)) || '';
                        this.period = (prefill && prefill.period) || '';
                        this.grade = (prefill && prefill.grade) || '';
                        this.description = (prefill && prefill.description) || '';
                        this.theme = (prefill && prefill.theme) || getSelectedResumeTheme();
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            initResumeThemeSelect2(cfg.themeSelector, cfg.modalSelector, this);
                            this.syncThemeSelect2();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    openEdit(item) {
                        if (!item || !item.id) return;
                        this.mode = 'edit';
                        this.editId = String(item.id);
                        this.title = item.title || '';
                        this.organization = item[cfg.orgKey] || item.institution || item.company || '';
                        this.period = item.period || '';
                        this.grade = item.grade || '';
                        this.description = item.description || '';
                        this.theme = item.theme || defaultActiveTheme;
                        this.open = true;
                        document.body.classList.add('overflow-hidden');

                        this.$nextTick(() => {
                            initResumeThemeSelect2(cfg.themeSelector, cfg.modalSelector, this);
                            this.syncThemeSelect2();
                            setTimeout(() => this.$refs.titleInput?.focus(), 60);
                        });
                    },

                    closeModal() {
                        this.open = false;
                        document.body.classList.remove('overflow-hidden');
                        if (typeof jQuery !== 'undefined' && jQuery(cfg.themeSelector).hasClass('select2-hidden-accessible')) {
                            jQuery(cfg.themeSelector).select2('close');
                        }
                    },

                    init() {
                        this.$nextTick(() => initResumeThemeSelect2(cfg.themeSelector, cfg.modalSelector, this));
                    }
                };
            }

            window.resumeEducationModalController = function() {
                return createResumeModalController({
                    modalSelector: '#educationModal',
                    themeSelector: '#eduModalTheme',
                    orgKey: 'institution',
                    fallbackColor: '#8b5cf6',
                    createTitle: 'Create Education Milestone',
                    editTitlePrefix: 'Edit Education',
                    createSubtitle: 'Add a degree, diploma, or academic certification',
                    editSubtitle: 'Update academic degree, institution, period, and grade',
                    createSubmit: 'Save Education',
                    editSubmit: 'Update Education',
                });
            };

            window.resumeExperienceModalController = function() {
                return createResumeModalController({
                    modalSelector: '#experienceModal',
                    themeSelector: '#expModalTheme',
                    orgKey: 'company',
                    fallbackColor: '#06b6d4',
                    createTitle: 'Create Work Experience',
                    editTitlePrefix: 'Edit Experience',
                    createSubtitle: 'Add an employment role, duration, and deliverables',
                    editSubtitle: 'Update job role, company, period, and responsibilities',
                    createSubmit: 'Save Experience',
                    editSubmit: 'Update Experience',
                });
            };

            window.openEducationCreateModal = function(prefill) {
                window.dispatchEvent(new CustomEvent('open-education-create', { detail: prefill || {} }));
            };
            window.openEducationEditModal = function(item) {
                window.dispatchEvent(new CustomEvent('open-education-edit', { detail: item || {} }));
            };
            window.openExperienceCreateModal = function(prefill) {
                window.dispatchEvent(new CustomEvent('open-experience-create', { detail: prefill || {} }));
            };
            window.openExperienceEditModal = function(item) {
                window.dispatchEvent(new CustomEvent('open-experience-edit', { detail: item || {} }));
            };

            document.addEventListener('DOMContentLoaded', function() {
                @if ($errors->any())
                    const oldType = @json($oldModalTypeVal);
                    const oldMode = @json($oldModalModeVal);
                    const oldEditId = @json($oldEditIdVal);
                    const oldPayload = {
                        id: oldEditId,
                        title: @json($oldTitleVal),
                        institution: @json($oldInstitutionVal),
                        company: @json($oldCompanyVal),
                        period: @json($oldPeriodVal),
                        grade: @json($oldGradeVal),
                        description: @json($oldDescriptionVal),
                        theme: @json($oldThemeFallback),
                    };
                    setTimeout(() => {
                        if (oldType === 'experience') {
                            oldMode === 'edit' && oldEditId ? window.openExperienceEditModal(oldPayload) : window.openExperienceCreateModal(oldPayload);
                        } else {
                            oldMode === 'edit' && oldEditId ? window.openEducationEditModal(oldPayload) : window.openEducationCreateModal(oldPayload);
                        }
                    }, 50);
                @else
                    const urlParams = new URLSearchParams(window.location.search);
                    const modalParam = urlParams.get('modal');
                    const editParam = urlParams.get('edit');
                    if (modalParam === 'education') {
                        setTimeout(() => window.openEducationCreateModal(), 50);
                    } else if (modalParam === 'experience') {
                        setTimeout(() => window.openExperienceCreateModal(), 50);
                    } else if (editParam && resumeItemsById[editParam]) {
                        const targetItem = resumeItemsById[editParam];
                        setTimeout(() => {
                            if (targetItem.type === 'experience') {
                                window.openExperienceEditModal(targetItem);
                            } else {
                                window.openEducationEditModal(targetItem);
                            }
                        }, 50);
                    }
                @endif
            });
        })();
    </script>
@endpush
