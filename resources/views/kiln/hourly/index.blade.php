@extends('kiln.layout')
@section('kiln_content')
{{-- Hourly --}}
        <div class="kl-section {{ $activeTab === 'hourly' ? 'active' : '' }}">
            <div class="kl-head">
                <div class="kl-title"><i class="fa-solid fa-clock"></i> Hourly Kiln Log</div>
                <a class="kl-btn primary" href="{{ route('kiln.hourly.add') }}"><i class="fa-solid fa-plus"></i> Add Hourly Row</a>
            </div>
            
            <div class="kl-table-wrap">
                <table class="kl-table display nowrap" id="kilnHourlyTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Time</th>
                            <th>Kiln</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hourlyRows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td>{{ $row['shift'] }}</td>
                            <td>{{ $row['time'] }}</td>
                            <td><span class="kl-badge">{{ $row['kiln_id'] }}</span></td>
                            <td style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                                <a href="{{ route('kiln.hourly.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.hourly.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this hourly row?');">@csrf @method('DELETE')<button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        
@endsection
