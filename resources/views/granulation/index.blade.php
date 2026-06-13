@extends('layout.app')

@section('title', 'Granulation | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Granulation Reports')

@section('content')
<style>
    .kl-page {
        padding: 22px;
        min-height: calc(100vh - 80px);
        background: linear-gradient(180deg, #f4f8f4 0%, #eaf1ea 100%);
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .kl-panel {
        background: #fff;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .kl-head {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .kl-title {
        font-weight: 900;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.1rem;
    }

    .kl-btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }

    .kl-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    .kl-btn.primary {
        background: var(--green);
        color: #fff;
    }

    .kl-table-wrap {
        overflow-x: auto;
        border: 1px solid #dcfce7;
        border-radius: 10px;
    }

    .kl-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 960px;
        font-size: .76rem;
    }

    .kl-table th {
        background: #f0fdf4;
        color: #15803d;
        text-align: left;
        text-transform: uppercase;
        font-size: .6rem;
        letter-spacing: .08em;
        padding: 8px 10px;
        border-bottom: 2px solid #dcfce7;
    }

    .kl-table td {
        padding: 9px 10px;
        border-bottom: 1px solid #dcfce7;
        color: #14532d;
        font-weight: 600;
        white-space: nowrap;
    }

    .kl-empty {
        text-align: center;
        color: #4ade80;
        padding: 26px;
    }

    .kl-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #dcfce7;
        color: #15803d;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: .68rem;
        font-weight: 900;
    }

    .tbl-btn {
        border: 0;
        border-radius: 7px;
        padding: 5px 10px;
        font-size: .64rem;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    .tbl-view {
        background: #dcfce7;
        color: #15803d;
    }

    .tbl-print {
        background: #e0f2fe;
        color: #0284c7;
    }

    .tbl-del {
        background: #fef2f2;
        color: #dc2626;
    }

    .tbl-view:hover {
        background: #15803d;
        color: #fff;
    }

    .tbl-print:hover {
        background: #0284c7;
        color: #fff;
    }

    .tbl-del:hover {
        background: #dc2626;
        color: #fff;
    }
</style>

<div class="kl-page">
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title"><i class="fa-solid fa-layer-group"></i> Granulation Reports</div>
            <a href="{{ route('granulation.create') }}" class="kl-btn primary"><i class="fa-solid fa-plus"></i> Add Report</a>
        </div>

        @if(Auth::user() && Auth::user()->hasRole('incharge'))
            <div class="kl-panel" style="margin-bottom: 24px; border-color: #fcd34d; background: #fffbeb;">
                <div class="kl-head" style="margin-bottom: 12px;">
                    <div class="kl-title" style="color: #b45309;"><i class="fa-solid fa-clipboard-check"></i> Pending Authorization Lots</div>
                </div>
                <div class="kl-table-wrap">
                    <table class="kl-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Lot No</th>
                                <th>Total Bags</th>
                                <th>Total Wt (kg)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $pendingReports = $reports->whereIn('status', ['Supervisor Verified', 'Partially Verified', 'Ready For Authorization']);
                            @endphp
                            @forelse($pendingReports as $pReport)
                            <tr>
                                <td>{{ optional($pReport->date)->format('d-M-Y') }}</td>
                                <td><strong>{{ $pReport->lot_no }}</strong></td>
                                <td>{{ $pReport->total_bags }}</td>
                                <td>{{ number_format((float) $pReport->total_weight_kg, 1) }}</td>
                                <td>
                                    @if($pReport->status === 'Ready For Authorization')
                                        <span class="kl-badge" style="background:#dcfce7;color:#15803d;">{{ $pReport->status }}</span>
                                    @elseif($pReport->status === 'Partially Verified')
                                        <span class="kl-badge" style="background:#fef9c3;color:#a16207;">{{ $pReport->status }}</span>
                                    @else
                                        <span class="kl-badge" style="background:#ffedd5;color:#c2410c;">{{ $pReport->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('granulation.show', $pReport->id) }}" class="tbl-btn" style="background:#b45309;color:#fff;"><i class="fa-solid fa-arrow-right"></i> Review</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="kl-empty" style="color: #b45309; padding: 16px;">No pending authorizations at the moment.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="kl-table-wrap">
            <table class="kl-table" id="granulationTable">
                <thead>
                    <tr>
                        <th style="width:44px;">#</th>
                        <th>Date</th>
                        <th>Lot No</th>
                        <th>Shift</th>
                        <th>Supervisor</th>
                        <th>Vehicle No</th>
                        <th>Total Bags</th>
                        <th>Total Wt (kg)</th>
                        <th>Status</th>
                        <th>Bag Details</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $i => $report)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ optional($report->date)->format('d-M-Y') }}</td>
                        <td>
                            <a href="{{ route('granulation.show', $report->id) }}" class="kl-badge" style="text-decoration:none;">{{ $report->lot_no }}</a>
                        </td>
                        <td>{{ $report->shift }}</td>
                        <td>{{ $report->supervisor ?: '-' }}</td>
                        <td>{{ $report->vehicle_no ?: '-' }}</td>
                        <td>{{ $report->total_bags }}</td>
                        <td style="color:#087f3e;font-weight:900;">{{ number_format((float) $report->total_weight_kg, 1) }}</td>
                        <td>
                            @if($report->status === 'Authorized')
                                <span class="kl-badge" style="background:#dcfce7;color:#15803d;"><i class="fa-solid fa-check-double"></i> Authorized</span>
                            @elseif($report->status === 'Ready For Authorization')
                                <span class="kl-badge" style="background:#dbeafe;color:#1d4ed8;">{{ $report->status }}</span>
                            @else
                                <span class="kl-badge" style="background:#f1f5f9;color:#475569;">{{ $report->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if($report->bags_data && count($report->bags_data))
                            <span class="bag-summary">
                                {{ count($report->bags_data) }} bags
                            </span>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <div class="row-actions" style="display:flex;gap:5px;">
                                <a href="{{ route('qc.raw-material-test.report', ['lot_no' => $report->lot_no]) }}" class="tbl-btn tbl-view" title="View Lab Report" style="background:#e0e7ff; color:#4338ca;">
                                    <i class="fa-solid fa-flask"></i>
                                </a>
                                <a href="{{ route('granulation.show', $report->id) }}" class="tbl-btn tbl-view" title="View">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('granulation.print', $report->id) }}" class="tbl-btn tbl-print" target="_blank" rel="noopener" title="Print">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                                <form action="{{ route('granulation.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Delete this granulation report?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tbl-btn tbl-del" title="Delete report" aria-label="Delete report">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="kl-empty">
                            <i class="fa-solid fa-inbox" style="font-size:1.4rem;display:block;margin-bottom:8px;"></i>
                            No granulation reports yet. Click Add Report to create the first one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#granulationTable').DataTable({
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