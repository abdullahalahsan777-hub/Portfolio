@extends('admin.layout')

@section('title', 'Send Email')
@section('page_title', 'Send Email')
@section('page_subtitle', 'Email Broadcasts')

@push('styles')
    <style>
        /* Obsidian Dark DataTables Theme */
        #sendEmailDataTableCard .dataTables_wrapper {
            color: #cbd5e1;
            font-size: 0.75rem;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_length,
        #sendEmailDataTableCard .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
            color: #94a3b8;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.75rem;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_length select {
            background-color: #0c1424 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 0.65rem !important;
            color: #f8fafc !important;
            padding: 0.35rem 0.65rem !important;
            margin: 0 0.4rem !important;
            outline: none !important;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_filter input {
            background-color: #0c1424 !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 0.75rem !important;
            color: #ffffff !important;
            padding: 0.45rem 0.85rem !important;
            margin-left: 0.5rem !important;
            outline: none !important;
            min-width: 210px;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #06b6d4 !important;
            box-shadow: 0 0 0 1px rgba(6, 182, 212, 0.35) !important;
        }

        #sendEmailDataTable {
            border-collapse: collapse !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            width: 100% !important;
        }

        #sendEmailDataTable thead th {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: #94a3b8 !important;
            font-weight: 700 !important;
        }

        #sendEmailDataTable tbody tr {
            background-color: transparent !important;
        }

        #sendEmailDataTable tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.025) !important;
        }

        #sendEmailDataTable tbody td {
            border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
            vertical-align: middle !important;
        }

        #sendEmailDataTable td.dataTables_empty {
            padding: 3rem 1.5rem !important;
            color: #94a3b8 !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            text-align: center !important;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_info {
            color: #94a3b8 !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem !important;
            padding-top: 1rem !important;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate {
            padding-top: 0.85rem !important;
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            justify-content: flex-end;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: rgba(255, 255, 255, 0.04) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 0.6rem !important;
            color: #cbd5e1 !important;
            padding: 0.35rem 0.7rem !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.72rem !important;
            cursor: pointer !important;
            transition: all 0.15s ease;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled) {
            background: rgba(99, 102, 241, 0.2) !important;
            border-color: rgba(99, 102, 241, 0.45) !important;
            color: #ffffff !important;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #4f46e5 !important;
            border-color: #6366f1 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }

        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        #sendEmailDataTableCard .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.35 !important;
            cursor: not-allowed !important;
            background: transparent !important;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">
        <!-- 1. Header & Global Actions -->
        <div
            class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <div
                        class="w-11 h-11 rounded-2xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center border border-indigo-500/30 shadow-inner">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-2 flex-wrap">
                            <span>Send Email</span>
                        </h1>
                        <p class="text-xs text-slate-400 font-mono">
                            Broadcast emails to Subscribers, Users, Admins, or All audiences
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('admin.send-email.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white shadow-lg shadow-indigo-600/30 transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    <span>Send Email</span>
                </a>
            </div>
        </div>

        <!-- 2. Summary Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.send-email.index', ['status' => 'all'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'all' ? 'border-indigo-500/60 shadow-lg shadow-indigo-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Total Emails</span>
                    <div class="text-2xl font-black font-mono text-white">{{ $totalDispatches }}</div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center border border-indigo-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.send-email.index', ['status' => 'send'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'send' ? 'border-emerald-500/60 shadow-lg shadow-emerald-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Send
                        (Delivered)</span>
                    <div class="text-2xl font-black font-mono text-emerald-400">{{ $sentCount }}</div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.send-email.index', ['status' => 'unsend'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'unsend' ? 'border-amber-500/60 shadow-lg shadow-amber-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Unsend (Server)</span>
                    <div class="text-2xl font-black font-mono text-amber-400">{{ $unsendCount }}</div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center border border-amber-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.send-email.index', ['status' => 'failed'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'failed' ? 'border-rose-500/60 shadow-lg shadow-rose-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Failed (Wrong
                        Email)</span>
                    <div class="text-2xl font-black font-mono text-rose-400">{{ $failedCount }}</div>
                </div>
                <div
                    class="w-10 h-10 rounded-xl bg-rose-500/15 text-rose-400 flex items-center justify-center border border-rose-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- 3. Separated Filter Card -->
        <div class="p-5 sm:p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-white/5">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-8 h-8 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white tracking-tight">Filter Emails</h3>
                        <p class="text-[11px] font-mono text-slate-400">
                            Search and narrow emails by Email ID, recipient, subject, delivery status, or user type
                        </p>
                    </div>
                </div>

                @if ($search !== '' || $statusFilter !== 'all' || $typeFilter !== 'all')
                    <a href="{{ route('admin.send-email.index') }}"
                        class="text-[11px] font-mono text-indigo-400 hover:text-indigo-300 flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-500/10 border border-indigo-500/20 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Reset Filters</span>
                    </a>
                @endif
            </div>

            <form id="historyFilterForm" action="{{ route('admin.send-email.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <!-- Search -->
                    <div class="md:col-span-4 space-y-1.5">
                        <label for="emailHistorySearch"
                            class="block text-[11px] font-mono text-slate-400 uppercase tracking-wider">
                            Search
                        </label>
                        <div class="relative">
                            <input type="text" id="emailHistorySearch" name="search" value="{{ $search }}"
                                placeholder="Search ID, Email, Subject..."
                                class="w-full bg-[#0c1424] border border-white/10 rounded-xl pl-9 pr-3 py-2.5 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3 top-2.5 pointer-events-none" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="md:col-span-3 space-y-1.5">
                        <label for="emailHistoryStatus"
                            class="block text-[11px] font-mono text-slate-400 uppercase tracking-wider">
                            Status
                        </label>
                        <select id="emailHistoryStatus" name="status" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-xs text-white">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="send" {{ $statusFilter === 'send' ? 'selected' : '' }}>Send</option>
                            <option value="unsend" {{ $statusFilter === 'unsend' ? 'selected' : '' }}>Unsend</option>
                            <option value="failed" {{ $statusFilter === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <!-- User Type -->
                    <div class="md:col-span-3 space-y-1.5">
                        <label for="emailHistoryType"
                            class="block text-[11px] font-mono text-slate-400 uppercase tracking-wider">
                            User Type
                        </label>
                        <select id="emailHistoryType" name="recipient_type" onchange="this.form.submit()"
                            class="w-full px-3 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-xs text-white">
                            <option value="all" {{ $typeFilter === 'all' ? 'selected' : '' }}>All Types</option>
                            <option value="subscriber" {{ $typeFilter === 'subscriber' ? 'selected' : '' }}>Subscriber
                            </option>
                            <option value="user" {{ $typeFilter === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $typeFilter === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <!-- Apply Button -->
                    <div class="md:col-span-2">
                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-mono font-bold uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/20 transition-all cursor-pointer">
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- 4. Sent Email History DataTable Card -->
        <div id="sendEmailDataTableCard" class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-white tracking-tight flex items-center gap-2">
                        <span>Sent Email List</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-white/5 text-slate-300 border border-white/10">
                            {{ $dispatches->count() }} {{ Str::plural('Record', $dispatches->count()) }}
                        </span>
                    </h2>
                    <p class="text-xs font-mono text-slate-400 mt-0.5">
                        Track delivery status (Send, Unsend, Failed), attempt counts, resend unsend items, and inspect email design
                    </p>
                </div>

                @if ($unsendCount > 0)
                    <form action="{{ route('admin.send-email.resendAll') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl font-mono font-bold text-xs uppercase tracking-wider bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/35 transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Resend All Unsend ({{ $unsendCount }})</span>
                        </button>
                    </form>
                @endif
            </div>

            <div class="p-5 sm:p-6 overflow-x-auto">
                <table id="sendEmailDataTable" class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-white/[0.03] border-b border-white/10 text-[10px] font-mono uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Email ID</th>
                            <th class="py-3.5 px-5">Recipient</th>
                            <th class="py-3.5 px-5">Subject &amp; Design</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5">Try Count</th>
                            <th class="py-3.5 px-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-xs">
                        @foreach ($dispatches as $dispatch)
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <!-- 1. Unique Email ID & Type -->
                                <td class="py-4 px-5 whitespace-nowrap" data-order="{{ $dispatch->email_id }}">
                                    <div class="flex flex-col gap-1">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 font-mono font-bold text-cyan-300 w-fit">
                                            {{ $dispatch->email_id }}
                                        </span>
                                        <span
                                            class="text-[10px] font-mono uppercase font-bold
                                            {{ $dispatch->recipient_type === 'subscriber' ? 'text-cyan-400' : ($dispatch->recipient_type === 'admin' ? 'text-amber-400' : 'text-indigo-400') }}">
                                            {{ $dispatch->recipient_type_label }}
                                        </span>
                                    </div>
                                </td>

                                <!-- 2. Recipient -->
                                <td class="py-4 px-5">
                                    <div class="font-bold text-white">{{ $dispatch->recipient_name ?: 'Recipient' }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">{{ $dispatch->recipient_email }}
                                    </div>
                                </td>

                                <!-- 3. Subject (links to preview) -->
                                <td class="py-4 px-5 max-w-xs" data-order="{{ $dispatch->created_at->timestamp }}">
                                    <a href="{{ route('admin.send-email.show', $dispatch) }}"
                                        class="font-semibold text-slate-100 hover:text-cyan-300 transition-colors line-clamp-1 block">
                                        {{ $dispatch->subject }}
                                    </a>
                                    <span class="text-[10px] font-mono text-slate-500">
                                        Created {{ $dispatch->created_at->format('M d, Y h:i A') }}
                                    </span>
                                </td>

                                <!-- 4. Status (Send, Unsend, Failed) -->
                                <td class="py-4 px-5" data-order="{{ $dispatch->status }}">
                                    @if ($dispatch->status === \App\Models\EmailDispatch::STATUS_SEND)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Send
                                        </span>
                                        @if ($dispatch->sent_at)
                                            <div class="text-[10px] font-mono text-slate-500 mt-1">
                                                {{ $dispatch->sent_at->format('M d, h:i A') }}
                                            </div>
                                        @endif
                                    @elseif ($dispatch->status === \App\Models\EmailDispatch::STATUS_FAILED)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30"
                                            title="{{ $dispatch->error_message }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                            Failed
                                        </span>
                                        @if ($dispatch->error_message)
                                            <div class="text-[10px] font-mono text-rose-400/90 mt-1 max-w-[200px] truncate"
                                                title="{{ $dispatch->error_message }}">
                                                {{ $dispatch->error_message }}
                                            </div>
                                        @endif
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30"
                                            title="{{ $dispatch->error_message ?: 'Pending delivery or server problem' }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                            Unsend
                                        </span>
                                        <div class="text-[10px] font-mono text-amber-300/80 mt-1 max-w-[200px] truncate"
                                            title="{{ $dispatch->error_message ?: 'Pending delivery' }}">
                                            {{ $dispatch->error_message ?: ($dispatch->attempts === 0 ? 'Pending delivery' : 'Server problem') }}
                                        </div>
                                    @endif
                                </td>

                                <!-- 5. X Time Try to Send -->
                                <td class="py-4 px-5 whitespace-nowrap" data-order="{{ $dispatch->attempts }}">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-500/10 text-indigo-300 border border-indigo-500/25 font-mono font-bold">
                                        {{ $dispatch->attempts }} {{ Str::plural('time', $dispatch->attempts) }} tried
                                    </span>
                                    @if ($dispatch->last_attempted_at)
                                        <div class="text-[10px] font-mono text-slate-500 mt-1">
                                            Last: {{ $dispatch->last_attempted_at->diffForHumans() }}
                                        </div>
                                    @endif
                                </td>

                                <!-- 6. Action: Preview + Resend (for Unsend) + Delete -->
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if ($dispatch->status === \App\Models\EmailDispatch::STATUS_UNSEND)
                                            <form action="{{ route('admin.send-email.resend', $dispatch) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-mono font-bold bg-amber-500/20 hover:bg-amber-500/35 text-amber-300 border border-amber-500/35 transition-all cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                    <span>Resend</span>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.send-email.show', $dispatch) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-mono font-bold bg-indigo-500/15 hover:bg-indigo-500/30 text-indigo-300 border border-indigo-500/30 transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Preview</span>
                                        </a>

                                        <form action="{{ route('admin.send-email.destroy', $dispatch) }}" method="POST"
                                            onsubmit="return confirm('Delete email log {{ $dispatch->email_id }}?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition-all cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            if (typeof $.fn.DataTable === 'undefined' || !$('#sendEmailDataTable').length) {
                return;
            }

            $('#sendEmailDataTable').DataTable({
                pageLength: {{ $perPage }},
                lengthMenu: [
                    [10, 15, 25, 50, 100, -1],
                    [10, 15, 25, 50, 100, 'All']
                ],
                order: [],
                autoWidth: false,
                columnDefs: [
                    { orderable: false, searchable: false, targets: 5 }
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Quick filter rows...',
                    lengthMenu: 'Show _MENU_ entries',
                    emptyTable: 'No email dispatches recorded yet. Click Send Email above to compose your first campaign.',
                    info: 'Showing _START_ to _END_ of _TOTAL_ emails',
                    infoEmpty: 'Showing 0 to 0 of 0 emails',
                    infoFiltered: '(filtered from _MAX_ total emails)',
                    paginate: {
                        previous: '&larr; Prev',
                        next: 'Next &rarr;'
                    }
                }
            });
        });
    </script>
@endpush
