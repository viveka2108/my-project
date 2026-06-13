@extends('layout.app')

@section('title', $masterConfig['name'] . ' | Austro Carbon ERP')
@section('eyebrow', 'Master Configuration')
@section('header_title', $masterConfig['name'])

@section('content')
<style>
    .kl-table th, .kl-table td {
        padding: 18px 24px !important;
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
        font-size: 1rem;
        font-weight: 900;
    }
    .kl-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--green);
        color: #fff !important;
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
</style>
<div class="kl-page" style="padding:22px; width:100%; margin:0 auto;">
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title"><i class="fa-solid fa-table"></i> {{ $masterConfig['name'] }} Table</div>
            <a href="{{ route('masters.create', $masterKey) }}" class="kl-add-btn">
                <i class="fa-solid fa-plus"></i> Add {{ str_replace(' Master', '', $masterConfig['name']) }}
            </a>
        </div>

        <div class="kl-table-wrap">
            <table class="kl-table" id="masterTable">
                <thead>
                <tr>
                    <th>S.No</th>
                    @foreach($masterConfig['table_columns'] as $column)
                    <th>{{ ucwords(str_replace('_', ' ', $column)) }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @foreach($masterConfig['table_columns'] as $column)
                    <td>
                        @if($column === 'logo' && $record->{$column})
                        <img src="{{ asset('storage/' . $record->{$column}) }}" alt="Logo" class="master-logo">
                        @elseif($column === 'is_active' || $column === 'status')
                        @php($statusValue = $column === 'is_active' ? ($record->{$column} ? 'Active' : 'Inactive') : ($record->{$column} ?? 'Active'))
                        <span class="{{ $statusValue === 'Active' ? 'status-ready-badge' : 'status-hold-badge' }}">
                            {{ $statusValue }}
                        </span>
                        @elseif($column === 'start_time' || $column === 'end_time')
                        {{ $record->{$column} ? \Carbon\Carbon::parse($record->{$column})->format('h:i A') : '-' }}
                        @else
                        {{ $record->{$column} }}
                        @endif
                    </td>
                    @endforeach
                    <td>
                        <div style="display:flex;gap:5px;">
                            <a href="{{ route('masters.edit', [$masterKey, $record->id]) }}" class="tbl-btn tbl-view" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('masters.destroy', [$masterKey, $record->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this record?');"
                                style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button class="tbl-btn tbl-del" type="submit" title="Delete">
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
        if (!$.fn.DataTable || $.fn.DataTable.isDataTable('#masterTable')) {
            return;
        }

        $('#masterTable').DataTable({
            responsive: true,
            paging: true,
            autoWidth: false,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
            language: {
                emptyTable: 'No records added yet. Click the add button to create the first record.',
                search: '',
                searchPlaceholder: 'Search records…',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                paginate: {
                    previous: '<i class="fa-solid fa-chevron-left" style="font-size:0.6rem; margin-right:4px;"></i> Previous',
                    next: 'Next <i class="fa-solid fa-chevron-right" style="font-size:0.6rem; margin-left:4px;"></i>'
                }
            },
            columnDefs: [{
                orderable: false,
                searchable: false,
                targets: [0, -1]
            }]
        });
    });
</script>
@endsection
