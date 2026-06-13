@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
    <div class="kl-head">
        <div class="kl-title"><i class="fa-solid fa-comments"></i> Shift Remarks</div>
        <a class="kl-btn primary" href="{{ route('kiln.remarks.add') }}"><i class="fa-solid fa-plus"></i> Add Remark</a>
    </div>

    <div class="kl-table-wrap">
        <table class="kl-table display nowrap" id="kilnRemarksTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Shift</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($remarkRows as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                    <td>{{ $row['shift'] }}</td>
                    <td>{{ $row['notes'] }}</td>
                    <td style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                        <a href="{{ route('kiln.remarks.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.remarks.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this remark?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
