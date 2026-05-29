<div class="dlabnav">
    <div class="dlabnav-scroll">
        
        {{-- 1. FETCH PERMISSIONS & ROLES --}}
        @php
            $user = auth()->user();
            $role = $user->user_type; // 'Admin', 'Operations', or 'Accounts'
            $perms = $user->permissions ?? []; // The checkboxes you selected (e.g. ['visas', 'vfs'])
            
            // Helper Booleans for cleaner @if statements
            $isAdmin    = $role === 'Admin';
            $isAccounts = $role === 'Accounts';
            $isOps      = $role === 'Operations';
            
            // Current route for active state
            $currentRoute = request()->route() ? request()->route()->getName() : '';
        @endphp

        {{-- Custom Sidebar Styles --}}
        <style>
            .dlabnav {
                background: linear-gradient(180deg, #1a1f2e 0%, #252b3b 100%);
            }
            
            .dlabnav .metismenu > li {
                margin: 2px 8px;
                padding-right: 0;
            }
            
            .dlabnav .metismenu > li > a {
                padding: 10px 14px;
                border-radius: 8px;
                color: #a8b3c5;
                font-size: 13px;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 12px;
                transition: all 0.2s ease;
            }
            
            .dlabnav .metismenu > li > a i {
                width: 20px;
                height: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6b7a94;
                margin-right: 0;
            }
            
            .dlabnav .metismenu > li > a:hover,
            .dlabnav .metismenu > li.mm-active > a {
                background: rgba(136, 108, 192, 0.15);
                color: #fff;
            }
            
            .dlabnav .metismenu > li > a:hover i,
            .dlabnav .metismenu > li.mm-active > a i {
                color: #886CC0;
            }
            
            .dlabnav .metismenu > li.mm-active > a {
                background: linear-gradient(135deg, rgba(136, 108, 192, 0.2) 0%, rgba(136, 108, 192, 0.1) 100%);
                border-left: 3px solid #886CC0;
                margin-left: -3px;
            }
            
            /* Section Labels */
            .sidebar-section {
                padding: 16px 14px 6px 14px;
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1.2px;
                color: #4a5568;
                margin-top: 8px;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .sidebar-section::after {
                content: '';
                flex: 1;
                height: 1px;
                background: linear-gradient(90deg, #3d4556 0%, transparent 100%);
            }
            
            /* Submenu Styles */
            .dlabnav .metismenu ul {
                padding: 4px 0 4px 20px;
            }
            
            .dlabnav .metismenu ul a {
                padding: 8px 14px;
                font-size: 12px;
                color: #8a96a8;
                border-radius: 6px;
                display: block;
                transition: all 0.15s;
            }
            
            .dlabnav .metismenu ul a:hover {
                color: #fff;
                background: rgba(255,255,255,0.05);
                padding-left: 18px;
            }
            
            .dlabnav .metismenu ul li {
                margin: 2px 0;
            }
            
            /* Arrow indicator */
            .dlabnav .metismenu > li > a.has-arrow::after {
                border-color: #6b7a94;
                right: 14px;
            }
            
            .dlabnav .metismenu > li > a.has-arrow:hover::after {
                border-color: #886CC0;
            }
            
            /* Profile Section */
            .sidebar-profile {
                margin: 16px 12px 8px;
                padding: 12px;
                background: rgba(255,255,255,0.03);
                border-radius: 10px;
                border: 1px solid rgba(255,255,255,0.05);
            }
            
            .sidebar-profile .profile-avatar {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                object-fit: cover;
                border: 2px solid rgba(136, 108, 192, 0.4);
            }
            
            .sidebar-profile .profile-name {
                font-size: 13px;
                font-weight: 600;
                color: #e2e8f0;
                margin: 0;
                line-height: 1.3;
            }
            
            .sidebar-profile .profile-email {
                font-size: 11px;
                color: #64748b;
                margin: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                max-width: 140px;
            }
            
            /* Footer */
            .sidebar-footer {
                padding: 12px;
                text-align: center;
                border-top: 1px solid rgba(255,255,255,0.05);
                margin-top: 8px;
            }
            
            .sidebar-footer p {
                font-size: 10px;
                color: #4a5568;
                margin: 0;
                line-height: 1.5;
            }
            
            .sidebar-footer .brand {
                color: #886CC0;
                font-weight: 600;
            }
            
            /* Scrollbar */
            .dlabnav-scroll::-webkit-scrollbar {
                width: 4px;
            }
            
            .dlabnav-scroll::-webkit-scrollbar-track {
                background: transparent;
            }
            
            .dlabnav-scroll::-webkit-scrollbar-thumb {
                background: rgba(136, 108, 192, 0.3);
                border-radius: 4px;
            }
            
            .dlabnav-scroll::-webkit-scrollbar-thumb:hover {
                background: rgba(136, 108, 192, 0.5);
            }
        </style>

        <ul class="metismenu" id="menu">
            
            {{-- DASHBOARD (Everyone sees this) --}}
            <li class="{{ $currentRoute == 'admin.dashboard' ? 'mm-active' : '' }}">
                <a href="{{ url('/admin/dashboard') }}">
                    <i class="fas fa-th-large"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- =================================================== --}}
            {{-- OPERATIONS SECTION (Only Admin & Operations) --}}
            {{-- =================================================== --}}
            @if($isAdmin || $isOps)
                <li class="sidebar-section">Operations</li>

                {{-- VISAS MODULE --}}
                @if($isAdmin || ($isOps && in_array('visas', $perms)))
                    <li class="{{ str_contains($currentRoute, 'visas') ? 'mm-active' : '' }}">
                        <a href="javascript:void(0);" class="has-arrow" aria-expanded="false">
                            <i class="fas fa-passport"></i>
                            <span class="nav-text">Visas</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('admin.visas.index') }}">Web Applications</a></li>
                            <li><a href="{{ route('admin.sales-visas.index') }}">Sales Applications</a></li>
                        </ul>
                    </li>
                @endif




                
                {{-- VFS APPOINTMENTS --}}
                @if($isAdmin || ($isOps && in_array('vfs', $perms)))
                    <li class="{{ str_contains($currentRoute, 'vfs') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.vfs.index') }}">
                            <i class="fas fa-calendar-check"></i>
                            <span class="nav-text">VFS Appointments</span>
                        </a>
                    </li>
                @endif

                {{-- HOLIDAY PACKAGES --}}
                @if($isAdmin || ($isOps && in_array('holidays', $perms)))
                    <li class="sidebar-section">Holidays</li>
                    <li class="{{ str_contains($currentRoute, 'holidays') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.holidays.index') }}">
                            <i class="fas fa-umbrella-beach"></i>
                            <span class="nav-text">Holiday Packages</span>
                        </a>
                    </li>
                @endif
            @endif


            {{-- =================================================== --}}
            {{-- FINANCE SECTION (Only Admin & Accounts) --}}
            {{-- =================================================== --}}
            @if($isAdmin || $isAccounts)
                <li class="sidebar-section">Finance</li>

                <li>
                    <a href="#">
                        <i class="fas fa-credit-card"></i>
                        <span class="nav-text">Payments</span>
                    </a>
                </li>
            @endif


            {{-- =================================================== --}}
            {{-- ADMIN ONLY SECTIONS --}}
            {{-- =================================================== --}}
            @if($isAdmin)
                <li class="sidebar-section">Staff</li>
                <li>
                    <a href="#">
                        <i class="fas fa-user-friends"></i>
                        <span class="nav-text">Employees</span>
                    </a>
                </li>

                <li class="sidebar-section">System</li>
                <li>
                    <a href="#">
                        <i class="fas fa-sliders-h"></i>
                        <span class="nav-text">Settings</span>
                    </a>
                </li>
            @endif

        </ul>

        {{-- PROFILE FOOTER --}}
        <div class="sidebar-profile">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('admin/images/user.jpg') }}" alt="User" class="profile-avatar">
                <div style="overflow: hidden;">
                    <p class="profile-name">{{ Auth::user()->name }}</p>
                    <p class="profile-email">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>

        <div class="sidebar-footer">
            <p>© {{ date('Y') }} <span class="brand">Texas Travels</span><br>Operational Portal</p>
        </div>
    </div>
</div>