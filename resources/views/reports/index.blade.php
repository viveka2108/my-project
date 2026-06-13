@extends('layout.app')

@section('title', 'Reports & Analytics | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Reports & Analytics')

@section('content')
<style>
/* ═══════════════════════════════════════════════════
   REPORTS PAGE – Matching Screenshot
   ═══════════════════════════════════════════════════ */

/* KPI CARDS GRID */
.rpt-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.rpt-kpi-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 20px;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.rpt-kpi-header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 8px;
}
.rpt-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.rpt-icon-box.green { background: #dcfce7; color: #166534; }
.rpt-icon-box.blue { background: #dbeafe; color: #1e40af; }
.rpt-icon-box.orange { background: #ffedd5; color: #c2410c; }
.rpt-icon-box.purple { background: #f3e8ff; color: #6b21a8; }

.rpt-kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #475569;
    margin-bottom: 2px;
}
.rpt-kpi-value {
    font-size: 1.4rem;
    font-weight: 900;
    color: #0f172a;
    line-height: 1.1;
}
.rpt-kpi-hint {
    font-size: 0.68rem;
    color: #64748b;
    font-weight: 500;
    margin-top: 10px;
    max-width: 70%;
}
.rpt-kpi-chart {
    position: absolute;
    bottom: 16px;
    right: 16px;
    width: 60px;
    height: 24px;
}

/* 3 COLUMN SPLIT */
.rpt-split {
    display: grid;
    grid-template-columns: 2.2fr 1fr 1fr;
    gap: 16px;
}
.rpt-panel {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
}

/* Section headers */
.rpt-panel-title {
    font-size: 0.85rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 2px;
}
.rpt-panel-sub {
    font-size: 0.7rem;
    color: #64748b;
    font-weight: 500;
    margin-bottom: 16px;
}

/* REPORTS TABLE */
.rpt-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.76rem;
}
.rpt-table thead th {
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: #fff;
    padding: 10px 14px;
    text-align: left;
    background: #15803d;
    white-space: nowrap;
}
.rpt-table thead th:first-child { border-top-left-radius: 6px; }
.rpt-table thead th:last-child { border-top-right-radius: 6px; }

.rpt-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
}
.rpt-table tbody td {
    padding: 12px 14px;
    color: #334155;
    font-weight: 600;
    vertical-align: middle;
    white-space: nowrap;
}
.rpt-filter-chip {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
    border-radius: 999px;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 3px 10px;
}
.rpt-export-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #15803d;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 6px 12px;
    cursor: pointer;
    transition: opacity 0.2s;
}
.rpt-export-btn:hover { opacity: 0.85; }

/* KPI NOTES LIST */
.rpt-kpi-list { display: flex; flex-direction: column; gap: 10px; }
.rpt-kpi-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 14px;
    border-radius: 8px;
    background: #f8fafc;
    font-size: 0.78rem;
}
.rpt-kpi-item strong {
    font-weight: 700;
    color: #334155;
    display: flex;
    align-items: center;
}
.rpt-kpi-item span {
    font-weight: 800;
    color: #15803d;
}

