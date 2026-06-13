@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', (isset($receipt) ? 'Edit' : 'Add') . ' Grade Receipt | Austro Carbon ERP')
@section('eyebrow', 'Stage 6 - Commercial')
@section('header_title', (isset($receipt) ? 'Edit' : 'Add') . ' Grade Distribution Receipt')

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
    <div id="receipt-form" class="kl-form">
    <div class="kl-form-head">
        <div class="kl-form-icon"><i class="fa-solid fa-list-check"></i></div>
        <div>
            <h3>{{ isset($receipt) ? 'Edit Grade Wise Distribution Receipt' : 'Add Grade Wise Distribution Receipts' }}</h3>
            <p>{{ isset($receipt) ? 'Update the distribution details for this bag.' : 'Log the distribution across different grade sizes for each bag.' }}</p>
        </div>
    </div>
    
    <div class="kl-form-body">
        <form method="POST" action="{{ isset($receipt) ? route('grade.update', $receipt['id']) : route('grade.store') }}" id="multi-bag-form">
            @csrf
            @if(isset($receipt))
                @method('PUT')
            @endif
            
            <div class="kl-form-section">
                <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Basic Info</div>
                <div class="kl-grid">
                    <div class="kl-field">
                        <label>Date</label>
                        <input type="date" name="date" required value="{{ isset($receipt) ? $receipt['date'] : date('Y-m-d') }}">
                    </div>
                    <div class="kl-field">
                        <label>Kiln ID</label>
                        <select name="kiln_id" required>
                            <option value="">Select Kiln ID</option>
                            <option value="Kiln I" {{ (isset($receipt) && ($receipt['kiln_id'] ?? '') === 'Kiln I') ? 'selected' : '' }}>Kiln I</option>
                            <option value="Kiln II" {{ (isset($receipt) && ($receipt['kiln_id'] ?? '') === 'Kiln II') ? 'selected' : '' }}>Kiln II</option>
                            <option value="Kiln III" {{ (isset($receipt) && ($receipt['kiln_id'] ?? '') === 'Kiln III') ? 'selected' : '' }}>Kiln III</option>
                        </select>
                    </div>
                    <div class="kl-field">
                        <label>Lot Number</label>
                        <select name="lot_no" id="lotNoSelect" required onchange="onLotSelect()">
                            @if(isset($receipt))
                                <option value="{{ $receipt['lot_no'] }}" selected>{{ $receipt['lot_no'] }}</option>
                            @else
                                <option value="">Select Lot No</option>
                                @foreach($gradeLots as $lot)
                                    <option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="kl-field">
                        <label>Chemist Name</label>
                        <input type="text" name="chemist_name" value="{{ isset($receipt) ? ($receipt['chemist_name'] ?? '') : '' }}">
                    </div>
                    <div class="kl-field">
                        <label>Remarks</label>
                        <input type="text" name="remarks" value="{{ isset($receipt) ? ($receipt['remarks'] ?? '') : '' }}">
                    </div>
                </div>
            </div>
            
            <div class="kl-form-section" style="margin-bottom:0;">
                <div class="kl-form-section-label"><i class="fa-solid fa-table-cells"></i> Bag Wise Grades</div>
                <div id="bag-cards-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 20px;">
                    <!-- Card fields injected via JS -->
                </div>
                
                <button type="button" class="kl-btn-cancel" onclick="addBagCard()" style="border-style:dashed; width: 100%; justify-content: center; background: #fdfdfd; padding: 12px;">
                    <i class="fa-solid fa-plus"></i> Add Another Bag
                </button>
            </div>
        </form>
    </div>
    
    <div class="kl-form-footer">
        @if(isset($receipt))
            <a href="{{ route('grade.index') }}" class="kl-btn-cancel" style="text-decoration: none;"><i class="fa-solid fa-xmark"></i> Cancel</a>
        @else
            <a href="{{ route('grade.index') }}" class="kl-btn-cancel" style="text-decoration: none;"><i class="fa-solid fa-xmark"></i> Cancel</a>
        @endif
        <button type="submit" class="kl-btn-submit" form="multi-bag-form">
            <i class="fa-solid fa-floppy-disk"></i> {{ isset($receipt) ? 'Update Receipt' : 'Save All Bags' }}
        </button>
    </div>
</div>

