@extends('layouts.voter')

@section('title', 'Voter Authentication - ' . $election->title)

@section('content')
<div class="min-h-[72vh] flex items-center justify-center py-6 sm:py-12 px-3 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Decorative Ambient Glows -->
    <div class="absolute top-1/4 left-1/4 w-80 h-72 bg-purple-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-72 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-md w-full space-y-6 relative">
        <!-- Main Card -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 rounded-3xl sm:rounded-[2.5rem] shadow-xl p-6 sm:p-10 text-center space-y-6">
            
            <!-- Icon -->
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center mx-auto shadow-lg shadow-purple-500/25">
                <i class="fa-solid fa-shield-halved text-2xl"></i>
            </div>

            <!-- Title & Election Info -->
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-500/10 dark:bg-purple-400/10 text-[10px] font-black text-purple-600 dark:text-purple-400 uppercase tracking-widest">
                    Voter Access Portal
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight leading-snug">
                    Voter Authentication
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 max-w-xs mx-auto font-medium">
                    {{ $election->title }}
                </p>
            </div>

            <!-- Flash Notices -->
            @if(session('masterlist_error'))
                <div class="rounded-2xl bg-amber-500/10 border border-amber-500/30 p-4 text-left flex items-start gap-3 text-amber-800 dark:text-amber-200 text-xs animate-fade-in-up">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-base shrink-0 mt-0.5"></i>
                    <div class="space-y-1">
                        <strong class="font-bold block">Not on Official Masterlist</strong>
                        <p class="leading-relaxed opacity-95">{{ session('masterlist_error') }}</p>
                        <button type="button" onclick="openContactSupportModal()" class="inline-flex items-center gap-1.5 font-bold text-purple-700 dark:text-purple-300 underline hover:opacity-80 pt-1 cursor-pointer">
                            <i class="fa-solid fa-phone-volume text-[10px]"></i>
                            <span>View Election Committee &amp; Staff Contacts</span>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('voter_info'))
                <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 p-4 text-left flex items-start gap-3 text-emerald-800 dark:text-emerald-200 text-xs animate-fade-in-up">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-base shrink-0 mt-0.5"></i>
                    <div class="space-y-0.5">
                        <strong class="font-bold block">Ballot Already Cast</strong>
                        <p class="leading-relaxed opacity-95">{{ session('voter_info') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-2xl bg-rose-500/10 border border-rose-500/30 p-3.5 text-left flex items-start gap-2.5 text-rose-800 dark:text-rose-200 text-xs">
                    <i class="fa-solid fa-circle-xmark text-rose-500 text-base shrink-0 mt-0.5"></i>
                    <span class="leading-relaxed font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('status'))
                <div class="rounded-2xl bg-purple-500/10 border border-purple-500/30 p-3.5 text-left flex items-start gap-2.5 text-purple-800 dark:text-purple-200 text-xs">
                    <i class="fa-solid fa-circle-info text-purple-500 text-base shrink-0 mt-0.5"></i>
                    <span class="leading-relaxed font-medium">{{ session('status') }}</span>
                </div>
            @endif

            <!-- Informational Banner -->
            <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 rounded-2xl p-3.5 text-left space-y-1">
                <div class="flex items-center gap-1.5 text-purple-600 dark:text-purple-400 font-bold text-[11px] uppercase tracking-wider">
                    <i class="fa-solid fa-envelope-circle-check text-xs"></i>
                    <span>Email OTP Verification Required</span>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                    To guarantee that only registered members cast their ballots, an authentication code (OTP) will be sent to your registered masterlist email.
                </p>
            </div>

            <!-- Email OTP Request Form -->
            <form action="{{ route('elections.voter.send_otp', $election) }}" method="POST" class="space-y-4 text-left" id="voter-login-form">
                @csrf

                <div class="space-y-1.5">
                    <label for="voter-email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                        Whitelisted Masterlist Email
                    </label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-envelope text-sm"></i>
                        </div>
                        <input type="email" name="email" id="voter-email" required autofocus
                            value="{{ old('email', $prefilledEmail ?? '') }}"
                            placeholder="e.g. yourname@mlhuillier.com"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white bg-slate-50/50 dark:bg-slate-950 focus:bg-white dark:focus:bg-slate-900 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 focus:outline-none text-sm transition">
                    </div>
                    @error('email')
                        <p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="submit-btn"
                    class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-purple-600 via-indigo-600 to-purple-700 hover:from-purple-700 hover:to-indigo-700 active:scale-[0.98] text-white font-bold text-sm py-3.5 px-6 rounded-xl shadow-md shadow-purple-500/25 hover:shadow-lg transition cursor-pointer">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Send Verification Code</span>
                </button>
            </form>

            <!-- Divider -->
            <div class="relative flex items-center justify-center">
                <div class="border-t border-slate-200 dark:border-slate-800 w-full"></div>
                <span class="bg-white dark:bg-slate-900 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 shrink-0">
                    Or Sign In With
                </span>
                <div class="border-t border-slate-200 dark:border-slate-800 w-full"></div>
            </div>

            <!-- Google SSO Option (Also enforces Email OTP) -->
            <div>
                <a href="{{ route('elections.voter.google', $election) }}"
                    class="w-full inline-flex items-center justify-center gap-2.5 bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-200 font-bold text-xs sm:text-sm py-3 px-4 rounded-xl transition duration-150 active:scale-[0.98] shadow-2xs">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span>Continue with Google</span>
                </a>
            </div>

            <!-- No Email Access / Help Option -->
            <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-950/50 border border-slate-200/80 dark:border-slate-800/80 text-left space-y-2">
                <div class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-lg bg-amber-500/10 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-circle-question text-xs"></i>
                    </div>
                    <div class="space-y-0.5">
                        <h3 class="text-xs font-bold text-slate-800 dark:text-slate-200">
                            No access to registered email?
                        </h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
                            If your whitelist email is inaccessible or not receiving verification codes, contact authorized personnel for assistance.
                        </p>
                    </div>
                </div>
                <button type="button" onclick="openContactSupportModal()"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3.5 rounded-xl bg-white dark:bg-slate-900 hover:bg-purple-50 dark:hover:bg-purple-950/40 border border-slate-200 dark:border-slate-800 hover:border-purple-300 dark:hover:border-purple-700 text-purple-700 dark:text-purple-300 font-bold text-xs transition duration-150 active:scale-[0.98] shadow-2xs cursor-pointer">
                    <i class="fa-solid fa-headset text-purple-600 dark:text-purple-400 text-xs"></i>
                    <span>Contact Election Committee &amp; Staff</span>
                </button>
            </div>

            <!-- Footer Compliance Note -->
            <div class="pt-2 border-t border-slate-100 dark:border-slate-800/80">
                <span class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-lock text-[9px]"></i>
                    <span>Official 2FA Secret Ballot Security • RA 9520 Certified</span>
                </span>
            </div>
        </div>

        <!-- Back to Overview -->
        <div class="text-center">
            <a href="{{ route('elections.public_show', $election) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-purple-600 dark:text-slate-400 dark:hover:text-purple-400 transition">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Return to Election Overview</span>
            </a>
        </div>
    </div>
</div>

<!-- CONTACT SUPPORT MODAL -->
<div id="contact-support-modal"
    class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300 ease-out items-center justify-center p-3 sm:p-4 bg-slate-950/70 backdrop-blur-sm overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="contact-support-modal-title">
    
    <div id="contact-support-modal-content"
        class="relative w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800/90 rounded-3xl sm:rounded-[2rem] shadow-2xl p-5 sm:p-7 text-left space-y-5 my-auto transform scale-95 transition-all duration-300 ease-out">
        
        <!-- Header -->
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 dark:border-slate-800/80 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-purple-500/20 shrink-0">
                    <i class="fa-solid fa-headset text-lg"></i>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1 text-[10px] font-black text-purple-600 dark:text-purple-400 uppercase tracking-widest">
                        Voter Assistance Desk
                    </span>
                    <h3 id="contact-support-modal-title" class="text-base sm:text-lg font-black text-slate-900 dark:text-white leading-tight">
                        Email &amp; Masterlist Support
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closeContactSupportModal()"
                aria-label="Close modal"
                class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition flex items-center justify-center shrink-0 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Explanatory note -->
        <div class="rounded-2xl bg-purple-500/10 border border-purple-500/20 p-3.5 text-xs text-purple-900 dark:text-purple-200 flex items-start gap-2.5">
            <i class="fa-solid fa-circle-info text-purple-600 dark:text-purple-400 text-sm mt-0.5 shrink-0"></i>
            <p class="leading-relaxed">
                If you cannot access the email address registered on the voter whitelist, please contact any of the authorized representatives below. Have your <strong>Member ID or Employee ID</strong> ready for identity verification.
            </p>
        </div>

        <!-- Contacts Container -->
        <div class="space-y-4 max-h-[58vh] overflow-y-auto pr-1 custom-scrollbar">
            <!-- Election Committee Section -->
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-users-gear text-purple-600 dark:text-purple-400 text-xs"></i>
                        <span>Election Committee Members (ELECOM)</span>
                    </h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-100 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300">
                        3 Members
                    </span>
                </div>

                <div class="space-y-2">
                    <!-- Member 1 -->
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between gap-3 hover:border-purple-300 dark:hover:border-purple-700/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                MS
                            </div>
                            <div class="min-w-0">
                                <h5 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">
                                    Maria Santos
                                </h5>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate">
                                    Election Committee Chairperson
                                </p>
                            </div>
                        </div>
                        <a href="tel:+639171234567"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-600 hover:bg-purple-700 active:scale-95 text-white text-xs font-bold shadow-xs transition shrink-0">
                            <i class="fa-solid fa-phone text-[10px]"></i>
                            <span>+63 917 123 4567</span>
                        </a>
                    </div>

                    <!-- Member 2 -->
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between gap-3 hover:border-purple-300 dark:hover:border-purple-700/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                JD
                            </div>
                            <div class="min-w-0">
                                <h5 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">
                                    Juan Dela Cruz
                                </h5>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate">
                                    Election Committee Vice-Chair
                                </p>
                            </div>
                        </div>
                        <a href="tel:+639182345678"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold shadow-xs transition shrink-0">
                            <i class="fa-solid fa-phone text-[10px]"></i>
                            <span>+63 918 234 5678</span>
                        </a>
                    </div>

                    <!-- Member 3 -->
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between gap-3 hover:border-purple-300 dark:hover:border-purple-700/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-fuchsia-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                RR
                            </div>
                            <div class="min-w-0">
                                <h5 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">
                                    Roberto Reyes
                                </h5>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate">
                                    Election Committee Secretary
                                </p>
                            </div>
                        </div>
                        <a href="tel:+639203456789"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-fuchsia-600 hover:bg-fuchsia-700 active:scale-95 text-white text-xs font-bold shadow-xs transition shrink-0">
                            <i class="fa-solid fa-phone text-[10px]"></i>
                            <span>+63 920 345 6789</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- SAKO Staff Section -->
            <div class="space-y-2.5 pt-1">
                <div class="flex items-center justify-between">
                    <h4 class="text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-building-user text-emerald-600 dark:text-emerald-400 text-xs"></i>
                        <span>SAKO Cooperative Staff</span>
                    </h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300">
                        Admin &amp; Tech
                    </span>
                </div>

                <div class="space-y-2">
                    <!-- Staff 1 -->
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between gap-3 hover:border-emerald-300 dark:hover:border-emerald-700/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                EB
                            </div>
                            <div class="min-w-0">
                                <h5 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">
                                    Elena Bautista
                                </h5>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate">
                                    SAKO Administrative &amp; Support Staff
                                </p>
                            </div>
                        </div>
                        <a href="tel:+639224567890"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-bold shadow-xs transition shrink-0">
                            <i class="fa-solid fa-phone text-[10px]"></i>
                            <span>+63 922 456 7890</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="pt-3 border-t border-slate-100 dark:border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span class="text-[11px] text-slate-400 dark:text-slate-500 font-medium flex items-center gap-1.5">
                <i class="fa-solid fa-clock text-[10px]"></i>
                <span>Assistance available: 8:00 AM – 5:00 PM</span>
            </span>
            <button type="button" onclick="closeContactSupportModal()"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

<script>
    document.getElementById('voter-login-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs"></i><span>Sending Code...</span>';
        }
    });

    function openContactSupportModal() {
        const modal = document.getElementById('contact-support-modal');
        const content = document.getElementById('contact-support-modal-content');
        if (!modal || !content) return;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        });
    }

    function closeContactSupportModal() {
        const modal = document.getElementById('contact-support-modal');
        const content = document.getElementById('contact-support-modal-content');
        if (!modal || !content) return;

        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 200);
    }

    // Close on backdrop click
    document.getElementById('contact-support-modal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeContactSupportModal();
        }
    });

    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('contact-support-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeContactSupportModal();
            }
        }
    });
</script>
@endsection
