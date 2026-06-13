@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
<div id="operator-form" class="kl-form" style="display:block;">
                <div class="kl-form-head">
                    <div class="kl-form-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <h3>{{ isset($isEdit) && $isEdit ? 'Edit Daily Operator Roster' : 'Daily Operator Roster' }}</h3>
                        <p>Assign operators and shift incharge</p>
                    </div>
                </div>
                <div class="kl-form-body">
                    <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.operators.update', $editData->id) : route('kiln.operators.store') }}" id="form-operator">
                        @csrf
                        @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                        <div class="kl-form-section" style="margin-bottom:0;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-clipboard-user"></i> Personnel Details</div>
                            <div class="kl-grid cols-3">
                                <div class="kl-field"><label>Date</label><input type="date" name="date" id="operatorDate" value="{{ old('date', $editData->date ?? $selectedDate) }}" required onchange="autoFillIncharge()"></div>
                                <div class="kl-field"><label>Incharge Sign</label><input type="text" name="incharge" id="operatorIncharge" value="{{ old('incharge', $editData->incharge ?? '') }}" required style="font-weight:900;" placeholder="Auto-filled from GRN or manually enter"></div>
                                <div class="kl-field"></div>
                                <div class="kl-field"><label>Shift 1 Signature</label><input type="text" name="shift_1" value="{{ old('shift_1', $editData->shift_1 ?? $editData->operator_1 ?? '') }}"></div>
                                <div class="kl-field"><label>Shift 2 Signature</label><input type="text" name="shift_2" value="{{ old('shift_2', $editData->shift_2 ?? $editData->operator_2 ?? '') }}"></div>
                                <div class="kl-field"><label>Shift 3 Signature</label><input type="text" name="shift_3" value="{{ old('shift_3', $editData->shift_3 ?? $editData->operator_3 ?? '') }}"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="kl-form-footer">
                    <button type="submit" form="form-operator" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Operators</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.operators.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
</div>
@endsection
