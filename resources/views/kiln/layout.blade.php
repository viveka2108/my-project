@extends('layout.app')

@section('title', 'Kiln Log | Austro Carbon ERP')

@section('content')
<style>
    .kl-page {
        display: flex;
        flex-direction: column;
        gap: 18px
    }

    .kl-hero {
        background: #fff;
        border: 1px solid #c4d9bf;
        border-radius: 12px;
        padding: 14px 22px;
        color: #1b2d20;
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center
    }

    .kl-hero h2 {
        margin: 0 0 6px;
        font-size: 1.3rem;
        font-weight: 900
    }

    .kl-hero p {
        margin: 0;
        color: #1b2d20;
        font-size: .88rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kl-date-picker {
        display: flex;
        align-items: center;
        gap: 12px
    }

    .kl-date-picker input[type="date"] {
        background: #fff;
        border: 1px solid #c4d9bf;
        border-radius: 8px;
        padding: 8px 14px;
        color: #1b2d20;
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer;
        outline: none;
        transition: all .2s
    }

    .kl-date-picker input[type="date"]:hover,
    .kl-date-picker input[type="date"]:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(11, 94, 43, 0.1);
    }

    .kl-date-picker input[type="date"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.2s;
    }

    .kl-date-picker input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }

    .kl-date-nav {
        background: #fff;
        border: 1px solid #c4d9bf;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        color: var(--green);
        font-size: .82rem;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s
    }

    .kl-date-nav:hover {
        background: #f0fdf4;
        border-color: var(--green);
    }

    .kl-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #dcfce7;
        color: #15803d;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: .68rem;
        font-weight: 900
    }

    .kl-metrics {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px
    }

    .kl-metric {
        background: #fff;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 14px;
        text-align: center
    }

    .kl-metric span {
        display: block;
        font-size: .6rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #16a34a;
        font-weight: 900
    }

    .kl-metric strong {
        font-size: 1.25rem;
        color: #14532d
    }

    .kl-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        background: #fff;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 6px
    }

    .kl-tab {
        flex: 1;
        min-width: 110px;
        text-align: center;
        text-decoration: none;
        border-radius: 10px;
        padding: 12px;
        color: #14532d;
        font-size: .76rem;
        font-weight: 900
    }

    .kl-tab.active {
        background: var(--green);
        color: #fff
    }

    .kl-section {
        display: none
    }

    .kl-section.active {
        display: block
    }

    .kl-panel {
        background: #fff;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 18px
    }

    .kl-head {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 14px
    }

    .kl-title {
        font-weight: 900;
        color: #14532d;
        display: flex;
        align-items: center;
        gap: 8px
    }

    .kl-btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }

    .kl-btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }

    .kl-btn:hover {
        opacity: 0.88;
        transform: translateY(-1px);
    }

    .kl-btn.primary {
        background: var(--green);
        color: #fff
    }

    .kl-btn.secondary {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0
    }

    /* DESTONE FORM STYLE (Adapted for Kiln) */
    .kl-form {
        display: none;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(47, 97, 48, 0.07);
        width: 100% !important;
        max-width: 100% !important;
    }

    .kl-form.open {
        display: block
    }

    .kl-form-head {
        background: var(--green);
        padding: 18px 26px;
        display: flex;
        align-items: center;
        gap: 12px
    }

    .kl-form-head h3 {
        font-size: 0.98rem;
        font-weight: 800;
        color: #fff;
        margin: 0
    }

    .kl-form-head p {
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 4px 0 0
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
        flex-shrink: 0
    }

    .kl-form-body {
        padding: 26px
    }

    .kl-form-section {
        margin-bottom: 24px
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
        gap: 8px
    }

    .kl-form-section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e5f0e0
    }

    .kl-form-footer {
        padding: 18px 26px;
        border-top: 1px solid #e8f3e4;
        background: #f8faf7;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px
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
        box-shadow: 0 4px 14px rgba(47, 97, 48, 0.28)
    }

    .kl-btn-submit:hover {
        opacity: 0.88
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
        text-decoration: none
    }

    .kl-btn-cancel:hover {
        background: #f3f4f6;
        color: #374151
    }

    .kl-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px
    }

    .kl-grid.cols-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr))
    }

    .kl-grid.cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr))
    }

    .kl-field label {
        display: block;
        font-size: 0.68rem;
        font-weight: 800;
        color: #3d5e3f;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        margin-bottom: 6px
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
        appearance: auto
    }

    .kl-field input:focus,
    .kl-field select:focus,
    .kl-field textarea:focus {
        border-color: #4a824e;
        box-shadow: 0 0 0 3px rgba(47, 97, 48, 0.12)
    }

    .kl-field input::placeholder {
        color: #b0c8b0;
        font-weight: 500
    }

    .kl-field textarea {
        min-height: 96px
    }

    .kl-table-wrap {
        overflow-x: auto;
        border: 1px solid #dcfce7;
        border-radius: 10px
    }

    .kl-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .76rem
    }

    .kl-table th {
        background: #f0fdf4;
        color: #15803d;
        text-align: left;
        text-transform: uppercase;
        font-size: .6rem;
        letter-spacing: .08em;
        padding: 8px 10px;
        border-bottom: 2px solid #dcfce7
    }

    .kl-table td {
        padding: 9px 10px;
        border-bottom: 1px solid #dcfce7;
        color: #14532d;
        font-weight: 600
    }

    .kl-empty {
        text-align: center;
        color: #4ade80;
        padding: 26px
    }

    .kl-total td {
        background: #ecfdf5;
        font-weight: 900
    }

    .tbl-btn {
        border: 0;
        border-radius: 7px;
        padding: 5px 10px;
        font-size: .64rem;
        font-weight: 800;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer
    }

    .tbl-icon-btn {
        border: 0;
        border-radius: 8px;
        width: 28px;
        height: 28px;
        padding: 0;
        font-size: .9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.15s, opacity 0.2s;
        text-decoration: none;
    }

    .tbl-icon-btn:hover {
        transform: scale(1.08);
        opacity: 0.9;
    }

    .tbl-view, .tbl-icon-btn.tbl-view, .tbl-icon-btn.tbl-edit {
        background: #dcfce7;
        color: #15803d;
    }

    .tbl-del, .tbl-icon-btn.tbl-del {
        background: #fee2e2;
        color: #b91c1c;
    }

    .accent {
        font-weight: 900;
        color: #0284c7
    }

    .swatches {
        display: flex;
        gap: 8px;
        align-items: center
    }

    .swatches label {
        display: flex;
        align-items: center;
        gap: 5px;
        text-transform: none;
        color: #14532d
    }

    .swatches input {
        width: auto
    }

    .moisture-average-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 12px 0;
        padding: 12px 14px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #14532d;
        font-weight: 900
    }

    .moisture-average-card strong {
        font-size: 1.05rem;
        color: #15803d
    }

    .moisture-summary-table {
        margin-top: 10px
    }

    @media(max-width:1000px) {

        .kl-metrics,
        .kl-grid,
        .kl-grid.cols-3,
        .kl-grid.cols-2 {
            grid-template-columns: 1fr
        }

        .kl-hero {
            align-items: flex-start;
            flex-direction: column
        }
    }

    @media (max-width: 600px) {
        .kl-date-picker {
            flex-wrap: wrap;
            justify-content: flex-start;
            gap: 10px;
        }
        .kl-date-picker > * {
            flex-shrink: 0;
        }
        .kl-tabs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .kl-tab {
            min-width: 0;
            padding: 10px 8px;
            font-size: 0.72rem;
        }
    }
