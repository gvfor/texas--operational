<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin</title>

    <!-- Styles -->
    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.png') }}">
    <link href="{{ asset('admin/vendor/bootstrap-select/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vendor/owl-carousel/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @stack('page-styles')
    
    <style>
        /* DataTables UI Fixes - Refined Layout */
        .dataTables_wrapper {
            padding: 10px 0;
            width: 100%;
        }

        /* Top Controls: Length & Filter on Left */
        .dt-controls-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_length {
            margin-bottom: 0;
        }

        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 0;
            text-align: left;
        }

        .dataTables_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            color: #374151;
            margin: 0;
        }

        /* Search Input Styling */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d1d5db !important;
            border-radius: 8px !important;
            padding: 8px 16px !important;
            height: 42px !important; /* Bigger Height */
            min-width: 300px !important; /* Bigger Width */
            background-color: #fff !important;
            color: #1f2937 !important;
            font-size: 14px !important;
            box-shadow: none !important;
            outline: none !important;
            display: inline-block !important;
            margin-left: 0 !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #886CC0 !important;
            box-shadow: 0 0 0 3px rgba(136, 108, 192, 0.1) !important;
        }

        .dataTables_wrapper .dataTables_filter input::placeholder {
            color: #9ca3af;
        }

        /* Length Select Styling */
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 6px 36px 6px 12px;
            height: 42px; /* Match Input Height */
            background-color: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        /* Clear floats overrides */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            float: none;
        }

        /* Table Styling */
        table.dataTable.no-footer {
            border-bottom: 1px solid #eee;
            margin-top: 0 !important;
        }

        table.dataTable thead th {
            border-bottom: 1px solid #eee !important;
            color: #6b7280;
            font-weight: 600;
            padding: 12px 10px;
        }

        /* Footer Layout */
        .dt-controls-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #f3f4f6;
        }

        .dataTables_wrapper .dataTables_info {
            color: #6b7280;
            font-size: 13px;
            padding-top: 0;
            margin: 0;
            float: none;
        }

        .dataTables_wrapper .dataTables_paginate {
            float: none;
            margin: 0;
        }

        /* Pagination Buttons */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 2px 12px !important; /* Slightly reduced padding */
            margin: 0 4px !important;
            border-radius: 8px !important;
            border: 1px solid transparent !important;
            background: transparent !important;
            color: #6b7280 !important;
            cursor: pointer !important;
            font-weight: 600 !important; /* Bolder */
            font-size: 14px !important; /* Slightly larger */
            min-width: 32px;
            height: 32px; /* Fixed height for consistency */
            transition: all 0.2s;
            text-decoration: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #f3f4f6 !important;
            color: #1f2937 !important;
            border-color: #e5e7eb !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background-color: #886CC0 !important;
            color: #ffffff !important; /* Explicitly white */
            border-color: #886CC0 !important;
            box-shadow: 0 2px 6px rgba(136, 108, 192, 0.25);
        }
        
        /* Mobile Responsive DataTables */
        @media (max-width: 768px) {
            .dt-controls-top {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 12px;
            }
            
            /* Make Length Menu Full Width */
            .dataTables_wrapper .dataTables_length {
                width: 100%;
            }
            
            .dataTables_wrapper .dataTables_length select {
                width: 100%;
                background-position: right 12px center; /* Ensure arrow doesn't overlap text */
            }
            
            /* Make Search Full Width */
            .dataTables_wrapper .dataTables_filter {
                width: 100%;
                text-align: left;
            }
            
            .dataTables_wrapper .dataTables_filter label {
                width: 100%;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            
            .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                min-width: 0 !important;
                margin: 0 !important;
            }

            /* Footer Controls Stacking */
            .dt-controls-bottom {
                flex-direction: column;
                gap: 15px;
                text-align: center;
                align-items: center;
            }
            
            .dataTables_wrapper .dataTables_info {
                margin-bottom: 5px;
            }
            
            /* Pagination wrapping prevention */
            .dataTables_wrapper .dataTables_paginate {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 4px;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 6px 10px !important;
                min-width: 32px;
                font-size: 12px !important;
                margin: 0 2px !important;
            }
        }
    </style>
    
    <style>
        /* Mobile Navigation Layout Fixes */
        @media (max-width: 768px) {
            /* Fix Logo/Nav Header Overlap */
            .nav-header {
                width: 120px !important;
                background: #1a1f2e !important;
                z-index: 1001 !important;
                position: fixed !important;
                top: 0 !important;
                height: 80px !important;
            }

            .nav-header .brand-logo {
                padding: 0 !important;
                justify-content: center !important;
            }

            .nav-header .brand-title,
            .nav-header .brand-subtitle,
            .nav-header .brand-text {
                display: none !important;
            }
            
            .nav-header .brand-icon {
                margin: 0 !important;
                width: 36px !important;
                height: 36px !important;
                box-shadow: none !important;
            }

            .nav-header .nav-control {
                display: flex !important;
                order: -1 !important;
                margin-right: 10px !important;
            }

            /* Fix Header Top Bar Positioning */
            .header {
                width: calc(100% - 120px) !important;
                margin-left: 120px !important;
                z-index: 1000 !important;
                position: fixed !important;
                top: 0 !important;
                height: 80px !important;
                background: #fff !important;
            }
            
            /* Force Sidebar Toggle Visibility */
            #mobileSidebarToggle {
                display: block !important;
                color: #886CC0 !important; /* Theme purple */
                z-index: 100 !important;
                cursor: pointer;
            }
            
            #mobileSidebarToggle i {
                font-size: 24px !important;
            }
            
            
            /* Ensure Content pushes down */
            .content-body {
                margin-left: 0 !important;
                padding-top: 80px !important;
            }
            
            /* Sidebar Positioning below header */
            .dlabnav {
                position: fixed !important;
                top: 80px !important;
                height: calc(100vh - 80px) !important;
                width: 280px !important; /* Fixed width for mobile sidebar */
                z-index: 999 !important; /* Below header */
                left: -300px !important; /* Completely hide off-screen */
                transition: left 0.3s ease !important;
                background: #fff; /* Ensure contrast */
                overflow-y: auto;
            }
            
            .dlabnav.show {
                left: 0 !important; /* Slide in */
            }
        }
    </style>
    
    <style>
        /* General Mobile Layout Adjustments */
        @media (max-width: 768px) {
            body {
                overflow-x: hidden; /* Prevent horizontal scroll on main body */
            }

            .container-fluid {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
            
            /* Card Mobile Tweaks */
            .card {
                margin-bottom: 1rem !important;
                border-radius: 12px !important;
                box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            }
            
            .card-header {
                padding: 1rem !important;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 10px;
            }
            
            .card-header .card-title {
                margin-bottom: 0;
            }
            
            .card-body {
                padding: 1rem !important;
            }
            
            /* Better Touch Targets */
            .btn, .form-control, .form-select, .page-link {
                min-height: 44px; /* Minimum 44px for touch */
            }
            
            /* Table Responsive Wrapper - Ensure scrolling */
            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-bottom: 1rem;
                border-radius: 8px;
            }
            
            /* Table Font Scaling */
            .table td, .table th {
                font-size: 0.85rem;
                white-space: nowrap; /* Prevent awkward wrapping in cells, force scroll */
                padding: 0.75rem !important;
                vertical-align: middle;
            }
            
            /* Hide non-essential elements if needed, or adjust */
            .dlabnav {
                position: fixed;
                height: 100%;
                z-index: 1000;
            }
        }
    </style>
