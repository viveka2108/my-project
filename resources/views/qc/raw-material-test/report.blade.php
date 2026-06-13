@extends('layout.app')

@section('title', 'Raw Material Analysis Report')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .kl-page {
        padding: 24px;
        width: 100%;
        margin: 0 auto;
        background: #f8faf9;
        min-height: 100vh;
        font-family: 'Inter', sans-serif !important;
    }

    /* Print styles */
    @media print {
        .sidebar, .topbar, .top-actions { display: none !important; }
        .kl-page { padding: 0; background: #fff; }
        @page { size: landscape; margin: 10mm; }
        * {
            -webkit-print-color-adjust: exact !important;
            color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

    .top-actions {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back { background: #eaf3e5; color: #2F7A33; border: 1px solid #8AAB80; }
    .btn-print { background: #135c34; color: #fff; border: none; }

    /* Modern layout classes */
    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        padding: 16px 20px;
        border: 1px solid #eef2f0;
    }

    .header-card {
        display: flex;
        flex-direction: row !important;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        padding: 12px 20px;
        flex-wrap: nowrap;
    }

    .header-left-group {
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .header-left {
        background: #0f5b30;
        padding: 14px 20px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .logo-icon {
        font-size: 28px;
        color: #fff;
    }

    .company-text-group {
        display: flex;
        flex-direction: column;
    }

    .company-title {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .company-subtitle {
        font-size: 11px;
        color: #d1fae5;
    }

    .report-title-area {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
    }

    .main-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .sub-title {
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .header-right {
        display: flex;
        gap: 12px;
    }

    .info-badge {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fdfdfd;
        min-width: 140px;
    }

    .info-badge-icon {
        width: 36px;
        height: 36px;
        background: #f0fdf4;
        color: #16a34a;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .info-badge-content {
        display: flex;
        flex-direction: column;
    }

    .info-badge-label {
        font-size: 10px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .info-badge-value {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .info-badge-value.green-text {
        color: #16a34a;
    }

    .sub-headers {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .sub-card {
        background: #f8faf9;
        border: 1px solid #edf2f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    /* Table styles */
    .table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        border: 1px solid #eef2f0;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        text-align: center;
    }

    .modern-table th {
        background: #f8faf9;
        font-weight: 600;
        color: #1e293b;
        padding: 12px 8px;
        border: 1px solid #e2e8f0;
        text-transform: uppercase;
        font-size: 10px;
    }

    .modern-table td {
        padding: 12px 8px;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-weight: 500;
    }

    .modern-table .dark-header {
        background: #0f5b30;
        color: #fff;
        border-color: #0f5b30;
    }
    
    .modern-table .dark-cell {
        background: #0f5b30;
        color: #fff;
        border-color: #0f5b30;
        font-weight: 600;
    }

    .val-red { color: #dc2626 !important; font-weight: 700; }
    .val-green { color: #16a34a !important; font-weight: 700; }

    .avg-row td {
        background: #f8faf9;
        font-weight: 700;
        font-size: 12px;
    }

    .avg-label {
        color: #0f172a;
        font-weight: 700;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        padding: 16px 24px;
        background: #f8faf9;
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
        border-top: 1px solid #e2e8f0;
    }
    
    .table-footer .footer-val {
        color: #16a34a;
        margin-left: 4px;
    }

    /* Summary Section */
    .summary-section {
        display: flex;
        gap: 16px;
    }

    .summary-lead {
        background: #0f5b30;
        color: #fff;
        border-radius: 12px;
        padding: 24px 30px;
        display: flex;
        flex-direction: column;
        width: 340px;
    }

    .summary-lead-title {
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 24px;
        letter-spacing: 0.5px;
        text-align: center;
    }

    .summary-lead-content {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .summary-chart {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: conic-gradient(#15803d 0% 30%, #bbf7d0 30% 55%, #16a34a 55% 85%, #86efac 85% 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 2px solid #0f5b30;
    }

    .summary-chart-inner {
        width: 66px;
        height: 66px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #0f5b30;
    }

    .summary-list {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .s-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 6px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }

    .s-list-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .s-list-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #f8fafc;
        font-size: 11px;
    }

    .s-list-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid;
    }

    .s-list-dot.green { border-color: #86efac; background: #16a34a; }
    .s-list-dot.red { border-color: #fca5a5; background: #ef4444; }
    .s-list-dot.light-green { border-color: #dcfce7; background: #86efac; }

    .s-list-val {
        font-weight: 700;
        color: #fff;
        font-size: 12px;
    }

    .summary-cards {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
    }

    .s-card {
        background: #fff;
        border: 1px solid #edf2f0;
        border-radius: 12px;
        padding: 20px 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .s-card-icon {
        width: 44px;
        height: 44px;
        background: #f0fdf4;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #16a34a;
        margin-bottom: 4px;
    }

    .s-card-label {
        font-size: 11px;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
    }

    .s-card-value {
        font-size: 18px;
        font-weight: 800;
        color: #16a34a;
    }

    .s-card-value.red-val {
        color: #dc2626;
    }

    .s-card-sub {
        font-size: 9px;
        color: #64748b;
        margin-top: 4px;
    }
</style>

<div class="kl-page">
    <div class="top-actions">
        <a href="{{ route('qc.index', ['tab' => 'raw-materials']) }}" class="btn-action btn-back"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
        <button onclick="window.print()" class="btn-action btn-print"><i class="fa-solid fa-print"></i> Print Report</button>
        
        @if($test->is_verified)
            <span class="btn-action" style="background:#dcfce7; color:#166534; border:1px solid #86efac; cursor:default; font-weight:700;">
                <i class="fa-solid fa-circle-check"></i> Verified
            </span>
        @else
            @if(strtolower(session('active_role')) === 'incharge')
                <form action="{{ route('qc.raw-material-test.verify', $test->id) }}" method="POST" style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-action" style="background:#16a34a; color:#fff; border:none; font-weight:700;">
                        <i class="fa-solid fa-shield-check"></i> Verify Report
                    </button>
                </form>
            @else
                <span class="btn-action" style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; cursor:default; font-weight:700;">
                    <i class="fa-solid fa-circle-xmark"></i> Not Verified
                </span>
            @endif
        @endif
    </div>

    @php
        $moistures = $test->moistures;
        $rowCount = max($moistures->count(), 4);
        $avgMoisture = $moistures->count() > 0 ? number_format($moistures->avg('moisture_content_percent'), 2) : '0.00';
    @endphp

    <!-- Top Header -->
    <div class="card header-card">
        <div class="header-left-group">
            <div class="header-left">
                <i class="fa-brands fa-envira logo-icon"></i>
                <div class="company-text-group">
                    <div class="company-title">AUSTRO CARBON PVT LTD</div>
                    <div class="company-subtitle">Quality Control Laboratory</div>
                </div>
            </div>

            <div class="report-title-area">
                <div class="main-title">RECEIVED RAW-MATERIAL ANALYSIS REPORT</div>
                <div class="sub-title">Detailed analysis of received raw materials</div>
            </div>
        </div>

    </div>

    <!-- Sub Headers -->
    <div class="sub-headers">
        <div class="info-badge">
            <div class="info-badge-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">LOT NO</span>
                <span class="info-badge-value green-text">{{ $test->lot_no }}</span>
            </div>
        </div>
        <div class="info-badge">
            <div class="info-badge-icon"><i class="fa-regular fa-calendar-check"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">REPORT DATE</span>
                <span class="info-badge-value">{{ \Carbon\Carbon::parse($test->report_date)->format('d M Y') }}</span>
            </div>
        </div>
        <div class="sub-card">
            <div class="info-badge-icon"><i class="fa-regular fa-user"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">QC</span>
                <span class="info-badge-value">{{ strtoupper($test->chemist_name ?? '-') }}</span>
            </div>
        </div>
        <div class="sub-card">
            <div class="info-badge-icon"><i class="fa-solid fa-truck"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">VEHICLE NO</span>
                <span class="info-badge-value">{{ $test->vehicle_no ?? '-' }}</span>
            </div>
        </div>
        <div class="sub-card">
            <div class="info-badge-icon"><i class="fa-solid fa-weight-scale"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">WEIGHT</span>
                <span class="info-badge-value">{{ $test->weight ? number_format($test->weight, 2) . ' KG' : '-' }}</span>
            </div>
        </div>
        <div class="sub-card">
            <div class="info-badge-icon"><i class="fa-solid fa-certificate"></i></div>
            <div class="info-badge-content">
                <span class="info-badge-label">REMARKS</span>
                <span class="info-badge-value green-text">{{ $test->remarks ?? 'Good' }}</span>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="table-card">
        <table class="modern-table">
            <thead>
                <tr>
                    <th rowspan="2" class="dark-header">DATE</th>
                    <th rowspan="2" style="border-bottom:none;">BAG NO</th>
                    <th rowspan="2" style="border-bottom:none;">PETRI<br>DISH<br>NAME</th>
                    <th colspan="4">MOISTURE</th>
                    <th colspan="2">DUST</th>
                    <th colspan="2">UNBURNED</th>
                    <th colspan="3">VOLATILE</th>
                    <th colspan="2">STONE</th>
                    <th rowspan="2" style="border-bottom:none;">FIXED<br>CARBON<br>(%)</th>
                </tr>
                <tr>
                    <th>EMPTY PETRI<br>DISH WT (g)</th>
                    <th>PETRI DISH +<br>SAMPLE WT (g)</th>
                    <th>AFTER DRIED<br>WT (g)</th>
                    <th>MOISTURE<br>CONTENT (%)</th>
                    <th>DUST WT<br>(g)</th>
                    <th>DUST %</th>
                    <th>UNBURNED<br>WT (g)</th>
                    <th>UNBURNED<br>%</th>
                    <th>EMPTY<br>CRUCIBLE WT (g)</th>
                    <th>CRUCIBLE +<br>SAMPLE WT (g)</th>
                    <th>CRUCIBLE + SAMPLE<br>AFTER WT (g)</th>
                    <th>STONE<br>WT (g)</th>
                    <th>STONE<br>(%)</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 0; $i < $rowCount; $i++)
                    @php $m = $moistures->get($i); @endphp
                    <tr>
                        @if($i === 0)
                        <td rowspan="{{ $rowCount }}" class="dark-cell">{{ \Carbon\Carbon::parse($m->date ?? $test->report_date)->format('d M Y') }}</td>
                        @endif
                        <td class="val-green">{{ $m ? $m->bag_no : '-' }}</td>
                        <td>{{ $m ? $m->petri_dish_name : '-' }}</td>
                        <td>{{ $m ? number_format($m->empty_dish_wt, 2) : '-' }}</td>
                        <td>{{ $m ? number_format($m->dish_sample_wt, 2) : '-' }}</td>
                        <td>{{ $m ? number_format($m->dish_sample_dried_wt, 2) : '-' }}</td>
                        <td class="val-green">{{ $m ? number_format($m->moisture_content_percent, 2) : '-' }}</td>

                        @if($i === 0)
                        <td rowspan="{{ $rowCount }}">{{ number_format($test->dust_wt, 2) }}</td>
                        <td rowspan="{{ $rowCount }}" class="val-red">{{ number_format($test->dust_percent, 2) }}</td>

                        <td rowspan="{{ $rowCount }}">{{ number_format($test->unburned_wt, 2) }}</td>
                        <td rowspan="{{ $rowCount }}" class="val-red">{{ number_format($test->unburned_percent, 2) }}</td>

                        <td rowspan="{{ $rowCount }}">{{ number_format($test->volatile_empty_crucible_wt, 2) }}</td>
                        <td rowspan="{{ $rowCount }}">{{ number_format($test->volatile_crucible_sample_wt, 2) }}</td>
                        <td rowspan="{{ $rowCount }}" class="val-red">{{ number_format($test->volatile_percent, 2) }}</td>

                        <td rowspan="{{ $rowCount }}">{{ number_format($test->stone_wt, 2) }}</td>
                        <td rowspan="{{ $rowCount }}" class="val-green">{{ number_format($test->stone_percent, 2) }}</td>

                        <td rowspan="{{ $rowCount }}" class="val-green">{{ number_format($test->fixed_carbon, 2) }}</td>
                        @endif
                    </tr>
                @endfor
                
                <tr class="avg-row">
                    <td colspan="6" class="avg-label" style="text-align: right; padding-right: 20px;">AVERAGE</td>
                    <td class="val-green">{{ $avgMoisture }}</td>
                    <td></td>
                    <td class="val-red">{{ number_format($test->dust_percent, 2) }}</td>
                    <td></td>
                    <td class="val-red">{{ number_format($test->unburned_percent, 2) }}</td>
                    <td colspan="2"></td>
                    <td class="val-red">{{ number_format($test->volatile_percent, 2) }}</td>
                    <td></td>
                    <td class="val-green">{{ number_format($test->stone_percent, 2) }}</td>
                    <td class="val-green">{{ number_format($test->fixed_carbon, 2) }}</td>
                </tr>
            </tbody>
        </table>
        
        <div class="table-footer">
            <div>REPORT DATE: <span class="footer-val">{{ \Carbon\Carbon::parse($test->report_date)->format('d M Y') }}</span></div>
            <div>LOT NO: <span class="footer-val">{{ $test->lot_no }}</span></div>
            <div>REMARKS: <span class="footer-val">{{ $test->remarks ?? 'Good' }}</span></div>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-lead">
            <div class="summary-lead-title">SUMMARY OVERALL AVERAGE</div>
            <div class="summary-lead-content">
                <div class="summary-chart">
                    <div class="summary-chart-inner">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                </div>
                <div class="summary-list">
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot green"></div> Moisture</div>
                        <div class="s-list-val">{{ $avgMoisture }}%</div>
                    </div>
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot red"></div> Dust</div>
                        <div class="s-list-val">{{ number_format($test->dust_percent, 2) }}%</div>
                    </div>
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot red"></div> Unburned</div>
                        <div class="s-list-val">{{ number_format($test->unburned_percent, 2) }}%</div>
                    </div>
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot red"></div> Volatile</div>
                        <div class="s-list-val">{{ number_format($test->volatile_percent, 2) }}%</div>
                    </div>
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot light-green"></div> Fixed Carbon</div>
                        <div class="s-list-val">{{ number_format($test->fixed_carbon, 2) }}%</div>
                    </div>
                    <div class="s-list-item">
                        <div class="s-list-label"><div class="s-list-dot light-green"></div> Stone</div>
                        <div class="s-list-val">{{ number_format($test->stone_percent, 2) }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="summary-cards">
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-droplet"></i></div>
                <div class="s-card-label">MOISTURE</div>
                <div class="s-card-value">{{ $avgMoisture }}%</div>
                <div class="s-card-sub">Total moisture<br>content average</div>
            </div>
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-braille"></i></div>
                <div class="s-card-label">DUST</div>
                <div class="s-card-value red-val">{{ number_format($test->dust_percent, 2) }}%</div>
                <div class="s-card-sub">Total dust<br>content average</div>
            </div>
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-fire-flame-simple"></i></div>
                <div class="s-card-label">UNBURNED</div>
                <div class="s-card-value red-val">{{ number_format($test->unburned_percent, 2) }}%</div>
                <div class="s-card-sub">Total unburned<br>content average</div>
            </div>
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-wind"></i></div>
                <div class="s-card-label">VOLATILE</div>
                <div class="s-card-value red-val">{{ number_format($test->volatile_percent, 2) }}%</div>
                <div class="s-card-sub">Total volatile matter<br>content average</div>
            </div>
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-cubes"></i></div>
                <div class="s-card-label">FIXED CARBON</div>
                <div class="s-card-value">{{ number_format($test->fixed_carbon, 2) }}%</div>
                <div class="s-card-sub">Total fixed carbon<br>content average</div>
            </div>
            <div class="s-card">
                <div class="s-card-icon"><i class="fa-solid fa-mountain"></i></div>
                <div class="s-card-label">STONE</div>
                <div class="s-card-value">{{ number_format($test->stone_percent, 2) }}%</div>
                <div class="s-card-sub">Total stone<br>content average</div>
            </div>
        </div>
    </div>

</div>
@endsection