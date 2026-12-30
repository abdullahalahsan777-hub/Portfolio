<!-- Global Set Your Password Popup Modal -->
<div id="setPasswordModal"
    class="hidden fixed inset-0 z-[10060] flex items-center justify-center p-4 bg-black/75 backdrop-blur-md">
    <div class="w-full max-w-md rounded-3xl bg-[#0b1220] border border-amber-500/30 shadow-2xl shadow-black/90 overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 id="setPasswordModalTitle" class="text-sm font-extrabold text-white truncate">Set Your Password</h3>
                    <p id="setPasswordModalSubtitle" class="text-[11px] text-slate-400 truncate">Add a password to enable email sign-in</p>
                </div>
            </div>
            <button type="button" onclick="closeSetPasswordModal()" aria-label="Close modal"
                class="w-8 h-8 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors">
                &times;
            </button>
        </div>

        <form id="setPasswordModalForm" action="{{ route('admin.account.password') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="sp_new_password" class="block text-xs font-mono text-slate-300 mb-1.5">New Password</label>
                <div class="relative">
                    <input type="password" id="sp_new_password" name="password" required minlength="6" placeholder="Minimum 6 characters"
                        class="w-full px-4 py-2.5 pr-11 rounded-xl bg-black/40 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all">
                    <button type="button" onclick="toggleSetPasswordVisibility('sp_new_password')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-[11px] font-mono cursor-pointer">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label for="sp_new_password_confirmation" class="block text-xs font-mono text-slate-300 mb-1.5">Confirm New Password</label>
                <div class="relative">
                    <input type="password" id="sp_new_password_confirmation" name="password_confirmation" required minlength="6" placeholder="Re-enter new password"
                        class="w-full px-4 py-2.5 pr-11 rounded-xl bg-black/40 border border-white/10 text-white text-xs focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-all">
                    <button type="button" onclick="toggleSetPasswordVisibility('sp_new_password_confirmation')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-[11px] font-mono cursor-pointer">
                        Show
                    </button>
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-white/10">
                <button type="button" onclick="closeSetPasswordModal()"
                    class="px-4 py-2 rounded-xl text-xs font-mono text-slate-400 hover:text-white cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-lg shadow-amber-500/20 cursor-pointer transition-all">
                    Set Your Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.openSetPasswordModal = function(actionUrl, title, subtitle) {
        const modal = document.getElementById('setPasswordModal');
        const form = document.getElementById('setPasswordModalForm');
        const titleEl = document.getElementById('setPasswordModalTitle');
        const subEl = document.getElementById('setPasswordModalSubtitle');
        if (!modal || !form) return;

        // Close any open profile/actions dropdowns cleanly
        document.getElementById('topbarProfileMenu')?.classList.add('hidden');
        document.getElementById('topbarProfileChevron')?.classList.remove('rotate-180');
        document.querySelectorAll('.user-dropdown-menu').forEach(el => el.classList.add('hidden'));

        form.action = actionUrl || "{{ route('admin.account.password') }}";
        form.reset();
        if (titleEl) titleEl.textContent = title || 'Set Your Password';
        if (subEl) subEl.textContent = subtitle || 'Add a password to enable email sign-in';

        modal.classList.remove('hidden');
        setTimeout(() => document.getElementById('sp_new_password')?.focus(), 50);
    };

    window.closeSetPasswordModal = function() {
        document.getElementById('setPasswordModal')?.classList.add('hidden');
    };

    window.toggleSetPasswordVisibility = function(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const btn = input.parentElement?.querySelector('button');
        if (input.type === 'password') {
            input.type = 'text';
            if (btn) btn.textContent = 'Hide';
        } else {
            input.type = 'password';
            if (btn) btn.textContent = 'Show';
        }
    };

    document.addEventListener('click', function(e) {
        const modal = document.getElementById('setPasswordModal');
        if (modal && !modal.classList.contains('hidden') && e.target === modal) {
            window.closeSetPasswordModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeSetPasswordModal();
        }
    });
</script>