</style>



<div class="kl-page">
    <div class="kl-hero">
        <div>
            <p>
                <span style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:#e5f0e0;color:var(--green);font-size:1.1rem;"><i class="fa-regular fa-calendar-days"></i></span>
                Select date to enter kiln log data
            </p>
        </div>
        <div class="kl-date-picker">
            @php
            $prevDate = \Carbon\Carbon::parse($selectedDate)->subDay()->format('Y-m-d');
            $nextDate = \Carbon\Carbon::parse($selectedDate)->addDay()->format('Y-m-d');
            @endphp
            <a class="kl-date-nav" href="{{ route('kiln.' . $activeTab . '.index', ['date' => $prevDate]) }}" title="Previous day"><i class="fa-solid fa-chevron-left"></i></a>
            <input type="date" id="kilnDatePicker" value="{{ $selectedDate }}" onchange="navigateToDate(this.value)">
            <a class="kl-date-nav" href="{{ route('kiln.' . $activeTab . '.index', ['date' => $nextDate]) }}" title="Next day"><i class="fa-solid fa-chevron-right"></i></a>
            @if($selectedDate !== now()->format('Y-m-d'))
            <a href="{{ route('kiln.' . $activeTab . '.index') }}" title="Go to today" style="border: 1px solid #c4d9bf; border-radius: 8px; padding: 7px 14px; color: var(--green); font-size: 0.82rem; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; background: #fff; transition: all 0.2s;">Today</a>
            @endif
            <a href="{{ route('kiln.print', ['date' => $selectedDate]) }}" target="_blank" title="Print Log" style="border: 1px solid #c4d9bf; border-radius: 8px; padding: 7px 14px; color: var(--green); font-size: 0.82rem; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; background: #fff; transition: all 0.2s;"><i class="fa-solid fa-print"></i> Print</a>
        </div>
    </div>

    @if(session('success'))
    <div class="kl-panel" style="color:#15803d;font-weight:900;">{{ session('success') }}</div>
    @endif


    <div class="kl-tabs">
        @foreach($tabs as $key => $label)
        <a class="kl-tab {{ $activeTab === $key ? 'active' : '' }}" href="{{ route('kiln.' . $key . '.index', ['date' => $selectedDate]) }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="kl-panel">
    @yield('kiln_content')    </div>