</head>

<body>
<div id="main-wrapper">

    {{-- Mobile Overlay for Sidebar --}}
    <div class="dlabnav-overlay"></div>

    {{-- Top Logo / Nav Header --}}
    @include('partials.nav-header')

    {{-- Top Bar --}}
    @include('partials.header')

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Main Content --}}
    <div class="content-body">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    {{-- Footer --}}
    @include('partials.footer')

</div>

<!-- Scripts -->
<script src="{{ asset('admin/vendor/global/global.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('admin/vendor/owl-carousel/owl.carousel.js') }}"></script>
<script src="{{ asset('admin/js/custom.min.js') }}"></script>
<script src="{{ asset('admin/js/dlabnav-init.js') }}"></script>

<!-- Mobile-specific JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('mobileSidebarToggle');
        const sidebar = document.querySelector('.dlabnav');
        const overlay = document.querySelector('.dlabnav-overlay');
        
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('show');
                overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
            });
            
            // Close sidebar when clicking overlay
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.style.display = 'none';
                });
            }
            
            // Close sidebar when clicking a link (on mobile)
            if (window.innerWidth < 768) {
                const sidebarLinks = sidebar.querySelectorAll('a');
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('show');
                        overlay.style.display = 'none';
                    });
                });
            }
        }
        
        // Better mobile table scrolling
        const tables = document.querySelectorAll('.table-responsive');
        tables.forEach(table => {
            table.style.overflowX = 'auto';
            table.style.WebkitOverflowScrolling = 'touch';
        });
        
        // Handle Bootstrap modal on mobile
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                document.body.style.overflow = 'hidden';
                document.body.style.paddingRight = '0';
            });
            
            modal.addEventListener('hidden.bs.modal', function() {
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            });
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.querySelector('.dlabnav');
        const overlay = document.querySelector('.dlabnav-overlay');
        
        if (window.innerWidth >= 768) {
            if (sidebar) sidebar.classList.remove('show');
            if (overlay) overlay.style.display = 'none';
        }
    });
</script>

<!-- JQuery & DataTables JS -->
<!-- Note: jQuery is assumed to be loaded by main theme (global.min.js). If not, we might need it back. -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Wait for jQuery to be available
        var checkJquery = setInterval(function() {
            if (window.jQuery) {
                clearInterval(checkJquery);
                var $ = window.jQuery;
                
                // Initialize DataTables
                $('.datatable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    autoWidth: false,
                    order: [[0, 'desc']], // Default sort: First column descending (Latest First)
                    language: {
                        search: "",
                        searchPlaceholder: "Search...",
                        lengthMenu: "Show _MENU_",
                        paginate: {
                            next: '<i class="fas fa-chevron-right"></i>',
                            previous: '<i class="fas fa-chevron-left"></i>'
                        },
                        zeroRecords: "No matching records found",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "No records available",
                        infoFiltered: "(filtered from _MAX_ total records)"
                    },
                    // Custom DOM Layout using Flexbox
                    // Top: <div class="dt-controls-top"> Length + Filter </div>
                    // Middle: Table
                    // Bottom: <div class="dt-controls-bottom"> Info + Pagination </div>
                    dom: '<"dt-controls-top"lf>rt<"dt-controls-bottom"ip>',
                    drawCallback: function() {
                        // Ensure inputs have form-control class for generic styling if needed
                        $('.dataTables_filter input').addClass('form-control');
                    }
                });
            }
        }, 100);
    });
</script>

@stack('page-scripts')

</body>
</html>