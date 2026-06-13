@extends('kiln.layout')
@section('kiln_content')
{{-- Parameters --}}
        <div class="kl-section {{ $activeTab === 'parameters' ? 'active' : '' }}">
            <div class="kl-head">
                <div class="kl-title"><i class="fa-solid fa-sliders"></i> Process Parameters</div><a class="kl-btn primary" href="{{ route('kiln.parameters.add') }}"><i class="fa-solid fa-plus"></i> Add Parameters</a>
            </div>
            
            <div class="kl-table-wrap">
                <table class="kl-table display nowrap" id="kilnParamsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Kiln</th>
                            <th>T1</th>
                            <th>T2</th>
                            <th>T3</th>
                            <th>T4</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parameterRows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td><span class="kl-badge">{{ $row['kiln_id'] }}</span></td>
                            <td>{{ $row['t1_range'] }}</td>
                            <td>{{ $row['t2_range'] }}</td>
                            <td>{{ $row['t3_range'] }}</td>
                            <td>{{ $row['t4_range'] }}</td>
                            <td style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                                <a href="{{ route('kiln.parameters.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.parameters.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this parameter row?');">@csrf @method('DELETE')<button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        
@endsection
