@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
<div id="hourly-form" class="kl-form" style="display:block;">
                <div class="kl-form-head">
                    <div class="kl-form-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h3>{{ isset($isEdit) && $isEdit ? 'Edit Hourly Kiln Log Entry' : 'Hourly Kiln Log Entry' }}</h3>
                        <p>Record hourly parameters and machine readings</p>
                    </div>
                </div>
                <div class="kl-form-body">
                    <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.hourly.update', $editData->id) : route('kiln.hourly.store') }}" id="form-hourly">
                        @csrf
                        @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                        <div class="kl-form-section">
                            <div class="kl-form-section-label"><i class="fa-solid fa-calendar"></i> Time & Shift</div>
                            <div class="kl-grid">
                                <div class="kl-field"><label>Kiln</label><select name="kiln_id">@foreach($kilns as $kiln)<option value="{{ $kiln }}" {{ old('kiln_id', $editData->kiln_id ?? '') == $kiln ? 'selected' : '' }}>{{ $kiln }}</option>@endforeach</select></div>
                                <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                                <div class="kl-field"><label>Shift</label><select name="shift">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}" {{ old('shift', $editData->shift ?? '') == $shiftRow->shift_name ? 'selected' : '' }}>{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}" {{ old('shift', $editData->shift ?? '') == $shift ? 'selected' : '' }}>{{ $shift }}</option>@endforeach @endif</select></div>
                                <div class="kl-field"><label>Time</label><input type="time" name="time" value="{{ old('time', isset($editData) && $editData->time ? \Carbon\Carbon::parse($editData->time)->format('H:i') : $currentTime) }}" required></div>
                            </div>
                        </div>
                        <div class="kl-form-section" style="margin-bottom:0;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-sliders"></i> Parameters</div>
                            <div class="kl-grid">
                                @foreach(['feed_rate_rpm' => 'RPM', 'feed_rate_kg' => 'KG/MIN', 'boiler_press' => 'Boiler Press', 'header_press' => 'Header Press', 'kiln_press' => 'Kiln Press', 'damper_md' => 'Damper MD', 'damper_bd' => 'Damper BD', 'dscg_rate' => 'DSCG Rate', 't1' => 'T1', 't2' => 'T2', 't3' => 'T3', 't4' => 'T4'] as $name => $label)
                                <div class="kl-field"><label>{{ $label }}</label><input type="number" step="0.01" name="{{ $name }}" value="{{ old($name, $editData->$name ?? '') }}"></div>
                                @endforeach
                                <div class="kl-field" style="grid-column: span 4;"><label>Remarks</label><input type="text" name="remarks" value="{{ old('remarks', $editData->remarks ?? '') }}"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="kl-form-footer">
                    <button type="submit" form="form-hourly" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Hourly Row</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.hourly.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
</div>
@endsection
