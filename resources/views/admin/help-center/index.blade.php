@extends('admin.layout')

@section('title', 'Help Center')
@section('page_title', 'Help Center')
@section('page_subtitle', 'Updates, Cache & Queue Controls')

@section('content')
    <div class="space-y-6">
        <!-- Header Card -->
        <div class="flex items-center gap-3">
            <div
                class="w-11 h-11 rounded-2xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center border border-cyan-500/30 shadow-inner shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-white tracking-tight">Help Center</h1>
                <p class="text-xs text-slate-400 font-mono">
                    GitHub version synchronization, cache cleanup, and background queue controls
                </p>
            </div>
        </div>

        <!-- 1. SOFTWARE VERSION & GITHUB UPDATE CONTROL -->
        @php
            $uStatus = $updateStatus ?? null;
        @endphp
        @if ($uStatus)
            <div
                class="p-4 sm:p-6 lg:p-8 rounded-3xl bg-[#09101d] border {{ !empty($uStatus['update_available']) ? 'border-amber-500/50 shadow-2xl shadow-amber-500/10' : 'border-white/10 shadow-xl' }} space-y-6">
                <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl {{ !empty($uStatus['update_available']) ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 {{ !empty($uStatus['update_available']) ? 'animate-pulse' : '' }}"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-mono uppercase tracking-widest text-indigo-400">Software
                                    Synchronization</span>
                                @if (!empty($uStatus['update_available']))
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        Update Available
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                        In Sync
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-xl font-bold text-white mt-0.5">Software Version &amp; GitHub Update Control
                            </h2>
                            <p class="text-xs text-slate-400">Automated conflict-healing git merge, database migrations, and
                                cache purges.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap sm:flex-nowrap">
                        <a href="{{ route('admin.systemUpdate.check', ['refresh' => 1]) }}"
                            class="px-3.5 py-2 rounded-xl text-xs font-mono font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-all flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span class="whitespace-nowrap">Check GitHub</span>
                        </a>

                        <button type="button" onclick="openSystemUpdateModal()"
                            class="system-update-btn px-4 py-2 rounded-xl text-xs font-mono font-bold uppercase tracking-wider {{ !empty($uStatus['update_available']) ? 'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-black shadow-lg shadow-amber-500/30' : 'bg-indigo-600 hover:bg-indigo-500 text-white' }} transition-all flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span
                                class="whitespace-nowrap">{{ !empty($uStatus['update_available']) ? 'Update Software Now' : 'Force Sync / Update' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Status Metrics Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-2xl bg-black/40 border border-white/5 space-y-1">
                        <span class="text-[11px] font-mono text-slate-400 block">Installed Version</span>
                        <div class="text-lg font-bold font-mono text-white flex items-center gap-2">
                            <span>{{ $uStatus['current_version'] }}</span>
                            <span
                                class="px-2 py-0.5 rounded text-[10px] font-mono bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">Release</span>
                        </div>
                        <span class="text-[10px] font-mono text-slate-500">Local Software Release</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-black/40 border border-white/5 space-y-1">
                        <span class="text-[11px] font-mono text-slate-400 block">Current Local Commit</span>
                        <div class="text-lg font-bold font-mono text-indigo-400">
                            {{ $uStatus['current_commit'] }}
                        </div>
                        <span class="text-[10px] font-mono text-slate-400 truncate block"
                            title="{{ $uStatus['current_commit_msg'] }}">
                            {{ Str::limit($uStatus['current_commit_msg'], 28) }}
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-black/40 border border-white/5 space-y-1">
                        <span class="text-[11px] font-mono text-slate-400 block">Remote GitHub Commit</span>
                        <div
                            class="text-lg font-bold font-mono {{ !empty($uStatus['update_available']) ? 'text-amber-400' : 'text-emerald-400' }}">
                            {{ $uStatus['remote_commit'] }}
                        </div>
                        <span class="text-[10px] font-mono text-slate-400 truncate block"
                            title="{{ $uStatus['remote_commit_msg'] }}">
                            {{ Str::limit($uStatus['remote_commit_msg'], 28) }}
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-black/40 border border-white/5 space-y-1">
                        <span class="text-[11px] font-mono text-slate-400 block">Sync Status</span>
                        <div
                            class="text-lg font-bold font-mono {{ !empty($uStatus['update_available']) ? 'text-amber-300' : 'text-emerald-300' }}">
                            @if (!empty($uStatus['is_behind']))
                                Behind ({{ $uStatus['commits_behind'] }} new)
                            @elseif (!empty($uStatus['has_new_version']))
                                New Version Available
                            @else
                                Up to Date
                            @endif
                        </div>
                        <span class="text-[10px] font-mono text-slate-500">Last checked:
                            {{ $uStatus['last_checked_at'] }}</span>
                    </div>
                </div>

                <!-- Pending Commits List if Behind -->
                @if (!empty($uStatus['recent_remote_commits']))
                    <div class="p-4 rounded-2xl bg-black/30 border border-amber-500/20 space-y-2">
                        <div class="flex items-center justify-between text-xs font-mono">
                            <span class="text-amber-400 font-bold uppercase">Pending GitHub Commits To Pull</span>
                            <span class="text-slate-400">{{ count($uStatus['recent_remote_commits']) }} commits</span>
                        </div>
                        <div class="divide-y divide-white/5">
                            @foreach ($uStatus['recent_remote_commits'] as $c)
                                <div class="py-2 flex items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2 truncate">
                                        <span
                                            class="font-mono text-amber-300 bg-amber-500/10 px-1.5 py-0.5 rounded text-[11px] border border-amber-500/20">{{ $c['hash'] }}</span>
                                        <span class="text-white truncate">{{ $c['msg'] }}</span>
                                    </div>
                                    <div class="text-[10px] font-mono text-slate-400 shrink-0">
                                        {{ $c['date'] }} &bull; {{ $c['author'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Self-Healing Feature Banner -->
                <div
                    class="p-3.5 rounded-xl bg-white/[0.02] border border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs font-mono text-slate-400">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Automated Error-Healing: Stashes local edits, auto-resolves merge conflicts, migrates
                            database, and purges all caches.</span>
                    </div>
                    <a href="{{ $uStatus['repo_url'] }}" target="_blank"
                        class="text-indigo-400 hover:text-indigo-300 underline shrink-0">
                        GitHub Repo ↗
                    </a>
                </div>
            </div>
        @endif

        <!-- 2. APPLICATION CACHE & SPEED MANAGEMENT -->
        <div class="p-4 sm:p-6 lg:p-8 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-6">
            <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-mono uppercase tracking-widest text-indigo-400">Cache Invalidation</span>
                    <h2 class="text-xl font-bold text-white mt-1">Application Cache &amp; Speed Management</h2>
                    <p class="text-xs text-slate-400">Purge stale compiled files or reset application caches after content
                        adjustments.</p>
                </div>
                <form action="{{ route('admin.maintenance.clearCache') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="type" value="optimize">
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg transition-all text-center">
                        Purge All Caches (Full Optimize)
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- App Data Cache -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/5 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-bold text-sm text-white">App Cache</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Clears application level cache data store.</p>
                    </div>
                    <form action="{{ route('admin.maintenance.clearCache') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="data">
                        <button type="submit"
                            class="w-full py-2 px-3 rounded-lg text-xs font-mono bg-slate-800 hover:bg-slate-700 text-slate-300">
                            Clear Cache
                        </button>
                    </form>
                </div>

                <!-- Config Cache -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/5 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-bold text-sm text-white">Config Cache</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Clears cached configuration and env files.</p>
                    </div>
                    <form action="{{ route('admin.maintenance.clearCache') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="config">
                        <button type="submit"
                            class="w-full py-2 px-3 rounded-lg text-xs font-mono bg-slate-800 hover:bg-slate-700 text-slate-300">
                            Clear Config
                        </button>
                    </form>
                </div>

                <!-- Route Cache -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/5 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-bold text-sm text-white">Route Cache</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Clears compiled route registration map.</p>
                    </div>
                    <form action="{{ route('admin.maintenance.clearCache') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="routes">
                        <button type="submit"
                            class="w-full py-2 px-3 rounded-lg text-xs font-mono bg-slate-800 hover:bg-slate-700 text-slate-300">
                            Clear Routes
                        </button>
                    </form>
                </div>

                <!-- Compiled Views -->
                <div class="p-5 rounded-2xl bg-black/40 border border-white/5 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-bold text-sm text-white">Compiled Views</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Clears compiled Blade template files.</p>
                    </div>
                    <form action="{{ route('admin.maintenance.clearCache') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="views">
                        <button type="submit"
                            class="w-full py-2 px-3 rounded-lg text-xs font-mono bg-slate-800 hover:bg-slate-700 text-slate-300">
                            Clear Views
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. JOBS QUEUE & BACKGROUND WORKER CONTROL -->
        <div
            class="p-4 sm:p-6 lg:p-8 rounded-3xl bg-[#09101d] border border-cyan-500/20 shadow-xl space-y-6 relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-cyan-500/5 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-cyan-500/10 text-cyan-400 border border-cyan-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                        Asynchronous Pipeline
                    </div>
                    <h2 class="text-xl font-bold text-white mt-1">Jobs Queue &amp; Background Worker Control</h2>
                    <p class="text-xs text-slate-400">
                        All application events (Login, Logout, Store, Update, Delete, Notifications, Mail Dispatches)
                        redirect instantly with zero latency and are processed by the Queue Worker.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div
                        class="px-3 py-1.5 rounded-xl bg-black/40 border border-white/10 text-xs font-mono flex items-center gap-2">
                        <span class="text-slate-400">Driver:</span>
                        <span class="text-cyan-400 font-bold uppercase">{{ $systemInfo['queue_connection'] }}</span>
                    </div>
                    <div
                        class="px-3 py-1.5 rounded-xl bg-black/40 border border-white/10 text-xs font-mono flex items-center gap-2">
                        <span class="text-slate-400">Waiting:</span>
                        <span class="text-emerald-400 font-bold">{{ $systemInfo['queue_pending_jobs'] }} job(s)</span>
                    </div>
                    <div
                        class="px-3 py-1.5 rounded-xl bg-black/40 border border-white/10 text-xs font-mono flex items-center gap-2">
                        <span class="text-slate-400">Failed:</span>
                        <span
                            class="{{ $systemInfo['queue_failed_jobs'] > 0 ? 'text-rose-400 font-bold' : 'text-slate-500' }}">
                            {{ $systemInfo['queue_failed_jobs'] }} job(s)
                        </span>
                    </div>
                </div>
            </div>

            <!-- Worker Actions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Process Batch Now -->
                <div
                    class="p-5 rounded-2xl bg-black/40 border border-cyan-500/30 hover:border-cyan-500/50 transition-all flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-sm text-white">Process Queue Batch</h3>
                            <span class="text-[10px] font-mono text-cyan-400">worker</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Processes all pending jobs in the queue immediately until empty.
                        </p>
                    </div>
                    <form action="{{ route('admin.maintenance.queueWork') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 px-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-cyan-600 hover:bg-cyan-500 text-white shadow-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Run Worker Batch</span>
                        </button>
                    </form>
                </div>

                <!-- 2. Retry Failed Jobs -->
                <div
                    class="p-5 rounded-2xl bg-black/40 border border-white/5 hover:border-amber-500/40 transition-all flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-sm text-white">Retry Failed Jobs</h3>
                            <span class="text-[10px] font-mono text-amber-400">retry</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Pushes all failed job entries back into the pending queue for re-processing.
                        </p>
                    </div>
                    <form action="{{ route('admin.maintenance.queueRetry') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 px-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-600/80 hover:bg-amber-500 text-white shadow-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Retry All Failed</span>
                        </button>
                    </form>
                </div>

                <!-- 3. Flush Failed Jobs -->
                <div
                    class="p-5 rounded-2xl bg-black/40 border border-white/5 hover:border-rose-500/40 transition-all flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-sm text-white">Flush Failed Jobs</h3>
                            <span class="text-[10px] font-mono text-rose-400">flush</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Deletes all records from the failed jobs log permanently.
                        </p>
                    </div>
                    <form action="{{ route('admin.maintenance.queueFlush') }}" method="POST"
                        onsubmit="return confirm('Flush all failed jobs?');">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 px-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-slate-800 hover:bg-rose-950 hover:text-rose-300 text-slate-300 border border-white/5 transition-all">
                            Flush Failed Records
                        </button>
                    </form>
                </div>

                <!-- 4. Purge Pending Queue -->
                <div
                    class="p-5 rounded-2xl bg-black/40 border border-white/5 hover:border-rose-500/40 transition-all flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-sm text-white">Purge Pending Queue</h3>
                            <span class="text-[10px] font-mono text-rose-400">clear</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Deletes all unexecuted jobs from the queue table.
                        </p>
                    </div>
                    <form action="{{ route('admin.maintenance.queueClear') }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to purge all pending jobs in the queue?');">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 px-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-slate-800 hover:bg-rose-950 hover:text-rose-300 text-slate-300 border border-white/5 transition-all">
                            Purge Waiting Queue
                        </button>
                    </form>
                </div>
            </div>

            <!-- Terminal Command Quick Info -->
            <div
                class="p-4 rounded-2xl bg-black/50 border border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs font-mono">
                <div class="flex items-center gap-2 text-slate-300">
                    <span class="text-cyan-400 font-bold">&gt;_</span>
                    <span>Continuous Daemon Command:</span>
                    <code class="px-2 py-0.5 rounded bg-black/70 text-cyan-300 border border-cyan-500/30">php artisan
                        queue:work --tries=3</code>
                </div>
                <span class="text-[11px] text-slate-500">Auto-scheduled via Laravel console scheduler every minute</span>
            </div>
        </div>
    </div>
@endsection
