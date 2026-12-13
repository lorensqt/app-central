@extends('layouts.voter')

@section('title', 'Voting Terms & Policy')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-6 sm:py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-1/4 left-1/4 w-80 h-72 bg-purple-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-80 h-72 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-xl w-full space-y-6 relative">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 rounded-3xl sm:rounded-[2.5rem] shadow-xl p-5 sm:p-10 text-center space-y-6">
            
            <!-- Icon -->
            <div class="w-16 h-16 rounded-[1.25rem] bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center mx-auto shadow-md shadow-purple-500/10">
                <i class="fa-solid fa-file-shield text-2xl"></i>
            </div>

            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-500/10 dark:bg-purple-400/10 text-[10px] font-black text-purple-600 dark:text-purple-400 uppercase tracking-widest">
                    Consent &amp; Compliance
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                    Terms &amp; Voting Policy
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto leading-relaxed">
                    Please review the corporate voting agreement below. Scroll to the end of the policy to unlock acceptance.
                </p>
            </div>

            <!-- Reading Progress Bar -->
            <div class="space-y-1.5 pt-1">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 dark:text-slate-400">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-book-open-reader text-purple-600 dark:text-purple-400 text-xs"></i>
                        <span>Policy Review Progress</span>
                    </span>
                    <span id="scroll-percentage" class="font-mono text-purple-600 dark:text-purple-400 font-extrabold">0%</span>
                </div>
                <div class="h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div id="scroll-progress-bar" class="h-full bg-gradient-to-r from-purple-600 to-indigo-600 w-0 transition-all duration-150 rounded-full"></div>
                </div>
            </div>

            <!-- Terms Scrolling Container Wrapper -->
            <div class="relative group">
                <div id="terms-scroll-container"
                    class="bg-slate-50/50 dark:bg-slate-950/40 border border-slate-200 dark:border-slate-800/80 rounded-2xl p-4 sm:p-5 text-left text-xs text-slate-600 dark:text-slate-400 h-64 sm:h-72 overflow-y-auto custom-scrollbar leading-relaxed space-y-4 select-text">
                    
                    <div class="pb-2 border-b border-slate-200/60 dark:border-slate-800/60 text-center">
                        <span class="text-[10px] font-bold tracking-wider text-purple-600 dark:text-purple-400 uppercase">Cooperative Development Authority (CDA) &amp; Corporate Election Rules</span>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">1. "One Member, One Vote" Principle</p>
                        <p>In strict compliance with Chapter IV, Article 36 of Republic Act No. 9520 (Philippine Cooperative Code), every qualified member of this committee or standing body is entitled to exactly one (1) vote. No member is permitted to hold multiple voting profiles, and all votes carry equal weight regardless of position, tenure, or department.</p>
                    </div>
                    
                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">2. Strict Prohibition of Proxy Voting</p>
                        <p>As mandated by the CDA standard bylaws for primary organizations and committees, <strong>voting by proxy is strictly prohibited</strong>. To maintain democratic transparency, members must log in and cast their ballots individually using their verified corporate credentials. Any attempted proxy representation will void the corresponding ballot registry.</p>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">3. Absolute Secret Ballot Guidelines</p>
                        <p>To preserve the democratic integrity of this election, all votes are cast via a secure secret ballot system. Your verified email registry is used solely to audit and verify voter eligibility and prevent duplicate voting; it is mathematically decoupled from your specific candidate choices in the ballot database. Your individual selections remain 100% confidential and anonymous.</p>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">4. Member in Good Standing (MIGS) Qualification</p>
                        <p>Only active employees of M Lhuillier Financial Services Inc. holding valid @mlhuillier.com credentials and meeting the cooperative criteria of a Member in Good Standing (MIGS)—free from administrative suspensions, active disciplinary cases, or membership delinquency—are permitted to participate in this election.</p>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">5. Electoral Immutability &amp; Sealing</p>
                        <p>Once a ballot is officially submitted, it is immediately encrypted, sealed, and integrated into the election audit trail. <strong>Under no circumstances can your ballot selections be retrieved, edited, modified, or re-submitted.</strong> All votes cast are final and binding.</p>
                    </div>

                    <div class="space-y-1.5">
                        <p class="font-bold text-slate-900 dark:text-slate-200">6. Electoral Oversight &amp; Independent Election Committee</p>
                        <p>This election is conducted under the direct supervision of the independent Group Election Committee. Any instances of vote-buying, systematic automated submissions, credential-sharing, or attempts to compromise the electronic registry represent severe violations of CDA standards and the Corporate Code of Conduct, and will be escalated immediately for disciplinary action.</p>
                    </div>

                    <!-- End of Policy Sentinel -->
                    <div id="terms-end-sentinel" class="pt-3 text-center text-[11px] font-bold text-slate-400 dark:text-slate-500 border-t border-slate-200/60 dark:border-slate-800/60">
                        <i class="fa-solid fa-flag-checkered text-purple-600 dark:text-purple-400 mr-1.5"></i>
                        <span>End of Corporate Voting Policy</span>
                    </div>
                </div>

                <!-- Floating Scroll Down Helper Button -->
                <button type="button" id="scroll-to-bottom-btn" onclick="scrollToBottom()"
                    class="absolute bottom-3 right-3 px-3 py-1.5 rounded-full bg-purple-600 hover:bg-purple-700 active:scale-95 text-white text-[11px] font-bold shadow-lg shadow-purple-600/30 flex items-center gap-1.5 transition duration-200 cursor-pointer animate-pulse z-10">
                    <i class="fa-solid fa-angles-down text-[10px]"></i>
                    <span>Scroll to end</span>
                </button>
            </div>

            <!-- Unlock Status Notification Pill -->
            <div id="unlock-badge"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-800 dark:text-amber-300 text-xs font-semibold text-left transition-all duration-300">
                <div id="unlock-badge-icon" class="w-6 h-6 rounded-lg bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-lock text-[11px]"></i>
                </div>
                <span id="unlock-text" class="leading-tight">
                    Please scroll through the policy above to unlock the agreement checkbox.
                </span>
            </div>

            <!-- Terms Submission Form -->
            <form action="{{ route('elections.voter.setup.submit', $election->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Checkbox Container (Disabled until scrolled) -->
                <div id="checkbox-container" class="flex items-start text-left gap-3 p-3.5 rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 transition duration-200 opacity-60">
                    <input type="checkbox" name="terms_consent" id="terms_consent" onchange="toggleTermsButton()" disabled required
                        class="mt-1 w-4 h-4 rounded text-purple-600 border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900/50 focus:ring-purple-500 dark:focus:ring-purple-500/30 focus:ring-offset-0 transition cursor-not-allowed">
                    <label id="terms_consent_label" for="terms_consent" class="text-xs font-medium text-slate-500 dark:text-slate-400 select-none leading-relaxed cursor-not-allowed transition-colors">
                        I explicitly agree to the CDA &amp; Corporate Voting Policy, certify my standing, understand that my candidate selections remain entirely secret, and acknowledge that my ballot cannot be changed once cast.
                    </label>
                </div>

                <!-- Next button -->
                <div class="pt-1">
                    <button type="submit" id="terms-next-btn" disabled
                        class="w-full inline-flex items-center justify-center gap-2 bg-slate-200 dark:bg-slate-800 text-slate-400 dark:text-slate-500 font-semibold text-sm px-6 py-3 sm:py-3.5 rounded-2xl transition cursor-not-allowed">
                        <span>Accept &amp; Proceed to Ballot</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let hasScrolledToBottom = false;

    function initScrollToUnlock() {
        const container = document.getElementById('terms-scroll-container');
        const progressBar = document.getElementById('scroll-progress-bar');
        const percentageText = document.getElementById('scroll-percentage');
        const scrollBtn = document.getElementById('scroll-to-bottom-btn');
        const unlockBadge = document.getElementById('unlock-badge');
        const unlockBadgeIcon = document.getElementById('unlock-badge-icon');
        const unlockText = document.getElementById('unlock-text');
        const checkbox = document.getElementById('terms_consent');
        const checkboxContainer = document.getElementById('checkbox-container');
        const checkboxLabel = document.getElementById('terms_consent_label');

        if (!container) return;

        function updateProgress() {
            const scrollTop = container.scrollTop;
            const scrollHeight = container.scrollHeight;
            const clientHeight = container.clientHeight;
            const maxScroll = scrollHeight - clientHeight;

            let percentage = 0;
            if (maxScroll > 0) {
                percentage = Math.min(100, Math.round((scrollTop / maxScroll) * 100));
            } else {
                percentage = 100;
            }

            if (progressBar) progressBar.style.width = percentage + '%';
            if (percentageText) percentageText.innerText = percentage + '%';

            // Check if user has reached bottom (threshold: within 25px)
            if (!hasScrolledToBottom && (scrollTop + clientHeight >= scrollHeight - 25 || maxScroll <= 0)) {
                unlockTerms();
            }

            // Hide scroll-to-bottom button if near bottom
            if (scrollBtn) {
                if (percentage >= 90) {
                    scrollBtn.classList.add('opacity-0', 'pointer-events-none');
                } else {
                    scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
                }
            }
        }

        function unlockTerms() {
            hasScrolledToBottom = true;

            // Transform Badge into Success State
            if (unlockBadge) {
                unlockBadge.className = 'flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 dark:text-emerald-300 text-xs font-semibold text-left transition-all duration-300 animate-fade-in-up';
            }
            if (unlockBadgeIcon) {
                unlockBadgeIcon.className = 'w-6 h-6 rounded-lg bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0';
                unlockBadgeIcon.innerHTML = '<i class="fa-solid fa-circle-check text-[11px]"></i>';
            }
            if (unlockText) {
                unlockText.innerHTML = 'Policy reviewed. You may now check the box below to accept and proceed.';
            }

            // Enable Checkbox
            if (checkbox) {
                checkbox.disabled = false;
                checkbox.classList.remove('cursor-not-allowed');
                checkbox.classList.add('cursor-pointer');
            }
            if (checkboxContainer) {
                checkboxContainer.classList.remove('opacity-60', 'border-dashed');
                checkboxContainer.classList.add('border-solid', 'border-purple-300', 'dark:border-purple-800/80', 'bg-purple-50/30', 'dark:bg-purple-950/20');
            }
            if (checkboxLabel) {
                checkboxLabel.classList.remove('cursor-not-allowed', 'text-slate-500');
                checkboxLabel.classList.add('cursor-pointer', 'text-slate-700', 'dark:text-slate-300');
            }

            // Hide floating button
            if (scrollBtn) {
                scrollBtn.classList.add('opacity-0', 'pointer-events-none');
            }
        }

        container.addEventListener('scroll', updateProgress, { passive: true });

        // Initial check in case content fits without scrolling
        setTimeout(updateProgress, 100);
    }

    function scrollToBottom() {
        const container = document.getElementById('terms-scroll-container');
        if (container) {
            container.scrollTo({
                top: container.scrollHeight,
                behavior: 'smooth'
            });
        }
    }

    function toggleTermsButton() {
        const checkbox = document.getElementById('terms_consent');
        const button = document.getElementById('terms-next-btn');

        if (!checkbox || !button) return;

        if (checkbox.checked && hasScrolledToBottom) {
            button.removeAttribute('disabled');
            button.className = "w-full inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm px-6 py-3 sm:py-3.5 rounded-2xl shadow-md hover:shadow-lg transition cursor-pointer active:scale-[0.98]";
        } else {
            button.setAttribute('disabled', 'true');
            button.className = "w-full inline-flex items-center justify-center gap-2 bg-slate-200 dark:bg-slate-800 text-slate-400 dark:text-slate-500 font-semibold text-sm px-6 py-3 sm:py-3.5 rounded-2xl transition cursor-not-allowed";
        }
    }

    document.addEventListener('DOMContentLoaded', initScrollToUnlock);
    if (document.readyState === 'interactive' || document.readyState === 'complete') {
        initScrollToUnlock();
    }
</script>
@endsection
