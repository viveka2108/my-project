<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Austro Carbon ERP')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/erp.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    @php
    $activeRole = session('active_role', 'admin');
    $userName = session('user_name', 'Austro Team');
    \App\Support\RolePermissionMap::seedDefaults();
    $nav = [
    'Overview' => [
    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-chart-line', 'module' => 'dashboard', 'actions' => ['full', 'view', 'own']],
    ['route' => 'masters.index', 'label' => 'Master Menu', 'icon' => 'fa-screwdriver-wrench', 'module' => 'master-menu', 'actions' => ['full', 'view']],
    ['id' => 'employees', 'route' => 'employees.dummy', 'label' => 'Employees', 'icon' => 'fa-users', 'module' => 'employees', 'actions' => ['full', 'view']],
    ],

    'Production' => [
    ['route' => 'grn.index', 'label' => 'Granulation', 'icon' => 'fa-truck-ramp-box', 'pill' => '', 'module' => 'raw-materials', 'actions' => ['full', 'view']],
    ['route' => 'kiln.index', 'label' => 'Kiln Log', 'icon' => 'fa-fire-burner', 'pill' => '', 'module' => 'kiln-log-add-bag-row', 'actions' => ['full', 'view', 'create', 'own'], 'anyModules' => ['kiln-log-add-bag-row', 'kiln-log-mbd-ctc']],
    ['route' => 'destone.index', 'label' => 'Destone', 'icon' => 'fa-filter-circle-dollar', 'pill' => '', 'module' => 'destone', 'actions' => ['full', 'view']],

    ['route' => 'qc.index', 'label' => 'Lab Test', 'icon' => 'fa-flask-vial', 'pill' => '', 'module' => 'lab-test-enter-values', 'actions' => ['full', 'view', 'enter'], 'anyModules' => ['lab-test-enter-values', 'lab-test-approve', 'kiln-log-mbd-ctc', 'coa-create-fill', 'coa-authorize']],
    ],

    'Commercial' => [
    ['route' => 'grade.index', 'label' => 'Grade Distribution', 'icon' => 'fa-table-cells', 'pill' => '', 'module' => 'grade-distribution', 'actions' => ['full', 'view', 'enter', 'edit']],
    ['route' => 'dispatch.index', 'label' => 'Dispatch', 'icon' => 'fa-truck-fast', 'pill' => '', 'module' => 'dispatch', 'actions' => ['full', 'view'], 'params' => ['tab' => 'dispatch']],
    ],

    'Admin' => [
    ['route' => 'reports.index', 'label' => 'Reports', 'icon' => 'fa-chart-pie', 'pill' => '', 'module' => 'reports', 'actions' => ['full', 'view']],
    ['route' => 'settings.index', 'label' => 'Settings', 'icon' => 'fa-cogs', 'pill' => '', 'module' => 'reports', 'actions' => ['full', 'view']],
    // closes 'Admin' =>
    ], ]; // closes $nav

    $nav = collect($nav)
    ->map(function ($links) use ($activeRole) {
    return collect($links)->filter(function ($link) use ($activeRole) {
    $modules = $link['anyModules'] ?? [$link['module'] ?? null];

    foreach ($modules as $module) {
    if ($module && \App\Support\RolePermissionMap::roleCan($activeRole, $module, $link['actions'] ?? ['full', 'view'])) {
    return true;
    }
    }

    return false;
    })->values()->all();
    })
    ->filter(fn ($links) => count($links) > 0)
    ->all();
    @endphp

    <div class="app-shell">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.header')

            <div class="main-content-wrapper" style="flex: 1; display: flex; flex-direction: column;">
                <style>
                    .erp-flash {
                        display: flex;
                        align-items: center;
                        background: #f1f8ef;
                        border: 1px solid #d8ebd3;
                        border-radius: 10px;
                        padding: 12px 20px;
                        margin: 0 auto 24px auto;
                        position: relative;
                        overflow: hidden;
                        font-family: var(--font-main);
                        width: 100%;
                        max-width: 650px;
                    }

                    .erp-flash::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        right: 0;
                        bottom: 0;
                        left: 0;
                        background-image:
                            radial-gradient(circle at top right, rgba(255, 255, 255, 0.7) 0%, transparent 40%),
                            radial-gradient(circle at bottom right, rgba(230, 245, 228, 0.8) 0%, transparent 60%);
                        pointer-events: none;
                        z-index: 0;
                    }

                    .erp-flash::after {
                        content: '';
                        position: absolute;
                        right: 36px;
                        top: 50%;
                        transform: translateY(-50%);
                        width: 70px;
                        height: 38px;
                        background-image: radial-gradient(#cbe1c8 2px, transparent 2px);
                        background-size: 10px 10px;
                        z-index: 0;
                        opacity: 0.7;
                    }

                    .erp-flash>* {
                        position: relative;
                        z-index: 1;
                    }

                    .erp-flash-icon {
                        margin-right: 18px;
                    }

                    .flash-circle {
                        width: 36px;
                        height: 36px;
                        border-radius: 50%;
                        background: #288339;
                        color: white;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 1.1rem;
                        box-shadow: 0 0 0 4px #e3f2e1;
                    }

                    .erp-flash-divider {
                        width: 1.5px;
                        height: 38px;
                        background: #c3dec1;
                        margin-right: 18px;
                    }

                    .erp-flash-content {
                        flex: 1;
                    }

                    .flash-title {
                        font-size: 0.95rem;
                        font-weight: 800;
                        color: #154d24;
                        margin-bottom: 2px;
                    }

                    .flash-desc {
                        font-size: 0.85rem;
                        color: #435e49;
                        font-weight: 500;
                    }

                    .erp-flash-close {
                        background: transparent;
                        border: none;
                        font-size: 1.1rem;
                        color: #1a4f25;
                        cursor: pointer;
                        padding: 6px;
                        margin-left: 16px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: transform 0.2s;
                    }

                    .erp-flash-close:hover {
                        transform: scale(1.1);
                    }

                    .erp-flash.error {
                        background: #fcf1f1;
                        border-color: #f1d5d5;
                    }

                    .erp-flash.error .flash-circle {
                        background: #d93025;
                        box-shadow: 0 0 0 5px #f9e2e1;
                    }

                    .erp-flash.error .erp-flash-divider {
                        background: #eec5c5;
                    }

                    .erp-flash.error .flash-title {
                        color: #8c1e15;
                    }

                    .erp-flash.error .flash-desc {
                        color: #a6504a;
                    }

                    .erp-flash.error .erp-flash-close {
                        color: #d93025;
                    }

                    .erp-flash.error::after {
                        background-image: radial-gradient(#eccaca 2px, transparent 2px);
                    }
                </style>

                @if(session('success'))
                <div class="erp-flash success" id="flashMessage">
                    <div class="erp-flash-icon">
                        <div class="flash-circle"><i class="fa-solid fa-check"></i></div>
                    </div>
                    <div class="erp-flash-divider"></div>
                    <div class="erp-flash-content">
                        <div class="flash-title">Record Saved</div>
                        <div class="flash-desc">{{ session('success') }}</div>
                    </div>
                    <button class="erp-flash-close" onclick="document.getElementById('flashMessage').style.display='none'">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div class="erp-flash error" id="flashError">
                    <div class="erp-flash-icon">
                        <div class="flash-circle error-circle"><i class="fa-solid fa-exclamation"></i></div>
                    </div>
                    <div class="erp-flash-divider"></div>
                    <div class="erp-flash-content">
                        <div class="flash-title">Error</div>
                        <div class="flash-desc">{{ session('error') }}</div>
                    </div>
                    <button class="erp-flash-close" onclick="document.getElementById('flashError').style.display='none'">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                @endif

                @yield('content')
            </div>

            @include('partials.footer')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) {
            width: 100%;
            border-collapse: separate !important;
            border-spacing: 0;
            background: #fff;
            border: 1px solid #d5e8cf;
            overflow: hidden;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) thead th,
        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl)>tbody>tr>th,
        .dataTables_wrapper table.dataTable thead th {
            background: var(--green) !important;
            color: #fff !important;
            border-color: rgba(255, 255, 255, 0.24) !important;
            border-bottom: 0 !important;
            font-weight: 900 !important;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) thead th:first-child,
        .dataTables_wrapper table.dataTable thead th:first-child {
            border-top-left-radius: 12px;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) thead th:last-child,
        .dataTables_wrapper table.dataTable thead th:last-child {
            border-top-right-radius: 12px;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) tbody td,
        .dataTables_wrapper table.dataTable tbody td {
            border-color: #e2efde !important;
            color: #183722;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) tbody tr:nth-child(odd) td,
        .dataTables_wrapper table.dataTable tbody tr:nth-child(odd) td {
            background: #fff !important;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) tbody tr:nth-child(even) td,
        .dataTables_wrapper table.dataTable tbody tr:nth-child(even) td {
            background: #fff !important;
        }

        .main table:not(.sheet-table):not(.register-table):not(.coa-meta):not(.coa-result-table):not(.lotwise-table):not(.rpt-tbl) tbody tr:hover td,
        .dataTables_wrapper table.dataTable tbody tr:hover td {
            background: #fbfefa !important;
        }

        .table-shell,
        .table-container,
        .gran-table-wrap,
        .emp-table-wrap,
        .dp-table-wrap,
        .coa-table-wrap,
        .rpt-tbl-wrap,
        .bag-table-wrap {
            border-color: #cfe4c8 !important;
            box-shadow: 0 16px 34px rgba(22, 101, 52, 0.08);
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-color: #b9d9ae !important;
            background: #fbfefa !important;
            color: #183722 !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #16a34a !important;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.12) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--green) !important;
            border-color: var(--green) !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e7f5e4 !important;
            border-color: #cfe4c8 !important;
            color: #15803d !important;
        }

        .dataTables_wrapper {
            padding: 0;
            color: #202b24;
            font-family: var(--font-main);
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            float: none !important;
            margin: 0 !important;
            color: #747586;
            font-size: 0.84rem;
            font-weight: 600;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            white-space: nowrap;
        }

        .dataTables_wrapper .dataTables_length select {
            width: 68px !important;
            min-width: 68px;
            height: 40px;
            margin: 0 4px !important;
            padding: 6px 28px 6px 12px !important;
            border: 1px solid #dfe3ea !important;
            border-radius: 4px !important;
            background-color: #fff !important;
            color: #374151 !important;
            font-size: 0.86rem !important;
            font-weight: 600;
            box-shadow: none !important;
            appearance: auto;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: clamp(210px, 24vw, 320px) !important;
            height: 40px;
            margin-left: 0 !important;
            padding: 8px 12px !important;
            border: 1px solid #dfe3ea !important;
            border-radius: 4px !important;
            background: #fff !important;
            color: #111827 !important;
            font-size: 0.86rem !important;
            font-weight: 500;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: #77b66e !important;
            box-shadow: 0 0 0 3px rgba(28, 122, 57, 0.12) !important;
        }

        .kl-dt-top,
        .master-dt-top,
        .dataTables_wrapper>.dataTables_length,
        .dataTables_wrapper>.dataTables_filter {
            margin-bottom: 14px !important;
        }

        .kl-dt-top,
        .master-dt-top {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
            padding: 18px 22px 14px !important;
            border-bottom: 0 !important;
        }

        .kl-dt-bottom,
        .master-dt-bottom {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
            padding: 14px 22px 18px !important;
        }

        .dataTables_wrapper table.dataTable {
            margin: 0 !important;
            border: 0 !important;
            border-collapse: collapse !important;
            overflow: hidden;
        }

        .dataTables_wrapper table.dataTable thead th,
        .dataTables_wrapper table.dataTable thead td {
            background: #f6f7fb !important;
            color: #111827 !important;
            border: 0 !important;
            border-bottom: 1px solid #e7e9ef !important;
            padding: 15px 18px !important;
            font-size: 0.78rem !important;
            font-weight: 800 !important;
            letter-spacing: 0 !important;
            text-transform: uppercase;
        }

        .dataTables_scrollBody table.dataTable thead th,
        .dataTables_scrollBody table.dataTable thead td {
            padding: 0 !important;
            border: 0 !important;
            height: 0 !important;
            opacity: 0 !important;
            line-height: 0 !important;
        }

        .dataTables_wrapper table.dataTable thead th:first-child {
            border-top-left-radius: 0 !important;
        }

        .dataTables_wrapper table.dataTable thead th:last-child {
            border-top-right-radius: 0 !important;
        }

        .dataTables_wrapper table.dataTable tbody td {
            padding: 15px 18px !important;
            border-top: 0 !important;
            border-bottom: 1px solid #edf0f3 !important;
            color: #1f2937 !important;
            font-size: 0.88rem;
            background: #fff !important;
        }

        .dataTables_wrapper table.dataTable tbody tr:hover td {
            background: #fbfdf9 !important;
        }

        .dataTables_wrapper table.dataTable.no-footer {
            border-bottom: 1px solid #edf0f3 !important;
        }

        .dataTables_wrapper .dataTables_info {
            float: none !important;
            padding-top: 0 !important;
            color: #747586 !important;
            font-size: 0.84rem !important;
            font-weight: 600;
        }

        .dataTables_wrapper .dataTables_paginate {
            float: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding-top: 0 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button:active {
            min-width: 38px;
            height: 36px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            margin: 0 !important;
            padding: 0 12px !important;
            border: 1px solid transparent !important;
            border-radius: 4px !important;
            background: #f7f8fa !important;
            box-shadow: none !important;
            color: #8a8d98 !important;
            font-size: 0.84rem !important;
            font-weight: 700;
            line-height: 1 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--green) !important;
            border-color: var(--green) !important;
            color: #fff !important;
            box-shadow: 0 8px 16px rgba(28, 122, 57, 0.22) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:not(.disabled):not(.current):hover {
            background: #eef8ec !important;
            border-color: #cfe4c8 !important;
            color: var(--green) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.55;
            cursor: not-allowed !important;
            background: #f7f8fa !important;
            color: #9ca3af !important;
        }

        @media (max-width: 760px) {

            .kl-dt-top,
            .master-dt-top,
            .kl-dt-bottom,
            .master-dt-bottom {
                align-items: stretch !important;
                flex-direction: column !important;
            }

            .dataTables_wrapper .dataTables_length label,
            .dataTables_wrapper .dataTables_filter label {
                width: 100%;
                justify-content: space-between;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: min(100%, 320px) !important;
            }
        }

        .main {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 0;
            background: #f4f8f4;
        }

        .app-footer {
            margin-top: auto;
        }

        .app-footer-wrapper {
            border-top: 1px solid #e5ebe5;
        }

        .erp-loader-dots {
            position: relative;
            width: min(320px, 100%);
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .erp-loader-dot {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: var(--green);
            box-shadow: 0 0 7px rgba(28, 122, 57, 0.32);
            animation: erpLoaderDots 1.35s ease-in-out infinite;
            transform-origin: center;
        }

        .erp-loader-dot:nth-child(2) {
            animation-delay: 0.14s;
        }

        .erp-loader-dot:nth-child(3) {
            animation-delay: 0.28s;
        }

        .erp-loader-dot:nth-child(4) {
            animation-delay: 0.42s;
        }

        .erp-loader-dot:nth-child(5) {
            animation-delay: 0.56s;
        }

        .erp-loader-inline {
            min-height: 72px;
            display: inline-grid;
            place-items: center;
            color: #0f5a25;
        }

        .erp-loader-inline .erp-loader-dots {
            width: 180px;
            height: 48px;
        }

        .erp-loader-inline .erp-loader-dot {
            width: 19px;
            height: 19px;
        }

        @keyframes erpLoaderDots {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.86;
            }

            22% {
                transform: scale(1.95);
                opacity: 1;
            }

            44% {
                transform: scale(1);
                opacity: 0.86;
            }
        }

        .erp-delete-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(10, 28, 16, 0.62);
            backdrop-filter: blur(6px);
        }

        .erp-delete-modal.is-open {
            display: flex;
        }

        .erp-delete-card {
            width: min(520px, 100%);
            overflow: hidden;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 28px 70px rgba(6, 40, 18, 0.32);
            transform: translateY(8px) scale(0.98);
            animation: erpDeleteIn 0.22s ease forwards;
        }

        .erp-delete-top {
            position: relative;
            padding: 20px 20px 50px;
            background: #206d33;
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 2px, transparent 2px);
            background-size: 20px 20px;
            text-align: center;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .erp-delete-mark {
            width: 76px;
            height: 76px;
            position: absolute;
            bottom: -38px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #206d33;
            background: #ffffff;
            border: 4px solid #206d33;
        }

        .erp-delete-mark i {
            font-size: 2rem;
        }

        .erp-delete-body {
            padding: 56px 32px 32px;
            text-align: center;
        }

        .erp-delete-title {
            margin: 0;
            color: #1a3325;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .erp-delete-text {
            margin: 12px auto 24px;
            color: #667569;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .erp-delete-warning {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border-radius: 8px;
            background: #f5fbf4;
            border: 1px solid #e4f0e2;
            text-align: left;
            margin-bottom: 24px;
        }

        .erp-delete-warning i {
            color: #206d33;
            font-size: 1.4rem;
        }

        .erp-delete-warning-text {
            color: #4a5c50;
            font-size: 0.85rem;
            line-height: 1.5;
            border-left: 1px solid #cce2c9;
            padding-left: 16px;
        }

        .erp-delete-warning-text strong {
            color: #206d33;
            font-weight: 700;
            display: block;
        }

        .erp-delete-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .erp-delete-btn {
            min-height: 48px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .erp-delete-cancel {
            background: #ffffff;
            color: #206d33;
            border: 1px solid #cce2c9;
        }

        .erp-delete-cancel:hover {
            background: #f5fbf4;
            border-color: #206d33;
        }

        .erp-delete-confirm {
            background: #206d33;
            color: #ffffff;
            border: 1px solid #206d33;
        }

        .erp-delete-confirm:hover {
            background: #185427;
            border-color: #185427;
        }

        @keyframes erpDeleteIn {
            to {
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 560px) {
            .erp-delete-modal {
                padding: 14px;
            }

            .erp-delete-body {
                padding-left: 20px;
                padding-right: 20px;
            }

            .erp-delete-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="erp-delete-modal" id="erpDeleteModal" aria-hidden="true">
        <div class="erp-delete-card" role="dialog" aria-modal="true" aria-labelledby="erpDeleteTitle">
            <div class="erp-delete-top">
                <div class="erp-delete-mark">
                    <i class="fa-solid fa-trash-can"></i>
                </div>
            </div>
            <div class="erp-delete-body">
                <h2 class="erp-delete-title" id="erpDeleteTitle">Confirm Delete</h2>
                <p class="erp-delete-text" id="erpDeleteMessage">This record will be permanently removed from the system.</p>
                <div class="erp-delete-warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div class="erp-delete-warning-text">
                        Please review once before continuing.<br>
                        <strong>This action cannot be undone after confirmation.</strong>
                    </div>
                </div>
                <div class="erp-delete-actions">
                    <button type="button" class="erp-delete-btn erp-delete-cancel" id="erpDeleteCancel">
                        <i class="fa-solid fa-xmark"></i> Keep Record
                    </button>
                    <button type="button" class="erp-delete-btn erp-delete-confirm" id="erpDeleteConfirm">
                        <i class="fa-solid fa-trash-can"></i> Delete Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            function escapeAttr(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/"/g, '&quot;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
            }

            window.erpLoadingMarkup = function(label) {
                const ariaLabel = escapeAttr(label || 'Loading');
                return '<div class="erp-loader-inline">' +
                    '<div class="erp-loader-dots" role="status" aria-label="' + ariaLabel + '">' +
                    '<span class="erp-loader-dot"></span>' +
                    '<span class="erp-loader-dot"></span>' +
                    '<span class="erp-loader-dot"></span>' +
                    '<span class="erp-loader-dot"></span>' +
                    '<span class="erp-loader-dot"></span>' +
                    '</div>' +
                    '</div>';
            };

            window.erpAjaxLoadingStart = function() {};
            window.erpAjaxLoadingStop = function() {};
        })();

        (function() {
            const modal = document.getElementById('erpDeleteModal');
            const messageEl = document.getElementById('erpDeleteMessage');
            const cancelBtn = document.getElementById('erpDeleteCancel');
            const confirmBtn = document.getElementById('erpDeleteConfirm');
            let resolver = null;
            let lastFocus = null;

            function closeModal(result) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (lastFocus && typeof lastFocus.focus === 'function') {
                    lastFocus.focus();
                }
                if (resolver) {
                    resolver(result);
                    resolver = null;
                }
            }

            window.erpConfirmDelete = function(options) {
                const config = typeof options === 'string' ? {
                    message: options
                } : (options || {});
                messageEl.textContent = config.message || 'This record will be permanently removed from the system.';
                lastFocus = document.activeElement;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                setTimeout(() => cancelBtn.focus(), 30);

                return new Promise(function(resolve) {
                    resolver = function(result) {
                        resolve(result);
                        if (result && typeof config.onConfirm === 'function') {
                            config.onConfirm();
                        }
                        if (!result && typeof config.onCancel === 'function') {
                            config.onCancel();
                        }
                    };
                });
            };

            cancelBtn.addEventListener('click', function() {
                closeModal(false);
            });

            confirmBtn.addEventListener('click', function() {
                closeModal(true);
            });

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal(false);
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal(false);
                }
            });

            document.addEventListener('submit', function(event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;

                const methodInput = form.querySelector('input[name="_method"]');
                const spoofedMethod = methodInput ? methodInput.value.toUpperCase() : '';
                const isDeleteForm = spoofedMethod === 'DELETE' || form.method.toUpperCase() === 'DELETE';

                if (!isDeleteForm || form.dataset.erpDeleteConfirmed === '1') return;

                event.preventDefault();
                event.stopImmediatePropagation();

                window.erpConfirmDelete({
                    message: form.dataset.deleteMessage || 'This record will be permanently removed from the system.'
                }).then(function(confirmed) {
                    if (!confirmed) return;
                    form.dataset.erpDeleteConfirmed = '1';
                    HTMLFormElement.prototype.submit.call(form);
                });
            }, true);
        })();
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script>
        if ($.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
                language: {
                    search: '',
                    searchPlaceholder: 'Search records...',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    paginate: {
                        previous: '<i class="fa-solid fa-chevron-left" style="font-size:0.6rem; margin-right:4px;"></i> Previous',
                        next: 'Next <i class="fa-solid fa-chevron-right" style="font-size:0.6rem; margin-left:4px;"></i>'
                    }
                }
            });

            $(document).ready(function() {
                setTimeout(function() {
                    $('.kl-table').each(function() {
                        if (!$.fn.DataTable.isDataTable(this)) {
                            $(this).DataTable({
                                responsive: true,
                                paging: true,
                                autoWidth: false,
                                searching: true,
                                ordering: true,
                                info: true,
                                lengthChange: true,
                                dom: '<"kl-dt-top"lf>rt<"kl-dt-bottom"ip>',
                            });
                        }
                    });
                }, 100);
            });
        }
    </script>
    @yield('scripts')
</body>

</html>