@extends('layout.app')

@section('title', 'Print Granulation Report | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Print Granulation Report')

@section('content')
@php
// Flatten bags from all shifts
$flattenedBags = [];
$rawShifts = $lot->bag_weights ?? [];

if (count($rawShifts) > 0 && !isset($rawShifts[0]['shift_code'])) {
// Legacy flat array
foreach($rawShifts as $idx => $bag) {
$flattenedBags[] = [
'date' => $lot->date,
'shift' => $lot->shift ?? 'A',
'bag_no' => is_array($bag) ? ($bag['bag_no'] ?? ($idx + 1)) : ($idx + 1),
'weight' => is_array($bag) ? ($bag['weight'] ?? 0) : $bag,
'moisture_weight' => is_array($bag) ? ($bag['moisture_weight'] ?? null) : null
];
}
} else {
// New multi-shift array format
if(is_array($rawShifts)) {
foreach($rawShifts as $shift) {
if(isset($shift['bags']) && is_array($shift['bags'])) {
foreach($shift['bags'] as $bag) {
$flattenedBags[] = [
'date' => $shift['shift_date'] ?? $lot->date,
'shift' => $shift['shift_code'] ?? $lot->shift,
'bag_no' => $bag['bag_no'],
'weight' => $bag['weight'],
'moisture_weight' => $bag['moisture_weight'] ?? null
];
}
}
}
}
}

// Group bags for Date and Shift row spanning
$dateGroups = [];
foreach($flattenedBags as $bag) {
$dateVal = !empty($bag['date']) ? \Carbon\Carbon::parse($bag['date'])->format('Y-m-d') : optional($lot->date)->format('Y-m-d');
$dateKey = \Carbon\Carbon::parse($dateVal)->format('d/m/y');
$shiftKey = $bag['shift'] ?? 'A';

if(!isset($dateGroups[$dateKey])) {
$dateGroups[$dateKey] = [
'date_val' => $dateVal,
'total_bags' => 0,
'shifts' => []
];
}

if(!isset($dateGroups[$dateKey]['shifts'][$shiftKey])) {
$dateGroups[$dateKey]['shifts'][$shiftKey] = [];
}

$dateGroups[$dateKey]['shifts'][$shiftKey][] = $bag;
$dateGroups[$dateKey]['total_bags']++;
}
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
        justify-content: flex-end;
        align-items: center;
        padding: 0 0 10px 0;
    }

    .print-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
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
        font-family: Poppins;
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
        font-family: Poppins;
    }

    .sheet-table .meta-value {
        height: 24px;
        font-size: 11px;
        font-weight: 800;
        text-align: left;
        background: #fbfefa;
        font-family: Poppins;
    }

    .sheet-table .lot-label {
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        background: #dff1dc;
        color: #063f1d;
        font-family: Poppins;
    }

    .sheet-table .lot-value {
        font-size: 12px;
        font-weight: 900;
        text-align: left;
        background: #fbfefa;
        color: #063f1d;
        font-family: Poppins;
    }

    .sheet-table .report-row th {
        height: 22px;
        background: #063f1d;
        color: #fff;
        font-size: 12px;
        font-weight: 900;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        font-family: Poppins;
    }

    .sheet-table .group-row th {
        height: 18px;
        background: #dff1dc;
        color: #063f1d;
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        font-family: Poppins;
    }

    .sheet-table .column-row th {
        height: 22px;
        background: #eef8ec;
        color: #063f1d;
        font-size: 9px;
        font-weight: 900;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        font-family: Poppins;
    }

    .sheet-table tbody tr:nth-child(odd) td {
        background: #fbfefa;
    }

    .sheet-table tbody tr:nth-child(even) td {
        background: #fbfefa;
    }

    .sheet-table .body-row td {
        height: 22px;
        font-size: 11px;
        font-weight: 750;
        font-family: Poppins;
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
        font-family: Poppins;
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
    <div class="print-actions">
        <button type="button" class="print-btn print-btn-primary" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Print
        </button>
        @if(!$lot->is_verified || strtolower(session('active_role')) === 'incharge')
        <button type="button" id="inline-edit-btn" class="print-btn" onclick="toggleEditMode()" style="cursor:pointer; background: #f8fcf7; color: #0f5a25;">
            <i class="fa-solid fa-pen-to-square"></i> <span id="edit-btn-text">Edit</span>
        </button>
        @endif
        <a href="{{ route('grn.own.index') }}" class="print-btn">
            <i class="fa-solid fa-table"></i> Back to List
        </a>
        
        @if($lot->is_verified)
            <span class="print-btn" style="background:#dcfce7; color:#166534; border-color:#86efac; cursor:default; font-weight:700;">
                <i class="fa-solid fa-circle-check"></i> Verified
            </span>
        @else
            @if(strtolower(session('active_role')) === 'incharge')
                <form action="{{ route('grn.own.verify', $lot->id) }}" method="POST" style="margin:0; display:inline-block;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="print-btn" style="background:#16a34a; color:#fff; border-color:#15803d; font-weight:700;">
                        <i class="fa-solid fa-shield-check"></i> Verify
                    </button>
                </form>
            @else
                <span class="print-btn" style="background:#fee2e2; color:#991b1b; border-color:#fca5a5; cursor:default; font-weight:700;">
                    <i class="fa-solid fa-circle-xmark"></i> Not Verified
                </span>
            @endif
        @endif
    </div>


    <form id="inline-edit-form" method="POST" action="{{ route('grn.own.update', $lot->id) }}" style="display: none;">
        @csrf
        @method('PUT')
        <input type="hidden" name="supervisor" value="{{ $lot->supervisor }}">
        <input type="hidden" name="vehicle_no" value="{{ $lot->vehicle_no }}">
        <input type="hidden" name="bag_data_json" id="inline_bag_data_json">
    </form>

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
                        <td class="meta-value" colspan="2">{{ $lot->supervisor ?: '' }}</td>
                        <td class="lot-label" rowspan="2">Lot No</td>
                        <td class="lot-value" colspan="2" rowspan="2">{{ $lot->lot_no }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">Vehicle No</td>
                        <td class="meta-value" colspan="2">{{ $lot->vehicle_no ?: '' }}</td>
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
                    @php $renderedRows = 0; @endphp
                    @foreach($dateGroups as $dateKey => $dateGroup)
                    @php $dateFirst = true; @endphp
                    @foreach($dateGroup['shifts'] as $shiftKey => $shiftBags)
                    @php $shiftFirst = true; @endphp
                    @foreach($shiftBags as $bag)
                    <tr class="body-row bag-data-row" data-date="{{ $dateGroup['date_val'] }}" data-shift="{{ $shiftKey }}">
                        @if($dateFirst)
                        <td rowspan="{{ $dateGroup['total_bags'] }}" style="background: #fff; vertical-align: middle;">{{ $dateKey }}</td>
                        @php $dateFirst = false; @endphp
                        @endif

                        @if($shiftFirst)
                        <td rowspan="{{ count($shiftBags) }}" style="background: #fff; vertical-align: middle;">{{ $shiftKey }}</td>
                        @php $shiftFirst = false; @endphp
                        @endif

                        <td class="bag-cell">{{ $bag['bag_no'] ?? '' }}</td>
                        <td class="weight-cell">{{ isset($bag['weight']) ? number_format((float) $bag['weight'], 1) : '' }}</td>
                        <td class="bag-cell">{{ $bag['bag_no'] ?? '' }}</td>
                        <td class="weight-cell" style="font-weight: 900; color: #063f1d;">
                            @php
                            $moistureWeight = '';
                            $granulationLog = \App\Models\GranulationLog::where('lot_no', $lot->lot_no)->first();
                            if ($granulationLog && isset($granulationLog->bags_data)) {
                            $gBags = is_array($granulationLog->bags_data) ? $granulationLog->bags_data : json_decode($granulationLog->bags_data, true);
                            if (is_array($gBags)) {
                            foreach ($gBags as $gBag) {
                            if (($gBag['bag_no'] ?? '') == ($bag['bag_no'] ?? '')) {
                            if (isset($gBag['moisture_weight']) && $gBag['moisture_weight'] !== '') {
                            $moistureWeight = number_format((float) $gBag['moisture_weight'], 2);
                            }
                            break;
                            }
                            }
                            }
                            }

                            if ($moistureWeight === '' && isset($bag['moisture_weight']) && $bag['moisture_weight'] !== '') {
                            $moistureWeight = number_format((float) $bag['moisture_weight'], 2);
                            }
                            @endphp
                            {{ $moistureWeight }}
                        </td>
                    </tr>
                    @php $renderedRows++; @endphp
                    @endforeach
                    @endforeach
                    @endforeach

                    @for($r = $renderedRows; $r < 30; $r++)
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
                            <td>{{ number_format((float) $lot->bag_total_kg, 1) }}</td>
                            <td colspan="2"></td>
                        </tr>
                </tbody>
            </table>
        </main>


    </div>
    <script>
        let isEditMode = false;
        let originalShiftsData = @json($rawShifts);

        function toggleEditMode() {
            if (isEditMode) {
                saveChanges();
                return;
            }

            isEditMode = true;

            // Highlight editable cells
            document.querySelectorAll('.bag-data-row').forEach(row => {
                let bCell = row.querySelector('.bag-cell');
                let wCell = row.querySelector('.weight-cell');

                [bCell, wCell].forEach(cell => {
                    cell.contentEditable = "true";
                    cell.style.background = '#fffbcc';
                    cell.style.border = '1.5px dashed #eab308';
                    cell.style.cursor = 'text';
                });
            });

            // Change button style
            let btn = document.getElementById('inline-edit-btn');
            btn.style.background = '#062c14ff';
            btn.style.color = '#fff';
            btn.style.borderColor = '#052811ff';
            document.getElementById('edit-btn-text').innerText = 'Save Changes';
            btn.querySelector('i').className = 'fa-solid fa-save';
        }

        function saveChanges() {
            let updatedShiftsData = JSON.parse(JSON.stringify(originalShiftsData));

            let isLegacy = updatedShiftsData.length > 0 && !updatedShiftsData[0].shift_code;

            if (!isLegacy) {
                updatedShiftsData.forEach(s => s.bags = []);
            }

            let newBagsLegacy = [];

            document.querySelectorAll('.bag-data-row').forEach(row => {
                let date = row.getAttribute('data-date');
                let shiftCode = row.getAttribute('data-shift');

                let bagNo = row.querySelector('.bag-cell').innerText.trim();
                let bagWt = row.querySelector('.weight-cell').innerText.trim();
                if (!bagNo && !bagWt) return;

                if (isLegacy) {
                    newBagsLegacy.push({
                        bag_no: bagNo,
                        weight: parseFloat(bagWt) || 0
                    });
                } else {
                    let shift = updatedShiftsData.find(s => s.shift_date === date && s.shift_code === shiftCode);
                    if (shift) {
                        shift.bags.push({
                            bag_no: bagNo,
                            weight: parseFloat(bagWt) || 0
                        });
                    }
                }
            });

            if (isLegacy) {
                document.getElementById('inline_bag_data_json').value = JSON.stringify(newBagsLegacy);
            } else {
                document.getElementById('inline_bag_data_json').value = JSON.stringify(updatedShiftsData);
            }

            // Add a small loading indication
            document.getElementById('edit-btn-text').innerText = 'Saving...';

            document.getElementById('inline-edit-form').submit();
        }
    </script>
    @endsection