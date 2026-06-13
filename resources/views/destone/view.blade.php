@extends('layout.app')

@section('title', 'Destone Register')

@section('content')
<style>
/* ═══════════════════════ DESTONE REGISTER ═══════════════════════ */

.ds-view-header {
    display: flex; align-items: center; gap: 16px;
    margin-bottom: 24px;
}
.ds-back-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: #2F7A33;
    border: 1.5px solid #8AAB80; border-radius: 10px;
    font-size: 0.78rem; font-weight: 700; padding: 9px 14px;
    text-decoration: none; transition: all 0.2s;
    white-space: nowrap;
}
.ds-back-btn:hover { background: #f0f8ed; color: #2F7A33; }
.ds-view-header-title { flex: 1; }
.ds-view-header-title h2 {
    font-size: 1.25rem; font-weight: 900; color: #0f2018; margin: 0 0 3px;
}
.ds-view-header-title p { font-size: 0.74rem; color: #7a9480; margin: 0; }
.ds-stage-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: #2F7A33; border-radius: 999px; padding: 8px 16px;
    font-size: 0.74rem; font-weight: 700; color: #fff;
    white-space: nowrap;
}

/* ── SUMMARY STRIP ── */
.ds-summary-strip {
    display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px;
    margin-bottom: 20px;
}
.ds-summary-card {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 13px;
    padding: 14px 16px;
    display: flex; align-items: center; gap: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ds-summary-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(47,122,51,0.1); }
.ds-summary-icon {
    width: 38px; height: 38px; border-radius: 10px; background: #2F7A33;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem; color: #fff; flex-shrink: 0;
}
.ds-summary-label { font-size: 0.58rem; font-weight: 800; color: #7a9480; text-transform: uppercase; letter-spacing: 0.09em; margin-bottom: 2px; }
.ds-summary-val   { font-size: 1.1rem; font-weight: 900; color: #0f2018; }
.ds-summary-unit  { font-size: 0.56rem; color: #9aba91; margin-left: 2px; }

/* ── FILTER BAR ── */
.ds-filter-bar {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 13px;
    padding: 14px 18px;
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    margin-bottom: 18px;
}
.ds-filter-bar label {
    font-size: 0.64rem; font-weight: 800; color: #3d5e3f;
    text-transform: uppercase; letter-spacing: 0.07em; margin-right: -6px;
}
.ds-filter-bar input,
.ds-filter-bar select {
    border: 1.5px solid #d1e8cc; border-radius: 8px;
    padding: 7px 12px; font-size: 0.76rem; font-weight: 600; color: #1b2d20;
    background: #f8faf7; outline: none; transition: border-color 0.2s;
}
.ds-filter-bar input:focus,
.ds-filter-bar select:focus { border-color: #2F7A33; }
.ds-filter-apply {
    display: inline-flex; align-items: center; gap: 6px;
    background: #2F7A33; color: #fff; border: none; border-radius: 8px;
    font-size: 0.74rem; font-weight: 700; padding: 8px 16px;
    cursor: pointer; transition: opacity 0.2s;
}
.ds-filter-apply:hover { opacity: 0.88; }
.ds-filter-reset {
    display: inline-flex; align-items: center; gap: 6px;
    background: #fff; color: #6b7280; border: 1.5px solid #d1d5db; border-radius: 8px;
    font-size: 0.74rem; font-weight: 700; padding: 8px 14px;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ds-filter-reset:hover { background: #f3f4f6; color: #374151; }

/* ── PRINT BTN ── */
.ds-print-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: #2F7A33; border: 1.5px solid #8AAB80; border-radius: 10px;
    font-size: 0.78rem; font-weight: 700; padding: 9px 14px;
    text-decoration: none; transition: all 0.2s; cursor: pointer;
}
.ds-print-btn:hover { background: #f0f8ed; }

/* ── TOGGLE BUTTONS ── */
.ds-view-toggle {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 20px;
}
.ds-toggle-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 8px; font-size: 0.76rem; font-weight: 700;
    cursor: pointer; border: 1.5px solid #8AAB80;
    background: #fff; color: #2F7A33; transition: all 0.18s;
}
.ds-toggle-btn.active,
.ds-toggle-btn:hover { background: #2F7A33; color: #fff; border-color: #2F7A33; }

/* ════════════════════════════════════════════════
   REGISTER SHEET — mimics physical blue register
   ════════════════════════════════════════════════ */
.register-section { margin-bottom: 32px; }

.register-sheet {
    border: 2px solid #1a4fcb; border-radius: 4px;
    overflow: hidden; font-family: Arial, Helvetica, sans-serif;
    background: #ffffff; margin-bottom: 24px;
}
.reg-header {
    display: grid; grid-template-columns: 1fr auto;
    border-bottom: 2px solid #1a4fcb;
}
.reg-header-left {
    padding: 10px 14px; border-right: 2px solid #1a4fcb;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.reg-company-name {
    font-size: 1.05rem; font-weight: 900; color: #0a1a6e;
    letter-spacing: 0.04em; text-transform: uppercase; text-align: center; width: 100%;
}
.reg-header-divider {
    width: 100%; border: none; border-top: 1.5px solid #1a4fcb; margin: 6px 0;
}
.reg-report-title {
    font-size: 0.8rem; font-weight: 700; color: #1a4fcb;
    text-transform: uppercase; letter-spacing: 0.06em; text-align: center; width: 100%;
}
.reg-header-right { display: flex; flex-direction: column; min-width: 180px; }
.reg-meta-row {
    display: flex; align-items: center; padding: 6px 12px; gap: 8px;
    border-bottom: 1px solid #1a4fcb;
}
.reg-meta-row:last-child { border-bottom: none; }
.reg-meta-label {
    font-size: 0.65rem; font-weight: 900; text-transform: uppercase;
    color: #0a1a6e; letter-spacing: 0.07em; min-width: 38px;
}
.reg-meta-val {
    font-size: 0.78rem; font-weight: 700; color: #1a4fcb;
    border-bottom: 1px solid #1a4fcb; min-width: 80px; padding-bottom: 1px;
}
.reg-col-headers {
    display: grid;
    grid-template-columns: 82px 105px 105px 76px 76px 76px 68px 68px 68px;
    background: #dbeeff; border-bottom: 2px solid #1a4fcb;
}
.reg-col-hdr {
    padding: 6px 8px; font-size: 0.6rem; font-weight: 900;
    text-transform: uppercase; letter-spacing: 0.08em;
    color: #0a1a6e; text-align: center; border-right: 1px solid #1a4fcb;
}
.reg-col-hdr:last-child { border-right: none; }
.reg-data-row {
    display: grid;
    grid-template-columns: 82px 105px 105px 76px 76px 76px 68px 68px 68px;
    border-bottom: 1px solid #a3c4f5; min-height: 30px;
}
.reg-data-row:nth-child(even) { background: #f4f8ff; }
.reg-data-row:last-child { border-bottom: none; }
.reg-cell {
    padding: 6px 8px; font-size: 0.76rem; font-weight: 600; color: #1b2d20;
    border-right: 1px solid #a3c4f5;
    display: flex; align-items: center; justify-content: center; white-space: nowrap;
}
.reg-cell:first-child { justify-content: flex-start; }
.reg-cell:last-child  { border-right: none; }
.reg-total-row {
    display: grid;
    grid-template-columns: 82px 105px 105px 76px 76px 76px 68px 68px 68px;
    border-top: 2px solid #1a4fcb; background: #dbeeff; min-height: 30px;
}
.reg-total-cell {
    padding: 6px 8px; font-size: 0.72rem; font-weight: 900; color: #0a1a6e;
    border-right: 1px solid #1a4fcb;
    display: flex; align-items: center; justify-content: center;
}
.reg-total-cell:first-child { justify-content: flex-start; }
.reg-total-cell:last-child  { border-right: none; }
.reg-grade-pill {
    display: inline-block; background: #dbeeff; color: #0a1a6e;
    border: 1px solid #a3c4f5; border-radius: 4px;
    padding: 2px 7px; font-size: 0.62rem; font-weight: 800;
}
.reg-empty-row .reg-cell { color: #e0e8f0; font-size: 0.6rem; }

/* ── TABLE VIEW ── */
.ds-view-panel {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 14px; overflow: hidden;
}
.ds-view-panel-head {
    padding: 16px 20px;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid #e5f0e0; background: #f8faf7;
}
.ds-view-panel-title {
    font-size: 0.88rem; font-weight: 800; color: #0f2018;
    display: flex; align-items: center; gap: 8px;
}
.ds-hub-stripe { width: 3px; height: 18px; border-radius: 4px; background: #2F7A33; }
.ds-row-count {
    font-size: 0.68rem; font-weight: 700; color: #7a9480;
    background: #e8f3e4; border: 1px solid #c8e6c0; border-radius: 999px; padding: 3px 10px;
}
.ds-hub-tbl-wrap { overflow-x: auto; }
.ds-hub-tbl { width: 100%; border-collapse: collapse; font-size: 0.76rem; }
.ds-hub-tbl thead th {
    font-size: 0.6rem; font-weight: 800; letter-spacing: 0.09em;
    text-transform: uppercase; color: #9aba91;
    padding: 10px 12px; text-align: left;
    border-bottom: 2px solid #e5f0e0; background: #f8faf7; white-space: nowrap;
}
.ds-hub-tbl tbody tr { transition: background 0.12s; }
.ds-hub-tbl tbody tr:nth-child(odd)  { background: #f8faf7; }
.ds-hub-tbl tbody tr:nth-child(even) { background: #fff; }
.ds-hub-tbl tbody tr:hover           { background: #ecf5e9; }
.ds-hub-tbl tbody tr.highlighted     { background: #fffbe6 !important; outline: 2px solid #f59e0b; }
.ds-hub-tbl tbody td {
    padding: 10px 12px; color: #1b2d20; font-weight: 600;
    border-bottom: 1px solid #f0f5ee; vertical-align: middle; white-space: nowrap;
}
.lot-badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; font-size: 0.62rem; font-weight: 800; }
.lot-report { background: #dcfce7; color: #15803d; }
.output-val { font-weight: 800; color: #2F7A33; }
.shift-pill {
    display: inline-flex; align-items: center; justify-content: center;
    width: 26px; height: 26px; border-radius: 50%; font-size: 0.66rem; font-weight: 800;
}
.shift-a { background: #dbeafe; color: #1d4ed8; }
.shift-b { background: #fef9c3; color: #a16207; }
.shift-c { background: #fce7f3; color: #be185d; }
.tbl-btn { display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border-radius: 7px; font-size: 0.64rem; font-weight: 700; cursor: pointer; border: none; transition: all 0.18s; text-decoration: none; }
.tbl-btn-del { background: #fff0f0; color: #b74949; border: 1px solid #efcaca; }
.tbl-btn-del:hover { background: #b74949; color: #fff; border-color: transparent; }
.ds-hub-tbl tfoot td {
    padding: 10px 12px; font-size: 0.72rem; font-weight: 900;
    border-top: 2px solid #d8ecd4; background: #f0f8ed; color: #2F7A33;
}
.ds-tbl-empty { text-align: center; color: #9aba91; font-size: 0.76rem; padding: 40px 0; }

/* ════════════════════════════════════════════════
   PRINT — JS physically moves #register-view onto
   <body> and hides everything else via JS.
   CSS here only handles colours, borders & layout.
   NO display:none rules — JS owns the hiding.
   ════════════════════════════════════════════════ */
@media print {

    body, html { background: #fff !important; margin: 0 !important; padding: 0 !important; }

    /* Force all colours through to print/PDF */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    /* Ensure register wrapper and sheets are visible & block */
    #ds-print-wrap  { display: block !important; padding: 0 !important; margin: 0 !important; }
    #register-view  { display: block !important; }
    .register-sheet { display: block !important; border: 2px solid #1a4fcb !important; break-inside: avoid; margin-bottom: 18px; page-break-inside: avoid; }

    /* Layout display values for grid/flex elements */
    .reg-header      { display: grid !important; border-bottom: 2px solid #1a4fcb !important; }
    .reg-header-left { display: flex !important; border-right: 2px solid #1a4fcb !important; flex-direction: column; align-items: center; justify-content: center; }
    .reg-header-right{ display: flex !important; flex-direction: column; }
    .reg-header-divider { display: block !important; border-top: 1.5px solid #1a4fcb !important; width: 100%; }
    .reg-meta-row    { display: flex !important; border-bottom: 1px solid #1a4fcb !important; }
    .reg-col-headers { display: grid !important; background: #dbeeff !important; border-bottom: 2px solid #1a4fcb !important; }
    .reg-col-hdr     { display: block !important; border-right: 1px solid #1a4fcb !important; color: #0a1a6e !important; }
    .reg-data-row    { display: grid !important; border-bottom: 1px solid #a3c4f5 !important; }
    .reg-data-row:nth-child(even) { background: #f4f8ff !important; }
    .reg-cell        { display: flex !important; border-right: 1px solid #a3c4f5 !important; }
    .reg-total-row   { display: grid !important; background: #dbeeff !important; border-top: 2px solid #1a4fcb !important; }
    .reg-total-cell  { display: flex !important; border-right: 1px solid #1a4fcb !important; color: #0a1a6e !important; }
    .reg-grade-pill  { display: inline-block !important; background: #dbeeff !important; color: #0a1a6e !important; border: 1px solid #a3c4f5 !important; }
    .reg-company-name  { color: #0a1a6e !important; }
    .reg-report-title  { color: #1a4fcb !important; }
    .reg-meta-label    { color: #0a1a6e !important; }
    .reg-meta-val      { color: #1a4fcb !important; border-bottom: 1px solid #1a4fcb !important; }
}
</style>

@php
    $MIN_ROWS = 8;

    // Fallbacks in case blade is rendered outside register() method
    $kilns  = $kilns  ?? ['Kiln I', 'Kiln II'];
    $grades = $grades ?? ['8x10', '6x11', '10x20', '4x8', '12x40', 'Ex-Kiln'];

    $grouped = $reportRows->groupBy(function ($row) {
        return $row['date'] . '|' . $row['kiln_id'] . '|' . $row['shift'] . '|' . ($row['lot_no'] ?? '-');
    })->sortKeysDesc();

    $totalRecords = $reportRows->count();
    $totalInput   = $reportRows->sum('input');
    $totalOutput  = $reportRows->sum('output');
    $totalStone   = $reportRows->sum('stones');
    $totalDust    = $reportRows->sum('dust');
@endphp

<div class="kl-page">

    {{-- ══════════ PAGE HEADER ══════════ --}}
    <div class="ds-view-header">
        <a class="ds-back-btn" href="{{ route('destone.index') }}">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        <div class="ds-view-header-title">
            <h2><i class="fa-solid fa-book-open" style="color:#2F7A33;margin-right:8px;"></i>Destone Register</h2>
            <p>Complete record of all shift reports — Destone &amp; Grade Stage</p>
        </div>
        <button class="ds-print-btn" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Print
        </button>
        <div class="ds-stage-badge"><i class="fa-solid fa-layer-group"></i> Stage 3 of 6</div>
    </div>


    {{-- ══════════════════════════════════════════
         REGISTER VIEW — physical book style
    ══════════════════════════════════════════ --}}
    <div id="register-view" class="register-section">

        @if($reportRows->isEmpty())
            <div style="text-align:center;padding:48px 0;color:#9aba91;font-size:0.82rem;">
                <i class="fa-solid fa-inbox" style="font-size:2rem;display:block;margin-bottom:12px;opacity:0.4;"></i>
                No records found. Add entries via the Destone form.
            </div>
        @else
            @foreach($grouped as $key => $rows)
                @php
                    [$date, $kiln, $shift, $lotNo] = explode('|', $key);
                    $displayDate  = \Carbon\Carbon::parse($date)->format('d/m/y');
                    $grpInput     = $rows->sum('input');
                    $grpOutput    = $rows->sum('output');
                    $grpStone     = $rows->sum('stones');
                    $grpSand      = $rows->sum('sand');
                    $grpDust      = $rows->sum('dust');
                    $padRows      = max(0, $MIN_ROWS - $rows->count());
                @endphp

                <div class="register-sheet">

                    <div class="reg-header">
                        <div class="reg-header-left">
                            <div class="reg-company-name">Austro Carbon Private Limited</div>
                            <hr class="reg-header-divider">
                            <div class="reg-report-title">Destone Report &mdash; {{ $kiln }}</div>
                        </div>
                        <div class="reg-header-right">
                            <div class="reg-meta-row">
                                <span class="reg-meta-label">Date</span>
                                <span class="reg-meta-val">{{ $displayDate }}</span>
                            </div>
                            <div class="reg-meta-row">
                                <span class="reg-meta-label">Shift</span>
                                <span class="reg-meta-val">{{ $shift }}</span>
                            </div>
                            <div class="reg-meta-row">
                                <span class="reg-meta-label">Lot</span>
                                <span class="reg-meta-val">{{ $lotNo }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="reg-col-headers">
                        <div class="reg-col-hdr">Grade</div>
                        <div class="reg-col-hdr">Lot No</div>
                        <div class="reg-col-hdr">Bag No</div>
                        <div class="reg-col-hdr">Weight</div>
                        <div class="reg-col-hdr">Input</div>
                        <div class="reg-col-hdr">Output</div>
                        <div class="reg-col-hdr">Stone</div>
                        <div class="reg-col-hdr">Sand</div>
                        <div class="reg-col-hdr">Dust</div>
                    </div>

                    @foreach($rows as $row)
                    <div class="reg-data-row">
                        <div class="reg-cell"><span class="reg-grade-pill">{{ $row['grade'] }}</span></div>
                        <div class="reg-cell">{{ $row['lot_no'] ?? '-' }}</div>
                        <div class="reg-cell">{{ $row['bag_no'] }}</div>
                        <div class="reg-cell">{{ $row['weight'] }}</div>
                        <div class="reg-cell">{{ $row['input'] }}</div>
                        <div class="reg-cell" style="color:#1a4fcb;font-weight:800;">
                            {{ isset($row['output']) && $row['output'] !== null ? $row['output'] : '-' }}
                        </div>
                        <div class="reg-cell">{{ $row['stones'] }}</div>
                        <div class="reg-cell">{{ $row['sand'] }}</div>
                        <div class="reg-cell">{{ $row['dust'] ?? 0 }}</div>
                    </div>
                    @endforeach

                    @for($p = 0; $p < $padRows; $p++)
                    <div class="reg-data-row reg-empty-row">
                        <div class="reg-cell">&mdash;</div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                        <div class="reg-cell"></div>
                    </div>
                    @endfor

                    <div class="reg-total-row">
                        <div class="reg-total-cell" style="grid-column:1/4;justify-content:flex-start;padding-left:10px;">
                            <i class="fa-solid fa-sigma" style="margin-right:6px;font-size:0.65rem;"></i> Total
                        </div>
                        <div class="reg-total-cell"></div>
                        <div class="reg-total-cell">{{ number_format($grpInput,  1) }}</div>
                        <div class="reg-total-cell">{{ number_format($grpOutput, 1) }}</div>
                        <div class="reg-total-cell">{{ number_format($grpStone,  1) }}</div>
                        <div class="reg-total-cell">{{ number_format($grpSand,   1) }}</div>
                        <div class="reg-total-cell">{{ number_format($grpDust,   1) }}</div>
                    </div>

                </div>{{-- end register-sheet --}}
            @endforeach
        @endif

    </div>{{-- end register-view --}}

    {{-- ══════════════════════════════════════════
         TABLE VIEW — standard data table
    ══════════════════════════════════════════ --}}
    <div id="table-view" style="display:none;">
        <div class="ds-view-panel">
            <div class="ds-view-panel-head">
                <div class="ds-view-panel-title">
                    <div class="ds-hub-stripe"></div>
                    <i class="fa-solid fa-table-list" style="color:#2F7A33;"></i>
                    Full Destone Shift Register
                </div>
                <span class="ds-row-count">{{ $reportRows->count() }} {{ Str::plural('record', $reportRows->count()) }}</span>
            </div>

            <div class="kl-table-wrap">
                <table class="kl-table" id="destoneViewTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Kiln</th>
                            <th>Shift</th>
                            <th>Grade</th>
                            <th>Lot No</th>
                            <th>Bag No</th>
                            <th>Weight</th>
                            <th>Input</th>
                            <th>Output</th>
                            <th>Stone</th>
                            <th>Sand</th>
                            <th>Dust</th>
                            <th>Remarks</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportRows as $i => $row)
                            <tr id="row-{{ $row['id'] }}"
                                class="{{ (request('focus_id') == $row['id']) ? 'highlighted' : '' }}">
                                <td style="color:#9aba91;font-size:0.65rem;">{{ $i + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                                <td>{{ $row['kiln_id'] }}</td>
                                <td>
                                    <span class="shift-pill shift-{{ strtolower($row['shift']) }}">
                                        {{ $row['shift'] }}
                                    </span>
                                </td>
                                <td><span class="lot-badge lot-report">{{ $row['grade'] }}</span></td>
                                <td>{{ $row['lot_no'] ?? '-' }}</td>
                                <td>{{ $row['bag_no'] }}</td>
                                <td>{{ $row['weight'] }}</td>
                                <td>{{ $row['input'] }}</td>
                                <td class="output-val">
                                    {{ isset($row['output']) && $row['output'] !== null ? $row['output'] : '-' }}
                                </td>
                                <td>{{ $row['stones'] }}</td>
                                <td>{{ $row['sand'] }}</td>
                                <td>{{ $row['dust'] ?? 0 }}</td>
                                <td style="color:#7a9480;">{{ $row['remarks'] ?? '-' }}</td>
                                <td>
                                    <form method="POST"
                                          action="{{ route('destone.report.destroy', $row['id']) }}"
                                          onsubmit="return confirm('Delete this entry?');">
                                        @csrf @method('DELETE')
                                        <button class="tbl-btn tbl-btn-del" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    @if($reportRows->count())
                    <tfoot>
                        <tr>
                            <td colspan="8" style="color:#7a9480;">Totals</td>
                            <td>{{ number_format($reportRows->sum('input'),  1) }}</td>
                            <td>{{ number_format($reportRows->sum('output'), 1) }}</td>
                            <td>{{ number_format($reportRows->sum('stones'), 1) }}</td>
                            <td>{{ number_format($reportRows->sum('sand'),   1) }}</td>
                            <td>{{ number_format($reportRows->sum('dust'),   1) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>{{-- end table-view --}}

</div>{{-- end ds-page --}}
@endsection

@section('scripts')
<script>
    function showView(view) {
        document.getElementById('register-view').style.display = (view === 'register') ? 'block' : 'none';
        document.getElementById('table-view').style.display    = (view === 'table')    ? 'block' : 'none';
        document.querySelectorAll('.ds-toggle-btn').forEach(function (btn, i) {
            btn.classList.toggle('active',
                (view === 'register' && i === 0) || (view === 'table' && i === 1)
            );
        });
    }

    function dsPrint() {
        const regView        = document.getElementById('register-view');
        const originalParent = regView.parentNode;
        const originalNext   = regView.nextSibling;

        // 1. Clone the page's <style> into <head> so all colours/borders
        //    survive after regView is re-parented to <body>
        const printStyle = document.createElement('style');
        printStyle.id = 'ds-print-clone-styles';
        printStyle.textContent = document.querySelector('style').textContent;
        document.head.appendChild(printStyle);

        // 2. Create a clean full-page wrapper directly on <body>
        const printWrap = document.createElement('div');
        printWrap.id = 'ds-print-wrap';
        printWrap.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:#fff;z-index:99999;overflow:auto;padding:20px;box-sizing:border-box;';
        printWrap.appendChild(regView);
        document.body.appendChild(printWrap);

        // 3. Hide every other direct child of <body>
        const hiddenNodes = [];
        document.body.childNodes.forEach(function (node) {
            if (node !== printWrap && node.nodeType === 1) {
                node.dataset.dsPrintHidden = node.style.display;
                node.style.setProperty('display', 'none', 'important');
                hiddenNodes.push(node);
            }
        });

        // 4. Wait for browser to repaint THEN print
        //    afterprint restores the DOM whether user prints or cancels
        function restore() {
            window.removeEventListener('afterprint', restore);

            // Move register-view back to its original position
            if (originalNext) {
                originalParent.insertBefore(regView, originalNext);
            } else {
                originalParent.appendChild(regView);
            }
            printWrap.remove();
            printStyle.remove();

            // Restore all hidden nodes
            hiddenNodes.forEach(function (node) {
                node.style.display = node.dataset.dsPrintHidden || '';
                delete node.dataset.dsPrintHidden;
            });
        }

        window.addEventListener('afterprint', restore);

        // Double rAF ensures browser has painted before print dialog opens
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                window.print();
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const focusId = "{{ request('focus_id') }}";
        if (focusId) {
            const row = document.getElementById('row-' + focusId);
            if (row) {
                showView('table');
                setTimeout(() => row.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
            }
        }

        $('#destoneViewTable').DataTable({
            responsive: false,
            paging: true,
            autoWidth: false,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>'
        });
    });
</script>
@endsection
