@extends('layout.app')

@section('title', 'International Supplier — IMP Lots Registry | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')

@section('content')
@include('grn._shared_styles')

<style>
    /* Base Page Reset / Background */
    body {
        background: #f8fafc;
    }

    /* 1. Hero Section */
    .hero-card {
        background: #fff;
        border: 1px solid #e0ede2;
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .hero-content {
        display: flex;
        align-items: center;
    }

    .hero-icon-box {
        width: 46px;
        height: 46px;
        background: #0b5e2b;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 16px;
    }

    .hero-icon-box i {
        font-size: 1.2rem;
        color: #fff;
    }

    .hero-divider {
        width: 1px;
        height: 38px;
        background: #c1dec7;
        margin-right: 16px;
    }

    .hero-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .hero-text h2 {
        margin: 0 0 2px 0;
        font-size: 1rem;
        font-weight: 900;
        color: #0b5e2b;
        letter-spacing: 0.01em;
    }

    .hero-text p {
        margin: 0;
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 500;
    }

    .hero-btn {
        background: #0b5e2b;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        border: none;
    }

    .hero-btn:hover {
        background: #084a22;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(11, 94, 43, 0.2);
    }

    /* 2. Filters Row */
    .filters-container {
        background: #fff;
        border-radius: 10px;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
    }

    .filters-left {
        display: flex;
        gap: 24px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-group label {
        font-size: 0.7rem;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }

    .filter-input-wrap {
        position: relative;
    }

    .filter-input-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #103919;
        font-size: 0.85rem;
        pointer-events: none;
    }

    .filter-input-wrap select,
    .filter-input-wrap input {
        width: 200px;
        padding: 6px 10px 6px 30px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #334155;
        background: #fff;
        appearance: none;
        outline: none;
        cursor: pointer;
    }

    .filter-input-wrap select {
        background: url('data:image/svg+xml;utf8,<svg fill="%2364748b" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/><path d="M0 0h24v24H0z" fill="none"/></svg>') no-repeat right 6px center;
    }

    .search-input {
        width: 240px !important;
        color: #94a3b8;
        font-weight: 500 !important;
        cursor: text !important;
    }

    .search-wrap i {
        color: #94a3b8;
    }

    /* 3. Metrics Cards */
    .metrics-grid {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
    }

    .metric-card {
        flex: 1;
        background: #fff;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
    }

    .metric-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f0fdf4;
        color: #103919;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .metric-info label {
        font-size: 0.55rem;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .metric-info h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 900;
        color: #0f172a;
    }

    .metric-info h3.green-text {
        color: #103919;
    }

    /* 4. Table Header & Buttons */
    .table-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .table-title {
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .table-title i {
        font-size: 1.4rem;
        color: #103919;
        margin-top: 2px;
    }

    .table-title h3 {
        margin: 0 0 2px 0;
        font-size: 0.95rem;
        font-weight: 900;
        color: #0f172a;
    }

    .table-title p {
        margin: 0;
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
    }

    .table-actions {
        display: flex;
        gap: 8px;
    }

    .btn-outline {
        background: #fff;
        border: 1px solid #103919;
        color: #103919;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-solid {
        background: #103919;
        border: 1px solid #103919;
        color: #fff;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
    }

    /* 5. Data Table */
    .data-table-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .styled-table {
        width: 100%;
        border-collapse: collapse;
    }

    .styled-table thead {
        background: #103919;
    }

    .styled-table th {
        padding: 10px 14px;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        text-align: left;
        border: none;
    }

    .styled-table th.th-center {
        text-align: center;
    }

    .styled-table tbody tr {
        border-bottom: 1px solid #e2e8f0;
    }

    .styled-table tbody tr:nth-child(even) {
        background-color: #f8fafc;
    }

    .styled-table tbody tr:last-child {
        border-bottom: none;
    }

    .styled-table td {
        padding: 8px 14px !important;
        font-size: 0.75rem;
        color: #475569;
        vertical-align: middle;
    }

    /* Specific Column Styles */
    .shift-avatar {
        padding: 4px 8px;
        white-space: nowrap;
        border-radius: 6px;
        background: #dcfce7;
        color: #103919;
        font-weight: 900;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .fw-bold {
        font-weight: 700;
        color: #0f172a;
    }

    .td-center {
        text-align: center;
    }

    /* Status Badges */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .status-yesterday {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #dcfce7;
    }

    .status-current {
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .status-next {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #ffedd5;
    }

    .status-pill i {
        font-size: 0.6rem;
    }

    /* Table Action Buttons */
    .icon-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        border: none;
        font-size: 0.75rem;
    }

    .icon-btn.tag-btn {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        color: #166534;
    }

    .icon-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Modal Tag Redesign */
    .bag-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .bag-modal-overlay.open {
        display: flex;
    }

    .bag-modal-box {
        background: transparent;
        width: 280px;
        position: relative;
        animation: modalIn 0.3s ease;
    }

    @keyframes modalIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-tag-card {
        background: #fff;
        border: 8px solid #0b5e2b;
        border-radius: 20px;
        padding: 16px 14px 14px;
        text-align: center;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        margin-bottom: 0;
    }

    .modal-tag-inner-border {
        position: absolute;
        top: 4px;
        left: 4px;
        right: 4px;
        bottom: 4px;
        border: 1px dashed #a3cdae;
        border-radius: 12px;
        pointer-events: none;
    }

    .modal-tag-cutout {
        position: absolute;
        top: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 36px;
        height: 20px;
        background: #fff;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        border: 8px solid #0b5e2b;
        border-top: none;
        z-index: 2;
    }

    .modal-tag-hole {
        position: absolute;
        top: 2px;
        left: 50%;
        transform: translateX(-50%);
        width: 10px;
        height: 10px;
        background: #fff;
        border-radius: 50%;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .modal-tag-card i.fa-seedling {
        color: #103919;
        font-size: 1rem;
        margin-top: 6px;
        display: block;
    }

    .modal-tag-card h4 {
        margin: 4px 0 0;
        font-weight: 900;
        color: #103919;
        font-size: 0.95rem;
        line-height: 1.1;
    }

    .modal-tag-divider {
        color: #103919;
        font-size: 0.5rem;
        margin: 6px 0 8px;
        letter-spacing: 1px;
    }

    .modal-qr-container {
        background: #fff;
        padding: 6px;
        border: 1px solid #c8e6c8;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 12px;
    }

    .modal-details {
        text-align: left;
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .modal-details-row {
        display: flex;
        align-items: center;
        border-bottom: 1px dashed #dcfce7;
        padding-bottom: 4px;
        font-size: 0.75rem;
        color: #103919;
    }

    .modal-details-row:last-child {
        border-bottom: none;
    }

    .modal-details-row i {
        width: 20px;
        color: #103919;
        opacity: 0.8;
    }

    .modal-details-row .label {
        flex: 1;
        font-weight: 800;
    }

    .modal-details-row .val {
        font-weight: 900;
    }

    .print-tag-btn {
        width: 100%;
        padding: 10px;
        background: #0b5e2b;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: 900;
        font-size: 0.8rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background 0.2s;
        position: relative;
        z-index: 3;
    }

    .print-tag-btn:hover {
        background: #0a2611;
    }

    .modal-close-btn {
        position: absolute;
        top: -15px;
        right: -40px;
        background: #fff;
        color: #103919;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* Status Widget */
    .status-widget {
        display: inline-flex;
        border-radius: 6px;
        overflow: hidden;
        font-size: 0.7rem;
        font-weight: 800;
        line-height: 1;
        align-items: stretch;
        border: 1px solid transparent;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-widget-label {
        background: #f8fafc;
        color: #64748b;
        padding: 8px 10px;
        border-right: 1px solid transparent;
        display: flex;
        align-items: center;
    }

    .status-widget-value {
        position: relative;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 95px;
        justify-content: space-between;
    }

    .status-widget-pending {
        border-color: #fde68a;
    }

    .status-widget-pending .status-widget-label {
        border-right-color: #fde68a;
    }

    .status-widget-pending .status-widget-value {
        background: #fffbeb;
        color: #f59e0b;
    }

    .status-widget-approved {
        border-color: #bbf7d0;
    }

    .status-widget-approved .status-widget-label {
        border-right-color: #bbf7d0;
    }

    .status-widget-approved .status-widget-value {
        background: #f0fdf4;
        color: #10b981;
    }

    .status-widget-rejected {
        border-color: #fecaca;
    }

    .status-widget-rejected .status-widget-label {
        border-right-color: #fecaca;
    }

    .status-widget-rejected .status-widget-value {
        background: #fef2f2;
        color: #ef4444;
    }

    .status-widget-select {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
    }

    /* DT Adjustments */
    .dataTables_wrapper .dataTables_paginate {
        float: none;
        text-align: right;
    }

    .dataTables_wrapper .bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        background: #fff;
        border-top: 1px solid #f1f5f9;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 0;
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        clear: none;
    }

    .dataTables_wrapper .dataTables_info:before {
        content: "\f022";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        margin-right: 8px;
    }

    .paginate_button {
        padding: 6px 12px !important;
        margin: 0 2px;
        border-radius: 6px !important;
        border: 1px solid #e2e8f0 !important;
        background: #f8fafc !important;
        color: #64748b !important;
        font-weight: 700;
    }

    .paginate_button.current {
        background: #103919 !important;
        color: #fff !important;
        border-color: #103919 !important;
    }

    .paginate_button:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }
</style>

<div class="kl-page">
    {{-- SOURCE TABS --}}
    <div class="grn-source-tabs">
        <a href="{{ route('grn.own.index') }}" class="grn-source-tab {{ request()->routeIs('grn.own.index') ? 'active' : '' }}">
            <div class="tab-icon-wrap">
                <div class="tab-icon"><i class="fa-solid fa-leaf"></i></div>
            </div>
            <div class="tab-divider"></div>
            <div class="tab-content">
                <div class="tab-title">OWN RAW MATERIAL</div>
                <div><span class="tab-badge">GRN-XXX</span></div>
                <div class="tab-desc">Austro self-sourced coconut shell</div>
            </div>
        </a>
        <a href="{{ route('grn.domestic.index') }}" class="grn-source-tab {{ request()->routeIs('grn.domestic.index') ? 'active' : '' }}">
            <div class="tab-icon-wrap">
                <div class="tab-icon"><i class="fa-solid fa-truck"></i></div>
            </div>
            <div class="tab-divider"></div>
            <div class="tab-content">
                <div class="tab-title">DOMESTIC SUPPLIER</div>
                <div><span class="tab-badge">ASP-XXX</span></div>
                <div class="tab-desc">Domestic vendor purchase lots</div>
            </div>
        </a>
        <a href="{{ route('grn.international.index') }}" class="grn-source-tab {{ request()->routeIs('grn.international.index') ? 'active' : '' }}">
            <div class="tab-icon-wrap">
                <div class="tab-icon"><i class="fa-solid fa-globe"></i></div>
            </div>
            <div class="tab-divider"></div>
            <div class="tab-content">
                <div class="tab-title">INTERNATIONAL IMPORT</div>
                <div><span class="tab-badge">IMP-XXX</span></div>
                <div class="tab-desc">Imported coconut shell (pre-certified)</div>
            </div>
        </a>
    </div>

    <!-- 1. Hero Section -->
    <div class="hero-card">
        <div class="hero-content">
            <div class="hero-icon-box">
                <i class="fa-solid fa-globe"></i>
            </div>
            <div class="hero-divider"></div>
            <div class="hero-text">
                <h2>International Supplier — IMP Lots Registry</h2>
                <p>Pre-certified import lots. Waste = 0. View all logged bags and their respective shifts.</p>
            </div>
        </div>
        <a href="{{ route('grn.international.create') }}" class="hero-btn">
            <i class="fa-solid fa-plus"></i> Add Import Lot
        </a>
    </div>

    @if(auth()->user() && auth()->user()->hasRole('Incharge'))
    @php
        $pendingAuthLots = \App\Models\InternationalSupplier::where('status', 'pending')
                            ->where('auth_status', '!=', 'Authorized')
                            ->orderBy('id', 'desc')->get();
    @endphp
    @if($pendingAuthLots->count() > 0)
    <div style="background:#fff; border:1px solid #fecaca; border-radius:10px; padding:16px; margin-bottom:24px; box-shadow:0 4px 15px rgba(239,68,68,0.1);">
        <h3 style="margin:0 0 12px 0; font-size:1rem; color:#b91c1c;"><i class="fa-solid fa-triangle-exclamation"></i> Pending Authorization Lots (International)</h3>
        <table class="table table-sm" style="font-size:0.8rem; margin:0;">
            <thead style="background:#fef2f2; color:#991b1b;">
                <tr>
                    <th>Lot No</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Total Bags</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingAuthLots as $pLot)
                <tr>
                    <td style="font-weight:700;">{{ $pLot->lot_no }}</td>
                    <td>{{ \Carbon\Carbon::parse($pLot->date)->format('d-M-Y') }}</td>
                    <td>{{ $pLot->supplier_name }}</td>
                    <td>{{ $pLot->total_bags }}</td>
                    <td><span class="badge {{ $pLot->auth_status == 'Ready For Authorization' ? 'bg-success' : 'bg-warning text-dark' }}" style="padding: 6px 10px;">{{ $pLot->auth_status ?? 'Draft' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('grn.international.show', $pLot->id) }}" class="btn btn-sm btn-outline-danger" style="font-weight:700;">Review & Authorize</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    @endif

    <!-- 2. Filters Row -->
    <form method="GET" class="filters-container">
        <div class="filters-left">
            <div class="filter-group">
                <label>Select Lot No</label>
                <div class="filter-input-wrap">
                    <i class="fa-solid fa-box-archive"></i>
                    <select name="lot_id" onchange="this.form.submit()">
                        @foreach($lotsList as $l)
                        <option value="{{ $l->id }}" {{ ($lot && $lot->id == $l->id) ? 'selected' : '' }}>{{ $l->lot_no }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="filter-group">
                <label>Select Shift</label>
                <div class="filter-input-wrap">
                    <i class="fa-solid fa-box-archive"></i>
                    <select id="shiftFilter">
                        <option value="">All Shifts</option>
                        <option value="Yesterday">C</option>
                        <option value="Current">A</option>
                        <option value="Next">B</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="filter-group">
            <div class="filter-input-wrap search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="dtSearch" class="search-input" placeholder="Search bag no, weight...">
            </div>
        </div>
    </form>

    @if($lot)
    @php
    $canApprove = false;
    $user = auth()->user();
    if ($user && ($user->hasRole('Super Admin / MD') || $user->hasRole('Super Admin') || $user->hasRole('HOD'))) {
    $canApprove = true;
    }

    $activeRole = strtolower(session('active_role') ?? '');
    if (in_array($activeRole, ['super admin / md', 'super admin', 'hod'])) {
    $canApprove = true;
    }
    @endphp
    <!-- 3. Metrics Cards -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon"><i class="fa-regular fa-clipboard"></i></div>
            <div class="metric-info">
                <label>Lot No</label>
                <h3 class="green-text">{{ $lot->lot_no }}</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon"><i class="fa-solid fa-ship"></i></div>
            <div class="metric-info">
                <label>Supplier</label>
                <h3 class="green-text">{{ $lot->supplier_name }}</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon"><i class="fa-solid fa-bag-shopping"></i></div>
            <div class="metric-info">
                <label>Total Bags</label>
                <h3>{{ $lot->total_bags }}</h3>
            </div>
        </div>
        <div class="metric-card">
            <div class="metric-icon"><i class="fa-solid fa-scale-balanced"></i></div>
            <div class="metric-info">
                <label>Total Weight</label>
                <h3>{{ number_format($lot->bag_total_kg, 1) }} kg</h3>
            </div>
        </div>
    </div>

    <!-- HOD Approval Section -->
    @php
    $activeRole = strtolower(session('active_role') ?? '');
    $isHodOrAdmin = in_array($activeRole, ['super admin / md', 'super admin', 'hod']);
    @endphp
    @if($isHodOrAdmin)
    <div style="background: #fdfdfd; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 20px;">
            <div style="background: #14532d; color: #fff; border-radius: 8px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.1rem; font-weight: 900; color: #14532d; letter-spacing: 0.02em;">HOD APPROVAL</h4>
                <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: #64748b; font-weight: 500;">Please review all reports, verification summary and bag details before approving or rejecting this lot.</p>
            </div>
        </div>

        <!-- 3 Columns -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            
            <!-- Col 1: VERIFICATION OVERVIEW -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 16px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-regular fa-circle-check" style="color: #166534; margin-right: 4px;"></i> Verification Overview</p>
                <div style="font-size: 0.8rem; font-weight: 600; color: #475569; display: flex; flex-direction: column; gap: 14px;">
                    @php
                        $stats = $lot->getBagVerificationStats();
                        $verified = $stats['verified'];
                        $total = $stats['total'];
                        $percent = $total > 0 ? ($verified / $total) * 100 : 0;
                    @endphp
                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                            <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-circle-check" style="color: #166534;"></i> Verification Progress</span>
                            <span style="color: #166534; font-weight: 800;">{{ $verified }} / {{ $total }} Verified</span>
                        </div>
                        <div style="height: 3px; background: #e2e8f0; border-radius: 2px; overflow: hidden;">
                            <div style="height: 100%; background: #166534; width: {{ $percent }}%;"></div>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-user" style="color: #166534;"></i> Verified By</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $lot->supervisor ?? 'N/A' }} (Incharge)</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-calendar" style="color: #166534;"></i> Verified Date</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $verified > 0 ? date('d.m.Y h:i A') : '-' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-flask" style="color: #166534;"></i> Lab Report Status</span>
                        <span style="background: #ecfdf5; color: #059669; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; border: 1px solid #a7f3d0; font-weight: 700;">{{ $lot->labReportAvailable() ? 'Available' : 'Pending' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="display: flex; align-items: center; gap: 8px;"><i class="fa-regular fa-file-lines" style="color: #166534;"></i> Raw Material Report</span>
                        <span style="background: #ecfdf5; color: #059669; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; border: 1px solid #a7f3d0; font-weight: 700;">Available</span>
                    </div>
                </div>
            </div>

            <!-- Col 2: LOT SUMMARY -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 16px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-solid fa-box" style="color: #166534; margin-right: 4px;"></i> Lot Summary</p>
                <div style="font-size: 0.8rem; font-weight: 600; color: #475569; display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Total Bags</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ count($lot->bag_weights ?? []) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Total Weight</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ number_format(array_sum(array_column($lot->bag_weights ?? [], 'weight')), 1) }} kg</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Average Bag Weight</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ count($lot->bag_weights ?? []) > 0 ? number_format(array_sum(array_column($lot->bag_weights ?? [], 'weight')) / count($lot->bag_weights ?? []), 2) : 0 }} kg</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                        <span>Shift</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $lot->shift ?? 'A' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Lot Date</span>
                        <span style="color: #0f172a; font-weight: 700;">{{ $lot->date ? \Carbon\Carbon::parse($lot->date)->format('d.m.Y') : date('d.m.Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Col 3: HOD ACTION -->
            <div style="background: #fff; border: 1px solid #eef2f0; border-radius: 8px; padding: 16px;">
                <p style="margin: 0 0 4px 0; font-size: 0.7rem; font-weight: 800; color: #14532d; text-transform: uppercase; letter-spacing: 0.05em;"><i class="fa-solid fa-gavel" style="color: #166534; margin-right: 4px;"></i> HOD Action</p>
                <p style="margin: 0 0 16px 0; font-size: 0.75rem; color: #64748b;">Select your decision for this lot.</p>
                
                @if($lot->status == 'approved' || $lot->status == 'rejected')
                    <div style="padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.8rem; color: #475569; font-weight: 600;">
                        Lot already {{ $lot->status }}.
                    </div>
                @elseif($lot->allBagsVerified() && $lot->labReportAvailable())
                    <form action="{{ route('grn.international.update-status', $lot->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label style="font-size: 0.75rem; color: #475569; font-weight: 600; display: block; margin-bottom: 6px;">Remarks (optional)</label>
                        <textarea name="hod_remarks" rows="2" style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px; font-size: 0.8rem; margin-bottom: 12px; color: #334155; font-family: inherit;" placeholder="Enter your remarks here..."></textarea>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="status" value="approved" style="flex: 1; background: #0f3d1b; color: #fff; border: none; padding: 10px; border-radius: 6px; font-weight: 800; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"><i class="fa-solid fa-check"></i> Approve Lot</button>
                            <button type="submit" name="status" value="rejected" style="flex: 1; background: #fff; color: #ef4444; border: 1px solid #fca5a5; padding: 10px; border-radius: 6px; font-weight: 800; font-size: 0.8rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"><i class="fa-solid fa-xmark"></i> Reject Lot</button>
                        </div>
                    </form>
                @else
                    <div style="padding: 12px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; font-size: 0.8rem; color: #d97706; font-weight: 600;">
                        <i class="fa-solid fa-circle-info"></i> Cannot approve until all bags are verified and lab report is available.
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Status Bar -->
        @if($lot->status == 'approved')
        <div style="background: #f0fdf4; padding: 12px 20px; border-radius: 6px; border: 1px solid #bbf7d0; font-size: 0.8rem; color: #166534; font-weight: 700; display: flex; justify-content: space-between;">
            <div><i class="fa-solid fa-check-circle"></i> Approved by {{ $lot->hod_approved_by }} on {{ $lot->hod_approved_at ? \Carbon\Carbon::parse($lot->hod_approved_at)->format('d.M.Y h:i A') : '' }}</div>
            <div>Remarks: {{ $lot->hod_remarks ?? 'None' }}</div>
        </div>
        @elseif($lot->status == 'rejected')
        <div style="background: #fef2f2; padding: 12px 20px; border-radius: 6px; border: 1px solid #fecaca; font-size: 0.8rem; color: #991b1b; font-weight: 700; display: flex; justify-content: space-between;">
            <div><i class="fa-solid fa-xmark-circle"></i> Rejected by {{ $lot->hod_approved_by }} on {{ $lot->hod_approved_at ? \Carbon\Carbon::parse($lot->hod_approved_at)->format('d.M.Y h:i A') : '' }}</div>
            <div>Remarks: {{ $lot->hod_remarks ?? 'None' }}</div>
        </div>
        @else
        <div style="background: #f0fdf4; padding: 12px 16px; border: 1px solid #bbf7d0; border-radius: 6px; font-size: 0.8rem; color: #166534; font-weight: 600;">
            <i class="fa-solid fa-circle-info" style="margin-right: 6px;"></i> After approval, this lot will be marked as "Approved" and will be available for further process.
        </div>
        @endif
    </div>
    @else
        @if($lot->status == 'approved')
            <div style="background: #f0fdf4; padding: 12px 20px; border-radius: 8px; border: 1px solid #bbf7d0; font-size: 0.9rem; color: #166534; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center;">
                <i class="fa-solid fa-check-circle" style="margin-right: 8px; font-size: 1.1rem;"></i> Lot {{ $lot->lot_no }} is approved by HOD ({{ $lot->hod_approved_by ?? 'Name Not Set' }})
            </div>
        @elseif($lot->status == 'rejected')
            <div style="background: #fef2f2; padding: 12px 20px; border-radius: 8px; border: 1px solid #fecaca; font-size: 0.9rem; color: #991b1b; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center;">
                <i class="fa-solid fa-xmark-circle" style="margin-right: 8px; font-size: 1.1rem;"></i> Lot {{ $lot->lot_no }} is rejected by HOD ({{ $lot->hod_approved_by ?? 'Name Not Set' }})
            </div>
        @endif
    @endif

    <!-- 4. Table Header & Buttons -->
    <div class="table-section-header">
        <div class="table-title">
            <i class="fa-solid fa-boxes-stacked"></i>
            <div>
                <h3>Granulation Bag Details</h3>
                <p>Detailed list of all logged bags for this lot.</p>
            </div>
        </div>
        <div class="table-actions">
            @if($canApprove)
            <div class="status-widget status-widget-{{ $lot->status ?? 'pending' }}" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <div class="status-widget-label">STATUS</div>
                <div class="status-widget-value">
                    {{ strtoupper($lot->status ?? 'PENDING') }}
                    <i class="fa-solid fa-chevron-down" style="font-size: 0.65rem;"></i>
                    <form action="{{ route('grn.international.update-status', $lot->id) }}" method="POST" style="margin:0;">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="status-widget-select">
                            <option value="pending" {{ ($lot->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ ($lot->status ?? 'pending') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ ($lot->status ?? 'pending') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </form>
                </div>
            </div>
            @endif
            <a href="{{ route('grn.international.show', $lot->id) }}" class="btn-outline">
                <i class="fa-regular fa-file-lines"></i> View Report
            </a>
            <a href="{{ route('qc.raw-material-test.report', ['lot_no' => $lot->lot_no]) }}" class="btn-outline" style="border-color: #10b981; color: #10b981;">
                <i class="fa-solid fa-flask-vial"></i> View Lab Report
            </a>
            <a href="{{ route('grn.international.edit', $lot->id) }}" class="btn-solid">
                <i class="fa-solid fa-pen"></i> Edit Lot
            </a>
        </div>
    </div>

    <!-- 5. Data Table -->
    <div class="data-table-container">
        <table class="styled-table" id="bagsTable">
            <thead>
                <tr>
                    <th style="width:10%;">#</th>
                    <th style="width:15%;">Shift</th>
                    <th style="width:15%;">Bag No</th>
                    <th style="width:15%;">Weight (kg)</th>
                    <th style="width:15%;">Status</th>
                    <th class="th-center" style="width:20%;">Verified Date</th>
                    <th class="th-center" style="width:10%;">Bag Tag</th>
                </tr>
            </thead>
            <tbody>
                @php
                $bagCount = 1;
                $rawShifts = $lot->bag_weights ?? [];
                $normalizedShifts = [];

                if (count($rawShifts) > 0 && !isset($rawShifts[0]['shift_code'])) {
                $normalizedBags = [];
                foreach($rawShifts as $idx => $bag) {
                $normalizedBags[] = [
                'bag_no' => is_array($bag) ? ($bag['bag_no'] ?? ($idx + 1)) : ($idx + 1),
                'weight' => is_array($bag) ? ($bag['weight'] ?? 0) : $bag,
                ];
                }
                $normalizedShifts[] = [
                'shift_code' => 'A',
                'shift_name' => $lot->shift ?? 'A (Current)',
                'shift_date' => $lot->date ? \Carbon\Carbon::parse($lot->date)->format('Y-m-d') : date('Y-m-d'),
                'bags' => $normalizedBags
                ];
                } else {
                $normalizedShifts = $rawShifts;
                }
                @endphp
                @foreach($normalizedShifts as $shift)
                @php
                $statusCls = '';
                $statusTxt = '';
                $remarkTxt = '';
                $shiftCode = $shift['shift_code'] ?? 'A';
                if ($shiftCode == 'C') { $statusCls = 'status-yesterday'; $statusTxt = 'YESTERDAY'; $remarkTxt = 'Carry-in'; }
                elseif ($shiftCode == 'A') { $statusCls = 'status-current'; $statusTxt = 'CURRENT'; $remarkTxt = 'Current Shift'; }
                elseif ($shiftCode == 'B') { $statusCls = 'status-next'; $statusTxt = 'NEXT'; $remarkTxt = 'Upcoming Shift'; }
                @endphp
                @foreach($shift['bags'] ?? [] as $bag)
                <tr>
                    <td class="fw-bold">{{ $bagCount++ }}</td>
                    <td>
                        <div class="shift-avatar">{{ $shiftCode }}</div>
                        <span style="display:none;">{{ $statusTxt }}</span>
                    </td>
                    <td class="fw-bold">{{ $bag['bag_no'] }}</td>
                    <td class="fw-bold">{{ number_format($bag['weight'], 1) }}</td>
                    <td class="fw-bold">
                        @if(($bag['is_verified'] ?? false) || ($bag['status'] ?? '') == 'Verified')
                            <span class="badge bg-success" style="font-size:0.7rem; padding:6px 10px;"><i class="fa-solid fa-check"></i> Verified</span>
                        @else
                            <form action="{{ route('grn.international.verify-bag', $lot->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <input type="hidden" name="shift_code" value="{{ $shiftCode }}">
                                <input type="hidden" name="bag_no" value="{{ $bag['bag_no'] }}">
                                @if(strtolower(session('active_role')) === 'incharge')
                                    <button type="submit" class="btn btn-sm btn-secondary" style="font-size:0.7rem; font-weight:700; padding:4px 8px;">Verify Bag</button>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary" disabled style="font-size:0.7rem; font-weight:700; padding:4px 8px; opacity:0.6; cursor:not-allowed;" title="Only Incharge can verify bags">Verify Bag</button>
                                @endif
                            </form>
                        @endif
                    </td>
                    <td class="fw-bold text-center">
                        @if(($bag['is_verified'] ?? false) || ($bag['status'] ?? '') == 'Verified')
                            {{ isset($bag['verified_at']) ? \Carbon\Carbon::parse($bag['verified_at'])->format('d.m.Y') : \Carbon\Carbon::now()->format('d.m.Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="td-center">
                        <button type="button" class="icon-btn tag-btn" onclick="showBagTag('{{ $shift['shift_date'] }}', '{{ $lot->lot_no }}', '{{ $bag['bag_no'] }}', '{{ $bag['weight'] }}')">
                            <i class="fa-solid fa-tag"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="text-align:center; padding: 40px; color:#64748b; background:#fff; border-radius:12px; border:1px solid #e2e8f0;">No lots found.</div>
    @endif
</div>

<!-- Modal -->
<div id="bag-tag-modal" class="bag-modal-overlay" onclick="if(event.target===this) document.getElementById('bag-tag-modal').classList.remove('open')">
    <div class="bag-modal-box">
        <button class="modal-close-btn" onclick="document.getElementById('bag-tag-modal').classList.remove('open')">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="modal-tag-card" id="print-tag-area">
            <div class="modal-tag-inner-border"></div>
            <div class="modal-tag-cutout">
                <div class="modal-tag-hole"></div>
            </div>

            <i class="fa-solid fa-seedling"></i>
            <h4>GRANULATION<br>BAG TAG</h4>
            <div class="modal-tag-divider">--- &bull; ---</div>

            <div class="modal-qr-container" id="modal-qr"></div>

            <div class="modal-details">
                <div class="modal-details-row">
                    <i class="fa-regular fa-calendar"></i>
                    <span class="label">Date</span>
                    <span class="val" id="mt-date"></span>
                </div>
                <div class="modal-details-row">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="label">Lot No.</span>
                    <span class="val" id="mt-lot"></span>
                </div>
                <div class="modal-details-row">
                    <i class="fa-solid fa-tag"></i>
                    <span class="label">Bag No.</span>
                    <span class="val" id="mt-bag"></span>
                </div>
                <div class="modal-details-row">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span class="label">Bag Wt.</span>
                    <span class="val" id="mt-wt"></span>
                </div>
            </div>

            <button class="print-tag-btn" onclick="printTag()">
                <i class="fa-solid fa-print"></i> PRINT TAG
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endsection

@section('scripts')
<script>
    let dt;
    $(document).ready(function() {
        dt = $('#bagsTable').DataTable({
            responsive: true,
            paging: true,
            autoWidth: false,
            dom: 'rt<"bottom"ip>',
            pageLength: 10,
            language: {
                info: "Showing _START_ to _END_ of _TOTAL_ bags",
                paginate: {
                    previous: "<i class='fa-solid fa-angle-left'></i>",
                    next: "<i class='fa-solid fa-angle-right'></i>"
                }
            }
        });

        $('#shiftFilter').on('change', function() {
            dt.column(1).search(this.value).draw();
        });

        $('#dtSearch').on('keyup', function() {
            dt.search(this.value).draw();
        });
    });

    let qrcode = null;

    function showBagTag(date, lot, bag, wt) {
        document.getElementById('mt-date').innerText = date;
        document.getElementById('mt-lot').innerText = lot;
        document.getElementById('mt-bag').innerText = bag;
        document.getElementById('mt-wt').innerText = wt + ' kg';

        let qrContainer = document.getElementById('modal-qr');
        qrContainer.innerHTML = '';
        qrcode = new QRCode(qrContainer, {
            text: `LOT: ${lot}\nBAG: ${bag}\nWT: ${wt}kg\nDATE: ${date}`,
            width: 72,
            height: 72,
            colorDark: "#103919",
            colorLight: "#ffffff",
        });

        document.getElementById('bag-tag-modal').classList.add('open');
    }

    function printTag() {
        let printWindow = window.open('', '_blank', 'width=380,height=520');
        let cardHtml = document.getElementById('print-tag-area').outerHTML;
        printWindow.document.write(`
            <html><head><title>Print Tag</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; margin: 0; text-align: center; }
                
                .modal-tag-card {
                    background: #fff;
                    border: 8px solid #103919;
                    border-radius: 20px;
                    padding: 16px 14px 14px;
                    text-align: center;
                    position: relative;
                    width: 200px;
                    margin: 0 auto;
                    box-sizing: border-box;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .modal-tag-inner-border {
                    position: absolute;
                    top: 4px; left: 4px; right: 4px; bottom: 4px;
                    border: 1px dashed #a3cdae;
                    border-radius: 12px;
                    pointer-events: none;
                }
                .modal-tag-cutout {
                    position: absolute;
                    top: -8px;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 36px;
                    height: 20px;
                    background: #fff;
                    border-bottom-left-radius: 20px;
                    border-bottom-right-radius: 20px;
                    border: 8px solid #103919;
                    border-top: none;
                    z-index: 2;
                }
                .modal-tag-hole {
                    position: absolute;
                    top: 2px;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 10px;
                    height: 10px;
                    background: #fff;
                    border-radius: 50%;
                    box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
                }
                i.fa-seedling {
                    color: #103919;
                    font-size: 1rem;
                    margin-top: 6px;
                    display: block;
                }
                h4 {
                    margin: 4px 0 0;
                    font-weight: 900;
                    color: #103919;
                    font-size: 0.95rem;
                    line-height: 1.1;
                }
                .modal-tag-divider {
                    color: #103919;
                    font-size: 0.5rem;
                    margin: 6px 0 8px;
                    letter-spacing: 1px;
                }
                .modal-qr-container {
                    background: #fff;
                    padding: 6px;
                    border: 1px solid #c8e6c8;
                    border-radius: 6px;
                    display: inline-block;
                    margin-bottom: 12px;
                }
                .modal-qr-container img { display:block; }
                .modal-details {
                    text-align: left;
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                    margin-bottom: 16px;
                }
                .modal-details-row {
                    display: flex;
                    align-items: center;
                    border-bottom: 1px dashed #dcfce7;
                    padding-bottom: 4px;
                    font-size: 0.75rem;
                    color: #103919;
                }
                .modal-details-row:last-child {
                    border-bottom: none;
                }
                .modal-details-row i {
                    width: 20px;
                    color: #103919;
                    opacity: 0.8;
                }
                .modal-details-row .label {
                    flex: 1;
                    font-weight: 800;
                }
                .modal-details-row .val {
                    font-weight: 900;
                }
                .print-tag-btn { display: none; }
            </style>
            </head><body>
            ${cardHtml}
            </body></html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => printWindow.print(), 500);
    }
</script>
@endsection