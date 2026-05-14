<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
      <link rel="icon" type="image/png" href="{{ asset('images.jpg') }}">
    <title>@yield('title', 'SMS') — SME Sales System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e2a3a;
            --sidebar-text: #a9b7c6;
            --sidebar-active: #ffffff;
            --sidebar-active-bg: #0d6efd;
            --topbar-height: 60px;
        }

        body {
            background: #f0f2f5;
            font-size: 14px;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;
            overflow: hidden;
 overflow-y: hidden;
            transition: all .3s;
        }

        #sidebar .brand {
            padding: 18px 20px;
            background: #151e2b;
            border-bottom: 1px solid #2d3f54;
        }

        #sidebar .brand h5 {
            color: #fff;
            margin: 0;
            font-weight: 700;
        }

        #sidebar .brand small {
            color: #6c8ea0;
            font-size: 11px;
        }

        #sidebar .nav-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #4a6070;
            padding: 10px 20px 4px;
            text-transform: uppercase;
        }

        #sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 8px 20px;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            line-height: 1.2;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            color: var(--sidebar-active);
            background: var(--sidebar-active-bg);
        }

        #sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        /* SCROLLABLE SIDEBAR SYSTEM */
#sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--sidebar-bg);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;

    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* BRAND stays fixed at top */
#sidebar .brand {
    flex-shrink: 0;
}

/* MENU becomes scrollable */
.sidebar-menu {
    flex: 1;
    overflow-y: auto;
    padding-bottom: 20px;

    display: flex;
    flex-direction: column;

    /* optional smooth scroll */
    scrollbar-width: thin;
}

/* optional nicer scrollbar (Chrome) */
.sidebar-menu::-webkit-scrollbar {
    width: 6px;
}

.sidebar-menu::-webkit-scrollbar-thumb {
    background: #2d3f54;
    border-radius: 10px;
}

.sidebar-menu::-webkit-scrollbar-track {
    background: transparent;
}
        /* Main Content */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        #topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e0e6ed;
            display: flex;
            align-items: center;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .page-content {
            padding: 24px;
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }

        /* Tables */
        .table {
            font-size: 13px;
        }

        .table th {
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6c757d;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main-content {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<!-- Sidebar -->
<nav id="sidebar">

    <div class="brand">
        <h5><i class="bi bi-shop me-2"></i>SME Sales</h5>
        <small>Management System</small>
    </div>

    <div class="mt-2 sidebar-menu">

        <div class="nav-label">Main</div>

        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        @if(auth()->user()->hasRole(['admin','manager','cashier']))
        <a href="{{ route('pos') }}" class="nav-link {{ request()->routeIs('pos') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> Point of Sale
        </a>
        @endif

        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Sales
        </a>

        <div class="nav-label">Inventory</div>

        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Suppliers
        </a>

        <div class="nav-label">CRM</div>

        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Customers
        </a>

        <a href="{{ route('expenses.index') }}" class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i> Expenses
        </a>

        <!-- ================= PRICING ENGINE (NEW MODULE) ================= -->
        <div class="nav-label">Pricing Engine</div>

        <a href="{{ route('pricelists.index') }}" class="nav-link {{ request()->routeIs('pricelists.*') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> Pricelists
        </a>

        <a href="{{ route('customer-groups.index') }}" class="nav-link {{ request()->routeIs('customer-groups.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i> Customer Groups
        </a>

        <a href="{{ route('product-discounts.index') }}" class="nav-link {{ request()->routeIs('product-discounts.*') ? 'active' : '' }}">
            <i class="bi bi-percent"></i> Product Discounts
        </a>

        <a href="{{ route('offers.index') }}" class="nav-link {{ request()->routeIs('offers.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Offers / Promotions
        </a>

        <!-- ================= SYSTEM SETTINGS (NEW MODULE) ================= -->
        <div class="nav-label">System</div>

        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> System Settings
        </a>

        @if(auth()->user()->isManager())
        <div class="nav-label">Reports</div>

        <a href="{{ route('reports.daily') }}" class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}">
            <i class="bi bi-calendar-day"></i> Daily Report
        </a>

        <a href="{{ route('reports.monthly') }}" class="nav-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}">
            <i class="bi bi-calendar-month"></i> Monthly Report
        </a>

        <a href="{{ route('reports.profit-loss') }}" class="nav-link {{ request()->routeIs('reports.profit-loss') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i> Profit & Loss
        </a>

        <a href="{{ route('reports.top-products') }}" class="nav-link {{ request()->routeIs('reports.top-products') ? 'active' : '' }}">
            <i class="bi bi-trophy"></i> Top Products
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <div class="nav-label">Admin</div>

        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Users
        </a>

        <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
            <i class="bi bi-toggles"></i> Roles & Permissions
        </a>

        <a href="{{ route('audit.logs') }}" class="nav-link {{ request()->routeIs('audit.logs') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Audit Logs
        </a>
        @endif

    </div>
</nav>

<!-- Main Content -->
<div id="main-content">

    <div id="topbar">

        <button class="btn btn-sm btn-light me-3 d-md-none"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="flex-grow-1">
            <h6 class="mb-0 fw-semibold text-dark">
                @yield('page-title', 'Dashboard')
            </h6>
        </div>

        <div class="dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown">

                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center"
                     style="width:30px;height:30px;font-size:13px;">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

                <span class="d-none d-md-inline">
                    {{ auth()->user()->name }}
                </span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li>
                    <h6 class="dropdown-header">
                        {{ ucfirst(auth()->user()->role) }}
                    </h6>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>

    <div class="page-content">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>