@extends('layout.app')

@section('title', 'Add Lab Register')

@section('content')


<div class="kl-page" style="padding:22px; width:100%; margin:0 auto;">
    <div class="kl-form" style="display:block;">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-flask"></i></div>
            <div>
                <h3>Add Lab Register Row</h3>
                <p>Chemist bag-wise lab entry page</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ route('qc.lab-register.store') }}" id="form-lab-register">
                @csrf
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-tag"></i> Identification</div>
                    <div class="kl-grid cols-2">
                        <div class="kl-field"><label>Lot Number</label><select name="lot_no" id="lotNoSelect" required onchange="onLotSelect()"><option value="">Select Raw Material Lot</option>@foreach($availableLots as $lot)<option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }}</option>@endforeach</select></div>
                        <div class="kl-field"><label>Date</label><input type="date" name="date" value="{{ $today }}" required></div>
                    </div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-flask-vial"></i> Bag Wise Lab Results</div>
                    <div style="margin-bottom:10px;">
                        <span style="font-size:11px;color:#5a7d5c;">Select a lot number to auto-fill bags, or add manually.</span>
                    </div>
                    
                    <div id="bag-cards-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 20px;">
                        <!-- Bag cards injected via JS -->
                    </div>
                    
                    <button class="add-bag-btn" type="button" id="addBagRowBtn">
                        <i class="fa-solid fa-plus"></i> Add Another Bag
                    </button>
                </div>

                <div class="kl-form-section" style="margin-bottom:0;">
                    <div class="kl-form-section-label"><i class="fa-solid fa-user-check"></i> Lab Authorization</div>
                    <div class="kl-grid cols-3">
                        <div class="kl-field"><label>Chemist Name</label><input type="text" name="chemist_name" required></div>
                        <div class="kl-field"><label>Remarks</label><input type="text" name="remarks"></div>
                        <div class="kl-field"><label>Signature</label><input type="text" name="signature" required></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-lab-register" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> Save Lab Register</button>
                    <a href="{{ route('qc.index', ['tab' => 'lab-register']) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    .bag-lab-card {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(47, 97, 48, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .bag-lab-card:hover {
        box-shadow: 0 4px 16px rgba(47, 97, 48, 0.06);
    }
    .bag-lab-head {
        background: #f4f9f2;
        padding: 10px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #d8ecd4;
    }
    .bag-lab-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .bag-lab-icon {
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
    .bag-lab-title label {
        font-size: 0.75rem;
        font-weight: 800;
        color: #2F7A33;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin: 0;
    }
    .bag-lab-title input {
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
    .bag-lab-title input:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }
    .bag-lab-remove {
        background: #fff0f0;
        color: #d93025;
        border: 1px solid #efcaca;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .bag-lab-remove:hover {
        background: #d93025;
        color: #fff;
        border-color: #d93025;
    }
    .bag-lab-body {
        padding: 16px;
    }
    .bag-field-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 12px;
    }
    .bag-input-group label {
        display: block;
        font-size: 0.65rem;
        font-weight: 800;
        margin-bottom: 6px;
        color: #3d5e3f;
    }
    
    .bag-input-group input, .bag-input-group select {
        width: 100%;
        padding: 8px 10px;
        border: 1.5px solid #d1e8cc;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #1b2d20;
        background: #fbfdfa;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        appearance: auto;
    }
    
    .bag-input-group input:focus, .bag-input-group select:focus {
        background: #fff;
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12);
    }

    .add-bag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: max-content;
        margin: 0 auto;
        padding: 10px 20px;
        background: #eef7ed;
        border: 1.5px solid #a3d9a5;
        border-radius: 8px;
        color: var(--green);
        font-size: 0.8rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 6px rgba(47, 97, 48, 0.08);
    }
    .add-bag-btn:hover {
        background: var(--green);
        border-color: var(--green);
        color: #fff;
    }

    @media (max-width: 600px) {
        .bag-lab-head {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .bag-lab-title {
            justify-content: space-between;
        }
        .bag-lab-title input {
            flex: 1;
            max-width: 160px;
        }
        .bag-lab-remove {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<script>
    const availableLots = @json($availableLots);
    let bagRowIndex = 0;

    function addBagRow(bagNo = '') {
        const index = bagRowIndex++;
        const container = document.getElementById('bag-cards-container');
        const card = document.createElement('div');
        card.className = 'bag-lab-card';
        
        card.innerHTML = `
            <div class="bag-lab-head">
                <div class="bag-lab-title">
                    <div class="bag-lab-icon">
                        <i class="fa-solid fa-flask"></i>
                    </div>
                    <label>Bag No <span style="color:#d93025">*</span></label>
                    <input type="text" name="bag_rows[${index}][bag_number]" value="${bagNo}" required placeholder="e.g. 35">
                </div>
                <button type="button" class="bag-lab-remove" onclick="this.closest('.bag-lab-card').remove()">
                    <i class="fa-solid fa-trash-can"></i> Remove
                </button>
            </div>
            
            <div class="bag-lab-body">
                <div class="bag-field-grid">
                    <div class="bag-input-group">
                        <label>+/PSD</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][psd_plus]">
                    </div>
                    <div class="bag-input-group">
                        <label>3x10</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][psd_3x10]">
                    </div>
                    <div class="bag-input-group">
                        <label>10x20</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][psd_10x20]">
                    </div>
                    <div class="bag-input-group">
                        <label>-20</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][psd_minus_20]">
                    </div>
                    <div class="bag-input-group">
                        <label>MC% <span style="color:#d93025">*</span></label>
                        <input type="number" step="0.01" name="bag_rows[${index}][moisture_pct]" required>
                    </div>
                    <div class="bag-input-group">
                        <label>AD (g/L) <span style="color:#d93025">*</span></label>
                        <input type="number" step="0.01" name="bag_rows[${index}][mbd]" required>
                    </div>
                    <div class="bag-input-group">
                        <label>CTC% <span style="color:#d93025">*</span></label>
                        <input type="number" step="0.01" name="bag_rows[${index}][ctc]" required>
                    </div>
                    <div class="bag-input-group">
                        <label>Ash%</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][ash_pct]">
                    </div>
                    <div class="bag-input-group">
                        <label>pH</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][ph]">
                    </div>
                    <div class="bag-input-group">
                        <label>Iodine</label>
                        <input type="number" step="0.01" name="bag_rows[${index}][iodine_value]">
                    </div>
                    <div class="bag-input-group" style="grid-column: span 2;">
                        <label>Status <span style="color:#d93025">*</span></label>
                        <select name="bag_rows[${index}][status]" required>
                            <option value="APPROVED">Approved</option>
                            <option value="RE-ROTATION">Re-rotation</option>
                            <option value="REJECTED">Rejected</option>
                        </select>
                    </div>
                    <div class="bag-input-group">
                        <label>Sample Time</label>
                        <input type="time" name="bag_rows[${index}][sample_time]">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    function onLotSelect() {
        const lotNo = document.getElementById('lotNoSelect').value;
        const container = document.getElementById('bag-cards-container');
        container.innerHTML = '';
        
        if (lotNo) {
            const lot = availableLots.find(l => l.lot_no === lotNo);
            if (lot && lot.bags && lot.bags.length > 0) {
                lot.bags.forEach(bag => {
                    if (bag.bag_no !== 'Carry Forward') {
                        addBagRow(bag.bag_no);
                    }
                });
            } else {
                addBagRow('1');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('addBagRowBtn').addEventListener('click', () => addBagRow());
        if (!document.getElementById('lotNoSelect').value) {
            addBagRow('1');
        } else {
            onLotSelect();
        }
    });
</script>
@endsection

