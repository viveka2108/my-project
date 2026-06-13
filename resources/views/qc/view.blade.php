@extends('layout.app')

@section('title', 'Lab Test View')

@section('content')
<style>
    .qv-page {
        padding: 24px;
        background: #edf2ed;
        min-height: calc(100vh - 80px);
    }

    .qv-sheet {
        max-width: 1160px;
        margin: 0 auto;
        background: #fffdf8;
        border: 2px solid #8AAB80;
        box-shadow: 0 18px 40px rgba(47, 122, 51, .10);
        padding: 14px;
    }

    .qv-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .qv-btn {
        text-decoration: none;
        border-radius: 999px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 800;
        background: #fff;
        color: #2F7A33;
        border: 1px solid #8AAB80;
    }

    .qv-btn:hover {
        background: #edf6e8;
    }

    /* ── UPDATED TITLE SECTION WITH LOGO ── */
    .qv-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        margin-bottom: 12px;
    }

    .qv-title-logo {
        width: 72px;
        height: 72px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .qv-title-text {
        text-align: left;
    }

    .qv-title-text h2 {
        margin: 0;
        font-size: 24px;
        color: #2F7A33;
        font-weight: 900;
    }

    .qv-title-text p {
        margin: 4px 0 0;
        font-size: 12px;
        text-transform: uppercase;
        color: #5a7d5c;
        letter-spacing: .06em;
    }

    .qv-box {
        border: 1px solid #8AAB80;
        background: #fff;
        margin-bottom: 14px;
    }

    .qv-box-head {
        padding: 8px 10px;
        border-bottom: 1px solid #8AAB80;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #2F7A33;
        background: #f4f9f2;
    }

    .qv-table {
        width: 100%;
        border-collapse: collapse;
    }

    .qv-table th,
    .qv-table td {
        border: 1px solid #b8d4b0;
        padding: 6px 7px;
        font-size: 12px;
        vertical-align: top;
    }

    .qv-table th {
        background: #f2f7ef;
        color: #2F7A33;
        text-transform: uppercase;
        font-size: 11px;
    }

    .qv-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .qv-highlight {
        outline: 3px solid #8AAB80;
        outline-offset: -3px;
        background: #f0f9ed;
    }

    /* COA Paper */
    .coa-paper {
        max-width: 980px;
        min-height: 1380px;
        margin: 0 auto;
        padding: 52px 62px 28px;
        border: 1px solid #8AAB80;
        background: #fffef8;
        color: #2d2a26;
        font-family: "Times New Roman", Georgia, serif;
        overflow: hidden;
    }

    .coa-header {
        display: grid;
        grid-template-columns: 172px 1fr;
        gap: 8px;
        align-items: center;
        margin-bottom: 28px;
    }

    .coa-logo-wrap {
        display: grid;
        grid-template-columns: 74px 1fr;
        align-items: start;
        gap: 8px;
        min-height: 98px;
    }

    .coa-logo {
        max-width: 72px;
        max-height: 82px;
        object-fit: contain;
    }

    .coa-logo-word {
        padding-top: 8px;
        font-size: 18px;
        font-weight: 700;
        font-style: italic;
        color: #2d2a26;
        letter-spacing: .03em;
    }

    .coa-brand {
        text-align: center;
        color: #7a9d58;
    }

    .coa-brand-line {
        height: 2px;
        background: #8AAB80;
        width: 100%;
    }

    .coa-brand-name {
        margin: 8px 0 4px;
        font-size: 30px;
        line-height: 1.05;
        font-weight: 800;
        color: #7a9d58;
        text-transform: uppercase;
        letter-spacing: .02em;
        white-space: nowrap;
    }

    .coa-brand-sub {
        margin: 0 auto;
        padding-top: 5px;
        border-top: 2px solid #8AAB80;
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        color: #7a9d58;
        letter-spacing: .02em;
        white-space: nowrap;
    }

    .coa-cert-title {
        margin: 16px 0 8px;
        text-align: center;
        font-size: 20px;
        font-weight: 800;
        text-transform: uppercase;
        text-decoration: underline;
        color: #2d2926;
    }

    .coa-meta {
        width: 100%;
        margin: 0 0 10px;
        border-collapse: collapse;
    }

    .coa-meta td {
        padding: 1px 4px;
        font-size: 16px;
        line-height: 1.12;
        vertical-align: top;
        color: #2d2a26;
    }

    .coa-meta .label {
        width: 28%;
        font-weight: 400;
    }

    .coa-meta .colon {
        width: 3%;
        text-align: center;
        font-weight: 400;
    }

    .coa-meta .value {
        width: 69%;
        font-weight: 400;
    }

    .coa-result-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .coa-result-table th,
    .coa-result-table td {
        border: 1px solid #c4d0b8;
        padding: 6px 5px;
        text-align: center;
        font-size: 14px;
        line-height: 1.08;
    }

    .coa-result-table thead tr:first-child th {
        background: #73a343;
        color: #1f211c;
        font-weight: 800;
    }

    .coa-result-table thead tr:first-child th {
        font-size: 15px;
        padding: 8px 5px;
    }

    .coa-result-table thead tr:nth-child(2) th {
        background: #eef0e8;
        color: #2d2a26;
        font-weight: 400;
        font-size: 13px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .coa-result-table tbody tr:nth-child(even) {
        background: #dfe6d7;
    }

    .coa-result-table tbody tr:nth-child(odd) {
        background: #f9f8f4;
    }

    .coa-result-table .bag-col {
        width: 11%;
    }

    .coa-result-table .ph-col {
        width: 9%;
    }

    .coa-signs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: end;
        margin-top: 44px;
    }

    .coa-sign {
        min-height: 96px;
        text-align: center;
    }

    .coa-sign-label {
        font-size: 17px;
        font-weight: 400;
        margin-bottom: 52px;
        text-align: left;
    }

    .coa-sign:nth-child(2) .coa-sign-label {
        text-align: center;
    }

    .coa-sign-name {
        display: none;
    }

    .coa-footer {
        margin-top: 20px;
        border-top: 3px solid #8AAB80;
        padding-top: 10px;
        text-align: center;
        color: #2f2b27;
    }

    .coa-footer-line {
        font-size: 14px;
        line-height: 1.25;
    }

    .coa-footer-line a {
        color: #284a8f;
        text-decoration: underline;
    }

    .coa-summary-note {
        display: none;
    }

    .coa-empty {
        padding: 18px;
        border: 1px dashed #8AAB80;
        text-align: center;
        color: #5a7d5c;
    }

    .lotwise-paper {
        max-width: 980px;
        min-height: 1380px;
        margin: 0 auto;
        padding: 52px 62px 28px;
        border: 1px solid #8AAB80;
        background: #fffef8;
        color: #2d2a26;
        font-family: "Times New Roman", Georgia, serif;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .lotwise-page-break {
        page-break-before: always;
        margin-top: 24px;
    }

    .lotwise-header {
        display: grid;
        grid-template-columns: 172px 1fr;
        gap: 8px;
        align-items: center;
        margin-bottom: 28px;
    }

    .lotwise-logo {
        max-width: 72px;
        max-height: 82px;
        object-fit: contain;
    }

    .lotwise-brand {
        text-align: center;
        color: #6d925c;
    }

    .lotwise-brand-top {
        margin: 0 0 4px;
        font-size: 18px;
        color: #2d2a26;
        font-style: italic;
        font-weight: 700;
        text-align: left;
    }

    .lotwise-brand-name {
        margin: 8px 0 4px;
        font-size: 30px;
        line-height: 1.05;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lotwise-brand-sub {
        margin-top: 5px;
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lotwise-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        background: #79a842;
        color: #1d2a18;
        padding: 16px 16px;
        font-size: 16px;
        text-transform: uppercase;
    }

    .lotwise-info strong {
        font-weight: 500;
    }

    .lotwise-container {
        background: #79a842;
        color: #1d2a18;
        text-align: center;
        padding: 14px 16px 20px;
        font-size: 20px;
        text-transform: uppercase;
    }

    .lotwise-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .lotwise-table th,
    .lotwise-table td {
        border: 1px solid #cbd8bd;
        padding: 17px 12px;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
    }

    .lotwise-table th {
        background: #eef0e8;
        font-size: 15px;
        text-transform: uppercase;
        color: #2d2a26;
        padding: 15px 12px;
    }

    .lotwise-table tbody tr:nth-child(even) {
        background: #dfe6d7;
    }

    .lotwise-table tbody tr:nth-child(odd) {
        background: #f8f6f3;
    }

    .lotwise-table .param-main {
        text-align: center;
    }

    .lotwise-table .param-sub {
        width: 12%;
    }

    .lotwise-table .result {
        font-size: 15px;
        color: #2d2a26;
    }

    .lotwise-signs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-top: 54px;
        align-items: end;
    }

    .lotwise-sign {
        min-height: 96px;
        text-align: center;
    }

    .lotwise-sign-label {
        font-size: 17px;
        text-align: left;
        margin-bottom: 52px;
    }

    .lotwise-sign-name {
        font-size: 13px;
        font-weight: 700;
        border-top: 1px solid #8AAB80;
        padding-top: 6px;
        display: inline-block;
        min-width: 160px;
    }

    .lotwise-footer {
        margin-top: auto;
        border-top: 3px solid #8AAB80;
        padding-top: 10px;
        text-align: center;
        font-size: 14px;
        line-height: 1.25;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }

        body * {
            visibility: hidden;
        }

        .qv-sheet,
        .qv-sheet * {
            visibility: visible;
        }

        .qv-page {
            padding: 0;
            background: #fff;
        }

        .qv-sheet {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            max-width: none;
            box-shadow: none;
            border: 0;
            padding: 0;
            background: #fff;
        }

        .qv-toolbar {
            display: none;
        }

        .coa-paper,
        .lotwise-paper {
            width: 210mm;
            min-height: 297mm;
            max-width: none;
            box-sizing: border-box;
            border: 0;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .lotwise-page-break {
            margin-top: 0;
            page-break-before: always;
            break-before: page;
        }
    }

    @media (max-width: 1200px) {
        .qv-grid {
            grid-template-columns: 1fr;
        }

        .coa-header,
        .lotwise-header {
            grid-template-columns: 1fr;
        }

        .coa-logo-wrap {
            min-height: auto;
        }

        .lotwise-brand-top {
            text-align: center;
        }
    }

    @media (max-width: 820px) {
        .coa-paper {
            padding: 16px 12px;
            overflow-x: auto;
        }

        .lotwise-paper {
            padding: 16px 12px;
            overflow-x: auto;
        }

        .coa-brand-name {
            font-size: 20px;
        }

        .lotwise-brand-name {
            font-size: 20px;
        }

        .lotwise-info {
            flex-direction: column;
            align-items: flex-start;
            font-size: 14px;
        }

        .lotwise-container {
            font-size: 16px;
        }

        .lotwise-table th,
        .lotwise-table td {
            font-size: 12px;
            padding: 9px 7px;
        }

        .coa-meta {
            width: 100%;
        }

        .coa-meta td {
            font-size: 12px;
        }

        .coa-signs,
        .lotwise-signs {
            grid-template-columns: 1fr;
        }

        .qv-title {
            flex-direction: column;
            text-align: center;
        }

        .qv-title-text {
            text-align: center;
        }
    }
</style>

<div class="qv-page">
    <div class="qv-sheet">
        <div class="qv-toolbar">
            <a class="qv-btn" href="{{ route('qc.index', ['tab' => $activeTab]) }}">Back To Lab Test</a>
            @if($activeTab === 'coa')
            <a class="qv-btn" href="{{ route('qc.print', ['focus_id' => $focusId]) }}">Print Certificates</a>
            @else
            <a class="qv-btn" href="#" onclick="window.print(); return false;">Print View</a>
            @endif
        </div>

        @if($activeTab === 'lab-register')

        {{-- ── TITLE WITH LOGO ── --}}
        <div class="qv-title">
            <img
                class="qv-title-logo"
                src="{{ $companyProfile['logo'] ?? asset('images/logo.png') }}"
                alt="Austro Carbon Logo">
            <div class="qv-title-text">
                <h2>AUSTRO CARBON PRIVATE LIMITED</h2>
                <p>Lab Register</p>
            </div>
        </div>

        <div class="qv-box">
            <div class="qv-box-head">Chemist Bag Wise Lab Register</div>
            <table class="qv-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Bag No</th>
                        <th>Time</th>
                        <th>+ / PSD</th>
                        <th>3x10</th>
                        <th>10X20</th>
                        <th>-20</th>
                        <th>MC%</th>
                        <th>AD</th>
                        <th>CTC%</th>
                        <th>Chemist</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labRows as $row)
                    <tr class="{{ $focusId === (int) $row['id'] ? 'qv-highlight' : '' }}">
                        <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                        <td>{{ $row['bag_number'] }}</td>
                        <td>{{ $row['sample_time'] ?? '-' }}</td>
                        <td>{{ is_numeric($row['psd_plus']) ? number_format($row['psd_plus'], 2) : '-' }}</td>
                        <td>{{ is_numeric($row['psd_3x10']) ? number_format($row['psd_3x10'], 2) : '-' }}</td>
                        <td>{{ is_numeric($row['psd_10x20']) ? number_format($row['psd_10x20'], 2) : '-' }}</td>
                        <td>{{ is_numeric($row['psd_minus_20']) ? number_format($row['psd_minus_20'], 2) : '-' }}</td>
                        <td>{{ is_numeric($row['moisture_pct']) ? number_format($row['moisture_pct'], 2) : ($row['moisture_pct'] ?? '-') }}</td>
                        <td>{{ is_numeric($row['mbd']) ? number_format($row['mbd'], 2) : ($row['mbd'] ?? '-') }}</td>
                        <td>{{ is_numeric($row['ctc']) ? number_format($row['ctc'], 2) : ($row['ctc'] ?? '-') }}</td>
                        <td>{{ $row['chemist_name'] ?? $row['tested_by'] ?? '-' }}</td>
                        <td>{{ $row['remarks'] ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12">No lab register rows.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @elseif($activeTab === 'coa')
        @php $entry = $coaRows->firstWhere('id', $focusId) ?? $coaRows->first(); @endphp
        @if($entry)
        @php
        $bags = array_values($entry['bag_results'] ?? []);
        $phRowspans = [];
        $lastPh = null;
        $startIndex = 0;
        $count = 0;

        foreach ($bags as $index => $bag) {
        $currentPh = $bag['ph'] ?? null;
        if ($index === 0) {
        $lastPh = $currentPh;
        $startIndex = 0;
        $count = 1;
        continue;
        }

        if ((string) $currentPh === (string) $lastPh) {
        $count++;
        continue;
        }

        $phRowspans[$startIndex] = $count;
        $lastPh = $currentPh;
        $startIndex = $index;
        $count = 1;
        }

        if (count($bags) > 0) {
        $phRowspans[$startIndex] = $count;
        }
        @endphp

        <div class="coa-paper">
            <div class="coa-header">

                <div class="coa-brand">
                    <div class="coa-brand-line"></div>
                    <h2 class="coa-brand-name">AUSTRO CARBON PRIVATE LIMITED</h2>
                    <div class="coa-brand-sub">A Manufacturer And Exporter Of Coconut Activated Carbon</div>
                </div>
            </div>

            <div class="coa-cert-title">Certificate Of Analysis</div>

            <table class="coa-meta">
                <tbody>
                    <tr>
                        <td class="label">Product Name</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $entry['product_name'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Product Description</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $entry['product_description'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Mesh Size</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $entry['mesh_size'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Method</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $entry['method'] }}</td>
                    </tr>
                    <tr>
                        <td style="white-space: nowrap;" class="label">Lot No</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $entry['lot_no'] }}</td>
                    </tr>
                    <tr>
                        <td class="label">Analysis Date</td>
                        <td class="colon">:</td>
                        <td class="value">{{ \Carbon\Carbon::parse($entry['analysis_date'])->format('d.m.Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Analysed By</td>
                        <td class="colon">:</td>
                        <td class="value">{{ rtrim($entry['analysed_by'], '.') }}.</td>
                    </tr>
                </tbody>
            </table>

            <table class="coa-result-table">
                <thead>
                    <tr>
                        <th class="bag-col">Bag No</th>
                        <th>&gt; 10<br>(%)</th>
                        <th>10X20<br>(%)</th>
                        <th>&lt; 20<br>(%)</th>
                        <th>Moisture<br>(%)</th>
                        <th>AD<br>(g/L)</th>
                        <th>IODINE<br>(mg/g)</th>
                        <th>ASH<br>(%)</th>
                        <th class="ph-col">pH</th>
                    </tr>
                    <tr>
                        <th>Test Method</th>
                        <th>{{ $entry['spec_plus_10'] }}</th>
                        <th>{{ $entry['method'] }}<br>D2862</th>
                        <th>{{ $entry['spec_minus_20'] }}</th>
                        <th>{{ $entry['method'] }}<br>D2867</th>
                        <th>{{ $entry['method'] }}<br>D2854</th>
                        <th>{{ $entry['method'] }}<br>D4607</th>
                        <th>{{ $entry['method'] }}<br>D2866</th>
                        <th>{{ $entry['method'] }}<br>D3838</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bags as $index => $bag)
                    <tr>
                        <td>{{ $bag['bag_no'] }}</td>
                        <td>{{ number_format((float) $bag['gt10_pct'], 2) }}</td>
                        <td>{{ number_format((float) $bag['mesh_10x20_pct'], 2) }}</td>
                        <td>{{ number_format((float) $bag['lt20_pct'], 2) }}</td>
                        <td>{{ number_format((float) $bag['moisture_pct'], 2) }}</td>
                        <td>{{ number_format((float) $bag['ad_gl'], 0) }}</td>
                        <td>{{ number_format((float) $bag['iodine_mg'], 0) }}</td>
                        <td>{{ number_format((float) $bag['ash_pct'], 2) }}</td>
                        @if(isset($phRowspans[$index]))
                        <td rowspan="{{ $phRowspans[$index] }}">{{ number_format((float) $bag['ph'], 2) }}</td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="coa-empty">No bag rows available for this COA.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="coa-signs">
                <div class="coa-sign">
                    <div class="coa-sign-label">Analysed By,</div>
                </div>
                <div class="coa-sign">
                    <div class="coa-sign-label">Authorised</div>
                </div>
            </div>

            <div class="coa-footer">
                <div class="coa-footer-line">Austro Carbon Private Limited, No.4/126, Nattathi to Meenakshipatty Road, Nattathi P.O,</div>
                <div class="coa-footer-line">Kattalangulam Village, Sawyerpuram, Thoothukudi - 628 751.</div>

            </div>
        </div>

        @else
        <div class="coa-paper">
            <div class="coa-empty">No certificate of analysis entry found.</div>
        </div>
        @endif
        @elseif($activeTab === 'lotwise-certificate')
        @php $entry = $lotwiseRows->firstWhere('id', $focusId) ?? $lotwiseRows->first(); @endphp
        @if($entry)
        <div class="lotwise-paper">
            @include('qc.partials.lotwise-certificate-paper', ['entry' => $entry, 'companyProfile' => $companyProfile])
        </div>
        @else
        <div class="coa-paper">
            <div class="coa-empty">No lotwise lab test certificate found.</div>
        </div>
        @endif
        @endif
    </div>
</div>
@endsection