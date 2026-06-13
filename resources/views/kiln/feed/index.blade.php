@extends('kiln.layout')
@section('kiln_content')
{{-- Feed --}}
        <div class="kl-section active">
            <div class="kl-head">
                <div class="kl-title"><i class="fa-solid fa-truck-loading"></i> Kiln Feed Details</div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;"><a class="kl-btn secondary" href="{{ route('kiln.view', ['tab' => 'feed']) }}"><i class="fa-solid fa-eye"></i> View Register</a><a class="kl-btn primary" href="{{ route('kiln.feed.add') }}"><i class="fa-solid fa-plus"></i> Add Feed Detail</a></div>
            </div>
            
            @php $feedTotalKg = collect($feedRows)->sum(fn($r) => (float)($r['total_feed_kg'] ?? $r['qty'] ?? 0)); @endphp
            <div class="kl-table-wrap">
                <table class="kl-table display nowrap" id="kilnFeedListTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Kiln</th>
                            <th>Lot No</th>
                            <th>Bag No</th>
                            <th>Qty (kg)</th>
                            <th>Total Feed Kg</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feedRows as $row) @php $qty=(float)($row['qty']??0); $total=(float)($row['total_feed_kg']??$qty); @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td>{{ $row['shift'] }}</td>
                            <td><span class="kl-badge">{{ $row['kiln_id'] }}</span></td>
                            <td>{{ $row['lot_no'] }}</td>
                            <td>{{ $row['bag_no'] }}</td>
                            <td class="accent">{{ number_format($qty, 2) }}</td>
                            <td style="font-weight:900;color:#064e3b;">{{ number_format($total, 2) }} kg</td>
                            <td>{{ $row['remarks'] ?: '-' }}</td>
                            <td>
                                <div style="display:flex; flex-wrap:nowrap; gap:5px; align-items:center;">
                                    <a class="tbl-icon-btn tbl-view" href="{{ route('kiln.view', ['tab' => 'feed', 'focus_id' => $row['id']]) }}" title="View"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('kiln.feed.edit', $row['id']) }}" class="tbl-icon-btn tbl-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <form style="margin:0; display:inline-block;" method="POST" action="{{ route('kiln.feed-details.destroy', ['id' => $row['id'], 'date' => $selectedDate]) }}" onsubmit="return confirm('Delete this feed row?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tbl-icon-btn tbl-del" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>@if($feedRows->isNotEmpty())<tfoot>
                        <tr class="kl-total">
                            <td colspan="5">Total</td>
                            <td>{{ number_format(collect($feedRows)->sum(fn($r) => (float)($r['qty'] ?? 0)), 2) }} kg</td>
                            <td>{{ number_format($feedTotalKg, 2) }} kg</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>@endif
                </table>
            </div>
        </div>

        
@endsection
