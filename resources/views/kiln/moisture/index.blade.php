@extends('kiln.layout')
@section('kiln_content')
{{-- Moisture --}}
        <div class="kl-section {{ $activeTab === 'moisture' ? 'active' : '' }}">
            <div class="kl-head">
                <div class="kl-title"><i class="fa-solid fa-droplet"></i> Feed Moisture</div><a class="kl-btn primary" href="{{ route('kiln.moisture.add') }}"><i class="fa-solid fa-plus"></i> Add Moisture</a>
            </div>
            
            <div class="moisture-average-card">
                <span>Average Feed Moisture</span>
                <strong>{{ $moistureAverage !== null ? number_format($moistureAverage, 2) . '%' : '-' }}</strong>
            </div>
            <div class="kl-table-wrap moisture-summary-table">
                <table class="kl-table display nowrap" id="kilnMoistureTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Sample</th>
                            <th>Time</th>
                            <th>Feed Moisture %</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($moistureSummary as $summary)
                        @php $row = $moistureRows->firstWhere('shift', $summary['shift']); @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</td>
                            <td>{{ $summary['shift'] }}</td>
                            <td>{{ $summary['sample_label'] }}</td>
                            <td>{{ $summary['time'] ?: '-' }}</td>
                            <td>{{ $summary['h2o'] !== null ? number_format($summary['h2o'], 2) : '-' }}</td>
                            <td style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                                @if($row)
                                <a href="{{ route('kiln.moisture.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.moisture.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this moisture row?');">@csrf @method('DELETE')<button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                                @else
                                -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="kl-total">
                            <td colspan="4" style="text-align:right;">Average</td>
                            <td>{{ $moistureAverage !== null ? number_format($moistureAverage, 2) . '%' : '-' }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        
@endsection