</div>

<!-- Custom Delete Modal -->
<div id="klDeleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:16px; width:400px; max-width:90%; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
        <div style="background:#166534; height:80px; position:relative;">
            <div style="position:absolute; bottom:-30px; left:50%; transform:translateX(-50%); width:60px; height:60px; background:#fff; border-radius:50%; display:flex; justify-content:center; align-items:center; border:3px solid #166534;">
                <i class="fa-solid fa-trash-can" style="color:#166534; font-size:24px;"></i>
            </div>
        </div>
        <div style="padding:40px 20px 20px; text-align:center;">
            <h3 style="margin:0; font-size:1.4rem; color:#14532d; font-weight:800;">Confirm Delete</h3>
            <p style="margin:8px 0 20px; color:#4b5563; font-size:0.9rem;">This record will be permanently removed from the system.</p>
            
            <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; padding:12px; display:flex; gap:12px; text-align:left; margin-bottom:24px;">
                <div style="background:#fff; min-width:32px; width:32px; height:32px; border-radius:50%; display:flex; justify-content:center; align-items:center; color:#166534; flex-shrink:0;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <p style="margin:0; font-size:0.85rem; color:#4b5563;">Please review once before continuing.</p>
                    <p style="margin:2px 0 0; font-size:0.85rem; color:#166534; font-weight:700;">This action cannot be undone after confirmation.</p>
                </div>
            </div>

            <div style="display:flex; gap:12px;">
                <button type="button" onclick="closeKlDeleteModal()" style="flex:1; background:#fff; border:1px solid #166534; color:#166534; padding:10px; border-radius:8px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:8px;">
                    <i class="fa-solid fa-xmark"></i> Keep Record
                </button>
                <button type="button" onclick="confirmKlDeleteModal()" style="flex:1; background:#166534; border:none; color:#fff; padding:10px; border-radius:8px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:8px;">
                    <i class="fa-solid fa-trash-can"></i> Delete Now
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentDeleteForm = null;

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form[onsubmit*="return confirm"]').forEach(form => {
            form.removeAttribute('onsubmit');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                currentDeleteForm = this;
                document.getElementById('klDeleteModal').style.display = 'flex';
            });
        });
    });

    function closeKlDeleteModal() {
        document.getElementById('klDeleteModal').style.display = 'none';
        currentDeleteForm = null;
    }

    function confirmKlDeleteModal() {
        if (currentDeleteForm) {
            currentDeleteForm.submit();
        }
    }

    const rawMaterialLots = @json($rawMaterialLots);
    const feedRowsJson = @json($feedRowsJson);
    const labTestRowsJson = @json($labTestRowsJson ?? []);

    function navigateToDate(dateStr) {
        const url = new URL(window.location.href);
        url.searchParams.set('date', dateStr);
        window.location.href = url.toString();
    }

    function syncMoistureSample() {
        const shift = (document.getElementById('moistureShift')?.value || '').trim().toUpperCase();
        const sample = document.getElementById('moistureSample');
        if (!sample) return;

        const code = (shift.match(/\b([ABC])\b/) || [null, shift])[1];
        sample.value = {
            A: 'I',
            B: 'II',
            C: 'III'
        } [code] || shift;
    }

    function autoFillIncharge() {
        const dateStr = document.getElementById('operatorDate')?.value;
        const inchargeInput = document.getElementById('operatorIncharge');

        if (dateStr && inchargeInput) {
            const lot = rawMaterialLots.find(l => l.date === dateStr && l.supervisor);
            if (lot && lot.supervisor) {
                inchargeInput.value = lot.supervisor;
                inchargeInput.style.backgroundColor = '#f0fdf4';
                inchargeInput.style.borderColor = '#86efac';
            } else {
                inchargeInput.value = '';
                inchargeInput.style.backgroundColor = '#ffffff';
                inchargeInput.style.borderColor = '#d1d5db';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        autoFillIncharge();
        syncMoistureSample();
    });

    function toggleKilnForm(id) {
        document.getElementById(id)?.classList.toggle('open');
    }

    function selectedRawLot() {
        const lotNo = document.getElementById('feedLotNo')?.value;
        return rawMaterialLots.find(lot => lot.lot_no === lotNo);
    }

    function setSelectValue(select, value) {
        if (!select || !value) return;
        if (!Array.from(select.options).some(option => option.value === value)) {
            select.add(new Option(value, value));
        }
        select.value = value;
    }

    function prefillFeedFromLot() {
        const lot = selectedRawLot();
        const tableWrap = document.getElementById('feedBagTableWrap');
        const tbody = document.getElementById('feedBagRows');
        const submitBtn = document.getElementById('feedSubmitBtn');
        const selectAll = document.getElementById('feedSelectAll');

        if (!tableWrap || !tbody) return;

        tbody.innerHTML = '';

        if (!lot || !lot.bags || lot.bags.length === 0) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        lot.bags.forEach((bag, index) => {
            const bagNo = bag.bag_no || lot.lot_no;
            const weight = Number(bag.weight || 0);
            const tr = document.createElement('tr');
            tr.innerHTML = `
            <td style="text-align:center;">
                <input type="checkbox" class="feed-bag-check" data-index="${index}" checked
                       onchange="onFeedBagCheckChange(${index})" style="width:auto;accent-color:#16a34a;">
            </td>
            <td>
                <span style="font-weight:700;color:#14532d;">${bagNo}</span>
                <input type="hidden" name="bag_no[]" value="${bagNo}" class="feed-bag-input" data-index="${index}">
            </td>
            <td>
                <input type="number" step="0.01" name="qty[]" value="${weight > 0 ? weight.toFixed(2) : ''}"
                       class="feed-qty-input" data-index="${index}"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:120px;color:#14532d;font-weight:700;"
                       oninput="updateFeedBagTotal()" required>
            </td>
        `;
            tbody.appendChild(tr);
        });

        if (selectAll) selectAll.checked = true;
        tableWrap.style.display = 'block';
        updateFeedBagTotal();
    }

    function onFeedBagCheckChange(index) {
        const check = document.querySelector(`.feed-bag-check[data-index="${index}"]`);
        const bagInput = document.querySelector(`.feed-bag-input[data-index="${index}"]`);
        const qtyInput = document.querySelector(`.feed-qty-input[data-index="${index}"]`);
        const row = check?.closest('tr');

        if (check && !check.checked) {
            if (bagInput) bagInput.disabled = true;
            if (qtyInput) {
                qtyInput.disabled = true;
                qtyInput.required = false;
            }
            if (row) row.style.opacity = '0.4';
        } else {
            if (bagInput) bagInput.disabled = false;
            if (qtyInput) {
                qtyInput.disabled = false;
                qtyInput.required = true;
            }
            if (row) row.style.opacity = '1';
        }

        // Update select-all checkbox state
        const allChecks = document.querySelectorAll('.feed-bag-check');
        const allChecked = Array.from(allChecks).every(c => c.checked);
        const selectAll = document.getElementById('feedSelectAll');
        if (selectAll) selectAll.checked = allChecked;

        updateFeedBagTotal();
    }

    function toggleAllFeedBags() {
        const selectAll = document.getElementById('feedSelectAll');
        const checks = document.querySelectorAll('.feed-bag-check');
        checks.forEach(c => {
            c.checked = selectAll.checked;
            const idx = c.dataset.index;
            onFeedBagCheckChange(parseInt(idx));
        });
    }

    function updateFeedBagTotal() {
        let total = 0;
        let checkedCount = 0;
        const checks = document.querySelectorAll('.feed-bag-check');

        checks.forEach(c => {
            if (c.checked) {
                const idx = c.dataset.index;
                const qtyInput = document.querySelector(`.feed-qty-input[data-index="${idx}"]`);
                const val = parseFloat(qtyInput?.value || 0);
                if (val > 0) {
                    total += val;
                    checkedCount++;
                }
            }
        });

        const totalEl = document.getElementById('feedBagTotal');
        if (totalEl) totalEl.textContent = total.toFixed(2) + ' kg';

        const submitBtn = document.getElementById('feedSubmitBtn');
        if (submitBtn) {
            submitBtn.disabled = checkedCount === 0;
            submitBtn.textContent = checkedCount > 1 ?
                `Submit ${checkedCount} Bags` :
                'Submit Feed Detail';
        }
    }

    function renderDischargeBags() {
        const lotNo = document.getElementById('dischargeLotNo')?.value;
        const tableWrap = document.getElementById('dischargeBagTableWrap');
        const tbody = document.getElementById('dischargeBagRows');
        const submitBtn = document.getElementById('dischargeSubmitBtn');

        if (!tableWrap || !tbody) return;
        tbody.innerHTML = '';

        if (!lotNo) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        let rawBags = feedRowsJson.filter(r => r.lot_no === lotNo);
        const bags = [];
        const seenBags = new Set();
        for (const bag of rawBags) {
            if (!seenBags.has(bag.bag_no)) {
                seenBags.add(bag.bag_no);
                bags.push(bag);
            }
        }

        if (bags.length === 0) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        const currentTime = '{{ $currentTime }}';

        bags.forEach((bag, index) => {
            const labData = labTestRowsJson.find(lt => String(lt.lot_no) === String(lotNo) && String(lt.bag_no) === String(bag.bag_no)) || {};
            const mbdVal = labData.mbd !== undefined && labData.mbd !== null ? labData.mbd : '';
            const ctcVal = labData.ctc !== undefined && labData.ctc !== null ? labData.ctc : '';
            const tr = document.createElement('tr');
            tr.innerHTML = `
            <td>
                <span style="font-weight:700;color:#14532d;">${bag.bag_no}</span>
                <input type="hidden" name="bag_no[]" value="${bag.bag_no}">
            </td>
            <td>
                <input type="time" name="time_in[]" value="${currentTime}"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:120px;color:#14532d;font-weight:700;" required>
            </td>
            <td>
                <input type="time" name="time_out[]" value="${currentTime}"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:120px;color:#14532d;font-weight:700;" required>
            </td>
            <td>
                <input type="number" step="0.01" name="weight[]" value="${bag.qty}"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:140px;color:#14532d;font-weight:700;" required>
            </td>
            <td>
                <input type="text" name="mbd[]" value="${mbdVal}" readonly
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:90px;background-color:#f0fdf4;color:#14532d;font-weight:700;cursor:not-allowed;">
            </td>
            <td>
                <input type="text" name="ctc[]" value="${ctcVal}" readonly
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:90px;background-color:#f0fdf4;color:#14532d;font-weight:700;cursor:not-allowed;">
            </td>
        `;
            tbody.appendChild(tr);
        });

        tableWrap.style.display = 'block';
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = `Submit ${bags.length} Discharge Bags`;
        }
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

        let rawBags = feedRowsJson.filter(r => r.lot_no === lotNo);
        const bags = [];
        const seenBags2 = new Set();
        for (const bag of rawBags) {
            if (!seenBags2.has(bag.bag_no)) {
                seenBags2.add(bag.bag_no);
                bags.push(bag);
            }
        }

        if (bags.length === 0) {
            tableWrap.style.display = 'none';
            if (submitBtn) submitBtn.disabled = true;
            return;
        }

        bags.forEach((bag, index) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
            <td>
                <span style="font-weight:700;color:#14532d;">${bag.bag_no}</span>
                <input type="hidden" name="bag_no[]" value="${bag.bag_no}">
            </td>
            <td>
                <input type="time" name="time_in[]"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:120px;color:#14532d;font-weight:700;">
            </td>
            <td>
                <input type="time" name="time_out[]"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:120px;color:#14532d;font-weight:700;">
            </td>
            <td>
                <input type="number" step="0.001" name="mbd[]" placeholder="MBD"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:140px;color:#14532d;font-weight:700;">
            </td>
            <td>
                <input type="number" step="0.01" name="ctc[]" placeholder="CTC"
                       style="border:1px solid #bbf7d0;border-radius:8px;padding:7px 10px;width:140px;color:#14532d;font-weight:700;">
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

    syncMoistureSample();
</script>
@endsection

