@extends('kiln.layout')
@section('kiln_content')
<div class="kl-section active">
<div id="moisture-form" class="kl-form" style="display:block;">
                <div class="kl-form-head">
                    <div class="kl-form-icon"><i class="fa-solid fa-droplet"></i></div>
                    <div>
                        <h3>{{ isset($isEdit) && $isEdit ? 'Edit Feed Moisture Analysis' : 'Feed Moisture Analysis' }}</h3>
                        <p>Record moisture percentage per shift</p>
                    </div>
                </div>
                <div class="kl-form-body">
                    <form method="POST" action="{{ isset($isEdit) && $isEdit ? route('kiln.moisture.update', $editData->id) : route('kiln.moisture.store') }}" id="form-moisture">
                        @csrf
                        @if(isset($isEdit) && $isEdit) @method('PUT') @endif
                        <div class="kl-form-section" style="margin-bottom:0;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-flask"></i> Sample Details</div>
                            <div class="kl-grid">
                                <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ old('date', $editData->date ?? $selectedDate) }}" required></div>
                                <div class="kl-field"><label>Shift</label><select name="shift" id="moistureShift" onchange="syncMoistureSample()">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}" {{ old('shift', $editData->shift ?? '') == $shiftRow->shift_name ? 'selected' : '' }}>{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}" {{ old('shift', $editData->shift ?? '') == $shift ? 'selected' : '' }}>{{ $shift }}</option>@endforeach @endif</select></div>
                                <div class="kl-field"><label>Sample</label><input type="text" name="sample_label" id="moistureSample" value="{{ old('sample_label', $editData->sample_label ?? '') }}" readonly required></div>
                                <div class="kl-field"><label>Time</label><input type="time" name="time" value="{{ old('time', isset($editData) && $editData->time ? \Carbon\Carbon::parse($editData->time)->format('H:i') : $currentTime) }}" required></div>
                                <div class="kl-field"><label>Feed Moisture %</label><input type="number" step="0.01" name="h2o" placeholder="e.g. 19.53" value="{{ old('h2o', $editData->h2o ?? '') }}" required></div>
                            </div>
                        </div>

                        <div class="kl-form-section" style="margin-top:20px;">
                            <div class="kl-form-section-label"><i class="fa-solid fa-scale-unbalanced"></i> Moisture Bag Weights (Granulation Report)</div>
                            <div class="kl-grid" style="margin-bottom: 15px;">
                                <div class="kl-field">
                                    <label>Select Lot No (Raw Materials)</label>
                                    <select name="lot_no" id="granulationLotNo" onchange="loadGranulationBags(this.value)">
                                        <option value="">-- Select Lot No --</option>
                                        @foreach($rawMaterialLots as $lot)
                                        <option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div id="granulationBagsContainer" style="display:none;">
                                <table class="kl-table" style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 10px;">
                                    <thead>
                                        <tr style="background: #eef8ec; color: #063f1d;">
                                            <th style="padding: 8px; border: 1px solid #14532d; font-size: 12px; font-weight: 900; text-transform: uppercase;">Bag No</th>
                                            <th style="padding: 8px; border: 1px solid #14532d; font-size: 12px; font-weight: 900; text-transform: uppercase;">Granulation Bag Wt (Kg)</th>
                                            <th style="padding: 8px; border: 1px solid #14532d; font-size: 12px; font-weight: 900; text-transform: uppercase;">Moisture Removed Bag Wt (Kg)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="granulationBagsTbody">
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="kl-form-footer">
                    <button type="submit" form="form-moisture" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> {{ isset($isEdit) && $isEdit ? 'Update' : 'Save' }} Moisture</button>
                    <a class="kl-btn-cancel" href="{{ route('kiln.moisture.index') }}"><i class="fa-solid fa-xmark"></i> Cancel</a>
                </div>
            </div>
</div>

<script>
    const granulationReports = @json($granulationReportsJson ?? []);
    const rawMaterialLots = @json($rawMaterialLots ?? []);

    function loadGranulationBags(lotNo) {
        const container = document.getElementById('granulationBagsContainer');
        const tbody = document.getElementById('granulationBagsTbody');
        
        if (!lotNo) {
            container.style.display = 'none';
            tbody.innerHTML = '';
            return;
        }

        let bags = [];
        
        // Try getting bags from Granulation Report first
        const report = granulationReports.find(r => r.lot_no === lotNo);
        if (report && report.bags_data) {
            bags = typeof report.bags_data === 'string' ? JSON.parse(report.bags_data) : report.bags_data;
        } else {
            // Fallback to Raw Material bags
            const rm = rawMaterialLots.find(r => r.lot_no === lotNo);
            if (rm && rm.bags) {
                bags = rm.bags;
            }
        }

        if (!bags || bags.length === 0) {
            container.style.display = 'none';
            tbody.innerHTML = '';
            return;
        }

        let html = '';
        bags.forEach((bag, index) => {
            let moistureWeight = bag.moisture_weight || '';
            html += `
                <tr>
                    <td style="padding: 8px; border: 1px solid #14532d; font-size: 13px;">
                        ${bag.bag_no || ''}
                        <input type="hidden" name="bags[${index}][bag_no]" value="${bag.bag_no || ''}">
                    </td>
                    <td style="padding: 8px; border: 1px solid #14532d; font-size: 13px;">
                        ${bag.weight || ''}
                    </td>
                    <td style="padding: 8px; border: 1px solid #14532d;">
                        <input type="number" step="0.01" name="bags[${index}][moisture_weight]" value="${moistureWeight}" style="width: 100%; padding: 4px; border: 1px solid #ccc; border-radius: 4px;" placeholder="e.g. 15.5">
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
        container.style.display = 'block';
    }
</script>
@endsection
