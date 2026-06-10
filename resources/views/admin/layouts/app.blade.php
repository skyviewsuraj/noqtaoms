<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::get('website_name', 'OMS') }}</title>

    {{-- Favicon --}}
    @php $favicon = \App\Models\Setting::get('favicon'); @endphp
    @if($favicon)
        <link rel="icon" href="{{ asset('storage/'.$favicon) }}">
    @endif

    {{-- Bootstrap 5 + Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- DataTables --}}
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    {{-- SweetAlert2 --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @php
        $primaryColor   = \App\Models\Setting::get('primary_color', '#4e73df');
        $secondaryColor = \App\Models\Setting::get('secondary_color', '#1cc88a');
        $sidebarColor   = \App\Models\Setting::get('sidebar_color', '#2c3e6b');
        $navbarColor    = \App\Models\Setting::get('navbar_color', '#ffffff');
    @endphp

    <style>
        :root {
            --primary:   {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
            --sidebar:   {{ $sidebarColor }};
            --navbar:    {{ $navbarColor }};
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: #f8f9fc; overflow-x: hidden; }

        /* Sidebar */
        #sidebar {
            width: 250px; min-height: 100vh; background: var(--sidebar);
            position: fixed; top: 0; left: 0; z-index: 1040;
            transition: all 0.3s ease; box-shadow: 2px 0 10px rgba(0,0,0,.15);
        }
        #sidebar .sidebar-brand {
            padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; gap: .75rem;
        }
        #sidebar .sidebar-brand img { height: 36px; }
        #sidebar .sidebar-brand span { color: #fff; font-weight: 700; font-size: 1.05rem; }
        #sidebar .nav-link {
            color: rgba(255,255,255,.75); padding: .7rem 1.5rem;
            display: flex; align-items: center; gap: .7rem;
            border-radius: 0; transition: all .2s;
            font-size: .875rem; font-weight: 500;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: #fff; background: rgba(255,255,255,.12);
            border-right: 3px solid var(--secondary);
        }
        #sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        #sidebar .nav-section {
            padding: .5rem 1.5rem .25rem; color: rgba(255,255,255,.4);
            font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;
        }

        /* Main content */
        #main-content { margin-left: 250px; min-height: 100vh; transition: all .3s; }
        #navbar {
            background: var(--navbar); border-bottom: 1px solid #e3e6f0;
            padding: .75rem 1.5rem; position: sticky; top: 0; z-index: 1030;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        /* Cards */
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,.06); border-radius: 12px; }
        .card-header { border-bottom: 1px solid #e3e6f0; background: #fff; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .stat-card { border-left: 4px solid var(--primary) !important; }
        .stat-card.green  { border-left-color: var(--secondary) !important; }
        .stat-card.yellow { border-left-color: #f6c23e !important; }
        .stat-card.red    { border-left-color: #e74a3b !important; }
        .stat-card.cyan   { border-left-color: #36b9cc !important; }
        .stat-card .stat-icon { font-size: 2rem; opacity: .3; }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: color-mix(in srgb, var(--primary) 85%, #000); }

        /* Table */
        .table th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #5a5c69; font-weight: 600; }

        /* Breadcrumb */
        .page-header { background: #fff; padding: 1rem 1.5rem; border-bottom: 1px solid #e3e6f0; margin-bottom: 1.5rem; }
        .page-header h4 { margin: 0; font-weight: 700; color: #2c3e50; }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <div class="sidebar-brand">
        @php $logo = \App\Models\Setting::get('website_logo'); @endphp
        @if($logo)
            <img src="{{ asset('storage/'.$logo) }}" alt="Logo">
        @else
            <div style="width:36px;height:36px;background:var(--secondary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-box2 text-white"></i>
            </div>
        @endif
        <span>{{ \App\Models\Setting::get('website_name', 'OMS') }}</span>
    </div>

    <nav class="pt-2">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        @canany(['user.view'])
        <div class="nav-section mt-2">User Management</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Roles & Permissions
        </a>
        @endcanany

        @can('product.view')
        <div class="nav-section mt-2">Catalogue</div>
        <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>
        @endcan

        @can('driver.view')
        <div class="nav-section mt-2">Operations</div>
        <a href="{{ route('admin.drivers.index') }}" class="nav-link {{ request()->routeIs('admin.drivers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Drivers
        </a>
        @endcan

        @can('order.view')
        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> Orders
        </a>
        @can('order.create')
        <a href="{{ route('admin.orders.create') }}" class="nav-link {{ request()->routeIs('admin.orders.create') ? 'active' : '' }}">
            <i class="bi bi-cart-plus"></i> New Order
        </a>
        @endcan
        @endcan

        @can('report.view')
        <div class="nav-section mt-2">Reports</div>
        <a href="{{ route('admin.reports.driver-orders') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Driver Reports
        </a>
        @endcan

        @can('settings.view')
        <div class="nav-section mt-2">System</div>
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Settings
        </a>
        @endcan
    </nav>
</div>

<!-- Main Content -->
<div id="main-content">
    <!-- Navbar -->
    <div id="navbar" class="d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-light d-md-none" id="sidebar-toggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="d-none d-md-block">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-sm d-flex align-items-center gap-2 border-0 p-0" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="36" height="36">
                    <div class="text-start d-none d-sm-block">
                        <div class="fw-semibold small lh-1">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size:.7rem">{{ auth()->user()->role_name }}</div>
                    </div>
                    <i class="bi bi-chevron-down small ms-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

    <!-- Page Content -->
    <div class="container-fluid p-0">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3 mb-0" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // CSRF setup
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Sidebar toggle
    $('#sidebar-toggle').on('click', () => $('#sidebar').toggleClass('show'));

    // Generic delete handler
    $(document).on('click', '.btn-delete', function () {
        const url = $(this).data('url');
        Swal.fire({
            title: 'Are you sure?', text: 'This action cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#e74a3b', confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({ url, method: 'DELETE',
                    success: () => { Swal.fire('Deleted!', '', 'success').then(() => location.reload()); },
                    error: (xhr) => Swal.fire('Error!', xhr.responseJSON?.message ?? 'Something went wrong.', 'error')
                });
            }
        });
    });

    // Toggle status
    $(document).on('click', '.btn-toggle-status', function () {
        const url = $(this).data('url');
        $.post(url, {}, () => location.reload());
    });
</script>

@stack('scripts')
</body>
</html>
