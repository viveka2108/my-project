@extends('layout.app')

@section('title', 'Raw Material Handling – Stage 1 | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Raw Material Handling')

@section('content')
<style>
    /* ═══════════════════════════ GRN HUB ═══════════════════════════ */
    .grn-hub-hero {
        background: var(--green);
        border-radius: 16px;
        padding: 22px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }

    .grn-hub-hero::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        pointer-events: none;
    }

    .grn-hub-hero-copy h2 {
        font-size: 1.3rem;
        font-weight: 900;
        color: #fff;
        line-height: 1.2;
        margin: 0 0 6px;
    }

    .grn-hub-hero-copy p {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.82);
        margin: 0;
    }

    .grn-hub-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 0.74rem;
        font-weight: 700;
        color: #fff;
        white-space: nowrap;
        backdrop-filter: blur(4px);
    }

    /* METRICS */
    .grn-hub-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .grn-hub-metric {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 13px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .grn-hub-metric:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(28, 122, 57, 0.1);
    }

    .grn-hub-metric-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        flex-shrink: 0;
    }

    .grn-hub-metric-label {
        font-size: 0.6rem;
        font-weight: 800;
        color: #7a9480;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        margin-bottom: 3px;
    }

    .grn-hub-metric-value {
        font-size: 1.3rem;
        font-weight: 900;
        color: #0f2018;
    }

    /* SOURCE TABS */
    .grn-source-tabs {
        display: flex;
        gap: 0;
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 6px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(28, 122, 57, 0.05);
    }

    .grn-source-tab {
        flex: 1;
        padding: 14px 16px;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        border: 1.5px solid transparent;
        background: transparent;
        transition: all 0.22s;
        text-decoration: none;
        display: block;
    }

    .grn-source-tab:hover {
        background: #f0f8ed;
        border-color: #c8e6c0;
    }

    .grn-source-tab.active {
        background: var(--green);
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(28, 122, 57, 0.28);
    }

    .grn-source-tab .tab-code {
        display: block;
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #9aba91;
        margin-bottom: 5px;
        transition: color 0.2s;
    }

    .grn-source-tab.active .tab-code {
        color: rgba(255, 255, 255, 0.75);
    }

    .grn-source-tab .tab-name {
        display: block;
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f2018;
        line-height: 1.2;
        transition: color 0.2s;
    }

    .grn-source-tab.active .tab-name {
        color: #fff;
    }

    .grn-source-tab .tab-desc {
        display: block;
        font-size: 0.64rem;
        color: #7a9480;
        margin-top: 3px;
        transition: color 0.2s;
    }

    .grn-source-tab.active .tab-desc {
        color: rgba(255, 255, 255, 0.7);
    }

    /* TABLE PANEL */
    .kl-panel {
        background: #fff;
        border: 1px solid #d8ecd4;
        border-radius: 14px;
        padding: 20px 22px;
    }

    .kl-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .kl-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: #0f2018;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kl-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 9px 16px;
        cursor: pointer;
        transition: opacity 0.2s;
        text-decoration: none;
    }

    .kl-add-btn:hover {
        opacity: 0.88;
    }

    .kl-table-wrap {
        overflow-x: auto;
        border-radius: 10px;
        border: 1px solid #e5f0e0;
        width: 100%;
    }

    .kl-table {
        width: 100% !important;
        border-collapse: collapse;
        font-size: 0.76rem;
    }
    
    .dataTables_wrapper {
        width: 100% !important;
    }
    
    table.dataTable {
        width: 100% !important;
    }

    .kl-table thead th {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: #9aba91;
        padding: 8px 10px;
        text-align: left;
        border-bottom: 2px solid #e5f0e0;
        background: #f8faf7;
    }

    .kl-table tbody tr:nth-child(odd) {
        background: #f8faf7;
    }

    .kl-table tbody tr:nth-child(even) {
        background: #fff;
    }

    .kl-table tbody tr:hover {
        background: #ecf5e9;
        transition: background 0.15s;
    }

    .kl-table tbody td {
        padding: 9px 10px;
        color: #1b2d20;
        font-weight: 600;
        border-bottom: 1px solid #f0f5ee;
        vertical-align: middle;
    }

    .lot-text {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 900;
        letter-spacing: 0.01em;
    }

    .lot-grn {
        color: #15803d;
    }

    .lot-asp {
        color: #1d4ed8;
    }

    .lot-imp {
        color: #92400e;
    }

    .tbl-btn {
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
        transition: all 0.2s;
        text-decoration: none;
    }

    .tbl-btn:hover {
        transform: scale(1.08);
    }
    
    .tbl-btn-edit {
        background: #f0fdf4 !important;
        color: #15803d !important;
        border: 1px solid #bbf7d0 !important;
    }
    .tbl-btn-edit:hover {
        background: #16a34a !important;
        color: #fff !important;
        border-color: #16a34a !important;
    }

    .tbl-btn-del {
        background: #fef2f2 !important;
        color: #dc2626 !important;
        border: 1px solid #fecaca !important;
    }
    .tbl-btn-del:hover {
        background: #dc2626 !important;
        color: #fff !important;
        border-color: #dc2626 !important;
    }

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
    /* Pending */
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
    /* Approved */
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
    /* Rejected */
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
        top: 0; left: 0; right: 0; bottom: 0;
        width: 100%; height: 100%;
        opacity: 0;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
    }

    .grn-tbl-empty {
        text-align: center;
        color: #9aba91;
        font-size: 0.76rem;
        padding: 30px 0;
    }

    @media (max-width: 900px) {
        .grn-hub-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .grn-hub-metrics {
            grid-template-columns: 1fr;
        }

        .grn-source-tabs {
            flex-direction: column;
            gap: 6px;
        }

        .kl-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
</style>

@include('grn._bag_tag_modal')

<div class="kl-page" style="padding:22px; width:100%; margin:0 auto;">
    {{-- FLASH --}}
    <!-- 
{{-- HERO --}}
<div class="grn-hub-hero">
    <div class="grn-hub-hero-copy">
        <h2><i class="fa-solid fa-truck-ramp-box" style="margin-right:10px;opacity:0.85;"></i>Raw Material Handling</h2>
        <p>Stage 1 of 6 — Receive and register raw coconut shell lots from own source, domestic and international suppliers.</p>
    </div>
    <div class="grn-hub-badge"><i class="fa-solid fa-layer-group"></i> Stage 1 of 6</div>
</div>

{{-- METRICS --}}
<div class="grn-hub-metrics">
    <div class="grn-hub-metric">
        <div class="grn-hub-metric-icon"><i class="fa-solid fa-seedling"></i></div>
        <div>
            <div class="grn-hub-metric-label">Own Material Lots</div>
            <div class="grn-hub-metric-value">{{ $ownCount }}</div>
        </div>
    </div>
    <div class="grn-hub-metric">
        <div class="grn-hub-metric-icon"><i class="fa-solid fa-truck"></i></div>
        <div>
            <div class="grn-hub-metric-label">Domestic Supplier Lots</div>
            <div class="grn-hub-metric-value">{{ $domesticCount }}</div>
        </div>
    </div>
    <div class="grn-hub-metric">
        <div class="grn-hub-metric-icon"><i class="fa-solid fa-ship"></i></div>
        <div>
            <div class="grn-hub-metric-label">International Lots</div>
            <div class="grn-hub-metric-value">{{ $internationalCount }}</div>
        </div>
    </div>
</div> -->

@php
    $canApprove = false;
    $user = auth()->user();
    if ($user && ($user->hasRole('Super Admin / MD') || $user->hasRole('Super Admin') || $user->hasRole('Supervisor'))) {
        $canApprove = true;
    }
    
    $activeRole = strtolower(session('active_role') ?? '');
    if (in_array($activeRole, ['super admin / md', 'super admin', 'supervisor'])) {
        $canApprove = true;
    }

    $canCreateLot = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'raw-materials', ['full', 'create']);
    $canEditLot   = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'raw-materials', ['full', 'edit']);
    $canDeleteLot = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'raw-materials', ['full', 'delete']);
