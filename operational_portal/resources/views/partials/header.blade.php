<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left d-flex align-items-center">
                    <!-- Mobile sidebar toggle moved to nav-header -->
                    
                    <div class="dashboard_bar">
                        @yield('page-title', 'Dashboard')
                    </div>
                </div>
                <ul class="navbar-nav header-right">
                    <!-- Search (Desktop) -->
                    <li class="nav-item d-none d-lg-flex align-items-center me-2">
                        <div class="header-search">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search applications...">
                        </div>
                    </li>
                    
                    <!-- Mobile search icon -->
                    <li class="nav-item d-lg-none">
                        <a class="nav-link header-icon-btn" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#mobileSearchModal">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                    
                    <!-- Notifications -->
                    <li class="nav-item dropdown notification_dropdown">
                        <a class="nav-link header-icon-btn" href="javascript:void(0);" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <div class="notification-header">
                                <h6>Notifications</h6>
                                <a href="#">Mark all read</a>
                            </div>
                            <div class="notification-body">
                                <a href="#" class="notification-item unread">
                                    <div class="notification-icon bg-success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p>Payment verified for App #VIS-2024-0045</p>
                                        <span>2 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#" class="notification-item">
                                    <div class="notification-icon bg-warning">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p>New application submitted</p>
                                        <span>15 minutes ago</span>
                                    </div>
                                </a>
                                <a href="#" class="notification-item">
                                    <div class="notification-icon bg-info">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p>User account updated</p>
                                        <span>1 hour ago</span>
                                    </div>
                                </a>
                            </div>
                            <div class="notification-footer">
                                <a href="#">View all notifications</a>
                            </div>
                        </div>
                    </li>
                    
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link user-dropdown-toggle" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('admin/images/user.jpg') }}" alt="">
                                <span class="status-dot"></span>
                            </div>
                            <div class="user-info d-none d-md-block">
                                <span class="user-name">{{ Auth::user()->name }}</span>
                                <span class="user-role">{{ Auth::user()->user_type }}</span>
                            </div>
                            <i class="fas fa-chevron-down d-none d-md-block"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end user-dropdown">
                            <div class="user-dropdown-header">
                                <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('admin/images/user.jpg') }}" alt="">
                                <div>
                                    <h6>{{ Auth::user()->name }}</h6>
                                    <p>{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            <div class="user-dropdown-body">
                                <a href="{{ route('profile.edit') }}" class="user-dropdown-item">
                                    <i class="fas fa-user"></i> My Profile
                                </a>
                            </div>
                            <div class="user-dropdown-footer">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="logout-btn">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>

<!-- Mobile Search Modal -->
<div class="modal fade" id="mobileSearchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Search</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search applications...">
                    <button class="btn btn-primary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Header Base */
    .header {
        background: #fff;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border-bottom: 1px solid #f0f0f0;
    }

    .header-content {
        padding: 0 20px;
    }

    .dashboard_bar {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }

    /* Search Box */
    .header-search {
        display: flex;
        align-items: center;
        background: #f5f6fa;
        border-radius: 8px;
        padding: 8px 14px;
        width: 260px;
        transition: all 0.2s;
    }

    .header-search:focus-within {
        background: #fff;
        box-shadow: 0 0 0 2px rgba(136, 108, 192, 0.2);
    }

    .header-search i {
        color: #9ca3af;
        font-size: 14px;
        margin-right: 10px;
    }

    .header-search input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 13px;
        color: #374151;
        width: 100%;
    }

    .header-search input::placeholder {
        color: #9ca3af;
    }

    /* Icon Button */
    .header-icon-btn {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f6fa;
        border-radius: 10px;
        color: #6b7280;
        font-size: 16px;
        position: relative;
        transition: all 0.2s;
    }

    .header-icon-btn:hover {
        background: #ede9fe;
        color: #886CC0;
    }

    .notification-badge {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 16px;
        height: 16px;
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: #fff;
        font-size: 9px;
        font-weight: 600;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Notification Dropdown */
    .notification-dropdown {
        width: 320px;
        padding: 0;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.12);
        border-radius: 12px;
        overflow: hidden;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
    }

    .notification-header h6 {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    .notification-header a {
        color: rgba(255,255,255,0.8);
        font-size: 11px;
        text-decoration: none;
    }

    .notification-header a:hover {
        color: #fff;
    }

    .notification-body {
        max-height: 280px;
        overflow-y: auto;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 16px;
        text-decoration: none;
        border-bottom: 1px solid #f3f4f6;
        transition: background 0.15s;
    }

    .notification-item:hover {
        background: #f9fafb;
    }

    .notification-item.unread {
        background: #faf5ff;
    }

    .notification-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        flex-shrink: 0;
    }

    .notification-icon.bg-success { background: linear-gradient(135deg, #10b981, #34d399); }
    .notification-icon.bg-warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .notification-icon.bg-info { background: linear-gradient(135deg, #3b82f6, #60a5fa); }

    .notification-content p {
        font-size: 13px;
        color: #374151;
        margin: 0 0 2px 0;
        line-height: 1.4;
    }

    .notification-content span {
        font-size: 11px;
        color: #9ca3af;
    }

    .notification-footer {
        padding: 10px 16px;
        text-align: center;
        border-top: 1px solid #f3f4f6;
    }

    .notification-footer a {
        font-size: 12px;
        color: #886CC0;
        text-decoration: none;
        font-weight: 500;
    }

    .notification-footer a:hover {
        text-decoration: underline;
    }

    /* User Dropdown */
    .user-dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 10px;
        border-radius: 10px;
        transition: background 0.2s;
    }

    .user-dropdown-toggle:hover {
        background: #f5f6fa;
    }

    .user-avatar {
        position: relative;
        width: 36px;
        height: 36px;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 10px;
        object-fit: cover;
    }

    .user-avatar .status-dot {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 10px;
        height: 10px;
        background: #10b981;
        border: 2px solid #fff;
        border-radius: 50%;
    }

    .user-info {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-size: 13px;
        font-weight: 600;
        color: #1f2937;
        line-height: 1.2;
    }

    .user-role {
        font-size: 11px;
        color: #9ca3af;
    }

    .user-dropdown-toggle i {
        font-size: 10px;
        color: #9ca3af;
    }

    .user-dropdown {
        width: 240px;
        padding: 0;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.12);
        border-radius: 12px;
        overflow: hidden;
    }

    .user-dropdown-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
    }

    .user-dropdown-header img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 2px solid rgba(255,255,255,0.3);
    }

    .user-dropdown-header h6 {
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        margin: 0 0 2px 0;
    }

    .user-dropdown-header p {
        color: rgba(255,255,255,0.7);
        font-size: 11px;
        margin: 0;
    }

    .user-dropdown-body {
        padding: 8px;
    }

    .user-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 8px;
        color: #374151;
        text-decoration: none;
        font-size: 13px;
        transition: background 0.15s;
    }

    .user-dropdown-item:hover {
        background: #f5f6fa;
        color: #886CC0;
    }

    .user-dropdown-item i {
        width: 16px;
        color: #9ca3af;
    }

    .user-dropdown-footer {
        padding: 8px;
        border-top: 1px solid #f3f4f6;
    }

    .logout-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px;
        background: #fef2f2;
        border: none;
        border-radius: 8px;
        color: #dc2626;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.2s;
    }

    .logout-btn:hover {
        background: #fee2e2;
    }

    /* Mobile Adjustments */
    @media (max-width: 767px) {
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            padding: 8px 6px;
        }
        
        .header-right {
            gap: 4px;
        }
        
        .header-right .nav-item {
            margin: 0 !important;
        }
        
        .dashboard_bar {
            display: none;
            font-size: 14px;
        }

        .header-icon-btn {
            width: 32px;
            height: 32px;
            font-size: 13px;
        }
        
        .user-dropdown-toggle {
            padding: 2px 4px;
        }
        
        .user-avatar {
            width: 30px;
            height: 30px;
        }

        .notification-dropdown {
            width: calc(100vw - 24px);
            max-width: 360px;
        }
    }
</style>