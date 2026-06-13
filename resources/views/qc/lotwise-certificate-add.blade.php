@extends('layout.app')

@section('title', 'Add Lotwise Lab Test')

@section('content')
<style>
    .qa-page {
        padding: 22px;
        min-height: calc(100vh - 80px);
        background: linear-gradient(180deg, #f4f8f4 0%, #eaf1ea 100%);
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
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .kl-grid.cols-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .kl-grid.cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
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
</style>

<div class="qa-page">
    <div class="kl-form" style="display:block;">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-file-invoice"></i></div>
            <div>
                <h3>Add Lotwise Lab Test Certificate</h3>
                <p>Summary certificate entry matching the lotwise test format.</p>
            </div>
        </div>
        <div class="kl-form-body">
            <form method="POST" action="{{ route('qc.lotwise-certificate.store') }}" id="form-lotwise">
                @csrf
                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-heading"></i> Certificate Header</div>
                    <div class="kl-grid">
                        <div class="kl-field">
                            <label>Lot No</label>
                            <select name="lot_no" id="lotwiseLotNo" required>
                                @forelse($availableLots as $lot)
                                <option value="{{ $lot['lot_no'] }}" @selected(($selectedLot ?? '' )===$lot['lot_no'])>{{ $lot['lot_no'] }}</option>
                                @empty
                                <option value="">No raw material lots available</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="kl-field"><label>Analysis Date</label><input type="date" name="analysis_date" value="{{ $coa['analysis_date'] ?? $today }}" required></div>
                        <div class="kl-field"><label>Quantity MT</label><input type="text" name="quantity_mt" value="{{ $coa['quantity_mt'] ?? '' }}" required></div>
                        <div class="kl-field"><label>Container Number</label><input type="text" name="container_number" value="{{ $coa['container_number'] ?? '' }}" required></div>
                    </div>
                    <div class="kl-grid" style="margin-top:14px;">
                        <div class="kl-field"><label>Analysed By</label><input type="text" name="analysed_by" value="{{ $coa['analysed_by'] ?? '' }}" required></div>
                        <div class="kl-field"><label>Authorised By</label><input type="text" name="authorised_by" value="{{ $coa['authorised_by'] ?? '' }}" required></div>
                    </div>
                </div>

                <div class="kl-form-section">
                    <div class="kl-form-section-label"><i class="fa-solid fa-layer-group"></i> Particle Size Distribution</div>
                    <div class="kl-grid">
                        <div class="kl-field"><label>Spec +10</label><input type="text" name="spec_plus_10" value="{{ $coa['spec_plus_10'] ?? 'Max 5' }}" required></div>
                        <div class="kl-field"><label>Result +10</label><input type="number" step="0.01" name="result_plus_10" value="{{ $coa['result_plus_10'] ?? '' }}" required></div>
                        <div class="kl-field"><label>Spec 10x20</label><input type="text" name="spec_10x20" value="{{ $coa['spec_10x20'] ?? 'Min 90' }}" required></div>
                        <div class="kl-field"><label>Result 10x20</label><input type="number" step="0.01" name="result_10x20" value="{{ $coa['result_10x20'] ?? '' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Spec -20</label><input type="text" name="spec_minus_20" value="{{ $coa['spec_minus_20'] ?? 'Max 5' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Result -20</label><input type="number" step="0.01" name="result_minus_20" value="{{ $coa['result_minus_20'] ?? '' }}" required></div>
                    </div>
                </div>

                <div class="kl-form-section" style="margin-bottom:0;">
                    <div class="kl-form-section-label"><i class="fa-solid fa-vial"></i> Other Parameters</div>
                    <div class="kl-grid">
                        <div class="kl-field"><label>Spec Moisture</label><input type="text" name="spec_moisture" value="{{ $coa['spec_moisture'] ?? 'Max 5' }}" required></div>
                        <div class="kl-field"><label>Result Moisture</label><input type="number" step="0.01" name="result_moisture" value="{{ $coa['result_moisture'] ?? '' }}" required></div>
                        <div class="kl-field"><label>Spec Apparent Density</label><input type="text" name="spec_ad" value="{{ $coa['spec_ad'] ?? 'Min 550' }}" required></div>
                        <div class="kl-field"><label>Result Apparent Density</label><input type="number" step="0.01" name="result_ad" value="{{ $coa['result_ad'] ?? '' }}" required></div>

                        <div class="kl-field" style="margin-top:14px;"><label>Spec Iodine Number</label><input type="text" name="spec_iodine" value="{{ $coa['spec_iodine'] ?? 'Min 900' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Result Iodine Number</label><input type="number" step="0.01" name="result_iodine" value="{{ $coa['result_iodine'] ?? '' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Spec Ash</label><input type="text" name="spec_ash" value="{{ $coa['spec_ash'] ?? 'Max 5' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Result Ash</label><input type="number" step="0.01" name="result_ash" value="{{ $coa['result_ash'] ?? '' }}" required></div>

                        <div class="kl-field" style="margin-top:14px;"><label>Spec pH</label><input type="text" name="spec_ph" value="{{ $coa['spec_ph'] ?? '9 - 11' }}" required></div>
                        <div class="kl-field" style="margin-top:14px;"><label>Result pH</label><input type="number" step="0.01" name="result_ph" value="{{ $coa['result_ph'] ?? '' }}" required></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-lotwise" class="kl-btn-submit"><i class="fa-solid fa-floppy-disk"></i> Save Lotwise Certificate</button>
                    <a href="{{ route('qc.index', ['tab' => 'lotwise-certificate']) }}" class="kl-btn-cancel"><i class="fa-solid fa-xmark"></i> Cancel</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const lotwiseCoaEntries = @json($coaEntries->keyBy('lot_no'));

    function fillLotwiseFromCoa(lotNo) {
        const coa = lotwiseCoaEntries[lotNo];
        const fields = [
            'analysis_date',
            'quantity_mt',
            'container_number',
            'analysed_by',
            'authorised_by',
            'spec_plus_10',
            'result_plus_10',
            'spec_10x20',
            'result_10x20',
            'spec_minus_20',
            'result_minus_20',
            'spec_moisture',
            'result_moisture',
            'spec_ad',
            'result_ad',
            'spec_iodine',
            'result_iodine',
            'spec_ash',
            'result_ash',
            'spec_ph',
            'result_ph'
        ];

        fields.forEach((field) => {
            const input = document.querySelector(`[name="${field}"]`);
            if (!input) return;

            if (coa && Object.prototype.hasOwnProperty.call(coa, field)) {
                input.value = coa[field] ?? '';
                return;
            }

            input.value = field.startsWith('spec_') ? input.defaultValue : '';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const lotSelect = document.getElementById('lotwiseLotNo');
        if (!lotSelect) return;

        fillLotwiseFromCoa(lotSelect.value);
        lotSelect.addEventListener('change', () => fillLotwiseFromCoa(lotSelect.value));
    });
</script>
@endsection

