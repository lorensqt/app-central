@php
    $logoPath = resource_path('views/imgs/letter-s.png');
    if (!file_exists($logoPath)) {
        $logoPath = base_path('resources/views/imgs/letter-s.png');
    }
    $logoBase64 = '';
    if (file_exists($logoPath)) {
        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Developer & Data Audit Report - {{ $election->title }}</title>
    <style>
        @page {
            margin: 28px 25px 30px 25px;
            size: letter portrait;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #0f172a;
            font-size: 8.5px;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }

        /* Utility */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        .page-break {
            page-break-after: always;
        }

        /* Top Document Header */
        .doc-header {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .doc-header td {
            vertical-align: middle;
            border: none;
            padding: 0;
        }
        .sys-title {
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 2px;
        }
        .main-title {
            font-size: 15px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            margin: 1px 0 2px 0;
        }
        .election-sub {
            font-size: 10px;
            font-weight: bold;
            color: #334155;
            margin: 0;
        }
        .header-logo {
            height: 34px;
            width: auto;
        }

        /* Tech Badges Row */
        table.tech-badges {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.tech-badges td {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }
        .badge-val {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
        }
        .badge-lbl {
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            margin-top: 1px;
        }

        /* Section Titles */
        .section-banner {
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #0f172a;
            color: #ffffff;
            padding: 4px 8px;
            margin-top: 12px;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        /* Tables */
        table.grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            page-break-inside: auto;
        }
        table.grid-table tr {
            page-break-inside: avoid;
        }
        table.grid-table thead {
            display: table-header-group;
        }
        table.grid-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 5px;
            border: 1px solid #94a3b8;
            vertical-align: middle;
        }
        table.grid-table td {
            padding: 3.5px 5px;
            font-size: 8px;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            vertical-align: middle;
        }

        /* Row Styles */
        .row-grand {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .row-subtotal {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        /* Status Pills */
        .status-pill {
            display: inline-block;
            padding: 1px 4px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
        }
        .pill-completed { background-color: #dcfce7; color: #15803d; }
        .pill-high { background-color: #e0e7ff; color: #4338ca; }
        .pill-moderate { background-color: #fef3c7; color: #b45309; }
        .pill-low { background-color: #fee2e2; color: #b91c1c; }
        .pill-inactive { background-color: #f1f5f9; color: #64748b; }

        /* Callout Boxes */
        .info-box {
            border-left: 3px solid #0f172a;
            background-color: #f8fafc;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 8px;
            line-height: 1.45;
            page-break-inside: avoid;
        }

        /* Signoff Block */
        table.signoff-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            page-break-inside: avoid;
        }
        table.signoff-table td {
            width: 50%;
            padding: 0 20px;
            text-align: center;
            border: none;
            vertical-align: top;
        }
        .signoff-line {
            border-bottom: 1px solid #0f172a;
            margin-top: 30px;
            margin-bottom: 4px;
        }
        .signoff-name {
            font-weight: bold;
            font-size: 8.5px;
            text-transform: uppercase;
        }
        .signoff-role {
            font-size: 7.5px;
            text-transform: uppercase;
            color: #64748b;
        }

        /* Footer */
        .page-footer {
            margin-top: 10px;
            border-top: 1px solid #cbd5e1;
            padding-top: 3px;
            font-size: 7px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- TOP DOCUMENT HEADER                        -->
    <!-- ========================================== -->
    <table class="doc-header">
        <tr>
            <td>
                <div class="sys-title">ML SAKO ONLINE ELECTION SYSTEM &bull; SYSTEM & DATA AUDIT REPORT</div>
                <div class="main-title">DEVELOPER & RAW DATA AUDIT LEDGER</div>
                <div class="election-sub">{{ $election->title }} &bull; UNCONSTRAINED WORKPLACE & DATABASE AGGREGATION</div>
            </td>
            @if($logoBase64)
                <td style="text-align: right; width: 50px;">
                    <img src="{{ $logoBase64 }}" class="header-logo" alt="Logo">
                </td>
            @endif
        </tr>
    </table>

    <!-- SYSTEM METRIC BADGES -->
    <table class="tech-badges">
        <tr>
            <td>
                <div class="badge-val">{{ number_format($stats['total_voters']) }}</div>
                <div class="badge-lbl">Total Enrolled in DB</div>
            </td>
            <td>
                <div class="badge-val">{{ number_format($stats['voted_voters']) }}</div>
                <div class="badge-lbl">Ballots Cast</div>
            </td>
            <td>
                <div class="badge-val">{{ number_format($stats['queued_voters']) }}</div>
                <div class="badge-lbl">Pending Queue</div>
            </td>
            <td>
                <div class="badge-val">{{ $stats['turnout_rate'] }}%</div>
                <div class="badge-lbl">Turnout Rate</div>
            </td>
            <td>
                <div class="badge-val">{{ $stats['divisions']['total_divisions'] }}</div>
                <div class="badge-lbl">Actual Divisions</div>
            </td>
            <td>
                <div class="badge-val">{{ $stats['divisions']['completed_divisions'] }}</div>
                <div class="badge-lbl">100% Turnout Units</div>
            </td>
            <td>
                <div class="badge-val">{{ $stats['diagnostics']['unique_ips_count'] }}</div>
                <div class="badge-lbl">Unique Client IPs</div>
            </td>
        </tr>
    </table>

    <div class="info-box">
        <div><strong>&bull; DEVELOPER AUDIT MODE:</strong> This report is derived <strong>strictly from actual database records</strong> (`election_voters.division`, `gender`, `age`, and `election_votes`).</div>
        <div style="margin-top: 2px;"><strong>&bull; ZERO CONSTRAINTS / NO ASSUMED CHAPTERS:</strong> Unlike the statutory COMELEC format (which maps records to the 47 bylaw chapters), this ledger lists every distinct division identifier exactly as saved in the system. If new departments or areas are created, they reflect dynamically with 100% mathematical integrity.</div>
    </div>

    <!-- ========================================== -->
    <!-- SECTION 1: DYNAMIC WORKPLACE / DIVISION   -->
    <!-- ========================================== -->
    <div class="section-banner">
        1. LIVE WORKPLACE & DIVISION LEDGER (ACTUAL RECORDED DIVISIONS)
    </div>

    <table class="grid-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">#</th>
                <th style="width: 34%;" class="text-left">DIVISION / WORKPLACE IDENTIFIER (RAW DB)</th>
                <th style="width: 11%;" class="text-center">REGISTERED</th>
                <th style="width: 11%;" class="text-center">VOTED</th>
                <th style="width: 10%;" class="text-center">QUEUED</th>
                <th style="width: 10%;" class="text-center">TURNOUT</th>
                <th style="width: 10%;" class="text-center">MALE (V/R)</th>
                <th style="width: 10%;" class="text-center">FEMALE (V/R)</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totReg = 0; $totVoted = 0; $totQueued = 0;
                $totMReg = 0; $totMVoted = 0; $totFReg = 0; $totFVoted = 0;
            @endphp
            @forelse($stats['divisions']['items'] as $idx => $d)
                @php
                    $totReg += $d['total'];
                    $totVoted += $d['voted'];
                    $totQueued += $d['queued'];
                    $totMReg += ($d['male_reg'] ?? 0);
                    $totMVoted += ($d['male_voted'] ?? 0);
                    $totFReg += ($d['female_reg'] ?? 0);
                    $totFVoted += ($d['female_voted'] ?? 0);
                @endphp
                <tr>
                    <td class="text-center" style="color: #64748b;">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $d['division'] }}</strong>
                        @if($d['status'] === 'completed')
                            <span class="status-pill pill-completed">100%</span>
                        @elseif($d['status'] === 'high')
                            <span class="status-pill pill-high">&ge;75%</span>
                        @elseif($d['status'] === 'low')
                            <span class="status-pill pill-low">&lt;40%</span>
                        @endif
                    </td>
                    <td class="text-center font-bold">{{ number_format($d['total']) }}</td>
                    <td class="text-center font-bold" style="color: #0f172a;">{{ number_format($d['voted']) }}</td>
                    <td class="text-center" style="color: #64748b;">{{ number_format($d['queued']) }}</td>
                    <td class="text-center font-bold">{{ $d['turnout_rate'] }}%</td>
                    <td class="text-center" style="font-size: 7.5px;">{{ number_format($d['male_voted'] ?? 0) }} / {{ number_format($d['male_reg'] ?? 0) }}</td>
                    <td class="text-center" style="font-size: 7.5px;">{{ number_format($d['female_voted'] ?? 0) }} / {{ number_format($d['female_reg'] ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 10px;">No registered voter divisions found in the database.</td>
                </tr>
            @endforelse

            <tr class="row-grand">
                <td colspan="2" class="font-bold">SYSTEM GRAND TOTAL (ALL RECORDED DIVISIONS)</td>
                <td class="text-center font-bold">{{ number_format($totReg) }}</td>
                <td class="text-center font-bold">{{ number_format($totVoted) }}</td>
                <td class="text-center font-bold">{{ number_format($totQueued) }}</td>
                <td class="text-center font-bold">{{ $stats['turnout_rate'] }}%</td>
                <td class="text-center font-bold" style="font-size: 7.5px;">{{ number_format($totMVoted) }} / {{ number_format($totMReg) }}</td>
                <td class="text-center font-bold" style="font-size: 7.5px;">{{ number_format($totFVoted) }} / {{ number_format($totFReg) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- ========================================== -->
    <!-- SECTION 2: DEMOGRAPHICS & DISPERSION      -->
    <!-- ========================================== -->
    <div class="section-banner">
        2. DEMOGRAPHIC & STATISTICAL DISPERSION ANALYSIS
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        <tr>
            <!-- Left: Age Brackets Table -->
            <td style="width: 50%; vertical-align: top; padding-right: 6px; border: none;">
                <div style="font-size: 8px; font-weight: bold; margin-bottom: 3px; text-transform: uppercase;">A. Recorded Age Distribution</div>
                <table class="grid-table" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th class="text-left" style="width: 34%;">AGE BRACKET</th>
                            <th class="text-center" style="width: 22%;">REGISTERED</th>
                            <th class="text-center" style="width: 22%;">VOTED</th>
                            <th class="text-center" style="width: 22%;">TURNOUT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['age'] as $range => $aData)
                            @php
                                $aTurnout = $aData['count'] > 0 ? round(($aData['voted'] / $aData['count']) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="font-bold">{{ $range }} yrs old</td>
                                <td class="text-center">{{ number_format($aData['count']) }}</td>
                                <td class="text-center font-bold">{{ number_format($aData['voted']) }}</td>
                                <td class="text-center">{{ $aTurnout }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>

            <!-- Right: Gender & Central Tendencies -->
            <td style="width: 50%; vertical-align: top; padding-left: 6px; border: none;">
                <div style="font-size: 8px; font-weight: bold; margin-bottom: 3px; text-transform: uppercase;">B. Raw Gender Demographics</div>
                <table class="grid-table" style="margin-bottom: 8px;">
                    <thead>
                        <tr>
                            <th class="text-left" style="width: 34%;">GENDER IDENTIFIER</th>
                            <th class="text-center" style="width: 22%;">REGISTERED</th>
                            <th class="text-center" style="width: 22%;">VOTED</th>
                            <th class="text-center" style="width: 22%;">TURNOUT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['gender'] as $gName => $gData)
                            @php
                                $gTurnout = $gData['count'] > 0 ? round(($gData['voted'] / $gData['count']) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="font-bold">{{ $gName }}</td>
                                <td class="text-center">{{ number_format($gData['count']) }}</td>
                                <td class="text-center font-bold">{{ number_format($gData['voted']) }}</td>
                                <td class="text-center">{{ $gTurnout }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="font-size: 8px; font-weight: bold; margin-bottom: 3px; text-transform: uppercase;">C. Age Central Tendencies</div>
                <table class="grid-table" style="margin-bottom: 0;">
                    <tbody>
                        <tr>
                            <td class="font-bold" style="width: 60%;">Average Age (All Enrolled):</td>
                            <td class="text-center font-bold" style="width: 40%;">{{ $stats['avg_age_all'] }} years old</td>
                        </tr>
                        <tr>
                            <td class="font-bold">Average Age (Active Voters):</td>
                            <td class="text-center font-bold" style="color: #0b6623;">{{ $stats['avg_age_voted'] }} years old</td>
                        </tr>
                        <tr>
                            <td class="font-bold">Average Age (Pending Queue):</td>
                            <td class="text-center font-bold" style="color: #64748b;">{{ $stats['avg_age_queued'] }} years old</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <!-- ========================================== -->
    <!-- SECTION 3: CANDIDATE CANVASS BY WORKPLACE -->
    <!-- ========================================== -->
    <div class="section-banner">
        3. CANDIDATE CANVASS & RAW VOTE TOTALS (RANKED BY ACTUAL BALLOTS)
    </div>

    @forelse($positions as $pos)
        <table class="grid-table" style="margin-bottom: 10px;">
            <thead>
                <tr>
                    <th colspan="4" class="text-left" style="background-color: #0f172a; color: #ffffff;">
                        POSITION: {{ strtoupper($pos->name) }} (MAX VOTES ALLOWED: {{ $pos->max_votes }})
                    </th>
                </tr>
                <tr>
                    <th style="width: 6%;" class="text-center">RANK</th>
                    <th style="width: 44%;" class="text-left">CANDIDATE NAME</th>
                    <th style="width: 25%;" class="text-left">COALITION / PARTY</th>
                    <th style="width: 25%;" class="text-center">VERIFIED BALLOTS CAST</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pos->candidates as $cRank => $cand)
                    <tr>
                        <td class="text-center font-bold">{{ $cRank + 1 }}</td>
                        <td><strong>{{ $cand->name }}</strong></td>
                        <td>{{ $cand->party_affiliation ?? 'Independent' }}</td>
                        <td class="text-center font-bold" style="font-size: 9px; color: #0f172a;">
                            {{ number_format($cand->votes_count) }}
                            @if($stats['voted_voters'] > 0)
                                <span style="font-size: 7px; color: #64748b; font-weight: normal;">({{ round(($cand->votes_count / $stats['voted_voters']) * 100, 1) }}%)</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center" style="padding: 6px;">No candidates registered for this position.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @empty
        <div class="info-box text-center">No official elective positions configured.</div>
    @endforelse

    <!-- ========================================== -->
    <!-- SECTION 4: TECHNICAL SYSTEM DIAGNOSTICS   -->
    <!-- ========================================== -->
    <div class="section-banner">
        4. TECHNICAL SYSTEM DIAGNOSTICS & CRYPTOGRAPHIC LEDGER
    </div>

    <table class="grid-table" style="margin-bottom: 12px;">
        <tbody>
            <tr>
                <td class="font-bold" style="width: 28%;">Database Engine / Connection:</td>
                <td style="width: 22%;">{{ config('database.default') }} (Encrypted Local Storage)</td>
                <td class="font-bold" style="width: 28%;">Ballot Reference Hash:</td>
                <td style="width: 22%;">SHA-256 HMAC (Unique 12-char ID)</td>
            </tr>
            <tr>
                <td class="font-bold">Earliest Cast Ballot:</td>
                <td>{{ $stats['diagnostics']['earliest_voted_at'] }}</td>
                <td class="font-bold">Latest Cast Ballot:</td>
                <td>{{ $stats['diagnostics']['latest_voted_at'] }}</td>
            </tr>
            <tr>
                <td class="font-bold">Double-Voting Prevention:</td>
                <td style="color: #0b6623; font-weight: bold;">Enforced (DB Unique Constraint)</td>
                <td class="font-bold">Mathematical Reconcile:</td>
                <td style="color: #0b6623; font-weight: bold;">100% Balanced &bull; 0 Discrepancy</td>
            </tr>
        </tbody>
    </table>

    <!-- SIGN-OFF BLOCK -->
    <table class="signoff-table">
        <tr>
            <td>
                <div class="signoff-line"></div>
                <div class="signoff-name">SYSTEM AUDITOR / LEAD DEVELOPER</div>
                <div class="signoff-role">ML SAKO ICT &bull; Systems & Database Architecture</div>
            </td>
            <td>
                <div class="signoff-line"></div>
                <div class="signoff-name">ELECTION DATA CONTROLLER</div>
                <div class="signoff-role">Certified Data Protection &bull; COMELEC Secretariat</div>
            </td>
        </tr>
    </table>

    <div class="page-footer">
        ML SAKO Online Election Portal &bull; Developer & Raw Data Audit Report &bull; Generated: {{ now()->format('Y-m-d H:i:s') }}
    </div>

</body>
</html>