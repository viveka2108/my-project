@extends('layout.app')

@section('title', 'Lab Test')

@section('content')
<style>
    /* ═══════════════════════════ QC HUB ═══════════════════════════ */
    .qc-hub-hero {
        background: var(--green);
        border-radius: 16px;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .qc-hub-hero::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        pointer-events: none;
    }

    .qc-hub-hero-copy h2 {
        font-size: 1.3rem;
        font-weight: 900;
        color: #fff;
        line-height: 1.2;
        margin: 0 0 6px;
    }

    .qc-hub-hero-copy p {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.85);
        margin: 0;
    }

    .qc-hub-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 0.74rem;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        backdrop-filter: blur(4px);
    }

    .qc-top-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin: -6px 0 14px;
    }

    /* METRICS */
    .qc-hub-metrics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .qc-hub-metric {
        background: #fff;
        border: 1px solid #c5dcc0;
        border-radius: 13px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .qc-hub-metric:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(47, 122, 51, .12);
    }

    .qc-hub-metric-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        flex-shrink: 0;
    }

    .qc-hub-metric-label {
        font-size: 0.6rem;
        font-weight: 800;
        color: #2F7A33;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        margin-bottom: 3px;
    }

    .qc-hub-metric-value {
        font-size: 1.3rem;
        font-weight: 900;
        color: #1a2e1b;
    }

    /* TABS */
    .qc-source-tabs {
        display: flex;
        gap: 0;
        background: #fff;
        border: 1px solid #c5dcc0;
        border-radius: 14px;
        padding: 6px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(47, 122, 51, .06);
    }

    .qc-source-tab {
        flex: 1;
        padding: 14px 16px;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        border: 1.5px solid transparent;
        background: transparent;
        transition: all 0.22s;
        text-decoration: none;
        display: block;
    }

    .qc-source-tab:hover {
        background: #f2f8f2;
        border-color: #8AAB80;
    }

    .qc-source-tab.active {
        background: var(--green);
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(47, 122, 51, .28);
    }

    .qc-source-tab .tab-name {
        display: block;
        font-size: 0.88rem;
        font-weight: 800;
        color: #1a2e1b;
        transition: color 0.2s;
    }

    .qc-source-tab.active .tab-name {
        color: #fff;
    }

    .qc-source-tab .tab-desc {
        display: block;
        font-size: 0.64rem;
        color: #2F7A33;
        margin-top: 3px;
        transition: color 0.2s;
    }

    .qc-source-tab.active .tab-desc {
        color: rgba(255, 255, 255, 0.75);
    }

    .qc-section {
        display: none;
    }

    .qc-section.active {
        display: block;
    }

    /* TABLE PANEL */
    .qc-hub-panel {
        background: #fff;
        border: 1px solid #c5dcc0;
        border-radius: 14px;
        padding: 20px 22px;
    }

    .qc-hub-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .qc-hub-panel-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: #1a2e1b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .qc-hub-stripe {
        width: 3px;
        height: 18px;
        border-radius: 4px;
        background: var(--green);
    }

    .qc-hub-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 11px 20px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
        text-decoration: none;
    }

    .qc-hub-add-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    /* secondary btn used inline */
    .qc-btn {
        text-decoration: none;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .qc-btn.secondary {
        background: #edf6e8;
        color: #2F7A33;
        border: 1px solid #8AAB80;
    }

    .qc-btn.secondary:hover {
        background: #d6eccc;
    }

    .qc-hub-tbl-wrap {
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid #d4e8cf;
    }

    .qc-hub-tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
    }

    .qc-hub-tbl thead th {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #2F7A33;
        padding: 8px 10px;
        text-align: left;
        border-bottom: 2px solid #d4e8cf;
        background: #f4f9f2;
    }

    .qc-hub-tbl tbody tr:nth-child(odd) {
        background: #fafcf9;
    }

    .qc-hub-tbl tbody tr:nth-child(even) {
        background: #fff;
    }

    .qc-hub-tbl tbody tr:hover {
        background: #f0f7ee;
        transition: background 0.15s;
    }

    .qc-hub-tbl tbody td {
        padding: 9px 10px;
        color: #1a2e1b;
        font-weight: 600;
        border-bottom: 1px solid #edf4eb;
        vertical-align: middle;
    }

    .qc-form-panel {
        display: none;
        margin-bottom: 16px;
        border: 1px solid #c5dcc0;
        border-radius: 14px;
        background: #f8fcf6;
        padding: 16px;
    }

    .qc-form-panel.open {
        display: block;
    }

    .qc-inline-form {
        display: none;
    }

    .qc-inline-form.open {
        display: block;
    }

    .qc-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .qc-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .qc-field label {
        font-size: 0.65rem;
        font-weight: 800;
        color: #2F7A33;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .qc-field input,
    .qc-field select {
        width: 100%;
        border: 1px solid #c5dcc0;
        border-radius: 10px;
        background: #fff;
        padding: 10px 12px;
        font: inherit;
        color: #1a2e1b;
    }

    .qc-field input:focus,
    .qc-field select:focus {
        outline: none;
        border-color: #2F7A33;
        box-shadow: 0 0 0 3px rgba(47, 122, 51, 0.14);
    }

    /* TABLE BADGES & BUTTONS */
    .qc-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.62rem;
        font-weight: 800;
    }

    .qc-lot-text {
        display: inline-block;
        color: #2F7A33;
        font-size: 0.72rem;
        font-weight: 900;
        letter-spacing: 0.01em;
    }

    .qc-approved {
        background: #dcfce7;
        color: #15803d;
    }

    .qc-hold {
        background: #fef9c3;
        color: #856404;
    }

    .qc-rejected {
        background: #fee2e2;
        color: #c0392b;
    }

    .tbl-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 0.64rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        transition: all 0.18s;
        text-decoration: none;
    }

    .tbl-btn-view {
        background: #eaf3e5;
        color: #2F7A33;
        border: 1px solid #8AAB80;
    }

    .tbl-btn-del {
        background: #fff0f0;
        color: #b74949;
        border: 1px solid #efcaca;
    }

    .tbl-btn-view:hover {
        background: #2F7A33;
        color: #fff;
        border-color: transparent;
    }

    .tbl-btn-del:hover {
        background: #b74949;
        color: #fff;
        border-color: transparent;
    }

    .qc-tbl-empty {
        text-align: center;
        color: #2F7A33;
        font-size: 0.76rem;
        padding: 30px 0;
    }

    @media (max-width: 900px) {
        .qc-hub-metrics {
            grid-template-columns: repeat(2, 1fr);
        }
        .qc-source-tabs {
            flex-direction: column;
        }
    }

    @media (max-width: 768px) {
        .qc-hub-panel-head {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
        }
        .qc-hub-panel-head > div {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }
        .qc-hub-panel-head .qc-hub-add-btn,
        .qc-hub-panel-head .qc-btn {
            width: 100%;
            justify-content: center;
        }
        .qc-top-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .qc-top-actions .qc-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 600px) {
        .qc-hub-metrics {
            grid-template-columns: 1fr;
        }

        .qc-hub-hero {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
</style>

@php
$tabs = [
'lab-register' => 'Lab Register',
'kiln-lab' => 'Lab Test',
'coa' => 'Certificate Of Analysis',
'lotwise-certificate' => 'Lotwise Lab Test',
];
@endphp

<div class="kl-page" style="padding:22px; width:100%; margin:0 auto;">
    {{-- FLASH --}}

    <!-- {{-- HERO --}}
<div class="qc-hub-hero">
    <div class="qc-hub-hero-copy">
        <h2><i class="fa-solid fa-flask-vial" style="margin-right:10px;opacity:0.85;"></i>Lab Test & Quality</h2>
        <p>Stage 5 of 6 — Process chemist samples, generate CoA certificates, and approve dispatched lots.</p>
    </div>
    <div class="qc-hub-badge"><i class="fa-solid fa-layer-group"></i> Stage 5 of 6</div>
</div> -->

    <div class="qc-top-actions">
        <a class="qc-btn secondary" href="{{ route('qc.print') }}"><i class="fa-solid fa-print"></i> Print Certificates</a>
    </div>

    <!-- {{-- METRICS --}}
<div class="qc-hub-metrics">
    <div class="qc-hub-metric">
        <div class="qc-hub-metric-icon"><i class="fa-solid fa-flask"></i></div>
        <div>
            <div class="qc-hub-metric-label">Lab Rows</div>
            <div class="qc-hub-metric-value">{{ $totals['lab_rows'] }}</div>
        </div>
    </div>
    <div class="qc-hub-metric">
        <div class="qc-hub-metric-icon"><i class="fa-solid fa-certificate"></i></div>
        <div>
            <div class="qc-hub-metric-label">COA Rows</div>
            <div class="qc-hub-metric-value">{{ $totals['coa_rows'] }}</div>
        </div>
    </div>
    <div class="qc-hub-metric">
        <div class="qc-hub-metric-icon"><i class="fa-solid fa-droplet"></i></div>
        <div>
            <div class="qc-hub-metric-label">Avg Moisture</div>
            <div class="qc-hub-metric-value">{{ number_format($totals['avg_moisture'], 1) }} <span style="font-size:0.6rem;color:#2F7A33;">%</span></div>
        </div>
    </div>
    <div class="qc-hub-metric">
        <div class="qc-hub-metric-icon"><i class="fa-solid fa-weight-scale"></i></div>
        <div>
            <div class="qc-hub-metric-label">Avg AD / CTC</div>
            <div class="qc-hub-metric-value">{{ number_format($totals['avg_ad'], 1) }} / {{ number_format($totals['avg_ctc'], 1) }}</div>
        </div>
    </div>
</div>  -->

    {{-- SOURCE TABS --}}
    <div class="qc-source-tabs">
        <a href="{{ route('qc.index', ['tab' => 'raw-materials']) }}" class="qc-source-tab {{ $activeTab === 'raw-materials' ? 'active' : '' }}">
            <span class="tab-name"><i class="fa-solid fa-vial" style="margin-right:5px;"></i>Raw Materials Testing</span>
            <span class="tab-desc">Incoming material analysis</span>
        </a>
        <a href="{{ route('qc.index', ['tab' => 'lab-register']) }}" class="qc-source-tab {{ $activeTab === 'lab-register' ? 'active' : '' }}">
            <span class="tab-name"><i class="fa-solid fa-flask" style="margin-right:5px;"></i>Lab Register</span>
            <span class="tab-desc">Chemist daily sampling</span>
        </a>
        <a href="{{ route('qc.index', ['tab' => 'kiln-lab']) }}" class="qc-source-tab {{ $activeTab === 'kiln-lab' ? 'active' : '' }}">
            <span class="tab-name"><i class="fa-solid fa-flask" style="margin-right:5px;"></i>Lab Test</span>
            <span class="tab-desc">Kiln lab MBD and CTC</span>
        </a>
        <a href="{{ route('qc.index', ['tab' => 'coa']) }}" class="qc-source-tab {{ $activeTab === 'coa' ? 'active' : '' }}">
            <span class="tab-name"><i class="fa-solid fa-certificate" style="margin-right:5px;"></i>COA Certificates</span>
            <span class="tab-desc">Final analysis and approval</span>
        </a>
        <a href="{{ route('qc.index', ['tab' => 'lotwise-certificate']) }}" class="qc-source-tab {{ $activeTab === 'lotwise-certificate' ? 'active' : '' }}">
            <span class="tab-name"><i class="fa-solid fa-file-invoice" style="margin-right:5px;"></i>Lotwise Lab Test</span>
            <span class="tab-desc">Summary certificate</span>
        </a>
    </div>

    {{-- TABLE PANEL --}}
    <div class="qc-hub-panel">
        <div class="qc-section {{ $activeTab === 'raw-materials' ? 'active' : '' }}">
            <div class="qc-hub-panel-head">
                <div class="qc-hub-panel-title">
                    <div class="qc-hub-stripe"></div>
                    <i class="fa-solid fa-vial" style="color:#2F7A33;"></i> Raw Materials Testing
                </div>
                <div style="display:flex;gap:10px;">
                    <a class="qc-hub-add-btn" href="{{ route('qc.raw-material-test.create') }}"><i class="fa-solid fa-plus"></i> Add Test</a>
                </div>
            </div>
            <div class="qc-hub-tbl-wrap">
                <table class="qc-hub-tbl" id="qcRawMaterialTable">
                    <thead>
                        <tr>
                            <th>Report Date</th>
                            <th>Lot No</th>
                            <th>Material Type</th>
                            <th>Vehicle No</th>
                            <th>Weight</th>
                            <th>Moisture %</th>
                            <th>Dust %</th>
                            <th>Volatile %</th>
                            <th>Stone %</th>
                            <th>Fixed Carbon</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rawMaterialTestRows ?? [] as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['report_date'])->format('d M Y') }}</td>
                            <td style="white-space: nowrap;"><span class="qc-lot-text">{{ $row['lot_no'] }}</span></td>
                            <td>{{ ucfirst($row['material_type']) }}</td>
                            <td>{{ $row['vehicle_no'] ?? '-' }}</td>
                            <td>{{ $row['weight'] ?? '-' }}</td>
                            <td>
                                @if(isset($row['moistures']) && $row['moistures']->count() > 0)
                                    {{ number_format($row['moistures']->avg('moisture_content_percent'), 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $row['dust_percent'] ?? '-' }}</td>
                            <td>{{ $row['volatile_percent'] ?? '-' }}</td>
                            <td>{{ $row['stone_percent'] ?? '-' }}</td>
                            <td>{{ $row['fixed_carbon'] ?? '-' }}</td>
                            <td>
                                <div style="display:flex;gap:5px;">
                                    <a class="tbl-btn tbl-btn-view" href="{{ route('qc.raw-material-test.report', ['lot_no' => $row['lot_no'], 'focus_id' => $row['id']]) }}" title="View Report"><i class="fa-solid fa-eye"></i></a>
                                    <a class="tbl-btn tbl-btn-edit" href="{{ route('qc.raw-material-test.edit', $row['id']) }}" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" action="{{ route('qc.raw-material-test.destroy', $row['id']) }}" onsubmit="return confirm('Delete this test?');">@csrf @method('DELETE')<button class="tbl-btn tbl-btn-del" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="qc-section {{ $activeTab === 'lab-register' ? 'active' : '' }}">
            <div class="qc-hub-panel-head">
                <div class="qc-hub-panel-title">
                    <div class="qc-hub-stripe"></div>
                    <i class="fa-solid fa-flask" style="color:#2F7A33;"></i> Lab Register
                </div>
                <div style="display:flex;gap:10px;">
                    <a class="qc-btn secondary" href="{{ route('qc.view', ['tab' => 'lab-register']) }}"><i class="fa-solid fa-eye"></i> View Register</a>
                    <a class="qc-hub-add-btn" href="{{ route('qc.lab-register.create') }}"><i class="fa-solid fa-plus"></i> Add Lab Row</a>
                </div>
            </div>
            <div class="qc-hub-tbl-wrap">
                <table class="qc-hub-tbl" id="qcLabRegisterTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Lot</th>
                            <th>Bag No</th>
                            <th>Time</th>
                            <th>Chemist</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($labRows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td style="white-space: nowrap;"><span class="qc-lot-text">{{ $row['lot_no'] }}</span></td>
                            <td>{{ $row['bag_number'] }}</td>
                            <td>{{ $row['sample_time'] ?? '-' }}</td>
                            <td>{{ $row['chemist_name'] ?? $row['tested_by'] ?? '-' }}</td>
                            <td>{{ $row['remarks'] ?? '-' }}</td>
                            <td>
                                @php $st = $row['status'] ?? 'HOLD'; $cls = $st === 'APPROVED' ? 'qc-approved' : ($st === 'REJECTED' ? 'qc-rejected' : 'qc-hold'); @endphp
                                <span class="qc-badge {{ $cls }}">{{ $st }}</span>
                            </td>
                            <td>
                                <div style="display:flex;gap:5px;">
                                    <a class="tbl-btn tbl-btn-view" href="{{ route('qc.view', ['tab' => 'lab-register', 'focus_id' => $row['id']]) }}" title="View"><i class="fa-solid fa-eye"></i></a>
                                    <form method="POST" action="{{ route('qc.lab-register.destroy', $row['id']) }}" onsubmit="return confirm('Delete this lab register row?');">@csrf @method('DELETE')<button class="tbl-btn tbl-btn-del" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="qc-section {{ $activeTab === 'kiln-lab' ? 'active' : '' }}">
            <div class="qc-hub-panel-head">
                <div class="qc-hub-panel-title">
                    <div class="qc-hub-stripe"></div>
                    <i class="fa-solid fa-fire-flame-simple" style="color:#2F7A33;"></i> Lab Test Quality Details
                </div>
                @if($canEnterDischargeQuality)<a href="{{ route('qc.kiln-lab.create') }}" class="qc-hub-add-btn" style="text-decoration:none;"><i class="fa-solid fa-plus"></i> Add Lab Test Data</a>@endif
            </div>

            <div class="qc-hub-tbl-wrap">
                <table class="qc-hub-tbl" id="qcKilnLabTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Lot No</th>
                            <th>Bag No</th>
                            <th>MBD</th>
                            <th>CTC</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($labTestRows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td>{{ $row['shift'] }}</td>
                            <td><span class="qc-lot-text">{{ $row['lot_no'] }}</span></td>
                            <td>{{ $row['bag_no'] }}</td>
                            <td style="font-weight:800;color:#2F7A33;">{{ $row['mbd'] ?? '-' }}</td>
                            <td style="font-weight:800;color:#2F7A33;">{{ $row['ctc'] ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('qc.kiln-lab.destroy', $row['id']) }}" onsubmit="return confirm('Delete this lab test row?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="tbl-btn tbl-btn-del" type="submit"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="qc-section {{ $activeTab === 'coa' ? 'active' : '' }}">
            <div class="qc-hub-panel-head">
                <div class="qc-hub-panel-title">
                    <div class="qc-hub-stripe"></div>
                    <i class="fa-solid fa-certificate" style="color:#2F7A33;"></i> Certificate Of Analysis
                </div>
                <div style="display:flex;gap:10px;">
                    <a class="qc-btn secondary" href="{{ route('qc.view', ['tab' => 'coa']) }}"><i class="fa-solid fa-eye"></i> View Certificate</a>
                    <a class="qc-hub-add-btn" href="{{ route('qc.coa.create') }}"><i class="fa-solid fa-plus"></i> Add COA</a>
                </div>
            </div>
            <div class="qc-hub-tbl-wrap">
                <table class="qc-hub-tbl" id="qcCoaTable">
                    <thead>
                        <tr>
                            <th>Lot No</th>
                            <th>Analysis Date</th>
                            <th>Container</th>
                            <th>Qty MT</th>
                            <th>Mesh</th>
                            <th>+10</th>
                            <th>10x20</th>
                            <th>-20</th>
                            <th>Moisture</th>
                            <th>AD</th>
                            <th>Iodine</th>
                            <th>Ash</th>
                            <th>pH</th>
                            <th>Analysed By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coaRows as $row)
                        <tr>
                            <td style="white-space: nowrap;"><span class="qc-lot-text">{{ $row['lot_no'] }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($row['analysis_date'])->format('d M Y') }}</td>
                            <td>{{ $row['container_number'] }}</td>
                            <td>{{ $row['quantity_mt'] }}</td>
                            <td>{{ $row['mesh_size'] }}</td>
                            <td>{{ $row['result_plus_10'] }}</td>
                            <td>{{ $row['result_10x20'] }}</td>
                            <td>{{ $row['result_minus_20'] }}</td>
                            <td>{{ $row['result_moisture'] }}</td>
                            <td style="font-weight:800;color:#2F7A33;">{{ $row['result_ad'] }}</td>
                            <td>{{ $row['result_iodine'] }}</td>
                            <td>{{ $row['result_ash'] }}</td>
                            <td>{{ $row['result_ph'] }}</td>
                            <td>{{ $row['analysed_by'] }}</td>
                            <td>
                                <div style="display:flex;gap:5px;">
                                    <a class="tbl-btn tbl-btn-view" href="{{ route('qc.view', ['tab' => 'coa', 'focus_id' => $row['id']]) }}" title="View"><i class="fa-solid fa-eye"></i></a>
                                    <a class="tbl-btn tbl-btn-view" href="{{ route('qc.print', ['focus_id' => $row['id']]) }}" title="Print"><i class="fa-solid fa-print"></i></a>
                                    <form method="POST" action="{{ route('qc.coa.destroy', $row['id']) }}" onsubmit="return confirm('Delete this certificate?');">@csrf @method('DELETE')<button class="tbl-btn tbl-btn-del" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="qc-section {{ $activeTab === 'lotwise-certificate' ? 'active' : '' }}">
            <div class="qc-hub-panel-head">
                <div class="qc-hub-panel-title">
                    <div class="qc-hub-stripe"></div>
                    <i class="fa-solid fa-file-lines" style="color:#2F7A33;"></i> Lotwise Lab Test Certificate
                </div>
                <div style="display:flex;gap:10px;">
                    <a class="qc-btn secondary" href="{{ route('qc.view', ['tab' => 'lotwise-certificate']) }}"><i class="fa-solid fa-eye"></i> View Certificate</a>
                    <a class="qc-hub-add-btn" href="{{ route('qc.lotwise-certificate.create') }}"><i class="fa-solid fa-plus"></i> Add Lotwise Test</a>
                </div>
            </div>
            <div class="qc-hub-tbl-wrap">
                <table class="qc-hub-tbl" id="qcLotwiseTable">
                    <thead>
                        <tr>
                            <th>Lot No</th>
                            <th>Analysis Date</th>
                            <th>Container</th>
                            <th>Qty MT</th>
                            <th>+10</th>
                            <th>10x20</th>
                            <th>-20</th>
                            <th>Moisture</th>
                            <th>AD</th>
                            <th>Iodine</th>
                            <th>Ash</th>
                            <th>pH</th>
                            <th>Analysed By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lotwiseRows as $row)
                        <tr>
                            <td style="white-space: nowrap;"><span class="qc-lot-text">{{ $row['lot_no'] }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($row['analysis_date'])->format('d M Y') }}</td>
                            <td>{{ $row['container_number'] }}</td>
                            <td>{{ $row['quantity_mt'] }}</td>
                            <td>{{ $row['result_plus_10'] }}</td>
                            <td>{{ $row['result_10x20'] }}</td>
                            <td>{{ $row['result_minus_20'] }}</td>
                            <td>{{ $row['result_moisture'] }}</td>
                            <td style="font-weight:800;color:#2F7A33;">{{ $row['result_ad'] }}</td>
                            <td>{{ $row['result_iodine'] }}</td>
                            <td>{{ $row['result_ash'] }}</td>
                            <td>{{ $row['result_ph'] }}</td>
                            <td>{{ $row['analysed_by'] }}</td>
                            <td>
                                <div style="display:flex;gap:5px;">
                                    <a class="tbl-btn tbl-btn-view" href="{{ route('qc.view', ['tab' => 'lotwise-certificate', 'focus_id' => $row['id']]) }}" title="View"><i class="fa-solid fa-eye"></i></a>
                                    <form method="POST" action="{{ route('qc.lotwise-certificate.destroy', $row['id']) }}" onsubmit="return confirm('Delete this lotwise certificate?');">@csrf @method('DELETE')<button class="tbl-btn tbl-btn-del" type="submit"><i class="fa-solid fa-trash"></i></button></form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        const availableLotsJson = @json($availableLots ?? []);

        function setSelectValue(select, value) {
            if (!select || !value) return;
            if (!Array.from(select.options).some(option => option.value === value)) {
                select.add(new Option(value, value));
            }
            select.value = value;
        }

        function renderLabTestBags() {
            const lotNo = document.getElementById('labTestLotNo')?.value;
            const tableWrap = document.getElementById('labTestBagTableWrap');
            const tbody = document.getElementById('labTestBagRows');
            const submitBtn = document.getElementById('labTestSubmitBtn');

            if (!tableWrap || !tbody) return;
            tbody.innerHTML = '';

            if (!lotNo) {
                tableWrap.style.display = 'none';
                if (submitBtn) submitBtn.disabled = true;
                return;
            }

            const selectedLot = availableLotsJson.find(l => l.lot_no === lotNo);
            const bags = selectedLot ? (selectedLot.bags || []) : [];

            if (bags.length === 0) {
                tableWrap.style.display = 'none';
                if (submitBtn) submitBtn.disabled = true;
                return;
            }

            // Prefill date and shift
            if (selectedLot) {
                if (selectedLot.date) {
                    const dateInput = document.getElementById('labTestDate');
                    if (dateInput) dateInput.value = selectedLot.date;
                }
                if (selectedLot.shift) {
                    setSelectValue(document.getElementById('labTestShift'), selectedLot.shift);
                }
            }

            bags.forEach((bag, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
            <td>
                <span style="font-weight:700;color:#14532d;">${bag.bag_no}</span>
                <input type="hidden" name="bag_no[]" value="${bag.bag_no}">
            </td>
            <td>
                <input type="number" step="0.001" name="mbd[]" placeholder="MBD"
                       style="border:1px solid #c5dcc0;border-radius:8px;padding:7px 10px;width:140px;color:#1a2e1b;font-weight:700;">
            </td>
            <td>
                <input type="number" step="0.01" name="ctc[]" placeholder="CTC"
                       style="border:1px solid #c5dcc0;border-radius:8px;padding:7px 10px;width:140px;color:#1a2e1b;font-weight:700;">
            </td>
        `;
                tbody.appendChild(tr);
            });

            tableWrap.style.display = 'block';
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = `Submit Lab Tests for ${bags.length} Bags`;
            }
        }

        function toggleQcForm(id) {
            const panel = document.getElementById(id);
            if (!panel) return;
            panel.classList.toggle('open');
        }

        $(document).ready(function() {
            const dtConfig = {
                paging: true,
                autoWidth: false,
                searching: true,
                ordering: true,
                info: true,
                lengthChange: true,
                dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
            };
            $('#qcRawMaterialTable').DataTable(dtConfig);
            $('#qcLabRegisterTable').DataTable(dtConfig);
            $('#qcKilnLabTable').DataTable(dtConfig);
            $('#qcCoaTable').DataTable(dtConfig);
            $('#qcLotwiseTable').DataTable(dtConfig);
        });
    </script>
    @endsection
