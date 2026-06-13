@extends(request()->ajax() ? 'layout.ajax' : 'layout.app')

@section('title', 'Add Granulation Report | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Granulation Report')

@section('content')
<style>
    .kl-page { padding: 22px; min-height: calc(100vh - 80px); background: linear-gradient(180deg,#f4f8f4 0%,#eaf1ea 100%); display:flex; flex-direction:column; gap:18px; }
    .kl-form { max-width: 1200px; margin: 0 auto; background: #fff; border: 1px solid #d8ecd4; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(47,97,48,0.07); }
    .kl-form-head { background: var(--green); padding: 18px 26px; display: flex; align-items: center; gap: 12px; }
    .kl-form-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center; font-size: 1rem; color: #fff; flex-shrink: 0; }
    .kl-form-head h3 { font-size: 0.98rem; font-weight: 800; color: #fff; margin: 0; }
    .kl-form-head p { font-size: 0.7rem; color: rgba(255,255,255,0.78); margin: 4px 0 0; }
    .kl-form-body { padding: 26px; }
    .kl-form-section { margin-bottom: 24px; }
    .kl-form-section-label { font-size: 0.62rem; font-weight: 800; color: #9aba91; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
    .kl-form-section-label::after { content: ''; flex: 1; height: 1px; background: #e5f0e0; }
    .kl-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; }
    .kl-field label { display: block; font-size: 0.68rem; font-weight: 800; color: #3d5e3f; text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 6px; }
    .kl-field input, .kl-field select { width: 100%; box-sizing: border-box; border: 1.5px solid #d1e8cc; border-radius: 10px; padding: 10px 14px; font-size: 0.84rem; font-weight: 600; color: #1b2d20; background: #fff; transition: border-color 0.2s, box-shadow 0.2s; outline: none; appearance: auto; }
    .kl-field input:focus, .kl-field select:focus { border-color: #4a824e; box-shadow: 0 0 0 3px rgba(47,97,48,0.12); }
    .kl-form-footer { padding: 18px 26px; border-top: 1px solid #e8f3e4; background: #f8faf7; display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
    .kl-btn-submit { display: inline-flex; align-items: center; gap: 8px; background: var(--green); color: #fff; border: none; border-radius: 10px; font-size: 0.8rem; font-weight: 800; padding: 11px 24px; cursor: pointer; transition: opacity 0.2s; box-shadow: 0 4px 14px rgba(47,97,48,0.28); }
    .kl-btn-submit:hover { opacity: 0.88; }
    .kl-btn-cancel { display: inline-flex; align-items: center; gap: 7px; background: #fff; color: #6b7280; border: 1.5px solid #d1d5db; border-radius: 10px; font-size: 0.8rem; font-weight: 700; padding: 10px 20px; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .kl-btn-cancel:hover { background: #f3f4f6; color: #374151; }

    .kl-table-wrap { overflow-x:auto; border:1px solid #dcfce7; border-radius:10px; }
    .kl-form-table { width:100%; border-collapse:collapse; min-width:960px; font-size:.76rem; }
    .kl-form-table th { background:#f0fdf4; color:#15803d; text-align:left; text-transform:uppercase; font-size:.6rem; letter-spacing:.08em; padding:8px 10px; border-bottom:2px solid #dcfce7; }
    .kl-form-table td { padding:5px 8px; border-bottom:1px solid #dcfce7; color:#14532d; font-weight:600; vertical-align:middle; }
    .kl-form-table td input { width:100%; box-sizing:border-box; border:1px solid #c5dcc0; border-radius:6px; padding:6px 8px; font-size:0.75rem; }
    .kl-form-table td input.readonly-cell { background: #f8faf7; color: #15803d; border-color: transparent; font-weight: 900; }
    .table-empty { height: 76px !important; color: #8caf83; font-size: 0.95rem; font-weight: 500; text-align:center; }
    
    @media (max-width: 900px) {
        .kl-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 600px) {
        .kl-grid { grid-template-columns: 1fr; }
        .kl-form-head { flex-direction: column; text-align: center; }
        .kl-form-footer { flex-direction: column; align-items: stretch; }
        .kl-form-footer > * { width: 100%; justify-content: center; }
    }
</style>

<div class="kl-page">
    <div class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div>
                <h3>Add Granulation Report</h3>
                <p>Select a Lot No to load the bag table, then save the completed report.</p>
            </div>
        </div>

        <div class="kl-form-body">
            <form id="gran-form" action="{{ route('granulation.store') }}" method="POST">
                @csrf
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-circle-info"></i> Basic Information</div>
                    <div class="kl-grid">
            <div>
                <label for="lot_no">Lot No</label>
                <select id="lot_no" name="lot_no" required onchange="fetchLotDetails()">
                    <option value="" disabled selected>Select lot</option>
                    @foreach($lots as $lot)
                        <option value="{{ $lot }}" @selected(old('lot_no') === $lot)>{{ $lot }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="date">Report Date</label>
                <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
            </div>
            <div>
                <label for="shift">Shift</label>
                <input type="text" id="shift" name="shift" value="{{ old('shift') }}" required>
            </div>
            <div>
                <label for="supervisor">Supervisor</label>
                <input type="text" id="supervisor" name="supervisor" value="{{ old('supervisor') }}">
            </div>
            <div>
                        <label for="vehicle_no">Vehicle No</label>
                        <input type="text" id="vehicle_no" name="vehicle_no" value="{{ old('vehicle_no') }}">
                    </div>
                </div>
            </div>

            @if($errors->any())
            <div style="background:#fff0f0;border:1px solid #efcaca;color:#b74949;border-radius:9px;padding:10px 12px;font-size:0.78rem;font-weight:800;margin-bottom:14px;">
                {{ $errors->first() }}
            </div>
        @endif

            <div class="kl-form-section" style="margin-bottom:0;">
                <div class="kl-form-section-label"><i class="fa-solid fa-table-cells"></i> Granulation Report Bags</div>
                <div class="kl-table-wrap">
                    <table class="kl-form-table" id="bagsTable">
                        <thead>
                            <tr>
                                <th style="width:12%;">Date</th>
                                <th style="width:8%;">Shift</th>
                                <th style="width:10%;">Bag No</th>
                                <th style="width:12%;">Bag Wt</th>
                                <th style="width:15%;">Sample Bag No</th>
                                <th style="width:15%;">Sample Time</th>
                                <th style="width:18%;">QC Signature</th>
                            </tr>
                        </thead>
                        <tbody id="bagsBody">
                            <tr>
                                <td colspan="7" class="table-empty">Select a Lot No to load bags.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <input type="hidden" name="bags_data" id="bags_data" value="{{ old('bags_data') }}">
        </div>

        <div class="kl-form-footer">
            <button class="kl-btn-submit" type="button" onclick="submitForm()">
                <i class="fa-solid fa-floppy-disk"></i> Save Report
            </button>
                    <a href="{{ route('granulation.index') }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
        </form>
    </div>
</div>

<script>
const fallbackDate = @json(date('Y-m-d'));

function escapeAttr(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('"', '&quot;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;');
}

function tableMessage(message, color = '#8caf83') {
    document.getElementById('bagsBody').innerHTML = `<tr><td colspan="7" class="table-empty" style="color:${color};">${message}</td></tr>`;
}

function formatLotDate(value) {
    if (!value) return fallbackDate;
    return String(value).substring(0, 10);
}

function compactShift(value) {
    const text = String(value || '').trim();
    const match = text.match(/shift\s*([a-z0-9]+)/i);
    return match ? match[1].toUpperCase() : text;
}

function fetchLotDetails() {
    const lotNo = document.getElementById('lot_no').value;
    if (!lotNo) return;

    tableMessage(window.erpLoadingMarkup ? window.erpLoadingMarkup('Loading bags') : 'Loading bags...');

    fetch('{{ route("granulation.fetch-lot") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ lot_no: lotNo })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.found) {
            tableMessage('Lot not found or has no bag data.', '#b74949');
            return;
        }

        const reportDate = formatLotDate(data.date);
        const shift = data.shift || '';
        const rowShift = compactShift(shift);
        document.getElementById('date').value = reportDate;
        document.getElementById('shift').value = shift;
        document.getElementById('supervisor').value = data.supervisor || '';
        document.getElementById('vehicle_no').value = data.vehicle_no || '';

        if (!data.bags || data.bags.length === 0) {
            tableMessage('No bags found for this lot.', '#b74949');
            return;
        }

        let tbody = '';
        data.bags.forEach((bag, idx) => {
            const bagNo = typeof bag === 'object' && bag !== null ? (bag.bag_no ?? idx + 1) : idx + 1;
            const bagWeight = typeof bag === 'object' && bag !== null ? (bag.weight ?? 0) : bag;

            tbody += `
                <tr class="bag-row">
                    <td><input type="date" class="r-date" value="${escapeAttr(reportDate)}"></td>
                    <td><input type="text" class="r-shift" value="${escapeAttr(rowShift)}"></td>
                    <td><input type="text" class="r-bagno readonly-cell" value="${escapeAttr(bagNo)}" readonly></td>
                    <td><input type="number" class="r-weight readonly-cell" value="${escapeAttr(bagWeight)}" step="0.01" readonly></td>
                    <td><input type="text" class="r-samplebag"></td>
                    <td><input type="time" class="r-time"></td>
                    <td><input type="text" class="r-qc"></td>
                </tr>`;
        });
        document.getElementById('bagsBody').innerHTML = tbody;
    })
    .catch(() => {
        tableMessage('Error fetching lot data.', '#b74949');
    });
}

function submitForm() {
    const bags = [];
    document.querySelectorAll('.bag-row').forEach(row => {
        bags.push({
            date: row.querySelector('.r-date').value,
            shift: compactShift(row.querySelector('.r-shift').value),
            bag_no: row.querySelector('.r-bagno').value,
            weight: parseFloat(row.querySelector('.r-weight').value) || 0,
            sample_bag_no: row.querySelector('.r-samplebag').value,
            sample_time: row.querySelector('.r-time').value,
            qc_signature: row.querySelector('.r-qc').value
        });
    });

    if (bags.length === 0) {
        alert('No bags to save. Select a Lot No first.');
        return;
    }

    document.getElementById('bags_data').value = JSON.stringify(bags);
    document.getElementById('gran-form').submit();
}
</script>
@endsection

