@extends('layout.app')

@section('title', 'Destone & Grade')

@section('content')
<style>
/* ═══════════════════════════ DESTONE INDEX ═══════════════════════════ */
.ds-hub-hero {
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
.ds-hub-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
    pointer-events: none;
}
.ds-hub-hero-copy h2 {
    font-size: 1.3rem; font-weight: 900; color: #fff;
    line-height: 1.2; margin: 0 0 6px;
}
.ds-hub-hero-copy p {
    font-size: 0.78rem; color: rgba(255,255,255,0.82); margin: 0;
}
.ds-hub-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.22);
    border-radius: 999px; padding: 8px 16px;
    font-size: 0.74rem; font-weight: 700; color: #fff;
    white-space: nowrap; backdrop-filter: blur(4px);
}

/* METRICS */
.ds-hub-metrics {
    display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
    margin-bottom: 20px;
}
.ds-hub-metric {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 13px;
    padding: 15px 18px;
    display: flex; align-items: center; gap: 14px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ds-hub-metric:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(47,97,48,0.1); }
.ds-hub-metric-icon {
    width: 42px; height: 42px; border-radius: 12px;
    background: var(--green);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: #fff; flex-shrink: 0;
}
.ds-hub-metric-label { font-size: 0.6rem; font-weight: 800; color: #7a9480; text-transform: uppercase; letter-spacing: 0.09em; margin-bottom: 3px; }
.ds-hub-metric-value { font-size: 1.3rem; font-weight: 900; color: #0f2018; }

/* TABS */
.ds-source-tabs {
    display: flex; gap: 0;
    background: #fff; border: 1px solid #d8ecd4; border-radius: 14px;
    padding: 6px; margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(47,97,48,0.05);
}
.ds-source-tab {
    flex: 1; padding: 14px 16px; border-radius: 10px;
    text-align: center; cursor: pointer;
    border: 1.5px solid transparent; background: transparent;
    transition: all 0.22s; text-decoration: none; display: block;
}
.ds-source-tab:hover { background: #f0f8ed; border-color: #c8e6c0; }
.ds-source-tab.active {
    background: var(--green);
    border-color: transparent; box-shadow: 0 4px 14px rgba(47,97,48,0.28);
}
.ds-source-tab .tab-name {
    display: block; font-size: 0.88rem; font-weight: 800; color: #0f2018;
    transition: color 0.2s;
}
.ds-source-tab.active .tab-name { color: #fff; }
.ds-source-tab .tab-desc {
    display: block; font-size: 0.64rem; color: #7a9480; margin-top: 3px;
    transition: color 0.2s;
}
.ds-source-tab.active .tab-desc { color: rgba(255,255,255,0.7); }

/* TABLE PANEL */
.ds-hub-panel { background: #fff; border: 1px solid #d8ecd4; border-radius: 14px; padding: 20px 22px; }
.ds-hub-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
.ds-hub-panel-title { font-size: 0.88rem; font-weight: 800; color: #0f2018; display: flex; align-items: center; gap: 8px; }
.ds-hub-stripe { width: 3px; height: 18px; border-radius: 4px; background: var(--green); }

.ds-hub-add-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--green);
    color: #fff; border: none; border-radius: 10px;
    font-size: 0.8rem; font-weight: 700; padding: 11px 20px;
    cursor: pointer; transition: opacity 0.2s, transform 0.15s; text-decoration: none;
}
.ds-hub-add-btn:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }

.ds-btn-secondary {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: #2f6130;
    border: 1.5px solid #a3d9a5; border-radius: 10px;
    font-size: 0.78rem; font-weight: 700; padding: 9px 16px;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ds-btn-secondary:hover { background: #f0f8ed; color: #2f6130; }

.ds-hub-tbl-wrap { overflow-x: auto; border-radius: 10px; border: 1px solid #e5f0e0; }
.ds-hub-tbl { width: 100%; border-collapse: collapse; font-size: 0.76rem; }
.ds-hub-tbl thead th {
    font-size: 0.6rem; font-weight: 800; letter-spacing: 0.09em;
    text-transform: uppercase; color: #9aba91;
    padding: 10px 12px; text-align: left;
    border-bottom: 2px solid #e5f0e0; background: #f8faf7;
}
.ds-hub-tbl tbody tr:nth-child(odd) { background: #f8faf7; }
.ds-hub-tbl tbody tr:nth-child(even) { background: #fff; }
.ds-hub-tbl tbody tr:hover { background: #ecf5e9; transition: background 0.15s; }
.ds-hub-tbl tbody td {
    padding: 10px 12px; color: #1b2d20; font-weight: 600;
    border-bottom: 1px solid #f0f5ee; vertical-align: middle;
}

/* BADGES & BUTTONS */
.lot-badge {
    display: inline-flex; align-items: center;
    padding: 3px 10px; border-radius: 999px;
    font-size: 0.62rem; font-weight: 800;
}
.lot-report { background: #dcfce7; color: #15803d; }
.tbl-btn {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 10px; border-radius: 7px;
    font-size: 0.64rem; font-weight: 700;
    cursor: pointer; border: none;
    transition: all 0.18s; text-decoration: none;
}
.tbl-btn-view { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
.tbl-btn-del  { background: #fff0f0; color: #b74949; border: 1px solid #efcaca; }
.tbl-btn-view:hover { background: #0369a1; color: #fff; border-color: transparent; }
.tbl-btn-del:hover  { background: #b74949; color: #fff; border-color: transparent; }
.ds-tbl-empty {
    text-align: center; color: #9aba91;
    font-size: 0.76rem; padding: 40px 0;
}

/* OUTPUT VALUE */
.output-val { font-weight: 800; color: #2f6130; }

@media (max-width: 768px) {
    .ds-hub-panel-head {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }
    .ds-hub-panel-head > div {
        flex-direction: column;
        width: 100%;
        align-items: stretch;
    }
    .ds-hub-panel-head .ds-hub-add-btn,
    .ds-hub-panel-head .ds-btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="kl-page">

    {{-- FLASH --}}

    <!-- {{-- HERO --}}
    <div class="ds-hub-hero">
        <div class="ds-hub-hero-copy">
            <h2><i class="fa-solid fa-filter-circle-dollar" style="margin-right:10px;opacity:0.85;"></i>Destone & Grade</h2>
            <p>Stage 3 of 6 — Process carbonised material, remove impurities, and categorize into specific grades.</p>
        </div>
        <div class="ds-hub-badge"><i class="fa-solid fa-layer-group"></i> Stage 3 of 6</div>
    </div>

    {{-- METRICS --}}
    <div class="ds-hub-metrics">
        <div class="ds-hub-metric">
            <div class="ds-hub-metric-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>
                <div class="ds-hub-metric-label">Report Rows</div>
                <div class="ds-hub-metric-value">{{ $totals['report_count'] }}</div>
            </div>
        </div>
        <div class="ds-hub-metric">
            <div class="ds-hub-metric-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div>
                <div class="ds-hub-metric-label">Receipt Rows</div>
                <div class="ds-hub-metric-value">{{ $totals['receipt_count'] }}</div>
            </div>
        </div>
        <div class="ds-hub-metric">
            <div class="ds-hub-metric-icon"><i class="fa-solid fa-arrow-right-to-bracket"></i></div>
            <div>
                <div class="ds-hub-metric-label">Total Input</div>
                <div class="ds-hub-metric-value">
                    {{ number_format($totals['total_input'], 1) }}
                    <span style="font-size:0.6rem;color:#7a9480;">kg</span>
                </div>
            </div>
        </div>
        <div class="ds-hub-metric">
            <div class="ds-hub-metric-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
            <div>
                <div class="ds-hub-metric-label">Total Output</div>
                <div class="ds-hub-metric-value">
                    {{ number_format($totals['total_output'], 1) }}
                    <span style="font-size:0.6rem;color:#7a9480;">kg</span>
                </div>
            </div>
        </div>
    </div> -->

   

    {{-- TABLE PANEL --}}
    <div class="ds-hub-panel">
        <div class="ds-hub-panel-head">
            <div class="ds-hub-panel-title">
                <div class="ds-hub-stripe"></div>
                <i class="fa-solid fa-clipboard-list" style="color:#2f6130;"></i>
                Shift Report Registry
            </div>
            <div style="display:flex;gap:10px;align-items:center;">
                <a class="ds-btn-secondary" href="{{ route('destone.view', ['tab' => 'report']) }}">
                    <i class="fa-solid fa-eye"></i> View Register
                </a>
                <a class="ds-hub-add-btn" href="{{ route('destone.report.create') }}">
                    <i class="fa-solid fa-plus"></i> Add Report
                </a>
            </div>
        </div>

        <div class="ds-hub-tbl-wrap">
            <table class="ds-hub-tbl display nowrap" style="width:100%;" id="destoneIndexTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Grade</th>
                        <th>Lot No</th>
                        <th>Bag No</th>
                        <th>Weight</th>
                        <th>Input</th>
                        <th>Output</th>
                        <th>Stone</th>
                        <th>Sand</th>
                        <th>Dust</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportRows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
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
                            <td>
                                <div style="display:flex;gap:5px;">
                               
                                    
                                    <form method="POST"
                                          action="{{ route('destone.report.destroy', $row['id']) }}"
                                          onsubmit="return confirm('Delete this report row?');">
                                        @csrf @method('DELETE')
                                        <button class="tbl-btn tbl-btn-del" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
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
    $(document).ready(function() {
        $('#destoneIndexTable').DataTable({
            responsive: true,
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

