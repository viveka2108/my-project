@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Raw Material Handling – Stage 1 | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')

@section('content')
<style>
    /* HERO */
    .grn-hero {
        background: var(--green);
        border-radius: 14px;
        padding: 20px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .grn-hero::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        pointer-events: none;
    }

    .grn-hero::after {
        content: '';
        position: absolute;
        bottom: -40px;
        left: 30%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.04);
        pointer-events: none;
    }

    .grn-hero-copy h2 {
        font-size: 1.15rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
    }

    .grn-hero-copy p {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.55;
        max-width: 720px;
    }

    .grn-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 0.74rem;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        flex-shrink: 0;
        z-index: 1;
        backdrop-filter: blur(4px);
    }

    /* METRICS */
    .grn-metrics-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .grn-metric-card {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 12px;
        padding: 14px 18px;
    }

    .grn-metric-label {
        font-size: 0.6rem;
        font-weight: 800;
        color: #7a9480;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        margin-bottom: 4px;
    }

    .grn-metric-value {
        font-size: 1.3rem;
        font-weight: 900;
        color: #0f2018;
        line-height: 1.1;
    }

    .grn-metric-hint {
        font-size: 0.63rem;
        color: #9aba91;
        margin-top: 3px;
    }

    /* MAIN LAYOUT: full width, no sidebar */
    .grn-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        align-items: start;
    }

    /* FORM STYLES */
    .kl-form {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
    }

    .kl-form-head {
        background: var(--green);
        padding: 18px 26px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-form-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        flex-shrink: 0;
    }

    .kl-form-head h3 {
        font-size: 0.98rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }

    .kl-form-head p {
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 4px 0 0;
    }

    .kl-form-body {
        padding: 26px;
    }

    .kl-form-section-label {
        font-size: 0.62rem;
        font-weight: 800;
        color: #9aba91;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
    }

    .kl-form-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5f0e0;
    }

    .kl-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 14px;
    }

    .kl-field-wide {
        grid-column: 1 / -1;
    }

    .kl-field-2 {
        grid-column: span 2;
    }

    .kl-field-3 {
        grid-column: span 3;
    }

    .kl-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        color: #3d5e3f;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px;
    }

    .kl-field label span.req {
        color: #ef4444;
    }

    .kl-field input,
    .kl-field select,
    .kl-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1.5px solid #d1e8cc;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #1b2d20;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        appearance: auto;
    }

    .kl-field input:focus,
    .kl-field select:focus,
    .kl-field textarea:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12);
    }

    .kl-field textarea {
        resize: vertical;
        min-height: 64px;
    }

    .kl-field input[readonly] {
        background: #f4f8f2;
        color: #49604d;
        border-color: #dbe8d7;
        cursor: not-allowed;
    }

    .kl-form-footer {
        padding: 18px 26px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .kl-btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 11px 24px;
        cursor: pointer;
        transition: opacity 0.2s;
        box-shadow: 0 4px 14px rgba(47, 97, 48, 0.28);
    }

    .kl-btn-submit:hover {
        opacity: 0.88;
    }

    .kl-btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        color: #6b7280;
        border: 1.5px solid #d1d5db;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .kl-btn-cancel:hover {
        background: #f3f4f6;
        color: #374151;
    }

    /* SOURCE TOGGLE */
    .source-toggle {
        display: flex;
        gap: 8px;
        margin-bottom: 22px;
    }

    .source-btn {
        flex: 1;
        padding: 11px 14px;
        border-radius: 10px;
        border: 1.5px solid #d8ecd4;
        background: #f6faf4;
        color: #27442b;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s;
        line-height: 1.3;
    }

    .source-btn .sb-code {
        font-size: 0.63rem;
        color: #9aba91;
        display: block;
        margin-top: 2px;
    }

    .source-btn:hover {
        border-color: var(--green);
        background: #edf7ea;
    }

    .source-btn.active {
        background: var(--green);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(28, 122, 57, 0.25);
    }

    .source-btn.active .sb-code {
        color: rgba(255, 255, 255, 0.75);
    }

    /* BAG LOGGER */
    .bag-logger {
        margin-top: 14px;
    }

    .bag-logger-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .bag-logger-title {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f2018;
    }

    .bag-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 7px 14px;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .bag-add-btn:hover {
        opacity: 0.88;
    }

    .bag-rows {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 8px;
    }

    .bag-row {
        display: grid;
        grid-template-columns: 72px 1fr 32px;
        gap: 6px;
        align-items: center;
    }

    .bag-row input {
        padding: 8px 10px;
        border: 1.5px solid #d1e8cc;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 600;
        color: #0f2018;
        background: #fff;
        width: 100%;
        box-sizing: border-box;
    }

    .bag-row input:focus {
        outline: none;
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.1);
        background: #fff;
    }

    .bag-del-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #fff0f0;
        border: 1px solid #efcaca;
        color: #b74949;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        transition: all 0.18s;
        flex-shrink: 0;
    }

    .bag-del-btn:hover {
        background: #b74949;
        color: #fff;
        border-color: transparent;
    }

    .bag-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        background: #f0f8ed;
        border-radius: 8px;
        border: 1px solid #d0e8c9;
        margin-top: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0f2018;
    }

    .bag-total-val {
        font-weight: 900;
        color: var(--green);
        font-size: 0.94rem;
    }

    /* RE-ROTATION */
    #sec-rerotation {
        margin-top: 14px;
        background: #f8faf7;
        border: 1px solid #d8ecd4;
        padding: 14px 16px;
        border-radius: 10px;
    }

    /* REGISTRY TABLE */
    .grn-registry-panel {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 20px 24px;
        margin-top: 18px;
    }

    .grn-registry-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .grn-tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
    }

    .grn-tbl thead th {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #9aba91;
        padding: 7px 10px;
        text-align: left;
        border-bottom: 2px solid #e5f0e0;
    }

    .grn-tbl tbody tr:nth-child(odd) {
        background: #f8faf7;
    }

    .grn-tbl tbody tr:nth-child(even) {
        background: #fff;
    }

    .grn-tbl tbody tr:hover {
        background: #ecf5e9;
    }

    .grn-tbl tbody td {
        padding: 9px 10px;
        color: #1b2d20;
        font-weight: 600;
        border-bottom: 1px solid #f0f5ee;
        vertical-align: middle;
    }

    .lot-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 0.62rem;
        font-weight: 800;
    }

    .lot-grn {
        background: #dcfce7;
        color: #15803d;
    }

    .lot-asp {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .lot-imp {
        background: #fef9c3;
        color: #92400e;
    }

    .net-val {
        font-weight: 800;
        color: var(--green);
    }

    .tbl-icon-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 7px;
        font-size: 0.62rem;
        font-weight: 700;
        cursor: pointer;
        border: none;
        transition: all 0.18s;
    }

    .tbl-edit {
        background: #f0f8ed;
        color: var(--green);
        border: 1px solid #d0e8c9;
    }

    .tbl-del {
        background: #fff0f0;
        color: #b74949;
        border: 1px solid #efcaca;
    }

    .tbl-print {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .tbl-edit:hover {
        background: var(--green);
        color: #fff;
        border-color: transparent;
    }

    .tbl-del:hover {
        background: #b74949;
        color: #fff;
        border-color: transparent;
    }

    .tbl-print:hover {
        background: #0369a1;
        color: #fff;
        border-color: transparent;
    }

    /* PAGE FOOTER */
    .grn-footer {
        margin-top: 24px;
        padding: 14px 20px;
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .grn-footer-left {
        font-size: 0.68rem;
        font-weight: 700;
        color: #4a7c52;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .grn-footer-left span {
        color: #9aba91;
        font-weight: 500;
    }

    .grn-footer-right {
        font-size: 0.65rem;
        color: #9aba91;
        font-weight: 500;
    }

    @media (max-width: 900px) {
        .source-toggle {
            flex-direction: column;
        }
        .grn-metrics-row {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 700px) {
        .kl-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .kl-grid {
            grid-template-columns: 1fr;
        }
        .kl-field-2, .kl-field-3, .kl-field-wide {
            grid-column: auto !important;
        }
        .grn-hero {
            flex-direction: column;
            align-items: flex-start;
        }
        .bag-row {
            grid-template-columns: 1fr 1fr 32px;
        }
    }
</style>


{{-- HERO --}}
<div class="kl-page">
<div class="grn-hero">
    <div class="grn-hero-copy">
        <h2><i class="fa-solid fa-boxes-stacked" style="margin-right:8px;opacity:0.85;"></i>Raw Material Handling — Stage 1</h2>
        <p>Register each incoming coconut shell lot, log bag weights, and save the entry for kiln dispatch tracking.</p>
    </div>
    <div class="grn-hero-badge">
        <i class="fa-solid fa-layer-group"></i> Stage 1 of 6
    </div>
</div>

{{-- METRICS --}}
<div class="grn-metrics-row">
    <div class="grn-metric-card">
        <div class="grn-metric-label">Total Lots Today</div>
        <div class="grn-metric-value">{{ count($sessionEntries) }}</div>
        <div class="grn-metric-hint">All sources combined</div>
    </div>
    <div class="grn-metric-card">
        <div class="grn-metric-label">GRN Lots</div>
        <div class="grn-metric-value">{{ count(array_filter($sessionEntries, fn($e) => str_starts_with($e['lot_no'] ?? '', 'GRN'))) }}</div>
        <div class="grn-metric-hint">Own raw material</div>
    </div>
    <div class="grn-metric-card">
        <div class="grn-metric-label">Supplier Lots</div>
        <div class="grn-metric-value">{{ count(array_filter($sessionEntries, fn($e) => str_starts_with($e['lot_no'] ?? '', 'ASP') || str_starts_with($e['lot_no'] ?? '', 'IMP'))) }}</div>
        <div class="grn-metric-hint">Domestic + Import</div>
    </div>
</div>

{{-- MAIN LAYOUT --}}
<div class="grn-layout">

    {{-- WIDE FORM --}}
    <div class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div>
                <h3>Register Incoming Lot</h3>
                <p>Fill all required fields, then log bags before saving</p>
            </div>
        </div>
        <div class="kl-form-body">

            <div class="source-toggle">
                <button type="button" class="source-btn active" id="btn-grn" onclick="setSource('grn')">
                    Own Raw Material<span class="sb-code">GRN-xxx</span>
                </button>
                <button type="button" class="source-btn" id="btn-asp" onclick="setSource('asp')">
                    Domestic Supplier<span class="sb-code">ASP-xxx</span>
                </button>
                <button type="button" class="source-btn" id="btn-imp" onclick="setSource('imp')">
                    International Supplier<span class="sb-code">IMP-xxx</span>
                </button>
            </div>

            <form action="{{ route('grn.add') }}" method="POST" id="grn-form">
                @csrf
                <input type="hidden" name="material_source" id="material_source" value="grn">

                <div class="kl-form-section-label"><i class="fa-solid fa-file-lines"></i> Section 1 — Lot Header</div>
                <div class="kl-grid">
                    <div class="kl-field">
                        <label>Lot Number</label>
                        <input type="text" id="lot_no" name="lot_no" value="GRN-{{ 100 + count($sessionEntries) + 1 }}" readonly>
                    </div>
                    <div class="kl-field">
                        <label>Date <span class="req">*</span></label>
                        <input type="date" id="grn_date" name="date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="kl-field">
                        <label>Shift <span class="req">*</span></label>
                        <select id="grn_shift" name="shift" required>
                            <option value="Shift A">Shift A (06:00–14:00)</option>
                            <option value="Shift B">Shift B (14:00–22:00)</option>
                            <option value="Shift C">Shift C (22:00–06:00)</option>
                        </select>
                    </div>
                    <div class="kl-field">
                        <label>Vehicle No</label>
                        <input type="text" name="vehicle_no" placeholder="e.g. TN-37-AA-1234">
                    </div>
                    <div class="kl-field kl-field-2">
                        <label>Supervisor Incharge <span class="req">*</span></label>
                        <select name="supervisor" required>
                            <option value="">Select Supervisor</option>
                            @if(isset($supervisors) && !$supervisors->isEmpty())
                            @foreach($supervisors as $sup)
                            <option value="{{ $sup->name }}" {{ data_get($entry, 'supervisor_name') === $sup->name ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                            @else
                            <option value="" disabled>No supervisor employees available</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="kl-form-section-label"><i class="fa-solid fa-truck"></i> Section 2 — Supplier Information</div>

                <div id="sec-grn" class="kl-grid">
                    <div class="kl-field kl-field-2">
                        <label>Supplier Name</label>
                        <input type="text" value="Austro Self-Source" readonly>
                    </div>
                    <div class="kl-field kl-field-2">
                        <label>Origin Region</label>
                        <input type="text" name="origin_region" placeholder="e.g. Nattathi Yard">
                    </div>
                </div>

                <div id="sec-asp" class="kl-grid" style="display:none;">
                    <div class="kl-field kl-field-2">
                        <label>Supplier Name <span class="req">*</span></label>
                        <input type="text" name="supplier_name_asp" placeholder="e.g. Kovai Charcoal Suppliers">
                    </div>
                    <div class="kl-field kl-field-2">
                        <label>Supplier Region <span class="req">*</span></label>
                        <input type="text" name="supplier_region" placeholder="e.g. Coimbatore">
                    </div>
                    <div class="kl-field">
                        <label>Invoice No</label>
                        <input type="text" name="invoice_no" placeholder="e.g. INV-2024-001">
                    </div>
                    <div class="kl-field">
                        <label>Invoice Date</label>
                        <input type="date" name="invoice_date">
                    </div>
                    <div class="kl-field">
                        <label>Purchase Rate (₹/kg)</label>
                        <input type="number" name="purchase_rate" step="0.01" placeholder="e.g. 12.50">
                    </div>
                </div>

                <div id="sec-imp" class="kl-grid" style="display:none;">
                    <div class="kl-field kl-field-2">
                        <label>Supplier Name <span class="req">*</span></label>
                        <input type="text" name="supplier_name_imp" placeholder="e.g. Lanka Shell Co.">
                    </div>
                    <div class="kl-field">
                        <label>Country of Origin <span class="req">*</span></label>
                        <select name="country_of_origin">
                            <option value="">Select Country</option>
                            <option>Sri Lanka</option>
                            <option>Indonesia</option>
                            <option>Vietnam</option>
                            <option>Philippines</option>
                            <option>Thailand</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="kl-field">
                        <label>Shipment / BL No</label>
                        <input type="text" name="bl_no" placeholder="e.g. BL-2024-0099">
                    </div>
                    <div class="kl-field">
                        <label>Port of Entry</label>
                        <input type="text" name="port_of_entry" placeholder="e.g. Thoothukudi Port">
                    </div>
                    <div class="kl-field">
                        <label>Invoice No</label>
                        <input type="text" name="invoice_no_imp" placeholder="e.g. IMP-INV-001">
                    </div>
                    <div class="kl-field">
                        <label>Currency</label>
                        <select name="currency">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="INR">INR</option>
                        </select>
                    </div>
                </div>

                <div id="sec-qc-container" style="display:none;">
                    <div id="sec-qc" class="kl-form-section-label"><i class="fa-solid fa-scale-balanced"></i> Section 3 — QC &amp; Weight Entry</div>
                    <div id="sec-qc-fields" class="kl-grid">
                        <div class="kl-field kl-field-wide" id="imp-direct-move" style="display:none; margin-bottom:8px;">
                            <span style="background:#e0f2fe; color:#0369a1; padding:6px 12px; border-radius:6px; font-size:0.75rem; font-weight:800; border:1px solid #bae6fd;">
                                <i class="fa-solid fa-bolt" style="margin-right:5px;"></i> Skip QC — Direct Move (Waste = 0 kg)
                            </span>
                        </div>
                        <div class="kl-field">
                            <label>Gross Weight (kg) <span class="req">*</span></label>
                            <input type="number" id="raw_weight" name="raw_weight" step="0.01" placeholder="e.g. 5000" oninput="calcNet()">
                        </div>
                        <div class="kl-field" id="waste-field">
                            <label>Waste / Stone Loss (kg)</label>
                            <input type="number" id="waste_weight" name="underboiled_weight" step="0.01" placeholder="e.g. 150" oninput="calcNet()">
                        </div>
                        <div class="kl-field">
                            <label>Net Usable Weight (kg)</label>
                            <input type="text" id="net_weight_display" placeholder="Auto-calculated" readonly>
                            <input type="hidden" id="net_weight_hidden" name="net_weight">
                        </div>
                        <div class="kl-field kl-field-wide">
                            <label>QC Notes</label>
                            <textarea name="qc_notes" placeholder="e.g. Good quality shell, minimal moisture…"></textarea>
                        </div>
                    </div>
                </div>

                <div class="kl-form-section-label" id="bag-logger-divider"><i class="fa-solid fa-box-archive"></i> Section 4 — Bag-by-Bag Entry</div>
                <div class="kl-panel" style="margin-top: 14px; box-shadow: none; padding: 0;">
                    <div class="kl-head" style="margin-bottom: 0; padding: 14px 20px; background: #f0f8ed; border-radius: 12px 12px 0 0; border-bottom: 1px solid #d8ecd4;">
                        <div class="kl-title" id="bag-logger-title" style="color: var(--green);">
                            <i class="fa-solid fa-tag"></i> Bag-by-Bag Entry
                        </div>
                        <button type="button" class="kl-add-btn" onclick="addBagRow()">
                            <i class="fa-solid fa-plus"></i> Add Bag
                        </button>
                    </div>
                    <div class="kl-table-wrap" style="border-radius: 0; border: none; border-bottom: 1px solid #d8ecd4;">
                        <table class="kl-table">
                            <thead style="background: var(--green);">
                                <tr>
                                    <th style="color: #fff; width: 50px; text-align: center;">#</th>
                                    <th style="color: #fff;">BAG NO</th>
                                    <th style="color: #fff;">WEIGHT (KG)</th>
                                    <th style="color: #fff; text-align: right; padding-right: 20px;">DEL</th>
                                </tr>
                            </thead>
                            <tbody id="bag-rows">
                                <tr id="bag-row-1">
                                    <td style="text-align: center; font-weight: 800; color: var(--green); background: #f4fbf2;">1</td>
                                    <td>
                                        <input type="text" value="Bag 1" readonly style="width: 100%; border: 1.5px solid #d1e8cc; border-radius: 8px; padding: 8px 10px; font-size: 0.76rem; font-weight: 800; color: #2d6636; background: #f0f8ed; box-sizing: border-box; outline: none;">
                                    </td>
                                    <td>
                                        <input type="number" name="bag_weights[]" placeholder="Weight (kg)" step="0.01" oninput="updateBagTotal()" class="bag-weight-input" required style="width: 100%; border: 1.5px solid #d1e8cc; border-radius: 8px; padding: 8px 10px; font-size: 0.76rem; font-weight: 600; color: #0f2018; box-sizing: border-box; outline: none;">
                                    </td>
                                    <td style="text-align: right; padding-right: 20px;">
                                        <button type="button" class="bag-del-btn" onclick="removeBag(1)" style="width: 30px; height: 30px; border-radius: 8px; background: #fff0f0; border: 1px solid #efcaca; color: #b74949; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 0.72rem; transition: all 0.18s;"><i class="fa-solid fa-xmark"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="padding: 16px 20px; background: #f4fbf2; border-radius: 0 0 12px 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div style="font-weight: 800; color: var(--green); display: flex; align-items: center; gap: 8px; font-size: 0.9rem;">
                            <i class="fa-solid fa-scale-unbalanced"></i> Running Total
                        </div>
                        <div class="bag-total-val" id="bag-total" style="font-size: 1.2rem; font-weight: 900; color: #0f2018;">0.0 kg</div>
                        <input type="hidden" name="bag_total_kg" id="bag_total_hidden" value="0">
                    </div>
                </div>

                <input type="hidden" name="total_bags" id="total_bags" value="1">

                <div id="sec-rerotation" style="display:none; margin-top: 14px;">
                    <div style="font-size:0.72rem; font-weight:800; color:var(--green); margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                        <i class="fa-solid fa-recycle"></i> Carry-forward bags?
                    </div>
                    <div class="kl-grid">
                        <div class="kl-field">
                            <label>Carry-forward?</label>
                            <select id="has_carry_forward" name="has_carry_forward" onchange="toggleCarryForward()">
                                <option value="no">No</option>
                                <option value="yes">Yes</option>
                            </select>
                        </div>
                        <div class="kl-field" id="carry_forward_field" style="display:none;">
                            <label>Carry-forward (kg)</label>
                            <input type="number" id="carry_forward_kg" name="carry_forward_kg" step="0.01" value="0" oninput="calcAvailableForKiln()">
                        </div>
                        <div class="kl-field">
                            <label>Available for Kiln (kg)</label>
                            <input type="text" id="available_for_kiln_display" placeholder="Auto-calculated" readonly>
                            <input type="hidden" id="available_for_kiln" name="available_for_kiln">
                        </div>
                    </div>
                </div>

            </form>

            <div class="kl-form-footer">
                <button type="button" class="kl-btn-cancel" onclick="document.getElementById('grn-form').reset();bagCount=1;document.getElementById('bag-rows').innerHTML='';addBagRow();calcAvailableForKiln();">
                    <i class="fa-solid fa-rotate"></i> Reset
                </button>
                <button type="submit" form="grn-form" class="kl-btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> Save Lot Entry
                </button>
            </div>
        </div>

    </div>
    @endsection

    @section('scripts')
    <script>
        let currentSource = 'grn';
        let bagCount = 1;

        const sourceConfig = {
            grn: {
                prefix: 'GRN',
                code: {
                    {
                        100 + count($sessionEntries) + 1
                    }
                },
                showQCContainer: false,
                showWaste: false,
                showDirectMoveBadge: false,
                bagLoggerTitle: 'Bag-by-Bag Entry',
                showRerotation: true
            },
            asp: {
                prefix: 'ASP',
                code: {
                    {
                        count(array_filter($sessionEntries, fn($e) => str_starts_with($e['lot_no'] ?? '', 'ASP'))) + 1
                    }
                },
                showQCContainer: true,
                showWaste: true,
                showDirectMoveBadge: false,
                bagLoggerTitle: 'Granulation Bag Logger',
                showRerotation: false
            },
            imp: {
                prefix: 'IMP',
                code: {
                    {
                        count(array_filter($sessionEntries, fn($e) => str_starts_with($e['lot_no'] ?? '', 'IMP'))) + 1
                    }
                },
                showQCContainer: true,
                showWaste: false,
                showDirectMoveBadge: true,
                bagLoggerTitle: 'Granulation Bag Logger',
                showRerotation: false
            }
        };

        function setSource(src) {
            currentSource = src;
            ['grn', 'asp', 'imp'].forEach(s => document.getElementById('btn-' + s).classList.toggle('active', s === src));
            document.getElementById('sec-grn').style.display = src === 'grn' ? 'grid' : 'none';
            document.getElementById('sec-asp').style.display = src === 'asp' ? 'grid' : 'none';
            document.getElementById('sec-imp').style.display = src === 'imp' ? 'grid' : 'none';

            const cfg = sourceConfig[src];
            document.getElementById('sec-qc-container').style.display = cfg.showQCContainer ? 'block' : 'none';
            document.getElementById('waste-field').style.display = cfg.showWaste ? 'block' : 'none';
            document.getElementById('imp-direct-move').style.display = cfg.showDirectMoveBadge ? 'block' : 'none';
            document.getElementById('sec-rerotation').style.display = cfg.showRerotation ? 'block' : 'none';

            document.getElementById('bag-logger-title').innerHTML =
                `<i class="fa-solid fa-tag" style="color:var(--green);margin-right:5px;"></i> ${cfg.bagLoggerTitle}`;
            document.getElementById('bag-logger-divider').innerText = `Section 4 — ${cfg.bagLoggerTitle}`;

            if (src === 'imp') document.getElementById('waste_weight').value = 0;

            document.getElementById('material_source').value = src;
            const code = cfg.prefix + '-' + (100 + cfg.code);
            document.getElementById('lot_no').value = code;

            calcNet();
            calcAvailableForKiln();
        }

        function calcNet() {
            const gross = parseFloat(document.getElementById('raw_weight').value || 0);
            const waste = parseFloat(document.getElementById('waste_weight')?.value || 0);
            const net = Math.max(0, gross - waste);
            document.getElementById('net_weight_display').value = net > 0 ? net.toFixed(1) + ' kg' : '';
            document.getElementById('net_weight_hidden').value = net;
        }

        function calcAvailableForKiln() {
            if (currentSource !== 'grn') return;
            const bagTotal = parseFloat(document.getElementById('bag_total_hidden').value || 0);
            const hasCarry = document.getElementById('has_carry_forward').value === 'yes';
            const carryKg = hasCarry ? parseFloat(document.getElementById('carry_forward_kg').value || 0) : 0;
            const available = bagTotal + carryKg;
            document.getElementById('available_for_kiln_display').value = available > 0 ? available.toFixed(1) + ' kg' : '';
            document.getElementById('available_for_kiln').value = available;
        }

        function toggleCarryForward() {
            const hasCarry = document.getElementById('has_carry_forward').value === 'yes';
            document.getElementById('carry_forward_field').style.display = hasCarry ? 'block' : 'none';
            if (!hasCarry) document.getElementById('carry_forward_kg').value = 0;
            calcAvailableForKiln();
        }

        function addBagRow() {
            bagCount++;
            const container = document.getElementById('bag-rows');
            const row = document.createElement('tr');
            row.id = 'bag-row-' + bagCount;
            row.innerHTML = `
        <td style="text-align: center; font-weight: 800; color: var(--green); background: #f4fbf2;">${bagCount}</td>
        <td>
            <input type="text" value="Bag ${bagCount}" readonly style="width: 100%; border: 1.5px solid #d1e8cc; border-radius: 8px; padding: 8px 10px; font-size: 0.76rem; font-weight: 800; color: #2d6636; background: #f0f8ed; box-sizing: border-box; outline: none;">
        </td>
        <td>
            <input type="number" name="bag_weights[]" placeholder="Weight (kg)" step="0.01" oninput="updateBagTotal()" class="bag-weight-input" required style="width: 100%; border: 1.5px solid #d1e8cc; border-radius: 8px; padding: 8px 10px; font-size: 0.76rem; font-weight: 600; color: #0f2018; box-sizing: border-box; outline: none;">
        </td>
        <td style="text-align: right; padding-right: 20px;">
            <button type="button" class="bag-del-btn" onclick="removeBag(${bagCount})" style="width: 30px; height: 30px; border-radius: 8px; background: #fff0f0; border: 1px solid #efcaca; color: #b74949; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 0.72rem; transition: all 0.18s;"><i class="fa-solid fa-xmark"></i></button>
        </td>
    `;
            container.appendChild(row);
            document.getElementById('total_bags').value = bagCount;
            updateBagTotal();
        }

        function removeBag(id) {
            const row = document.getElementById('bag-row-' + id);
            if (row) {
                row.remove();
                updateBagTotal();
            }
        }

        function updateBagTotal() {
            let total = 0;
            document.querySelectorAll('.bag-weight-input').forEach(inp => {
                total += parseFloat(inp.value || 0);
            });
            document.getElementById('bag-total').textContent = total.toFixed(1) + ' kg';
            document.getElementById('bag_total_hidden').value = total;
            calcAvailableForKiln();
        }

        setSource('grn');
    </script>
    </div>
@endsection
