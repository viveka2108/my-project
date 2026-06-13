@extends('layout.app')
@section('title', 'View Lot Tag')

@section('content')
<style>
    /* Clean View specific styles */
    .qr-view-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        background: #f1f5f9;
        min-height: calc(100vh - 80px);
    }

    .qr-label-card {
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 30px;
        width: 380px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        text-align: center;
    }

    .qr-label-header {
        border-bottom: 2px dashed #e2e8f0;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .qr-label-header h4 {
        margin: 0 0 5px 0;
        font-size: 1.15rem;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: 0.5px;
    }

    .qr-label-header p {
        margin: 0;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--green);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .qr-code-wrapper {
        width: 180px;
        height: 180px;
        margin: 0 auto 25px;
        padding: 10px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .qr-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 25px;
    }

    .qr-grid-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 12px 8px;
        border-radius: 8px;
    }

    .qr-grid-label {
        font-size: 0.65rem;
        color: #64748b;
        font-weight: 800;
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }

    .qr-grid-value {
        font-size: 0.85rem;
        color: #1e293b;
        font-weight: 800;
    }

    .qr-btn-print {
        background: var(--green);
        color: #fff;
        border: none;
        padding: 14px 0;
        width: 100%;
        border-radius: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(28, 122, 57, 0.2);
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .qr-btn-print:hover {
        background: var(--green);
        box-shadow: 0 6px 16px rgba(28, 122, 57, 0.3);
        transform: translateY(-2px);
    }

    .qr-btn-print:active {
        transform: translateY(1px);
    }

    .back-btn {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 8px;
        color: #475569;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        transition: all 0.2s;
    }

    .back-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        .qr-label-card,
        .qr-label-card * {
            visibility: visible;
        }

        .qr-label-card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: 2px solid #000;
            margin: 0;
            padding: 24px;
            box-shadow: none;
            background: #fff;
            border-radius: 0;
        }

        .qr-label-header h4,
        .qr-label-header p {
            color: #000;
        }

        .qr-label-header {
            border-bottom-color: #000;
        }

        .qr-code-wrapper {
            border-color: #000;
        }

        .qr-grid-item {
            border-color: #000;
            background: #fff;
        }

        .qr-grid-label {
            color: #555;
        }

        .qr-grid-value {
            color: #000;
        }

        .qr-btn-print,
        .back-btn {
            display: none !important;
        }
    }
</style>

<div class="qr-view-container">
    <a href="{{ route('grn.index') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left" style="margin-right:5px;"></i> Back to List
    </a>

    <div class="qr-label-card" id="qrPrintArea">
        <div class="qr-label-header">
            <h4>AUSTRO CARBON PVT LTD</h4>
            <p>ACTIVATED CARBON PRODUCTION TAG</p>
        </div>

        <div class="qr-code-wrapper" id="qrCodeContainer">
            <!-- QR Code renders here -->
        </div>

        <div class="qr-details-grid">
            <div class="qr-grid-item">
                <div class="qr-grid-label">DATE</div>
                <div class="qr-grid-value" id="qrDate">{{ date('Y-m-d', strtotime($entry->date ?? date('Y-m-d'))) }}</div>
            </div>
            <div class="qr-grid-item">
                <div class="qr-grid-label">LOT NO</div>
                <div class="qr-grid-value" id="qrLot">{{ $entry->lot_no ?? 'UNKNOWN' }}</div>
            </div>
            <div class="qr-grid-item">
                <div class="qr-grid-label">BAG NO</div>
                <div class="qr-grid-value" id="qrBag">ALL BAGS</div>
            </div>
            <div class="qr-grid-item">
                <div class="qr-grid-label">STAGE</div>
                <div class="qr-grid-value" id="qrStage">STAGE 1 - RM</div>
            </div>
        </div>

        <button class="qr-btn-print" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Print Tag
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const lotCode = "{{ $entry->lot_no ?? 'UNKNOWN' }}";
        const date = "{{ date('Y-m-d', strtotime($entry->date ?? date('Y-m-d'))) }}";
        const container = document.getElementById('qrCodeContainer');

        if (typeof QRCode !== 'undefined' && container) {
            container.innerHTML = '';
            const qrData = `LOT:${lotCode}|DATE:${date}|STAGE:Stage 1 - RM`;
            new QRCode(container, {
                text: qrData,
                width: 160,
                height: 160,
                colorDark: "#0f172a",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    });
</script>
@endsection
