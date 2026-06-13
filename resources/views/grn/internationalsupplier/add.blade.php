@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', isset($lot) ? 'Edit ' . $lot->lot_no : 'Add International Supplier Lot | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')

@section('content')
@include('grn._shared_styles')

@php 
    $editing = isset($lot); 
    
    $isEntryOperator = strtolower(session('active_role')) === 'entry operator';
    if (!isset($prefillShift)) {
        $prefillShift = '';
        $prefillSupervisor = '';
        if ($isEntryOperator && session('employee_id') && !$editing) {
            $emp = \App\Models\Employee::find(session('employee_id'));
            if ($emp && $emp->shift_id) {
                $shiftObj = \App\Models\ShiftMaster::find($emp->shift_id);
                if ($shiftObj) {
                    $prefillShift = $shiftObj->shift_name;
                }
                $sup = \App\Models\Employee::supervisors()->where('shift_id', $emp->shift_id)->first();
                if (!$sup) {
                    $sup = \App\Models\Employee::supervisors()->first();
                }
                if ($sup) {
                    $prefillSupervisor = $sup->name;
                }
            }
        } elseif ($editing) {
            $prefillShift = $lot->shift;
            $prefillSupervisor = $lot->supervisor;
        }
    }
@endphp

<div class="kl-page">
    {{-- HERO --}}
    <div class="grn-hero">
        <div class="grn-hero-copy">
            <h2>
                <i class="fa-solid fa-{{ $editing ? 'pen-to-square' : 'globe' }}" style="margin-right:8px;opacity:0.85;"></i>
                {{ $editing ? 'Edit Lot — ' . $lot->lot_no : 'Register International Supplier Lot' }}
            </h2>
            <p>{{ $editing ? 'Update shipment details and bag log.' : 'Pre-certified import lot (IMP-xxx). Waste = 0 kg. Skip QC — direct to production bag logger.' }}</p>
        </div>
        <div class="grn-hero-badge"><i class="fa-solid fa-bolt"></i> IMP · Direct Move · Stage 1</div>
    </div>

    <div class="grn-panel">
        <div class="grn-panel-head">
            <div class="grn-stripe"></div>
            <div>
                <div class="grn-panel-title">{{ $editing ? 'Edit Lot Entry' : 'New Lot Entry' }}</div>
                <div class="grn-panel-sub">International Supplier — IMP-xxx · Pre-certified, waste = 0</div>
            </div>
        </div>

        {{-- DIRECT MOVE NOTICE --}}
        <div style="background:#f0f8ed;color:var(--green);padding:10px 16px;border-radius:9px;font-size:0.76rem;font-weight:800;border:1px solid #d0e8c9;margin-bottom:18px;display:flex;align-items:center;gap:8px;">
            <i class="fa-solid fa-bolt"></i>
            Skip QC — Pre-certified international shipment. Net weight = Gross weight. Waste = 0 kg.
        </div>

        <form
            action="{{ $editing ? route('grn.international.update', $lot->id) : route('grn.international.store') }}"
            method="POST"
            id="imp-form">
            @csrf
            @if($editing) @method('PUT') @endif
            <input type="hidden" name="bag_data_json" id="bag_data_json" value="">
            
            @php
            $initialData = '[]';
            if ($editing && $lot->bag_weights) {
                $initialData = json_encode($lot->bag_weights);
            }
            @endphp
            <input type="hidden" id="initial_shifts_data" value="{{ $initialData }}">

            {{-- SECTION 1 — LOT HEADER --}}
            <div class="grn-section-divider">Section 1 — Lot Header</div>
            <div class="grn-fields-grid">
                <div class="grn-field">
                    <label>Lot Number</label>
                    <input type="text" id="lot_no_display" value="{{ $lotNo }}" readonly>
                </div>
                <div class="grn-field">
                    <label>Date <span class="req">*</span></label>
                    <input type="date" name="date" value="{{ $editing ? $lot->date->format('Y-m-d') : date('Y-m-d') }}" required>
                </div>
                <div class="grn-field">
                    <label>Shift <span class="req">*</span></label>
                    <select name="shift" id="shift_select" required>
                        <option value="">Select Shift</option>
                        @if(isset($shifts) && !$shifts->isEmpty())
                        @foreach($shifts as $s)
                        <option value="{{ $s->shift_name }}" {{ ($editing && $lot->shift === $s->shift_name) || (!$editing && $prefillShift === $s->shift_name) ? 'selected' : '' }}>{{ $s->shift_name }} ({{ substr($s->start_time, 0, 5) }}–{{ substr($s->end_time, 0, 5) }})</option>
                        @endforeach
                        @else
                        @foreach(['Shift A (06:00–14:00)','Shift B (14:00–22:00)','Shift C (22:00–06:00)'] as $s)
                        <option value="{{ $s }}" {{ ($editing && $lot->shift === $s) || (!$editing && $prefillShift === $s) ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="grn-field">
                    <label>Vehicle No</label>
                    <input type="text" name="vehicle_no" placeholder="e.g. TN-37-AA-1234"
                        value="{{ $editing ? $lot->vehicle_no : '' }}">
                </div>
                <div class="grn-field">
                    <label>{{ $supervisorLabel ?? 'Supervisor Incharge' }} <span class="req">*</span></label>
                    @if(isset($editing) && $editing && strtolower(session('active_role')) === 'incharge')
                        <input type="text" value="{{ $prefillSupervisor }}" readonly style="background:#f8fafc; cursor:not-allowed;" title="Created By">
                        <input type="hidden" name="supervisor" value="{{ $lot->supervisor }}">
                    @else
                        <select name="supervisor" id="supervisor_select" required>
                            <option value="">Select {{ str_replace(' Incharge', '', $supervisorLabel ?? 'Supervisor') }}</option>
                            @if(isset($supervisors) && !$supervisors->isEmpty())
                            @foreach($supervisors as $sup)
                            <option value="{{ $sup->name }}" data-shift="{{ $sup->shift ? $sup->shift->shift_name : '' }}" {{ ($editing && $lot->supervisor === $sup->name) || (!$editing && $prefillSupervisor === $sup->name) ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                            @else
                            <option value="" disabled>No employees available</option>
                            @endif
                        </select>
                    @endif
                </div>
            </div>

            {{-- SECTION 2 — SUPPLIER --}}
            <div class="grn-section-divider">Section 2 — International Supplier Information</div>
            <div class="grn-fields-grid">
                <div class="grn-field grn-field-2">
                    <label>Supplier Name <span class="req">*</span></label>
                    <select name="supplier_name" required>
                        <option value="">Select Supplier</option>
                        @if(isset($suppliers) && !$suppliers->isEmpty())
                        @foreach($suppliers as $sup)
                        <option value="{{ $sup->supplier_name }}" {{ ($editing && $lot->supplier_name === $sup->supplier_name) ? 'selected' : '' }}>
                            {{ $sup->supplier_name }}
                        </option>
                        @endforeach
                        @else
                        <option value="Lanka Shell Co." {{ ($editing && $lot->supplier_name === 'Lanka Shell Co.') ? 'selected' : '' }}>Lanka Shell Co.</option>
                        @endif
                    </select>
                </div>
                <div class="grn-field">
                    <label>Country of Origin <span class="req">*</span></label>
                    <select name="country_of_origin" required>
                        <option value="">Select Country</option>
                        @if(isset($countries) && !$countries->isEmpty())
                        @foreach($countries as $c)
                        <option value="{{ $c->country_name }}" {{ ($editing && $lot->country_of_origin === $c->country_name) ? 'selected' : '' }}>{{ $c->country_name }}</option>
                        @endforeach
                        @else
                        @foreach(['Sri Lanka','Indonesia','Vietnam','Philippines','Thailand','Other'] as $c)
                        <option value="{{ $c }}" {{ ($editing && $lot->country_of_origin === $c) ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="grn-field">
                    <label>Shipment / BL No</label>
                    <input type="text" name="bl_no" placeholder="e.g. BL-2024-0099"
                        value="{{ $editing ? $lot->bl_no : '' }}">
                </div>
                <div class="grn-field">
                    <label>Port of Entry</label>
                    <input type="text" name="port_of_entry" placeholder="e.g. Thoothukudi Port"
                        value="{{ $editing ? $lot->port_of_entry : '' }}">
                </div>
                <!-- <div class="grn-field">
                <label>Invoice No</label>
                <input type="text" name="invoice_no" placeholder="e.g. IMP-INV-001"
                       value="{{ $editing ? $lot->invoice_no : '' }}">
            </div> -->
                <div class="grn-field">
                    <label>Currency</label>
                    <select name="currency">
                        <option value="">Select Currency</option>
                        @if(isset($currencies) && !$currencies->isEmpty())
                        @foreach($currencies as $cur)
                        <option value="{{ $cur->currency_code }}" {{ ($editing && $lot->currency === $cur->currency_code) ? 'selected' : ($cur->currency_code === 'USD' ? 'selected' : '') }}>
                            {{ $cur->currency_code }} ({{ $cur->symbol ?? $cur->currency_code }})
                        </option>
                        @endforeach
                        @else
                        @foreach(['USD','EUR','INR'] as $cur)
                        <option value="{{ $cur }}" {{ ($editing && $lot->currency === $cur) ? 'selected' : ($cur === 'USD' ? 'selected' : '') }}>{{ $cur }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
            </div>

            {{-- SECTION 3 — WEIGHT (No QC) --}}
            <div class="grn-section-divider">Section 3 — Weight Entry (QC Skipped)</div>
            <div class="grn-fields-grid">
                <div class="grn-field">
                    <label>Gross Weight (kg) <span class="req">*</span></label>
                    <input type="number" id="raw_weight" name="raw_weight" step="0.01" placeholder="e.g. 8000" required
                        value="{{ $editing ? $lot->raw_weight : '' }}" oninput="syncNet()">
                </div>
                <div class="grn-field">
                    <label>Waste (kg)</label>
                    <input type="text" value="0 kg — Pre-certified" readonly style="background:#f0f8ed;color:var(--green);font-weight:800;">
                </div>
                <div class="grn-field">
                    <label>Net Weight (kg)</label>
                    <input type="text" id="net_display" placeholder="= Gross" readonly>
                    <input type="hidden" name="net_weight" id="net_hidden">
                </div>
                <div class="grn-field grn-field-wide">
                    <label>Notes / Remarks</label>
                    <textarea name="qc_notes" placeholder="e.g. Shipment arrived intact, pre-certified quality…">{{ $editing ? $lot->qc_notes : '' }}</textarea>
                </div>
            </div>

            <!-- {{-- SECTION 4 — BAG LOGGER --}}
        <div class="grn-section-divider">Section 4 — Granulation Bag Logger</div>
        <div class="bag-logger">
            <div class="bag-logger-head">
                <div class="bag-logger-title">
                    <i class="fa-solid fa-tag" style="margin-right:5px;"></i> Granulation Bag Logger
                </div>
                <button type="button" class="bag-add-btn" onclick="addBagRow()">
                    <i class="fa-solid fa-plus"></i> Add Bag
                </button>
            </div>

            <table class="bag-table">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Bag No</th>
                        <th>Weight (kg)</th>
                        <th style="width:60px;text-align:center;">Del</th>
                    </tr>
                </thead>
                <tbody id="bag-rows">
                @if($editing && $lot->bag_weights)
                    @foreach($lot->bag_weights as $idx => $bag)
                    <tr id="bag-row-{{ $idx + 1 }}">
                        <td><span class="row-num">{{ $idx + 1 }}</span></td>
                        <td><input type="text" name="bag_nos[]" value="{{ is_array($bag) ? $bag['bag_no'] : ($idx + 1) }}" placeholder="Bag No" required></td>
                        <td><input type="number" name="bag_weights[]" value="{{ is_array($bag) ? $bag['weight'] : $bag }}" step="0.01" placeholder="0.00" oninput="updateBagTotal()" class="bag-weight-input"></td>
                        <td style="text-align:center;"><button type="button" class="bag-del-btn" onclick="removeBag({{ $idx + 1 }})"><i class="fa-solid fa-xmark"></i></button></td>
                    </tr>
                    @endforeach
                @else
                    <tr id="bag-row-1">
                        <td><span class="row-num">1</span></td>
                        <td><input type="text" name="bag_nos[]" placeholder="Bag No" required></td>
                        <td><input type="number" name="bag_weights[]" step="0.01" placeholder="0.00" oninput="updateBagTotal()" class="bag-weight-input"></td>
                        <td style="text-align:center;"><button type="button" class="bag-del-btn" onclick="removeBag(1)"><i class="fa-solid fa-xmark"></i></button></td>
                    </tr>
                @endif
                </tbody>
            </table>
            
            <div class="bag-total-row">
                <span><i class="fa-solid fa-scale-balanced" style="margin-right:5px;"></i> Running Total</span>
                <span class="bag-total-val" id="bag-total">0.0 kg</span>
                <input type="hidden" name="bag_total_kg" id="bag_total_hidden" value="{{ $editing ? $lot->bag_total_kg ?? 0 : 0 }}">
            </div>
            <div class="bag-limit-message" id="bag-limit-message"></div>
            @error('bag_weights')
                <div class="bag-limit-message show">{{ $message }}</div>
            @enderror
            <input type="hidden" name="total_bags" id="total_bags" value="{{ $editing ? $lot->total_bags : 1 }}">
        </div> -->


            {{-- SECTION 4 — SHIFT DETAILS --}}
            <div class="shift-header-row">
                <h3 class="shift-header-title">SECTION 4 — SHIFT DETAILS</h3>
                <button type="button" class="shift-add-btn" onclick="addShiftRow()">
                    <i class="fa-solid fa-plus"></i> Add Shift
                </button>
            </div>
            <div id="shift-rows" style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 16px;"></div>

            <div class="shift-logic-alert" style="display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; color: #1e3a8a; font-size: 0.85rem; font-weight: 600; margin-bottom: 24px;">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <b>Shift Logic:</b> C is yesterday shift (carry-in). A is current date shift. A and B are same date. B and C are same date.
                </div>
            </div>

            {{-- SECTION 5 — BAG LOGGER --}}
            <div class="grn-section-divider">Section 5 — Granulation Bag Logger (Per Shift)</div>
            <div class="tabs-wrap" id="shift-tabs" style="display: flex; border-bottom: 1px solid #e2e8f0; margin-bottom: 24px; gap: 10px; overflow-x: auto;"></div>
            <div class="logger-box" id="logger-box" style="display:none; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
                <div class="logger-head" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px dotted #a7f3d0;">
                    <h3 id="logger-title" style="margin: 0; color: var(--green); font-size: 1rem; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-tag"></i> Granulation Bag Logger
                    </h3>
                </div>

                <div class="bag-entry-form" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: end; margin-bottom: 24px;">
                    <div class="field" style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: #475569;">Bag No <span class="req">*</span></label>
                        <input type="text" id="input_bag_no" placeholder="Enter Bag No" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; font-weight: 600; outline: none;">
                    </div>
                    <div class="field" style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: #475569;">Weight (kg) <span class="req">*</span></label>
                        <div style="position:relative;">
                            <input type="number" id="input_bag_weight" placeholder="Enter Weight" step="0.1" style="width:100%; padding: 8px 12px; padding-right:40px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; font-weight: 600; outline: none;">
                            <span style="position:absolute; right:12px; top:11px; font-size:0.8rem; font-weight:700; color:#94a3b8;">kg</span>
                        </div>
                    </div>
                    <button type="button" class="btn-green" onclick="addBagToCurrentShift()" style="margin-bottom:2px; background: var(--green); color: #fff; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem;">
                        <i class="fa-solid fa-plus"></i> Add Bag
                    </button>
                </div>

                <table class="bag-list-table" style="width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 16px;">
                    <thead>
                        <tr>
                            <th style="background: #0f3b1a; color: #fff; padding: 10px 14px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: left; border-top-left-radius: 6px; border-bottom-left-radius: 6px;">Bag No</th>
                            <th style="background: #0f3b1a; color: #fff; padding: 10px 14px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: left;">Weight (kg)</th>
                            <th style="background: #0f3b1a; color: #fff; padding: 10px 14px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: right; border-top-right-radius: 6px; border-bottom-right-radius: 6px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bag-list">
                        <!-- Rendered by JS -->
                    </tbody>
                </table>
                <div id="bag-list-empty" class="bag-list-empty" style="text-align: center; padding: 24px; color: #64748b; font-size: 0.9rem; background: #f8fafc; border-radius: 8px;">
                    No bags added for this shift yet.
                </div>

                <div class="running-total" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; background: #f0faf0; border: 1px solid #c8e6c8; border-radius: 8px; color: var(--green); font-weight: 800; font-size: 0.95rem;">
                    <span><i class="fa-solid fa-boxes-stacked" style="margin-right:8px; opacity:0.8;"></i> Running Total (<span id="total-shift-name"></span>)</span>
                    <span id="shift-total-weight">0.0 kg</span>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="grn-submit-row">
                <a href="{{ route('grn.international.index') }}" class="grn-back-btn">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
                <button type="button" class="grn-reset-btn"
                    onclick="document.getElementById('imp-form').reset(); shiftsData = []; renderAll(); syncNet();">
                    <i class="fa-solid fa-rotate"></i> Reset
                </button>
                <button type="button" class="grn-submit-btn" onclick="submitForm()">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $editing ? 'Update Lot' : 'Save Lot Entry' }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    let bagCount = {{ $editing ? count($lot->bag_weights ?? [1]) : 1 }};

    document.addEventListener('DOMContentLoaded', function() {
        const shiftSelect = document.getElementById('shift_select');
        const supervisorSelect = document.getElementById('supervisor_select');
        const allSupervisors = Array.from(supervisorSelect.querySelectorAll('option:not([value=""])'));
        
        function filterSupervisors() {
            const selectedShift = shiftSelect.value;
            let currentSelected = supervisorSelect.value;
            let hasValidOption = false;

            allSupervisors.forEach(opt => {
                const optShift = opt.getAttribute('data-shift');
                if (!selectedShift || optShift === selectedShift) {
                    opt.style.display = '';
                    if (opt.value === currentSelected) hasValidOption = true;
                } else {
                    opt.style.display = 'none';
                    opt.selected = false;
                }
            });

            if (!hasValidOption && selectedShift) {
                supervisorSelect.value = "";
            }
        }

        shiftSelect.addEventListener('change', filterSupervisors);
        filterSupervisors();
    });

    function syncNet() {
        const gross = parseFloat(document.getElementById('raw_weight').value || 0);
        document.getElementById('net_display').value = gross > 0 ? gross.toFixed(1) + ' kg (= Gross)' : '';
        document.getElementById('net_hidden').value = gross;
        updateBagTotal();
    }

    // State
    let initialDataStr = document.getElementById('initial_shifts_data').value;
    let shiftsData = JSON.parse(initialDataStr || '[]');
    let activeShiftId = null;

    // Shift Masters for dropdowns
    const shiftMasters = [
        @if(isset($shifts) && !$shifts->isEmpty())
            @foreach($shifts as $s)
            { code: '{{ $s->shift_name }}', name: '{{ $s->shift_name }}', time: '{{ $s->start_time && $s->end_time ? \Carbon\Carbon::parse($s->start_time)->format("h:i A") . " - " . \Carbon\Carbon::parse($s->end_time)->format("h:i A") : "" }}' },
            @endforeach
        @else
        { code: 'C', name: 'C', time: '17:00 - 21:00' },
        { code: 'A', name: 'A', time: '09:00 - 13:00' },
        { code: 'B', name: 'B', time: '13:00 - 17:00' }
        @endif
    ];

    function generateId() {
        return Math.random().toString(36).substr(2, 9);
    }

    function getShiftDate(code) {
        let d = new Date();
        if (code === 'C') {
            d.setDate(d.getDate() - 1);
        }
        return d.toISOString().split('T')[0];
    }

    function addShiftRow() {
        let code = 'C';
        if (shiftsData.length > 0) {
            code = 'A';
            if (shiftsData.some(s => s.shift_code === 'A')) {
                code = 'B';
            }
        }
        let master = shiftMasters.find(m => m.code === code) || shiftMasters[0];

        let newShiftId = generateId();
        shiftsData.push({
            id: newShiftId,
            shift_code: master.code,
            shift_name: master.name,
            shift_time: master.time,
            shift_date: getShiftDate(master.code),
            carry_in: 0,
            bags: []
        });

        activeShiftId = newShiftId;
        renderAll();
    }

    function removeShift(id) {
        if(confirm('Remove this shift and its bags?')) {
            shiftsData = shiftsData.filter(s => s.id !== id);
            if (activeShiftId === id) {
                activeShiftId = shiftsData.length ? shiftsData[0].id : null;
            }
            renderAll();
        }
    }

    function updateShiftField(id, field, value) {
        let shift = shiftsData.find(s => s.id === id);
        if (shift) {
            shift[field] = value;
            if (field === 'shift_code') {
                let master = shiftMasters.find(m => m.code === value);
                if (master) {
                    shift.shift_name = master.name;
                    shift.shift_time = master.time;
                    shift.shift_date = getShiftDate(master.code);
                    if (master.code !== 'C') {
                        shift.carry_in = 0;
                    }
                }
            }
            renderAll();
        }
    }

    function addBagToCurrentShift() {
        const limit = getNetLimit();
        if (limit <= 0) {
            alert('Enter gross weight first, then add granulation bags.');
            return;
        }

        let bagNo = document.getElementById('input_bag_no').value.trim();
        let bagWeight = parseFloat(document.getElementById('input_bag_weight').value);

        if (!bagNo || isNaN(bagWeight) || bagWeight <= 0) {
            alert('Please enter a valid bag number and weight.');
            return;
        }

        let shift = shiftsData.find(s => s.id === activeShiftId);
        if (shift) {
            shift.bags.push({
                id: generateId(),
                bag_no: bagNo,
                weight: bagWeight
            });
            document.getElementById('input_bag_no').value = '';
            document.getElementById('input_bag_weight').value = '';
            renderAll();
        }
    }

    function removeBag(shiftId, bagId) {
        if(confirm('Remove this bag?')) {
            let shift = shiftsData.find(s => s.id === shiftId);
            if (shift) {
                shift.bags = shift.bags.filter(b => b.id !== bagId);
                renderAll();
            }
        }
    }

    function switchTab(id) {
        activeShiftId = id;
        renderAll();
    }

    function renderAll() {
        renderShiftsTable();
        renderTabs();
        renderActiveShiftBags();
        updateBagTotal();
    }

    function renderShiftsTable() {
        const tbody = document.getElementById('shift-rows');
        tbody.innerHTML = '';

        shiftsData.forEach((shift) => {
            let optionsHtml = shiftMasters.map(m =>
                `<option value="${m.code}" ${shift.shift_code === m.code ? 'selected' : ''}>${m.code}</option>`
            ).join('');

            let card = document.createElement('div');
            card.style.padding = "20px";
            card.style.border = "1px solid #e2e8f0";
            card.style.borderRadius = "12px";
            card.style.backgroundColor = "#fff";
            card.style.position = "relative";

            card.innerHTML = `
                <div class="grn-fields-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
                    <div class="grn-field">
                        <label>Shift Code <span class="req">*</span></label>
                        <select onchange="updateShiftField('${shift.id}', 'shift_code', this.value)">
                            ${optionsHtml}
                        </select>
                    </div>
                  
                    <div class="grn-field">
                        <label>Shift Time</label>
                        <input type="text" value="${shift.shift_time}" onchange="updateShiftField('${shift.id}', 'shift_time', this.value)">
                    </div>
                    <div class="grn-field" style="padding-right: 32px;">
                        <label>Shift Date</label>
                        <input type="date" value="${shift.shift_date}" onchange="updateShiftField('${shift.id}', 'shift_date', this.value)">
                    </div>
                </div>
                <button type="button" class="action-btn-sm del" style="position:absolute; top: 16px; right: 16px; border:none; background:transparent; color:#ef4444; cursor:pointer;" onclick="removeShift('${shift.id}')" title="Delete">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            tbody.appendChild(card);
        });

        if (shiftsData.length === 0) {
            tbody.innerHTML = `<div style="text-align:center; padding: 24px; border: 1px dashed #cbd5e1; border-radius: 12px; color: #64748b; background: #fff;">No shifts added yet. Click "+ Add Shift" to begin.</div>`;
        }
    }

    function renderTabs() {
        const tabsWrap = document.getElementById('shift-tabs');
        tabsWrap.innerHTML = '';

        shiftsData.forEach(shift => {
            let btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'tab-btn' + (shift.id === activeShiftId ? ' active' : '');
            btn.style.padding = '12px 20px';
            btn.style.border = 'none';
            btn.style.background = 'transparent';
            btn.style.borderBottom = shift.id === activeShiftId ? '3px solid var(--green)' : '3px solid transparent';
            btn.style.color = shift.id === activeShiftId ? 'var(--green)' : '#64748b';
            btn.style.fontWeight = '800';
            btn.style.cursor = 'pointer';
            btn.innerHTML = `${shift.shift_code}`;
            btn.onclick = () => switchTab(shift.id);
            tabsWrap.appendChild(btn);
        });
    }

    function renderActiveShiftBags() {
        const loggerBox = document.getElementById('logger-box');
        const bagList = document.getElementById('bag-list');
        const emptyState = document.getElementById('bag-list-empty');
        const totalElem = document.getElementById('shift-total-weight');
        const shiftNameElem = document.getElementById('total-shift-name');
        const titleElem = document.getElementById('logger-title');

        if (!activeShiftId || shiftsData.length === 0) {
            loggerBox.style.display = 'none';
            return;
        }

        loggerBox.style.display = 'block';
        let shift = shiftsData.find(s => s.id === activeShiftId);

        titleElem.innerHTML = `<i class="fa-solid fa-tag"></i> Granulation Bag Logger — ${shift.shift_code}`;
        shiftNameElem.innerText = `${shift.shift_code}`;

        bagList.innerHTML = '';
        let totalWt = 0;

        if (shift.bags.length > 0) {
            emptyState.style.display = 'none';
            bagList.style.display = 'table-row-group';

            shift.bags.forEach(bag => {
                totalWt += parseFloat(bag.weight);
                let tr = document.createElement('tr');
                tr.id = `bag-row-${bag.id}`;
                tr.innerHTML = `
                    <td style="font-weight:700; padding:8px 14px; border-top:1px solid #f1f5f9;">${bag.bag_no}</td>
                    <td style="padding:8px 14px; border-top:1px solid #f1f5f9;">${parseFloat(bag.weight).toFixed(1)}</td>
                    <td style="text-align:right; padding:8px 14px; border-top:1px solid #f1f5f9;">
                        <button type="button" style="border:none; background:transparent; color:#ef4444; cursor:pointer;" onclick="removeBag('${shift.id}', '${bag.id}')"><i class="fa-solid fa-xmark"></i></button>
                    </td>
                `;
                bagList.appendChild(tr);
            });
        } else {
            emptyState.style.display = 'block';
            bagList.style.display = 'none';
        }

        totalElem.innerText = totalWt.toFixed(1) + ' kg';
    }

    function getBagTotal() {
        let total = 0;
        shiftsData.forEach(shift => {
            shift.bags.forEach(bag => {
                total += parseFloat(bag.weight || 0);
            });
        });
        return total;
    }

    function getNetLimit() {
        return parseFloat(document.getElementById('net_hidden').value || 0);
    }

    function updateBagTotal() {
        const limit = getNetLimit();
        const total = getBagTotal();

        if (limit > 0 && total > limit + 0.001) {
            alert(`Bag total (${total.toFixed(1)} kg) exceeds net weight (${limit.toFixed(1)} kg).`);
        }
    }

    function submitForm() {
        if (shiftsData.length === 0) {
            alert('Please add at least one shift before saving.');
            return;
        }
        document.getElementById('bag_data_json').value = JSON.stringify(shiftsData);
        document.getElementById('imp-form').submit();
    }

    // Init
    if (shiftsData.length === 0 && '{{ $editing }}' !== '1') {
        addShiftRow();
    } else if (shiftsData.length > 0) {
        // Ensure bags have ids if legacy
        shiftsData.forEach(s => {
            if (!s.id) s.id = generateId();
            if (s.bags) {
                s.bags.forEach((b, index) => {
                    if (!b.id) b.id = generateId();
                });
            }
        });
        activeShiftId = shiftsData[0].id;
        renderAll();
    } else if ('{{ $editing }}' === '1') {
        addShiftRow();
    }

    syncNet();
    updateBagTotal();
</script>
@endsection
