@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
<div id="parameter-form" class="kl-form" style="display:block;">
                <div class="kl-form-head">
                    <div class="kl-form-icon"><i class="fa-solid fa-sliders"></i></div>
                    <div>
                        <h3>{{ isset($isEdit) && $isEdit ? 'Edit Process Parameter Details' : 'Process Parameter Details' }}</h3>
                        <p>Log machine temperatures and process ranges</p>
                    </div>
                </div>
                <div class="kl-form-body">
                    <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.parameters.update', $editData->id) : route('kiln.parameters.store') }}" id="form-parameter">
                        @csrf
                        @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                        <div class="kl-form-section">
                            <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Basic Info</div>
                            <div class="kl-grid cols-2">
                                <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                                <div class="kl-field"><label>Kiln</label><select name="kiln_id">@foreach($kilns as $kiln)<option value="{{ $kiln }}" {{ old('kiln_id', $editData->kiln_id ?? '') == $kiln ? 'selected' : '' }}>{{ $kiln }}</option>@endforeach</select></div>
                            </div>
                        </div>
                        <div class="kl-form-section" style="margin-bottom:0;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-thermometer"></i> Ranges & Limits</div>
                            <div class="kl-grid">
                                @php
                                    $t1_parts = isset($editData) && $editData->t1_range ? explode(' - ', str_replace('Â°C', '', $editData->t1_range)) : ['', ''];
                                    $t2_parts = isset($editData) && $editData->t2_range ? explode(' - ', str_replace('Â°C', '', $editData->t2_range)) : ['', ''];
                                    $t3_parts = isset($editData) && $editData->t3_range ? explode(' - ', str_replace('Â°C', '', $editData->t3_range)) : ['', ''];
                                    $t4_parts = isset($editData) && $editData->t4_range ? explode(' - ', str_replace('Â°C', '', $editData->t4_range)) : ['', ''];
                                    $ranges = ['t1' => $t1_parts, 't2' => $t2_parts, 't3' => $t3_parts, 't4' => $t4_parts];
                                @endphp
                                @foreach(['t1' => 'T1', 't2' => 'T2', 't3' => 'T3', 't4' => 'T4'] as $t => $label)
                                <div class="kl-field"><label>{{ $label }} Range (Â°C)</label>
                                    <div style="display:flex;gap:5px;">
                                        <input type="number" name="{{ $t }}_min" placeholder="Min" style="width:50%" value="{{ old($t . '_min', trim($ranges[$t][0] ?? '')) }}">
                                        <input type="number" name="{{ $t }}_max" placeholder="Max" style="width:50%" value="{{ old($t . '_max', trim($ranges[$t][1] ?? '')) }}">
                                    </div>
                                </div>
                                @endforeach
                                @foreach(['steam'=>'Steam','feed_rate'=>'Feed Rate','dscg_rate'=>'DSCG Rate','bag_weight'=>'Bag Wt','grade_ctc'=>'Grade / CTC','kiln_speed'=>'Kiln Speed','cooler_rotary_speed'=>'Cooler Rotary Speed'] as $name=>$label)
                                <div class="kl-field"><label>{{ $label }}</label><input type="text" name="{{ $name }}" value="{{ old($name, $editData->$name ?? '') }}"></div>
                                @endforeach
                            </div>
                        </div>
                    </form>
                </div>
                <div class="kl-form-footer">
                    <button type="submit" form="form-parameter" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Parameters</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.parameters.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
</div>
@endsection
