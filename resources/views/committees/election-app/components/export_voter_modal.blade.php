<!-- BESPOKE EXPORT VOTER REGISTRY CSV MODAL -->
<div id="export-voter-modal"
    onclick="if (event.target === this) closeExportVoterModal()"
    class="fixed inset-0 bg-slate-900/75 dark:bg-slate-950/90 backdrop-blur-md z-50 hidden items-center justify-center p-3.5 sm:p-4 transition-all duration-300 opacity-0"
    role="dialog" aria-modal="true" aria-labelledby="export-voter-modal-title">
    
    <div class="relative bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 max-w-lg w-full shadow-2xl p-6 sm:p-7 text-left space-y-5 my-auto transition-all duration-300 transform scale-95 opacity-0 overflow-hidden"
        id="export-voter-modal-content">
        
        <!-- Header -->
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 dark:border-slate-800/80 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-500/20 shrink-0">
                    <i class="fa-solid fa-file-csv text-xl"></i>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1 text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest">
                        Official Audit Report
                    </span>
                    <h3 id="export-voter-modal-title" class="text-base sm:text-lg font-black text-slate-900 dark:text-white leading-tight">
                        Export Voter Registry CSV
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                        Download the comprehensive voter masterlist and voting activity audit.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeExportVoterModal()"
                aria-label="Close export modal"
                class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition flex items-center justify-center shrink-0 cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Real-time Dataset Metrics Summary -->
        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200/80 dark:border-slate-800/80 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600 dark:text-slate-400">Total Registry Records:</span>
                <span class="text-sm font-black text-slate-900 dark:text-white">{{ number_format($election->voters()->count()) }} Voters</span>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-200/60 dark:border-slate-800/60 text-xs">
                <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-800/60 text-left">
                    <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider block">Ballots Cast</span>
                    <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-300 font-mono mt-0.5 block">
                        {{ number_format($election->voters()->whereNotNull('voted_at')->count()) }} Voted
                    </span>
                </div>
                <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-800/60 text-left">
                    <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider block">Eligible in Queue</span>
                    <span class="text-xs font-extrabold text-amber-700 dark:text-amber-300 font-mono mt-0.5 block">
                        {{ number_format($election->voters()->whereNull('voted_at')->count()) }} Pending
                    </span>
                </div>
            </div>
        </div>

        <!-- Included Columns Checklist Box -->
        <div class="space-y-2">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block">
                Fields Included in Generated Spreadsheet:
            </span>
            <div class="grid grid-cols-2 gap-2 text-xs text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-950 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800">
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Full Name</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Corporate Email</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Ballot Reference</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Division / Workplace</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Demographics (Gender, Age)</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Voting Status</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Cast Timestamp (PST)</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-check text-emerald-500 text-[10px]"></i> Client IP Address</span>
            </div>
        </div>

        <!-- Specifications Callout -->
        <div class="flex items-center gap-2 p-3 rounded-xl bg-purple-500/10 text-purple-900 dark:text-purple-300 text-xs font-medium">
            <i class="fa-solid fa-circle-info text-purple-600 dark:text-purple-400 text-sm shrink-0"></i>
            <span class="text-[11px] leading-tight">
                Formatted as <strong>UTF-8 with BOM</strong> for seamless compatibility with Microsoft Excel, Google Sheets, and LibreOffice.
            </span>
        </div>

        <!-- Actions -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-3">
            <button type="button" onclick="closeExportVoterModal()"
                class="w-1/2 py-2.5 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs transition cursor-pointer text-center">
                Cancel
            </button>
            <a href="{{ route('committees.election.export_voters', $election->id) }}" onclick="triggerVoterExportDownload()"
                id="export-voter-download-btn"
                class="w-1/2 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 active:scale-95 text-white font-bold text-xs shadow-md shadow-emerald-600/25 transition cursor-pointer text-center">
                <i class="fa-solid fa-download text-xs"></i>
                <span>Download CSV</span>
            </a>
        </div>
    </div>
</div>
