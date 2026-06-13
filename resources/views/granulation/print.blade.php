@extends('layout.app')

@section('title', 'Print Granulation Report | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Print Granulation Report')

@section('content')
@php
$shortShift = function ($value) {
$value = trim((string) $value);
if (preg_match('/shift\s*([a-z0-9]+)/i', $value, $matches)) {
return strtoupper($matches[1]);
}
return $value;
};
@endphp

<style>
    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    .print-page {
        display: grid;
        gap: 18px;
    }

    .print-actions-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(196, 217, 191, 0.9);
        border-radius: 18px;
        box-shadow: 0 14px 35px rgba(22, 71, 31, 0.07);
    }

    .print-actions-title {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .print-actions-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: var(--green);
        color: #fff;
        flex: 0 0 auto;
    }

    .print-actions-title h2 {
        margin: 0;
        color: #0f2018;
        font-size: 1rem;
        font-weight: 900;
    }

    .print-actions-title p {
        margin: 3px 0 0;
        color: #627565;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .print-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .print-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1px solid #cfe6c8;
        background: #f8fcf7;
        color: #0f5a25;
        font-size: 0.78rem;
        font-weight: 900;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .print-btn-primary {
        background: var(--green);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 10px 22px rgba(28, 122, 57, 0.18);
    }

    .paper-wrap {
        display: flex;
        justify-content: center;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .paper {
        width: 190mm;
        background: #f8fcf6;
        border: 1.8px solid #14532d;
        box-shadow: 0 20px 48px rgba(22, 71, 31, 0.13);
        flex: 0 0 auto;
        color: #0b1f14;
        font-family: Arial, Helvetica, sans-serif;
        padding: 0;
    }

    .sheet-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .sheet-table th,
    .sheet-table td {
        border: 1.2px solid #14532d;
        color: #0b1f14;
        font-size: 10px;
        line-height: 1.1;
        padding: 4px 5px;
        text-align: center;
        vertical-align: middle;
    }

    .sheet-table .company-row th {
        height: 24px;
        background: #e7f5e4;
        color: #063f1d;
        font-size: 14px;
        font-weight: 900;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .sheet-table .meta-label {
        width: 16%;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 0.04em;
        text-align: left;
        text-transform: uppercase;
        background: #eef8ec;
        color: #063f1d;
    }

    .sheet-table .meta-value {
        height: 24px;
        font-size: 11px;
        font-weight: 800;
        text-align: left;
        background: #fbfefa;
    }

    .sheet-table .lot-label {
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        background: #dff1dc;
        color: #063f1d;
    }

    .sheet-table .lot-value {
        font-size: 12px;
        font-weight: 900;
        text-align: left;
        background: #fbfefa;
        color: #063f1d;
    }

    .sheet-table .report-row th {
        height: 22px;
        background: #16a34a;
        color: #fff;
        font-size: 12px;
        font-weight: 900;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .sheet-table .group-row th {
        height: 18px;
        background: #dff1dc;
        color: #063f1d;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .sheet-table .column-row th {
        height: 22px;
        background: #eef8ec;
        color: #063f1d;
        font-size: 9px;
        font-weight: 900;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .sheet-table tbody tr:nth-child(odd) td {
        background: #fbfefa;
    }

    .sheet-table tbody tr:nth-child(even) td {
        background: #f1f8ef;
    }

    .sheet-table .body-row td {
        height: 22px;
        font-size: 11px;
        font-weight: 750;
    }

    .sheet-table .body-row .bag-cell,
    .sheet-table .body-row .weight-cell {
        font-weight: 900;
    }

    .sheet-table .total-row td {
        height: 24px;
        font-weight: 900;
        text-transform: uppercase;
        background: #dff1dc !important;
        color: #063f1d;
    }

    @media (max-width: 760px) {
        .print-actions-card {
            align-items: stretch;
            flex-direction: column;
        }

        .print-actions {
            justify-content: stretch;
        }

        .print-btn {
            flex: 1;
        }
    }

    @media print {
        body {
            background: #fff !important;
        }

        .sidebar,
        .topbar,
        .footer-note,
        .print-actions-card {
            display: none !important;
        }

        .app-shell {
            display: block !important;
            min-height: 0 !important;
        }

        .main {
            padding: 0 !important;
        }

        .print-page,
        .paper-wrap {
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .paper {
            width: auto !important;
            border: 1.8px solid #14532d !important;
            box-shadow: none !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .sheet-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>

<div class="print-page">
    <section class="print-actions-card">
        <div class="print-actions-title">
            <div class="print-actions-icon">
                <i class="fa-solid fa-print"></i>
            </div>
            <div>
                <h2>{{ $report->lot_no }} Granulation Report</h2>
                <p>Print format matches the physical granulation sheet.</p>
            </div>
        </div>
        <div class="print-actions">
            <button type="button" class="print-btn print-btn-primary" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print
            </button>
            <a href="{{ route('granulation.show', $report->id) }}" class="print-btn">
                <i class="fa-solid fa-eye"></i> Back to View
            </a>
            <a href="{{ route('granulation.index') }}" class="print-btn">
                <i class="fa-solid fa-table"></i> Back to List
            </a>
        </div>
    </section>

    <div class="paper-wrap">
        <main class="paper">
            <table class="sheet-table">
                <colgroup>
                    <col style="width:16%;">
                    <col style="width:16%;">
                    <col style="width:17%;">
                    <col style="width:17%;">
                    <col style="width:17%;">
                    <col style="width:17%;">
                </colgroup>
                <thead>
                    <tr class="company-row">
                        <th colspan="6">Austro Carbon Pvt Ltd</th>
                    </tr>
                    <tr>
                        <td class="meta-label">Supervisor</td>
                        <td class="meta-value" colspan="2">{{ $report->supervisor ?: '' }}</td>
                        <td class="lot-label" rowspan="2">Lot No</td>
                        <td class="lot-value" colspan="2" rowspan="2">{{ $report->lot_no }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Vehicle No</td>
                        <td class="meta-value" colspan="2">{{ $report->vehicle_no ?: '' }}</td>
                    </tr>
                    <tr class="report-row">
                        <th colspan="6">Granulation Report</th>
                    </tr>
                    <tr class="group-row">
                        <th colspan="4">Granulation Output</th>
                        <th colspan="2">Moisture (Bag Details)</th>
                    </tr>
                    <tr class="column-row">
                        <th>Date</th>
                        <th>Shift</th>
                        <th>Bag No</th>
                        <th>Bag Wt (kg)</th>
                        <th>Bag No</th>
                        <th>Bag Wt (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(($report->bags_data ?? []) as $bag)
                    @php
                        $moistureWeight = isset($bag['moisture_weight']) && $bag['moisture_weight'] !== '' ? $bag['moisture_weight'] : '';
                        if ($moistureWeight === '') {
                            // Fallback to Raw Material bags
                            $rm = \App\Models\OwnMaterial::where('lot_no', $report->lot_no)->first() 
                               ?? \App\Models\DomesticSupplier::where('lot_no', $report->lot_no)->first() 
                               ?? \App\Models\InternationalSupplier::where('lot_no', $report->lot_no)->first();
                            
                            if ($rm && isset($rm->bag_weights)) {
                                $rmBags = is_array($rm->bag_weights) ? $rm->bag_weights : json_decode($rm->bag_weights, true) ?? [];
                                $isLegacy = count($rmBags) > 0 && !isset($rmBags[0]['shift_code']);
                                if ($isLegacy) {
                                    foreach ($rmBags as $idx => $rmBag) {
                                        $bagNo = is_array($rmBag) ? ($rmBag['bag_no'] ?? ($idx + 1)) : ($idx + 1);
                                        if ((string)$bagNo === (string)($bag['bag_no'] ?? '')) {
                                            if (is_array($rmBag) && isset($rmBag['moisture_weight']) && $rmBag['moisture_weight'] !== '') {
                                                $moistureWeight = $rmBag['moisture_weight'];
                                            }
                                        }
                                    }
                                } else {
                                    foreach ($rmBags as $shift) {
                                        if (isset($shift['bags']) && is_array($shift['bags'])) {
                                            foreach ($shift['bags'] as $rmBag) {
                                                if ((string)($rmBag['bag_no'] ?? '') === (string)($bag['bag_no'] ?? '')) {
                                                    if (isset($rmBag['moisture_weight']) && $rmBag['moisture_weight'] !== '') {
                                                        $moistureWeight = $rmBag['moisture_weight'];
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    @endphp
                    <tr class="body-row">
                        <td>
                            @if(!empty($bag['date']))
                            {{ \Carbon\Carbon::parse($bag['date'])->format('d/m/y') }}
                            @else
                            {{ optional($report->date)->format('d/m/y') }}
                            @endif
                        </td>
                        <td>{{ $shortShift($bag['shift'] ?? $report->shift) }}</td>
                        <td class="bag-cell">{{ $bag['bag_no'] ?? '' }}</td>
                        <td class="weight-cell">{{ isset($bag['weight']) ? rtrim(rtrim(number_format((float) $bag['weight'], 1), '0'), '.') : '' }}</td>
                        <td class="bag-cell">{{ $bag['bag_no'] ?? '' }}</td>
                        <td class="weight-cell" style="font-weight: 900; color: #063f1d;">
                            {{ $moistureWeight !== '' ? number_format((float) $moistureWeight, 2) : '' }}
                        </td>
                    </tr>
                    @endforeach

                    @for($r = count($report->bags_data ?? []); $r < 30; $r++)
                        <tr class="body-row">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        </tr>
                        @endfor
                        <tr class="total-row">
                            <td colspan="3">Total</td>
                            <td>{{ rtrim(rtrim(number_format((float) $report->total_weight_kg, 1), '0'), '.') }}</td>
                            <td colspan="2"></td>
                        </tr>
                </tbody>
            </table>
        </main>
    </div>
</div>
@endsection
