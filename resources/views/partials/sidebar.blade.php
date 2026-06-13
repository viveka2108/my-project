<aside class="sidebar offcanvas-lg offcanvas-start" id="sidebarMenu" tabindex="-1">

    @php
        $globalSetting = \App\Models\Setting::where('status', 'Active')->first();
        $brandName = $globalSetting && $globalSetting->company_name ? $globalSetting->company_name : 'Austro Carbon';
        $brandLogo = $globalSetting && $globalSetting->logo_image ? asset($globalSetting->logo_image) : asset('images/image.png');
    @endphp
    <div class="sb-brand d-flex align-items-center">
        <div class="sb-brand-logo">
            <img src="{{ $brandLogo }}" alt="{{ $brandName }} Logo">
        </div>
        <div class="sb-brand-text">
            <div class="sb-brand-name">{{ $brandName }}</div>
            <div class="sb-brand-sub">ERP Management System</div>
        </div>
        <button class="collapse-btn d-none d-lg-flex">
            <i class="fa-solid fa-angles-left"></i>
        </button>
        <button type="button" class="collapse-btn d-lg-none ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <style>
        /* ══════════════════════════════════════════
           SIDEBAR – Premium Redesign
        ══════════════════════════════════════════ */

        /* BRAND HEADER */
        .sb-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 14px;
            background: var(--green);
            /* Dark green matching image */
            border-radius: 16px 16px 40px 16px;
            margin-bottom: 24px;
            position: relative;
            box-shadow: 0 6px 16px rgba(11, 94, 43, 0.2);
        }

        .sb-brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .sb-brand-logo img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .sb-brand-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            flex: 1;
        }

        .sb-brand-name {
            font-size: 0.9rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            white-space: normal;
        }

        .sb-brand-sub {
            font-size: 0.6rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .collapse-btn {
            margin-left: auto;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #ffffff;
            border: none;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            font-size: 0.75rem;
            transition: transform 0.2s;
        }

        .collapse-btn:hover {
            transform: scale(1.05);
        }

        /* NAV GROUP */
        .nav-group {
            margin-bottom: 24px;
        }

        .nav-label {
            margin: 0 0 10px 10px;
            font-size: 0.7rem;
            font-weight: 700;
            color: #7a8b80;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* NAV LINK */
        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            margin-bottom: 8px;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
        }

        .nav-link-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f0f7f2;
            color: var(--green);
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .nav-link-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #2d3748;
            transition: color 0.3s;
        }

        .nav-arrow {
            font-size: 0.8rem;
            color: #a0aec0;
            transition: transform 0.3s ease;
        }

        /* ACTIVE & HOVER STATES */
        .nav-link.active,
        .nav-link:hover {
            background: var(--green);
            box-shadow: 0 4px 15px rgba(11, 94, 43, 0.25);
            transform: translateY(-1px);
        }

        .nav-link.active .nav-link-text,
        .nav-link:hover .nav-link-text {
            color: #ffffff;
            font-weight: 700;
        }

        .nav-link.active .icon-box,
        .nav-link:hover .icon-box {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .nav-link.active .nav-arrow,
        .nav-link:hover .nav-arrow {
            color: #ffffff;
        }

        /* The white indicator pill on the left */
        .nav-link.active::before,
        .nav-link:hover::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 60%;
            background: #ffffff;
            border-radius: 0 6px 6px 0;
        }

        /* SUBMENU */
        .nav-submenu {
            display: none;
            flex-direction: column;
            gap: 4px;
            margin-top: 4px;
            margin-bottom: 8px;
            padding-left: 10px;
            border-left: 2px solid rgba(11, 94, 43, 0.1);
            margin-left: 20px;
        }

        .nav-submenu.open {
            display: flex;
        }

        .nav-sub-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #4a5568;
            background: transparent;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-sub-link i {
            font-size: 0.8rem;
            width: 20px;
            text-align: center;
            color: #7a8b80;
        }

        .nav-sub-link:hover,
        .nav-sub-link.active {
            background: #ffffff;
            color: var(--green);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .nav-sub-link.active i,
        .nav-sub-link:hover i {
            color: var(--green);
        }

        .nav-link.has-submenu.submenu-open .nav-arrow {
            transform: rotate(90deg);
        }

        /* LOGOUT CARD */
        .sb-logout {
            margin-top: 30px;
            padding-top: 16px;
            border-top: 1px dashed rgba(200, 210, 200, 0.5);
        }

        .sb-logout a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            color: #e53e3e;
            background: #fff5f5;
            transition: all 0.2s;
            text-decoration: none;
        }

        .sb-logout a:hover {
            background: #e53e3e;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.2);
        }
    </style>

    @php
    $masterItems = [

    ['key' => 'shift', 'label' => 'Shift', 'icon' => 'fa-clock'],

    ['key' => 'supplier', 'label' => 'Supplier', 'icon' => 'fa-truck-field'],
    ['key' => 'currency', 'label' => 'Currency', 'icon' => 'fa-coins'],
    ['key' => 'grade', 'label' => 'Grade', 'icon' => 'fa-layer-group'],
    ['key' => 'country', 'label' => 'Country / Region', 'icon' => 'fa-earth-americas'],

    ];
    @endphp

    @foreach ($nav as $group => $links)
    <div class="nav-group">
        <div class="nav-label">{{ $group }}</div>
        @foreach ($links as $link)
        @if($link['route'] === 'masters.index')
        {{-- MASTERS ACCORDION --}}
        <div>
            <a href="#"
                class="nav-link has-submenu {{ request()->is('masters*') ? 'active submenu-open' : '' }}"
                id="masters-toggle"
                onclick="toggleMasters(event)">
                <div class="nav-link-content">
                    <span class="icon-box">
                        <i class="fa-solid {{ $link['icon'] }}"></i>
                    </span>
                    <span class="nav-link-text">{{ $link['label'] }}</span>
                </div>
                <i class="fa-solid fa-chevron-right nav-arrow"></i>
            </a>
            <div class="nav-submenu {{ request()->is('masters*') ? 'open' : '' }}" id="masters-submenu">
                @foreach($masterItems as $mi)
                <a href="{{ route('masters.view', $mi['key']) }}" class="nav-sub-link {{ request()->is('masters/' . $mi['key'] . '*') ? 'active' : '' }}">
                    <i class="fa-solid {{ $mi['icon'] }}"></i>
                    {{ $mi['label'] }} Master
                </a>
                @endforeach
            </div>
        </div>
        @elseif(isset($link['id']) && $link['id'] === 'employees')
        {{-- EMPLOYEES ACCORDION --}}
        @php
        $canEmployees = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'employees', ['full', 'view']);
        $canRoles = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'user-management', ['full', 'view']);
        @endphp
        <div>
            <a href="#"
                class="nav-link has-submenu {{ request()->is('employees*') || request()->is('roles*') ? 'active submenu-open' : '' }}"
                id="employees-toggle"
                onclick="toggleEmployees(event)">
                <div class="nav-link-content">
                    <span class="icon-box">
                        <i class="fa-solid {{ $link['icon'] }}"></i>
                    </span>
                    <span class="nav-link-text">{{ $link['label'] }}</span>
                </div>
                <i class="fa-solid fa-chevron-right nav-arrow"></i>
            </a>
            <div class="nav-submenu {{ request()->is('employees*') || request()->is('roles*') ? 'open' : '' }}" id="employees-submenu">
                @if($canEmployees)
                <a href="{{ url('employees') }}" class="nav-sub-link">
                    <i class="fa-solid fa-users"></i> Employees
                </a>
                @endif
                @if($canRoles)
                <a href="{{ url('roles') }}" class="nav-sub-link">
                    <i class="fa-solid fa-user-shield"></i> Roles
                </a>
                @endif
            </div>
        </div>
        @else
        @php
        $isActive = false;
        if (Route::is($link['route'])) {
        if ($link['route'] === 'destone.index') {
        $wantsReceipt = isset($link['params']['tab']) && $link['params']['tab'] === 'receipt';
        $hasReceipt = request()->get('tab') === 'receipt';
        if ($wantsReceipt === $hasReceipt) {
        $isActive = true;
        }
        } elseif ($link['route'] === 'dispatch.index') {
        $wantsTab = $link['params']['tab'] ?? 'dispatch';
        $hasTab = request()->get('tab', 'dispatch');
        if ($wantsTab === $hasTab) {
        $isActive = true;
        }
        } else {
        $isActive = true;
        }
        }
        if ($link['route'] === 'grn.index' && request()->is('grn*')) {
        $isActive = true;
        }
        if ($link['route'] === 'granulation.index' && request()->is('granulation*')) {
        $isActive = true;
        }
        if ($link['route'] === 'kiln.index' && request()->is('kiln*')) {
        $isActive = true;
        }
        if ($link['route'] === 'qc.index' && request()->is('qc*')) {
        $isActive = true;
        }
        if (
        $link['route'] === 'grade.index'
        && request()->is('grade*')
        ) {
        $isActive = true;
        }
        @endphp
        <a href="{{ route($link['route'], $link['params'] ?? []) }}"
            class="nav-link {{ $isActive ? 'active' : '' }}">
            <div class="nav-link-content">
                <span class="icon-box">
                    <i class="fa-solid {{ $link['icon'] }}"></i>
                </span>
                <span class="nav-link-text">{{ $link['label'] }}</span>
            </div>
        </a>
        @endif
        @endforeach
    </div>
    @endforeach



