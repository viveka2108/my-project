@extends('layout.app')

@section('title', 'KLINLOG Register View')

@section('content')
<style>
    .kv-page {
        padding: 24px;
        background: #eef1e7;
        min-height: calc(100vh - 80px);
    }

    .kv-sheet {
        max-width: 1500px;
        margin: 0 auto;
        background: #fffdf6;
        border: 2px solid #444;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
        padding: 18px;
    }

    .kv-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .kv-btn {
        text-decoration: none;
        border-radius: 999px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid #d8dfd0;
        background: #fff;
        color: #2e3a2a;
    }

    .kv-title {
        text-align: center;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }

    .kv-title h2 {
        margin: 0;
        font-size: 24px;
    }

    .kv-title p {
        margin: 6px 0 0;
        font-size: 12px;
        color: #4f5a49;
        text-transform: uppercase;
    }

    .kv-grid-top {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }

    .kv-box {
        border: 1px solid #555;
        background: #fff;
    }

    .kv-box-head {
        padding: 8px 10px;
        border-bottom: 1px solid #555;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 12px;
        text-align: center;
    }

    .kv-box-body {
        padding: 0;
    }

    .kv-table {
        width: 100%;
        border-collapse: collapse;
    }

    .kv-table th,
    .kv-table td {
        border: 1px solid #666;
        padding: 6px 7px;
        font-size: 12px;
        vertical-align: top;
    }

    .kv-table th {
        font-size: 11px;
        text-transform: uppercase;
        background: #f3f3ef;
    }

    .kv-total-row td {
        background: #f7f7ef;
        font-weight: 800;
    }

    .kv-subgrid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }

    .kv-highlight {
        outline: 3px solid #f0d85a;
        outline-offset: -3px;
        background: #fffbe4;
    }

    .kv-rich p {
        margin: 0 0 8px;
    }

    .kv-operator-list {
        padding: 10px 12px;
        font-size: 12px;
        line-height: 1.7;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .kv-sheet,
        .kv-sheet * {
            visibility: visible;
        }

        .kv-sheet {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            box-shadow: none;
        }

        .kv-toolbar {
            display: none;
        }
    }

    @media (max-width: 1200px) {

        .kv-grid-top,
        .kv-subgrid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="kv-page">
    <div class="kv-sheet">
        <div class="kv-toolbar">
            <a class="kv-btn" href="{{ route('kiln.index', ['tab' => $activeTab]) }}">Back To KLINLOG</a>
            <a class="kv-btn" href="{{ route('kiln.print') }}" target="_blank">Print Register</a>
        </div>

        <div class="kv-title">
            <h2>AUSTRO CARBON PRIVATE LIMITED</h2>
            <p>Klinlog register view</p>
        </div>

        <div class="kv-grid-top">
            @foreach(['A', 'B'] as $shift)
            <div class="kv-box">
                <div class="kv-box-head">Shift {{ $shift }} Hourly Table</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>RPM</th>
                                <th>KG/MIN</th>
                                <th>Boiler</th>
                                <th>Header</th>
                                <th>Kiln</th>
                                <th>MD</th>
                                <th>BD</th>
                                <th>DSCG</th>
                                <th>T1</th>
                                <th>T2</th>
                                <th>T3</th>
                                <th>T4</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hourlyByShift[$shift] as $row)
                            <tr class="{{ $activeTab === 'hourly' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ $row['time'] }}</td>
                                <td>{{ $row['feed_rate_rpm'] }}</td>
                                <td>{{ $row['feed_rate_kg'] }}</td>
                                <td>{{ $row['boiler_press'] }}</td>
                                <td>{{ $row['header_press'] }}</td>
                                <td>{{ $row['kiln_press'] }}</td>
                                <td>{{ $row['damper_md'] }}</td>
                                <td>{{ $row['damper_bd'] }}</td>
                                <td>{{ $row['dscg_rate'] }}</td>
                                <td>{{ $row['t1'] }}</td>
                                <td>{{ $row['t2'] }}</td>
                                <td>{{ $row['t3'] }}</td>
                                <td>{{ $row['t4'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="13">No hourly rows</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>

        <div class="kv-grid-top">
            <div class="kv-box">
                <div class="kv-box-head">Shift C Hourly Table</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>RPM</th>
                                <th>KG/MIN</th>
                                <th>Boiler</th>
                                <th>Header</th>
                                <th>Kiln</th>
                                <th>MD</th>
                                <th>BD</th>
                                <th>DSCG</th>
                                <th>T1</th>
                                <th>T2</th>
                                <th>T3</th>
                                <th>T4</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hourlyByShift['C'] as $row)
                            <tr class="{{ $activeTab === 'hourly' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ $row['time'] }}</td>
                                <td>{{ $row['feed_rate_rpm'] }}</td>
                                <td>{{ $row['feed_rate_kg'] }}</td>
                                <td>{{ $row['boiler_press'] }}</td>
                                <td>{{ $row['header_press'] }}</td>
                                <td>{{ $row['kiln_press'] }}</td>
                                <td>{{ $row['damper_md'] }}</td>
                                <td>{{ $row['damper_bd'] }}</td>
                                <td>{{ $row['dscg_rate'] }}</td>
                                <td>{{ $row['t1'] }}</td>
                                <td>{{ $row['t2'] }}</td>
                                <td>{{ $row['t3'] }}</td>
                                <td>{{ $row['t4'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="13">No hourly rows</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kv-box">
                <div class="kv-box-head">Remarks</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Shift</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($remarkRows as $row)
                            <tr class="{{ $activeTab === 'remarks' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['shift'] }}</td>
                                <td class="kv-rich">{!! $row['notes'] !!}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3">No remarks</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="kv-subgrid">
            <div class="kv-box">
                <div class="kv-box-head">Process Parameters</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Kiln</th>
                                <th>T1</th>
                                <th>T2</th>
                                <th>T3</th>
                                <th>T4</th>
                                <th>Steam</th>
                                <th>Feed Rate</th>
                                <th>DSCG</th>
                                <th>Bag Wt</th>
                                <th>Grade/CTC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parameterRows as $row)
                            <tr class="{{ $activeTab === 'parameters' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['kiln_id'] }}</td>
                                <td>{{ $row['t1_range'] }}</td>
                                <td>{{ $row['t2_range'] }}</td>
                                <td>{{ $row['t3_range'] }}</td>
                                <td>{{ $row['t4_range'] }}</td>
                                <td>{{ $row['steam'] }}</td>
                                <td>{{ $row['feed_rate'] }}</td>
                                <td>{{ $row['dscg_rate'] }}</td>
                                <td>{{ $row['bag_weight'] }}</td>
                                <td>{{ $row['grade_ctc'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11">No process parameters</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kv-box">
                <div class="kv-box-head">Kiln Feed Details</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>SL No</th>
                                <th>Date</th>
                                <th>Shift</th>
                                <th>Lot No</th>
                                <th>Bag No</th>
                                <th>Qty</th>
                                <th>Total Feed</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($feedRows as $index => $row)
                            <tr class="{{ $activeTab === 'feed-details' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td style="white-space: nowrap;">{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['shift'] }}</td>
                                <td>{{ $row['lot_no'] }}</td>
                                <td>{{ $row['bag_no'] }}</td>
                                <td>{{ $row['qty'] }}</td>
                                <td>{{ number_format((float) ($row['total_feed_kg'] ?? $row['qty']), 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">No kiln feed details</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kv-box">
                <div class="kv-box-head">Discharge Bag Details</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Bag No</th>
                                <th>In</th>
                                <th>Out</th>
                                <th>Bag Wt</th>
                                <th>MBD</th>
                                <th>CTC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dischargeRows as $row)
                            <tr class="{{ $activeTab === 'discharge' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ $row['bag_no'] }}</td>
                                <td>{{ $row['time_in'] }}</td>
                                <td>{{ $row['time_out'] }}</td>
                                <td>{{ $row['weight'] }}</td>
                                <td>{{ $row['mbd'] }}</td>
                                <td>{{ $row['ctc'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">No discharge bag details</td>
                            </tr>
                            @endforelse
                            @if($dischargeRows->isNotEmpty())
                            <tr class="kv-total-row">
                                <td colspan="3">Total</td>
                                <td>{{ number_format($dischargeSummary['weight_total'], 2) }}</td>
                                <td>{{ number_format($dischargeSummary['mbd_total'], 3) }}</td>
                                <td>{{ number_format($dischargeSummary['ctc_total'], 2) }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="kv-subgrid">
            <div class="kv-box">
                <div class="kv-box-head">Feed Moisture</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Shift</th>
                                <th>Sample</th>
                                <th>Time</th>
                                <th>H2O</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($moistureRows as $row)
                            <tr class="{{ $activeTab === 'moisture' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['shift'] }}</td>
                                <td>{{ $row['sample_label'] }}</td>
                                <td>{{ $row['time'] }}</td>
                                <td>{{ $row['h2o'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">No feed moisture rows</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kv-box">
                <div class="kv-box-head">Yield Summary</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Shift</th>
                                <th>Input</th>
                                <th>Output</th>
                                <th>Yield %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shiftSummary as $row)
                            <tr>
                                <td>{{ $row['shift'] }}</td>
                                <td>{{ $row['inputKg'] }}</td>
                                <td>{{ $row['outputKg'] }}</td>
                                <td>{{ $row['yieldPct'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">No yield summary</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="kv-box">
                <div class="kv-box-head">Operators</div>
                <div class="kv-box-body">
                    <table class="kv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Shift</th>
                                <th>Op 1</th>
                                <th>Op 2</th>
                                <th>Op 3</th>
                                <th>Incharge</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operatorRows as $row)
                            <tr class="{{ $activeTab === 'operators' && $focusId === (int) $row['id'] ? 'kv-highlight' : '' }}">
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['shift'] ?? '-' }}</td>
                                <td>{{ $row['operator_1'] ?? $row['shift_1'] ?? '-' }}</td>
                                <td>{{ $row['operator_2'] ?? $row['shift_2'] ?? '-' }}</td>
                                <td>{{ $row['operator_3'] ?? $row['shift_3'] ?? '-' }}</td>
                                <td>{{ $row['incharge'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">No operators</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection