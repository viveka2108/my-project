<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KLINLOG Print Register</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e8f0e8;
            color: #071e0d;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.25;
        }

        .print-shell {
            padding: 18px;
        }

        .print-sheet {
            width: 100%;
            max-width: 1540px;
            min-height: 1040px;
            margin: 0 auto;
            padding: 22px;
            background: #fffdf7;
            border: 2px solid #2F7A33;
        }

        /* ── Toolbar ── */
        .print-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 10px 18px;
            border: 1px solid #2F7A33;
            border-radius: 999px;
            background: #fff;
            color: #0b2b28;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #edf5ed;
        }

        /* ── Heading ── */
        .print-heading {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 0 0 16px;
            padding: 12px 0;
            border-top: 3px solid #2F7A33;
            border-bottom: 3px solid #2F7A33;
            background: #f2f9f2;
        }

        .print-logo {
            width: 80px;
            height: auto;
            max-height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .print-title {
            text-align: left;
        }

        .print-title h1 {
            margin: 0;
            font-size: 27px;
            line-height: 1;
            letter-spacing: 0.03em;
            color: #2F7A33;
        }

        .print-title p {
            margin: 8px 0 0;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8AAB80;
        }

        /* ── Grids ── */
        .print-grid-top {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 16px;
            margin-bottom: 16px;
        }

        .feed-discharge-wrap {
            display: grid;
            grid-template-columns: minmax(0, 0.72fr) minmax(0, 1.15fr);
            gap: 16px;
            align-items: start;
        }

        /* ── Register box ── */
        .register-box {
            border: 1.5px solid #8AAB80;
            background: #fffefa;
            break-inside: avoid;
        }

        /* ── Box title ── */
        .box-title {
            min-height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px 8px;
            border-bottom: 1.5px solid #8AAB80;
            font-size: 13px;
            font-weight: 900;
            text-align: center;
            text-transform: uppercase;
            background: #2F7A33;
            color: #ffffff;
            letter-spacing: 0.04em;
        }

        /* ── Tables ── */
        .register-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .register-table th,
        .register-table td {
            border: 1px solid #c2d9b8;
            padding: 6px 7px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        /* Header row */
        .register-table thead tr th {
            background: #8AAB80;
            color: #ffffff;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            text-align: center;
        }

        /* Alternating rows */
        .register-table tbody tr:nth-child(even) td {
            background: #f2f9f2;
        }

        .register-table tbody tr:nth-child(odd) td {
            background: #ffffff;
        }

        .register-table td {
            min-height: 26px;
            font-size: 12px;
            color: #071e0d;
        }

        /* ── Hourly table ── */
        .hourly-table th,
        .hourly-table td {
            padding: 6px 6px;
            text-align: center;
            white-space: nowrap;
        }

        .hourly-table .time-col {
            width: 8%;
        }

        .hourly-table .temp-col {
            width: 7%;
        }

        /* ── Remarks ── */
        .remarks-box {
            min-height: 148px;
        }

        .remarks-table .date-col {
            width: 19%;
        }

        .remarks-table .shift-col {
            width: 10%;
            text-align: center;
        }

        /* ── Bottom stack ── */
        .bottom-stack {
            display: grid;
            gap: 14px;
        }

        .param-table th:first-child,
        .param-table td:first-child {
            width: 30%;
            font-weight: 800;
            text-transform: uppercase;
            background: #edf5ed !important;
            color: #2F7A33;
        }

        /* ── Feed table ── */
        .feed-table th:nth-child(1),
        .feed-table td:nth-child(1) {
            width: 12%;
            text-align: center;
        }

        .feed-table th:nth-child(2),
        .feed-table td:nth-child(2) {
            width: 28%;
        }

        .feed-table th:nth-child(3),
        .feed-table td:nth-child(3) {
            width: 28%;
        }

        .feed-table th:nth-child(4),
        .feed-table td:nth-child(4) {
            width: 32%;
        }

        /* ── Discharge table ── */
        .discharge-table th,
        .discharge-table td {
            text-align: center;
            padding-left: 5px;
            padding-right: 5px;
        }

        .discharge-table th:nth-child(1),
        .discharge-table td:nth-child(1) {
            width: 18%;
        }

        .discharge-table th:nth-child(2),
        .discharge-table td:nth-child(2),
        .discharge-table th:nth-child(3),
        .discharge-table td:nth-child(3) {
            width: 13%;
        }

        .discharge-table th:nth-child(4),
        .discharge-table td:nth-child(4),
        .discharge-table th:nth-child(5),
        .discharge-table td:nth-child(5),
        .discharge-table th:nth-child(6),
        .discharge-table td:nth-child(6) {
            width: 18.66%;
        }

        /* Total row */
        .discharge-total td {
            font-weight: 900;
            background: #2F7A33 !important;
            color: #ffffff !important;
        }

        .small-note-row td {
            height: 30px;
        }

        .moisture-print-table th,
        .moisture-print-table td {
            height: 30px;
            text-align: center;
            font-weight: 800;
        }

        .moisture-print-table .sample-col {
            width: 22%;
            font-style: italic;
        }

        .moisture-print-table .value-col {
            width: 48%;
            font-size: 13px;
        }

        .moisture-print-table .avg-col {
            width: 30%;
            font-size: 15px;
            font-weight: 900;
        }

        .moisture-print-table .avg-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #2F7A33;
            display: block;
            margin-bottom: 4px;
        }

        .blank-row td {
            height: 24px;
            background: #ffffff !important;
        }



        .text-left {
            text-align: left !important;
        }

        .nowrap {
            white-space: nowrap;
        }

        /* ── Print media ── */
        @media print {
            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-shell {
                padding: 0;
            }

            .print-sheet {
                width: 100%;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 0;
                border: 0;
            }

            .print-toolbar {
                display: none;
            }

            .print-heading {
                margin-bottom: 10px;
                padding: 8px 0;
            }

            .print-logo {
                width: 64px;
                max-height: 58px;
            }

            .register-box {
                break-inside: avoid;
            }
        }

        @media (max-width: 1100px) {

            .print-grid-top,
            .feed-discharge-wrap {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    @php
    $formatDate = function ($date, $format = 'd-m-Y') {
    if (empty($date)) return '';
    try { return \Carbon\Carbon::parse($date)->format($format); }
    catch (\Throwable $e) { return $date; }
    };

    $value = fn ($row, $key, $fallback = '') => $row[$key] ?? $fallback;
    $latestParameters = $parameterRows->first();
    $latestOperator = $operatorRows->first();
    $FEED_MIN_ROWS = 30;
    @endphp

    <div class="print-shell">
        <div class="print-sheet">

            {{-- Toolbar --}}
            <div class="print-toolbar">
                <a class="print-btn" href="{{ route('kiln.index') }}">&#8592; Back To KLINLOG</a>
                <button class="print-btn" type="button" onclick="window.print()">&#128438; Print Register</button>
            </div>

            {{-- Heading --}}
            <div class="print-heading">
                <img class="print-logo" src="{{ asset('images/image.png') }}" alt="Austro Logo">
                <div class="print-title">
                    <h1>AUSTRO CARBON PRIVATE LIMITED</h1>
                </div>
            </div>

            {{-- ── TOP GRID: Shifts A/B | Shift C | Remarks ── --}}
            <div class="print-grid-top">

                @php
                    $shift1 = $shiftOptions[0] ?? 'A';
                    $shift2 = $shiftOptions[1] ?? 'B';
                    $shift3 = $shiftOptions[2] ?? 'C';
                @endphp

                @foreach([$shift1, $shift2] as $shift)
                <section class="register-box">
                    <div class="box-title">Shift {{ $shift }} Hourly Table</div>
                    <table class="register-table hourly-table">
                        <thead>
                            <tr>
                                <th class="time-col">Time</th>
                                <th>RPM</th>
                                <th>KG/Min</th>
                                <th>Boiler</th>
                                <th>Header</th>
                                <th>Kiln</th>
                                <th>MD</th>
                                <th>BD</th>
                                <th>DSCG</th>
                                <th class="temp-col">T1</th>
                                <th class="temp-col">T2</th>
                                <th class="temp-col">T3</th>
                                <th class="temp-col">T4</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hourlyByShift[$shift] ?? [] as $row)
                            <tr>
                                <td>{{ $value($row,'time') }}</td>
                                <td>{{ $value($row,'feed_rate_rpm') }}</td>
                                <td>{{ $value($row,'feed_rate_kg') }}</td>
                                <td>{{ $value($row,'boiler_press') }}</td>
                                <td>{{ $value($row,'header_press') }}</td>
                                <td>{{ $value($row,'kiln_press') }}</td>
                                <td>{{ $value($row,'damper_md') }}</td>
                                <td>{{ $value($row,'damper_bd') }}</td>
                                <td>{{ $value($row,'dscg_rate') }}</td>
                                <td>{{ $value($row,'t1') }}</td>
                                <td>{{ $value($row,'t2') }}</td>
                                <td>{{ $value($row,'t3') }}</td>
                                <td>{{ $value($row,'t4') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-left" colspan="13">No hourly rows</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </section>
                @endforeach

                <section class="register-box">
                    <div class="box-title">Shift {{ $shift3 }} Hourly Table</div>
                    <table class="register-table hourly-table">
                        <thead>
                            <tr>
                                <th class="time-col">Time</th>
                                <th>RPM</th>
                                <th>KG/Min</th>
                                <th>Boiler</th>
                                <th>Header</th>
                                <th>Kiln</th>
                                <th>MD</th>
                                <th>BD</th>
                                <th>DSCG</th>
                                <th class="temp-col">T1</th>
                                <th class="temp-col">T2</th>
                                <th class="temp-col">T3</th>
                                <th class="temp-col">T4</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hourlyByShift[$shift3] ?? [] as $row)
                            <tr>
                                <td>{{ $value($row,'time') }}</td>
                                <td>{{ $value($row,'feed_rate_rpm') }}</td>
                                <td>{{ $value($row,'feed_rate_kg') }}</td>
                                <td>{{ $value($row,'boiler_press') }}</td>
                                <td>{{ $value($row,'header_press') }}</td>
                                <td>{{ $value($row,'kiln_press') }}</td>
                                <td>{{ $value($row,'damper_md') }}</td>
                                <td>{{ $value($row,'damper_bd') }}</td>
                                <td>{{ $value($row,'dscg_rate') }}</td>
                                <td>{{ $value($row,'t1') }}</td>
                                <td>{{ $value($row,'t2') }}</td>
                                <td>{{ $value($row,'t3') }}</td>
                                <td>{{ $value($row,'t4') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-left" colspan="13">No hourly rows</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </section>

                <section class="register-box remarks-box">
                    <div class="box-title">Remarks</div>
                    <table class="register-table remarks-table">
                        <thead>
                            <tr>
                                <th class="date-col">Date</th>
                                <th class="shift-col">Shift</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($remarkRows as $row)
                            <tr>
                                <td>{{ $formatDate($value($row,'date')) }}</td>
                                <td class="shift-col">{{ $value($row,'shift') }}</td>
                                <td>{!! $value($row,'notes') !!}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3">No remarks</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </section>

            </div>{{-- end print-grid-top --}}

            {{-- ── BOTTOM: Left stack | Feed + Discharge side by side ── --}}
            <div style="display:grid; grid-template-columns:minmax(0,0.8fr) minmax(0,1.9fr); gap:16px; align-items:start;">

                {{-- Left stack --}}
                <div class="bottom-stack">

                    <section class="register-box">
                        <div class="box-title">Process Parameters</div>
                        <table class="register-table param-table">
                            <tbody>
                                <tr>
                                    <td>T1</td>
                                    <td>{{ $latestParameters['t1_range'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>T2</td>
                                    <td>{{ $latestParameters['t2_range'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>T3</td>
                                    <td>{{ $latestParameters['t3_range'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>T4</td>
                                    <td>{{ $latestParameters['t4_range'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>Steam</td>
                                    <td>{{ $latestParameters['steam'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>Feed Rate</td>
                                    <td>{{ $latestParameters['feed_rate'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>DSCG Rate</td>
                                    <td>{{ $latestParameters['dscg_rate'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>Bag Wt</td>
                                    <td>{{ $latestParameters['bag_weight'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>Grade/CTC</td>
                                    <td>{{ $latestParameters['grade_ctc'] ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </section>

                    <section class="register-box">
                        <table class="register-table param-table">
                            <tbody>
                                <tr class="small-note-row">
                                    <td>Kiln Speed</td>
                                    <td>{{ $latestParameters['kiln_speed'] ?? '' }}</td>
                                </tr>
                                <tr class="small-note-row">
                                    <td>Cooler Rotary Speed</td>
                                    <td>{{ $latestParameters['cooler_rotary_speed'] ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </section>

                    <section class="register-box">
                        <div class="box-title">Feed Moisture</div>
                        <table class="register-table moisture-print-table">
                            <thead>
                                <tr>
                                    <th colspan="2">Time</th>
                                    <th>H2O</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($moistureSummary as $idx => $row)
                                <tr>
                                    <td class="sample-col">{{ $row['sample_label'] }}</td>
                                    <td class="value-col">{{ $row['h2o'] !== null ? number_format($row['h2o'], 2) : '' }}</td>
                                    @if($idx === 0)
                                    <td class="avg-col" rowspan="{{ max(1, $moistureSummary->count()) }}">
                                        <span class="avg-label">Average</span>
                                        {{ $moistureAverage !== null ? number_format($moistureAverage, 2) : '' }}
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>

                    <section class="register-box">
                        <table class="register-table">
                            <thead>
                                <tr>
                                    <th>Shift</th>
                                    <th>Input</th>
                                    <th>Output</th>
                                    <th>Yield %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shiftSummary as $row)
                                <tr>
                                    <td>{{ $row['shift'] }}</td>
                                    <td>{{ $row['inputKg'] }}</td>
                                    <td>{{ $row['outputKg'] }}</td>
                                    <td>{{ $row['yieldPct'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>

                    <section class="register-box">
                        <table class="register-table param-table" style="height: 100%;">
                            <tbody>
                                @php $opRow = $operatorRows->first(); @endphp
                                <tr>
                                    <td style="border:none; font-size: 11px; width: 35%; background: none !important; border-bottom: 1px solid transparent;">OPERATORS :</td>
                                    <td style="border:none; font-size: 14px; font-weight: 900; text-align: center; background: none !important; border-bottom: 1px solid transparent;">{{ $latestParameters['kiln_id'] ?? 'Kiln' }} - {{ $opRow ? \Carbon\Carbon::parse($opRow['date'])->format('d/m/y') : '' }}</td>
                                </tr>
                                <tr>
                                    <td style="border:none; background: none !important; border-bottom: 1px solid transparent;">SHIFT 1</td>
                                    <td style="border:none; text-align: center; font-family: 'Brush Script MT', cursive, sans-serif; font-size: 15px; background: none !important; border-bottom: 1px solid transparent; color: #1a365d;">{{ $opRow['shift_1'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td style="border:none; background: none !important; border-bottom: 1px solid transparent;">SHIFT 2</td>
                                    <td style="border:none; text-align: center; font-family: 'Brush Script MT', cursive, sans-serif; font-size: 15px; background: none !important; border-bottom: 1px solid transparent; color: #1a365d;">{{ $opRow['shift_2'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td style="border:none; background: none !important; border-bottom: 1px solid transparent;">SHIFT 3</td>
                                    <td style="border:none; text-align: center; font-family: 'Brush Script MT', cursive, sans-serif; font-size: 15px; background: none !important; border-bottom: 1px solid transparent; color: #1a365d;">{{ $opRow['shift_3'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td style="border:none; background: none !important;">INCHARGE :</td>
                                    <td style="border:none; text-align: center; font-family: 'Brush Script MT', cursive, sans-serif; font-size: 15px; background: none !important; color: #1a365d;">{{ $opRow['incharge'] ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </section>

                </div>{{-- end left stack --}}

                {{-- Feed + Discharge SIDE BY SIDE --}}
                <div class="feed-discharge-wrap">

                    {{-- KILN FEED --}}
                    <section class="register-box">
                        <div class="box-title">Kiln Feed Details</div>
                        <table class="register-table feed-table">
                            <thead>
                                <tr>
                                    <th>Sl.No</th>
                                    <th>Lot No</th>
                                    <th>Bag No</th>
                                    <th>Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $feedCount = 0; @endphp
                                @forelse($feedRows as $index => $row)
                                @php $feedCount++; @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td style="white-space: nowrap;">{{ $value($row,'lot_no') }}</td>
                                    <td>{{ $value($row,'bag_no') }}</td>
                                    <td>{{ $value($row,'qty') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4">No kiln feed details</td>
                                </tr>
                                @endforelse
                                @for($i = $feedCount; $i < $FEED_MIN_ROWS; $i++)
                                    <tr class="blank-row">
                                    <td>&nbsp;</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    </tr>
                                    @endfor
                            </tbody>
                        </table>
                    </section>

                    {{-- DISCHARGE --}}
                    <section class="register-box">
                        <div class="box-title">Discharge Bag Details</div>
                        <table class="register-table discharge-table">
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
                                @php $dischargeCount = 0; @endphp
                                @forelse($dischargeRows as $row)
                                @php $dischargeCount++; @endphp
                                <tr>
                                    <td>{{ $value($row,'bag_no') }}</td>
                                    <td>{{ $value($row,'time_in') }}</td>
                                    <td>{{ $value($row,'time_out') }}</td>
                                    <td>{{ $value($row,'weight') }}</td>
                                    <td>{{ $value($row,'mbd') }}</td>
                                    <td>{{ $value($row,'ctc') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6">No discharge bag details</td>
                                </tr>
                                @endforelse

                                @if($dischargeRows->isNotEmpty())
                                <tr class="discharge-total">
                                    <td colspan="3" class="text-left">Total</td>
                                    <td>{{ number_format($dischargeSummary['weight_total'], 2) }}</td>
                                    <td>{{ number_format($dischargeSummary['mbd_total'], 3) }}</td>
                                    <td>{{ number_format($dischargeSummary['ctc_total'], 2) }}</td>
                                </tr>
                                @php $dischargeCount++; @endphp
                                @endif

                                @for($i = $dischargeCount; $i < $FEED_MIN_ROWS; $i++)
                                    <tr class="blank-row">
                                    <td>&nbsp;</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    </tr>
                                    @endfor
                            </tbody>
                        </table>
                    </section>

                </div>{{-- end feed-discharge-wrap --}}

            </div>{{-- end bottom section --}}

        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 300);
        });
    </script>
</body>

</html>