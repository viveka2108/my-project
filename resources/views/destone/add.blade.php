@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Add Destone Report')

@section('content')
<style>
/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• DESTONE ADD FORM â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */

/* PAGE HEADER */
.ds-add-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}
.ds-add-back-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: #2f6130;
    border: 1.5px solid #a3d9a5; border-radius: 10px;
    font-size: 0.78rem; font-weight: 700; padding: 9px 14px;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
    white-space: nowrap;
}
.ds-add-back-btn:hover { background: #f0f8ed; color: #2f6130; }
.ds-add-header-title { flex: 1; }
.ds-add-header-title h2 {
    font-size: 1.25rem; font-weight: 900; color: #0f2018; margin: 0 0 3px;
}
.ds-add-header-title p {
    font-size: 0.74rem; color: #7a9480; margin: 0;
}
.ds-stage-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--green);
    border-radius: 999px; padding: 8px 16px;
    font-size: 0.74rem; font-weight: 700; color: #fff;
    white-space: nowrap;
}

/* FORM CARD */
.ds-add-card {
    background: #fff;
    border: 1px solid #d8ecd4;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(47,97,48,0.07);
}
.ds-add-card-head {
    background: var(--green);
    padding: 18px 26px;
    display: flex; align-items: center; gap: 12px;
}
.ds-add-card-head h3 {
    font-size: 0.98rem; font-weight: 800; color: #fff; margin: 0;
}
.ds-add-card-head p {
    font-size: 0.7rem; color: rgba(255,255,255,0.78); margin: 4px 0 0;
}
.ds-add-card-icon {
    width: 40px; height: 40px; border-radius: 12px;
    background: rgba(255,255,255,0.18);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: #fff; flex-shrink: 0;
}
.ds-add-card-body { padding: 26px; }

/* SECTION DIVIDER */
.ds-form-section {
    margin-bottom: 24px;
}
.ds-form-section-label {
    font-size: 0.62rem; font-weight: 800; color: #9aba91;
    text-transform: uppercase; letter-spacing: 0.1em;
    margin-bottom: 12px;
    display: flex; align-items: center; gap: 8px;
}
.ds-form-section-label::after {
    content: ''; flex: 1; height: 1px; background: #e5f0e0;
}

/* FORM GRID */
.ds-fg-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.ds-fg-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
.ds-fg-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
.ds-fg-1 { display: grid; grid-template-columns: 1fr; gap: 14px; }

