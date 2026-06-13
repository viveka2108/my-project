@extends('layout.app')

@section('title', 'Grade Distribution | Austro Carbon ERP')
@section('eyebrow', 'Stage 6 - Commercial')

@section('content')
<style>
    .kl-page { padding: 22px; min-height: calc(100vh - 80px); background: linear-gradient(180deg,#f4f8f4 0%,#eaf1ea 100%); display:flex; flex-direction:column; gap:18px; }
    .kl-panel { background: #fff; border: 1px solid #d8ecd4; border-radius: 14px; padding: 20px 22px; }
    .kl-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .kl-title { display: flex; align-items: center; gap: 8px; color: #0f2018; font-size: 0.92rem; font-weight: 900; }
    .kl-add-btn { display: inline-flex; align-items: center; gap: 7px; background: var(--green); color: #fff; border: none; border-radius: 10px; font-size: 0.8rem; font-weight: 700; padding: 11px 20px; cursor: pointer; transition: opacity 0.2s, transform 0.15s; text-decoration: none; }
    .kl-add-btn:hover { opacity: 0.88; transform: translateY(-1px); }
    .kl-table-wrap { overflow-x: auto; border: 1px solid #e0ead8; border-radius: 10px; }
    .kl-table { width: 100%; min-width: 820px; border-collapse: collapse; font-size: 0.78rem; }
    .kl-table th { padding: 10px 14px; background: var(--green); color: #fff; text-align: left; font-size: 0.62rem; font-weight: 900; letter-spacing: 0.08em; text-transform: uppercase; white-space: nowrap; }
    .kl-table td { padding: 10px 14px; border-bottom: 1px solid #f0f5ee; color: #1b2d20; font-weight: 650; white-space: nowrap; }
    .kl-table tbody tr:nth-child(odd) td { background: #fdfefc; }
    .kl-table tbody tr:hover td { background: #ecf5e9; }
    .kl-tbl-btn { border: 0; border-radius: 8px; cursor: pointer; padding: 6px 10px; font-size: 0.72rem; font-weight: 900; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; }
    .kl-tbl-del { background: #fee2e2; color: #991b1b; }
    .kl-tbl-view { background: #e0f2fe; color: #0369a1; }
    .kl-tbl-edit { background: #fef3c7; color: #d97706; }
</style>

<div class="kl-page">
<div class="kl-panel">
    <div class="kl-head">
        <div class="kl-title">
            <i class="fa-solid fa-table-cells"></i> Grade Distribution
        </div>
        <a class="kl-add-btn" href="{{ route('grade.create') }}">
            <i class="fa-solid fa-plus"></i> Add Grade Distribution
        </a>
    </div>

{{-- ── DATA TABLE ──────────────────────────────────────────────── --}}
<div class="kl-table-wrap">
    <table class="kl-table" id="gradeTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Lot No</th>
                <th>Bag No</th>
                <th>MC%</th>
                <th>AD</th>
                <th>CTC</th>
                <th>Chemist</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receiptRows as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                    <td><strong>{{ $row['lot_no'] ?? '–' }}</strong></td>
                    <td>{{ $row['bag_no'] }}</td>
                    <td>{{ $row['mc_pct'] ?? '–' }}</td>
                    <td style="font-weight: 800; color: #15803d;">{{ $row['ad_gl'] ?? '–' }}</td>
                    <td style="font-weight: 800; color: #15803d;">{{ $row['ctc_pct'] ?? '–' }}</td>
                    <td>{{ $row['chemist_name'] ?: '–' }}</td>
                    <td>
                        <div style="display:flex;justify-content:center;gap:5px;flex-wrap:nowrap;">
                            <a class="kl-tbl-btn kl-tbl-view" href="{{ route('grade.view', ['id' => $row['id']]) }}" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a class="kl-tbl-btn kl-tbl-edit" href="{{ route('grade.edit', ['id' => $row['id']]) }}" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('grade.destroy', $row['id']) }}" onsubmit="return confirm('Delete this receipt?');" style="margin:0;">
                                @csrf @method('DELETE')
                                <button class="kl-tbl-btn kl-tbl-del" type="submit" title="Delete"><i class="fa-solid fa-trash"></i></button>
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
        const dtConfig = {
            responsive: true,
            paging: true,
            autoWidth: false,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>'
        };
        $('#gradeTable').DataTable(dtConfig);
    });
</script>
@endsection
