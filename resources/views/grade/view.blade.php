@extends('layout.app')

@section('title', 'Grade Distribution Report | Austro Carbon ERP')

@section('content')
<style>
    .kl-page {
        padding: 24px;
    }

    .kl-panel {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 8px 24px rgba(22, 101, 52, 0.06);
    }

    .kl-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .kl-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f2018;
        font-size: 1.1rem;
        font-weight: 900;
    }

    .kl-actions {
        display: flex;
        gap: 12px;
    }

    .kl-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: none;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 11px 20px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
        text-decoration: none;
    }

    .kl-btn-back {
        background: #f4f6f4;
        color: #27442b;
        border: 1px solid #d8ecd4;
    }

    .kl-btn-print {
        background: var(--green);
        color: #fff;
        box-shadow: 0 4px 14px rgba(28, 122, 57, 0.22);
    }

    .kl-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .kl-table-wrap {
        overflow-x: auto;
        border: 1px solid #e0ead8;
        border-radius: 10px;
    }

    .kl-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        font-size: 0.8rem;
    }

    .kl-table th {
        padding: 12px 14px;
        background: var(--green);
        color: #fff;
        text-align: center;
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(255, 255, 255, 0.15);
        white-space: nowrap;
    }

    .kl-table td {
        padding: 12px 14px;
        border: 1px solid #f0f5ee;
        color: #1b2d20;
        font-weight: 650;
        text-align: center;
        white-space: nowrap;
    }

    .kl-table tbody tr:nth-child(odd) td {
        background: #fdfefc;
    }

    .kl-table tbody tr:hover td {
        background: #ecf5e9;
    }

    .col-val {
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700;
        color: #1a3a22;
    }

    .col-dash {
        color: #b0c8b0;
    }

    @media print {
        @page { size: landscape; margin: 10mm; }
        body, html { background: #fff !important; }
        .ds-sidebar, .ds-topbar, .kl-actions { display: none !important; }
        .kl-page { padding: 0 !important; }
        .kl-panel { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
</style>

<div class="kl-page">
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title">
                <i class="fa-solid fa-table-cells"></i> Grade Distribution Report
            </div>
            <div class="kl-actions">
                <a href="{{ route('dispatch.grade') }}" class="kl-btn kl-btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Back to List
                </a>
                <button class="kl-btn kl-btn-print" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print Report
                </button>
            </div>
        </div>

        <div class="kl-table-wrap">
            <table class="kl-table sheet-table">
                <thead>
                    <tr>
                        <th rowspan="2">Date</th>
                        <th rowspan="2">Bag No</th>
                        <th colspan="7" style="background: #155f2c; letter-spacing: 0.15em;">PSD</th>
                        <th rowspan="2">Platelet</th>
                        <th rowspan="2">Total Ash</th>
                        <th rowspan="2">Sand</th>
                        <th rowspan="2">Ash</th>
                        <th rowspan="2">BPH</th>
                        <th rowspan="2">pH</th>
                        <th rowspan="2">IV</th>
                        <th rowspan="2">Chemist</th>
                    </tr>
                    <tr>
                        <th style="background: #2e8b4a;">+6</th>
                        <th style="background: #2e8b4a;">6 X 8</th>
                        <th style="background: #2e8b4a;">8 X 10</th>
                        <th style="background: #2e8b4a;">10 X 12</th>
                        <th style="background: #2e8b4a;">12 X 14</th>
                        <th style="background: #2e8b4a;">-14</th>
                        <th style="background: #2e8b4a;">-12</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rows     = isset($receipt[0]) ? $receipt : [$receipt];
                        $prevDate = null;
                    @endphp

                    @foreach($rows as $row)
                    @php
                        $dateStr  = \Carbon\Carbon::parse($row['date'])->format('d/m/y');
                        $showDate = ($dateStr !== $prevDate);
                        $prevDate = $dateStr;
                    @endphp
                    <tr>
                        <td>{{ $showDate ? $dateStr : '"' }}</td>
                        <td style="color: #b91c1c;"><strong>{{ $row['bag_no'] }}</strong></td>

                        @foreach(['plus_6','size_6x8','size_8x10','size_10x12','size_12x14','minus_14','minus_12'] as $key)
                        <td class="{{ !empty($row[$key]) && $row[$key] != '0' ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row[$key]) && $row[$key] != '0' ? $row[$key] : '–' }}
                        </td>
                        @endforeach

                        <td class="{{ !empty($row['platelet']) ? 'col-val' : 'col-dash' }}" style="color: var(--green);">
                            {{ !empty($row['platelet']) ? $row['platelet'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['total_ash']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['total_ash']) ? $row['total_ash'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['sand']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['sand']) ? $row['sand'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['ash']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['ash']) ? $row['ash'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['bph']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['bph']) ? $row['bph'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['ph']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['ph']) ? $row['ph'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['iv']) ? 'col-val' : 'col-dash' }}">
                            {{ !empty($row['iv']) ? $row['iv'] : '–' }}
                        </td>
                        <td class="{{ !empty($row['chemist_name']) ? '' : 'col-dash' }}" style="font-style: italic; color: #2a2a6e;">
                            {{ !empty($row['chemist_name']) ? $row['chemist_name'] : '–' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
