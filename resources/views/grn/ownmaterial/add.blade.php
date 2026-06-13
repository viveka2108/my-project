@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', isset($lot) ? 'Edit Lot ' . $lot->lot_no : 'Register Own Raw Material Lot | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')

@section('content')
@include('grn._shared_styles')

@php
$editing = isset($lot);
// Prepare existing bag_weights data for JS
$initialData = '[]';
if ($editing && $lot->bag_weights) {
$initialData = json_encode($lot->bag_weights);
}
@endphp

<style>
    /* Styling for shifts */

    .shift-logic-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        color: #1e3a8a;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 24px;
    }

    .tabs-wrap {
        display: flex;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 24px;
        gap: 10px;
        overflow-x: auto;
    }

    .tab-btn {
        background: transparent;
        border: none;
        padding: 12px 20px;
        font-size: 0.95rem;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-bottom: -1px;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .tab-btn.active {
        color: var(--green);
        border-bottom-color: var(--green);
    }

    .tab-btn:hover:not(.active) {
        color: #334155;
        border-bottom-color: #cbd5e1;
    }

    .tab-time {
        font-weight: 600;
        font-size: 0.8rem;
        opacity: 0.7;
        margin-left: 6px;
    }

    /* Granulation Logger Box */
    .logger-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .logger-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px dotted #a7f3d0;
    }

    .logger-head h3 {
        margin: 0;
        color: var(--green);
        font-size: 1rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .metric-badge {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        color: #166534;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .bag-entry-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 16px;
        align-items: end;
        margin-bottom: 24px;
    }

    .bag-entry-form .field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .bag-entry-form label {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #475569;
    }

    .bag-entry-form input {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        outline: none;
    }

    .bag-entry-form input:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.1);
    }

    .bag-list-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 16px;
    }

    .bag-list-table th {
        background: #0f3b1a;
        color: #fff;
        padding: 10px 14px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        text-align: left;
    }

    .bag-list-table th:first-child {
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
    }

    .bag-list-table th:last-child {
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    .bag-list-table td {
        padding: 8px 14px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
    }

    .bag-list-empty {
        text-align: center;
        padding: 24px;
        color: #64748b;
        font-size: 0.9rem;
        background: #f8fafc;
        border-radius: 8px;
    }

    .running-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 20px;
        background: #f0faf0;
        border: 1px solid #c8e6c8;
        border-radius: 8px;
        color: var(--green);
        font-weight: 800;
        font-size: 0.95rem;
    }

    .action-btn-sm {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }

    .action-btn-sm:hover {
        background: #f8fafc;
        color: #0f3b1a;
    }

    .action-btn-sm.del:hover {
        background: #fef2f2;
        color: #ef4444;
        border-color: #fecaca;
    }

    .btn-green {
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .btn-green:hover {
        background: #155f2c;
    }

    .grn-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        margin-top: 32px;
    }

    .grn-section-head h3 {
        margin: 0;
        font-size: 0.9rem;
        color: var(--green);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Custom Confirm Modal */
    .confirm-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        backdrop-filter: blur(2px);
    }

    .confirm-modal {
        background: #fff;
        width: 100%;
        max-width: 400px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .confirm-modal-header {
        background: var(--green);
        background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px);
        background-size: 10px 10px;
        height: 60px;
        position: relative;
    }

    .confirm-modal-icon {
        width: 60px;
        height: 60px;
        background: #fff;
        border: 4px solid var(--green);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--green);
        position: absolute;
        bottom: -30px;
        left: 50%;
        transform: translateX(-50%);
    }

    .confirm-modal-body {
        padding: 40px 24px 24px;
    }

    .confirm-modal-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f3b1a;
        margin-bottom: 8px;
    }

    .confirm-modal-text {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 20px;
    }

    .confirm-modal-alert {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 8px;
        padding: 12px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        text-align: left;
        margin-bottom: 24px;
    }

    .confirm-modal-alert i {
        color: #166534;
        font-size: 1rem;
        margin-top: 2px;
    }

    .confirm-modal-alert-text {
        font-size: 0.75rem;
        color: #166534;
    }

    .confirm-modal-alert-text strong {
        display: block;
        font-weight: 700;
        margin-top: 4px;
    }

    .confirm-modal-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .btn-outline-green {
        background: #fff;
        border: 1px solid var(--green);
        color: var(--green);
        padding: 10px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .btn-outline-green:hover {
        background: #f0fdf4;
    }

    .btn-solid-green {
        background: var(--green);
        border: 1px solid var(--green);
        color: #fff;
        padding: 10px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .btn-solid-green:hover {
        background: #155f2c;
        border-color: #155f2c;
    }
</style>

<div class="kl-page">
    <div class="grn-hero">
        <div class="grn-hero-copy">
            <h2>
                <i class="fa-solid fa-{{ $editing ? 'pen-to-square' : 'boxes-stacked' }}" style="margin-right:8px;opacity:0.85;"></i>
                {{ $editing ? 'Edit Own Raw Material Lot' : 'Register Own Raw Material Lot' }}
            </h2>
            <p>Austro self-sourced coconut shell. Log each bag weight and set carry-forward before saving.</p>
        </div>
        <div class="grn-hero-badge"><i class="fa-solid fa-layer-group"></i> GRN · Stage 1</div>
    </div>

    <div class="grn-panel">
        <div class="grn-panel-head" style="margin-bottom:0; border-bottom:none;">
            <div class="grn-stripe"></div>
            <div>
                <div class="grn-panel-title">{{ $editing ? 'Edit Lot Entry' : 'New Lot Entry' }}</div>
                <div class="grn-panel-sub">Own Raw Material — Austro self-source ({{ $editing ? $lot->lot_no : $lotNo }})</div>
            </div>
        </div>

        <form action="{{ $editing ? route('grn.own.update', $lot->id) : route('grn.own.store') }}" method="POST" id="grn-form">
            @csrf
            @if($editing) @method('PUT') @endif
            <input type="hidden" name="bag_data_json" id="bag_data_json" value="">
            <input type="hidden" id="initial_shifts_data" value="{{ $initialData }}">

            {{-- SECTION 1 --}}
            <div class="grn-section-head">
                <h3>Section 1 — Lot Header</h3>
            </div>
            <div class="grn-fields-grid" style="padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 24px;">
                <div class="grn-field">
                    <label>Lot Number</label>
                    <input type="text" value="{{ $editing ? $lot->lot_no : $lotNo }}" readonly style="background:#f8fafc;">
                </div>
                <div class="grn-field">
                    <label>{{ $supervisorLabel ?? 'Supervisor Incharge' }} <span class="req">*</span></label>
                    @if(isset($editing) && $editing && strtolower(session('active_role')) === 'incharge')
                        <input type="text" value="{{ $prefillSupervisor }}" readonly style="background:#f8fafc; cursor:not-allowed;" title="Created By">
                        <input type="hidden" name="supervisor" value="{{ $lot->supervisor }}">
                    @else
                        <select name="supervisor" required>
                            <option value="">Select {{ str_replace(' Incharge', '', $supervisorLabel ?? 'Supervisor') }}</option>
                            @foreach($supervisors as $sup)
                            <option value="{{ $sup->name }}" {{ (isset($prefillSupervisor) && $prefillSupervisor == $sup->name) || ($editing && $lot->supervisor == $sup->name) ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div class="grn-field">
                    <label>Vehicle No</label>
                    <input type="text" name="vehicle_no" value="{{ $editing ? $lot->vehicle_no : '' }}" placeholder="—">
                </div>
            </div>

            {{-- SECTION 2 --}}
            <div class="grn-section-head">
                <h3>Section 2 — Shift Details</h3>
                <button type="button" class="btn-green" onclick="addShiftRow()">
                    <i class="fa-solid fa-plus"></i> Add Shift
                </button>
            </div>

            <div id="shift-rows" style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 16px;">
                <!-- Rendered by JS -->
            </div>

            <div class="shift-logic-alert">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <b>Shift Logic:</b> C is yesterday shift (carry-in). A is current date shift. A and B are same date. B and C are same date.
                </div>
            </div>

            {{-- SECTION 3 --}}
            <div class="grn-section-head">
                <h3>Section 3 — Granulation Bag Logger (Per Shift)</h3>
            </div>

            <div class="tabs-wrap" id="shift-tabs">
                <!-- Rendered by JS -->
            </div>

            <div class="logger-box" id="logger-box" style="display:none;">
                <div class="logger-head">
                    <h3 id="logger-title">
                        <i class="fa-solid fa-tag"></i> Granulation Bag Logger
                    </h3>
                </div>

                <div class="bag-entry-form">
                    <div class="field">
                        <label>Bag No <span class="req">*</span></label>
                        <input type="text" id="input_bag_no" placeholder="Enter Bag No">
                    </div>
                    <div class="field">
                        <label>Weight (kg) <span class="req">*</span></label>
                        <div style="position:relative;">
                            <input type="number" id="input_bag_weight" placeholder="Enter Weight" step="0.1" style="width:100%; padding-right:40px;">
                            <span style="position:absolute; right:12px; top:11px; font-size:0.8rem; font-weight:700; color:#94a3b8;">kg</span>
                        </div>
                    </div>
                    <button type="button" class="btn-green" onclick="addBagToCurrentShift()" style="margin-bottom:2px;">
                        <i class="fa-solid fa-plus"></i> Add Bag
                    </button>
                </div>

                <table class="bag-list-table">
                    <thead>
                        <tr>
                            <th>Bag No</th>
                            <th>Weight (kg)</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bag-list">
                        <!-- Rendered by JS -->
                    </tbody>
                </table>
                <div id="bag-list-empty" class="bag-list-empty">
                    No bags added for this shift yet.
                </div>

                <div class="running-total">
                    <span><i class="fa-solid fa-boxes-stacked" style="margin-right:8px; opacity:0.8;"></i> Running Total (<span id="total-shift-name"></span>)</span>
                    <span id="shift-total-weight">0.0 kg</span>
                </div>
            </div>

            <div class="grn-submit-row" style="margin-top: 32px;">
                <a href="{{ route('grn.own.index') }}" class="grn-back-btn">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
                <button type="button" class="grn-reset-btn" onclick="showConfirmModal(() => { shiftsData = []; renderAll(); })">
                    <i class="fa-solid fa-rotate"></i> Reset
                </button>
                <button type="button" class="grn-submit-btn" onclick="submitForm()">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $editing ? 'Update Lot' : 'Save Lot Entry' }}
                </button>
            </div>
        </form>
    </div>
</div>

<div class="confirm-modal-overlay" id="custom-confirm-modal">
    <div class="confirm-modal">
        <div class="confirm-modal-header">
            <div class="confirm-modal-icon">
                <i class="fa-solid fa-trash-can"></i>
            </div>
        </div>
        <div class="confirm-modal-body">
            <div class="confirm-modal-title">Confirm Delete</div>
            <div class="confirm-modal-text">This record will be permanently removed from the system.</div>

            <div class="confirm-modal-alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div class="confirm-modal-alert-text">
                    Please review once before continuing.
                    <strong>This action cannot be undone after confirmation.</strong>
                </div>
            </div>

            <div class="confirm-modal-actions">
                <button type="button" class="btn-outline-green" onclick="closeConfirmModal()">
                    <i class="fa-solid fa-xmark"></i> Keep Record
                </button>
                <button type="button" class="btn-solid-green" id="confirm-modal-btn">
                    <i class="fa-solid fa-trash-can"></i> Delete Now
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // State
    let initialDataStr = document.getElementById('initial_shifts_data').value;
    let shiftsData = JSON.parse(initialDataStr || '[]');
    let activeShiftId = null;

    // Custom Confirm Modal Logic
    let confirmAction = null;

    function showConfirmModal(callback) {
        confirmAction = callback;
        document.getElementById('custom-confirm-modal').style.display = 'flex';
    }

    function closeConfirmModal() {
        document.getElementById('custom-confirm-modal').style.display = 'none';
        confirmAction = null;
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('confirm-modal-btn').addEventListener('click', function() {
            if (confirmAction) {
                confirmAction();
            }
            closeConfirmModal();
        });
    });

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
        // default to next available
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

        // Automatically switch to the newly added shift tab
        activeShiftId = newShiftId;

        renderAll();
    }

    function removeShift(id) {
        showConfirmModal(() => {
            shiftsData = shiftsData.filter(s => s.id !== id);
            if (activeShiftId === id) {
                activeShiftId = shiftsData.length ? shiftsData[0].id : null;
            }
            renderAll();
        });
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
        showConfirmModal(() => {
            let shift = shiftsData.find(s => s.id === shiftId);
            if (shift) {
                shift.bags = shift.bags.filter(b => b.id !== bagId);
                renderAll();
            }
        });
    }

    function switchTab(id) {
        activeShiftId = id;
        renderAll();
    }

    function renderAll() {
        renderShiftsTable();
        renderTabs();
        renderActiveShiftBags();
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
                <button type="button" class="action-btn-sm del" style="position:absolute; top: 16px; right: 16px;" onclick="removeShift('${shift.id}')" title="Delete">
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
                    <td style="font-weight:700;" class="bag-no-cell">${bag.bag_no}</td>
                    <td class="bag-wt-cell">${parseFloat(bag.weight).toFixed(1)}</td>
                    <td style="text-align:right;" class="bag-actions-cell">
                        <button type="button" class="action-btn-sm" style="margin-right:4px;" onclick="editBag('${shift.id}', '${bag.id}')"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="action-btn-sm del" onclick="removeBag('${shift.id}', '${bag.id}')"><i class="fa-solid fa-xmark"></i></button>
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

    function editBag(shiftId, bagId) {
        let shift = shiftsData.find(s => s.id === shiftId);
        let bag = shift.bags.find(b => b.id === bagId);
        let tr = document.getElementById(`bag-row-${bagId}`);
        
        tr.querySelector('.bag-no-cell').innerHTML = `<input type="text" id="edit-bag-no-${bagId}" value="${bag.bag_no}" style="width: 80px; padding: 4px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-weight:700; color:#1e293b; font-size:0.75rem; font-family:inherit;">`;
        tr.querySelector('.bag-wt-cell').innerHTML = `<input type="number" step="0.1" id="edit-bag-wt-${bagId}" value="${bag.weight}" style="width: 80px; padding: 4px 6px; border: 1px solid #cbd5e1; border-radius: 4px; color:#1e293b; font-size:0.75rem; font-family:inherit;">`;
        tr.querySelector('.bag-actions-cell').innerHTML = `
            <button type="button" class="action-btn-sm" style="margin-right:4px; background:#10b981; color:#fff; border-color:#10b981;" onclick="saveBag('${shiftId}', '${bagId}')"><i class="fa-solid fa-check"></i></button>
            <button type="button" class="action-btn-sm del" onclick="renderActiveShiftBags()"><i class="fa-solid fa-xmark"></i></button>
        `;
    }

    function saveBag(shiftId, bagId) {
        let shift = shiftsData.find(s => s.id === shiftId);
        let bagIndex = shift.bags.findIndex(b => b.id === bagId);
        
        let newNo = document.getElementById(`edit-bag-no-${bagId}`).value;
        let newWt = parseFloat(document.getElementById(`edit-bag-wt-${bagId}`).value);
        
        if (!newNo || isNaN(newWt) || newWt <= 0) {
            alert("Please enter a valid bag number and a weight greater than 0.");
            return;
        }
        
        shift.bags[bagIndex].bag_no = newNo;
        shift.bags[bagIndex].weight = newWt;
        
        renderActiveShiftBags();
    }

    function submitForm() {
        if (shiftsData.length === 0) {
            alert('Please add at least one shift before saving.');
            return;
        }
        document.getElementById('bag_data_json').value = JSON.stringify(shiftsData);
        document.getElementById('grn-form').submit();
    }

    // Init
    if (shiftsData.length === 0 && '{{ $editing }}' !== '1') {
        addShiftRow();
    } else {
        if (shiftsData.length > 0) {
            // Check for legacy flat array of bags
            if (shiftsData[0] !== undefined && typeof shiftsData[0] !== 'undefined' && !shiftsData[0].shift_code && !shiftsData[0].bags) {
                let legacyBags = shiftsData.map((b, index) => {
                    if (typeof b === 'object' && b !== null) {
                        return b;
                    }
                    return {
                        bag_no: index + 1,
                        weight: b
                    };
                });

                shiftsData = [{
                    id: generateId(),
                    shift_code: 'C',
                    shift_name: 'C (Yesterday)',
                    shift_time: '17:00 - 21:00',
                    shift_date: getShiftDate('C'),
                    carry_in: 0,
                    bags: legacyBags
                }];
            }

            // make sure ids exist
            shiftsData.forEach(s => {
                if (!s.id) s.id = generateId();
                if (s.bags) {
                    s.bags.forEach((b, index) => {
                        if (typeof b === 'object' && b !== null) {
                            if (!b.id) b.id = generateId();
                        } else {
                            s.bags[index] = {
                                id: generateId(),
                                bag_no: index + 1,
                                weight: b
                            };
                        }
                    });
                }
            });
            activeShiftId = shiftsData[0].id;
            renderAll();
        } else if ('{{ $editing }}' === '1') {
            // Even if editing, if no data, give them a row
            addShiftRow();
        }
    }
</script>
@endsection
