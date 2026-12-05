@extends('admin.layout')

@section('title', 'Email Preview: ' . $dispatch->email_id)
@section('page_title', 'Email Design Preview')
@section('page_subtitle', $dispatch->email_id)

@section('content')
    <div x-data="{ viewport: 'desktop' }" class="space-y-6">
        <!-- 1. Top Action & Breadcrumb Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-cyan-400 transition-colors">Users</a>
                    <span>/</span>
                    <a href="{{ route('admin.users.send-email.index') }}" class="hover:text-cyan-400 transition-colors">Send Email</a>
                    <span>/</span>
                    <span class="text-cyan-300 font-bold">{{ $dispatch->email_id }}</span>
                </div>
                <h1 class="text-xl font-black text-white tracking-tight flex items-center gap-2.5 flex-wrap">
                    <span>{{ $dispatch->subject }}</span>
                    <span class="px-2.5 py-0.5 rounded-lg bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 font-mono text-xs font-bold">
                        {{ $dispatch->recipient_type_label }} ID: {{ $dispatch->email_id }}
                    </span>
                </h1>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                @if ($dispatch->status === \App\Models\EmailDispatch::STATUS_UNSEND)
                    <form action="{{ route('admin.users.send-email.resend', $dispatch) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-mono font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/25 transition-all cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Resend Email</span>
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.users.send-email.render', $dispatch) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-mono font-bold text-xs uppercase tracking-wider bg-indigo-600/20 hover:bg-indigo-600/35 text-indigo-300 border border-indigo-500/30 transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Open Full Screen</span>
                </a>

                <a href="{{ route('admin.users.send-email.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 transition-all">
                    <span>&larr; Back to Send Email</span>
                </a>
            </div>
        </div>

        <!-- 2. Dispatch Metadata Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-[#09101d] border border-white/10 space-y-1">
                <span class="text-[10px] font-mono uppercase text-slate-400 block">Recipient</span>
                <div class="text-sm font-bold text-white">{{ $dispatch->recipient_name ?: 'Recipient' }}</div>
                <div class="text-xs font-mono text-cyan-300 break-all">{{ $dispatch->recipient_email }}</div>
            </div>

            <div class="p-4 rounded-2xl bg-[#09101d] border border-white/10 space-y-1">
                <span class="text-[10px] font-mono uppercase text-slate-400 block">Email ID &amp; Type</span>
                <div class="text-sm font-black font-mono text-white">{{ $dispatch->email_id }}</div>
                <div class="text-xs font-mono text-slate-400">Type: {{ $dispatch->recipient_type_label }}</div>
            </div>

            <div class="p-4 rounded-2xl bg-[#09101d] border border-white/10 space-y-1">
                <span class="text-[10px] font-mono uppercase text-slate-400 block">Delivery Status</span>
                <div>
                    @if ($dispatch->status === \App\Models\EmailDispatch::STATUS_SEND)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                            Send (Delivered)
                        </span>
                    @elseif ($dispatch->status === \App\Models\EmailDispatch::STATUS_FAILED)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-rose-500/15 text-rose-300 border border-rose-500/30">
                            Failed (Wrong Email)
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                            Unsend
                        </span>
                    @endif
                </div>
                <div class="text-[11px] font-mono text-slate-400">
                    @if ($dispatch->sent_at)
                        Sent {{ $dispatch->sent_at->format('M d, Y h:i A') }}
                    @else
                        Created {{ $dispatch->created_at->format('M d, Y h:i A') }}
                    @endif
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-[#09101d] border border-white/10 space-y-1">
                <span class="text-[10px] font-mono uppercase text-slate-400 block">Attempts &amp; Sender</span>
                <div class="text-sm font-black font-mono text-indigo-300">
                    {{ $dispatch->attempts }} {{ Str::plural('time', $dispatch->attempts) }} tried
                </div>
                <div class="text-xs font-mono text-slate-400">
                    By: {{ optional($dispatch->sender)->name ?? 'System' }}
                </div>
            </div>
        </div>

        @if (!empty($dispatch->error_message))
            <div class="p-4 rounded-2xl {{ $dispatch->status === 'failed' ? 'bg-rose-500/10 border-rose-500/30 text-rose-300' : 'bg-amber-500/10 border-amber-500/30 text-amber-300' }} border text-xs font-mono">
                <strong class="uppercase">Diagnostic Note:</strong> {{ $dispatch->error_message }}
            </div>
        @endif

        <!-- 3. Rendered Email Design Preview -->
        <div class="rounded-3xl bg-[#09101d] border border-white/10 shadow-2xl overflow-hidden">
            <div class="px-6 py-4 bg-white/[0.02] border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500/70"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500/70"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/70"></span>
                    <span class="ml-2 text-xs font-mono text-slate-300 font-bold">
                        Rendered Email Design (Exact Sent Output)
                    </span>
                </div>

                <div class="inline-flex items-center p-1 rounded-xl bg-[#060b13] border border-white/10">
                    <button type="button" @click="viewport = 'desktop'"
                        :class="viewport === 'desktop' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white'"
                        class="px-3 py-1 rounded-lg text-[11px] font-mono font-bold transition-all cursor-pointer">
                        Desktop
                    </button>
                    <button type="button" @click="viewport = 'mobile'"
                        :class="viewport === 'mobile' ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:text-white'"
                        class="px-3 py-1 rounded-lg text-[11px] font-mono font-bold transition-all cursor-pointer">
                        Mobile (390px)
                    </button>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-[#050811] flex justify-center">
                <div class="transition-all duration-300 w-full rounded-2xl overflow-hidden border border-white/10 shadow-2xl bg-[#070c18]"
                    :style="viewport === 'mobile' ? 'max-width: 390px;' : 'max-width: 780px;'">
                    <iframe
                        src="{{ route('admin.users.send-email.render', $dispatch) }}"
                        title="Email Design Preview {{ $dispatch->email_id }}"
                        class="w-full min-h-[760px] border-0 bg-[#070c18]">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
@endsection
