@extends('layouts.voter')

@section('title', 'Official Vote Confirmation Receipt - ' . $election->title)

@section('content')
<div class="min-h-[82vh] flex items-center justify-center py-6 sm:py-10 px-3 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Ambient Backdrop Glows (Screen only) -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl pointer-events-none print:hidden"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none print:hidden"></div>

    <div class="max-w-2xl w-full space-y-6 relative print:max-w-none print:w-full print:p-0">

        <!-- Top Action Bar (Screen Only) -->
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ route('elections.public_show', $election) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-purple-600 dark:text-slate-400 dark:hover:text-purple-400 transition">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Election Overview</span>
            </a>

            <div class="flex items-center gap-2">
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 active:scale-95 text-white font-bold text-xs shadow-md shadow-purple-500/20 transition cursor-pointer">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>Print / Save PDF</span>
                </button>
            </div>
        </div>

        <!-- Official Certificate Card -->
        <div id="official-receipt-card"
            class="bg-white dark:bg-slate-900 border-2 border-slate-200/90 dark:border-slate-800 rounded-3xl sm:rounded-[2.5rem] shadow-2xl p-6 sm:p-10 relative overflow-hidden print:border print:border-slate-400 print:shadow-none print:rounded-none print:p-8 print:bg-white print:text-black">

            <!-- Watermark / Security Seal Background -->
            <div class="absolute -right-12 -bottom-12 w-64 h-64 opacity-5 dark:opacity-5 pointer-events-none select-none print:opacity-10">
                <img src="{{ asset('img/sako-logo-nobg.png') }}" alt="" class="w-full h-full object-contain filter grayscale" />
            </div>

            <!-- Top Corner Seal Indicator -->
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800/80 pb-6 mb-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/sako-logo-nobg.png') }}" alt="SAKO Logo" class="h-12 sm:h-14 w-auto object-contain drop-shadow-xs" />
                    <div>
                        <h1 class="text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white leading-tight">
                            Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees
                        </h1>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
                            Telephone No. (032) 233-9657 / Cellular Phone No. 0947-999-2492
                        </p>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 font-mono tracking-tight">
                            TIN: 202-671-660-000 &bull; CDA Reg. No.: 9520-07013883
                        </p>
                    </div>
                </div>

                <div class="hidden sm:flex flex-col items-end shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest border border-emerald-500/20">
                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                        Verified Ballot
                    </span>
                    <span class="text-[9px] font-mono text-slate-400 mt-1">RA 9520 COMPLIANT</span>
                </div>
            </div>

            <!-- Document Title -->
            <div class="text-center space-y-1.5 py-2">
                <span class="inline-block text-[10px] font-black uppercase tracking-[0.25em] text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/60 px-3.5 py-1 rounded-full border border-purple-200/60 dark:border-purple-800/60">
                    Official Confirmation
                </span>
                <h2 class="text-lg sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight uppercase">
                    OFFICIAL ELECTRONIC VOTE CONFIRMATION RECEIPT
                </h2>
                <div class="w-16 h-1 bg-gradient-to-r from-purple-600 to-indigo-600 mx-auto rounded-full mt-2"></div>
            </div>

            <!-- Metadata Key-Value Details -->
            <div class="mt-6 rounded-2xl bg-slate-50/80 dark:bg-slate-950/50 border border-slate-200/80 dark:border-slate-800/80 p-4 sm:p-5 space-y-3.5 text-xs">
                <!-- Election Event -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 border-b border-slate-200/60 dark:border-slate-800/60 pb-2.5">
                    <span class="font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Election Event:</span>
                    <span class="font-extrabold text-slate-900 dark:text-white sm:text-right">{{ $election->title }}</span>
                </div>

                <!-- Voter Information -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 border-b border-slate-200/60 dark:border-slate-800/60 pb-2.5">
                    <span class="font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Voter Name / Member:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200 sm:text-right">{{ $voter->display_name }} ({{ $voter->email }})</span>
                </div>

                <!-- Date & Time Cast -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 border-b border-slate-200/60 dark:border-slate-800/60 pb-2.5">
                    <span class="font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Date &amp; Time Cast:</span>
                    <span class="font-mono font-bold text-slate-900 dark:text-white sm:text-right">
                        {{ $voter->voted_at ? $voter->voted_at->timezone('Asia/Manila')->format('Y-m-d | h:i:s A \P\S\T') : now()->timezone('Asia/Manila')->format('Y-m-d | h:i:s A \P\S\T') }}
                    </span>
                </div>

                <!-- Ballot Reference / Hash ID -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-4 border-b border-slate-200/60 dark:border-slate-800/60 pb-2.5">
                    <span class="font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Ballot Reference / Hash ID:</span>
                    <div class="flex items-center gap-2">
                        <span id="ballot-ref-code" class="font-mono font-black text-xs sm:text-sm px-3 py-1 rounded-xl bg-purple-100 dark:bg-purple-950/80 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800 tracking-wider">
                            {{ $voter->ballot_reference }}
                        </span>
                        <button type="button" onclick="copyBallotRef()" title="Copy Hash ID"
                            class="p-1.5 rounded-lg bg-slate-200/70 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition print:hidden cursor-pointer">
                            <i id="copy-ref-icon" class="fa-solid fa-copy text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Voting Status -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4">
                    <span class="font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-[11px]">Voting Status:</span>
                    <span class="inline-flex items-center gap-1.5 font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-wider text-xs">
                        <i class="fa-solid fa-lock text-[10px]"></i>
                        <span>RECORDED AND ENCRYPTED</span>
                    </span>
                </div>
            </div>

            <!-- CDA Confidentiality & Integrity Notice -->
            <div class="mt-6 p-4 sm:p-5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-900 dark:text-amber-200 space-y-2 text-left">
                <div class="flex items-center gap-2 font-black text-[11px] sm:text-xs uppercase tracking-wider text-amber-700 dark:text-amber-400">
                    <i class="fa-solid fa-shield-halved text-xs"></i>
                    <span>CONFIDENTIALITY &amp; INTEGRITY NOTICE:</span>
                </div>
                <p class="text-[11px] sm:text-xs leading-relaxed opacity-95">
                    In compliance with Cooperative Development Authority (CDA) guidelines on the secrecy of the ballot and the Election Rules and Guidelines of <strong>Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees</strong>, this receipt serves strictly as proof that your electronic ballot was successfully submitted and recorded in the digital ballot box.
                </p>
                <p class="text-[11px] sm:text-xs leading-relaxed opacity-95 font-semibold">
                    To protect the confidentiality of your vote and prevent vote coercion, your specific candidate selections are encrypted and are not displayed on this confirmation slip.
                </p>
            </div>

            <!-- ELECOM Issuance Sign-off -->
            <div class="mt-6 pt-5 border-t border-slate-200/80 dark:border-slate-800/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider block">Issued by:</span>
                    <p class="font-extrabold text-slate-900 dark:text-white uppercase text-xs">
                        ELECTION COMMITTEE (ELECOM)
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
                        Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees
                    </p>
                </div>

                <div class="text-[11px] text-slate-500 dark:text-slate-400 sm:text-right max-w-xs space-y-1">
                    <p class="leading-relaxed">
                        For technical concerns or verification inquiries, please contact the ELECOM Secretariat at <strong>(032) 233-9657 / 0947-999-2492</strong> prior to the close of voting on <strong>{{ $election->end_date ? $election->end_date->timezone('Asia/Manila')->format('F d, Y \a\t h:i A') : 'the conclusion of balloting' }}</strong>.
                    </p>
                </div>
            </div>

            <!-- Printable Digital Watermark Footer -->
            <div class="mt-6 pt-3 border-t border-dashed border-slate-200 dark:border-slate-800/80 flex items-center justify-between text-[10px] text-slate-400">
                <span>Certified Electronic Record &bull; SAKO Corporate Voting System</span>
                <span class="font-mono">IP: {{ $voter->ip_address ? substr($voter->ip_address, 0, 8) . '***' : 'Encrypted' }}</span>
            </div>
        </div>

        <!-- Bottom Controls (Screen Only) -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 print:hidden">
            <a href="{{ route('elections.public_show', $election) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs transition">
                <i class="fa-solid fa-house text-xs"></i>
                <span>Return to Election Portal</span>
            </a>

            <form action="{{ route('elections.voter.logout', $election) }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-rose-950/40 hover:text-rose-600 dark:hover:text-rose-400 text-slate-600 dark:text-slate-400 font-bold text-xs transition cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    <span>Exit Voter Session</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function copyBallotRef() {
        const text = document.getElementById('ballot-ref-code')?.innerText.trim();
        if (!text) return;

        navigator.clipboard.writeText(text).then(() => {
            const icon = document.getElementById('copy-ref-icon');
            if (icon) {
                icon.className = 'fa-solid fa-check text-emerald-500 text-xs';
                setTimeout(() => {
                    icon.className = 'fa-solid fa-copy text-xs';
                }, 2000);
            }
            if (typeof window.showToast === 'function') {
                window.showToast('Ballot Reference copied to clipboard!');
            }
        });
    }
</script>

<style>
    @media print {
        header, footer, .print\:hidden {
            display: none !important;
        }
        body, main {
            background: #ffffff !important;
            color: #000000 !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #official-receipt-card {
            border: 2px solid #334155 !important;
            box-shadow: none !important;
            max-width: 100% !important;
            margin: 0 auto !important;
            page-break-inside: avoid !important;
        }
    }
</style>
@endsection
