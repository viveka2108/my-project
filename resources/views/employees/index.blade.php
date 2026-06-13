@extends('layout.app')
@section('title', 'Employees' . (env('WEBSITE_NAME') ? ' - ' . env('WEBSITE_NAME') : ''))
@section('content')
<style>
    /* METRICS */
    .kl-metrics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .kl-metric {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 13px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .kl-metric:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(28, 122, 57, 0.1);
    }

    .kl-metric-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        flex-shrink: 0;
    }

    .kl-metric-icon.green {
        background: var(--green);
    }

    .kl-metric-icon.blue {
        background: var(--green);
    }

    .kl-metric-icon.amber {
        background: var(--green);
    }

    .kl-metric-icon.red {
        background: var(--green);
    }

    .kl-metric-label {
        font-size: 0.6rem;
        font-weight: 800;
        color: #7a9480;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        margin-bottom: 3px;
    }

    .kl-metric-value {
        font-size: 1.3rem;
        font-weight: 900;
        color: #0f2018;
    }

    /* Row number index */
    .row-idx {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        background: #e8f5e8;
        border-radius: 50%;
        font-size: 0.68rem;
        font-weight: 800;
        color: var(--green);
    }

    /* Avatar + name cell */
    .emp-name-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .emp-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #e8f5ec;
        color: #1c5e33;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 900;
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .emp-name {
        font-weight: 800;
        color: #0f2318;
        font-size: 0.75rem;
    }

    .emp-desig {
        font-size: 0.64rem;
        color: #4a6855;
    }

    .emp-id-badge {
        display: inline-block;
        background: #e8f5e8;
        color: var(--green);
        border: 1px solid #c8e6c8;
        border-radius: 6px;
        padding: 2px 7px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        font-family: monospace;
    }

    /* Toggle switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 30px;
        height: 16px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: #cdd8d2;
        border-radius: 20px;
        transition: 0.2s;
    }

    .toggle-slider::before {
        content: '';
        position: absolute;
        width: 10px;
        height: 10px;
        left: 3px;
        bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: 0.2s;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .toggle-switch input:checked+.toggle-slider {
        background: #2e9e52;
    }

    .toggle-switch input:checked+.toggle-slider::before {
        transform: translateX(14px);
    }

    .status-msg {
        font-size: 0.64rem;
        font-weight: 600;
        margin-left: 6px;
    }

    /* Compact Green Edit button (Matching GRN own material edit button) */
    .btn-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        background: #f0faf0;
        border: 1px solid #c8e6c8;
        border-radius: 7px;
        color: var(--green);
        cursor: pointer;
        font-size: 0.74rem;
        text-decoration: none;
        transition: background 0.2s;
    }

    .btn-edit:hover {
        background: #d4ecd4;
    }

    /* Action row container */
    .action-row {
        display: flex;
        gap: 6px;
        align-items: center;
        justify-content: center;
    }

    /* Compact Red Delete button */
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        background: #fff0f0;
        border: 1px solid #f5c6c6;
        border-radius: 7px;
        color: #c0392b;
        cursor: pointer;
        font-size: 0.74rem;
        transition: background 0.2s;
    }

    .btn-delete:hover {
        background: #ffe0e0;
    }

    /* DataTables overrides */
    div.dataTables_wrapper div.dataTables_filter input,
    div.dataTables_wrapper div.dataTables_length select {
        border: 1px solid #d8ecd4;
        border-radius: 8px;
        padding: 6px 10px;
        outline: none;
        font-size: 0.78rem;
    }

    div.dataTables_wrapper div.dataTables_info,
    div.dataTables_wrapper div.dataTables_paginate {
        font-size: 0.78rem;
        color: #4a6855;
    }

    .kl-dt-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        padding: 0 0 14px 0;
        gap: 10px;
    }

    .kl-dt-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        padding: 14px 14px;
        gap: 10px;
    }

    @media (max-width: 767px) {
        .kl-metrics {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="kl-page">


    {{-- Main Panel --}}
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title">
                <i class="fa-solid fa-list-check"></i>
                All Employees
            </div>
            <a href="{{ url('employees/add') }}" class="kl-add-btn">
                <i class="fa-solid fa-user-plus"></i> Add Employee
            </a>
        </div>

        <div class="kl-table-wrap">
            <table class="kl-table" id="employeesTable">
                <thead>
                    <tr>
                        <th style="width:44px;text-align:center;">#</th>
                        <th>Emp ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th style="text-align:center;width:60px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $index => $employee)
                    <tr>
                        <td style="text-align:center;"><span class="row-idx">{{ $index + 1 }}</span></td>
                        <td><span class="emp-id-badge">{{ $employee->emp_id }}</span></td>
                        <td>
                            <div>
                                <div class="emp-name">{{ $employee->name }}</div>
                                @if($employee->designation)
                                <div class="emp-desig">{{ $employee->designation }}</div>
                                @endif
                            </div>
                        </td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <label class="toggle-switch">
                                    <input type="checkbox" class="employee-status-toggle" data-id="{{ $employee->id }}" {{ ($employee->status ?? 'Active') === 'Active' ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span class="status_msg_{{ $employee->id }}"></span>
                            </div>
                        </td>
                        <td style="text-align:center;">
                            <div class="action-row">
                                <a href="{{ url('employees/add/' . $employee->id) }}" class="btn-edit" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                    data-delete-message="Are you sure you want to delete employee {{ $employee->name }}?" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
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
        const table = $('#employeesTable').DataTable({
            responsive: true,
            paging: true,
            autoWidth: false,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
            columnDefs: [{
                orderable: false,
                searchable: false,
                targets: [0, 5, 6]
            }]
        });
    });

    $(document).on('change', '.employee-status-toggle', function() {
        const employeeId = $(this).data('id');
        const status = $(this).is(':checked') ? 'Active' : 'Inactive';

        $.ajax({
            url: "{{ url('employees/status') }}/" + employeeId,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: employeeId,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    const msg = status === 'Active' ?
                        '<span class="text-success status-msg">Activated</span>' :
                        '<span class="text-danger status-msg">Inactivated</span>';
                    $('.status_msg_' + employeeId).html(msg).fadeIn().delay(1200).fadeOut();

                    // Dynamically update stats!
                    let activeCount = parseInt($('#activeCount').text()) || 0;
                    let inactiveCount = parseInt($('#inactiveCount').text()) || 0;
                    if (status === 'Active') {
                        activeCount++;
                        if (inactiveCount > 0) inactiveCount--;
                    } else {
                        if (activeCount > 0) activeCount--;
                        inactiveCount++;
                    }
                    $('#activeCount').text(activeCount);
                    $('#inactiveCount').text(inactiveCount);
                } else {
                    alert('Error updating status.');
                }
            }
        });
    });
</script>
@endsection
