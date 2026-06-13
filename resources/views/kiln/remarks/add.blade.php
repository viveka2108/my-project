@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
    <div id="remarks-form" class="kl-form" style="display:block;">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-comments"></i></div>
            <div>
                <h3>{{ isset($isEdit) && $isEdit ? 'Edit Shift Remark' : 'Add Shift Remark' }}</h3>
                <p>Record notes and issues for the shift</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.remarks.update', $editData->id) : route('kiln.remarks.store') }}" id="form-remarks">
                @csrf
                @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                <div class="kl-form-section">
                    <div class="kl-grid cols-2">
                        <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                        <div class="kl-field"><label>Shift</label><select name="shift">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}" {{ old('shift', $editData->shift ?? '') == $shiftRow->shift_name ? 'selected' : '' }}>{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}" {{ old('shift', $editData->shift ?? '') == $shift ? 'selected' : '' }}>{{ $shift }}</option>@endforeach @endif</select></div>
                    </div>
                    <div class="kl-field mt-3">
                        <label>Notes</label>
                        <textarea name="notes" rows="4" style="width:100%;border:1px solid rgba(0,0,0,0.1);border-radius:10px;padding:10px;" required>{{ old('notes', $editData->notes ?? '') }}</textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-remarks" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Remark</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.remarks.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection
