<style>
.bag-details-cell {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
    min-width: 180px;
}
.bag-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #f0faf0;
    border: 1px solid #c8e6c8;
    border-radius: 6px;
    padding: 4px 7px;
    color: #103919;
    font-size: 0.72rem;
    font-weight: 800;
    white-space: nowrap;
}
.bag-qr-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border: 1px solid #b7dbf7;
    border-radius: 6px;
    background: #e0f2fe;
    color: #0369a1;
    cursor: pointer;
    transition: background 0.18s, color 0.18s, transform 0.15s;
}
.bag-qr-btn:hover {
    background: #0369a1;
    color: #fff;
    transform: translateY(-1px);
}
.empty-bag-cell {
    color: #8aa58f;
    font-weight: 800;
}
.bag-modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: rgba(12, 30, 18, 0.52);
}
.bag-modal-overlay.open { display: flex; }
.bag-modal-box {
    width: min(330px, 100%);
    padding: 18px;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 18px 48px rgba(0,0,0,0.24);
    position: relative;
}
.bag-modal-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}
.bag-modal-action {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    border-radius: 8px;
    border: 1px solid #d8ecd4;
    font-size: 0.78rem;
    font-weight: 800;
    cursor: pointer;
}
.bag-modal-print {
    background: var(--green);
    border-color: var(--green);
    color: #fff;
}
.bag-modal-close {
    background: #f6faf4;
    color: #27442b;
}
.bag-tag-preview {
    position: relative;
    width: 300px;
    max-width: 100%;
    min-height: 360px;
    margin: 0 auto;
    padding: 44px 20px 22px;
    box-sizing: border-box;
    border: 1px solid #5db96b;
    border-radius: 8px;
    background:
        linear-gradient(90deg, rgba(255,255,255,0.13) 0 1px, transparent 1px 7px),
        linear-gradient(0deg, rgba(255,255,255,0.08) 0 1px, transparent 1px 8px),
        linear-gradient(135deg, #dff8df 0%, #afe8b8 48%, #73cf82 100%);
    color: #103919;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.6), 0 8px 18px rgba(28,122,57,0.16);
}

.bag-tag-title {
    margin-bottom: 16px;
    text-align: center;
    font-size: 0.92rem;
    font-weight: 900;
}
.bag-tag-qr-holder {
    display: grid;
    place-items: center;
    width: 220px;
    height: 220px;
    margin: 0 auto 18px;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid rgba(16,57,25,0.2);
    background: rgba(255,255,255,0.94);
    box-sizing: border-box;
}
.bag-tag-qr-holder img,
.bag-tag-qr-holder canvas {
    width: 200px !important;
    height: 200px !important;
    display: block;
}
.bag-tag-row {
    display: grid;
    grid-template-columns: 92px 12px 1fr;
    gap: 6px;
    align-items: baseline;
    margin-top: 13px;
}
.bag-tag-label,
.bag-tag-sep,
.bag-tag-value {
    font-weight: 900;
    color: #103919;
}
.bag-tag-label {
    color: rgba(16,57,25,0.74);
    font-size: 0.88rem;
}
.bag-tag-value {
    min-width: 0;
    overflow-wrap: anywhere;
    font-size: 0.94rem;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<div id="bag-tag-modal" class="bag-modal-overlay" aria-hidden="true">
    <div class="bag-modal-box" role="dialog" aria-modal="true" aria-label="Bag QR tag">
        <button type="button" class="bag-modal-close" onclick="closeBagTagModal()" aria-label="Close modal">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="bag-tag-print-area" class="bag-tag-preview">
            <div id="bag-tag-title" class="bag-tag-title">Granulation Bag Tag</div>
            <div id="bag-tag-qr" class="bag-tag-qr-holder"></div>
            <div id="bag-tag-qr" class="bag-tag-qr-holder"></div>
        </div>
        <div class="bag-modal-actions">
            <button type="button" class="bag-modal-action bag-modal-print" onclick="printBagTag()">
                <i class="fa-solid fa-print"></i> Print
            </button>
        </div>
    </div>
</div>

<script>
let currentBagTag = {};

function showBagTag(tag) {
    currentBagTag = tag;
    document.getElementById('bag-tag-title').textContent = tag.title || 'Granulation Bag Tag';
    document.getElementById('tag-date').textContent = tag.date;
    document.getElementById('tag-lot').textContent = tag.lotNo;
    document.getElementById('tag-bag').textContent = tag.bagNo;
    document.getElementById('tag-weight').textContent = `${tag.bagWt} kg`;

    const qrText = `LOT: ${tag.lotNo}\nBAG: ${tag.bagNo}\nWT: ${tag.bagWt}kg\nDATE: ${tag.date}`;
    
    const qr = document.getElementById('bag-tag-qr');
    qr.innerHTML = '';

    if (window.QRCode) {
        new QRCode(qr, {
            text: qrText,
            width: 200,
            height: 200,
            colorDark: '#103919',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        qr.textContent = qrText;
    }

    const modal = document.getElementById('bag-tag-modal');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
}

function closeBagTagModal() {
    const modal = document.getElementById('bag-tag-modal');
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
}

document.getElementById('bag-tag-modal').addEventListener('click', function (event) {
    if (event.target === this) {
        closeBagTagModal();
    }
});

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value || '';
    return div.innerHTML;
}

function getQrSource() {
    const qr = document.getElementById('bag-tag-qr');
    const img = qr.querySelector('img');
    const canvas = qr.querySelector('canvas');

    if (img) {
        return img.src;
    }

    if (canvas) {
        return canvas.toDataURL('image/png');
    }

    return '';
}

function printBagTag() {
    const tag = currentBagTag;
    const qrSrc = getQrSource();
    const title = escapeHtml(tag.title || 'Granulation Bag Tag');
    const printWindow = window.open('', '_blank', 'width=420,height=560');

    printWindow.document.write(`<!doctype html>
<html>
<head>
    <title>${title}</title>
    <style>
        @page { size: 80mm 100mm; margin: 6mm; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: start center;
            font-family: Arial, sans-serif;
            background: #fff;
        }
        .bag-tag-preview {
            position: relative;
            width: 300px;
            min-height: 360px;
            padding: 44px 20px 22px;
            box-sizing: border-box;
            border: 1px solid #5db96b;
            border-radius: 8px;
            background:
                linear-gradient(90deg, rgba(255,255,255,0.13) 0 1px, transparent 1px 7px),
                linear-gradient(0deg, rgba(255,255,255,0.08) 0 1px, transparent 1px 8px),
                linear-gradient(135deg, #dff8df 0%, #afe8b8 48%, #73cf82 100%);
            color: #103919;
        }

        .bag-tag-title {
            margin-bottom: 16px;
            text-align: center;
            font-size: 0.92rem;
            font-weight: 900;
        }
        .bag-tag-qr-holder {
            display: grid;
            place-items: center;
            width: 220px;
            height: 220px;
            margin: 0 auto 18px;
            padding: 10px;
            border-radius: 12px;
            border: 1px solid rgba(16,57,25,0.2);
            background: rgba(255,255,255,0.94);
            box-sizing: border-box;
        }
        .bag-tag-qr-holder img {
            width: 200px;
            height: 200px;
            display: block;
        }
        .bag-tag-row {
            display: grid;
            grid-template-columns: 92px 12px 1fr;
            gap: 6px;
            align-items: baseline;
            margin-top: 13px;
        }
        .bag-tag-label,
        .bag-tag-sep,
        .bag-tag-value {
            font-weight: 900;
            color: #103919;
        }
        .bag-tag-label {
            color: rgba(16,57,25,0.74);
            font-size: 0.88rem;
        }
        .bag-tag-value {
            overflow-wrap: anywhere;
            font-size: 0.94rem;
        }
    </style>
</head>
<body>
    <div class="bag-tag-preview">
        <div class="bag-tag-title">${title}</div>
        <div class="bag-tag-qr-holder">${qrSrc ? `<img src="${qrSrc}" alt="QR Code">` : ''}</div>
        <div class="bag-tag-qr-holder">${qrSrc ? `<img src="${qrSrc}" alt="QR Code">` : ''}</div>
    </div>
</body>
</html>`);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(function () {
        printWindow.print();
    }, 250);
}
</script>

