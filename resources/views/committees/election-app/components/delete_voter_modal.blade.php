<!-- BESPOKE DELETE VOTER CONFIRMATION MODAL -->
<div id="delete-voter-confirm-modal"
    onclick="if (event.target === this) closeDeleteVoterModal()"
    class="fixed inset-0 bg-slate-900/75 dark:bg-slate-950/90 backdrop-blur-md z-50 hidden items-center justify-center p-4 transition-all duration-300 opacity-0"
    role="dialog" aria-modal="true" aria-labelledby="delete-voter-modal-title">
    
    <div class="relative bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 max-w-md w-full shadow-2xl p-6 text-center space-y-4 my-auto transition-all duration-300 transform scale-95 opacity-0"
        id="delete-voter-modal-content">
        
        <!-- Glowing Warning Icon -->
        <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto shadow-sm border border-rose-500/20">
            <i class="fa-solid fa-trash-can text-2xl"></i>
        </div>

        <div class="space-y-1">
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-500/10 text-rose-600 dark:text-rose-400">
                Confirm Removal
            </span>
            <h3 id="delete-voter-modal-title" class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                Remove Voter from Masterlist?
            </h3>
        </div>

        <!-- Target Voter Info Card -->
        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 text-left space-y-2">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Voter Record</span>
                <span id="delete-voter-modal-badge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-600">In Queue</span>
            </div>
            <div class="min-w-0">
                <h4 id="delete-voter-modal-name" class="font-extrabold text-sm text-slate-900 dark:text-white truncate"></h4>
                <p id="delete-voter-modal-email" class="text-xs text-slate-500 dark:text-slate-400 truncate font-mono mt-0.5"></p>
            </div>
        </div>

        <!-- Severe Warning Advisory Banner -->
        <div id="delete-voter-warning-banner" class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-900 dark:text-amber-200 text-left text-xs space-y-1">
            <div class="flex items-center gap-1.5 font-bold text-[11px] uppercase tracking-wide text-amber-700 dark:text-amber-400">
                <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                <span>Permanent Masterlist Deletion</span>
            </div>
            <p id="delete-voter-warning-text" class="text-[11px] leading-relaxed opacity-95">
                This will permanently delete this voter record. If this voter has already cast votes, their ballots will also be completely expunged from the election results.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 flex items-center justify-between gap-3">
            <button type="button" onclick="closeDeleteVoterModal()"
                class="w-1/2 py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs transition cursor-pointer">
                Cancel
            </button>
            <button type="button" id="delete-voter-modal-submit-btn" onclick="executeDeleteSingleVoter()"
                class="w-1/2 inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 active:scale-95 text-white font-bold text-xs shadow-md shadow-rose-600/25 transition cursor-pointer">
                <i class="fa-solid fa-trash-can text-xs"></i>
                <span>Yes, Delete</span>
            </button>
        </div>
    </div>
</div>
