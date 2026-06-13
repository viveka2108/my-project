@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
<div id="feed-form" class="kl-form" style="display:block;">
                <div class="kl-form-head">
                    <div class="kl-form-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div>
                        <h3>{{ isset($isEdit) && $isEdit ? 'Edit Kiln Feed Details' : 'Kiln Feed Registration' }}</h3>
                        <p>Assign raw material lots and bags to kilns</p>
                    </div>
                </div>
                <div class="kl-form-body">
                    <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.feed-details.update', $editData->id) : route('kiln.feed-details.store') }}" id="form-feed">
                        @csrf
                        @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                        <div class="kl-form-section">
                            <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Batch Details</div>
                            <div class="kl-grid">
                                <div class="kl-field"><label>Kiln</label><select name="kiln_id">@foreach($kilns as $kiln)<option value="{{ $kiln }}" {{ old('kiln_id', $editData->kiln_id ?? '') == $kiln ? 'selected' : '' }}>{{ $kiln }}</option>@endforeach</select></div>
                                <div class="kl-field"><label>Date</label><input type="date" name="date" id="feedDate" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                                <div class="kl-field"><label>Shift</label><select name="shift" id="feedShift">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}" {{ old('shift', $editData->shift ?? '') == $shiftRow->shift_name ? 'selected' : '' }}>{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}" {{ old('shift', $editData->shift ?? '') == $shift ? 'selected' : '' }}>{{ $shift }}</option>@endforeach @endif</select></div>
                                <div class="kl-field"><label>Lot No</label><select name="lot_no" id="feedLotNo" required {{ isset($isEdit) && $isEdit ? '' : 'onchange=prefillFeedFromLot()' }}>
                                        <option value="">Select raw material lot</option>@foreach($rawMaterialLots as $lot)<option value="{{ $lot['lot_no'] }}" {{ old('lot_no', $editData->lot_no ?? '') == $lot['lot_no'] ? 'selected' : '' }}>{{ $lot['lot_no'] }} - {{ $lot['source'] }}</option>@endforeach
                                    </select></div>
                            </div>
                        </div>

                        @if(isset($isEdit) && $isEdit)
                        <div class="kl-form-section" style="margin-bottom:0;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-box"></i> Bag Details</div>
                            <div class="kl-grid cols-2">
                                <div class="kl-field"><label>Bag No</label><input type="text" name="bag_no" value="{{ old('bag_no', $editData->bag_no ?? '') }}" required></div>
                                <div class="kl-field"><label>Quantity (kg)</label><input type="number" step="0.01" name="qty" value="{{ old('qty', $editData->qty ?? '') }}" required></div>
                            </div>
                        </div>
                        @else
                        {{-- Dynamic bag table --}}
                        <div id="feedBagTableWrap" style="display:none;margin-top:14px;margin-bottom:24px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <label style="font-size:.7rem;color:#15803d;font-weight:900;text-transform:uppercase;display:flex;align-items:center;gap:6px;">
                                    <i class="fa-solid fa-boxes-stacked"></i> Bags in this Lot
                                </label>
                                <label style="font-size:.68rem;color:#14532d;font-weight:700;display:flex;align-items:center;gap:5px;cursor:pointer;">
                                    <input type="checkbox" id="feedSelectAll" checked onchange="toggleAllFeedBags()" style="width:auto;accent-color:#16a34a;"> Select All
                                </label>
                            </div>
                            <div style="overflow-x:auto;border:1px solid #bbf7d0;border-radius:10px;">
                                <table class="kl-table" style="min-width:auto;" id="feedBagTable">
                                    <thead>
                                        <tr>
                                            <th style="width:40px;text-align:center;">âœ“</th>
                                            <th>Bag No</th>
                                            <th>Weight (kg)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="feedBagRows"></tbody>
                                    <tfoot>
                                        <tr class="kl-total">
                                            <td colspan="2" style="text-align:right;">Selected Total</td>
                                            <td id="feedBagTotal" style="font-weight:900;color:#064e3b;">0.00 kg</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @endif

                        <div class="kl-form-section" style="margin-bottom:0;margin-top:{{ isset($isEdit) && $isEdit ? '20px' : '0' }};">
                            <div class="kl-form-section-label"><i class="fa-solid fa-comment-dots"></i> Additional Info</div>
                            <div class="kl-grid cols-3">
                                <div class="kl-field" style="grid-column:span 3;"><label>Remarks</label><input type="text" name="remarks" value="{{ old('remarks', $editData->remarks ?? '') }}"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="kl-form-footer">
                    <button type="submit" form="form-feed" class="kl-btn-submit" id="feedSubmitBtn" {{ isset($isEdit) && $isEdit ? '' : 'disabled' }}><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Feed Detail</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.feed.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
</div>
@endsection