@endphp
    {{-- SOURCE TABS --}}
    <div class="grn-source-tabs">
        <a href="{{ route('grn.own.index') }}" class="grn-source-tab {{ $activeSource === 'own' ? 'active' : '' }}">
            <span class="tab-code">GRN-xxx</span>
            <span class="tab-name"><i class="fa-solid fa-seedling" style="margin-right:5px;"></i>Own Material</span>
            <span class="tab-desc">Austro self-sourced coconut shell</span>
        </a>
        <a href="{{ route('grn.domestic.index') }}" class="grn-source-tab {{ $activeSource === 'domestic' ? 'active' : '' }}">
            <span class="tab-code">ASP-xxx</span>
            <span class="tab-name"><i class="fa-solid fa-truck" style="margin-right:5px;"></i>Domestic Supplier</span>
            <span class="tab-desc">Domestic vendor purchase lots</span>
        </a>
        <a href="{{ route('grn.international.index') }}" class="grn-source-tab {{ $activeSource === 'international' ? 'active' : '' }}">
            <span class="tab-code">IMP-xxx</span>
            <span class="tab-name"><i class="fa-solid fa-ship" style="margin-right:5px;"></i>International Import</span>
            <span class="tab-desc">Imported coconut shell (pre-certified)</span>
        </a>
    </div>

    {{-- DATA TABLE - dynamically shows based on active tab --}}
    <div class="kl-panel">
        <div class="kl-head">
            <div class="kl-title"><i class="fa-solid fa-seedling" style="color:var(--green); margin-right:8px;"></i> Own Raw Material — GRN Lot Registry</div>
            @if($canCreateLot)
            @if($activeSource === 'own')
            <a href="{{ route('grn.own.create') }}" class="kl-add-btn"><i class="fa-solid fa-plus"></i> Add Own Lot</a>
            @elseif($activeSource === 'domestic')
            <a href="{{ route('grn.domestic.create') }}" class="kl-add-btn"><i class="fa-solid fa-plus"></i> Add Domestic Lot</a>
            @else
            <a href="{{ route('grn.international.create') }}" class="kl-add-btn"><i class="fa-solid fa-plus"></i> Add Import Lot</a>
            @endif
            @endif
        </div>

        <div class="kl-table-wrap">
            {{-- OWN MATERIAL TABLE --}}
            @if($activeSource === 'own')
            <table class="kl-table" id="grnTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lot No</th>
                        <th>Date</th>
                        <th>Supervisor</th>
                        <th>Bag Details</th>
                        <th>Bag Total (kg)</th>
                        <th>Status</th>
                        @if($canEditLot || $canDeleteLot)
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $i => $lot)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="lot-text lot-grn">{{ $lot->lot_no }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($lot->date)->format('d M Y') }}</td>
                        <td>{{ $lot->supervisor }}</td>
                        <td style="max-width: 250px;">
                            @include('grn._bag_chips', ['lot' => $lot, 'tagTitle' => 'Granulation Bag Tag'])
                        </td>
                        <td style="font-weight:800;color:var(--green);">{{ number_format($lot->bag_total_kg, 1) }}</td>
                        <td>
                            <div class="status-widget status-widget-{{ $lot->status }}">
                                <div class="status-widget-label">STATUS</div>
                                <div class="status-widget-value">
                                    {{ strtoupper($lot->status) }}
                                    @if($canApprove)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 0.65rem;"></i>
                                        <form action="{{ route('grn.own.update-status', $lot->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="status-widget-select">
                                                <option value="pending" {{ $lot->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $lot->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $lot->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                        @if($canEditLot || $canDeleteLot)
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                @if($canEditLot)
                                <a href="{{ route('grn.own.edit', $lot->id) }}" class="tbl-btn tbl-btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if($canDeleteLot)
                                <form action="{{ route('grn.own.destroy', $lot->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete lot {{ $lot->lot_no }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tbl-btn tbl-btn-del"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ ($canEditLot || $canDeleteLot) ? '8' : '7' }}" class="grn-tbl-empty">
                            <i class="fa-solid fa-inbox" style="font-size:1.4rem;display:block;margin-bottom:8px;"></i>
                            No GRN lots recorded. 
                            @if($canCreateLot)
                                <a href="{{ route('grn.own.create') }}" style="color:var(--green);font-weight:800;">Add the first one →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- DOMESTIC SUPPLIER TABLE --}}
            @elseif($activeSource === 'domestic')
            <table class="kl-table" id="grnTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lot No</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Gross (kg)</th>
                        <th>Waste (kg)</th>
                        <th>Net (kg)</th>
                        <th>Bag Details</th>
                        <th>Status</th>
                        @if($canEditLot || $canDeleteLot)
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $i => $lot)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="lot-text lot-asp">{{ $lot->lot_no }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($lot->date)->format('d M Y') }}</td>
                        <td>{{ $lot->supplier_name }}</td>
                        <td>{{ number_format($lot->raw_weight, 1) }}</td>
                        <td>{{ number_format($lot->waste_weight ?? 0, 1) }}</td>
                        <td style="font-weight:800;color:var(--green);">{{ number_format($lot->net_weight, 1) }}</td>
                        <td style="max-width: 250px;">
                            @include('grn._bag_chips', ['lot' => $lot, 'tagTitle' => 'Granulation Bag Tag'])
                        </td>
                        <td>
                            <div class="status-widget status-widget-{{ $lot->status }}">
                                <div class="status-widget-label">STATUS</div>
                                <div class="status-widget-value">
                                    {{ strtoupper($lot->status) }}
                                    @if($canApprove)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 0.65rem;"></i>
                                        <form action="{{ route('grn.domestic.update-status', $lot->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="status-widget-select">
                                                <option value="pending" {{ $lot->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $lot->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $lot->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                        @if($canEditLot || $canDeleteLot)
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                @if($canEditLot)
                                <a href="{{ route('grn.domestic.edit', $lot->id) }}" class="tbl-btn tbl-btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if($canDeleteLot)
                                <form action="{{ route('grn.domestic.destroy', $lot->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete lot {{ $lot->lot_no }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tbl-btn tbl-btn-del"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ ($canEditLot || $canDeleteLot) ? '10' : '9' }}" class="grn-tbl-empty">
                            <i class="fa-solid fa-inbox" style="font-size:1.4rem;display:block;margin-bottom:8px;"></i>
                            No domestic supplier lots recorded. 
                            @if($canCreateLot)
                                <a href="{{ route('grn.domestic.create') }}" style="color:var(--green);font-weight:800;">Add the first one →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- INTERNATIONAL SUPPLIER TABLE --}}
            @else
            <table class="kl-table" id="grnTable" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lot No</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Country</th>
                        <th>Gross / Net (kg)</th>
                        <th>Bag Details</th>
                        <th>Status</th>
                        @if($canEditLot || $canDeleteLot)
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($lots as $i => $lot)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="lot-text lot-imp">{{ $lot->lot_no }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($lot->date)->format('d M Y') }}</td>
                        <td>{{ $lot->supplier_name }}</td>
                        <td>{{ $lot->country_of_origin }}</td>
                        <td style="font-weight:800;color:var(--green);">{{ number_format($lot->raw_weight, 1) }}</td>
                        <td style="max-width: 250px;">
                            @include('grn._bag_chips', ['lot' => $lot, 'tagTitle' => 'Granulation Bag Tag'])
                        </td>
                        <td>
                            <div class="status-widget status-widget-{{ $lot->status }}">
                                <div class="status-widget-label">STATUS</div>
                                <div class="status-widget-value">
                                    {{ strtoupper($lot->status) }}
                                    @if($canApprove)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 0.65rem;"></i>
                                        <form action="{{ route('grn.international.update-status', $lot->id) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="status-widget-select">
                                                <option value="pending" {{ $lot->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ $lot->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ $lot->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                        @if($canEditLot || $canDeleteLot)
                        <td>
                            <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                @if($canEditLot)
                                <a href="{{ route('grn.international.edit', $lot->id) }}" class="tbl-btn tbl-btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if($canDeleteLot)
                                <form action="{{ route('grn.international.destroy', $lot->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete lot {{ $lot->lot_no }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tbl-btn tbl-btn-del"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ ($canEditLot || $canDeleteLot) ? '9' : '8' }}" class="grn-tbl-empty">
                            <i class="fa-solid fa-inbox" style="font-size:1.4rem;display:block;margin-bottom:8px;"></i>
                            No international import lots recorded. 
                            @if($canCreateLot)
                                <a href="{{ route('grn.international.create') }}" style="color:var(--green);font-weight:800;">Add the first one →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#grnTable').DataTable({
            responsive: true,
            paging: true,
            autoWidth: true,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: true,
            dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
        });
    });
</script>
@endsection