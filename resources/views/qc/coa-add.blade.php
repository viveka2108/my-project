@extends('layout.app')

@section('title', 'Add Certificate Of Analysis')

@section('content')
<style>
    .qa-page { padding:22px; min-height:calc(100vh - 80px); background:linear-gradient(180deg,#f4f8f4 0%,#eaf1ea 100%); }
    .kl-form { max-width: 1200px; margin: 0 auto; background: #fff; border: 1px solid #d8ecd4; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(47,97,48,0.07); }
    .kl-form-head { background: var(--green); padding: 18px 26px; display: flex; align-items: center; gap: 12px; }
    .kl-form-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #fff; flex-shrink: 0; }
    .kl-form-head h3 { font-size: 0.98rem; font-weight: 800; color: #fff; margin: 0; }
    .kl-form-head p { font-size: 0.7rem; color: rgba(255,255,255,0.78); margin: 4px 0 0; }
    .kl-form-body { padding: 26px; }
    .kl-form-section { margin-bottom: 24px; }
    .kl-form-section-label { font-size: 0.62rem; font-weight: 800; color: #9aba91; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    .kl-form-section-label::after { content: ''; flex: 1; height: 1px; background: #e5f0e0; }
    .kl-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .kl-grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .kl-grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .kl-field label { display: block; font-size: 0.68rem; font-weight: 800; color: #3d5e3f; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 6px; }
    .kl-field input, .kl-field select { width: 100%; box-sizing: border-box; border: 1.5px solid #d1e8cc; border-radius: 10px; padding: 10px 14px; font-size: 0.84rem; font-weight: 600; color: #1b2d20; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; outline: none; appearance: auto; }
    .kl-field input:focus, .kl-field select:focus { border-color: #4a824e; box-shadow: 0 0 0 3px rgba(47,97,48,0.12); }
    .kl-field input[readonly] { background: #f8faf7; color: #4b6351; border-color: #e5f0e0; cursor: not-allowed; }
    .kl-form-footer { padding: 18px 26px; border-top: 1px solid #e8f3e4; background: #f8faf7; display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
    .kl-btn-submit { display: inline-flex; align-items: center; gap: 8px; background: var(--green); color: #fff; border: none; border-radius: 10px; font-size: 0.8rem; font-weight: 800; padding: 11px 24px; cursor: pointer; transition: opacity 0.2s; box-shadow: 0 4px 14px rgba(47,97,48,0.28); }
    .kl-btn-submit:hover { opacity: 0.88; }
    .kl-btn-cancel { display: inline-flex; align-items: center; gap: 7px; background: #fff; color: #6b7280; border: 1.5px solid #d1d5db; border-radius: 10px; font-size: 0.8rem; font-weight: 700; padding: 10px 20px; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .kl-btn-cancel:hover { background: #f3f4f6; color: #374151; }
    .kl-btn-secondary { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; border-radius: 10px; padding: 8px 16px; font-size: 0.75rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; cursor: pointer; }

    .qa-bag-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:10px; }
    .qa-help { font-size:11px; color:#5a7d5c; margin-top:6px; }
    .qa-bag-wrap { border:1px solid #c5dcc0; border-radius:14px; overflow:hidden; background:#fff; }
    .qa-bag-header {
        display: grid;
        grid-template-columns: 1fr repeat(8, 1.2fr) 60px;
        gap: 12px;
        padding: 14px 20px;
        background: #f4f9f2;
        border-bottom: 2px solid #c5dcc0;
        font-size: 0.65rem;
        font-weight: 800;
        color: #2F7A33;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .qa-bag-row {
        display: grid;
        grid-template-columns: 1fr repeat(8, 1.2fr) 60px;
        gap: 12px;
        padding: 12px 20px;
        border-bottom: 1px solid #edf4eb;
        align-items: center;
        transition: background 0.15s;
    }
    .qa-bag-row:hover {
        background: #fbfdfa;
    }
    .qa-bag-row:last-child {
        border-bottom: 0;
    }
    .qa-bag-row .kl-field {
        margin: 0;
    }
    .qa-bag-row .kl-field input {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #c5dcc0;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        color: #1a2e1b;
        background: #fff;
        transition: all 0.2s;
    }
    .qa-bag-row .kl-field input:focus {
        border-color: #2F7A33;
        box-shadow: 0 0 0 3px rgba(47,122,51,0.12);
        outline: none;
    }
    .qa-bag-row .kl-field input[readonly] {
        background: #f4f8f3;
        color: #3b5a3d;
        border-color: #d2ecd0;
        cursor: not-allowed;
    }
    .qa-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #efcaca;
        background: #fff0f0;
        color: #b74949;
        cursor: pointer;
        transition: all 0.18s;
        justify-self: center;
    }
    .qa-icon-btn:hover {
        background: #b74949;
        color: #fff;
        border-color: transparent;
    }
</style>

<div class="qa-page">
    <div class="kl-form" style="display:block;">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-certificate"></i></div>
            <div>
                <h3>Add Certificate Of Analysis</h3>
                <p>Lab COA entry page for certificate summary and bag-wise results.</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ route('qc.coa.store') }}" id="form-coa-add">
                @csrf
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-heading"></i> Certificate Header</div>
                    <div class="kl-grid">
                        <div class="kl-field"><label>Lot No</label><select name="lot_no" id="coaLotNo" required><option value="">Select Raw Material Lot</option>@foreach($availableLots as $lot)<option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }}</option>@endforeach</select></div>
                        <div class="kl-field"><label>Analysis Date</label><input type="date" name="analysis_date" value="{{ $today }}" required></div>
                        <div class="kl-field"><label>Container Number</label><input type="text" name="container_number" required></div>
                        <div class="kl-field"><label>Quantity MT</label><input type="text" name="quantity_mt" placeholder="11.0" required></div>
                    </div>
                    <div class="kl-grid cols-2" style="margin-top:14px;">
                        <div class="kl-field"><label>Product Name</label><input type="text" name="product_name" value="GAC" required></div>
                        <div class="kl-field"><label>Product Description</label><input type="text" name="product_description" value="Coconut Shell Based Granular activated carbon." required></div>
                    </div>
                    <div class="kl-grid cols-3" style="margin-top:14px;">
                        <div class="kl-field"><label>Mesh Size</label><input type="text" name="mesh_size" value="10 X 20" required></div>
                        <div class="kl-field"><label>Method</label><input type="text" name="method" value="ASTM" required></div>
                        <div class="kl-field"><label>Analysed By</label><input type="text" name="analysed_by" required></div>
                    </div>
                    <div class="kl-field" style="margin-top:14px;"><label>Authorised By</label><input type="text" name="authorised_by" required></div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-square-poll-horizontal"></i> Summary Results</div>
                    <div class="kl-grid">
                        <div class="kl-field"><label>Spec +10</label><input type="text" name="spec_plus_10" value="Max 5" required></div>
                        <div class="kl-field"><label>Result +10</label><input type="number" step="0.01" name="result_plus_10" required readonly></div>
                        <div class="kl-field"><label>Spec 10x20</label><input type="text" name="spec_10x20" value="Min 90" required></div>
                        <div class="kl-field"><label>Result 10x20</label><input type="number" step="0.01" name="result_10x20" required readonly></div>
                    </div>
                    <div class="kl-grid" style="margin-top:14px;">
                        <div class="kl-field"><label>Spec -20</label><input type="text" name="spec_minus_20" value="Max 5" required></div>
                        <div class="kl-field"><label>Result -20</label><input type="number" step="0.01" name="result_minus_20" required readonly></div>
                        <div class="kl-field"><label>Spec Moisture</label><input type="text" name="spec_moisture" value="Max 5" required></div>
                        <div class="kl-field"><label>Result Moisture</label><input type="number" step="0.01" name="result_moisture" required readonly></div>
                    </div>
                    <div class="kl-grid" style="margin-top:14px;">
                        <div class="kl-field"><label>Spec AD</label><input type="text" name="spec_ad" value="Min 550" required></div>
                        <div class="kl-field"><label>Result AD</label><input type="number" step="0.01" name="result_ad" required readonly></div>
                        <div class="kl-field"><label>Spec Iodine</label><input type="text" name="spec_iodine" value="Min 900" required></div>
                        <div class="kl-field"><label>Result Iodine</label><input type="number" step="0.01" name="result_iodine" required readonly></div>
                    </div>
                    <div class="kl-grid" style="margin-top:14px;">
                        <div class="kl-field"><label>Spec Ash</label><input type="text" name="spec_ash" value="Max 5" required></div>
                        <div class="kl-field"><label>Result Ash</label><input type="number" step="0.01" name="result_ash" required readonly></div>
                        <div class="kl-field"><label>Spec pH</label><input type="text" name="spec_ph" value="9 - 11" required></div>
                        <div class="kl-field"><label>Result pH</label><input type="number" step="0.01" name="result_ph" required readonly></div>
                    </div>
                </div>

                <div class="kl-form-section" style="margin-bottom:0;">
                    <div class="kl-form-section-label"><i class="fa-solid fa-boxes-stacked"></i> Bag Wise Results</div>
                    <div class="qa-bag-head">
                        <div class="qa-help">Select a lot number to auto-fill bag rows from Lab Register. These rows will show in COA view and print certificate.</div>
                        <button class="kl-btn-secondary" type="button" id="addBagRow"><i class="fa-solid fa-plus"></i> Add Bag</button>
                    </div>
                    <div class="qa-bag-wrap">
                        <div class="qa-bag-header">
                            <div>Bag No</div>
                            <div>&gt;10 (%)</div>
                            <div>10x20 (%)</div>
                            <div>&lt;20 (%)</div>
                            <div>Moisture (%)</div>
                            <div>AD (g/L)</div>
                            <div>Iodine (mg/g)</div>
                            <div>Ash (%)</div>
                            <div>pH</div>
                            <div style="text-align:center;">Action</div>
                        </div>
                        <div id="bagRows"></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-coa-add" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> Save COA</button>
                    <a href="{{ route('qc.index', ['tab' => 'coa']) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const coaLabRowsByLot = @json($labRowsByLot);
let bagRowIndex = 0;

function bagField(index, key, step = '0.01', type = 'number') {
    return `
        <div class="kl-field">
            <input type="${type}" ${type === 'number' ? `step="${step}" min="0"` : ''} name="bag_rows[${index}][${key}]">
        </div>
    `;
}

function addBagRow(values = {}, locked = false) {
    const index = bagRowIndex++;
    const wrap = document.getElementById('bagRows');
    if (!wrap) return;
    const row = document.createElement('div');
    row.className = 'qa-bag-row';
    row.innerHTML = `
        ${bagField(index, 'bag_no', '1', 'text')}
        ${bagField(index, 'gt10_pct')}
        ${bagField(index, 'mesh_10x20_pct')}
        ${bagField(index, 'lt20_pct')}
        ${bagField(index, 'moisture_pct')}
        ${bagField(index, 'ad_gl', '1')}
        ${bagField(index, 'iodine_mg', '1')}
        ${bagField(index, 'ash_pct')}
        ${bagField(index, 'ph')}
        <button class="qa-icon-btn" type="button" aria-label="Remove bag row"><i class="fa-solid fa-trash"></i></button>
    `;

    Object.entries(values).forEach(([key, value]) => {
        const input = row.querySelector(`[name="bag_rows[${index}][${key}]"]`);
        if (input) input.value = value;
    });

    if (locked) {
        row.querySelectorAll('input').forEach((input) => input.readOnly = true);
    }

    row.querySelector('.qa-icon-btn').addEventListener('click', () => row.remove());
    wrap.appendChild(row);
}

function formatNumber(value, decimals = 2) {
    const number = Number(value);
    if (!Number.isFinite(number)) return '';
    return number.toFixed(decimals).replace(/\.?0+$/, '');
}

function average(rows, key, decimals = 2) {
    const values = rows
        .map((row) => Number(row[key]))
        .filter((value) => Number.isFinite(value));

    if (!values.length) return '';
    const total = values.reduce((sum, value) => sum + value, 0);
    return formatNumber(total / values.length, decimals);
}

function setResultField(name, value) {
    const input = document.querySelector(`[name="${name}"]`);
    if (input) input.value = value;
}

function clearBagRows() {
    const wrap = document.getElementById('bagRows');
    if (wrap) wrap.innerHTML = '';
    bagRowIndex = 0;
}

function fillCoaFromLabLot(lotNo) {
    const rows = coaLabRowsByLot[lotNo] || [];

    clearBagRows();

    if (!rows.length) {
        [
            'result_plus_10',
            'result_10x20',
            'result_minus_20',
            'result_moisture',
            'result_ad',
            'result_iodine',
            'result_ash',
            'result_ph'
        ].forEach((name) => setResultField(name, ''));
        addBagRow({ bag_no: '1' });
        return;
    }

    setResultField('result_plus_10', average(rows, 'psd_plus'));
    setResultField('result_10x20', average(rows, 'psd_10x20'));
    setResultField('result_minus_20', average(rows, 'psd_minus_20'));
    setResultField('result_moisture', average(rows, 'moisture_pct'));
    setResultField('result_ad', average(rows, 'mbd', 0));
    setResultField('result_iodine', average(rows, 'iodine_value', 0));
    setResultField('result_ash', average(rows, 'ash_pct'));
    setResultField('result_ph', average(rows, 'ph'));

    rows.forEach((row, index) => {
        const bagNumbers = (row.bag_number || String(index + 1)).split(',').map(b => b.trim()).filter(b => b);
        
        bagNumbers.forEach(bagNo => {
            addBagRow({
                bag_no: bagNo,
                gt10_pct: row.psd_plus ?? '',
                mesh_10x20_pct: row.psd_10x20 ?? '',
                lt20_pct: row.psd_minus_20 ?? '',
                moisture_pct: row.moisture_pct ?? '',
                ad_gl: row.mbd ?? '',
                iodine_mg: row.iodine_value ?? '',
                ash_pct: row.ash_pct ?? '',
                ph: row.ph ?? ''
            }, true);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('addBagRow')?.addEventListener('click', () => addBagRow());
    const lotSelect = document.getElementById('coaLotNo');
    lotSelect?.addEventListener('change', () => fillCoaFromLabLot(lotSelect.value));

    if (lotSelect?.value) {
        fillCoaFromLabLot(lotSelect.value);
    } else {
        addBagRow({ bag_no: '1' });
    }
});
</script>
@endsection

