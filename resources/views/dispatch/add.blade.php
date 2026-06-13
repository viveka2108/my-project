@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'New Dispatch Entry | Austro Carbon ERP')
@section('eyebrow', 'Stage 6 - Commercial')
@section('header_title', 'New Dispatch Entry')

@section('content')
<style>
    .kl-page {
        display: flex;
        flex-direction: column;
        gap: 18px
    }

    .kl-form {
        max-width: 1200px;
        margin: 0 auto;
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

    .kl-form-section {
        margin-bottom: 24px;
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
    }

    .kl-form-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5f0e0;
    }

    .kl-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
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

    .kl-field input,
    .kl-field select {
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
    .kl-field select:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12);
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

    .kl-check-row {
        display: flex !important;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 10px;
        border: 1px solid #d1e8cc;
        border-radius: 10px;
        background: #fff;
        color: #1b2d20 !important;
        font-size: 0.8rem !important;
        font-weight: 800 !important;
        letter-spacing: 0 !important;
        text-transform: none !important;
        cursor: pointer;
    }

    .kl-check-row input {
        width: 16px;
        height: 16px;
        padding: 0;
        cursor: pointer;
    }
</style>

<div class="kl-page">
    <div id="dispatch-form-panel" class="kl-form">
    <div class="kl-form-head">
        <div class="kl-form-icon"><i class="fa-solid fa-truck-fast"></i></div>
        <div>
            <h3>New Dispatch Entry</h3>
            <p>Fill container, customer, grade and lot details to log a shipment.</p>
        </div>
        <span style="margin-left:auto; padding:4px 12px; border-radius:999px; background:rgba(255,255,255,0.2); color:#fff; font-size:0.7rem; font-weight:900;">CoA Ready</span>
    </div>

    <div class="kl-form-body">
        <form action="{{ route('dispatch.store') }}" method="POST" id="form-dispatch">
            @csrf
            <div class="kl-form-section" style="margin-bottom:0;">
                <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Dispatch Information</div>
                <div class="kl-grid">
                    <div class="kl-field">
                        <label>Own Material</label>
                        <label class="kl-check-row">
                            <input type="checkbox" name="own_material" id="dispatch_own_material" value="1">
                            <span>Austro internal dispatch</span>
                        </label>
                    </div>
                    <div class="kl-field">
                        <label>Dispatch Date</label>
                        <input type="date" name="dispatch_date" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="kl-field" style="grid-column: span 2;">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name" id="dispatch_customer_name" placeholder="e.g. ACPL Singapore" required>
                    </div>
                    <div class="kl-field">
                        <label>Country</label>
                        <input type="text" name="customer_country" id="dispatch_customer_country" placeholder="e.g. Japan" required>
                    </div>
                    <div class="kl-field">
                        <label>Container No</label>
                        <input type="text" name="container_number" id="dispatch_container_number" placeholder="Auto from lot" required>
                    </div>
                    <div class="kl-field">
                        <label>Quantity (MT)</label>
                        <input type="number" name="quantity_mt" step="0.01" placeholder="11.0" required>
                    </div>
                    <div class="kl-field">
                        <label>Grade</label>
                        <input type="text" name="product_grade" id="dispatch_product_grade" placeholder="Auto from lot" readonly required>
                    </div>
                    <div class="kl-field">
                        <label>Lot Number</label>
                        <select name="lot_numbers" id="dispatch_lot_number" required>
                            <option value="">Select Lot Number</option>
                            @foreach($lots as $lot)
                                <option value="{{ $lot }}">{{ $lot }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="kl-field">
                        <label>Bag Count</label>
                        <input type="number" name="bag_count" id="dispatch_bag_count" placeholder="Auto" readonly required>
                    </div>
                    <div class="kl-field">
                        <label>Total Weight (kg)</label>
                        <input type="number" name="total_weight_kg" id="dispatch_total_weight" step="0.01" placeholder="Auto" readonly required>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
    <div class="kl-form-footer">
        <p style="margin: 0 auto 0 0; color: #6b7d6e; font-size: 0.72rem;">After saving, generate packing list and CoA from the register below.</p>
        <button class="kl-btn-submit" type="submit" form="form-dispatch">
            <i class="fa-solid fa-floppy-disk"></i> Save Dispatch
        </button>
                    <a href="{{ route('dispatch.index') }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
    </div>
</div>

<script>
    const dispatchLots = @json(($dispatchLots ?? collect())->keyBy('lot_no')->toArray());

    document.addEventListener('DOMContentLoaded', function () {
        const lotSelect = document.getElementById('dispatch_lot_number');
        const ownMaterial = document.getElementById('dispatch_own_material');
        const customerName = document.getElementById('dispatch_customer_name');
        const customerCountry = document.getElementById('dispatch_customer_country');
        const containerNumber = document.getElementById('dispatch_container_number');
        const gradeField = document.getElementById('dispatch_product_grade');
        const bagCountField = document.getElementById('dispatch_bag_count');
        const totalWeightField = document.getElementById('dispatch_total_weight');

        function fillOwnMaterialFields() {
            if (!ownMaterial?.checked) return;

            customerName.value = 'Austro Carbon Pvt Ltd';
            customerCountry.value = 'India';
        }

        function fillDispatchLotFields() {
            const lot = dispatchLots[lotSelect.value] || null;

            gradeField.value = lot?.grade_display || '';
            bagCountField.value = lot?.bag_count ?? '';
            totalWeightField.value = lot ? Number(lot.total_weight || 0).toFixed(2) : '';
            containerNumber.value = lot?.container_number || '';
            fillOwnMaterialFields();
        }

        ownMaterial?.addEventListener('change', fillOwnMaterialFields);
        lotSelect?.addEventListener('change', fillDispatchLotFields);
        fillDispatchLotFields();
    });
</script>
</div>
@endsection
