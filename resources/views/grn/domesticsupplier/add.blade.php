@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', isset($lot) ? 'Edit ' . $lot->lot_no : 'Add Domestic Supplier Lot | Austro Carbon ERP')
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

<style>
    .domestic-form-panel {
        padding: 0;
        overflow: hidden;
        border-color: #cfe7cf;
        box-shadow: 0 12px 32px rgba(15, 32, 24, 0.06);
    }

    .domestic-form-panel .grn-panel-head {
        padding: 20px 22px 16px;
        margin: 0;
        background: linear-gradient(180deg, #fbfefa 0%, #f4faf2 100%);
        border-bottom: 1px solid #e1f0dd;
    }

    .domestic-lot-form {
        padding: 18px 22px 22px;
    }

    .domestic-status-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }

    .domestic-status-item {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 62px;
        padding: 12px 14px;
        border: 1px solid #d8ecd4;
        border-radius: 10px;
        background: #fbfdfa;
    }

    .domestic-status-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        background: #ecfdf3;
        color: var(--green);
    }

    .domestic-status-item:nth-child(2) .domestic-status-icon {
        background: #eef6ff;
        color: #1d4ed8;
    }

    .domestic-status-item:nth-child(3) .domestic-status-icon {
        background: #fff7ed;
        color: #b45309;
    }

    .domestic-status-item:nth-child(4) .domestic-status-icon {
        background: #f0f8ed;
        color: #4d7c0f;
    }

    .domestic-status-label {
        display: block;
        margin-bottom: 3px;
        font-size: 0.58rem;
        font-weight: 900;
        color: #7a9480;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .domestic-status-value {
        display: block;
        font-size: 0.78rem;
        font-weight: 900;
        color: #0f2018;
        line-height: 1.25;
    }

    .domestic-lot-form .grn-section-divider {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 18px 0 10px;
        padding: 0;
        border: 0;
        color: #315f38;
        letter-spacing: 0.08em;
    }

    .domestic-lot-form .grn-section-divider::before {
        content: "";
        width: 6px;
        height: 18px;
        border-radius: 99px;
        background: var(--green);
    }

    .domestic-lot-form .grn-fields-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        padding: 14px;
        margin-bottom: 14px;
        border: 1px solid #e1f0dd;
        border-radius: 12px;
        background: #fbfdfa;
    }

    .domestic-lot-form .grn-field-2 {
        grid-column: span 2;
    }

    .domestic-lot-form .grn-field-wide {
        grid-column: 1 / -1;
    }

    .domestic-lot-form .grn-field label {
        color: #53785a;
    }

    .domestic-lot-form .grn-field input,
    .domestic-lot-form .grn-field select,
    .domestic-lot-form .grn-field textarea {
        min-height: 42px;
        background: #fff;
        border-color: #d8ecd4;
    }

    .domestic-lot-form .grn-field input[readonly] {
        background: #f0f8ed;
    }

    .domestic-feature-card {
        position: relative;
        display: grid;
        grid-template-columns: minmax(220px, 0.62fr) minmax(0, 1.38fr);
        gap: 0;
        margin-bottom: 16px;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 10px 26px rgba(15, 32, 24, 0.045);
    }

    .domestic-card-aside {
        padding: 18px;
        border-right: 1px solid #d8ecd4;
        background: linear-gradient(180deg, #f8fcf5 0%, #eef8ed 100%);
    }

    .domestic-card-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        margin-bottom: 12px;
        border-radius: 12px;
        background: var(--green);
        color: #fff;
        box-shadow: 0 8px 18px rgba(28, 122, 57, 0.18);
    }

    .domestic-card-kicker {
        display: block;
        margin-bottom: 5px;
        color: #7a9480;
        font-size: 0.58rem;
        font-weight: 900;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .domestic-card-title {
        margin: 0 0 7px;
        color: #0f2018;
        font-size: 0.96rem;
        font-weight: 900;
        line-height: 1.25;
    }

    .domestic-card-copy {
        margin: 0;
        color: #5f7b65;
        font-size: 0.72rem;
        line-height: 1.55;
        font-weight: 650;
    }

    .domestic-card-body {
        padding: 16px;
    }

    .domestic-card-body .grn-fields-grid {
        padding: 0;
        margin: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
    }

    .domestic-supplier-preview,
    .domestic-carry-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 12px;
        padding: 11px 12px;
        border: 1px solid #d8ecd4;
        border-radius: 10px;
        background: #f8faf7;
        color: #45674c;
        font-size: 0.72rem;
        font-weight: 750;
        line-height: 1.45;
    }

    .domestic-supplier-preview i,
    .domestic-carry-note i {
        margin-top: 2px;
        color: var(--green);
    }

    .domestic-weight-card .domestic-card-aside {
        background: linear-gradient(180deg, #f8fbff 0%, #edf6ff 100%);
    }

    .domestic-weight-card .domestic-card-icon {
        background: #1d4ed8;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.16);
    }

    .domestic-weight-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 12px;
    }

    .domestic-weight-tile {
        min-height: 70px;
        padding: 12px;
        border: 1px solid #d8ecd4;
        border-radius: 10px;
        background: #fbfdfa;
    }

    .domestic-weight-tile span {
        display: block;
        margin-bottom: 5px;
        color: #7a9480;
        font-size: 0.58rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .domestic-weight-tile strong {
        display: block;
        color: #0f2018;
        font-size: 1rem;
        font-weight: 900;
    }

    .domestic-weight-tile.net strong {
        color: var(--green);
    }

    .domestic-carry-card .domestic-card-aside {
        background: linear-gradient(180deg, #fffaf0 0%, #f3faef 100%);
    }

    .domestic-carry-card .domestic-card-icon {
        background: #6b8f2a;
        box-shadow: 0 8px 18px rgba(107, 143, 42, 0.16);
    }

    .domestic-carry-card .grn-field:first-child {
        grid-column: span 2;
    }

    .domestic-available-box {
        min-height: 42px;
        display: flex;
        align-items: center;
        padding: 9px 12px;
        border: 1px solid #bfe4c2;
        border-radius: 9px;
        background: #ecfdf3;
        color: #14532d;
        font-size: 0.88rem;
        font-weight: 900;
    }

    .domestic-lot-form .bag-logger {
        margin-top: 0;
        padding: 16px 18px;
        background: #fbfdfa;
        border-color: #d8ecd4;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    .domestic-lot-form .bag-row-labels,
    .domestic-lot-form .bag-row {
        grid-template-columns: minmax(110px, 150px) minmax(130px, 180px) 40px;
        align-items: start;
    }

    .domestic-lot-form .bag-row {
        padding: 10px;
        border: 1px solid #e5f0e0;
        border-radius: 12px;
        background: #fff;
    }

    .domestic-lot-form .bag-row input {
        height: 42px;
    }

    .domestic-lot-form .bag-total-row,
    .domestic-lot-form .bag-limit-message {
        width: min(100%, 370px);
    }

    .domestic-lot-form .grn-submit-row {
        position: sticky;
        bottom: 0;
        z-index: 5;
        margin: 18px -22px -22px;
        padding: 14px 22px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
    }

    @media (max-width: 1120px) {

        .domestic-status-strip,
        .domestic-lot-form .grn-fields-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .domestic-feature-card {
            grid-template-columns: 1fr;
        }

        .domestic-card-aside {
            border-right: 0;
            border-bottom: 1px solid #d8ecd4;
        }
    }

    @media (max-width: 760px) {

        .domestic-status-strip,
        .domestic-lot-form .grn-fields-grid {
            grid-template-columns: 1fr;
        }

        .domestic-lot-form .grn-field-2,
        .domestic-lot-form .grn-field-wide {
            grid-column: 1;
        }

        .domestic-lot-form {
            padding: 14px;
        }

        .domestic-lot-form .grn-submit-row {
            margin: 18px -14px -14px;
            padding: 14px;
        }

        .domestic-weight-summary {
            grid-template-columns: 1fr;
        }

        .domestic-carry-card .grn-field:first-child {
            grid-column: 1;
        }
    }
</style>

<div class="kl-page">
    {{-- HERO --}}
    <div class="grn-hero">
        <div class="grn-hero-copy">
            <h2>
                <i class="fa-solid fa-{{ $editing ? 'pen-to-square' : 'store' }}" style="margin-right:8px;opacity:0.85;"></i>
                {{ $editing ? 'Edit Lot — ' . $lot->lot_no : 'Register Domestic Supplier Lot' }}
            </h2>
            <p>{{ $editing ? 'Update supplier details, QC weights, and granulation bag log.' : 'Domestic coconut shell supplier (ASP-xxx). Enter QC weights and log each granulation bag.' }}</p>
        </div>
        <div class="grn-hero-badge"><i class="fa-solid fa-layer-group"></i> ASP · Stage 1</div>
    </div>

    <div class="grn-panel domestic-form-panel">
        <div class="grn-panel-head">
            <div class="grn-stripe"></div>
            <div>
                <div class="grn-panel-title">{{ $editing ? 'Edit Lot Entry' : 'New Lot Entry' }}</div>
                <div class="grn-panel-sub">Domestic Supplier — ASP-xxx · QC check required</div>
            </div>
        </div>

        <form
            action="{{ $editing ? route('grn.domestic.update', $lot->id) : route('grn.domestic.store') }}"
            method="POST"
            id="asp-form"
            class="domestic-lot-form">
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

            <div class="domestic-status-strip">
                <div class="domestic-status-item">
                    <span class="domestic-status-icon"><i class="fa-solid fa-hashtag"></i></span>
                    <span>
                        <span class="domestic-status-label">Lot</span>
                        <span class="domestic-status-value">{{ $lotNo }}</span>
                    </span>
                </div>
                <div class="domestic-status-item">
                    <span class="domestic-status-icon"><i class="fa-solid fa-scale-balanced"></i></span>
                    <span>
                        <span class="domestic-status-label">QC Basis</span>
                        <span class="domestic-status-value">Gross - Waste</span>
                    </span>
                </div>
                <div class="domestic-status-item">
                    <span class="domestic-status-icon"><i class="fa-solid fa-tags"></i></span>
                    <span>
                        <span class="domestic-status-label">Bag Log</span>
                        <span class="domestic-status-value">QR tagged bags</span>
                    </span>
                </div>
                <div class="domestic-status-item">
                    <span class="domestic-status-icon"><i class="fa-solid fa-rotate-left"></i></span>
                    <span>
                        <span class="domestic-status-label">Carry Forward</span>
                        <span class="domestic-status-value">Raw material stock</span>
                    </span>
                </div>
            </div>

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
            <div class="grn-section-divider">Section 2 — Supplier Information</div>
            <div class="grn-fields-grid">
                <div class="grn-field grn-field-2">
                    <label>Supplier Name <span class="req">*</span></label>
                    <select name="supplier_name" id="supplier_name_select" required>
                        <option value="">Select Supplier</option>
                        @if(isset($suppliers) && !$suppliers->isEmpty())
                        @foreach($suppliers as $sup)
                        <option value="{{ $sup->supplier_name }}" data-region="{{ $sup->location }}" {{ ($editing && $lot->supplier_name === $sup->supplier_name) ? 'selected' : '' }}>
                            {{ $sup->supplier_name }}
                        </option>
                        @endforeach
                        @else
                        <option value="Kovai Charcoal Suppliers" data-region="Coimbatore" {{ ($editing && $lot->supplier_name === 'Kovai Charcoal Suppliers') ? 'selected' : '' }}>Kovai Charcoal Suppliers</option>
                        @endif
                    </select>
                </div>
                <div class="grn-field grn-field-2">
                    <label>Supplier Region <span class="req">*</span></label>
                    <input type="text" name="supplier_region" id="supplier_region_input" placeholder="Select supplier to auto-fill" required readonly
                        value="{{ $editing ? $lot->supplier_region : '' }}" style="background:#f9fafb;cursor:not-allowed;">
                </div>
            </div>
            <!-- <div class="grn-field">
                <label>Invoice No</label>
                <input type="text" name="invoice_no" placeholder="e.g. INV-2024-001"
                       value="{{ $editing ? $lot->invoice_no : '' }}">
            </div>
            <div class="grn-field">
                <label>Invoice Date</label>
                <input type="date" name="invoice_date"
                       value="{{ $editing && $lot->invoice_date ? \Carbon\Carbon::parse($lot->invoice_date)->format('Y-m-d') : '' }}">
            </div>
            <div class="grn-field">
                <label>Purchase Rate (₹/kg)</label>
                <input type="number" name="purchase_rate" step="0.01" placeholder="e.g. 12.50"
                       value="{{ $editing ? $lot->purchase_rate : '' }}">
            </div>
        </div> -->

            {{-- SECTION 3 — QC & WEIGHT --}}
            <div class="grn-section-divider">Section 3 — QC &amp; Weight Entry</div>
            <div class="grn-fields-grid">
                <div class="grn-field">
                    <label>Gross Weight (kg) <span class="req">*</span></label>
                    <input type="number" id="raw_weight" name="raw_weight" step="0.01" placeholder="e.g. 5000" required
                        value="{{ $editing ? $lot->raw_weight : '' }}" oninput="calcNet()">
                </div>
                <div class="grn-field">
                    <label>Waste / Stone Loss (kg)</label>
                    <input type="number" id="waste_weight" name="waste_weight" step="0.01" placeholder="e.g. 150"
                        value="{{ $editing ? $lot->waste_weight : '0' }}" oninput="calcNet()">
                </div>
                <div class="grn-field">
                    <label>Net Usable Weight (kg)</label>
                    <input type="text" id="net_weight_display" placeholder="Auto-calculated" readonly>
                    <input type="hidden" id="net_weight_hidden" name="net_weight">
                </div>
                <div class="grn-field grn-field-wide">
                    <label>QC Notes</label>
                    <textarea name="qc_notes" placeholder="e.g. Good quality shell, minimal moisture…">{{ $editing ? $lot->qc_notes : '' }}</textarea>
                </div>
            </div>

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
                <a href="{{ route('grn.domestic.index') }}" class="grn-back-btn">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
                <button type="button" class="grn-reset-btn"
                    onclick="document.getElementById('asp-form').reset(); shiftsData = []; renderAll(); calcNet(); toggleCarryForward();">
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

    function calcNet() {
        const gross = parseFloat(document.getElementById('raw_weight').value || 0);
        const waste = parseFloat(document.getElementById('waste_weight').value || 0);
        const net = Math.max(0, gross - waste);
        document.getElementById('net_weight_display').value = net > 0 ? net.toFixed(1) + ' kg' : '';
        document.getElementById('net_weight_hidden').value = net;
        updateText('gross_weight_tile', gross.toFixed(1) + ' kg');
        updateText('waste_weight_tile', waste.toFixed(1) + ' kg');
        updateText('net_weight_tile', net.toFixed(1) + ' kg');
        updateBagTotal();
        calcAvailableForKiln();
    }

    function updateText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    function enhanceDomesticSections() {
        enhanceSection(
            'Section 2',
            'domestic-supplier-card',
            'fa-truck-field',
            'Domestic Source',
            'Supplier and origin mapping',
            'Choose the supplier and the region will be filled from the supplier master.',
            'Domestic lots use QC deduction before bag-by-bag stock is sent to kiln.'
        );

        const weightCard = enhanceSection(
            'Section 3',
            'domestic-weight-card',
            'fa-scale-balanced',
            'QC Weights',
            'Net usable stock calculation',
            'Enter gross weight and waste loss. The system calculates usable weight and limits bag entry against that quantity.',
            ''
        );
        if (weightCard && !weightCard.querySelector('.domestic-weight-summary')) {
            const summary = document.createElement('div');
            summary.className = 'domestic-weight-summary';
            summary.innerHTML = `
            <div class="domestic-weight-tile"><span>Gross</span><strong id="gross_weight_tile">0.0 kg</strong></div>
            <div class="domestic-weight-tile"><span>Waste</span><strong id="waste_weight_tile">0.0 kg</strong></div>
            <div class="domestic-weight-tile net"><span>Net Usable</span><strong id="net_weight_tile">0.0 kg</strong></div>`;
            weightCard.querySelector('.domestic-card-body').appendChild(summary);
        }

        const carryCard = enhanceSection(
            'Section 5',
            'domestic-carry-card',
            'fa-rotate-left',
            'Previous Balance',
            'Carry unprocessed stock forward',
            'Use this when some coconut shell was not properly boiled, ground, or cleared for the current bagging cycle.',
            'Available for kiln = bag running total + carry-forward quantity.'
        );
        if (carryCard && !document.getElementById('available_for_kiln_box')) {
            const display = document.getElementById('available_for_kiln_display');
            if (display) {
                display.style.display = 'none';
                const box = document.createElement('div');
                box.className = 'domestic-available-box';
                box.id = 'available_for_kiln_box';
                box.textContent = display.value || '0.0 kg';
                display.parentNode.insertBefore(box, display);
            }
        }
    }

    function enhanceSection(sectionText, cardClass, iconClass, kicker, title, copy, helper) {
        const divider = Array.from(document.querySelectorAll('.grn-section-divider'))
            .find(el => el.textContent.trim().startsWith(sectionText));
        if (!divider) return null;

        const grid = divider.nextElementSibling;
        if (!grid || !grid.classList.contains('grn-fields-grid') || grid.closest('.domestic-feature-card')) {
            return grid ? grid.closest('.domestic-feature-card') : null;
        }

        const card = document.createElement('div');
        card.className = `domestic-feature-card ${cardClass}`;
        card.innerHTML = `
        <div class="domestic-card-aside">
            <div class="domestic-card-icon"><i class="fa-solid ${iconClass}"></i></div>
            <span class="domestic-card-kicker">${kicker}</span>
            <h3 class="domestic-card-title">${title}</h3>
            <p class="domestic-card-copy">${copy}</p>
        </div>
        <div class="domestic-card-body"></div>`;

        grid.parentNode.insertBefore(card, grid);
        card.querySelector('.domestic-card-body').appendChild(grid);

        if (helper) {
            const note = document.createElement('div');
            note.className = cardClass === 'domestic-carry-card' ? 'domestic-carry-note' : 'domestic-supplier-preview';
            note.innerHTML = `<i class="fa-solid fa-circle-info"></i><span>${helper}</span>`;
            card.querySelector('.domestic-card-body').appendChild(note);
        }

        return card;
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
            alert('Enter gross and waste weight first, then add granulation bags.');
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
        return parseFloat(document.getElementById('net_weight_hidden').value || 0);
    }

    function updateBagTotal() {
        const limit = getNetLimit();
        const total = getBagTotal();

        if (limit > 0 && total > limit + 0.001) {
            alert(`Bag total (${total.toFixed(1)} kg) exceeds net usable weight (${limit.toFixed(1)} kg).`);
        }
        calcAvailableForKiln();
    }

    function submitForm() {
        if (shiftsData.length === 0) {
            alert('Please add at least one shift before saving.');
            return;
        }
        document.getElementById('bag_data_json').value = JSON.stringify(shiftsData);
        document.getElementById('asp-form').submit();
    }

    function toggleCarryForward() {
        const el = document.getElementById('has_carry_forward');
        if (!el) return;
        const hasCarry = el.value === 'yes';
        document.getElementById('carry_forward_field').style.display = hasCarry ? 'block' : 'none';
        document.getElementById('carry_forward_reason').disabled = !hasCarry;
        if (!hasCarry) document.getElementById('carry_forward_kg').value = 0;
        calcAvailableForKiln();
    }

    function calcAvailableForKiln() {
        const bagTotal = getBagTotal();
        const el = document.getElementById('has_carry_forward');
        const hasCarry = el && el.value === 'yes';
        const carryKg = hasCarry && document.getElementById('carry_forward_kg') ? parseFloat(document.getElementById('carry_forward_kg').value || 0) : 0;
        const available = bagTotal + carryKg;

        const display = document.getElementById('available_for_kiln_display');
        if (display) display.value = available > 0 ? available.toFixed(1) + ' kg' : '';

        updateText('available_for_kiln_box', available > 0 ? available.toFixed(1) + ' kg' : '0.0 kg');
    }

    // Supplier Auto-fill Region
    document.getElementById('supplier_name_select').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const region = selectedOption.getAttribute('data-region') || '';
        document.getElementById('supplier_region_input').value = region;
    });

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

    enhanceDomesticSections();
    calcNet();
    updateBagTotal();
    toggleCarryForward();
</script>
@endsection
