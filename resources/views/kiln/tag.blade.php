@extends('layout.app')

@section('title', 'KLINLOG Batch Tag')

@section('content')
<style>
    .kt-wrap {
        min-height: calc(100vh - 140px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px 16px;
        background:
            radial-gradient(circle at 50% 0%, rgba(120, 165, 87, 0.22), transparent 34%),
            linear-gradient(180deg, #f3faf1 0%, #e7f3e3 100%);
    }

    .kt-card {
        width: 340px;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #b9d9ae;
        border-radius: 20px;
        color: #12291a;
        box-shadow: 0 24px 52px rgba(15, 90, 37, 0.18);
        position: relative;
    }

    .kt-head {
        position: relative;
        padding: 16px 20px 14px;
        text-align: center;
        background:
            radial-gradient(circle at 86% 10%, rgba(255, 255, 255, 0.22), transparent 34%),
            var(--green);
        color: #fff;
    }

    .kt-head h1 {
        margin: 0;
        font-size: 17px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .kt-head p {
        margin: 5px 0 0;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: rgba(255, 255, 255, 0.78);
    }

    .kt-pin {
        width: 22px;
        height: 22px;
        margin: 0 auto 8px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.34);
    }

    .kt-pin::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.18);
    }

    .kt-body {
        padding: 14px 18px 16px;
    }

    .kt-grid {
        display: grid;
        gap: 5px;
        padding: 10px 12px;
        border-radius: 14px;
        background: #f8fcf7;
        border: 1px solid #d8ecd4;
    }

    .kt-row {
        display: grid;
        grid-template-columns: 92px 1fr;
        gap: 12px;
        align-items: center;
        min-height: 28px;
    }

    .kt-row span {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #5c745f;
    }

    .kt-row strong {
        display: block;
        font-size: 16px;
        line-height: 1.1;
        color: #0f2018;
        text-align: right;
        word-break: break-word;
    }

    .kt-row em {
        font-style: normal;
        display: block;
        margin-top: 1px;
        font-size: 9px;
        font-weight: 700;
        color: #6f856c;
        text-align: right;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .kt-qr {
        margin: 12px auto 10px;
        width: 134px;
        min-height: 134px;
        border-radius: 14px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border: 1px solid #cfe6c8;
        box-shadow: 0 12px 24px rgba(15, 90, 37, 0.1);
    }

    .kt-footnote {
        margin-bottom: 10px;
        text-align: center;
        color: #668061;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
    }

    .kt-actions {
        display: flex;
        gap: 8px;
    }

    .kt-btn {
        flex: 1;
        border-radius: 10px;
        padding: 9px 12px;
        font-weight: 800;
        font-size: 11px;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
    }

    .kt-btn.primary {
        border: 1px solid transparent;
        background: var(--green);
        color: #fff;
        box-shadow: 0 10px 20px rgba(15, 90, 37, 0.18);
    }

    .kt-btn.secondary {
        background: #f0f8ed;
        color: #0f5a25;
        border: 1px solid #cfe6c8;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .kt-card,
        .kt-card * {
            visibility: visible;
        }

        .kt-card {
            position: absolute;
            top: 8mm;
            left: 50%;
            transform: translateX(-50%);
            width: 86mm;
            box-shadow: none;
            border-radius: 20px;
        }

        .kt-actions {
            display: none;
        }

        .kt-head,
        .kt-card {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="kt-wrap">
    <div class="kt-card">
        <div class="kt-head">
            <div class="kt-pin"></div>
            <h1>{{ $batch['batch_color'] ?? 'Green' }} Batch Tag</h1>
            <p>KLINLOG QR Batch Print</p>
        </div>

        <div class="kt-body">
            <div class="kt-grid">
                <div class="kt-row"><span>Kiln</span>
                    <div><strong>{{ $batch['kiln_id'] }}</strong></div>
                </div>
                <div class="kt-row"><span>Bag No.</span>
                    <div><strong>{{ $batch['bag_no'] }}</strong></div>
                </div>
                <div class="kt-row"><span>Shift</span>
                    <div><strong>{{ $batch['shift'] }}</strong></div>
                </div>
                <div class="kt-row"><span>Time</span>
                    <div><strong>{{ $batch['time_out'] }}</strong><em>Out Time</em></div>
                </div>
                <div class="kt-row"><span>Date</span>
                    <div><strong>{{ \Carbon\Carbon::parse($batch['date'])->format('d/m/y') }}</strong></div>
                </div>
                <div class="kt-row"><span>Bag Wt</span>
                    <div><strong>{{ number_format($batch['weight'], 1) }}</strong><em>{{ $batch['batch_color'] ?? 'Green' }} Batch</em></div>
                </div>
            </div>

            <div class="kt-qr" id="kilnBatchQr"></div>
            <div class="kt-footnote">Scan to verify kiln batch details</div>

            <div class="kt-actions">
                <a class="kt-btn secondary" href="{{ route('kiln.index') }}">Back</a>
                <button class="kt-btn primary" onclick="window.print()">Print Tag</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('kilnBatchQr');
        if (!container || typeof QRCode === 'undefined') {
            return;
        }

        const qrData = [
            'MODULE:KLINLOG',
            'KILN:{{ $batch['
            kiln_id '] }}',
            'BAG:{{ $batch['
            bag_no '] }}',
            'SHIFT:{{ $batch['
            shift '] }}',
            'TIME:{{ $batch['
            time_out '] }}',
            'DATE:{{ \Carbon\Carbon::parse($batch['
            date '])->format('
            Y - m - d ') }}',
            'BAGWT:{{ number_format($batch['
            weight '], 1, '.
            ', '
            ') }}',
            'MBD:{{ number_format($batch['
            mbd '], 3, '.
            ', '
            ') }}',
            'CTC:{{ number_format($batch['
            ctc '], 2, '.
            ', '
            ') }}'
        ].join('|');

        new QRCode(container, {
            text: qrData,
            width: 118,
            height: 118,
            colorDark: '#0f2018',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    });
</script>
@endsection
