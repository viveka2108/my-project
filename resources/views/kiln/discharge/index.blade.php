@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
    <div class="kl-head">
        <div class="kl-title"><i class="fa-solid fa-box-open"></i> Discharge Bag Details</div>
        <a class="kl-btn primary" href="{{ route('kiln.discharge.add') }}"><i class="fa-solid fa-plus"></i> Add Discharge Bag</a>
    </div>

    <div class="kl-table-wrap">
        <table class="kl-table display nowrap" id="kilnDischargeListTable">
            <thead>
                <tr>
                    <th>Lot No</th>
                    <th>Bag No</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>MBD</th>
                    <th>CTC</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dischargeRows as $row)
                <tr>
                    <td><strong>{{ $row['lot_no'] ?? '' }}</strong></td>
                    <td><strong>{{ $row['bag_no'] ?? '' }}</strong></td>
                    <td>{{ $row['time_in'] ?? '' }}</td>
                    <td>{{ $row['time_out'] ?? '' }}</td>
                    <td>
                        @if(isset($row['mbd']) && $row['mbd'] !== '')
                            {{ $row['mbd'] }}
                        @else
                            <span style="color:#94a3b8;font-size:0.7rem;">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if(isset($row['ctc']) && $row['ctc'] !== '')
                            {{ $row['ctc'] }}
                        @else
                            <span style="color:#94a3b8;font-size:0.7rem;">N/A</span>
                        @endif
                    </td>
                    <td style="display:flex; flex-wrap:nowrap; gap:6px; align-items:center;">
                        <a href="{{ route('kiln.tag', $row['id']) }}" class="tbl-icon-btn tbl-view" target="_blank" title="Print Tag"><i class="fa-solid fa-print"></i></a>
                        <a href="{{ route('kiln.discharge.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.discharge.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this discharge bag?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            @if($dischargeRows->isNotEmpty())
            <tfoot>
                <tr class="kl-total">
                    <td colspan="7">Total Weight: {{ number_format(collect($dischargeRows)->sum(fn($r) => (float)($r['weight'] ?? 0)), 2) }} kg</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
