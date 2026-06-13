<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bag Tag - {{ $lot }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #fdfaf6;
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card-container {
            width: 100%;
            max-width: 380px;
            padding: 20px;
            box-sizing: border-box;
        }
        .bag-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            position: relative;
        }
        .card-header {
            background: #14532d;
            padding: 40px 20px 24px;
            text-align: center;
            color: #fff;
            position: relative;
        }
        .notch-container {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 30px;
            background: #fdfaf6;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 4px;
            box-sizing: border-box;
        }
        .icon-circle {
            width: 44px;
            height: 44px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #14532d;
            font-size: 1.2rem;
            position: absolute;
            top: -22px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card-title {
            margin: 0;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .card-body {
            padding: 30px 24px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .info-row:last-of-type {
            border-bottom: none;
            margin-bottom: 20px;
        }
        .info-label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }
        .info-label i {
            color: #166534;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        .info-value {
            font-weight: 800;
            color: #0f172a;
            font-size: 1rem;
        }
        .print-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: #14532d;
            color: #fff;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .print-btn:hover {
            background: #0f3d1b;
        }
        .print-btn:active {
            transform: scale(0.98);
        }

        /* Print Styles */
        @media print {
            body { background: #fff; }
            .card-container { padding: 0; max-width: 100%; box-shadow: none; }
            .bag-card { box-shadow: none; border: 2px solid #000; border-radius: 0; }
            .card-header { background: #fff; color: #000; border-bottom: 2px solid #000; padding-top: 50px; }
            .notch-container { display: none; }
            .icon-circle { border: 2px solid #000; color: #000; background: #fff; box-shadow: none; top: -22px; }
            .print-btn { display: none; }
            .info-row { border-bottom: 1px solid #000; }
            .info-label i { color: #000; }
            .info-label { color: #000; }
        }
    </style>
</head>
<body>

<div class="card-container">
    <div class="bag-card">
        <div class="card-header">
            <div class="notch-container"></div>
            <div style="display:flex; justify-content:center;">
                <div class="icon-circle">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
            </div>
            <h2 class="card-title">{{ $stage }}<br>BAG TAG</h2>
        </div>
        <div class="card-body">
            <div class="info-row">
                <div class="info-label"><i class="fa-regular fa-calendar"></i> DATE</div>
                <div class="info-value">{{ $date ?: date('Y-m-d') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-clipboard-list"></i> LOT NO.</div>
                <div class="info-value">{{ $lot }}</div>
            </div>
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-tag"></i> BAG NO.</div>
                <div class="info-value">{{ $bag }}</div>
            </div>
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-scale-unbalanced"></i> BAG WT.</div>
                <div class="info-value">{{ $wt }} kg</div>
            </div>
            
            <button class="print-btn" onclick="window.print()">
                <i class="fa-solid fa-print"></i> PRINT TAG
            </button>
        </div>
    </div>
</div>

</body>
</html>
