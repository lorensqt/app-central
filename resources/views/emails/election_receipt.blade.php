<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Electronic Vote Confirmation Receipt</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 10px;
            color: #1e293b;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            border: 1px solid #cbd5e1;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }
        .header {
            background-color: #4c1d95; /* Deep purple */
            color: #ffffff;
            padding: 28px 32px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 800;
            line-height: 1.3;
        }
        .header p {
            margin: 6px 0 0 0;
            font-size: 11px;
            color: #e9d5ff;
        }
        .body {
            padding: 32px 32px 24px 32px;
        }
        .title-badge {
            text-align: center;
            margin-bottom: 24px;
        }
        .badge {
            display: inline-block;
            background-color: #f3e8ff;
            color: #6b21a8;
            font-size: 10px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .receipt-title {
            font-size: 18px;
            font-weight: 800;
            text-align: center;
            margin: 10px 0 0 0;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: -0.01em;
        }
        .details-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }
        .row {
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .label {
            font-weight: 700;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .val {
            font-weight: 600;
            color: #0f172a;
            margin-top: 2px;
        }
        .ref-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background-color: #f3e8ff;
            color: #581c87;
            padding: 4px 8px;
            border-radius: 6px;
            display: inline-block;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .status-recorded {
            color: #059669;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
        }
        .notice-box {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 16px;
            margin-top: 24px;
            color: #92400e;
            font-size: 12px;
            line-height: 1.5;
        }
        .notice-title {
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
            font-size: 11px;
            letter-spacing: 0.05em;
        }
        .signoff {
            margin-top: 24px;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }
        .signoff strong {
            color: #0f172a;
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 18px 32px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees</h1>
            <p>Telephone No. (032) 233-9657 / Cellular Phone No. 0947-999-2492</p>
            <p style="font-family: monospace; font-size: 10px; margin-top: 3px;">TIN: 202-671-660-000 &bull; CDA Reg. No.: 9520-07013883</p>
        </div>

        <div class="body">
            <div class="title-badge">
                <span class="badge">Official Confirmation Slip</span>
                <h2 class="receipt-title">Official Electronic Vote Confirmation Receipt</h2>
            </div>

            <!-- Details Table -->
            <div class="details-box">
                <div class="row">
                    <div class="label">Election Event:</div>
                    <div class="val">{{ $election->title }}</div>
                </div>

                <div class="row">
                    <div class="label">Voter Member:</div>
                    <div class="val">{{ $voter->display_name }} ({{ $voter->email }})</div>
                </div>

                <div class="row">
                    <div class="label">Date & Time Cast:</div>
                    <div class="val" style="font-family: monospace;">
                        {{ $voter->voted_at ? $voter->voted_at->timezone('Asia/Manila')->format('Y-m-d | h:i:s A \P\S\T') : now()->timezone('Asia/Manila')->format('Y-m-d | h:i:s A \P\S\T') }}
                    </div>
                </div>

                <div class="row">
                    <div class="label">Ballot Reference / Hash ID:</div>
                    <div class="val">
                        <span class="ref-code">{{ $voter->ballot_reference }}</span>
                    </div>
                </div>

                <div class="row">
                    <div class="label">Voting Status:</div>
                    <div class="val status-recorded">RECORDED AND ENCRYPTED</div>
                </div>
            </div>

            <!-- Confidentiality Notice -->
            <div class="notice-box">
                <div class="notice-title">Confidentiality & Integrity Notice:</div>
                <p style="margin: 0 0 8px 0;">
                    In compliance with Cooperative Development Authority (CDA) guidelines on the secrecy of the ballot and the Election Rules and Guidelines of <strong>Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees</strong>, this receipt serves strictly as proof that your electronic ballot was successfully submitted and recorded in the digital ballot box.
                </p>
                <p style="margin: 0; font-weight: 700;">
                    To protect the confidentiality of your vote and prevent vote coercion, your specific candidate selections are encrypted and are not displayed on this confirmation slip.
                </p>
            </div>

            <!-- Signoff -->
            <div class="signoff">
                <p style="margin: 0 0 6px 0;">
                    <strong>Issued by:</strong><br>
                    ELECTION COMMITTEE (ELECOM)<br>
                    Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees
                </p>
                <p style="margin: 10px 0 0 0; font-size: 11px;">
                    For technical concerns or verification inquiries, please contact the ELECOM Secretariat at <strong>(032) 233-9657 / 0947-999-2492</strong> prior to the close of voting on <strong>{{ $election->end_date ? $election->end_date->timezone('Asia/Manila')->format('F d, Y \a\t h:i A') : 'the official close of voting' }}</strong>.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees &bull; SAKO Election Portal
        </div>
    </div>
</body>
</html>
