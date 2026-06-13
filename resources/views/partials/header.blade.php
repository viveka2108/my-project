 <link rel="stylesheet" href="{{ asset('css/erp.css') }}">


 @php
 $headerTitle = trim($__env->yieldContent('header_title'));

 if ($headerTitle === '') {
 $routeName = Route::currentRouteName();
 $masterKey = request()->route('master');
 $menuTitles = [
 'admin.dashboard' => 'Dashboard',
 'grn.' => 'Granulation',
 'kiln.' => 'Kiln Log',
 'qc.' => 'Lab Test',
 'destone.' => 'Destone',
 'granulation.' => 'Granulation',
 'dispatch.grade' => 'Grade Distribution',
 'dispatch.' => 'Dispatch',
 'employees.' => 'Employees',
 'roles.' => 'Roles',
 'reports.' => 'Reports & Analytics',
 'inventory.' => 'Finished Goods Inventory',
 'workflow.' => 'Project Flow & Documentation',
 ];

 if ($masterKey) {
 $headerTitle = ucwords(str_replace('-', ' ', str_replace('_', ' ', $masterKey))) . ' Master';
 } else {
 foreach ($menuTitles as $prefix => $title) {
 if ($routeName === $prefix || str_starts_with((string) $routeName, $prefix)) {
 $headerTitle = $title;
 break;
 }
 }
 if ($routeName === 'dispatch.index' && request()->get('tab') === 'grade') {
 $headerTitle = 'Grade Distribution';
 }
 }
 }

 if ($headerTitle === '') {
 $pageTitle = trim($__env->yieldContent('title'));
 $headerTitle = $pageTitle !== '' ? trim(preg_split('/\s+[|-]\s+/', $pageTitle)[0], " -|") : 'ERP Workspace';
 }
 @endphp

 <style>
     .topbar-wrapper {
         background-color: #ffffff;
         padding: 16px 22px;
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 24px;
     }

     .topbar-left {
         display: flex;
         flex-direction: column;
         justify-content: center;
     }

     .topbar-eyebrow {
         font-size: 0.65rem;
         font-weight: 800;
         color: #27793c;
         letter-spacing: 0.08em;
         text-transform: uppercase;
         margin-bottom: 4px;
     }

     .topbar-title {
         font-size: 1.6rem;
         font-weight: 900;
         color: #1a3322;
         margin: 0;
         line-height: 1.1;
         letter-spacing: -0.01em;
     }

     .user-profile-pill {
         display: flex;
         align-items: center;
         gap: 12px;
         background: #ffffff;
         padding: 6px 16px 6px 6px;
         border-radius: 999px;
         border: 1px solid #e8f0e9;
         cursor: pointer;
         transition: all 0.2s;
     }

     .user-profile-pill:hover {
         box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
     }

     .user-avatar {
         width: 36px;
         height: 36px;
         border-radius: 50%;
         background: var(--green);
         color: white;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 1rem;
         flex-shrink: 0;
     }

     .user-info {
         display: flex;
         flex-direction: column;
         justify-content: center;
     }

     .user-name {
         font-size: 0.85rem;
         font-weight: 800;
         color: #1a3322;
         line-height: 1.1;
         margin-bottom: 2px;
     }

     .user-role {
         font-size: 0.6rem;
         font-weight: 700;
         color: #7b9980;
         text-transform: uppercase;
         letter-spacing: 0.05em;
     }

     .user-chevron {
         font-size: 0.7rem;
         color: #7b9980;
         margin-left: 8px;
     }

     .profile-dropdown-menu {
         display: none;
         position: absolute;
         top: calc(100% + 8px);
         right: 0;
         background: white;
         border: 1px solid #e8f0e9;
         border-radius: 12px;
         padding: 6px;
         box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
         min-width: 180px;
         z-index: 100;
     }

     .profile-dropdown-menu.show-dropdown {
         display: block !important;
     }

     .dropdown-item {
         display: flex;
         align-items: center;
         gap: 8px;
         padding: 10px 14px;
         color: #1a3322;
         font-size: 0.85rem;
         font-weight: 700;
         text-decoration: none;
         border-radius: 8px;
         transition: 0.2s;
     }

     .dropdown-item:hover {
         background: #f2f7f3;
         color: var(--green);
     }

     @media (max-width: 768px) {
         .topbar-title {
             font-size: 1.2rem;
         }

         .topbar-eyebrow {
             font-size: 0.55rem;
         }
     }
 </style>

 <div class="topbar-wrapper">
     <div class="d-flex align-items-center">
         <button class="btn btn-light d-lg-none me-3 border-0 shadow-sm px-3 py-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" style="border-radius: 12px; background: #f3f8f1; color: #0b5e2b;">
             <i class="fa-solid fa-bars fs-5"></i>
         </button>
         <div class="topbar-left">
             <div class="topbar-eyebrow">@yield('eyebrow', 'AUSTRO CARBON PRIVATE LIMITED')</div>
             <h1 class="topbar-title">{!! $headerTitle !!}</h1>
         </div>
     </div>

     <div style="position: relative;">
         <div class="user-profile-pill" onclick="document.getElementById('profileDropdown').classList.toggle('show-dropdown')">
             <div class="user-avatar" style="overflow: hidden;">
                 @php
                 $loggedInEmpId = session('employee_id');
                 $loggedInEmp = $loggedInEmpId ? \App\Models\Employee::find($loggedInEmpId) : null;
                 @endphp
                 @if($loggedInEmp && $loggedInEmp->profile_image)
                 <img src="{{ asset($loggedInEmp->profile_image) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
                 @else
                 <i class="fa-solid fa-user"></i>
                 @endif
             </div>
             <div class="user-info">
                 <div class="user-name">{{ session('user_name', 'Rajesh Kumar') }}</div>
                 <div class="user-role">{{ session('active_role', 'SUPER ADMIN / MD') }}</div>
             </div>

         </div>

         <div id="profileDropdown" class="profile-dropdown-menu">
             @if($loggedInEmpId)
             <a href="{{ route('profile.index') }}" class="dropdown-item">
                 <i class="fa-solid fa-user-pen" style="color: var(--green);"></i> My Profile
             </a>
             @endif
             <a href="{{ route('logout') }}" class="dropdown-item">
                 <i class="fa-solid fa-right-from-bracket" style="color: #d93025;"></i> Logout
             </a>
         </div>
     </div>
 </div>

 <script>
     // Close dropdown if clicked outside
     document.addEventListener('click', function(e) {
         if (!e.target.closest('.user-profile-pill') && !e.target.closest('#profileDropdown')) {
             const dropdown = document.getElementById('profileDropdown');
             if (dropdown && dropdown.classList.contains('show-dropdown')) {
                 dropdown.classList.remove('show-dropdown');
             }
         }
     });
 </script>