</aside>

<script>
    function toggleMasters(e) {
        e.preventDefault();
        const toggle = document.getElementById('masters-toggle');
        const submenu = document.getElementById('masters-submenu');
        const isOpen = submenu.classList.contains('open');
        submenu.classList.toggle('open', !isOpen);
        toggle.classList.toggle('submenu-open', !isOpen);
    }

    function toggleEmployees(e) {
        e.preventDefault();
        const toggle = document.getElementById('employees-toggle');
        const submenu = document.getElementById('employees-submenu');
        const isOpen = submenu.classList.contains('open');
        submenu.classList.toggle('open', !isOpen);
        toggle.classList.toggle('submenu-open', !isOpen);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const toggleMastersEl = document.getElementById('masters-toggle');
        const submenuMasters = document.getElementById('masters-submenu');
        if (toggleMastersEl && toggleMastersEl.classList.contains('active')) {
            submenuMasters.classList.add('open');
            toggleMastersEl.classList.add('submenu-open');
        }

        const toggleEmployeesEl = document.getElementById('employees-toggle');
        const submenuEmployees = document.getElementById('employees-submenu');
        if (toggleEmployeesEl && toggleEmployeesEl.classList.contains('active')) {
            submenuEmployees.classList.add('open');
            toggleEmployeesEl.classList.add('submenu-open');
        }
    });
</script>