@media (max-width: 900px) {
    .ds-fg-4 { grid-template-columns: repeat(2, 1fr); }
    .ds-fg-3 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .ds-fg-4, .ds-fg-3, .ds-fg-2 { grid-template-columns: 1fr; }
    
    .ds-add-header {
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .ds-add-header-title {
        min-width: 100%;
        order: 3;
        margin-top: 8px;
    }
    
    .ds-add-footer {
        flex-direction: column;
        align-items: stretch;
    }
    .ds-add-footer > * {
        width: 100%;
        justify-content: center;
    }
}

/* FIELD */
.ds-field label {
    display: block;
    font-size: 0.68rem; font-weight: 800; color: #3d5e3f;
    text-transform: uppercase; letter-spacing: 0.07em;
    margin-bottom: 6px;
}
.ds-field input,
.ds-field select,
.ds-field textarea {
    width: 100%; box-sizing: border-box;
    border: 1.5px solid #d1e8cc;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.84rem; font-weight: 600; color: #1b2d20;
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
    appearance: auto;
}
.ds-field input:focus,
.ds-field select:focus,
.ds-field textarea:focus {
    border-color: #4a824e;
    box-shadow: 0 0 0 3px rgba(47,97,48,0.12);
}
.ds-field input::placeholder { color: #b0c8b0; font-weight: 500; }

/* OUTPUT FIELD SPECIAL STYLE */
.ds-field.output-field input {
    background: #f0f9f0;
    border-color: #a3d9a5;
    font-weight: 800;
    color: #2f6130;
}
.ds-field.output-field input:focus {
    border-color: #2f6130;
    box-shadow: 0 0 0 3px rgba(47,97,48,0.15);
}
.ds-field.readonly-field input,
.ds-bag-table input[readonly] {
    background: #f4f8f2;
    color: #4d674d;
    border-color: #dcebd8;
}
.output-hint {
    font-size: 0.62rem; color: #7a9480;
    margin-top: 5px;
    display: flex; align-items: center; gap: 5px;
}
.ds-bag-table-wrap {
    border: 1px solid #e0eedc;
    border-radius: 12px;
    overflow-x: auto;
    background: #fff;
}
.ds-bag-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 860px;
}
.ds-bag-table th {
    padding: 10px 12px;
    background: #f5faf3;
    color: #789475;
    font-size: 0.6rem;
    font-weight: 900;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    text-align: left;
    border-bottom: 1px solid #e0eedc;
}
.ds-bag-table td {
    padding: 9px 12px;
    border-bottom: 1px solid #edf5ea;
}
.ds-bag-table tr:last-child td { border-bottom: none; }
.ds-bag-table input {
    width: 100%;
    min-width: 92px;
    box-sizing: border-box;
    border: 1.5px solid #d1e8cc;
    border-radius: 9px;
    padding: 8px 10px;
    font-size: 0.78rem;
    font-weight: 700;
    color: #1b2d20;
    outline: none;
}
.ds-bag-table .output-cell input {
    background: #f0f9f0;
    border-color: #a3d9a5;
    color: #2f6130;
}
.ds-empty-lot {
    border: 1px dashed #bdd9b7;
    border-radius: 12px;
    padding: 22px;
    text-align: center;
    color: #7a9480;
    font-size: 0.78rem;
    font-weight: 700;
    background: #f9fcf8;
}

/* FORM FOOTER */
.ds-add-footer {
    padding: 18px 26px;
    border-top: 1px solid #e8f3e4;
    background: #f8faf7;
    display: flex; align-items: center; justify-content: flex-end;
    gap: 12px;
}
.ds-btn-cancel {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff; color: #6b7280;
    border: 1.5px solid #d1d5db; border-radius: 10px;
    font-size: 0.8rem; font-weight: 700; padding: 10px 20px;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.ds-btn-cancel:hover { background: #f3f4f6; color: #374151; }
.ds-btn-submit {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--green);
    color: #fff; border: none; border-radius: 10px;
    font-size: 0.8rem; font-weight: 800; padding: 11px 24px;
    cursor: pointer; transition: opacity 0.2s;
    box-shadow: 0 4px 14px rgba(47,97,48,0.28);
}
.ds-btn-submit:hover { opacity: 0.88; }
</style>

<div class="kl-page">

    {{-- PAGE HEADER --}}
    <div class="ds-add-header">
        <a class="ds-add-back-btn" href="{{ route('destone.index') }}">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        <div class="ds-add-header-title">
            <h2><i class="fa-solid fa-plus-circle" style="color:#2f6130;margin-right:8px;"></i>Add Destone Report</h2>
            <p>Fill in the shift details to log a new destone & grade entry.</p>
        </div>
        <div class="ds-stage-badge"><i class="fa-solid fa-layer-group"></i> Stage 3 of 6</div>
    </div>

    {{-- FORM CARD --}}
    <div class="ds-add-card">

        {{-- CARD HEADER --}}
        <div class="ds-add-card-head">
            <div class="ds-add-card-icon"><i class="fa-solid fa-clipboard-list"></i></div>
            <div>
                <h3>Shift Report Entry</h3>
                <p>Input, output, stone, sand and dust tracking per shift</p>
            </div>
        </div>

        {{-- CARD BODY --}}
        <div class="ds-add-card-body">
            <form method="POST" action="{{ route('destone.report.store') }}" id="destone-add-form">
                @csrf

                {{-- SECTION 1: Shift Info --}}
                <div class="ds-form-section">
                    <div class="ds-form-section-label"><i class="fa-solid fa-calendar-days"></i> Shift Information</div>
                    <div class="ds-fg-4">
                        <div class="ds-field">
                            <label>Date</label>
                            <input type="date" name="date" value="{{ $today }}" required>
                        </div>
                        <div class="ds-field">
                            <label>Kiln</label>
                            <select name="kiln_id">
                                <option value="Kiln I">Kiln I</option>
                                <option value="Kiln II">Kiln II</option>
                            </select>
                        </div>
                        <div class="ds-field">
                            <label>Shift</label>
                            <select name="shift">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                        <div class="ds-field">
                            <label>Grade</label>
                            <select name="grade">
                                @foreach($grades as $grade)
                                    <option value="{{ $grade }}" @selected($grade === 'Ex-Kiln')>{{ $grade }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="ds-field">
                            <label>Lot Number</label>
                            <select name="lot_no" id="lot_no" required>
                                <option value="">Select Lot Number</option>
                                @foreach($lots as $lot)
                                    <option value="{{ $lot['lot_no'] }}">{{ $lot['lot_no'] }} - {{ $lot['source'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: Bag Wise Quantities --}}
                <div class="ds-form-section">
                    <div class="ds-form-section-label"><i class="fa-solid fa-weight-hanging"></i> Bag Wise Details</div>
                    <div id="bag-empty-state" class="ds-empty-lot">
                        Select a lot number to auto-fill bag numbers and weights.
                    </div>
                    <div id="bag-table-wrap" class="ds-bag-table-wrap" style="display:none;">
                        <table class="ds-bag-table">
                            <thead>
                                <tr>
                                    <th>Bag No</th>
                                    <th>Weight (kg)</th>
                                    <th>Input (kg)</th>
                                    <th>Output (kg)</th>
                                    <th>Stone (kg)</th>
                                    <th>Sand (kg)</th>
                                    <th>Dust (kg)</th>
                                </tr>
                            </thead>
                            <tbody id="bag-rows"></tbody>
                        </table>
                    </div>
                    <div class="output-hint">
                        <i class="fa-solid fa-circle-info"></i>
                        Bag No and Weight are fetched from the selected lot. Enter Input, Output, Stone, Sand and Dust manually for each bag.
                    </div>
                </div>

                {{-- SECTION 3: Remarks --}}
                <div class="ds-form-section" style="margin-bottom:0;">
                    <div class="ds-form-section-label"><i class="fa-solid fa-note-sticky"></i> Additional Notes</div>
                    <div class="ds-fg-1">
                        <div class="ds-field">
                            <label>Remarks <span style="color:#9aba91;font-weight:500;text-transform:none;letter-spacing:0;">(optional)</span></label>
                            <input type="text" name="remarks" placeholder="Any additional notesâ€¦">
                        </div>
                    </div>
                </div>

            </form>
        </div>

        {{-- CARD FOOTER --}}
        <div class="ds-add-footer">
            <button class="ds-btn-submit" type="submit" form="destone-add-form">
                <i class="fa-solid fa-floppy-disk"></i> Save Report
            </button>
                    <a class="ds-btn-cancel" href="{{ route('destone.index') }}">
                <i class="fa-solid fa-xmark"></i> Cancel
            </a>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    const lotBagData = @json($lots->keyBy('lot_no')->map(fn ($lot) => $lot['bags'])->toArray());

    document.addEventListener('DOMContentLoaded', function () {
        const lotSelect = document.getElementById('lot_no');
        const bagRows = document.getElementById('bag-rows');
        const emptyState = document.getElementById('bag-empty-state');
        const tableWrap = document.getElementById('bag-table-wrap');

        function escapeAttribute(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function renderBagRows(lotNo) {
            const bags = lotBagData[lotNo] || [];
            bagRows.innerHTML = '';

            emptyState.style.display = bags.length ? 'none' : 'block';
            tableWrap.style.display = bags.length ? 'block' : 'none';

            bags.forEach(function (bag, index) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>
                        <input type="text" name="bag_rows[${index}][bag_no]" value="${escapeAttribute(bag.bag_no)}" readonly>
                    </td>
                    <td>
                        <input type="number" step="0.01" name="bag_rows[${index}][weight]" value="${Number(bag.weight || 0).toFixed(2)}" readonly>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="bag_rows[${index}][input]" data-field="input" placeholder="0.00" required>
                    </td>
                    <td class="output-cell">
                        <input type="number" step="0.01" min="0" name="bag_rows[${index}][output]" data-field="output" placeholder="0.00" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="bag_rows[${index}][stones]" data-field="stones" value="0" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="bag_rows[${index}][sand]" data-field="sand" value="0" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="bag_rows[${index}][dust]" data-field="dust" value="0">
                    </td>
                `;

                bagRows.appendChild(row);
            });
        }

        lotSelect.addEventListener('change', function () {
            renderBagRows(this.value);
        });
    });
</script>
@endsection

