@extends('layout.app')

@section('title', 'Executive Dashboard | Austro Carbon ERP')
@section('eyebrow', 'Austro Carbon Private Limited')
@section('header_title', 'Dashboard')

@section('content')
<style>
    .db-page {
        font-family: var(--font-main);
        background: #f2faf5;
        padding: 20px 28px 48px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ── Top bar ── */
    .db-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        border: 1px solid #d1fae5;
        border-radius: 14px;
        padding: 12px 22px;
    }

    .db-topbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .db-logo {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #1a6b38;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1rem;
    }

    .db-eyebrow {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #64748b;
    }

    .db-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    .db-filter-grp {
        display: flex;
        gap: 8px;
    }

    .db-fb {
        padding: 7px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #d1fae5;
        background: #f8fafc;
        color: #475569;
        transition: all .18s;
        font-family: inherit;
    }

    .db-fb:hover {
        background: #e8f5ee;
        color: #1a6b38;
        border-color: #a7f3d0;
    }

    .db-fb.active {
        background: #1a6b38;
        color: #fff;
        border-color: #1a6b38;
    }

    .db-opdate {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #64748b;
    }

    .db-opdate i {
        color: #1a6b38;
    }

    .db-avatar-block {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-left: 16px;
        border-left: 1px solid #d1fae5;
    }

    .db-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #1a6b38;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .db-avatar-name {
        font-size: 12px;
        font-weight: 600;
        color: #0f172a;
    }

    .db-avatar-role {
        font-size: 10px;
        color: #64748b;
    }

    /* ── KPI row ── */
    .db-kpis {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .db-kpi {
        background: #fff;
        border: 1px solid #d1fae5;
        border-radius: 16px;
        padding: 18px 18px 14px;
        position: relative;
        overflow: hidden;
        transition: transform .2s, border-color .2s;
    }

    .db-kpi:hover {
        transform: translateY(-4px);
        border-color: #6ee7b7;
    }

    .db-kpi-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 16px 16px 0 0;
    }

    .db-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 14px;
    }

    .db-kpi-label {
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #64748b;
        margin-bottom: 5px;
    }

    .db-kpi-value {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 12px;
        letter-spacing: -.02em;
    }

    .db-kpi-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
        padding-top: 10px;
        border-top: 1px solid #f0fdf4;
    }

    .db-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ── Panels ── */
    .db-panel {
        background: #fff;
        border: 1px solid #d1fae5;
        border-radius: 16px;
        padding: 22px;
        transition: border-color .2s;
        min-width: 0;
        width: 100%;
        overflow: hidden;
    }

    .db-panel:hover {
        border-color: #a7f3d0;
    }

    .db-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .db-panel-sub {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 14px;
    }

    /* ── Grid layouts ── */
    .db-row-2a {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        gap: 16px;
    }

    .db-row-2b {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .db-row-3 {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr) minmax(0, 1fr);
        gap: 16px;
    }

    /* ── Chart legend ── */
    .db-cleg {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }

    .db-cleg-i {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #475569;
        font-weight: 500;
    }

    .db-cleg-sq {
        width: 9px;
        height: 9px;
        border-radius: 2px;
        flex-shrink: 0;
    }

    /* ════════════════════════════════════════
       PENDING ACTIONS — premium redesign
    ════════════════════════════════════════ */
    .db-pend-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .db-pend-count-pill {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }

    .db-pend-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        border-radius: 12px;
        margin-bottom: 9px;
        border-left: 3px solid transparent;
        background: #f8fffe;
        border: 1px solid #e8f5ee;
        text-decoration: none;
        transition: all .18s;
        cursor: pointer;
        border-left-width: 3px;
    }

    .db-pend-item:last-child {
        margin-bottom: 0;
    }

    .db-pend-item:hover {
        background: #f0fdf4;
        border-color: #6ee7b7;
        transform: translateX(3px);
    }

    .db-pend-item.urgent {
        border-left-color: #ef4444 !important;
    }

    .db-pend-item.normal {
        border-left-color: #10b981 !important;
    }

    .db-pend-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .db-pend-text {
        flex: 1;
        min-width: 0;
    }

    .db-pend-name {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .db-pend-hint {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
    }

    .db-pend-badge {
        min-width: 26px;
        height: 26px;
        padding: 0 8px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .db-pend-badge.red {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }

    .db-pend-badge.grn {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    /* ════════════════════════════════════════
       RECENT ACTIVITY — premium redesign
    ════════════════════════════════════════ */
    .db-act-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .db-act-see-all {
        font-size: 11px;
        font-weight: 600;
        color: #1a6b38;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }

    .db-activity-feed {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 400px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .db-activity-feed::-webkit-scrollbar {
        width: 4px;
    }
    .db-activity-feed::-webkit-scrollbar-track {
        background: transparent;
    }
    .db-activity-feed::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }

    .db-feed-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e8f5ee;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .db-feed-item:hover {
        transform: translateY(-2px);
        background: #f7fef9;
        border-color: #86efac;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.05);
    }

    .db-feed-icon-wrap {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1.5px solid transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .db-feed-content {
        flex: 1;
        min-width: 0;
    }

    .db-feed-title-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2px;
        gap: 8px;
    }

    .db-feed-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .db-feed-date {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        white-space: nowrap;
    }

    .db-feed-desc {
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ════════════════════════════════════════
       TOP RECENT LOTS — premium redesign
    ════════════════════════════════════════ */
    .db-lots-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .db-lots-total {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
    }

    .db-lot {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        margin-bottom: 9px;
        background: #f8fffe;
        border: 1px solid #e8f5ee;
        transition: all .18s;
    }

    .db-lot:last-child {
        margin-bottom: 0;
    }

    .db-lot:hover {
        background: #f0fdf4;
        border-color: #6ee7b7;
        transform: translateX(3px);
    }

    .db-lot-rank {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        flex-shrink: 0;
        background: #e8f5ee;
        color: #1a6b38;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .db-lot-rank.top1 {
        background: #fef3c7;
        color: #92400e;
    }

    .db-lot-rank.top2 {
        background: #f1f5f9;
        color: #475569;
    }

    .db-lot-rank.top3 {
        background: #fce7f3;
        color: #9d174d;
    }

    .db-lot-body {
        flex: 1;
        min-width: 0;
    }

    .db-lot-id {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
    }

    .db-lot-info {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .db-lot-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
        flex-shrink: 0;
    }

    .db-lot-weight {
        font-size: 12px;
        font-weight: 600;
        color: #1a6b38;
    }

    /* ── Stage tags ── */
    .db-tag {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .03em;
        text-transform: uppercase;
    }

    .db-tag-qc {
        background: #e0f2fe;
        color: #0c4a6e;
        border: 1px solid #bae6fd;
    }

    .db-tag-dispatch {
        background: #fef3c7;
        color: #78350f;
        border: 1px solid #fde68a;
    }

    .db-tag-gran {
        background: #ede9fe;
        color: #4c1d95;
        border: 1px solid #ddd6fe;
    }

    .db-tag-grn {
        background: #dcfce7;
        color: #14532d;
        border: 1px solid #86efac;
    }

    .db-tag-destone {
        background: #fce7f3;
        color: #831843;
        border: 1px solid #fbcfe8;
    }

    .db-tag-kiln {
        background: #fff7ed;
        color: #9a3412;
        border: 1px solid #fed7aa;
    }

    /* ── Empty state ── */
    .db-empty {
        padding: 22px;
        border: 1.5px dashed #a7f3d0;
        border-radius: 10px;
        color: #15803d;
        font-size: 12px;
        font-weight: 500;
        text-align: center;
        background: #f0fdf4;
    }

    @media (max-width: 1200px) {
        .db-kpis {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .db-row-2a,
        .db-row-2b,
        .db-row-3 {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 680px) {
        .db-kpis {
            grid-template-columns: 1fr 1fr;
        }

        .db-page {
            padding: 12px 14px 32px;
        }
    }
</style>

@php
$kpiConfig = [
['accent'=>'#10b981','icon_bg'=>'#ecfdf5','icon_color'=>'#059669','val_color'=>'#065f46','dot'=>'#10b981','icon'=>'fa-boxes-stacked'],
['accent'=>'#f59e0b','icon_bg'=>'#fffbeb','icon_color'=>'#d97706','val_color'=>'#92400e','dot'=>'#f59e0b','icon'=>'fa-fire-flame-simple'],
['accent'=>'#3b82f6','icon_bg'=>'#eff6ff','icon_color'=>'#2563eb','val_color'=>'#1e40af','dot'=>'#3b82f6','icon'=>'fa-weight-scale'],
['accent'=>'#8b5cf6','icon_bg'=>'#f5f3ff','icon_color'=>'#7c3aed','val_color'=>'#4c1d95','dot'=>'#8b5cf6','icon'=>'fa-clipboard-check'],
['accent'=>'#14b8a6','icon_bg'=>'#f0fdfa','icon_color'=>'#0d9488','val_color'=>'#134e4a','dot'=>'#14b8a6','icon'=>'fa-truck'],
];
$stageTags = [
'qc' => 'db-tag-qc',
'dispatch' => 'db-tag-dispatch',
'granulation' => 'db-tag-gran',
'grn' => 'db-tag-grn',
'destone' => 'db-tag-destone',
'kiln' => 'db-tag-kiln',
];
$actDots = [
'grn' => '#10b981',
'dispatch' => '#3b82f6',
'qc' => '#8b5cf6',
'kiln' => '#f59e0b',
'granulation'=> '#14b8a6',
'destone' => '#ec4899',
];
$pendTotal = collect($pendingActions)->sum('count');
@endphp

<div class="db-page">

    {{-- ── Top bar ── --}}
    <!-- <div class="db-topbar">
        <div class="db-topbar-left">
            <div class="db-logo"><i class="fa-solid fa-leaf"></i></div>
            <div>
                <div class="db-eyebrow">Austro Carbon Private Limited</div>
                <div class="db-title">Dashboard</div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:20px">
            <div class="db-filter-grp">
                <button class="db-fb active" data-range="all">All time</button>
                <button class="db-fb" data-range="30days">Last 30 days</button>
                <button class="db-fb" data-range="7days">Last 7 days</button>
            </div>
            <div class="db-opdate">
                <i class="fa-regular fa-calendar"></i>
                <span>Operational date: <strong>{{ \Carbon\Carbon::parse($operationalDate)->format('d M Y') }}</strong></span>
            </div>
            <div class="db-avatar-block">
                <div class="db-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name ?? 'User')[1] ?? '', 0, 1)) }}
                </div>
                <div>
                    <div class="db-avatar-name">{{ auth()->user()->name ?? 'User' }}</div>
                    <div class="db-avatar-role">{{ auth()->user()->role ?? 'Admin' }}</div>
                </div>
            </div>
        </div>
    </div> -->

    {{-- ── KPI cards ── --}}
    <section class="db-kpis">
        @foreach(collect($todaySummary)->take(5) as $i => $card)
        @php $c = $kpiConfig[$i] ?? $kpiConfig[0]; @endphp
        <article class="db-kpi">
            <div class="db-kpi-accent" style="background:{{ $c['accent'] }}"></div>
            <div class="db-kpi-icon" style="background:{{ $c['icon_bg'] }};color:{{ $c['icon_color'] }}">
                <i class="fa-solid {{ $c['icon'] }}"></i>
            </div>
            <div class="db-kpi-label">{{ $card['label'] }}</div>
            <div class="db-kpi-value" style="color:{{ $c['val_color'] }}" data-base="{{ preg_replace('/[^0-9.]/', '', $card['value']) }}">
                {{ $card['value'] }}
            </div>
            <div class="db-kpi-meta">
                <span class="db-dot" style="background:{{ $c['dot'] }}"></span>
                {{ $card['meta'] ?? 'Overall total' }}
            </div>
        </article>
        @endforeach
    </section>

    {{-- ── Throughput + Granulation trend ── --}}
    <section class="db-row-2a">
        <article class="db-panel">
            <div class="db-panel-title">Production throughput</div>
            <div class="db-panel-sub">Stage-wise weight (KG) across recent days</div>
            <div class="db-cleg">
                <span class="db-cleg-i"><span class="db-cleg-sq" style="background:#10b981"></span>Raw material</span>
                <span class="db-cleg-i"><span class="db-cleg-sq" style="background:#f59e0b"></span>Kiln</span>
                <span class="db-cleg-i"><span class="db-cleg-sq" style="background:#8b5cf6"></span>Granulation</span>
                <span class="db-cleg-i"><span class="db-cleg-sq" style="background:#3b82f6"></span>Dispatch</span>
            </div>
            <div style="position:relative;height:240px">
                <canvas id="chartThroughput"></canvas>
            </div>
        </article>
        <article class="db-panel">
            <div class="db-panel-title">Granulation output (KG)</div>
            <div class="db-panel-sub">Daily output trend — last 10 days</div>
            <div style="position:relative;height:240px">
                <canvas id="chartGranTrend"></canvas>
            </div>
        </article>
    </section>

    {{-- ── Bottom row: Pending + Activity + Lots ── --}}
    <section class="db-row-3">

        {{-- PENDING ACTIONS --}}
        <article class="db-panel">
            <div class="db-pend-header">
                <div>
                    <div class="db-panel-title" style="margin-bottom:2px">Pending actions</div>
                    <div style="font-size:11px;color:#94a3b8">Queues needing attention</div>
                </div>
                @if($pendTotal > 0)
                <span class="db-pend-count-pill">{{ $pendTotal }} open</span>
                @endif
            </div>
            @forelse($pendingActions as $item)
            @php
            $isUrgent = ($item['count'] ?? 0) >= 2;
            $accentColor = $isUrgent ? '#ef4444' : '#10b981';
            $iconBg = $isUrgent ? '#fee2e2' : '#ecfdf5';
            $iconColor = $isUrgent ? '#b91c1c' : '#059669';
            @endphp
            <a href="{{ $item['route'] ?? '#' }}" class="db-pend-item {{ $isUrgent ? 'urgent' : 'normal' }}"
                style="border-left-color:{{ $accentColor }}">
                <div class="db-pend-icon-wrap" style="background:{{ $iconBg }};color:{{ $iconColor }}">
                    <i class="fa-solid {{ $item['icon'] ?? 'fa-circle-dot' }}"></i>
                </div>
                <div class="db-pend-text">
                    <div class="db-pend-name">{{ $item['label'] }}</div>
                    <div class="db-pend-hint">Follow up from related module</div>
                </div>
                <span class="db-pend-badge {{ $isUrgent ? 'red' : 'grn' }}">
                    {{ $item['count'] ?? 0 }}
                </span>
            </a>
            @empty
            <div class="db-empty">No pending actions right now.</div>
            @endforelse
        </article>

        {{-- RECENT ACTIVITY --}}
        @php
        $actIcons = [
            'grn' => 'fa-truck-ramp-box',
            'destone' => 'fa-filter-circle-dollar',
            'granulation' => 'fa-table-cells-large',
            'qc' => 'fa-flask-vial',
            'dispatch' => 'fa-file-export',
            'kiln' => 'fa-fire-burner',
        ];
        $actColors = [
            'grn' => ['bg' => '#eefcf3', 'border' => '#86efac', 'icon' => '#15803d'],
            'destone' => ['bg' => '#fff1f2', 'border' => '#fecdd3', 'icon' => '#be123c'],
            'granulation' => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'icon' => '#1d4ed8'],
            'qc' => ['bg' => '#faf5ff', 'border' => '#e9d5ff', 'icon' => '#7e22ce'],
            'dispatch' => ['bg' => '#f0fdfa', 'border' => '#99f6e4', 'icon' => '#0f766e'],
            'kiln' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'icon' => '#b45309'],
        ];
        @endphp
        <article class="db-panel">
            <div class="db-act-header">
                <div>
                    <div class="db-panel-title" style="margin-bottom:2px">Recent activity</div>
                    <div style="font-size:11px;color:#94a3b8">Latest ERP events across production</div>
                </div>
            </div>
            
            <div class="db-activity-feed">
                @forelse($recentActivity as $item)
                @php
                    $titleWord = explode(' ', $item['title'])[0] ?? 'grn';
                    $typeKey = strtolower($titleWord);
                    $icon = $actIcons[$typeKey] ?? 'fa-circle-info';
                    $colors = $actColors[$typeKey] ?? ['bg' => '#f8fafc', 'border' => '#e2e8f0', 'icon' => '#334155'];
                @endphp
                <div class="db-feed-item" onclick="window.location='{{ $item['route'] ?? '#' }}'">
                    <div class="db-feed-icon-wrap" style="background: {{ $colors['bg'] }}; border-color: {{ $colors['border'] }}; color: {{ $colors['icon'] }}">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    <div class="db-feed-content">
                        <div class="db-feed-title-row">
                            <span class="db-feed-title">{{ $item['title'] }}</span>
                            <span class="db-feed-date">{{ \Carbon\Carbon::parse($item['date'])->format('d M') }}</span>
                        </div>
                        <div class="db-feed-desc">{{ $item['detail'] }}</div>
                    </div>
                </div>
                @empty
                <div class="db-empty">No recent activity yet.</div>
                @endforelse
            </div>
        </article>

        {{-- TOP RECENT LOTS --}}
        <article class="db-panel">
            <div class="db-lots-header">
                <div>
                    <div class="db-panel-title" style="margin-bottom:2px">Top recent lots</div>
                    <div style="font-size:11px;color:#94a3b8">Latest lots by movement stage</div>
                </div>
                <span class="db-lots-total">
                    {{ collect($topLots)->count() }} lots
                </span>
            </div>
            @forelse(collect($topLots)->take(5) as $idx => $lot)
            @php
            $stageKey = strtolower((string)($lot['stage'] ?? 'grn'));
            $rankClass = $idx === 0 ? 'top1' : ($idx === 1 ? 'top2' : ($idx === 2 ? 'top3' : ''));
            @endphp
            <div class="db-lot">
                <div class="db-lot-rank {{ $rankClass }}">{{ $idx + 1 }}</div>
                <div class="db-lot-body">
                    <div class="db-lot-id">{{ $lot['lot_no'] }}</div>
                    <div class="db-lot-info">{{ $lot['supplier'] }}</div>
                </div>
                <div class="db-lot-right">
                    <span class="db-tag {{ $stageTags[$stageKey] ?? 'db-tag-grn' }}">{{ $lot['stage'] }}</span>
                    <span class="db-lot-weight">{{ number_format((float)$lot['weight']) }} kg</span>
                </div>
            </div>
            @empty
            <div class="db-empty">No lot movement available yet.</div>
            @endforelse
        </article>

    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const throughputData = @json($chartProduction);
    const granulationTrend = @json($chartGranulationTrend);

    const F = {
        family: "'Poppins',system-ui,sans-serif",
        size: 11,
        weight: '500'
    };
    const TIP = {
        backgroundColor: '#0f172a',
        titleFont: {
            family: F.family,
            size: 12,
            weight: 'bold'
        },
        bodyFont: {
            family: F.family,
            size: 12
        },
        padding: 12,
        cornerRadius: 8
    };
    const GRID = {
        color: 'rgba(0,0,0,0.04)'
    };
    const TICK = {
        color: '#94a3b8',
        font: F
    };

    /* 1. Throughput */
    const chartThroughput = new Chart(document.getElementById('chartThroughput'), {
        type: 'bar',
        data: {
            labels: throughputData.labels,
            datasets: [{
                    label: 'Raw material',
                    data: throughputData.raw,
                    backgroundColor: '#10b981',
                    borderRadius: 5,
                    borderSkipped: false
                },
                {
                    label: 'Kiln',
                    data: throughputData.kiln,
                    backgroundColor: '#f59e0b',
                    borderRadius: 5,
                    borderSkipped: false
                },
                {
                    label: 'Granulation',
                    data: throughputData.granulation,
                    backgroundColor: '#8b5cf6',
                    borderRadius: 5,
                    borderSkipped: false
                },
                {
                    label: 'Dispatch',
                    data: throughputData.dispatch,
                    backgroundColor: '#3b82f6',
                    borderRadius: 5,
                    borderSkipped: false
                },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    ...TIP,
                    callbacks: {
                        label: c => ` ${c.dataset.label}: ${Number(c.parsed.y||0).toLocaleString()} kg`
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: TICK
                },
                y: {
                    grid: GRID,
                    ticks: {
                        ...TICK,
                        callback: v => v.toLocaleString()
                    }
                }
            }
        }
    });


    /* 3. Granulation trend */
    const chartGranTrend = new Chart(document.getElementById('chartGranTrend'), {
        type: 'line',
        data: {
            labels: granulationTrend.labels,
            datasets: [{
                label: 'Output',
                data: granulationTrend.values,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.08)',
                pointBackgroundColor: '#fff',
                pointBorderColor: '#10b981',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 7,
                tension: .4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    ...TIP,
                    callbacks: {
                        label: c => ` Output: ${Number(c.parsed.y||0).toLocaleString()} kg`
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        ...TICK,
                        maxRotation: 45,
                        autoSkip: false
                    }
                },
                y: {
                    grid: GRID,
                    ticks: {
                        ...TICK,
                        callback: v => v.toLocaleString()
                    }
                }
            }
        }
    });


    /* Filter logic */
    const _tOrig = {
        labels: [...throughputData.labels],
        raw: [...throughputData.raw],
        kiln: [...throughputData.kiln],
        gran: [...throughputData.granulation],
        disp: [...throughputData.dispatch]
    };
    const _gOrig = {
        labels: [...granulationTrend.labels],
        values: [...granulationTrend.values]
    };
    const _kBase = Array.from(document.querySelectorAll('.db-kpi-value')).map(el => parseFloat(el.dataset.base));

    document.querySelectorAll('.db-fb').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.db-fb').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const r = this.dataset.range;
            const mult = r === '7days' ? .58 : r === '30days' ? .82 : 1;
            const sliceT = r === '7days' ? -3 : r === '30days' ? -4 : undefined;
            const sliceG = r === '7days' ? -7 : r === '30days' ? -9 : undefined;
            document.querySelectorAll('.db-kpi-value').forEach((el, i) => {
                el.textContent = Math.round(_kBase[i] * mult).toLocaleString();
            });
            chartThroughput.data.labels = sliceT ? _tOrig.labels.slice(sliceT) : [..._tOrig.labels];
            ['raw', 'kiln', 'gran', 'disp'].forEach((k, i) => {
                chartThroughput.data.datasets[i].data = sliceT ? _tOrig[k].slice(sliceT) : [..._tOrig[k]];
            });
            chartThroughput.update();
            chartGranTrend.data.labels = sliceG ? _gOrig.labels.slice(sliceG) : [..._gOrig.labels];
            chartGranTrend.data.datasets[0].data = sliceG ? _gOrig.values.slice(sliceG) : [..._gOrig.values];
            chartGranTrend.update();
        });
    });
</script>
@endsection
