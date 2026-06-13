<style>
/* ═══════════════════════════════════════════════════════
   GRN SHARED STYLES — used by ownmaterial, domesticsupplier, internationalsupplier
═══════════════════════════════════════════════════════ */

/* HERO */
.kl-page { padding: 22px; min-height: calc(100vh - 80px); background: linear-gradient(180deg,#f4f8f4 0%,#eaf1ea 100%); display:flex; flex-direction:column; gap:18px; }

.grn-hero {
    background: var(--green);
    border-radius: 14px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
    position: relative;
    overflow: hidden;
}
.grn-hero-copy h2 { font-size: 1.1rem; font-weight: 800; color: #fff; line-height: 1.3; margin-bottom: 6px; }
.grn-hero-copy p  { font-size: 0.76rem; color: rgba(255,255,255,0.82); font-weight: 400; line-height: 1.55; max-width: 580px; }
.grn-hero-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.22);
    border-radius: 999px; padding: 7px 14px;
    font-size: 0.72rem; font-weight: 700; color: #fff;
    white-space: nowrap; flex-shrink: 0; position: relative; z-index: 1;
    backdrop-filter: blur(4px);
}

/* METRICS ROW */
.grn-metrics-row {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;
    margin-bottom: 16px;
}
.grn-metric-card {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 12px; padding: 13px 15px;
}
.grn-metric-label { font-size: 0.6rem; font-weight: 800; color: #7a9480; text-transform: uppercase; letter-spacing: 0.09em; margin-bottom: 4px; }
.grn-metric-value { font-size: 1.2rem; font-weight: 900; color: #0f2018; line-height: 1.1; }
.grn-metric-hint  { font-size: 0.63rem; color: #9aba91; margin-top: 3px; }

/* PANEL */
.grn-panel {
    background: #fff;
    border: 1px solid #d8ecd4;
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 16px;
}
.grn-panel-head { display: flex; align-items: center; gap: 8px; margin-bottom: 18px; }
.grn-stripe { width: 3px; height: 18px; border-radius: 4px; background: var(--green); flex-shrink: 0; }
.grn-panel-title { font-size: 0.84rem; font-weight: 800; color: #0f2018; }
.grn-panel-sub   { font-size: 0.65rem; color: #9aba91; font-weight: 500; }

/* TOOLBAR */
.grn-tbl-toolbar {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    margin-bottom: 14px;
}
.grn-tbl-search {
    display: flex; align-items: center; gap: 8px;
    background: #f6faf4; border: 1px solid #d8ecd4; border-radius: 10px;
    padding: 8px 12px; flex: 1; max-width: 320px;
}
.grn-tbl-search i { color: #9aba91; font-size: 0.78rem; }
.grn-tbl-search input {
    border: none; background: transparent; outline: none;
    font-size: 0.78rem; font-weight: 600; color: #0f2018; width: 100%;
}
.grn-add-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--green);
    color: #fff; border: none; border-radius: 10px;
    font-size: 0.78rem; font-weight: 700; padding: 9px 16px;
    cursor: pointer; transition: opacity 0.2s, transform 0.15s;
    text-decoration: none;
}
.grn-add-btn:hover { opacity: 0.88; transform: translateY(-1px); }

/* TABLE */
.grn-tbl-wrap { overflow-x: auto; border-radius: 10px; border: 1px solid #e5f0e0; }
.grn-tbl { width: 100%; border-collapse: collapse; font-size: 0.76rem; }
.grn-tbl thead th {
    font-size: 0.6rem; font-weight: 800; letter-spacing: 0.09em;
    text-transform: uppercase; color: #9aba91;
    padding: 7px 9px; text-align: left;
    border-bottom: 2px solid #e5f0e0; background: #f8faf7;
}
.grn-tbl tbody tr:nth-child(odd)  { background: #f8faf7; }
.grn-tbl tbody tr:nth-child(even) { background: #fff; }
.grn-tbl tbody tr:hover { background: #ecf5e9; }
.grn-tbl tbody td {
    padding: 8px 9px; color: #1b2d20; font-weight: 600;
    border-bottom: 1px solid #f0f5ee; vertical-align: middle;
}
.grn-tbl-empty { text-align: center; color: #9aba91; font-size: 0.76rem; padding: 28px 0; }

/* BADGES */
.lot-text {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 900;
    letter-spacing: 0.01em;
    white-space: nowrap;
}
.lot-grn  { color: #15803d; }
.lot-asp  { color: #1d4ed8; }
.lot-imp  { color: #92400e; }
.net-val  { font-weight: 800; color: var(--green); }

/* SOURCE TABS */
.grn-source-tabs {
    display: flex;
    border: 1px solid #14532d;
    border-radius: 12px;
    background: #fff;
    overflow: hidden;
    margin-bottom: 24px;
}
.grn-source-tab {
    flex: 1;
    display: flex;
    align-items: center;
    padding: 16px 20px 16px 40px;
    position: relative;
    text-decoration: none;
    color: #103919;
    background: #fff;
    transition: background 0.2s;
}
.grn-source-tab:first-child {
    padding-left: 20px;
}
.grn-source-tab:nth-child(1) { z-index: 3; }
.grn-source-tab:nth-child(2) { z-index: 2; }
.grn-source-tab:nth-child(3) { z-index: 1; }

.grn-source-tab:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 0;
    right: -24px;
    width: 24px;
    height: 100%;
    background: #fff;
    clip-path: polygon(0 0, 100% 50%, 0 100%);
    z-index: 2;
    transition: background 0.2s;
}
.grn-source-tab:not(:last-child)::before {
    content: '';
    position: absolute;
    top: 0;
    right: -25px;
    width: 25px;
    height: 100%;
    background: #14532d;
    clip-path: polygon(0 0, 100% 50%, 0 100%);
    z-index: 1;
}

.grn-source-tab.active {
    background: #0b5e2b;
    color: #fff;
}
.grn-source-tab.active:not(:last-child)::after {
    background: #0b5e2b;
}

.tab-icon-wrap {
    display: flex;
    align-items: center;
    margin-right: 16px;
}
.tab-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    background: #edf8f0;
    color: #0b5e2b;
    transition: all 0.2s;
}
.grn-source-tab.active .tab-icon {
    background: #fff;
}

.tab-divider {
    width: 1px;
    height: 40px;
    background: #d1e8d6;
    margin-right: 16px;
    transition: background 0.2s;
}
.grn-source-tab.active .tab-divider {
    background: rgba(255, 255, 255, 0.2);
}

.tab-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.tab-title {
    font-size: 0.85rem;
    font-weight: 900;
    margin-bottom: 4px;
    letter-spacing: 0.02em;
}
.tab-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.65rem;
    font-weight: 800;
    background: #dcfce7;
    color: #166534;
    align-self: flex-start;
    margin-bottom: 4px;
    transition: all 0.2s;
}
.grn-source-tab.active .tab-badge {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
}
.tab-desc {
    font-size: 0.7rem;
    font-weight: 600;
    color: #4b5563;
    transition: color 0.2s;
}
.grn-source-tab.active .tab-desc {
    color: #d1fae5;
}

.status-badge {
    display: inline-flex; align-items: center;
    padding: 2px 9px; border-radius: 999px; font-size: 0.62rem; font-weight: 800;
}
.status-pending  { background: #fef9c3; color: #92400e; }
.status-approved { background: #dcfce7; color: #15803d; }

/* TABLE ACTION BUTTONS */
.tbl-icon-btn {
    border: 0; border-radius: 8px; width: 28px; height: 28px; padding: 0;
    font-size: .9rem; display: inline-flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform 0.15s, opacity 0.2s; text-decoration: none;
}
.tbl-icon-btn:hover { transform: scale(1.08); opacity: 0.9; }

.tbl-view  { background: #e0f2fe; color: #0369a1; }
.tbl-edit  { background: #dcfce7; color: #15803d; }
.tbl-del   { background: #fee2e2; color: #b91c1c; }

/* FORM FIELDS */
.grn-fields-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 14px;
}
.grn-field-wide { grid-column: 1 / -1; }
.grn-field-2    { grid-column: span 2; }
.grn-field label {
    display: block;
    font-size: 0.67rem; font-weight: 800;
    color: #4a7c52;
    text-transform: uppercase; letter-spacing: 0.06em;
    margin-bottom: 5px;
}
.grn-field label span.req { color: #ef4444; }
.grn-field input,
.grn-field select,
.grn-field textarea {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #d8ecd4;
    border-radius: 9px;
    font-size: 0.78rem; font-weight: 600; color: #0f2018;
    background: #f8faf7;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.grn-field input:focus,
.grn-field select:focus,
.grn-field textarea:focus {
    outline: none; border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(28,122,57,0.1);
    background: #fff;
}
.grn-field textarea { resize: vertical; min-height: 60px; }
.grn-field input[readonly] { background: #f0f8ed; color: #2d6636; font-weight: 800; cursor: default; }

/* SECTION DIVIDER */
.grn-section-divider {
    font-size: 0.62rem; font-weight: 800; color: #9aba91;
    text-transform: uppercase; letter-spacing: 0.1em;
    border-bottom: 1px solid #e5f0e0;
    padding-bottom: 6px; margin: 14px 0 12px;
}

/* SHIFT DETAILS HEADER */
.shift-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 24px 0 16px;
}
.shift-header-title {
    font-size: 0.85rem;
    font-weight: 900;
    color: #103919;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0;
}
.shift-add-btn {
    background: #0f3b1a;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 16px;
    font-size: 0.8rem;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: opacity 0.2s, transform 0.15s;
}
.shift-add-btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

/* BAG LOGGER */
.bag-logger {
    margin-top: 14px;
    background: #fbfdfa;
    border: 1px solid #d8ecd4;
    border-radius: 12px;
    padding: 14px;
}
.bag-logger-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}
.bag-logger-title {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 0.78rem;
    font-weight: 900;
    color: #0f2018;
}
.bag-add-btn {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--green);
    color: #fff; border: none; border-radius: 9px;
    font-size: 0.76rem; font-weight: 800; padding: 9px 14px;
    cursor: pointer; transition: opacity 0.2s, transform 0.15s;
}
.bag-add-btn:hover { opacity: 0.9; transform: translateY(-1px); }
.bag-add-btn:disabled {
    opacity: 0.48;
    cursor: not-allowed;
    transform: none;
}
.bag-row-labels {
    display: grid;
    grid-template-columns: minmax(110px, 150px) minmax(130px, 180px) 40px;
    gap: 10px;
    width: 100%;
    color: #7a9480;
    font-size: 0.62rem;
    font-weight: 900;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 6px;
}
.bag-rows {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.bag-row {
    display: grid;
    grid-template-columns: minmax(110px, 150px) minmax(130px, 180px) 40px;
    gap: 10px;
    align-items: start;
    width: 100%;
}
.bag-row input {
    padding: 10px 12px; border: 1px solid #d8ecd4; border-radius: 9px;
    font-size: 0.8rem; font-weight: 700; color: #0f2018;
    background: #f8faf7; width: 100%;
    box-sizing: border-box;
}
.bag-row input:first-child {
    background: #eef6ff;
    border-color: #cfe0f4;
    color: #0f2018;
    text-align: center;
    font-weight: 900;
}
.bag-row input:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px rgba(28,122,57,0.1); background: #fff; }
.bag-del-btn {
    width: 36px; height: 36px; border-radius: 9px;
    background: #fff0f0; border: 1px solid #efcaca; color: #b74949;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 0.76rem; transition: all 0.18s; flex-shrink: 0;
}
.bag-del-btn:hover { background: #b74949; color: #fff; border-color: transparent; }
.bag-print-btn {
    width: 36px; height: 36px; border-radius: 9px;
    background: #ecfdf3; border: 1px solid #b7e3bf; color: var(--green);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 0.76rem; transition: all 0.18s; flex-shrink: 0;
}
.bag-print-btn:hover { background: var(--green); color: #fff; border-color: transparent; }
.bag-tag-card {
    position: relative;
    width: 270px;
    min-height: 338px;
    border: 1px solid #5db96b;
    border-radius: 8px;
    background:
        linear-gradient(90deg, rgba(255,255,255,0.13) 0 1px, transparent 1px 7px),
        linear-gradient(0deg, rgba(255,255,255,0.08) 0 1px, transparent 1px 8px),
        linear-gradient(135deg, #dff8df 0%, #afe8b8 48%, #73cf82 100%);
    color: #103919;
    padding: 24px 18px 16px;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.6), 0 8px 18px rgba(28,122,57,0.16);
    overflow: hidden;
    box-sizing: border-box;
}
.bag-tag-card::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 9px;
    width: 16px;
    height: 16px;
    border: 2px solid rgba(16,57,25,0.24);
    border-radius: 50%;
    background: rgba(255,255,255,0.78);
    transform: translateX(-50%);
    box-shadow: inset 0 1px 2px rgba(16,57,25,0.14);
}
.bag-tag-card::after {
    content: "+";
    position: absolute;
    top: 8px;
    right: 10px;
    color: rgba(16,57,25,0.55);
    font-size: 1.25rem;
    line-height: 1;
    font-weight: 700;
}
.bag-tag-top {
    display: block;
    padding-top: 12px;
    margin-bottom: 12px;
    text-align: center;
}
.bag-tag-title {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 900;
    color: #0f3b1a;
}
.bag-tag-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
}
.bag-tag-qr {
    display: grid;
    place-items: center;
    width: 82px;
    height: 82px;
    padding: 5px;
    margin: 0 auto 13px;
    border-radius: 6px;
    background: rgba(255,255,255,0.92);
    border: 1px solid rgba(16,57,25,0.2);
    box-shadow: 0 4px 10px rgba(16,57,25,0.12);
    box-sizing: border-box;
}
.bag-tag-qr img,
.bag-tag-qr canvas {
    width: 72px !important;
    height: 72px !important;
    display: block;
}
.bag-tag-qr-fallback {
    font-size: 0.48rem;
    line-height: 1.15;
    font-weight: 800;
    color: #103919;
    text-align: center;
    word-break: break-word;
}
.bag-tag-field {
    display: grid;
    grid-template-columns: 78px 10px 1fr;
    gap: 7px;
    align-items: baseline;
    min-width: 0;
}
.bag-tag-label {
    display: inline;
    font-size: 0.78rem;
    line-height: 1.2;
    font-weight: 900;
    letter-spacing: 0;
    color: rgba(16,57,25,0.82);
    text-transform: none;
}
.bag-tag-sep {
    color: rgba(16,57,25,0.72);
    font-weight: 900;
    text-align: center;
}
.bag-tag-value {
    display: block;
    font-size: 0.86rem;
    line-height: 1.2;
    font-weight: 900;
    color: #103919;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.bag-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: min(100%, 370px);
    padding: 10px 12px;
    background: #f0f8ed;
    border-radius: 9px;
    border: 1px solid #d0e8c9;
    margin-top: 10px;
    font-size: 0.8rem;
    font-weight: 800;
    color: #0f2018;
    box-sizing: border-box;
}
.bag-total-val { font-weight: 900; color: var(--green); font-size: 0.95rem; }
.bag-limit-message {
    display: none;
    width: min(100%, 370px);
    margin-top: 8px;
    padding: 9px 12px;
    border: 1px solid #bbf7d0;
    border-radius: 9px;
    background: #f0fdf4;
    color: #166534;
    font-size: 0.74rem;
    font-weight: 800;
    box-sizing: border-box;
}
.bag-limit-message.show {
    display: block;
}

/* REROTATION BOX */
.rerotation-box {
    background: #f0f8ed; border: 1px solid #c8e6c0; border-radius: 12px; padding: 16px;
}

/* SUBMIT ROW */
.grn-submit-row {
    display: flex; align-items: center; justify-content: flex-end; gap: 10px;
    margin-top: 16px; padding-top: 14px; border-top: 1px solid #e5f0e0;
}
.grn-submit-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--green);
    color: #fff; border: none; border-radius: 10px;
    font-size: 0.8rem; font-weight: 700; padding: 11px 20px;
    cursor: pointer; transition: opacity 0.2s, transform 0.15s; text-decoration: none;
}
.grn-submit-btn:hover { opacity: 0.88; transform: translateY(-1px); }
.grn-reset-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: #f6faf4; color: #27442b;
    border: 1px solid #d8ecd4; border-radius: 10px;
    font-size: 0.8rem; font-weight: 700; padding: 11px 16px;
    cursor: pointer; transition: all 0.2s;
}
.grn-reset-btn:hover { background: #fff; border-color: var(--green); }
.grn-back-btn {
    display: inline-flex; align-items: center; gap: 7px;
    background: #f6faf4; color: #27442b;
    border: 1px solid #d8ecd4; border-radius: 10px;
    font-size: 0.8rem; font-weight: 700; padding: 11px 16px;
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.grn-back-btn:hover { background: #fff; border-color: var(--green); }

/* ALERT */
.grn-alert {
    border-radius: 10px; padding: 10px 16px; font-size: 0.76rem; font-weight: 700; margin-bottom: 14px;
}
.grn-alert-success { background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; }
.grn-alert-error   { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }

/* FOOTER */
.grn-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 0; border-top: 1px solid #e5f0e0; margin-top: 8px;
    font-size: 0.65rem; color: #9aba91; font-weight: 600;
}
.grn-footer-left { display: flex; align-items: center; gap: 6px; }
.grn-footer-left span { color: var(--green); font-weight: 800; }

/* VIEW CARD */
.grn-view-card {
    background: #fff; border: 1px solid #d8ecd4; border-radius: 14px; padding: 22px;
}
.grn-view-row {
    display: flex; justify-content: space-between; align-items: flex-start;
    padding: 10px 0; border-bottom: 1px solid #f0f5ee; font-size: 0.78rem;
}
.grn-view-row:last-child { border-bottom: none; }
.grn-view-label { color: #7a9480; font-weight: 700; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em; }
.grn-view-value { font-weight: 800; color: #0f2018; text-align: right; }

/* NEW VIEW GRID & DETAIL STYLES */
.view-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    margin-top: 8px;
}
.view-section {
    background: #fbfdfa;
    border: 1px solid #e5f0e0;
    border-radius: 12px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.view-section-title {
    font-size: 0.74rem;
    font-weight: 800;
    color: var(--green);
    text-transform: uppercase;
    letter-spacing: 0.07em;
    border-bottom: 1px solid #e5f0e0;
    padding-bottom: 8px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.view-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    border-bottom: 1px dashed #f0f6ef;
    font-size: 0.76rem;
}
.view-row:last-of-type {
    border-bottom: none;
}
.view-label {
    color: #637d69;
    font-weight: 600;
}
.view-value {
    color: #0f2018;
    font-weight: 700;
    text-align: right;
}
.qr-box {
    display: inline-flex;
    padding: 12px;
    background: #fff;
    border: 1px solid #d8ecd4;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    justify-content: center;
    align-items: center;
    margin: 8px auto;
}
.qr-box svg {
    width: 130px;
    height: 130px;
    display: block;
}
.view-wide {
    grid-column: 1 / -1;
}
.view-bags-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 8px;
    margin-top: 4px;
}
.view-bag-chip {
    background: #f0f8ed;
    border: 1px solid #d0e8c9;
    color: #27442b;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 6px;
    text-align: center;
}

@media (max-width: 768px) {
    .grn-fields-grid {
        grid-template-columns: 1fr;
    }
    .grn-field-2 {
        grid-column: span 1;
    }
    .grn-metrics-row {
        grid-template-columns: 1fr;
    }
    .grn-hero {
        flex-direction: column;
        align-items: flex-start;
    }
    .bag-logger-head {
        align-items: stretch;
        flex-direction: column;
    }
    .bag-add-btn {
        justify-content: center;
        width: 100%;
    }
    .bag-row-labels {
        grid-template-columns: minmax(90px, 1fr) minmax(120px, 1.4fr) 36px;
        width: 100%;
    }
    .bag-row {
        grid-template-columns: minmax(90px, 1fr) minmax(120px, 1.4fr) 36px;
        width: 100%;
    }
    .bag-tag-card {
        grid-column: 1 / -1;
        grid-row: 2;
        justify-self: center;
        width: min(270px, 100%);
    }
    .bag-print-btn {
        grid-column: 3;
        grid-row: 1;
    }
    .bag-del-btn {
        grid-column: 3;
        grid-row: 1;
    }
    .bag-total-row {
        width: 100%;
    }
    .grn-submit-row {
        align-items: stretch;
        flex-direction: column;
    }
    .grn-submit-row > * {
        justify-content: center;
        width: 100%;
    }
    .grn-source-tabs {
        flex-direction: column;
        gap: 6px;
    }
}
</style>