<style>
    .bag-grade-card {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(47, 97, 48, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .bag-grade-card:hover {
        box-shadow: 0 6px 28px rgba(47, 97, 48, 0.08);
    }
    .bag-grade-head {
        background: #f4f9f2;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #d8ecd4;
    }
    .bag-grade-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .bag-grade-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #e1f0dc;
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .bag-grade-title label {
        font-size: 0.75rem;
        font-weight: 800;
        color: #2F7A33;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin: 0;
    }
    .bag-grade-title input {
        width: 120px;
        padding: 8px 12px;
        border: 1.5px solid #a3d9a5;
        border-radius: 8px;
        font-weight: 700;
        color: var(--green);
        outline: none;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .bag-grade-title input:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }
    .bag-grade-remove {
        background: #fff0f0;
        color: #d93025;
        border: 1px solid #efcaca;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .bag-grade-remove:hover {
        background: #d93025;
        color: #fff;
        border-color: #d93025;
    }
    .bag-grade-body {
        padding: 24px;
    }
    .bag-grade-section-title {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .bgst-green { color: var(--green); }
    .bgst-blue { color: #0284c7; }
    
    .bag-grade-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
    }
    .bgst-green::after { background: #d8ecd4; }
    .bgst-blue::after { background: #bae6fd; }

    .bag-field-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .bag-field-grid:last-child {
        margin-bottom: 0;
    }
    .bag-input-group label {
        display: block;
        font-size: 0.65rem;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .bgst-green-label { color: #4b6b50; }
    .bgst-blue-label { color: #0369a1; }
    
    .bag-input-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #d1e8cc;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1b2d20;
        background: #fbfdfa;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    .bag-input-group.blue-input input {
        border-color: #bae6fd;
        background: #f0f9ff;
        color: #0f172a;
    }
    .bag-input-group input:focus {
        background: #fff;
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }
    .bag-input-group.blue-input input:focus {
        background: #fff;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .add-bag-btn {
        width: 100%;
        padding: 16px;
        background: #fbfdf9;
        border: 2px dashed #a3d9a5;
        border-radius: 16px;
        color: #2F7A33;
        font-size: 0.85rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }
    .add-bag-btn:hover {
        background: #f0f9f0;
        border-color: var(--green);
        color: var(--green);
    }
</style>
<script>
    const gradeLots = @json($gradeLots ?? []);
    let bagRowIndex = 0;
    const isEditMode = {{ isset($receipt) ? 'true' : 'false' }};
    const receiptData = @json($receipts ?? null);

    function addBagCard(bagNo = '', details = {}) {
        const idx = bagRowIndex++;
        const container = document.getElementById('bag-cards-container');
        const card = document.createElement('div');
        card.className = 'bag-grade-card';
        
        const namePrefix = `bag_rows[${idx}][`;
        const nameSuffix = ']';

        const receiptId = details.id !== undefined && details.id !== null ? details.id : '';

        const plus_6 = details.plus_6 !== undefined && details.plus_6 !== null ? details.plus_6 : '';
        const size_6x8 = details.size_6x8 !== undefined && details.size_6x8 !== null ? details.size_6x8 : '';
        const size_8x10 = details.size_8x10 !== undefined && details.size_8x10 !== null ? details.size_8x10 : '';
        const size_10x12 = details.size_10x12 !== undefined && details.size_10x12 !== null ? details.size_10x12 : '';
        const size_12x14 = details.size_12x14 !== undefined && details.size_12x14 !== null ? details.size_12x14 : '';
        const minus_14 = details.minus_14 !== undefined && details.minus_14 !== null ? details.minus_14 : '';
        const minus_12 = details.minus_12 !== undefined && details.minus_12 !== null ? details.minus_12 : '';
        const platelet = details.platelet !== undefined && details.platelet !== null ? details.platelet : '';

        const mc = details.mc_pct !== undefined && details.mc_pct !== null ? details.mc_pct : '';
        const ad = details.ad_gl !== undefined && details.ad_gl !== null ? details.ad_gl : '';
        const ctc = details.ctc_pct !== undefined && details.ctc_pct !== null ? details.ctc_pct : '';
        
        const total_ash = details.total_ash !== undefined && details.total_ash !== null ? details.total_ash : '';
        const sand = details.sand !== undefined && details.sand !== null ? details.sand : '';
        const ash = details.ash !== undefined && details.ash !== null ? details.ash : '';
        const bph = details.bph !== undefined && details.bph !== null ? details.bph : '';
        const ph = details.ph !== undefined && details.ph !== null ? details.ph : '';
        const iv = details.iv !== undefined && details.iv !== null ? details.iv : '';

        card.innerHTML = `
            <div class="bag-grade-head">
                <div class="bag-grade-title">
                    <div class="bag-grade-icon">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <label>Bag No <span style="color:#d93025">*</span></label>
                    <input type="text" name="${namePrefix}bag_no${nameSuffix}" value="${bagNo}" required placeholder="e.g. 35">
                    <input type="hidden" name="${namePrefix}id${nameSuffix}" value="${receiptId}">
                </div>
                <button type="button" class="bag-grade-remove" onclick="this.closest('.bag-grade-card').remove()">
                    <i class="fa-solid fa-trash-can"></i> Remove
                </button>
            </div>
            
            <div class="bag-grade-body">
                <div class="bag-grade-section-title bgst-green">
                    <i class="fa-solid fa-circle"></i> Grade Sizes & Properties
                </div>
                <div class="bag-field-grid">
                    <div class="bag-input-group">
                        <label class="bgst-green-label">+6</label>
                        <input type="number" step="any" name="${namePrefix}plus_6${nameSuffix}" value="${plus_6}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">6x8</label>
                        <input type="number" step="any" name="${namePrefix}size_6x8${nameSuffix}" value="${size_6x8}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">8x10</label>
                        <input type="number" step="any" name="${namePrefix}size_8x10${nameSuffix}" value="${size_8x10}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">10x12</label>
                        <input type="number" step="any" name="${namePrefix}size_10x12${nameSuffix}" value="${size_10x12}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">12x14</label>
                        <input type="number" step="any" name="${namePrefix}size_12x14${nameSuffix}" value="${size_12x14}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">-14</label>
                        <input type="number" step="any" name="${namePrefix}minus_14${nameSuffix}" value="${minus_14}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">-12</label>
                        <input type="number" step="any" name="${namePrefix}minus_12${nameSuffix}" value="${minus_12}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">Platelet</label>
                        <input type="number" step="any" name="${namePrefix}platelet${nameSuffix}" value="${platelet}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">Moisture (MC%)</label>
                        <input type="number" step="any" name="${namePrefix}mc_pct${nameSuffix}" value="${mc}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">AD (g/l)</label>
                        <input type="number" step="any" name="${namePrefix}ad_gl${nameSuffix}" value="${ad}">
                    </div>
                    <div class="bag-input-group">
                        <label class="bgst-green-label">CTC%</label>
                        <input type="number" step="any" name="${namePrefix}ctc_pct${nameSuffix}" value="${ctc}">
                    </div>
                </div>
                
                <div class="bag-grade-section-title bgst-blue" style="margin-top: 24px;">
                    <i class="fa-solid fa-droplet"></i> Quality Parameters
                </div>
                <div class="bag-field-grid">
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">Total Ash</label>
                        <input type="number" step="any" name="${namePrefix}total_ash${nameSuffix}" value="${total_ash}">
                    </div>
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">Sand</label>
                        <input type="number" step="any" name="${namePrefix}sand${nameSuffix}" value="${sand}">
                    </div>
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">Ash</label>
                        <input type="number" step="any" name="${namePrefix}ash${nameSuffix}" value="${ash}">
                    </div>
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">BPH</label>
                        <input type="number" step="any" name="${namePrefix}bph${nameSuffix}" value="${bph}">
                    </div>
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">pH</label>
                        <input type="number" step="any" name="${namePrefix}ph${nameSuffix}" value="${ph}">
                    </div>
                    <div class="bag-input-group blue-input">
                        <label class="bgst-blue-label">IV</label>
                        <input type="number" step="any" name="${namePrefix}iv${nameSuffix}" value="${iv}">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    function onLotSelect() {
        if (isEditMode) return;
        const lotNo = document.getElementById('lotNoSelect').value;
        const container = document.getElementById('bag-cards-container');
        container.innerHTML = '';
        
        if (lotNo) {
            const lot = gradeLots.find(l => l.lot_no === lotNo);
            if (lot && lot.bags && lot.bags.length > 0) {
                lot.bags.forEach(bag => addBagCard(bag.bag_no, bag));
            } else {
                addBagCard('1');
            }
        } else {
            addBagCard('');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (isEditMode && receiptData && receiptData.length > 0) {
            receiptData.forEach(r => {
                addBagCard(r.bag_no, r);
            });
        } else {
            if (!document.getElementById('lotNoSelect').value) {
                addBagCard('');
            }
        }
        
        // Update the 'Add Another Bag' button class
        const addBtn = document.querySelector('button[onclick="addBagCard()"]');
        if (addBtn) {
            addBtn.className = 'add-bag-btn';
            addBtn.removeAttribute('style'); // Remove inline styles that were there before
        }
    });
</script>
</div>
@endsection
