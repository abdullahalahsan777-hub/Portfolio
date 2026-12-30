@extends('admin.layout')

@section('title', 'Client Inquiries & Mailbox')
@section('page_title', 'Inbox & Communications')
@section('page_subtitle', 'Group: Website')

@push('styles')
    <style>
        .composer-dark {
            background-color: #0b1322 !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #f1f5f9 !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
        }

        .composer-dark #composer_header {
            background-color: #0f1a2e !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        .composer-dark .composer-title {
            color: #ffffff !important;
        }

        .composer-dark .composer-header-actions button {
            color: #94a3b8 !important;
        }

        .composer-dark .composer-header-actions button:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        .composer-dark #composer_body_section {
            background-color: #0b1322 !important;
        }

        .composer-dark #row_to,
        .composer-dark #composer_cc_row,
        .composer-dark #composer_bcc_row,
        .composer-dark #row_subject {
            border-color: rgba(255, 255, 255, 0.07) !important;
        }

        .composer-dark .composer-label {
            color: #94a3b8 !important;
        }

        .composer-dark .composer-input {
            color: #ffffff !important;
        }

        .composer-dark .composer-input::placeholder {
            color: #64748b !important;
        }

        .composer-dark .composer-textarea {
            color: #f1f5f9 !important;
        }

        .composer-dark .composer-textarea::placeholder {
            color: #64748b !important;
        }

        .composer-dark .composer-textarea::-webkit-scrollbar {
            width: 6px;
        }

        .composer-dark .composer-textarea::-webkit-scrollbar-track {
            background: transparent;
        }

        .composer-dark .composer-textarea::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 9999px;
        }

        .composer-dark .composer-chip {
            background-color: #0f1a2e !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #cbd5e1 !important;
        }

        .composer-dark #composer_footer {
            background-color: #0f1a2e !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        .composer-dark .composer-icon-btn {
            color: #94a3b8 !important;
        }

        .composer-dark .composer-icon-btn:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        /* Light Theme */
        .composer-light {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #1e293b !important;
        }

        .composer-light #composer_header {
            background-color: #f2f6fc !important;
            border-color: #e2e8f0 !important;
        }

        .composer-light .composer-title {
            color: #1f2937 !important;
        }

        .composer-light .composer-header-actions button {
            color: #4b5563 !important;
        }

        .composer-light .composer-header-actions button:hover {
            background-color: #e2e8f0 !important;
            color: #111827 !important;
        }

        .composer-light #composer_body_section {
            background-color: #ffffff !important;
        }

        .composer-light #row_to,
        .composer-light #composer_cc_row,
        .composer-light #composer_bcc_row,
        .composer-light #row_subject {
            border-color: #f1f5f9 !important;
        }

        .composer-light .composer-label {
            color: #64748b !important;
        }

        .composer-light .composer-input {
            color: #0f172a !important;
        }

        .composer-light .composer-input::placeholder {
            color: #94a3b8 !important;
        }

        .composer-light .composer-textarea {
            color: #1e293b !important;
        }

        .composer-light .composer-textarea::placeholder {
            color: #94a3b8 !important;
        }

        .composer-light .composer-chip {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }

        .composer-light #composer_footer {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }

        .composer-light .composer-icon-btn {
            color: #64748b !important;
        }

        .composer-light .composer-icon-btn:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">

        <!-- Top Summary Metrics Cards (4 in a Row - Matching User Management Design) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total Inquiries -->
            <a href="{{ route('admin.messages.index', ['type' => 'all'] + request()->except('type', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $currentType === 'all' ? 'border-indigo-500/60 shadow-lg shadow-indigo-500/10 bg-gradient-to-br from-[#09101d] to-indigo-950/20' : 'border-white/10 hover:border-white/20' }} transition-all group flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Total Messages</span>
                    <div class="text-2xl font-black font-mono text-white">{{ $counts['all'] }}</div>
                    <span class="text-[10px] font-mono text-slate-500">All mailbox records</span>
                </div>
                <div
                    class="w-11 h-11 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-inner">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
            </a>

            <!-- Card 2: Inbox & Unread -->
            <a href="{{ route('admin.messages.index', ['type' => 'inbox'] + request()->except('type', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $currentType === 'inbox' ? 'border-amber-500/60 shadow-lg shadow-amber-500/10 bg-gradient-to-br from-[#09101d] to-amber-950/20' : 'border-white/10 hover:border-white/20' }} transition-all group flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Inbox
                        Submissions</span>
                    <div class="text-2xl font-black font-mono text-amber-400 flex items-center gap-2">
                        <span>{{ $counts['inbox'] }}</span>
                        @if ($counts['unread_inbox'] > 0)
                            <span
                                class="text-[11px] font-mono font-bold px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                {{ $counts['unread_inbox'] }} New
                            </span>
                        @endif
                    </div>
                    <span class="text-[10px] font-mono text-slate-500">From website forms</span>
                </div>
                <div
                    class="w-11 h-11 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-inner">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </a>

            <!-- Card 3: Sent Replies -->
            <a href="{{ route('admin.messages.index', ['type' => 'sent'] + request()->except('type', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $currentType === 'sent' ? 'border-emerald-500/60 shadow-lg shadow-emerald-500/10 bg-gradient-to-br from-[#09101d] to-emerald-950/20' : 'border-white/10 hover:border-white/20' }} transition-all group flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Sent
                        Correspondence</span>
                    <div class="text-2xl font-black font-mono text-emerald-400">{{ $counts['sent'] }}</div>
                    <span class="text-[10px] font-mono text-slate-500">Dispatched to clients</span>
                </div>
                <div
                    class="w-11 h-11 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-inner">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
            </a>

            <!-- Card 4: Starred & Important -->
            <a href="{{ route('admin.messages.index', ['type' => 'important'] + request()->except('type', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $currentType === 'important' ? 'border-yellow-500/60 shadow-lg shadow-yellow-500/10 bg-gradient-to-br from-[#09101d] to-yellow-950/20' : 'border-white/10 hover:border-white/20' }} transition-all group flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Important &bull;
                        Starred</span>
                    <div class="text-2xl font-black font-mono text-yellow-400 flex items-center gap-2">
                        <span>{{ $counts['important'] }}</span>
                        @if ($counts['draft'] > 0)
                            <span
                                class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 border border-white/10">
                                {{ $counts['draft'] }} {{ Str::plural('Draft', $counts['draft']) }}
                            </span>
                        @endif
                    </div>
                    <span class="text-[10px] font-mono text-slate-500">VIP clients &amp; drafts</span>
                </div>
                <div
                    class="w-11 h-11 rounded-2xl bg-yellow-500/15 border border-yellow-500/30 text-yellow-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform shadow-inner">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- Header with Global Actions -->
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center border border-indigo-500/30 shadow-inner">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-2">
                            <span>Client Inquiries &amp; Communications Hub</span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                {{ $counts['all'] }} {{ Str::plural('Mail', $counts['all']) }}
                            </span>
                        </h1>
                        <p class="text-xs text-slate-400 font-mono">
                            Direct visitor inquiries, drafted replies, sent correspondence, and background queued messages
                        </p>
                    </div>
                </div>
            </div>

            @php
                $hasActiveMsgFilters = (bool) (request('search') ||
                    (request('status') && request('status') !== 'all') ||
                    (request('sort') && request('sort') !== 'latest'));
            @endphp

            <div class="flex items-center gap-2.5 flex-wrap sm:flex-nowrap shrink-0">
                <button type="button" id="toggleMessagesFilterDrawerBtn" onclick="openMessagesFilterDrawer()"
                    aria-expanded="false" aria-controls="messagesFilterDrawer"
                    class="whitespace-nowrap inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-mono font-bold text-xs uppercase tracking-wider {{ $hasActiveMsgFilters ? 'bg-cyan-500/20 text-cyan-200 border-cyan-500/40' : 'bg-white/5 hover:bg-white/10 text-slate-200 hover:text-white border-white/10' }} border shadow-lg transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter</span>
                    @if ($hasActiveMsgFilters)
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    @endif
                </button>

                <button type="button" onclick="openNewComposer()"
                    class="whitespace-nowrap shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Compose Mail</span>
                </button>
            </div>
        </div>

        <!-- 3. Dual-Pane Layout: Left Main Table Area + Right Mailbox Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">

            <!-- =====================================================================
                            LEFT MAIN COLUMN: Filter Card + Data Table + Pagination
                            ===================================================================== -->
            <div class="lg:col-span-3 space-y-6">

                <!-- Right-Side Slide-Over Filter Drawer (Opened by Header Filter Button) -->
                <div id="messagesFilterBackdrop" onclick="closeMessagesFilterDrawer()"
                    class="fixed inset-0 z-[90] bg-black/70 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-200"></div>

                <aside id="messagesFilterDrawer" role="dialog" aria-modal="true" aria-labelledby="messagesFilterDrawerTitle"
                    class="fixed top-0 right-0 z-[100] h-full w-full max-w-xs bg-[#09101d] border-l border-white/10 shadow-2xl shadow-black/80 flex flex-col translate-x-full transition-transform duration-250 ease-out">
                    <!-- Drawer Header -->
                    <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between gap-3 shrink-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                class="w-9 h-9 rounded-xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h3 id="messagesFilterDrawerTitle" class="text-sm font-bold text-white tracking-tight truncate">Filter Messages</h3>
                                <p class="text-[11px] font-mono text-slate-400 truncate">Search by name, email, subject, or status</p>
                            </div>
                        </div>

                        <button type="button" onclick="closeMessagesFilterDrawer()" aria-label="Close filter drawer"
                            class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Drawer Body -->
                    <form id="filterForm" action="{{ route('admin.messages.index') }}" method="GET"
                        class="flex-1 overflow-y-auto px-6 py-5 space-y-5 text-xs">
                        <input type="hidden" name="type" value="{{ $currentType }}">

                        <!-- Search Input -->
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-slate-400">Search Keywords</label>
                            <div class="relative">
                                <input type="text" id="messagesSearchInput" name="search" value="{{ $search }}"
                                    placeholder="Search name, email, subject, body..."
                                    class="w-full pl-9 pr-8 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white placeholder-slate-500 text-xs focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors">
                                <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3 pointer-events-none"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                @if (!empty($search))
                                    <a href="{{ route('admin.messages.index', request()->except('search', 'page')) }}"
                                        class="absolute right-2.5 top-2.5 text-slate-400 hover:text-white text-xs">&times;</a>
                                @endif
                            </div>
                        </div>

                        <!-- Status Filter -->
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-mono uppercase tracking-wider text-slate-400">Read Status</label>
                            <select name="status"
                                class="w-full px-3 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-xs focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors cursor-pointer">
                                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                                <option value="unread" {{ $status === 'unread' ? 'selected' : '' }}>Unread / New</option>
                                <option value="read" {{ $status === 'read' ? 'selected' : '' }}>Read</option>
                            </select>
                        </div>
                    </form>

                    <!-- Drawer Footer -->
                    <div class="px-6 py-4 border-t border-white/10 bg-[#070d18] flex items-center justify-between gap-3 shrink-0">
                        @if ($hasActiveMsgFilters)
                            <a href="{{ route('admin.messages.index', ['type' => $currentType]) }}"
                                class="text-[11px] font-mono text-indigo-400 hover:text-indigo-300 flex items-center gap-1.5 px-3 py-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 transition-all cursor-pointer"
                                title="Reset all active search filters">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Reset Filters</span>
                            </a>
                        @else
                            <span></span>
                        @endif

                        <button type="submit" form="filterForm"
                            class="px-4 py-2 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/25 transition-all cursor-pointer">
                            Apply Filters
                        </button>
                    </div>
                </aside>

                <!-- Messages Table Card (Gmail-Style Dark Mode Inbox) -->
                <div class="p-4 sm:p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-3">

                    <!-- Top List Toolbar -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 px-3 py-2 border-b border-white/5 bg-white/[0.01] rounded-t-2xl">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <!-- Master Select All Checkbox -->
                            <div class="flex items-center">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)"
                                    class="w-4 h-4 rounded border-white/20 bg-black/40 text-indigo-500 focus:ring-0 focus:ring-offset-0 cursor-pointer"
                                    title="Select all messages on this page">
                            </div>

                            <!-- Refresh Button -->
                            <a href="{{ url()->full() }}" title="Refresh mailbox"
                                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </a>

                            <!-- Folder Header Name (Theme SVG Icons) -->
                            <div class="flex items-center gap-2 pl-2 border-l border-white/10">
                                <span
                                    class="text-xs sm:text-sm font-bold text-white tracking-tight flex items-center gap-2">
                                    @if ($currentType === 'inbox')
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <span>Inbox</span>
                                        @if ($counts['unread_inbox'] > 0)
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                                {{ $counts['unread_inbox'] }} New
                                            </span>
                                        @endif
                                    @elseif($currentType === 'sent')
                                        <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                        <span>Sent Correspondence</span>
                                    @elseif($currentType === 'draft')
                                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Drafts</span>
                                    @elseif($currentType === 'important')
                                        <svg class="w-4 h-4 text-yellow-400 fill-yellow-400" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.784.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                        <span>Important &bull; VIP</span>
                                    @elseif($currentType === 'trash')
                                        <svg class="w-4 h-4 text-rose-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Trash Bin</span>
                                    @else
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>All Mail</span>
                                    @endif
                                </span>
                            </div>

                            <!-- Batch Actions Bar (Hidden by default, shown when 1+ selected) -->
                            <div id="batch_actions_bar" class="hidden items-center gap-1.5 pl-2 border-l border-white/10">
                                <span id="batch_selected_count"
                                    class="text-[11px] font-mono px-2 py-0.5 rounded-md bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 font-bold">
                                    0 selected
                                </span>

                                <button type="button" onclick="executeBatchAction('mark_read')"
                                    title="Mark selected as read"
                                    class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5" />
                                    </svg>
                                </button>

                                <button type="button" onclick="executeBatchAction('mark_unread')"
                                    title="Mark selected as unread"
                                    class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </button>

                                @if ($currentType === 'trash')
                                    <button type="button" onclick="executeBatchAction('restore')"
                                        title="Restore selected"
                                        class="p-1.5 rounded-lg text-emerald-400 hover:bg-emerald-500/10 transition-colors cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </button>

                                    <button type="button" onclick="executeBatchAction('force_delete')"
                                        title="Delete permanently"
                                        class="p-1.5 rounded-lg text-rose-400 hover:bg-rose-500/10 transition-colors cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @else
                                    <button type="button" onclick="executeBatchAction('trash')"
                                        title="Move selected to Trash"
                                        class="p-1.5 rounded-lg text-rose-400 hover:bg-rose-500/10 transition-colors cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Right: Per Page Capsule & Trash Emptying -->
                        <div class="flex items-center gap-3">
                            <form method="GET" action="{{ route('admin.messages.index') }}" class="inline-flex items-center">
                                <input type="hidden" name="type" value="{{ $currentType }}">
                                @if (!empty($search))
                                    <input type="hidden" name="search" value="{{ $search }}">
                                @endif
                                @if ($status && $status !== 'all')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                @endif
                                <div
                                    class="group inline-flex items-center bg-[#0c1424] hover:bg-[#0f182c] border border-white/10 hover:border-white/20 focus-within:border-indigo-500/80 focus-within:ring-2 focus-within:ring-indigo-500/20 rounded-xl px-2.5 py-1.5 shadow-sm transition-all">
                                    <label for="messagesPerPageSelect"
                                        class="flex items-center gap-1.5 text-xs font-medium text-slate-400 group-hover:text-slate-300 select-none cursor-pointer whitespace-nowrap pr-2">
                                        <svg class="w-3.5 h-3.5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 6h16M4 10h16M4 14h10" />
                                        </svg>
                                        <span>Per page</span>
                                    </label>
                                    <div class="h-3.5 w-px bg-white/10"></div>
                                    <div class="relative flex items-center pl-1.5">
                                        <select id="messagesPerPageSelect" name="per_page" onchange="this.form.submit()"
                                            class="no-select2 appearance-none bg-transparent hover:bg-white/5 focus:bg-white/10 text-xs font-semibold text-white cursor-pointer pr-6 pl-2 py-0.5 rounded-lg border border-transparent focus:border-indigo-500/40 focus:outline-none transition-all">
                                            <option value="10" class="bg-[#0c1424] text-slate-200" {{ $perPage == 10 ? 'selected' : '' }}>10 / page</option>
                                            <option value="25" class="bg-[#0c1424] text-slate-200" {{ $perPage == 25 ? 'selected' : '' }}>25 / page</option>
                                            <option value="50" class="bg-[#0c1424] text-slate-200" {{ $perPage == 50 ? 'selected' : '' }}>50 / page</option>
                                            <option value="100" class="bg-[#0c1424] text-slate-200" {{ $perPage == 100 ? 'selected' : '' }}>100 / page</option>
                                        </select>
                                        <svg class="w-3 h-3 text-slate-400 group-hover:text-indigo-400 pointer-events-none absolute right-1.5 transition-colors"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </form>

                            @if ($currentType === 'trash' && $messages->total() > 0)
                                <form action="{{ route('admin.messages.emptyTrash') }}" method="POST"
                                    onsubmit="return confirm('Empty the entire Trash? All soft-deleted messages will be permanently erased.')">
                                    @csrf
                                    <button type="submit"
                                        class="px-2.5 py-1 rounded-lg text-[11px] font-mono font-bold bg-rose-500/20 text-rose-300 hover:bg-rose-500 hover:text-white border border-rose-500/30 transition-all flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Empty Trash</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <!-- Gmail-Style Message Row List Container -->
                    <div id="messages_list_container" data-datalist-preloader="Loading messages..."
                        class="divide-y divide-white/[0.06] border border-white/10 rounded-2xl overflow-hidden bg-[#070d18]/60 backdrop-blur-sm">
                        @forelse($messages as $msg)
                            @php
                                $isToday = $msg->created_at->isToday();
                                $isThisYear = $msg->created_at->isCurrentYear();
                                if ($isToday) {
                                    $displayDate = $msg->created_at->format('g:i A');
                                } elseif ($isThisYear) {
                                    $displayDate = $msg->created_at->format('M d');
                                } else {
                                    $displayDate = $msg->created_at->format('m/d/Y');
                                }
                            @endphp

                            <div class="message-row group relative p-3 sm:px-4 sm:py-3 hover:bg-white/[0.04] transition-colors cursor-pointer select-none {{ !$msg->is_read && $msg->type === 'inbox' ? 'bg-indigo-500/[0.03] is-unread' : 'is-read' }}"
                                id="msg_row_{{ $msg->id }}" data-id="{{ $msg->id }}"
                                onclick="handleRowClick(event, '{{ route('admin.messages.show', $msg) }}')">

                                <!-- Responsive Flex Container: wraps cleanly on mobile (< sm), single compact row on desktop (sm:) -->
                                <div class="flex flex-wrap sm:flex-nowrap items-start sm:items-center gap-2 sm:gap-3.5 w-full">

                                    <!-- 1. Checkbox -->
                                    <input type="checkbox" value="{{ $msg->id }}"
                                        class="msg-checkbox order-1 w-4 h-4 rounded border-white/20 bg-black/40 text-indigo-500 focus:ring-0 focus:ring-offset-0 cursor-pointer shrink-0 mt-0.5 sm:mt-0"
                                        onclick="event.stopPropagation();" onchange="updateBatchToolbar()">

                                    <!-- 2. Star / Important Toggle Button -->
                                    <button type="button"
                                        onclick="event.stopPropagation(); toggleMessageImportant({{ $msg->id }}, this)"
                                        title="{{ $msg->isImportant() ? 'Remove from Important' : 'Mark as Important (Applies to all mail from this sender)' }}"
                                        class="star-toggle-btn order-2 p-1 rounded hover:bg-white/10 transition-transform active:scale-90 cursor-pointer shrink-0 -ml-1 sm:ml-0">
                                        <svg class="w-4 h-4 {{ $msg->isImportant() ? 'text-yellow-400 fill-yellow-400' : 'text-slate-600 hover:text-slate-400' }}"
                                            fill="{{ $msg->isImportant() ? 'currentColor' : 'none' }}" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.784.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                    </button>

                                    <!-- 3. Sender Column -->
                                    <div class="order-3 flex-1 sm:flex-initial sm:w-40 md:w-44 min-w-0 shrink-0 truncate flex items-center gap-1.5">
                                        @if ($msg->type === 'sent')
                                            <span class="sender-name font-semibold text-slate-200 truncate text-xs sm:text-sm">me</span>
                                            <span
                                                class="text-[9px] font-mono uppercase px-1.5 py-0.2 rounded bg-emerald-500/15 text-emerald-400 border border-emerald-500/25 shrink-0">Sent</span>
                                        @elseif($msg->type === 'draft')
                                            <span class="sender-name font-semibold text-rose-400 truncate text-xs sm:text-sm">Draft</span>
                                            <span class="text-[9px] font-mono text-slate-400 truncate hidden md:inline">to:
                                                {{ $msg->email }}</span>
                                        @else
                                            <span
                                                class="sender-name truncate text-xs sm:text-sm {{ !$msg->is_read ? 'text-white font-bold' : 'text-slate-300 font-medium' }}">
                                                {{ $msg->name ?: 'Visitor' }}
                                            </span>
                                            @if (!$msg->is_read)
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"
                                                    title="Unread"></span>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- 4. Timestamp on Mobile (order-4 on mobile, hidden on sm+) -->
                                    <span class="order-4 sm:hidden ml-auto text-[11px] font-mono text-slate-400 shrink-0 whitespace-nowrap">
                                        {{ $displayDate }}
                                    </span>

                                    <!-- 5. Subject & Preview Snippet (Full width pl-7 on mobile, flex-1 on desktop) -->
                                    <div
                                        class="order-5 sm:order-4 basis-full sm:basis-auto flex-1 min-w-0 flex flex-col justify-center pl-7 sm:pl-0 sm:mr-4 overflow-hidden py-0.5">
                                        <!-- Line 1: Subject -->
                                        <div class="flex items-center gap-1.5 truncate">
                                            @if (str_starts_with(trim($msg->subject ?? ''), '🚀'))
                                                <span class="select-none text-xs">🚀</span>
                                            @elseif (str_starts_with(trim($msg->subject ?? ''), '⚠️') || str_starts_with(trim($msg->subject ?? ''), '[Maintenance'))
                                                <span class="select-none text-xs">⚠️</span>
                                            @endif

                                            <span
                                                class="subject-text truncate text-xs {{ !$msg->is_read && $msg->type === 'inbox' ? 'text-white font-bold' : 'text-slate-200 font-semibold' }}">
                                                {{ $msg->subject ?: ($msg->service_type ?: '(No Subject)') }}
                                            </span>

                                            @if($msg->service_type)
                                                <span class="text-[9px] font-mono uppercase px-1.5 py-0.2 rounded bg-indigo-500/15 text-indigo-300 border border-indigo-500/25 shrink-0 hidden xs:inline-block">
                                                    {{ $msg->service_type }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Line 2: Message preview snippet (Visible on all viewports) -->
                                        <div
                                            class="snippet-text text-[11px] text-slate-400 font-normal font-sans opacity-85 mt-0.5 line-clamp-1 sm:truncate">
                                            {{ Str::limit(strip_tags($msg->message), 140) }}
                                        </div>

                                        <!-- Line 3: Attachment Chips (Gmail Dark Mode Style) -->
                                        @if (!empty($msg->attachments) && is_array($msg->attachments) && count($msg->attachments) > 0)
                                            <div class="flex items-center gap-1.5 sm:gap-2 mt-1.5 flex-wrap"
                                                onclick="event.stopPropagation()">
                                                @foreach ($msg->attachments as $att)
                                                    @php
                                                        $ext = strtolower(
                                                            $att['extension'] ??
                                                                pathinfo($att['name'] ?? '', PATHINFO_EXTENSION),
                                                        );
                                                        $isImage = in_array($ext, [
                                                            'jpg',
                                                            'jpeg',
                                                            'png',
                                                            'webp',
                                                            'gif',
                                                            'svg',
                                                        ]);
                                                        $isPdf = $ext === 'pdf';
                                                        $isDoc = in_array($ext, ['doc', 'docx', 'txt', 'rtf']);
                                                        $isSpreadsheet = in_array($ext, ['xls', 'xlsx', 'csv']);
                                                        $isArchive = in_array($ext, ['zip', 'rar', '7z', 'tar', 'gz']);
                                                        $fileUrl =
                                                            $att['url'] ??
                                                            (!empty($att['path']) ? asset('storage/' . $att['path']) : '#');
                                                        $shortName = Str::limit($att['name'] ?? 'attachment', 22);
                                                    @endphp
                                                    <a href="{{ $fileUrl }}" target="_blank"
                                                        download="{{ $att['name'] ?? 'file' }}"
                                                        title="{{ $att['name'] ?? 'Attachment' }} ({{ $att['size'] ?? 'file' }})"
                                                        class="inline-flex items-center gap-1.5 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full border border-white/10 bg-[#0d1627] hover:bg-white/[0.08] hover:border-white/20 transition-all text-xs group/chip shadow-sm cursor-pointer select-none">

                                                        @if ($isImage)
                                                            <span
                                                                class="w-3.5 h-3.5 rounded bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                            </span>
                                                        @elseif ($isPdf)
                                                            <span
                                                                class="px-1 py-0.2 rounded text-[7px] font-black font-mono uppercase bg-rose-600 text-white shrink-0 tracking-tight leading-none">
                                                                PDF
                                                            </span>
                                                        @elseif ($isDoc)
                                                            <span
                                                                class="w-3.5 h-3.5 rounded bg-blue-500/20 text-blue-400 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                </svg>
                                                            </span>
                                                        @elseif ($isSpreadsheet)
                                                            <span
                                                                class="w-3.5 h-3.5 rounded bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                </svg>
                                                            </span>
                                                        @elseif ($isArchive)
                                                            <span
                                                                class="w-3.5 h-3.5 rounded bg-purple-500/20 text-purple-400 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                                                </svg>
                                                            </span>
                                                        @else
                                                            <span
                                                                class="w-3.5 h-3.5 rounded bg-slate-500/20 text-slate-400 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                                </svg>
                                                            </span>
                                                        @endif

                                                        <span
                                                            class="text-[11px] font-medium text-slate-300 group-hover/chip:text-white truncate max-w-[120px] sm:max-w-[150px]">
                                                            {{ $shortName }}
                                                        </span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <!-- 6. Desktop Right End: Timestamp & Hover Actions (Hidden on mobile) -->
                                    <div class="hidden sm:flex order-5 w-32 sm:w-36 shrink-0 relative h-8 items-center justify-end">

                                        <!-- DEFAULT STATE: Timestamp (Visible normally, FADES OUT on hover) -->
                                        <span
                                            class="msg-time absolute right-0 text-[11px] font-mono text-slate-400 group-hover:opacity-0 transition-opacity duration-150 pointer-events-none whitespace-nowrap">
                                            {{ $displayDate }}
                                        </span>

                                        <!-- HOVER STATE: Action Buttons (FADES IN on hover) -->
                                        <div class="msg-actions absolute right-0 flex items-center gap-1 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-opacity duration-150"
                                            onclick="event.stopPropagation()">
                                            @if ($msg->trashed())
                                                <!-- Trash Mode: Restore Button -->
                                                <button type="button" onclick="restoreSingleMessage({{ $msg->id }})"
                                                    title="Restore message to mailbox"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-emerald-400 hover:text-white hover:bg-emerald-500/20 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>

                                                <!-- Trash Mode: Force Delete Permanently -->
                                                <button type="button"
                                                    onclick="forceDeleteSingleMessage({{ $msg->id }})"
                                                    title="Delete permanently"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-rose-400 hover:text-white hover:bg-rose-500/20 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @elseif ($msg->type === 'draft')
                                                <!-- Draft Mode: View, Resend, Delete ONLY -->
                                                <!-- 1. View Details -->
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View draft details"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>

                                                <!-- 2. Resend / Send Draft -->
                                                <button type="button"
                                                    onclick="openDraftComposer('{{ e($msg->email) }}', '{{ e($msg->subject ?: '') }}', {{ json_encode($msg->message) }}, '{{ $msg->id }}', '{{ e($msg->temp_id ?: '') }}', {{ json_encode($msg->attachments ?? []) }})"
                                                    title="Resend / Send Draft"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-emerald-400 hover:text-white hover:bg-emerald-500/20 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                                    </svg>
                                                </button>

                                                <!-- 3. Delete Draft -->
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @elseif ($msg->type === 'sent')
                                                <!-- Sent Mode: View, Delete ONLY -->
                                                <!-- 1. View Details -->
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View sent message details"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>

                                                <!-- 2. Delete / Move to Trash -->
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @else
                                                <!-- Inbox / Normal Mode: View, Delete, Mark Read/Unread, Quick Reply -->
                                                <!-- 1. View Details -->
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View message details"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                                    </svg>
                                                </a>

                                                <!-- 2. Delete / Move to Trash -->
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>

                                                <!-- 3. Mark as Read / Unread -->
                                                <button type="button" onclick="toggleMessageRead({{ $msg->id }}, this)"
                                                    title="{{ $msg->is_read ? 'Mark as Unread' : 'Mark as Read' }}"
                                                    class="read-toggle-btn w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-indigo-400 hover:bg-indigo-500/10 transition-all cursor-pointer">
                                                    @if ($msg->is_read)
                                                        <svg class="w-4 h-4 envelope-icon" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                    @else
                                                        <svg class="w-4 h-4 envelope-icon text-indigo-400" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5" />
                                                        </svg>
                                                    @endif
                                                </button>

                                                <!-- 4. Quick Reply via Composer -->
                                                <button type="button"
                                                    onclick="openReplyComposer('{{ e(addslashes($msg->email)) }}', '{{ e(addslashes($msg->name)) }}', 'Re: {{ e(addslashes($msg->subject ?: 'Inquiry')) }}', '{{ $msg->id }}')"
                                                    title="Quick Reply via Email"
                                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-emerald-400 hover:bg-emerald-500/10 transition-all cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>

                                    </div>

                                    <!-- 7. Mobile Action Bar (order-6, sm:hidden): Touch-accessible action buttons -->
                                    <div class="order-6 sm:hidden basis-full pl-7 pt-2 mt-0.5 border-t border-white/[0.04] flex items-center justify-between text-xs"
                                        onclick="event.stopPropagation()">
                                        <span class="text-[10px] font-mono text-slate-400 truncate max-w-[140px]">
                                            {{ $msg->email }}
                                        </span>
                                        <div class="flex items-center gap-1 shrink-0">
                                            @if ($msg->trashed())
                                                <button type="button" onclick="restoreSingleMessage({{ $msg->id }})"
                                                    title="Restore message"
                                                    class="px-2 py-1 rounded-lg text-[10px] font-mono bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/20 flex items-center gap-1 cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                    <span>Restore</span>
                                                </button>
                                                <button type="button" onclick="forceDeleteSingleMessage({{ $msg->id }})"
                                                    title="Delete permanently"
                                                    class="p-1.5 rounded-lg text-rose-400 hover:bg-rose-500/20 border border-rose-500/20 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @elseif ($msg->type === 'draft')
                                                <!-- Draft Mobile: Resend, View, Delete ONLY -->
                                                <button type="button"
                                                    onclick="openDraftComposer('{{ e($msg->email) }}', '{{ e($msg->subject ?: '') }}', {{ json_encode($msg->message) }}, '{{ $msg->id }}', '{{ e($msg->temp_id ?: '') }}', {{ json_encode($msg->attachments ?? []) }})"
                                                    title="Resend / Send Draft"
                                                    class="px-2 py-1 rounded-lg text-[10px] font-mono bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/20 flex items-center gap-1 cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                                    </svg>
                                                    <span>Resend</span>
                                                </button>
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View draft details"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-white bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @elseif ($msg->type === 'sent')
                                                <!-- Sent Mobile: View, Delete ONLY -->
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View sent message details"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-white bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </a>
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @else
                                                <!-- Inbox / Normal Mobile: Reply, Read/Unread, View, Delete -->
                                                <button type="button"
                                                    onclick="openReplyComposer('{{ e(addslashes($msg->email)) }}', '{{ e(addslashes($msg->name)) }}', 'Re: {{ e(addslashes($msg->subject ?: 'Inquiry')) }}', '{{ $msg->id }}')"
                                                    title="Quick Reply"
                                                    class="px-2 py-1 rounded-lg text-[10px] font-mono bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 border border-emerald-500/20 flex items-center gap-1 cursor-pointer">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                    </svg>
                                                    <span>Reply</span>
                                                </button>
                                                <button type="button" onclick="toggleMessageRead({{ $msg->id }}, this)"
                                                    title="{{ $msg->is_read ? 'Mark as Unread' : 'Mark as Read' }}"
                                                    class="read-toggle-btn p-1.5 rounded-lg text-slate-400 hover:text-indigo-400 bg-white/5 border border-white/10 cursor-pointer">
                                                    @if ($msg->is_read)
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                    @else
                                                        <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5" />
                                                        </svg>
                                                    @endif
                                                </button>
                                                <a href="{{ route('admin.messages.show', $msg) }}"
                                                    title="View details"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-white bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                                    </svg>
                                                </a>
                                                <button type="button" onclick="deleteSingleMessage({{ $msg->id }})"
                                                    title="Move to Trash"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 bg-white/5 border border-white/10 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="py-14 text-center text-slate-400 font-mono">
                                <div
                                    class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-slate-400">
                                    @if ($currentType === 'trash')
                                        <svg class="w-6 h-6 text-rose-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    @elseif($currentType === 'draft')
                                        <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    @elseif($currentType === 'sent')
                                        <svg class="w-6 h-6 text-emerald-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    @elseif($currentType === 'important')
                                        <svg class="w-6 h-6 text-yellow-400 fill-yellow-400/20" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.784.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    @endif
                                </div>
                                <p class="text-sm font-semibold text-white">No messages found in
                                    {{ ucfirst($currentType) }}</p>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                                    @if (!empty($search))
                                        No results match your search keywords.
                                    @elseif($currentType === 'trash')
                                        Your trash folder is completely clean and empty.
                                    @elseif($currentType === 'draft')
                                        Autosaved drafts from the composer will appear here.
                                    @else
                                        No visitor inquiries have been received yet.
                                    @endif
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Responsive Pagination Footer -->
                    <div class="mt-6 flex flex-col items-center gap-3">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0c1424] border border-white/10 text-xs font-mono text-slate-300 shadow-inner">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                            <span>Showing <strong class="text-white font-semibold">{{ $messages->firstItem() ?? 0 }}–{{ $messages->lastItem() ?? 0 }}</strong> of <strong class="text-white font-semibold">{{ $messages->total() }}</strong></span>
                            <span class="text-slate-600">•</span>
                            <span>Page <strong class="text-white font-semibold">{{ $messages->currentPage() }}</strong> of <strong class="text-white font-semibold">{{ $messages->lastPage() }}</strong></span>
                        </div>
                        @if ($messages->hasPages())
                            <div class="w-full flex justify-center">
                                {{ $messages->links('admin.components.pagination') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- =====================================================================
                                                             RIGHT SIDEBAR: Mailbox Folders Menu & Quick Composer Trigger
                                                             ===================================================================== -->
            <div class="lg:col-span-1 space-y-5">
                <!-- Mailbox Navigation Sidebar Menu -->
                <div class="p-5 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-2">
                    <div
                        class="px-2 pb-2 text-[10px] font-mono uppercase tracking-widest text-slate-500 border-b border-white/5 flex items-center justify-between">
                        <span>Mailbox Folders</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"
                            title="Connected to Mail Server"></span>
                    </div>

                    <nav class="space-y-1 pt-1 font-mono text-xs">
                        <!-- 1. Inbox -->
                        <a href="{{ route('admin.messages.index', ['type' => 'inbox']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'inbox' ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'inbox' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-white/5 text-slate-400 group-hover:text-indigo-400 group-hover:bg-indigo-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                </div>
                                <span>Inbox</span>
                            </div>
                            @if ($counts['unread_inbox'] > 0)
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    {{ $counts['unread_inbox'] }}
                                </span>
                            @else
                                <span class="text-[11px] text-slate-500">{{ $counts['inbox'] }}</span>
                            @endif
                        </a>

                        <!-- 2. Draft -->
                        <a href="{{ route('admin.messages.index', ['type' => 'draft']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'draft' ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'draft' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-white/5 text-slate-400 group-hover:text-amber-400 group-hover:bg-amber-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <span>Draft</span>
                            </div>
                            <span
                                class="text-[11px] {{ $counts['draft'] > 0 ? 'text-indigo-400 font-bold' : 'text-slate-500' }}">
                                {{ $counts['draft'] }}
                            </span>
                        </a>

                        <!-- 3. Sent -->
                        <a href="{{ route('admin.messages.index', ['type' => 'sent']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'sent' ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'sent' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-white/5 text-slate-400 group-hover:text-emerald-400 group-hover:bg-emerald-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                </div>
                                <span>Sent</span>
                            </div>
                            <span class="text-[11px] text-slate-500">{{ $counts['sent'] }}</span>
                        </a>

                        <!-- 4. Important -->
                        <a href="{{ route('admin.messages.index', ['type' => 'important']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'important' ? 'bg-yellow-500/15 text-yellow-300 border border-yellow-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'important' ? 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30' : 'bg-white/5 text-slate-400 group-hover:text-yellow-400 group-hover:bg-yellow-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5 {{ $currentType === 'important' ? 'fill-yellow-400 text-yellow-400' : 'fill-none' }}"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.784.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                </div>
                                <span>Important</span>
                            </div>
                            <span
                                class="text-[11px] {{ $counts['important'] > 0 ? 'text-yellow-400 font-bold' : 'text-slate-500' }}">
                                {{ $counts['important'] }}
                            </span>
                        </a>

                        <!-- 5. All Mail -->
                        <a href="{{ route('admin.messages.index', ['type' => 'all']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'all' ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'all' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-white/5 text-slate-400 group-hover:text-indigo-400 group-hover:bg-indigo-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span>All Mail</span>
                            </div>
                            <span class="text-[11px] text-slate-500">{{ $counts['all'] }}</span>
                        </a>

                        <!-- 6. Trash (Active SoftDelete) -->
                        <a href="{{ route('admin.messages.index', ['type' => 'trash']) }}"
                            class="group flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ $currentType === 'trash' ? 'bg-rose-500/15 text-rose-300 border border-rose-500/30 font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $currentType === 'trash' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : 'bg-white/5 text-slate-400 group-hover:text-rose-400 group-hover:bg-rose-500/10' }} transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </div>
                                <span>Trash</span>
                            </div>
                            <span
                                class="text-[11px] {{ $counts['trash'] > 0 ? 'text-rose-400 font-bold' : 'text-slate-500' }}">
                                {{ $counts['trash'] }}
                            </span>
                        </a>
                    </nav>
                </div>

                <!-- Background Queue & Autosave Diagnostics Card -->
                <div class="p-5 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-3 text-xs">
                    <div
                        class="text-[10px] font-mono uppercase tracking-widest text-slate-400 flex items-center justify-between">
                        <span>System Sync</span>
                        <span class="text-emerald-400">Live</span>
                    </div>
                    <div class="space-y-2 text-[11px] font-mono text-slate-400">
                        <div class="flex items-center justify-between">
                            <span>Autosave Draft:</span>
                            <span class="text-emerald-400 font-bold">Keyup Enabled</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Background Queue:</span>
                            <span class="text-emerald-400 font-bold">Active Jobs</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>SoftDelete:</span>
                            <span class="text-emerald-400 font-bold">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
                                                     POPUP EMAIL COMPOSER (Supports Temporary ID Autosave & Background Queue)
                                                     ========================================================================= -->
    <div id="mail_composer_modal" class="hidden fixed bottom-0 right-0 sm:right-6 md:right-8 z-50 transition-all duration-200 pointer-events-none w-full sm:w-auto px-2 sm:px-0">
        <div id="composer_window"
            class="w-full sm:w-[580px] md:w-[620px] max-w-[95vw] h-[520px] max-h-[calc(100vh-2rem)] rounded-t-2xl shadow-2xl border border-b-0 flex flex-col font-sans overflow-hidden transition-all duration-200 composer-dark pointer-events-auto">

            <!-- Window Title Bar -->
            <div id="composer_header"
                class="px-4 py-3 flex items-center justify-between border-b select-none cursor-pointer shrink-0"
                onclick="handleHeaderBarClick(event)">
                <div class="flex items-center gap-2 overflow-hidden">
                    <span class="text-xs sm:text-sm font-semibold composer-title" id="composer_modal_title">New Message</span>
                    <span id="composer_autosave_badge"
                        class="text-[10px] font-mono px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 hidden inline-flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Saved
                    </span>
                    <span id="composer_minimized_snippet" class="hidden text-xs truncate max-w-[240px] opacity-70"></span>
                </div>
                <div class="flex items-center gap-1 composer-header-actions" onclick="event.stopPropagation()">
                    <!-- Theme Toggle -->
                    <button type="button" onclick="toggleComposerTheme(event)" title="Toggle Dark/Light Theme"
                        class="w-7 h-7 flex items-center justify-center rounded-lg transition-colors cursor-pointer">
                        <svg id="theme_icon_sun" class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg id="theme_icon_moon" class="w-3.5 h-3.5 text-slate-400 hidden" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                    <!-- Minimize -->
                    <button type="button" onclick="toggleMinimizeComposer(event)" title="Minimize"
                        class="w-7 h-7 flex items-center justify-center rounded-lg transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                    </button>
                    <!-- Maximize -->
                    <button type="button" onclick="toggleMaximizeComposer(event)" title="Full screen"
                        class="w-7 h-7 flex items-center justify-center rounded-lg transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="15 3 21 3 21 9"></polyline>
                            <polyline points="9 21 3 21 3 15"></polyline>
                        </svg>
                    </button>
                    <!-- Close -->
                    <button type="button" onclick="closeComposer(event)" title="Close"
                        class="w-7 h-7 flex items-center justify-center rounded-lg transition-colors cursor-pointer hover:bg-rose-500/20 hover:text-rose-400">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Composer Body -->
            <div id="composer_body_section" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                <form id="mail_composer_form" onsubmit="sendComposerMail(event)" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    <!-- Hidden Temporary ID for keyup Autosave -->
                    <input type="hidden" name="temp_id" id="composer_temp_id" value="">
                    <input type="hidden" name="message_id" id="composer_reply_message_id" value="">
                    <input type="hidden" name="attachments" id="composer_attachments_json" value="[]">

                    <!-- To Row -->
                    <div id="row_to" class="px-4 py-2.5 border-b flex items-center gap-2 shrink-0">
                        <span class="text-xs font-semibold select-none w-8 composer-label">To</span>
                        <input type="email" name="to" id="composer_to_input" required
                            placeholder="Recipient email address"
                            class="flex-1 bg-transparent text-xs sm:text-sm border-0 focus:outline-none focus:ring-0 p-0 composer-input"
                            onkeyup="triggerDebouncedAutosave()">
                        <div class="flex items-center gap-2 text-xs select-none composer-label">
                            <button type="button" onclick="toggleCcRow()"
                                class="hover:text-indigo-400 font-semibold cursor-pointer transition-colors">Cc</button>
                            <button type="button" onclick="toggleBccRow()"
                                class="hover:text-indigo-400 font-semibold cursor-pointer transition-colors">Bcc</button>
                        </div>
                    </div>

                    <!-- Cc Row -->
                    <div id="composer_cc_row" class="hidden px-4 py-2 border-b flex items-center gap-2 shrink-0">
                        <span class="text-xs font-semibold select-none w-8 composer-label">Cc</span>
                        <input type="text" name="cc" id="composer_cc_input"
                            placeholder="Recipients (comma separated)"
                            class="flex-1 bg-transparent text-xs sm:text-sm border-0 focus:outline-none focus:ring-0 p-0 composer-input"
                            onkeyup="triggerDebouncedAutosave()">
                    </div>

                    <!-- Bcc Row -->
                    <div id="composer_bcc_row" class="hidden px-4 py-2 border-b flex items-center gap-2 shrink-0">
                        <span class="text-xs font-semibold select-none w-8 composer-label">Bcc</span>
                        <input type="text" name="bcc" id="composer_bcc_input"
                            placeholder="Recipients (comma separated)"
                            class="flex-1 bg-transparent text-xs sm:text-sm border-0 focus:outline-none focus:ring-0 p-0 composer-input"
                            onkeyup="triggerDebouncedAutosave()">
                    </div>

                    <!-- Subject Row -->
                    <div id="row_subject" class="px-4 py-2.5 border-b shrink-0">
                        <input type="text" name="subject" id="composer_subject_input" required placeholder="Subject"
                            class="w-full bg-transparent text-xs sm:text-sm border-0 focus:outline-none focus:ring-0 p-0 font-medium composer-input"
                            onkeyup="triggerDebouncedAutosave()">
                    </div>

                    <!-- Message Body -->
                    <div id="row_body" class="p-4 flex-1 min-h-0 overflow-y-auto flex flex-col">
                        <textarea name="body" id="composer_text_body" rows="6" required
                            class="w-full flex-1 min-h-[140px] border-0 focus:outline-none focus:ring-0 p-0 text-xs sm:text-sm leading-relaxed resize-none font-sans bg-transparent composer-textarea"
                            placeholder="Write your email here..." onkeyup="triggerDebouncedAutosave()"></textarea>
                    </div>

                    <!-- Background Uploaded Attachment preview chips -->
                    <div id="composer_attachments_container"
                        class="hidden px-4 py-2 border-t flex flex-wrap items-center gap-2 text-xs composer-chip shrink-0 max-h-24 overflow-y-auto">
                        <!-- Dynamic attachment chips rendered by uploadAttachmentsInBackground -->
                    </div>

                    <!-- Footer Toolbar -->
                    <div id="composer_footer" class="px-4 py-3 border-t flex items-center justify-between gap-3 select-none shrink-0">
                        <div class="flex items-center gap-2.5">
                            <!-- Send Button -->
                            <button type="submit" id="send_submit_btn"
                                class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-full bg-gradient-to-r from-blue-600 via-indigo-600 to-indigo-700 hover:from-blue-500 hover:to-indigo-600 active:scale-95 text-white shadow-md shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer disabled:opacity-50">
                                <span id="send_btn_label">Send</span>
                                <svg class="w-3.5 h-3.5 text-white transform -rotate-45 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>

                            <!-- Attach File Button -->
                            <button type="button" onclick="triggerAttachmentPicker()" title="Attach files"
                                class="w-8 h-8 flex items-center justify-center rounded-full transition-colors cursor-pointer composer-icon-btn hover:bg-white/10 text-slate-400 hover:text-white">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                            </button>
                            <input type="file" id="composer_attachment_input" name="attachment" multiple class="hidden" onchange="uploadAttachmentsInBackground(this)">

                            <!-- Autosave Status Indicator -->
                            <span id="autosave_status_text" class="text-[11px] font-mono text-slate-400 hidden sm:inline-flex items-center gap-1.5 ml-1"></span>
                        </div>

                        <!-- Discard Draft Button -->
                        <button type="button" onclick="discardComposerDraft()" title="Discard draft"
                            class="w-8 h-8 flex items-center justify-center rounded-full transition-colors cursor-pointer composer-icon-btn hover:text-rose-400 hover:bg-rose-500/10">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
                <script>
                    let isComposerMinimized = false;
                    let isComposerMaximized = false;
                    let autosaveTimer = null;

                    function generateTempId() {
                        return 'temp_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
                    }

                    function openNewComposer() {
                        const modal = document.getElementById('mail_composer_modal');
                        const win = document.getElementById('composer_window');
                        const bodySection = document.getElementById('composer_body_section');
                        const snippet = document.getElementById('composer_minimized_snippet');
                        const form = document.getElementById('mail_composer_form');

                        if (!modal || !win) return;

                        if (form) form.reset();
                        const tempIdInput = document.getElementById('composer_temp_id');
                        if (tempIdInput) tempIdInput.value = generateTempId();

                        const replyMsgId = document.getElementById('composer_reply_message_id');
                        if (replyMsgId) replyMsgId.value = '';

                        const titleEl = document.getElementById('composer_modal_title');
                        if (titleEl) titleEl.textContent = 'New Message';

                        const autosaveBadge = document.getElementById('composer_autosave_badge');
                        if (autosaveBadge) autosaveBadge.classList.add('hidden');

                        composerAttachments = [];
                        renderComposerAttachmentChips();

                        modal.classList.remove('hidden');
                        modal.className = 'fixed bottom-0 right-0 sm:right-6 md:right-8 z-50 transition-all duration-200 pointer-events-none w-full sm:w-auto px-2 sm:px-0';

                        win.className = 'w-full sm:w-[580px] md:w-[620px] max-w-[95vw] h-[520px] max-h-[calc(100vh-2rem)] rounded-t-2xl shadow-2xl border border-b-0 flex flex-col font-sans overflow-hidden transition-all duration-200 pointer-events-auto ' +
                            (win.classList.contains('composer-light') ? 'composer-light' : 'composer-dark');

                        if (bodySection) bodySection.classList.remove('hidden');
                        if (snippet) snippet.classList.add('hidden');
                        isComposerMinimized = false;
                        isComposerMaximized = false;

                        setTimeout(() => {
                            document.getElementById('composer_to_input')?.focus();
                        }, 150);
                    }

                    function openReplyComposer(email, name, subject, messageId) {
                        openNewComposer();
                        const toInput = document.getElementById('composer_to_input');
                        if (toInput) toInput.value = email || '';

                        // Clean subject so 'Re: ' is not duplicated
                        let cleanSubject = subject || 'Inquiry';
                        if (!cleanSubject.toLowerCase().startsWith('re:')) {
                            cleanSubject = 'Re: ' + cleanSubject;
                        }
                        const subjectInput = document.getElementById('composer_subject_input');
                        if (subjectInput) subjectInput.value = cleanSubject;

                        const replyMsgId = document.getElementById('composer_reply_message_id');
                        if (replyMsgId) replyMsgId.value = messageId || '';

                        const titleEl = document.getElementById('composer_modal_title');
                        if (titleEl) titleEl.textContent = 'Reply to ' + (name || email || 'Client');

                        const senderName = "{{ auth()->user()->name ?? 'Administrator' }}";
                        const clientName = name || 'there';
                        const bodyInput = document.getElementById('composer_text_body');
                        if (bodyInput) {
                            bodyInput.value = `Hi ${clientName},\n\nThank you for reaching out!\n\n\nBest regards,\n${senderName}`;
                        }

                        triggerDebouncedAutosave();

                        setTimeout(() => {
                            const textarea = document.getElementById('composer_text_body');
                            if (textarea) {
                                textarea.focus();
                                const marker = 'Thank you for reaching out!\n\n';
                                const idx = textarea.value.indexOf(marker);
                                if (idx !== -1) {
                                    const pos = idx + marker.length;
                                    textarea.setSelectionRange(pos, pos);
                                }
                            }
                        }, 150);
                    }

                    // Open Composer pre-filled with Draft for Resending / Editing & Sending
                    function openDraftComposer(email, subject, body, draftId, tempId, attachments) {
                        openNewComposer();
                        const cleanEmail = (email && email !== 'draft@recipient.local') ? email : '';
                        const cleanSubject = (subject && subject !== '(Draft Subject)') ? subject : '';
                        const toInput = document.getElementById('composer_to_input');
                        if (toInput) toInput.value = cleanEmail;

                        const subjectInput = document.getElementById('composer_subject_input');
                        if (subjectInput) subjectInput.value = cleanSubject;

                        const bodyInput = document.getElementById('composer_text_body');
                        if (bodyInput) bodyInput.value = body || '';

                        const tempIdInput = document.getElementById('composer_temp_id');
                        if (tempIdInput) {
                            if (tempId) {
                                tempIdInput.value = tempId;
                            } else if (draftId) {
                                tempIdInput.value = 'draft_' + draftId;
                            }
                        }

                        const titleEl = document.getElementById('composer_modal_title');
                        if (titleEl) titleEl.textContent = 'Draft: ' + (cleanSubject || cleanEmail || 'Resume Message');

                        if (attachments && Array.isArray(attachments) && attachments.length > 0) {
                            composerAttachments = attachments;
                            renderComposerAttachmentChips();
                        }
                        setTimeout(() => {
                            if (!cleanEmail) {
                                document.getElementById('composer_to_input')?.focus();
                            } else if (!cleanSubject) {
                                document.getElementById('composer_subject_input')?.focus();
                            } else {
                                document.getElementById('composer_text_body')?.focus();
                            }
                        }, 150);
                    }

                    function closeComposer(e) {
                        if (e) e.stopPropagation();
                        const modal = document.getElementById('mail_composer_modal');
                        if (modal) modal.classList.add('hidden');
                    }

                    function toggleMinimizeComposer(e) {
                        if (e) e.stopPropagation();
                        const win = document.getElementById('composer_window');
                        const bodySection = document.getElementById('composer_body_section');
                        const snippet = document.getElementById('composer_minimized_snippet');
                        const toInput = document.getElementById('composer_to_input');
                        if (!win || !bodySection) return;

                        if (!isComposerMinimized) {
                            bodySection.classList.add('hidden');
                            if (snippet) {
                                snippet.textContent = '— ' + (toInput?.value || 'Draft');
                                snippet.classList.remove('hidden');
                            }
                            win.className = 'w-72 h-auto rounded-t-2xl shadow-2xl border border-b-0 flex flex-col font-sans overflow-hidden transition-all duration-200 pointer-events-auto ' +
                                (win.classList.contains('composer-light') ? 'composer-light' : 'composer-dark');
                            isComposerMinimized = true;
                        } else {
                            bodySection.classList.remove('hidden');
                            if (snippet) snippet.classList.add('hidden');
                            win.className = 'w-full sm:w-[580px] md:w-[620px] max-w-[95vw] h-[520px] max-h-[calc(100vh-2rem)] rounded-t-2xl shadow-2xl border border-b-0 flex flex-col font-sans overflow-hidden transition-all duration-200 pointer-events-auto ' +
                                (win.classList.contains('composer-light') ? 'composer-light' : 'composer-dark');
                            isComposerMinimized = false;
                        }
                    }

                    function handleHeaderBarClick(e) {
                        if (isComposerMinimized) {
                            toggleMinimizeComposer(e);
                        }
                    }

                    function toggleMaximizeComposer(e) {
                        if (e) e.stopPropagation();
                        const modal = document.getElementById('mail_composer_modal');
                        const win = document.getElementById('composer_window');
                        const bodySection = document.getElementById('composer_body_section');
                        const snippet = document.getElementById('composer_minimized_snippet');
                        if (!modal || !win) return;

                        if (isComposerMinimized) {
                            if (bodySection) bodySection.classList.remove('hidden');
                            if (snippet) snippet.classList.add('hidden');
                            isComposerMinimized = false;
                        }

                        if (!isComposerMaximized) {
                            modal.className =
                                'fixed inset-2 sm:inset-6 md:inset-10 z-50 flex items-center justify-center transition-all duration-200 pointer-events-none';
                            win.className =
                                'w-full h-full max-w-4xl max-h-[92vh] rounded-2xl shadow-2xl border flex flex-col font-sans overflow-hidden transition-all duration-200 pointer-events-auto ' +
                                (win.classList.contains('composer-light') ? 'composer-light' : 'composer-dark');
                            isComposerMaximized = true;
                        } else {
                            modal.className =
                                'fixed bottom-0 right-0 sm:right-6 md:right-8 z-50 transition-all duration-200 pointer-events-none w-full sm:w-auto px-2 sm:px-0';
                            win.className =
                                'w-full sm:w-[580px] md:w-[620px] max-w-[95vw] h-[520px] max-h-[calc(100vh-2rem)] rounded-t-2xl shadow-2xl border border-b-0 flex flex-col font-sans overflow-hidden transition-all duration-200 pointer-events-auto ' +
                                (win.classList.contains('composer-light') ? 'composer-light' : 'composer-dark');
                            isComposerMaximized = false;
                        }
                    }

                    function toggleCcRow() {
                        const row = document.getElementById('composer_cc_row');
                        if (!row) return;
                        row.classList.toggle('hidden');
                        if (!row.classList.contains('hidden')) {
                            document.getElementById('composer_cc_input')?.focus();
                        }
                    }

                    function toggleBccRow() {
                        const row = document.getElementById('composer_bcc_row');
                        if (!row) return;
                        row.classList.toggle('hidden');
                        if (!row.classList.contains('hidden')) {
                            document.getElementById('composer_bcc_input')?.focus();
                        }
                    }

                    function triggerAttachmentPicker() {
                        document.getElementById('composer_attachment_input')?.click();
                    }

                    function handleAttachmentSelected(input) {
                        if (input && input.files && input.files[0]) {
                            const file = input.files[0];
                            const chip = document.getElementById('attachment_preview_chip');
                            const nameEl = document.getElementById('attachment_name');
                            const sizeEl = document.getElementById('attachment_size');
                            if (nameEl) nameEl.textContent = file.name;
                            if (sizeEl) sizeEl.textContent = `(${ (file.size / 1024).toFixed(1) } KB)`;
                            if (chip) chip.classList.remove('hidden');
                        }
                    }

                    function removeAttachment() {
                        const input = document.getElementById('composer_attachment_input');
                        if (input) input.value = '';
                        composerAttachments = [];
                        renderComposerAttachmentChips();
                    }

                    function discardComposerDraft() {
                        if (confirm('Discard this composer draft?')) {
                            closeComposer();
                            removeAttachment();
                        }
                    }

                    // Keyup Autosave with Temporary ID
                    function triggerDebouncedAutosave() {
                        clearTimeout(autosaveTimer);
                        const statusText = document.getElementById('autosave_status_text');
                        if (statusText) {
                            statusText.textContent = 'Saving draft...';
                            statusText.classList.remove('hidden');
                        }

                        autosaveTimer = setTimeout(async () => {
                            const tempId = document.getElementById('composer_temp_id')?.value;
                            if (!tempId) return;

                            const to = document.getElementById('composer_to_input')?.value || '';
                            const subject = document.getElementById('composer_subject_input')?.value || '';
                            const body = document.getElementById('composer_text_body')?.value || '';

                            try {
                                const res = await fetch("{{ route('admin.messages.autosaveDraft') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({
                                        temp_id: tempId,
                                        to: to,
                                        subject: subject,
                                        body: body,
                                        attachments: composerAttachments
                                    })
                                });

                                const data = await res.json();
                                if (data.success) {
                                    if (statusText) {
                                        statusText.textContent = `Draft saved at ${data.saved_at}`;
                                    }
                                    const badge = document.getElementById('composer_autosave_badge');
                                    if (badge) badge.classList.remove('hidden');
                                }
                            } catch (err) {
                                if (statusText) {
                                    statusText.textContent = 'Autosave paused';
                                }
                            }
                        }, 600);
                    }

                    // Send Mail (Queued in Background, Removes temp_id, Sets type to 'sent')
                    async function sendComposerMail(e) {
                        e.preventDefault();

                        const sendBtn = document.getElementById('send_submit_btn');
                        const btnLabel = document.getElementById('send_btn_label');

                        const tempId = document.getElementById('composer_temp_id')?.value || '';
                        const messageId = document.getElementById('composer_reply_message_id')?.value || '';
                        const to = document.getElementById('composer_to_input')?.value || '';
                        const subject = document.getElementById('composer_subject_input')?.value || '';
                        const body = document.getElementById('composer_text_body')?.value || '';
                        const cc = document.getElementById('composer_cc_input')?.value || '';
                        const bcc = document.getElementById('composer_bcc_input')?.value || '';

                        const formData = new FormData();
                        formData.append('temp_id', tempId);
                        formData.append('to', to);
                        formData.append('subject', subject);
                        formData.append('body', body);
                        formData.append('cc', cc);
                        formData.append('bcc', bcc);
                        formData.append('attachments', JSON.stringify(composerAttachments));

                        const fileInput = document.getElementById('composer_attachment_input');
                        if (fileInput && fileInput.files && fileInput.files[0]) {
                            formData.append('attachment', fileInput.files[0]);
                        }

                        if (sendBtn) sendBtn.disabled = true;
                        if (btnLabel) {
                            btnLabel.innerHTML =
                                `<svg class="animate-spin h-3.5 w-3.5 text-white inline-block mr-1" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Sending...`;
                        }

                        const targetUrl = messageId ? `{{ url('admin/messages') }}/${messageId}/reply` :
                            `{{ route('admin.messages.sendCompose') }}`;

                        try {
                            const response = await fetch(targetUrl, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: formData
                            });

                            const data = await response.json();

                            if (response.ok && data.success) {
                                closeComposer();
                                removeAttachment();

                                try {
                                    sessionStorage.setItem('pending_toastr', JSON.stringify({
                                        type: 'success',
                                        message: data.message || 'Email queued successfully!',
                                        title: 'Success'
                                    }));
                                } catch (e) {}

                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message || 'Email queued successfully!');
                                }

                                setTimeout(() => {
                                    window.location.reload();
                                }, 700);
                            } else {
                                throw new Error(data.message || 'Failed to queue email.');
                            }
                        } catch (err) {
                            alert(err.message || 'Email sending failed.');
                        } finally {
                            if (sendBtn) sendBtn.disabled = false;
                            if (btnLabel) btnLabel.textContent = 'Send';
                        }
                    }

                    // Toggle Important Star on Row
                    async function toggleMessageImportant(id, btn) {
                        try {
                            const res = await fetch(`{{ url('admin/messages') }}/${id}/toggle-important`, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });

                            const data = await res.json();
                            if (data.success && btn) {
                                const svg = btn.querySelector('svg');
                                if (svg) {
                                    if (data.is_important) {
                                        svg.className.baseVal = 'w-4 h-4 text-yellow-400 fill-yellow-400';
                                        svg.setAttribute('fill', 'currentColor');
                                    } else {
                                        svg.className.baseVal = 'w-4 h-4 text-slate-600 hover:text-slate-400';
                                        svg.setAttribute('fill', 'none');
                                    }
                                }

                                if (typeof toastr !== 'undefined') {
                                    toastr.info(data.message);
                                }
                            }
                        } catch (err) {
                            console.error('Error toggling importance:', err);
                        }
                    }

                    // Theme toggle in composer
                    function setComposerTheme(theme) {
                        const win = document.getElementById('composer_window');
                        if (!win) return;
                        const sun = document.getElementById('theme_icon_sun');
                        const moon = document.getElementById('theme_icon_moon');

                        if (theme === 'light') {
                            win.classList.remove('composer-dark');
                            win.classList.add('composer-light');
                            sun?.classList.add('hidden');
                            moon?.classList.remove('hidden');
                            localStorage.setItem('composer_theme', 'light');
                        } else {
                            win.classList.remove('composer-light');
                            win.classList.add('composer-dark');
                            sun?.classList.remove('hidden');
                            moon?.classList.add('hidden');
                            localStorage.setItem('composer_theme', 'dark');
                        }
                    }

                    function toggleComposerTheme(e) {
                        if (e) e.stopPropagation();
                        const win = document.getElementById('composer_window');
                        if (!win) return;
                        const current = win.classList.contains('composer-light') ? 'light' : 'dark';
                        setComposerTheme(current === 'light' ? 'dark' : 'light');
                    }

                    document.addEventListener('DOMContentLoaded', () => {
                        const saved = localStorage.getItem('composer_theme') || 'dark';
                        setComposerTheme(saved);
                    });

                    // Navigate to message on row click (ignore clicks on interactive child elements)
                    function handleRowClick(e, url) {
                        if (e.target.closest('button, input, a, form, .msg-actions, .star-toggle-btn')) {
                            return;
                        }
                        window.location.href = url;
                    }

                    // Master Select All Checkbox
                    function toggleSelectAll(master) {
                        const checkboxes = document.querySelectorAll('.msg-checkbox');
                        checkboxes.forEach(cb => {
                            cb.checked = master.checked;
                            const row = cb.closest('.message-row');
                            if (row) {
                                if (master.checked) {
                                    row.classList.add('bg-indigo-950/30');
                                } else {
                                    row.classList.remove('bg-indigo-950/30');
                                }
                            }
                        });
                        updateBatchToolbar();
                    }

                    // Update Batch Actions Toolbar visibility and count
                    function updateBatchToolbar() {
                        const checked = document.querySelectorAll('.msg-checkbox:checked');
                        const bar = document.getElementById('batch_actions_bar');
                        const countBadge = document.getElementById('batch_selected_count');
                        const master = document.getElementById('selectAllCheckbox');

                        if (countBadge) {
                            countBadge.textContent = `${checked.length} selected`;
                        }

                        if (checked.length > 0) {
                            bar?.classList.remove('hidden');
                            bar?.classList.add('flex');
                        } else {
                            bar?.classList.add('hidden');
                            bar?.classList.remove('flex');
                            if (master) master.checked = false;
                        }

                        // Highlight selected rows
                        document.querySelectorAll('.message-row').forEach(row => {
                            const cb = row.querySelector('.msg-checkbox');
                            if (cb && cb.checked) {
                                row.classList.add('bg-indigo-950/30');
                            } else {
                                row.classList.remove('bg-indigo-950/30');
                            }
                        });
                    }

                    // Execute batch action (mark read, mark unread, trash, restore, force_delete)
                    async function executeBatchAction(action) {
                        const checked = Array.from(document.querySelectorAll('.msg-checkbox:checked')).map(cb => parseInt(cb
                            .value));
                        if (checked.length === 0) return;

                        if (action === 'force_delete' && !confirm(
                                `Permanently delete ${checked.length} selected messages? This cannot be undone.`)) {
                            return;
                        }
                        if (action === 'trash' && !confirm(`Move ${checked.length} selected messages to Trash?`)) {
                            return;
                        }

                        try {
                            const res = await fetch("{{ route('admin.messages.batch') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    ids: checked,
                                    action: action
                                })
                            });

                            const data = await res.json();
                            if (data.success) {
                                window.AdminDatalistPreloader?.show('#messages_list_container', 'Updating mailbox...');
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message);
                                }
                                window.location.reload();
                            }
                        } catch (err) {
                            console.error('Batch action error:', err);
                        }
                    }

                    // Toggle Read / Unread Status via AJAX
                    async function toggleMessageRead(id, btn) {
                        try {
                            const res = await fetch(`{{ url('admin/messages') }}/${id}/toggle-read`, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });

                            const data = await res.json();
                            if (data.success) {
                                const row = document.getElementById(`msg_row_${id}`);
                                if (row) {
                                    const senderName = row.querySelector('.sender-name');
                                    const subjectText = row.querySelector('.subject-text');

                                    if (data.is_read) {
                                        row.classList.remove('bg-indigo-500/[0.03]', 'is-unread');
                                        row.classList.add('is-read');
                                        senderName?.classList.remove('font-bold', 'text-white');
                                        senderName?.classList.add('font-medium', 'text-slate-300');
                                        subjectText?.classList.remove('font-bold', 'text-white');
                                        subjectText?.classList.add('font-medium', 'text-slate-200');

                                        btn.title = 'Mark as Unread';
                                        btn.innerHTML = `
                                    <svg class="w-4 h-4 envelope-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                `;
                                    } else {
                                        row.classList.add('bg-indigo-500/[0.03]', 'is-unread');
                                        row.classList.remove('is-read');
                                        senderName?.classList.add('font-bold', 'text-white');
                                        senderName?.classList.remove('font-medium', 'text-slate-300');
                                        subjectText?.classList.add('font-bold', 'text-white');
                                        subjectText?.classList.remove('font-medium', 'text-slate-200');

                                        btn.title = 'Mark as Read';
                                        btn.innerHTML = `
                                    <svg class="w-4 h-4 envelope-icon text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5" />
                                    </svg>
                                `;
                                    }
                                }

                                if (typeof toastr !== 'undefined') {
                                    toastr.info(data.message);
                                }
                            }
                        } catch (err) {
                            console.error('Error toggling read status:', err);
                        }
                    }

                    // Delete single message via hover trash button (smooth fade animation)
                    async function deleteSingleMessage(id) {
                        if (!confirm('Move this message to Trash?')) return;

                        try {
                            const res = await fetch(`{{ url('admin/messages') }}/${id}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    _method: 'DELETE'
                                })
                            });

                            const data = await res.json();
                            if (data.success) {
                                const row = document.getElementById(`msg_row_${id}`);
                                if (row) {
                                    row.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                                    row.style.opacity = '0';
                                    row.style.transform = 'translateX(30px)';
                                    setTimeout(() => row.remove(), 300);
                                }
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message || 'Message moved to Trash');
                                }
                            }
                        } catch (err) {
                            window.location.reload();
                        }
                    }

                    // Restore single message from Trash
                    async function restoreSingleMessage(id) {
                        try {
                            const res = await fetch(`{{ url('admin/messages') }}/${id}/restore`, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            });

                            const data = await res.json();
                            if (data.success) {
                                const row = document.getElementById(`msg_row_${id}`);
                                if (row) {
                                    row.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                                    row.style.opacity = '0';
                                    row.style.transform = 'translateX(-30px)';
                                    setTimeout(() => row.remove(), 300);
                                }
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message);
                                }
                            }
                        } catch (err) {
                            window.location.reload();
                        }
                    }

                    // Force delete single message
                    async function forceDeleteSingleMessage(id) {
                        if (!confirm('Permanently delete this message forever? This cannot be undone.')) return;

                        try {
                            const res = await fetch(`{{ url('admin/messages') }}/${id}/force-delete`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    _method: 'DELETE'
                                })
                            });

                            const data = await res.json();
                            if (data.success) {
                                const row = document.getElementById(`msg_row_${id}`);
                                if (row) {
                                    row.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                                    row.style.opacity = '0';
                                    setTimeout(() => row.remove(), 300);
                                }
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(data.message);
                                }
                            }
                        } catch (err) {
                            window.location.reload();
                        }
                    }

                    // Composer background uploaded attachments state
                    let composerAttachments = [];

                    function renderComposerAttachmentChips() {
                        const container = document.getElementById('composer_attachments_container');
                        const hiddenInput = document.getElementById('composer_attachments_json');
                        if (!container) return;

                        hiddenInput.value = JSON.stringify(composerAttachments);

                        if (composerAttachments.length === 0) {
                            container.classList.add('hidden');
                            container.innerHTML = '';
                            return;
                        }

                        container.classList.remove('hidden');
                        container.innerHTML = composerAttachments.map((att, idx) => {
                            const ext = (att.extension || att.name.split('.').pop()).toLowerCase();
                            const isPdf = ext === 'pdf';
                            const isImg = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'].includes(ext);

                            let iconHtml = '';
                            if (isImg) {
                                iconHtml = `<span class="w-4 h-4 rounded bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>`;
                            } else if (isPdf) {
                                iconHtml =
                                    `<span class="px-1 py-0.5 rounded text-[8px] font-black font-mono uppercase bg-rose-600 text-white shrink-0 tracking-tight leading-none">PDF</span>`;
                            } else {
                                iconHtml = `<span class="w-4 h-4 rounded bg-blue-500/20 text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                            </svg>
                        </span>`;
                            }

                            return `
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-white/10 bg-[#0d1627] text-slate-200 text-xs shadow-sm">
                            ${iconHtml}
                            <span class="font-medium truncate max-w-[150px]">${att.name}</span>
                            <span class="text-[10px] text-slate-400 font-mono">(${att.size})</span>
                            <button type="button" onclick="removeComposerAttachment(${idx})" class="ml-1 text-slate-400 hover:text-rose-400 text-xs font-bold cursor-pointer" title="Remove">&times;</button>
                        </div>
                    `;
                        }).join('');
                    }

                    // Asynchronous Background File Upload to Server Folder
                    async function uploadAttachmentsInBackground(input) {
                        if (!input || !input.files || input.files.length === 0) return;

                        const tempId = document.getElementById('composer_temp_id')?.value || '';
                        const statusText = document.getElementById('autosave_status_text');
                        if (statusText) {
                            statusText.textContent = 'Uploading file in background...';
                            statusText.classList.remove('hidden');
                        }

                        for (let i = 0; i < input.files.length; i++) {
                            const file = input.files[i];
                            const formData = new FormData();
                            formData.append('file', file);
                            if (tempId) formData.append('temp_id', tempId);

                            try {
                                const res = await fetch("{{ route('admin.messages.uploadAttachment') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: formData
                                });

                                const data = await res.json();
                                if (data.success && data.attachment) {
                                    composerAttachments.push(data.attachment);
                                    renderComposerAttachmentChips();
                                    triggerDebouncedAutosave();
                                    if (typeof toastr !== 'undefined') {
                                        toastr.success(`Attached ${data.attachment.name}`);
                                    }
                                }
                            } catch (err) {
                                console.error('Attachment upload failed:', err);
                            }
                        }

                        input.value = '';
                        if (statusText) {
                            statusText.textContent = 'Attachment uploaded';
                            setTimeout(() => {
                                statusText.classList.add('hidden');
                            }, 2000);
                        }
                    }

                    // Remove attachment from composer and backend folder
                    async function removeComposerAttachment(idx) {
                        const att = composerAttachments[idx];
                        if (!att) return;

                        const tempId = document.getElementById('composer_temp_id').value;
                        composerAttachments.splice(idx, 1);
                        renderComposerAttachmentChips();
                        triggerDebouncedAutosave();

                        try {
                            await fetch("{{ route('admin.messages.deleteAttachment') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    path: att.path,
                                    temp_id: tempId
                                })
                            });
                        } catch (err) {
                            console.error('Attachment delete failed:', err);
                        }
                    }
                    function openMessagesFilterDrawer() {
                        const drawer = document.getElementById('messagesFilterDrawer');
                        const backdrop = document.getElementById('messagesFilterBackdrop');
                        const btn = document.getElementById('toggleMessagesFilterDrawerBtn');
                        if (!drawer || !backdrop) return;

                        backdrop.classList.remove('opacity-0', 'pointer-events-none');
                        backdrop.classList.add('opacity-100');
                        drawer.classList.remove('translate-x-full');
                        drawer.classList.add('translate-x-0');
                        document.body.classList.add('overflow-hidden');
                        btn?.setAttribute('aria-expanded', 'true');
                        setTimeout(() => document.getElementById('messagesSearchInput')?.focus(), 120);
                    }

                    function closeMessagesFilterDrawer() {
                        const drawer = document.getElementById('messagesFilterDrawer');
                        const backdrop = document.getElementById('messagesFilterBackdrop');
                        const btn = document.getElementById('toggleMessagesFilterDrawerBtn');
                        if (!drawer || !backdrop) return;

                        backdrop.classList.add('opacity-0', 'pointer-events-none');
                        backdrop.classList.remove('opacity-100');
                        drawer.classList.add('translate-x-full');
                        drawer.classList.remove('translate-x-0');
                        document.body.classList.remove('overflow-hidden');
                        btn?.setAttribute('aria-expanded', 'false');
                    }

                    document.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape') {
                            closeMessagesFilterDrawer();
                        }
                    });
                </script>
            @endpush
        @endsection