/* Icon colours for KPI notes */
.ic-grn    { color: #15803d; }
.ic-net    { color: #3b82f6; }
.ic-dest   { color: #8b5cf6; }
.ic-yield  { color: #ea580c; }

/* Donut Chart */
.donut-chart {
    width: 90px; height: 90px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin: 16px auto 24px;
}
.donut-chart::after {
    content: '';
    position: absolute;
    width: 72px; height: 72px;
    background: #fff;
    border-radius: 50%;
}
.donut-chart-text {
    position: relative;
    z-index: 1;
    font-size: 1.1rem;
    font-weight: 900;
    color: #0f172a;
}

.rpt-page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 20px;
    gap: 16px;
}
.rpt-page-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #475569;
    margin: 0;
}
.rpt-kpi-badge {
    background: #15803d;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

@media (max-width: 1200px) {
    .rpt-split { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
    .rpt-kpi-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .rpt-kpi-grid { grid-template-columns: 1fr; }
    .rpt-page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .rpt-page-title {
        font-size: 0.95rem;
    }
}
</style>

<div class="kl-page">

    <!-- HEADER AREA -->
    <div class="rpt-page-header">
        <div>
            <h2 class="rpt-page-title">Management reports for production, quality, inventory and dispatch</h2>
        </div>
        <div class="rpt-kpi-badge">
            <i class="fa-solid fa-chart-line"></i> KPI Ready
        </div>
    </div>

    <!-- KPI METRIC CARDS -->
    <div class="rpt-kpi-grid">
        <!-- Daily Production -->
        <div class="rpt-kpi-card">
            <div class="rpt-kpi-header">
                <div class="rpt-icon-box green"><i class="fa-solid fa-file-lines"></i></div>
                <div>
                    <div class="rpt-kpi-label">Daily Production</div>
                    <div class="rpt-kpi-value">3,240 kg</div>
                </div>
            </div>
            <div class="rpt-kpi-hint">Kiln-wise output and shift summary</div>
            <svg class="rpt-kpi-chart" viewBox="0 0 60 24">
                <path d="M0,20 L12,16 L24,22 L36,12 L48,16 L60,4" fill="none" stroke="#22c55e" stroke-width="2"/>
                <path d="M0,20 L12,16 L24,22 L36,12 L48,16 L60,4 L60,24 L0,24 Z" fill="rgba(34,197,94,0.1)" stroke="none"/>
            </svg>
        </div>

        <!-- Monthly Yield -->
        <div class="rpt-kpi-card">
            <div class="rpt-kpi-header">
                <div class="rpt-icon-box blue"><i class="fa-solid fa-chart-column"></i></div>
                <div>
                    <div class="rpt-kpi-label">Monthly Yield</div>
                    <div class="rpt-kpi-value">49.8%</div>
                </div>
            </div>
            <div class="rpt-kpi-hint">Input vs output recovery</div>
            <svg class="rpt-kpi-chart" viewBox="0 0 60 24">
                <path d="M0,20 L15,18 L25,10 L35,16 L45,6 L60,8" fill="none" stroke="#3b82f6" stroke-width="2"/>
                <path d="M0,20 L15,18 L25,10 L35,16 L45,6 L60,8 L60,24 L0,24 Z" fill="rgba(59,130,246,0.1)" stroke="none"/>
            </svg>
        </div>

        <!-- Pending QC -->
        <div class="rpt-kpi-card">
            <div class="rpt-kpi-header">
                <div class="rpt-icon-box orange"><i class="fa-solid fa-clipboard-list"></i></div>
                <div>
                    <div class="rpt-kpi-label">Pending QC</div>
                    <div class="rpt-kpi-value">1</div>
                </div>
            </div>
            <div class="rpt-kpi-hint">Bags in re-rotation or hold</div>
            <svg class="rpt-kpi-chart" viewBox="0 0 60 24">
                <path d="M0,18 L10,22 L20,12 L30,16 L40,8 L50,14 L60,10" fill="none" stroke="#f97316" stroke-width="2"/>
                <path d="M0,18 L10,22 L20,12 L30,16 L40,8 L50,14 L60,10 L60,24 L0,24 Z" fill="rgba(249,115,22,0.1)" stroke="none"/>
            </svg>
        </div>

        <!-- Dispatch Ready -->
        @php $dispatchMT = $dispatchWeight / 1000; @endphp
        <div class="rpt-kpi-card">
            <div class="rpt-kpi-header">
                <div class="rpt-icon-box purple"><i class="fa-solid fa-truck-fast"></i></div>
                <div>
                    <div class="rpt-kpi-label">Dispatch Ready</div>
                    <div class="rpt-kpi-value">{{ number_format($dispatchMT, 1) }} MT</div>
                </div>
            </div>
            <div class="rpt-kpi-hint">Planned for export containers</div>
            <svg class="rpt-kpi-chart" viewBox="0 0 60 24">
                <path d="M0,20 L10,16 L20,22 L30,14 L40,16 L50,8 L60,10" fill="none" stroke="#a855f7" stroke-width="2"/>
                <path d="M0,20 L10,16 L20,22 L30,14 L40,16 L50,8 L60,10 L60,24 L0,24 Z" fill="rgba(168,85,247,0.1)" stroke="none"/>
            </svg>
        </div>
    </div>

    <!-- BOTTOM SPLIT -->
    <div class="rpt-split">

        <!-- AVAILABLE REPORTS TABLE -->
        <div class="rpt-panel">
            <div class="rpt-panel-title">Available Reports</div>
            <div class="rpt-panel-sub">Each report can be exported or printed on demand</div>
            
            <div style="overflow-x:auto;">
                <table class="rpt-table" id="reportsTable">
                    <thead>
                        <tr>
                            <th>Report Name</th>
                            <th>Filters</th>
                            <th>Purpose</th>
                            <th style="text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $row)
                        <tr>
                            <td><strong>{{ $row['name'] }}</strong></td>
                            <td><span class="rpt-filter-chip">{{ $row['filter'] }}</span></td>
                            <td>{{ $row['purpose'] }}</td>
                            <td style="text-align:right;">
                                <button class="rpt-export-btn">
                                    <i class="fa-solid fa-file-arrow-down"></i> Export
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- KPI NOTES PANEL -->
        <div class="rpt-panel">
            <div class="rpt-panel-title">Current KPI Notes</div>
            <div class="rpt-panel-sub">Sample numbers from active ERP data</div>
            
            <div class="rpt-kpi-list">
                <div class="rpt-kpi-item">
                    <strong><i class="fa-solid fa-truck-ramp-box ic-grn" style="margin-right:10px;"></i>Raw shell this cycle</strong>
                    <span>{{ number_format($totalRaw) }} kg</span>
                </div>
                <div class="rpt-kpi-item">
                    <strong><i class="fa-solid fa-weight-scale ic-net" style="margin-right:10px;"></i>Net production input</strong>
                    <span>{{ number_format($totalNet) }} kg</span>
                </div>
                <div class="rpt-kpi-item">
                    <strong><i class="fa-solid fa-filter-circle-dollar ic-dest" style="margin-right:10px;"></i>Destone output</strong>
                    <span>{{ number_format($totalOutput) }} kg</span>
                </div>
                <div class="rpt-kpi-item">
                    <strong><i class="fa-solid fa-chart-line ic-yield" style="margin-right:10px;"></i>Yield</strong>
                    <span style="color:#ea580c;">{{ number_format($yield, 1) }}%</span>
                </div>
            </div>
        </div>

        <!-- YIELD RATE & DISPATCH PANEL -->
        <div class="rpt-panel">
            <div class="rpt-panel-title">Overall Yield Rate</div>
            
            <!-- Donut Chart -->
            <div class="donut-chart" style="background: conic-gradient(#15803d {{ $yield }}%, #e2e8f0 0);">
                <div class="donut-chart-text">{{ number_format($yield, 1) }}%</div>
            </div>
            
            <div style="font-size:0.65rem; color:#64748b; text-align:center; margin-bottom:30px;">
                Target: 40% input-to-output recovery
            </div>

            <!-- Dispatch Ready Bar -->
            <div style="margin-top:12px;">
                <div style="font-size:0.8rem; font-weight:800; color:#0f172a; margin-bottom:2px;">
                    Dispatch Ready
                </div>
                <div style="font-size:1.2rem; font-weight:900; color:#0f172a; margin-bottom:8px;">
                    {{ number_format($dispatchMT, 1) }} MT
                </div>
                
                <div style="height:6px; background:#e2e8f0; border-radius:999px; overflow:hidden;">
                    <div style="height:100%; width:{{ min(100, ($dispatchMT / 50) * 100) }}%; background:#3b82f6; border-radius:999px; transition:width 1s;"></div>
                </div>
                <div style="font-size:0.65rem; color:#64748b; margin-top:6px;">of ~50 MT monthly export target</div>
            </div>
        </div>

    </div>

</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#reportsTable').DataTable({
        responsive: true,
        paging: true,
        autoWidth: false,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
        dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
    });
});
</script>
@endsection

