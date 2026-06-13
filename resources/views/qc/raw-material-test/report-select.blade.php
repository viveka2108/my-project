@extends('layout.app')

@section('title', 'Select Lot for Lab Report')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    .kl-page { display: flex; flex-direction: column; gap: 18px; padding: 22px; width: 100%; max-width: 600px; margin: 60px auto; font-family: 'Inter', sans-serif !important; }
    .kl-form { background: #fff; border: 1px solid #edf2f0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04); }
    .kl-form-head { background: #0f5b30; padding: 24px; display: flex; align-items: center; gap: 16px; }
    .kl-form-icon { width: 48px; height: 48px; border-radius: 10px; background: rgba(255, 255, 255, 0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #fff; flex-shrink: 0; }
    .kl-form-head h3 { font-size: 1.15rem; font-weight: 700; color: #fff; margin: 0; text-transform: uppercase; letter-spacing: 0.5px;}
    .kl-form-head p { font-size: 0.8rem; color: #d1fae5; margin: 4px 0 0; }
    .kl-form-body { padding: 40px 28px; background: #f8faf9; }
    .qc-field { display: flex; flex-direction: column; gap: 10px; margin: 0 auto;}
    .qc-field label { display: block; font-size: 0.75rem; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 4px; }
    .qc-field select { width: 100%; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 10px; padding: 14px 18px; font-size: 1.05rem; font-weight: 600; color: #0f172a; background: #fff; outline: none; appearance: auto; cursor: pointer; transition: all 0.2s; }
    .qc-field select:focus { border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.12); }
    .kl-form-footer { padding: 20px 28px; border-top: 1px solid #e2e8f0; background: #fff; display: flex; align-items: center; justify-content: center; gap: 12px; }
    .kl-btn-submit { display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background: #0f5b30; color: #fff; border: none; border-radius: 10px; font-size: 0.95rem; font-weight: 700; padding: 14px 32px; cursor: pointer; transition: 0.2s; }
    .kl-btn-submit:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(15, 91, 48, 0.2); }
    .alert-error { background: #fee2e2; border-left: 4px solid #ef4444; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
</style>

<div class="kl-page">
    <div class="kl-form">
        <div class="kl-form-head">
            <div class="kl-form-icon"><i class="fa-solid fa-flask-vial"></i></div>
            <div>
                <h3>View Lab Report</h3>
                <p>Select a lot number to view its raw material analysis report</p>
            </div>
        </div>
        <div class="kl-form-body">
            @if(session('error'))
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            <form method="GET" action="{{ route('qc.raw-material-test.report') }}" id="form-select-report">
                <input type="hidden" name="action" value="view">
                <div class="qc-field">
                    <label>Select Lot No</label>
                    <select name="lot_no" required>
                        <option value="">-- Choose a Lot --</option>
                        @foreach($availableLots as $lot)
                            <option value="{{ $lot->lot_no }}" {{ $preselectedLot === $lot->lot_no ? 'selected' : '' }}>{{ $lot->lot_no }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
        <div class="kl-form-footer">
            <button type="submit" form="form-select-report" class="kl-btn-submit"><i class="fa-solid fa-magnifying-glass-chart"></i> Get Report</button>
        </div>
    </div>
</div>
@endsection
