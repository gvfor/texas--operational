<div class="nav-header">
    <a href="{{ route('admin.dashboard') }}" class="brand-logo">
        <div class="brand-content" style="width: 100%; justify-content: flex-start; padding-left: 8px;">
            <img src="https://agentadmin.texastravelsbh.com/assets/images/texas-dark.png" alt="Texas Travels Logo" style="height: 42px; width: auto; max-width: 100%; object-fit: contain;">
        </div>
    </a>
    <div class="nav-control" id="mobileSidebarToggle" style="cursor: pointer;">
        <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
        </div>
    </div>

    <style>
        .nav-header {
            background: linear-gradient(135deg, #1a1f2e 0%, #252b3b 100%);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            padding: 0 16px;
        }

        .brand-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(136, 108, 192, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-control .hamburger .line {
            background: #886CC0;
        }

        /* Collapsed State */
        [data-sidebar-style="mini"] .brand-text,
        [data-sidebar-style="compact"] .brand-text {
            display: none;
        }

        [data-sidebar-style="mini"] .brand-logo,
        [data-sidebar-style="compact"] .brand-logo {
            justify-content: center;
            padding: 0;
        }

        @media (max-width: 767px) {
            .nav-header {
                display: flex !important;
                align-items: center !important;
                padding-left: 10px !important;
                justify-content: flex-start !important;
                width: 120px !important;
            }
            
            .nav-control {
                display: flex !important;
                position: static !important;
                order: -1 !important;
                margin-right: 10px !important;
                cursor: pointer !important;
            }
            
            .hamburger {
                display: block !important;
            }
            
            .hamburger .line {
                width: 18px !important;
                height: 2px !important;
                margin: 3px 0 !important;
                background: #886CC0 !important;
            }
            
            .brand-subtitle {
                display: none;
            }
            
            .brand-title {
                font-size: 14px;
            }
            
            .brand-icon {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
            
            .brand-logo {
                padding: 0 !important;
                margin-left: 0 !important;
                width: auto !important;
            }
            
            .brand-content img {
                height: 24px !important;
            }
        }
    </style>
</div>