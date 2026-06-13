@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
    <div id="discharge-form" class="kl-form" style="display:block;">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-box-open"></i></div>
            <div>
                <h3>{{ isset($isEdit) && $isEdit ? 'Edit Kiln Discharge Details' : 'Kiln Discharge Logging' }}</h3>
                <p>Record carbonized output bags</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.discharge.update', $editData->id) : route('kiln.discharge.store') }}" id="form-discharge">
                @csrf
                @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Base Details</div>
                    <div class="kl-grid cols-4">
                        <div class="kl-field"><label>Kiln</label><select name="kiln_id">@foreach($kilns as $kiln)<option value="{{ $kiln }}" {{ old('kiln_id', $editData->kiln_id ?? '') == $kiln ? 'selected' : '' }}>{{ $kiln }}</option>@endforeach</select></div>
                        <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                        <div class="kl-field"><label>Shift</label><select name="shift">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}" {{ old('shift', $editData->shift ?? '') == $shiftRow->shift_name ? 'selected' : '' }}>{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}" {{ old('shift', $editData->shift ?? '') == $shift ? 'selected' : '' }}>{{ $shift }}</option>@endforeach @endif</select></div>
                        <div class="kl-field"><label>Lot No</label><select name="lot_no" id="dischargeLotNo" required {{ isset($isEdit) && $isEdit ? '' : 'onchange=renderDischargeBags()' }}>
                                <option value="">Select fed lot</option>@foreach(collect($feedRowsJson ?? [])->pluck('lot_no')->unique() as $lot)<option value="{{ $lot }}" {{ old('lot_no', $editData->lot_no ?? '') == $lot ? 'selected' : '' }}>{{ $lot }}</option>@endforeach
                                @if(isset($isEdit) && $isEdit && !collect($feedRowsJson ?? [])->pluck('lot_no')->contains($editData->lot_no))
                                    <option value="{{ $editData->lot_no }}" selected>{{ $editData->lot_no }}</option>
                                @endif
                            </select></div>
                    </div>
                </div>

                @if(isset($isEdit) && $isEdit)
                <div class="kl-form-section" style="margin-bottom:0;">
                    <div class="kl-form-section-label"><i class="fa-solid fa-box"></i> Bag Details</div>
                    <div class="kl-grid cols-2">
                        <div class="kl-field"><label>Bag No</label><input type="text" name="bag_no" value="{{ old('bag_no', $editData->bag_no ?? '') }}" required></div>
                        <div class="kl-field"><label>Weight (kg)</label><input type="number" step="0.01" name="weight" value="{{ old('weight', $editData->weight ?? '') }}" required></div>
                        <div class="kl-field"><label>Time In</label><input type="time" name="time_in" value="{{ old('time_in', $editData->time_in ? \Carbon\Carbon::parse($editData->time_in)->format('H:i') : '') }}" required></div>
                        <div class="kl-field"><label>Time Out</label><input type="time" name="time_out" value="{{ old('time_out', $editData->time_out ? \Carbon\Carbon::parse($editData->time_out)->format('H:i') : '') }}" required></div>
                        <div class="kl-field"><label>MBD</label><input type="number" step="0.01" name="mbd" value="{{ old('mbd', $editData->mbd ?? '') }}"></div>
                        <div class="kl-field"><label>CTC</label><input type="number" step="0.01" name="ctc" value="{{ old('ctc', $editData->ctc ?? '') }}"></div>
                    </div>
                </div>
                @else
                {{-- Dynamic bag table --}}
                <div id="dischargeBagTableWrap" style="display:none;margin-top:14px;margin-bottom:24px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <label style="font-size:.7rem;color:#15803d;font-weight:900;text-transform:uppercase;display:flex;align-items:center;gap:6px;">
                            <i class="fa-solid fa-boxes-stacked"></i> Bags in this Lot
                        </label>
                    </div>
                    <div style="overflow-x:auto;border:1px solid #bbf7d0;border-radius:10px;">
                        <table class="kl-table" style="min-width:auto;" id="dischargeBagTable">
                            <thead>
                                <tr>
                                    <th>Bag No</th>
                                    <th>Time In</th>
                                    <th>Time Out</th>
                                    <th>Weight (kg)</th>
                                    <th>MBD</th>
                                    <th>CTC</th>
                                </tr>
                            </thead>
                            <tbody id="dischargeBagRows"></tbody>
                        </table>
                    </div>
                </div>
                @endif
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-discharge" class="kl-btn-submit" id="dischargeSubmitBtn" {{ isset($isEdit) && $isEdit ? '' : 'disabled' }}><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Discharge Details</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.discharge.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection
