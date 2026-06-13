@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Add Lab Test Quality Details')

@section('content')
<style>
    .kl-page {
        display: flex;
        flex-direction: column;
        gap: 18px;
        padding: 22px;
        width: 100%;
        margin: 0 auto;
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

    .qc-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 14px;
    }

    .qc-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        color: #3d5e3f;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px;
    }

    .qc-field input,
    .qc-field select {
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

    .qc-field input:focus,
    .qc-field select:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12);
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

    .kl-btn-submit:hover:not(:disabled) {
        opacity: 0.88;
    }

    .kl-btn-submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        box-shadow: none;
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

    .qc-hub-tbl {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .qc-hub-tbl th {
        background: #f4f9f2;
        color: #2F7A33;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 16px;
        text-align: left;
        border-bottom: 2px solid #d8ecd4;
    }

    .qc-hub-tbl td {
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #2b3b2d;
        border-bottom: 1px solid #e8f3e4;
        vertical-align: middle;
    }
</style>

<div class="kl-page">
    <div id="labtest-form" class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-fire-flame-simple"></i></div>
            <div>
                <h3>Lab Test Details</h3>
                <p>Enter MBD and CTC readings for kiln batches</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ route('qc.kiln-lab.store') }}" id="form-labtest">
                @csrf
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Batch Details</div>
                    <div class="qc-form-grid">
                        <div class="qc-field"><label>Date</label><input type="date" name="date" id="labTestDate" value="{{ $selectedDate }}" required></div>
                        <div class="qc-field"><label>Shift</label><select name="shift" id="labTestShift">@foreach($shifts as $shiftRow)<option value="{{ $shiftRow->shift_name }}">{{ $shiftRow->shift_name }}{{ $shiftRow->start_time && $shiftRow->end_time ? ' (' . \Carbon\Carbon::parse($shiftRow->start_time)->format('h:iA') . ' - ' . \Carbon\Carbon::parse($shiftRow->end_time)->format('h:iA') . ')' : '' }}</option>@endforeach @if($shifts->isEmpty()) @foreach($shiftOptions as $shift)<option value="{{ $shift }}">{{ $shift }}</option>@endforeach @endif</select></div>
                        <div class="qc-field"><label>Lot No</label><select name="lot_no" id="labTestLotNo" required onchange="renderLabTestBags()">
                                <option value="">Select Lot</option>@foreach($availableLots as $lot)<option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }} ({{ $lot['source'] }})</option>@endforeach
                            </select></div>
                    </div>
                </div>
                <div id="labTestBagTableWrap" style="display:none;margin-top:14px;">
                    <div style="overflow-x:auto;border:1px solid #d4e8cf;border-radius:10px;">
                        <table class="qc-hub-tbl" style="min-width:auto;">
                            <thead>
                                <tr>
                                    <th>Bag No</th>
                                    <th>MBD</th>
                                    <th>CTC</th>
                                </tr>
                            </thead>
                            <tbody id="labTestBagRows"></tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-labtest" class="kl-btn-submit" id="labTestSubmitBtn" disabled><i class="fa-solid fa-floppy-disk"></i> Save Lab Test Details</button>
                    <a href="{{ route('qc.index', ['tab' => 'kiln-lab']) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const availableLotsJson = @json($availableLots ?? []);

    function setSelectValue(select, value) {
        if (!select || !value) return;
        if (!Array.from(select.options).some(option => option.value === value)) {
            select.add(new Option(value, value));
        }
        select.value = value;
    }

    function renderLabTestBags() {
        const lotNo = document.getElementById('labTestLotNo')?.value;
        const tableWrap = document.getElementById('labTestBagTableWrap');
        const tbody = document.getElementById('labTestBagRows');
        const submitBtn = document.getElementById('labTestSubmitBtn');

        if (!tableWrap || !tbody) return;
        tbody.innerHTML = '';

        if (!lotNo) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        const selectedLot = availableLotsJson.find(l => l.lot_no === lotNo);
        const bags = selectedLot ? (selectedLot.bags || []) : [];

        if (bags.length === 0) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        // Prefill date and shift
        if (selectedLot) {
            if (selectedLot.date) {
                const dateInput = document.getElementById('labTestDate');
                if (dateInput) dateInput.value = selectedLot.date;
            }
            if (selectedLot.shift) {
                setSelectValue(document.getElementById('labTestShift'), selectedLot.shift);
            }
        }

        bags.forEach((bag, index) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
        <td>
            <span style="font-weight:700;color:#14532d;">${bag.bag_no}</span>
            <input type="hidden" name="bag_no[]" value="${bag.bag_no}">
        </td>
        <td>
            <input type="number" step="0.001" name="mbd[]" placeholder="MBD"
                   style="border:1px solid #c5dcc0;border-radius:8px;padding:7px 10px;width:140px;color:#1a2e1b;font-weight:700;">
        </td>
        <td>
            <input type="number" step="0.01" name="ctc[]" placeholder="CTC"
                   style="border:1px solid #c5dcc0;border-radius:8px;padding:7px 10px;width:140px;color:#1a2e1b;font-weight:700;">
        </td>
    `;
            tbody.appendChild(tr);
        });

        tableWrap.style.display = 'block';
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = `Submit Lab Tests for ${bags.length} Bags`;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const lotSelect = document.getElementById('labTestLotNo');
        if (lotSelect && lotSelect.value) {
            renderLabTestBags();
        }
    });
</script>
@endsection
