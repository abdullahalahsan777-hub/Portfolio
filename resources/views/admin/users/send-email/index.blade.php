@extends('admin.layout')

@section('title', 'Send Email Studio')
@section('page_title', 'Send Email')
@section('page_subtitle', 'User Management & Broadcasts')

@push('styles')
    <style>
        .recipient-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .recipient-scroll::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.4);
            border-radius: 9999px;
        }
        .recipient-scroll::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.35);
            border-radius: 9999px;
        }
        .recipient-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(99, 102, 241, 0.55);
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">
        <!-- 1. Header & Queue Control Bar -->
        <div
            class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <div
                        class="w-11 h-11 rounded-2xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center border border-cyan-500/30 shadow-inner">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-2 flex-wrap">
                            <span>Send Email</span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                Jobs Queue
                            </span>
                        </h1>
                        <p class="text-xs text-slate-400 font-mono">
                            Dispatch designed emails via background Jobs Queue to Subscribers, Users, Admins, or All
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- Pending Queue Indicator & Worker Trigger -->
                <div class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-xs font-mono flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ $pendingQueueCount > 0 ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400' }}"></span>
                    <span class="text-slate-300">Queue:</span>
                    <strong class="{{ $pendingQueueCount > 0 ? 'text-amber-300' : 'text-emerald-300' }}">
                        {{ $pendingQueueCount }} {{ Str::plural('Job', $pendingQueueCount) }}
                    </strong>
                </div>

                <form action="{{ route('admin.users.send-email.processQueue') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-mono font-bold text-xs uppercase tracking-wider {{ $pendingQueueCount > 0 ? 'bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/25' : 'bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10' }} transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Run Queue Worker</span>
                    </button>
                </form>

                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 transition-all">
                    <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>All Users</span>
                </a>
            </div>
        </div>

        <!-- 2. Summary Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.send-email.index', ['status' => 'all'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'all' ? 'border-indigo-500/60 shadow-lg shadow-indigo-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Total Emails</span>
                    <div class="text-2xl font-black font-mono text-white">{{ $totalDispatches }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center border border-indigo-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.users.send-email.index', ['status' => 'send'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'send' ? 'border-emerald-500/60 shadow-lg shadow-emerald-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Send (Delivered)</span>
                    <div class="text-2xl font-black font-mono text-emerald-400">{{ $sentCount }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.users.send-email.index', ['status' => 'unsend'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'unsend' ? 'border-amber-500/60 shadow-lg shadow-amber-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Unsend (Server / Queue)</span>
                    <div class="text-2xl font-black font-mono text-amber-400">{{ $unsendCount }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center border border-amber-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.users.send-email.index', ['status' => 'failed'] + request()->except('status', 'page')) }}"
                class="p-4 rounded-2xl bg-[#09101d] border {{ $statusFilter === 'failed' ? 'border-rose-500/60 shadow-lg shadow-rose-500/10' : 'border-white/10 hover:border-white/20' }} transition-all flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-mono text-slate-400 uppercase tracking-wider block">Failed (Wrong Email)</span>
                    <div class="text-2xl font-black font-mono text-rose-400">{{ $failedCount }}</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-500/15 text-rose-400 flex items-center justify-center border border-rose-500/20">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- 3. Email Composer Card -->
        <div x-data="sendEmailComposer()"
            class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-white/[0.02] border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                        <span>Compose &amp; Queue Campaign Email</span>
                    </h2>
                    <p class="text-[11px] font-mono text-slate-400 mt-0.5">
                        1. Choose Audience Group via Select2 &rarr; 2. Uncheck anyone to skip &rarr; 3. Design Email &amp; Send
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-mono font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/25 self-start sm:self-auto"
                    x-text="selectedTokens.length + ' Recipient(s) Selected'">
                </span>
            </div>

            @if ($errors->any())
                <div class="mx-6 mt-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>&bull; {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form id="sendEmailForm" action="{{ route('admin.users.send-email.send') }}" method="POST"
                @submit="handleFormSubmit($event)" class="p-6">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Left: Select2 Audience & Checkable Email List -->
                    <div class="lg:col-span-5 flex flex-col space-y-4">
                        <!-- Step 1: Select2 Audience Picker -->
                        <div>
                            <label for="audienceGroupSelect" class="block text-xs font-mono text-slate-300 font-bold mb-1.5">
                                1. Select Audience Group *
                            </label>
                            <select id="audienceGroupSelect" name="audience_group"
                                class="no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500">
                                <option value="subscribers">Subscribers ({{ count($audienceCatalog['subscribers']) }})</option>
                                <option value="users">Users ({{ count($audienceCatalog['users']) }})</option>
                                <option value="admins">Admins ({{ count($audienceCatalog['admins']) }})</option>
                                <option value="all">All — Subscribers, Users &amp; Admins ({{ count($audienceCatalog['all']) }})</option>
                            </select>
                        </div>

                        <!-- Step 2: Check / Uncheck Recipients List -->
                        <div class="flex-1 flex flex-col rounded-2xl bg-[#060b13] border border-white/10 overflow-hidden">
                            <div class="p-3.5 border-b border-white/10 space-y-2.5 bg-white/[0.02]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono font-bold text-slate-200">
                                        2. Recipient Email List
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="checkAll()"
                                            class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold bg-indigo-500/20 hover:bg-indigo-500/35 text-indigo-300 border border-indigo-500/30 transition-colors cursor-pointer">
                                            Check All
                                        </button>
                                        <button type="button" @click="uncheckAll()"
                                            class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition-colors cursor-pointer">
                                            Uncheck All
                                        </button>
                                    </div>
                                </div>

                                <div class="relative">
                                    <input type="text" x-model="recipientSearch"
                                        placeholder="Filter email list by name or email..."
                                        class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-[#0c1424] border border-white/10 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-500">
                                    <svg class="w-3.5 h-3.5 text-slate-500 absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>

                            <div class="p-2.5 max-h-[370px] overflow-y-auto recipient-scroll space-y-1.5">
                                <template x-if="filteredRecipients.length === 0">
                                    <div class="py-10 text-center text-xs font-mono text-slate-500">
                                        No recipients found in this audience group.
                                    </div>
                                </template>

                                <template x-for="item in filteredRecipients" :key="item.token">
                                    <label
                                        class="flex items-center justify-between gap-2.5 p-2.5 rounded-xl border transition-all cursor-pointer select-none"
                                        :class="isChecked(item.token)
                                            ? 'bg-indigo-500/10 border-indigo-500/35 hover:border-indigo-400/50'
                                            : 'bg-white/[0.02] border-white/5 opacity-60 hover:opacity-90'">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <input type="checkbox" name="recipients[]" :value="item.token"
                                                :checked="isChecked(item.token)"
                                                @change="toggleToken(item.token)"
                                                class="w-4 h-4 rounded border-white/20 bg-[#0c1424] text-indigo-500 focus:ring-indigo-500/40 shrink-0 cursor-pointer">
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-white truncate" x-text="item.name"></div>
                                                <div class="text-[11px] font-mono text-slate-400 truncate" x-text="item.email"></div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase border"
                                                :class="{
                                                    'bg-cyan-500/15 text-cyan-300 border-cyan-500/30': item.type === 'subscriber',
                                                    'bg-indigo-500/15 text-indigo-300 border-indigo-500/30': item.type === 'user',
                                                    'bg-amber-500/15 text-amber-300 border-amber-500/30': item.type === 'admin'
                                                }"
                                                x-text="item.type_label">
                                            </span>
                                        </div>
                                    </label>
                                </template>
                            </div>

                            <div class="px-3.5 py-2 border-t border-white/10 bg-white/[0.02] flex items-center justify-between text-[11px] font-mono text-slate-400">
                                <span>Uncheck any row to exclude</span>
                                <span class="text-cyan-300 font-bold" x-text="selectedTokens.length + ' / ' + currentRecipients.length + ' Active'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Subject & Summernote Designer -->
                    <div class="lg:col-span-7 flex flex-col space-y-4">
                        <div>
                            <label for="emailSubjectInput" class="block text-xs font-mono text-slate-300 font-bold mb-1.5">
                                Email Subject *
                            </label>
                            <input type="text" id="emailSubjectInput" name="subject" required maxlength="255"
                                value="{{ old('subject') }}"
                                placeholder="e.g. Monthly Portfolio Updates, Security Notice, or Exclusive Launch..."
                                class="w-full px-4 py-2.5 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                        </div>

                        <div class="flex-1 flex flex-col">
                            <label for="emailBodyEditor" class="block text-xs font-mono text-slate-300 font-bold mb-1.5">
                                Email Design &amp; Long Content (Summernote Editor) *
                            </label>
                            <textarea id="emailBodyEditor" name="body" data-height="310" rows="8" required
                                placeholder="Write your formatted email, add headings, tables, images, links, or custom styles..."
                                class="summernote w-full px-4 py-3 rounded-xl bg-[#060b13] border border-white/10 text-white text-sm">{{ old('body') }}</textarea>
                        </div>

                        <div x-show="clientError" x-cloak
                            class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-mono"
                            x-text="clientError">
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-white/10">
                            <p class="text-[11px] font-mono text-slate-400">
                                Every checked recipient receives a unique ID (<span class="text-cyan-300">SID</span> / <span class="text-indigo-300">UID</span> / <span class="text-amber-300">AID</span>) &amp; dispatches via Laravel Jobs Queue.
                            </p>
                            <button type="submit" :disabled="submitting"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer disabled:opacity-60">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                <span x-text="submitting ? 'Queueing...' : ('Send Email (' + selectedTokens.length + ')')"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- 4. Sent / Dispatch Email History List -->
        <div class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-white/10 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-white tracking-tight flex items-center gap-2">
                        <span>Sent &amp; Queued Email List</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-white/5 text-slate-300 border border-white/10">
                            {{ $dispatches->total() }} {{ Str::plural('Record', $dispatches->total()) }}
                        </span>
                    </h2>
                    <p class="text-xs font-mono text-slate-400 mt-0.5">
                        Track delivery status (Send, Unsend, Failed), attempt counts, resend unsend items, and inspect email design
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($unsendCount > 0)
                        <form action="{{ route('admin.users.send-email.resendAll') }}" method="POST" class="inline">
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

                    <form id="historyFilterForm" action="{{ route('admin.users.send-email.index') }}" method="GET"
                        class="flex flex-wrap items-center gap-2">
                        <input type="text" name="search" value="{{ $search }}"
                            placeholder="Search ID, Email, Subject..."
                            class="px-3.5 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-500">

                        <div class="w-36">
                            <select name="status" onchange="this.form.submit()"
                                class="w-full px-3 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-xs text-white">
                                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="send" {{ $statusFilter === 'send' ? 'selected' : '' }}>Send</option>
                                <option value="unsend" {{ $statusFilter === 'unsend' ? 'selected' : '' }}>Unsend</option>
                                <option value="failed" {{ $statusFilter === 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>

                        <div class="w-36">
                            <select name="recipient_type" onchange="this.form.submit()"
                                class="w-full px-3 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-xs text-white">
                                <option value="all" {{ $typeFilter === 'all' ? 'selected' : '' }}>All Types</option>
                                <option value="subscriber" {{ $typeFilter === 'subscriber' ? 'selected' : '' }}>Subscriber</option>
                                <option value="user" {{ $typeFilter === 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ $typeFilter === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="px-3.5 py-2 rounded-xl text-xs font-mono font-bold bg-indigo-600/80 hover:bg-indigo-500 text-white transition-all cursor-pointer">
                            Filter
                        </button>
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white/[0.03] border-b border-white/10 text-[10px] font-mono uppercase tracking-wider text-slate-400">
                            <th class="py-3.5 px-5">Email ID</th>
                            <th class="py-3.5 px-5">Recipient</th>
                            <th class="py-3.5 px-5">Subject &amp; Design</th>
                            <th class="py-3.5 px-5">Status</th>
                            <th class="py-3.5 px-5">Try Count</th>
                            <th class="py-3.5 px-5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-xs">
                        @forelse ($dispatches as $dispatch)
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <!-- 1. Unique Email ID & Type -->
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white/5 border border-white/10 font-mono font-bold text-cyan-300 w-fit">
                                            {{ $dispatch->email_id }}
                                        </span>
                                        <span class="text-[10px] font-mono uppercase font-bold
                                            {{ $dispatch->recipient_type === 'subscriber' ? 'text-cyan-400' : ($dispatch->recipient_type === 'admin' ? 'text-amber-400' : 'text-indigo-400') }}">
                                            {{ $dispatch->recipient_type_label }}
                                        </span>
                                    </div>
                                </td>

                                <!-- 2. Recipient -->
                                <td class="py-4 px-5">
                                    <div class="font-bold text-white">{{ $dispatch->recipient_name ?: 'Recipient' }}</div>
                                    <div class="text-[11px] font-mono text-slate-400">{{ $dispatch->recipient_email }}</div>
                                </td>

                                <!-- 3. Subject (links to preview) -->
                                <td class="py-4 px-5 max-w-xs">
                                    <a href="{{ route('admin.users.send-email.show', $dispatch) }}"
                                        class="font-semibold text-slate-100 hover:text-cyan-300 transition-colors line-clamp-1 block">
                                        {{ $dispatch->subject }}
                                    </a>
                                    <span class="text-[10px] font-mono text-slate-500">
                                        Created {{ $dispatch->created_at->format('M d, Y h:i A') }}
                                    </span>
                                </td>

                                <!-- 4. Status (Send, Unsend, Failed) -->
                                <td class="py-4 px-5">
                                    @if ($dispatch->status === \App\Models\EmailDispatch::STATUS_SEND)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                            Send
                                        </span>
                                        @if ($dispatch->sent_at)
                                            <div class="text-[10px] font-mono text-slate-500 mt-1">
                                                {{ $dispatch->sent_at->format('M d, h:i A') }}
                                            </div>
                                        @endif
                                    @elseif ($dispatch->status === \App\Models\EmailDispatch::STATUS_FAILED)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30"
                                            title="{{ $dispatch->error_message }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                            Failed
                                        </span>
                                        @if ($dispatch->error_message)
                                            <div class="text-[10px] font-mono text-rose-400/90 mt-1 max-w-[200px] truncate" title="{{ $dispatch->error_message }}">
                                                {{ $dispatch->error_message }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30"
                                            title="{{ $dispatch->error_message ?: 'Waiting in queue or temporary server issue' }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                            Unsend
                                        </span>
                                        <div class="text-[10px] font-mono text-amber-300/80 mt-1 max-w-[200px] truncate"
                                            title="{{ $dispatch->error_message ?: 'Queued for worker processing' }}">
                                            {{ $dispatch->error_message ?: ($dispatch->attempts === 0 ? 'Waiting in Jobs Queue' : 'Server problem') }}
                                        </div>
                                    @endif
                                </td>

                                <!-- 5. X Time Try to Send -->
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-500/10 text-indigo-300 border border-indigo-500/25 font-mono font-bold">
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
                                            <form action="{{ route('admin.users.send-email.resend', $dispatch) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-mono font-bold bg-amber-500/20 hover:bg-amber-500/35 text-amber-300 border border-amber-500/35 transition-all cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                    <span>Resend</span>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.users.send-email.show', $dispatch) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-mono font-bold bg-indigo-500/15 hover:bg-indigo-500/30 text-indigo-300 border border-indigo-500/30 transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Preview</span>
                                        </a>

                                        <form action="{{ route('admin.users.send-email.destroy', $dispatch) }}" method="POST"
                                            onsubmit="return confirm('Delete email log {{ $dispatch->email_id }}?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition-all cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-14 text-center">
                                    <div class="text-sm font-bold text-slate-300">No email dispatches recorded yet</div>
                                    <p class="text-xs font-mono text-slate-500 mt-1">
                                        Select an audience above, design your message in Summernote, and click Send Email to queue delivery.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($dispatches->hasPages())
                <div class="p-4 border-t border-white/10">
                    {{ $dispatches->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const audienceCatalog = @json($audienceCatalog);
            const initialGroup = @json(old('audience_group', 'subscribers'));
            const initialOldRecipients = @json(old('recipients'));

            window.sendEmailComposer = function() {
                return {
                    audienceGroup: initialGroup,
                    recipientSearch: '',
                    selectedTokens: [],
                    clientError: '',
                    submitting: false,

                    get currentRecipients() {
                        return audienceCatalog[this.audienceGroup] || [];
                    },

                    get filteredRecipients() {
                        const q = (this.recipientSearch || '').trim().toLowerCase();
                        if (!q) return this.currentRecipients;
                        return this.currentRecipients.filter(item =>
                            (item.name || '').toLowerCase().includes(q) ||
                            (item.email || '').toLowerCase().includes(q) ||
                            (item.type_label || '').toLowerCase().includes(q)
                        );
                    },

                    isChecked(token) {
                        return this.selectedTokens.includes(token);
                    },

                    toggleToken(token) {
                        if (this.selectedTokens.includes(token)) {
                            this.selectedTokens = this.selectedTokens.filter(t => t !== token);
                        } else {
                            this.selectedTokens = [...this.selectedTokens, token];
                        }
                    },

                    checkAll() {
                        this.selectedTokens = this.currentRecipients.map(item => item.token);
                    },

                    uncheckAll() {
                        this.selectedTokens = [];
                    },

                    switchAudienceGroup(group) {
                        this.audienceGroup = group || 'subscribers';
                        this.recipientSearch = '';
                        this.checkAll();
                    },

                    initAudienceSelect2() {
                        if (typeof jQuery === 'undefined' || !jQuery.fn.select2) return;
                        const $el = jQuery('#audienceGroupSelect');
                        if (!$el.length || $el.hasClass('select2-hidden-accessible')) return;

                        const self = this;
                        $el.val(this.audienceGroup);
                        $el.select2({
                            width: '100%',
                            minimumResultsForSearch: -1,
                            placeholder: 'Select audience group...'
                        });

                        $el.on('change', function() {
                            const val = jQuery(this).val() || 'subscribers';
                            self.switchAudienceGroup(val);
                        });
                    },

                    handleFormSubmit(event) {
                        this.clientError = '';

                        if (this.selectedTokens.length === 0) {
                            event.preventDefault();
                            this.clientError = 'Please check at least one recipient email address before sending.';
                            return false;
                        }

                        if (typeof jQuery !== 'undefined' && jQuery.fn.summernote) {
                            const $editor = jQuery('#emailBodyEditor');
                            if ($editor.hasClass('summernote-initialized')) {
                                const code = $editor.summernote('code');
                                $editor.val(code);
                                if ($editor.summernote('isEmpty')) {
                                    event.preventDefault();
                                    this.clientError = 'Please write and design your email message inside the Summernote editor.';
                                    $editor.summernote('focus');
                                    return false;
                                }
                            }
                        }

                        this.submitting = true;
                        return true;
                    },

                    init() {
                        if (Array.isArray(initialOldRecipients)) {
                            this.selectedTokens = [...initialOldRecipients];
                        } else {
                            this.checkAll();
                        }

                        this.$nextTick(() => {
                            this.initAudienceSelect2();
                            if (typeof window.initSummernoteEditors === 'function') {
                                window.initSummernoteEditors();
                            }
                        });
                    }
                };
            };
        })();
    </script>
@endpush
