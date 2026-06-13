@extends('kiln.layout')
@section('kiln_content')
{{-- Operators --}}
        <div class="kl-section {{ $activeTab === 'operators' ? 'active' : '' }}">
            <div class="kl-head">
                <div class="kl-title"><i class="fa-solid fa-users-gear"></i> Operators</div><a class="kl-btn primary" href="{{ route('kiln.operators.add') }}"><i class="fa-solid fa-plus"></i> Add Operators</a>
            </div>
            
            <div class="kl-table-wrap">
                <table class="kl-table display nowrap" id="kilnOperatorsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Shift 1 Signature</th>
                            <th>Shift 2 Signature</th>
                            <th>Shift 3 Signature</th>
                            <th>Incharge Sign</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>@foreach($operatorRows as $row)<tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td>{{ $row['shift_1'] ?? $row['operator_1'] ?? '-' }}</td>
                            <td>{{ $row['shift_2'] ?? $row['operator_2'] ?? '-' }}</td>
                            <td>{{ $row['shift_3'] ?? $row['operator_3'] ?? '-' }}</td>
                            <td>{{ $row['incharge'] }}</td>
                            <td style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                                <a href="{{ route('kiln.operators.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.operators.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this operator row?');">@csrf @method('DELETE')<button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        
@endsection
