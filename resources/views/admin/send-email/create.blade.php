@extends('admin.layout')

@section('title', 'Compose Campaign Email')
@section('page_title', 'Compose Campaign Email')
@section('page_subtitle', 'Send Email')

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
    <div x-data="sendEmailComposer()" class="space-y-6">
        <!-- Header Bar -->
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-xs font-mono text-slate-400">
                    <a href="{{ route('admin.send-email.index') }}" class="hover:text-cyan-400 transition-colors">Send
                        Email</a>
                    <span>/</span>
                    <span class="text-cyan-300 font-bold">Compose Campaign Email</span>
                </div>
                <h1 class="text-xl font-black text-white tracking-tight">
                    <span>Compose Campaign Email</span>
                </h1>
            </div>

            <a href="{{ route('admin.send-email.index') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 transition-all">
                <span>&larr; Back to Email List</span>
            </a>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <div>&bull; {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form id="sendEmailForm" action="{{ route('admin.send-email.send') }}" method="POST"
            @submit="handleFormSubmit($event)" class="space-y-6">
            @csrf

            <!-- ROW 1 (Full Width): Audience Select2 & Recipient Email List -->
            <div class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-white/[0.02] border-b border-white/10">
                    <h2 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                        <span>1. Select Audience &amp; Recipient Email List</span>
                    </h2>
                    <p class="text-[11px] font-mono text-slate-400 mt-0.5">
                        Choose Subscribers, Users, Admins, or All — uncheck any email you want to skip
                    </p>
                </div>

                <div class="p-6 space-y-4">
                    <!-- Controls Row: Search, Audience Group, Check All, Uncheck All in One Row -->
                    <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                        <div class="relative flex-1 min-w-0">
                            <input type="text" x-model="recipientSearch"
                                placeholder="Filter recipients by name, email address, or user type..."
                                class="w-full h-[42px] pl-9 pr-4 rounded-xl bg-[#060b13] border border-white/10 text-xs text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-500">
                            <svg class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <div class="w-full lg:w-72 shrink-0">
                            <select id="audienceGroupSelect" name="audience_group"
                                class="no-select2 w-full px-4 py-2 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500">
                                <option value="subscribers">
                                    Subscribers ({{ count($audienceCatalog['subscribers']) }})
                                </option>
                                <option value="users">
                                    Users ({{ count($audienceCatalog['users']) }})
                                </option>
                                <option value="admins">
                                    Admins ({{ count($audienceCatalog['admins']) }})
                                </option>
                                <option value="all">
                                    All — Subscribers, Users &amp; Admins ({{ count($audienceCatalog['all']) }})
                                </option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" @click="checkAll()"
                                class="h-[42px] px-4 rounded-xl text-xs font-mono font-bold whitespace-nowrap bg-indigo-500/20 hover:bg-indigo-500/35 text-indigo-300 border border-indigo-500/30 transition-colors cursor-pointer">
                                Check All
                            </button>
                            <button type="button" @click="uncheckAll()"
                                class="h-[42px] px-4 rounded-xl text-xs font-mono font-bold whitespace-nowrap bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 transition-colors cursor-pointer">
                                Uncheck All
                            </button>
                        </div>
                    </div>

                    <!-- Full-Width Responsive Multi-Column Checklist (5-row height with vertical scrolling) -->
                    <div class="max-h-[350px] overflow-y-auto recipient-scroll pr-1">
                        <template x-if="filteredRecipients.length === 0">
                            <div
                                class="py-10 text-center text-xs font-mono text-slate-500 rounded-2xl bg-[#060b13] border border-white/5">
                                No recipients matched in this audience group.
                            </div>
                        </template>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                            <template x-for="item in filteredRecipients" :key="item.token">
                                <label
                                    class="flex items-center justify-between gap-2.5 p-3 rounded-2xl border transition-all cursor-pointer select-none"
                                    :class="isChecked(item.token) ?
                                        'bg-indigo-500/10 border-indigo-500/35 hover:border-indigo-400/50' :
                                        'bg-[#060b13] border-white/5 opacity-60 hover:opacity-90'">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <input type="checkbox" name="recipients[]" :value="item.token"
                                            :checked="isChecked(item.token)" @change="toggleToken(item.token)"
                                            class="w-4 h-4 rounded border-white/20 bg-[#0c1424] text-indigo-500 focus:ring-indigo-500/40 shrink-0 cursor-pointer">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-white truncate" x-text="item.name"></div>
                                            <div class="text-[11px] font-mono text-slate-400 truncate" x-text="item.email">
                                            </div>
                                        </div>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold uppercase border shrink-0"
                                        :class="{
                                            'bg-cyan-500/15 text-cyan-300 border-cyan-500/30': item
                                                .type === 'subscriber',
                                            'bg-indigo-500/15 text-indigo-300 border-indigo-500/30': item
                                                .type === 'user',
                                            'bg-amber-500/15 text-amber-300 border-amber-500/30': item
                                                .type === 'admin'
                                        }"
                                        x-text="item.type_label">
                                    </span>
                                </label>
                            </template>
                        </div>
                    </div>

                    <!-- Bottom Status Counter (Left) & Selected Badge (Right) -->
                    <div class="pt-3 border-t border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="text-xs font-mono text-slate-400">
                            Showing <strong class="text-white" x-text="filteredRecipients.length"></strong> recipient(s)
                            &bull; <strong class="text-cyan-300"
                                x-text="selectedTokens.length + ' / ' + currentRecipients.length + ' Checked'"></strong>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 self-start sm:self-auto"
                            x-text="selectedTokens.length + ' Recipient(s) Selected'">
                        </span>
                    </div>
                </div>
            </div>

            <!-- ROW 2 (Full Width): Subject & Message (Summernote) -->
            <div class="rounded-3xl bg-[#09101d] border border-white/10 shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-white/[0.02] border-b border-white/10">
                    <h2 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                        <span>2. Email Subject &amp; Message Design</span>
                    </h2>
                    <p class="text-[11px] font-mono text-slate-400 mt-0.5">
                        Write a detailed subject and message design
                    </p>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Subject -->
                    <div>
                        <label for="emailSubjectInput" class="block text-xs font-mono text-slate-300 font-bold mb-1.5">
                            Email Subject *
                        </label>
                        <input type="text" id="emailSubjectInput" name="subject" required maxlength="255"
                            value="{{ old('subject') }}"
                            placeholder="e.g. Monthly Portfolio Updates, Security Notice, or Exclusive Launch..."
                            class="w-full px-4 py-3 rounded-xl bg-[#0c1424] border border-white/10 text-white text-sm placeholder:text-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500/40 transition-all">
                    </div>

                    <!-- Message (Summernote) -->
                    <div>
                        <label for="emailBodyEditor" class="block text-xs font-mono text-slate-300 font-bold mb-1.5">
                            Message Body &amp; Design (Summernote Editor) *
                        </label>
                        <textarea id="emailBodyEditor" name="body" data-height="360" rows="10" required
                            placeholder="Write your formatted email, add headings, tables, images, links, or custom styles..."
                            class="summernote w-full px-4 py-3 rounded-xl bg-[#060b13] border border-white/10 text-white text-sm">{{ old('body') }}</textarea>
                    </div>

                    <div x-show="clientError" x-cloak
                        class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-mono"
                        x-text="clientError">
                    </div>

                    <div
                        class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-white/10">
                        <p class="text-[11px] font-mono text-slate-400">
                            Every checked recipient receives a unique Email ID.
                        </p>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.send-email.index') }}"
                                class="px-5 py-3 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-colors">
                                Cancel
                            </a>
                            <button type="submit" :disabled="submitting"
                                class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white shadow-lg shadow-indigo-600/30 transition-all cursor-pointer disabled:opacity-60">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                                <span
                                    x-text="submitting ? 'Sending...' : ('Send Email (' + selectedTokens.length + ')')"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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
                                    this.clientError =
                                        'Please write and design your email message inside the Summernote editor.';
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
