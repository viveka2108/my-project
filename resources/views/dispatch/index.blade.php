@extends('layout.app')

@section('title', 'Dispatch and Grade Distribution | Austro Carbon ERP')
@section('eyebrow', 'Stage 6 - Commercial')


@section('content')
<style>

    .kl-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 6px;
        box-shadow: 0 8px 24px rgba(22, 101, 52, 0.06);
        margin-bottom: 20px;
    }

    .kl-tab {
        flex: 1 1 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        border-radius: 10px;
        color: #14532d;
        background: #f8faf7;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 900;
    }

    .kl-tab:hover {
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .kl-tab.active {
        color: #fff;
        background: var(--green);
        box-shadow: 0 8px 18px rgba(22, 101, 52, 0.2);
    }

    .kl-panel {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 20px 22px;
    }

    .kl-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .kl-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f2018;
        font-size: 0.92rem;
        font-weight: 900;
    }

    .kl-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 11px 20px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
        text-decoration: none;
    }

    .kl-add-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    .kl-table-wrap {
        overflow-x: auto;
        border: 1px solid #e0ead8;
        border-radius: 10px;
    }

    .kl-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
        font-size: 0.78rem;
    }

    .kl-table th {
        padding: 10px 14px;
        background: var(--green);
        color: #fff;
        text-align: left;
        font-size: 0.62rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .kl-table td {
        padding: 10px 14px;
        border-bottom: 1px solid #f0f5ee;
        color: #1b2d20;
        font-weight: 650;
        white-space: nowrap;
    }

    .kl-table tbody tr:nth-child(odd) td {
        background: #fdfefc;
    }

    .kl-table tbody tr:hover td {
        background: #ecf5e9;
    }

    .kl-table td input {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #c5dcc0;
        border-radius: 6px;
        padding: 6px 8px;
        font-size: 0.75rem;
    }

    .status-pill {
        display: inline-flex;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.62rem;
        font-weight: 900;
    }

    .pill-ready {
        background: #dcfce7;
        color: #166534;
    }

    .pill-pend {
        background: #fef9c3;
        color: #854d0e;
    }

    .kl-tbl-btn {
        border: 0;
        border-radius: 8px;
        cursor: pointer;
        padding: 6px 10px;
        font-size: 0.72rem;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }

    .kl-tbl-del {
        background: #fee2e2;
        color: #991b1b;
    }

    .kl-tbl-view {
        background: #e0f2fe;
        color: #0369a1;
    }

    .kl-tbl-edit {
        background: #fef3c7;
        color: #d97706;
    }

    .kl-empty {
        text-align: center;
        color: #8aab80;
        padding: 28px;
    }

    /* Form Styles */
    .kl-form {
        max-width: 1200px;
        margin: 0 auto;
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .kl-form-head {
        background: var(--green);
        padding: 18px 26px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-form-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        flex-shrink: 0;
    }

    .kl-form-head h3 {
        font-size: 0.98rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }

    .kl-form-head p {
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 4px 0 0;
    }

    .kl-form-body {
        padding: 26px;
    }

    .kl-form-section {
        margin-bottom: 24px;
    }

    .kl-form-section-label {
        font-size: 0.62rem;
        font-weight: 800;
        color: #9aba91;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kl-form-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5f0e0;
    }

    .kl-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .kl-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        color: #3d5e3f;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px;
    }

    .kl-field input,
    .kl-field select {
        width: 100%;
        box-sizing: border-box;
        border: 1.5px solid #d1e8cc;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #1b2d20;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        appearance: auto;
    }

    .kl-field input:focus,
    .kl-field select:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12);
    }

    .kl-field input[readonly] {
        background: #f4f8f2;
        color: #49604d;
        border-color: #dbe8d7;
        cursor: not-allowed;
    }

    .kl-form-footer {
        padding: 18px 26px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .kl-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 11px 24px;
        cursor: pointer;
        transition: opacity 0.2s;
        box-shadow: 0 4px 14px rgba(47, 97, 48, 0.28);
    }

    .kl-btn-submit:hover {
        opacity: 0.88;
    }

    .kl-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        color: #6b7280;
        border: 1.5px solid #d1d5db;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .kl-btn-cancel:hover {
        background: #f3f4f6;
        color: #374151;
    }

    .kl-check-row {
        display: flex !important;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 10px;
        border: 1px solid #d1e8cc;
        border-radius: 10px;
        background: #fff;
        color: #1b2d20 !important;
        font-size: 0.8rem !important;
        font-weight: 800 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        cursor: pointer;
    }

    .kl-check-row input {
        width: 16px;
        height: 16px;
        padding: 0;
        cursor: pointer;
    }

    /* Inline toggle support */
    .qc-inline-form {
        display: none;
        margin-bottom: 24px;
    }

    .qc-inline-form.open {
        display: block;
    }
</style>


<div class="kl-page">

<div class="kl-panel">
    <div class="kl-head">
        <div class="kl-title">
            <i class="fa-solid fa-truck-fast"></i> Dispatch Register
        </div>
        <a class="kl-add-btn" href="{{ route('dispatch.create') }}">
            <i class="fa-solid fa-plus"></i> Add Dispatch
        </a>
    </div>

    <div class="kl-table-wrap">
        <table class="kl-table" id="dispatchTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Country</th>
                    <th>Container</th>
                    <th>Grade</th>
                    <th>Lot</th>
                    <th>Bags</th>
                    <th>Weight</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dispatchOrders as $order)
                <tr>
                    <td>{{ date('d-m-Y', strtotime($order['dispatch_date'])) }}</td>
                    <td><strong>{{ $order['customer_name'] }}</strong></td>
                    <td>{{ $order['customer_country'] }}</td>
                    <td><strong>{{ $order['container_number'] }}</strong></td>
                    <td>{{ $order['product_grade'] }}</td>
                    <td>{{ $order['lot_numbers'] }}</td>
                    <td>{{ $order['bag_count'] ?? '-' }}</td>
                    <td>{{ number_format((float) $order['total_weight_kg'], 2) }} kg</td>
                    <td>
                        <span class="status-pill {{ ($order['dispatch_status'] ?? '') === 'Dispatched' ? 'pill-ready' : 'pill-pend' }}">
                            {{ $order['dispatch_status'] ?? 'Ready for Loading' }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('dispatch.destroy', $order['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="kl-tbl-btn kl-tbl-del" type="submit">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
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
        $('#dispatchTable').DataTable(dtConfig);
    });
</script>
@endsection
