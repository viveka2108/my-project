@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Edit Raw Material Test')

@section('content')
<style>
    .kl-page { display: flex; flex-direction: column; gap: 18px; padding: 22px; width: 100%; margin: 0 auto; }
    .kl-form { max-width: 1400px; margin: 0 auto; background: #fff; border: 1px solid #d8ecd4; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07); }
    .kl-form-head { background: var(--green); padding: 18px 26px; display: flex; align-items: center; gap: 12px; }
    .kl-form-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(255, 255, 255, 0.18); display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #fff; flex-shrink: 0; }
    .kl-form-head h3 { font-size: 0.98rem; font-weight: 800; color: #fff; margin: 0; }
    .kl-form-head p { font-size: 0.7rem; color: rgba(255, 255, 255, 0.78); margin: 4px 0 0; }
    .kl-form-body { padding: 26px; }
    .kl-form-section { margin-bottom: 24px; }
    .kl-form-section-label { font-size: 0.62rem; font-weight: 800; color: #9aba91; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    .kl-form-section-label::after { content: ''; flex: 1; height: 1px; background: #e5f0e0; }
    .qc-form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 14px; }
    .qc-field { display: flex; flex-direction: column; gap: 6px;}
    .qc-field label { display: block; font-size: 0.68rem; font-weight: 800; color: #3d5e3f; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 6px; }
    .qc-field input, .qc-field select { width: 100%; box-sizing: border-box; border: 1.5px solid #d1e8cc; border-radius: 10px; padding: 10px 14px; font-size: 0.84rem; font-weight: 600; color: #1b2d20; background: #fff; outline: none; appearance: auto; }
    .qc-field input:focus, .qc-field select:focus { border-color: #4a824e; box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12); }
    .kl-form-footer { padding: 18px 26px; border-top: 1px solid #e8f3e4; background: #f8faf7; display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
    .kl-btn-submit { display: inline-flex; align-items: center; gap: 8px; background: var(--green); color: #fff; border: none; border-radius: 10px; font-size: 0.8rem; font-weight: 800; padding: 11px 24px; cursor: pointer; }
    .kl-btn-submit:hover:not(:disabled) { opacity: 0.88; }
    .kl-btn-cancel { display: inline-flex; align-items: center; gap: 7px; background: #fff; color: #6b7280; border: 1.5px solid #d1d5db; border-radius: 10px; font-size: 0.8rem; font-weight: 700; padding: 10px 20px; cursor: pointer; text-decoration: none; }
    .kl-btn-cancel:hover { background: #f3f4f6; color: #374151; }
    .qc-hub-tbl { width: 100%; border-collapse: separate; border-spacing: 0; }
    .qc-hub-tbl th { background: #f4f9f2; color: #2F7A33; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; padding: 12px 16px; text-align: left; border-bottom: 2px solid #d8ecd4; }
    .qc-hub-tbl td { padding: 12px 16px; font-size: 0.85rem; color: #2b3b2d; border-bottom: 1px solid #e8f3e4; }
    .btn-add-row { background: #eaf3e5; color: #2F7A33; border: 1px solid #8AAB80; border-radius: 6px; padding: 6px 12px; font-size: 0.75rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
    .btn-add-row:hover { background: #2F7A33; color: #fff; }
    .btn-remove-row { color: #b74949; cursor: pointer; }
    input[readonly] { background: #f3f4f6; }
</style>

<div class="kl-page">
    <div class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-vial"></i></div>
            <div>
                <h3>Edit Raw Material Test</h3>
                <p>Update incoming raw material analysis details</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ route('qc.raw-material-test.update', $test->id) }}" id="form-rm-test">
                @csrf
                @method('PUT')
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Basic Details</div>
                    <div class="qc-form-grid">
                        <div class="qc-field">
                            <label>Report Date</label>
                            <input type="date" name="report_date" value="{{ \Carbon\Carbon::parse($test->report_date)->format('Y-m-d') }}" required>
                        </div>
                        <div class="qc-field">
                            <label>Lot No</label>
                            <select name="lot_no" required>
                                <option value="">Select Lot</option>
                                @foreach($availableLots as $lot)
                                    <option value="{{ is_array($lot) ? $lot['lot_no'] : $lot->lot_no }}" {{ $test->lot_no === (is_array($lot) ? $lot['lot_no'] : $lot->lot_no) ? 'selected' : '' }}>{{ is_array($lot) ? $lot['lot_no'] : $lot->lot_no }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="qc-field">
                            <label>Chemist Name</label>
                            <input type="text" name="chemist_name" placeholder="e.g. Rani" value="{{ old('chemist_name', $test->chemist_name ?? session('user_name', '')) }}">
                        </div>
                        <div class="qc-field">
                            <label>Material Type</label>
                            <select name="material_type" id="material_type" required onchange="toggleVehicleNo()">
                                <option value="own" {{ $test->material_type === 'own' ? 'selected' : '' }}>Own Material</option>
                                <option value="domestic" {{ $test->material_type === 'domestic' ? 'selected' : '' }}>Domestic Supplier</option>
                                <option value="international" {{ $test->material_type === 'international' ? 'selected' : '' }}>International Supplier</option>
                            </select>
                        </div>
                        <div class="qc-field" id="vehicle_no_container" style="display: {{ in_array($test->material_type, ['domestic', 'international']) ? 'block' : 'none' }};">
                            <label>Vehicle No</label>
                            <input type="text" name="vehicle_no" id="vehicle_no" value="{{ $test->vehicle_no }}">
                        </div>
                        <div class="qc-field">
                            <label>Weight (KG)</label>
                            <input type="number" step="0.01" name="weight" value="{{ $test->weight }}">
                        </div>
                    </div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-droplet"></i> Moisture Details</div>
                    <div style="overflow-x:auto; border:1px solid #d4e8cf; border-radius:10px; padding:10px;">
                        <table class="qc-hub-tbl">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Bag No</th>
                                    <th>Petri Dish</th>
                                    <th>Empty Dish Wt (g)</th>
                                    <th>Dish + Sample (g)</th>
                                    <th>After Dried (g)</th>
                                    <th>Moisture %</th>
                                    <th><button type="button" class="btn-add-row" onclick="addMoistureRow()"><i class="fa-solid fa-plus"></i></button></th>
                                </tr>
                            </thead>
                            <tbody id="moisture_tbody">
                                @foreach($test->moistures as $idx => $m)
                                <tr>
                                    <td><input type="date" name="moisture_date[]" style="width:120px;" value="{{ \Carbon\Carbon::parse($m->date)->format('Y-m-d') }}"></td>
                                    <td><input type="text" name="moisture_bag_no[]" style="width:80px;" value="{{ $m->bag_no }}"></td>
                                    <td><input type="text" name="moisture_petri_dish_name[]" style="width:80px;" value="{{ $m->petri_dish_name }}"></td>
                                    <td><input type="number" step="0.01" name="moisture_empty_dish_wt[]" id="m_empty_{{ $idx }}" oninput="calcMoisture({{ $idx }})" style="width:100px;" value="{{ $m->empty_dish_wt }}"></td>
                                    <td><input type="number" step="0.01" name="moisture_dish_sample_wt[]" id="m_sample_{{ $idx }}" oninput="calcMoisture({{ $idx }})" style="width:100px;" value="{{ $m->dish_sample_wt }}"></td>
                                    <td><input type="number" step="0.01" name="moisture_dish_sample_dried_wt[]" id="m_dried_{{ $idx }}" oninput="calcMoisture({{ $idx }})" style="width:100px;" value="{{ $m->dish_sample_dried_wt }}"></td>
                                    <td><input type="number" step="0.01" name="moisture_content_percent[]" id="m_percent_{{ $idx }}" readonly style="width:100px; background:#f3f4f6;" value="{{ $m->moisture_content_percent }}"></td>
                                    <td><i class="fa-solid fa-trash btn-remove-row" onclick="this.closest('tr').remove(); calcFixedCarbon();"></i></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-flask"></i> Analysis Details</div>
                    <div class="qc-form-grid">
                        <div class="qc-field">
                            <label>Sample Total Wt (g)</label>
                            <input type="number" step="0.01" name="dust_sample_total_wt" id="total_wt" oninput="calcOtherPercents()" value="{{ $test->dust_sample_total_wt }}">
                        </div>
                        
                        <!-- Dust -->
                        <div class="qc-field">
                            <label>Dust Wt (g)</label>
                            <input type="number" step="0.01" name="dust_wt" id="dust_wt" oninput="calcOtherPercents()" value="{{ $test->dust_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Dust %</label>
                            <input type="number" step="0.01" name="dust_percent" id="dust_percent" readonly value="{{ $test->dust_percent }}">
                        </div>

                        <!-- Unburned -->
                        <div class="qc-field">
                            <label>Unburned Wt (g)</label>
                            <input type="number" step="0.01" name="unburned_wt" id="unburned_wt" oninput="calcOtherPercents()" value="{{ $test->unburned_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Unburned %</label>
                            <input type="number" step="0.01" name="unburned_percent" id="unburned_percent" readonly value="{{ $test->unburned_percent }}">
                        </div>
                        
                        <!-- Stone -->
                        <div class="qc-field">
                            <label>Stone Wt (g)</label>
                            <input type="number" step="0.01" name="stone_wt" id="stone_wt" oninput="calcOtherPercents()" value="{{ $test->stone_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Stone %</label>
                            <input type="number" step="0.01" name="stone_percent" id="stone_percent" readonly value="{{ $test->stone_percent }}">
                        </div>
                    </div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-fire"></i> Volatile & Fixed Carbon</div>
                    <div class="qc-form-grid">
                        <div class="qc-field">
                            <label>Empty Crucible Wt (g)</label>
                            <input type="number" step="0.01" name="volatile_empty_crucible_wt" id="v_empty" oninput="calcVolatile()" value="{{ $test->volatile_empty_crucible_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Crucible + Sample (g)</label>
                            <input type="number" step="0.01" name="volatile_crucible_sample_wt" id="v_sample" oninput="calcVolatile()" value="{{ $test->volatile_crucible_sample_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Crucible + Sample After (g)</label>
                            <input type="number" step="0.01" name="volatile_crucible_sample_after_wt" id="v_after" oninput="calcVolatile()" value="{{ $test->volatile_crucible_sample_after_wt }}">
                        </div>
                        <div class="qc-field">
                            <label>Volatile %</label>
                            <input type="number" step="0.01" name="volatile_percent" id="v_percent" readonly value="{{ $test->volatile_percent }}">
                        </div>

                        <div class="qc-field">
                            <label>Fixed Carbon %</label>
                            <input type="number" step="0.01" name="fixed_carbon" id="fixed_carbon" value="{{ $test->fixed_carbon }}" readonly style="background:#f3f4f6;">
                        </div>
                        <div class="qc-field">
                            <label>Remarks</label>
                            <input type="text" name="remarks" value="{{ $test->remarks }}">
                        </div>
                    </div>
                </div>

            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-rm-test" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> Update Test Data</button>
            <a href="{{ route('qc.index', ['tab' => 'raw-materials']) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleVehicleNo() {
        const type = document.getElementById('material_type').value;
        const container = document.getElementById('vehicle_no_container');
        if (type === 'domestic' || type === 'international') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }

    let moistureIndex = {{ max($test->moistures->count(), 0) }};
    function addMoistureRow() {
        const tbody = document.getElementById('moisture_tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="date" name="moisture_date[]" style="width:120px;" value="{{ $today }}"></td>
            <td><input type="text" name="moisture_bag_no[]" style="width:80px;"></td>
            <td><input type="text" name="moisture_petri_dish_name[]" style="width:80px;"></td>
            <td><input type="number" step="0.01" name="moisture_empty_dish_wt[]" id="m_empty_${moistureIndex}" oninput="calcMoisture(${moistureIndex})" style="width:100px;"></td>
            <td><input type="number" step="0.01" name="moisture_dish_sample_wt[]" id="m_sample_${moistureIndex}" oninput="calcMoisture(${moistureIndex})" style="width:100px;"></td>
            <td><input type="number" step="0.01" name="moisture_dish_sample_dried_wt[]" id="m_dried_${moistureIndex}" oninput="calcMoisture(${moistureIndex})" style="width:100px;"></td>
            <td><input type="number" step="0.01" name="moisture_content_percent[]" id="m_percent_${moistureIndex}" readonly style="width:100px; background:#f3f4f6;"></td>
            <td><i class="fa-solid fa-trash btn-remove-row" onclick="this.closest('tr').remove(); calcFixedCarbon();"></i></td>
        `;
        tbody.appendChild(tr);
        moistureIndex++;
    }

    function calcMoisture(idx) {
        const empty = parseFloat(document.getElementById(`m_empty_${idx}`).value);
        const sample = parseFloat(document.getElementById(`m_sample_${idx}`).value);
        const dried = parseFloat(document.getElementById(`m_dried_${idx}`).value);
        const pctInput = document.getElementById(`m_percent_${idx}`);

        if (!isNaN(empty) && !isNaN(sample) && !isNaN(dried)) {
            const sampleWt = sample - empty;
            if (sampleWt !== 0) {
                const loss = sample - dried;
                const pct = (loss / sampleWt) * 100;
                pctInput.value = pct.toFixed(2);
            } else {
                pctInput.value = '0.00';
            }
        } else {
            pctInput.value = '';
        }
        calcFixedCarbon();
    }

    function calcOtherPercents() {
        const totalWt = parseFloat(document.getElementById('total_wt').value);
        if (isNaN(totalWt) || totalWt <= 0) return;

        const dust = parseFloat(document.getElementById('dust_wt').value);
        if (!isNaN(dust)) document.getElementById('dust_percent').value = ((dust / totalWt) * 100).toFixed(2);

        const unburned = parseFloat(document.getElementById('unburned_wt').value);
        if (!isNaN(unburned)) document.getElementById('unburned_percent').value = ((unburned / totalWt) * 100).toFixed(2);

        const stone = parseFloat(document.getElementById('stone_wt').value);
        if (!isNaN(stone)) document.getElementById('stone_percent').value = ((stone / totalWt) * 100).toFixed(2);

        calcFixedCarbon();
    }

    function calcVolatile() {
        const empty = parseFloat(document.getElementById('v_empty').value);
        const sample = parseFloat(document.getElementById('v_sample').value);
        const after = parseFloat(document.getElementById('v_after').value);
        
        if (!isNaN(empty) && !isNaN(sample) && !isNaN(after)) {
            const sampleWt = sample - empty;
            if (sampleWt !== 0) {
                const loss = sample - after;
                const pct = (loss / sampleWt) * 100;
                document.getElementById('v_percent').value = pct.toFixed(2);
            } else {
                document.getElementById('v_percent').value = '0.00';
            }
        }
        calcFixedCarbon();
    }

    function calcFixedCarbon() {
        // Find average moisture
        let totalMoisture = 0;
        let moistureCount = 0;
        for (let i = 0; i < moistureIndex; i++) {
            const m = document.getElementById(`m_percent_${i}`);
            if (m && m.value && !isNaN(parseFloat(m.value))) {
                totalMoisture += parseFloat(m.value);
                moistureCount++;
            }
        }
        const avgMoisture = moistureCount > 0 ? totalMoisture / moistureCount : 0;

        const dust = parseFloat(document.getElementById('dust_percent').value) || 0;
        const unburned = parseFloat(document.getElementById('unburned_percent').value) || 0;
        const volatile = parseFloat(document.getElementById('v_percent').value) || 0;
        const stone = parseFloat(document.getElementById('stone_percent').value) || 0;

        if (avgMoisture > 0 || dust > 0 || volatile > 0 || stone > 0) {
            const fc = 100 - (avgMoisture + dust + volatile + stone);
            document.getElementById('fixed_carbon').value = fc > 0 ? fc.toFixed(2) : 0;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        toggleVehicleNo();
        if (moistureIndex === 0) {
            addMoistureRow(); // Add first row by default if none exists
        }
    });
</script>
@endsection
