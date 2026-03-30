<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGMS - @yield('title', 'Auto Garage Management System')</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #222638;
            --border: #2e3347;
            --accent: #f97316;
            --accent2: #fb923c;
            --text: #e2e8f0;
            --muted: #64748b;
            --success: #22c55e;
            --warning: #eab308;
            --danger: #ef4444;
            --info: #3b82f6;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; min-height:100vh; }
        a { color:inherit; text-decoration:none; }

        /* SIDEBAR */
        .sidebar {
            position:fixed; top:0; left:0; width:240px; height:100vh;
            background:var(--surface); border-right:1px solid var(--border);
            display:flex; flex-direction:column; z-index:100;
            transition: transform 0.3s;
        }
        .sidebar-logo {
            padding:24px 20px 20px;
            border-bottom:1px solid var(--border);
        }
        .sidebar-logo .logo-text {
            font-family:'Rajdhani',sans-serif; font-size:26px; font-weight:700;
            color:var(--accent); letter-spacing:2px;
        }
        .sidebar-logo .logo-sub { font-size:11px; color:var(--muted); letter-spacing:1px; text-transform:uppercase; }
        .sidebar-nav { flex:1; padding:16px 0; overflow-y:auto; }
        .nav-section { padding:8px 20px 4px; font-size:10px; color:var(--muted); text-transform:uppercase; letter-spacing:1.5px; font-weight:600; }
        .nav-item {
            display:flex; align-items:center; gap:12px;
            padding:10px 20px; font-size:14px; font-weight:500;
            color:var(--muted); transition:all 0.2s; cursor:pointer;
            border-left:3px solid transparent;
        }
        .nav-item:hover { color:var(--text); background:var(--surface2); }
        .nav-item.active { color:var(--accent); background:rgba(249,115,22,0.08); border-left-color:var(--accent); }
        .nav-item i { width:18px; text-align:center; font-size:15px; }
        .nav-item .badge {
            margin-left:auto; background:var(--accent); color:#fff;
            font-size:10px; padding:2px 7px; border-radius:10px; font-weight:600;
        }
        .sidebar-footer {
            padding:16px 20px; border-top:1px solid var(--border);
            display:flex; align-items:center; gap:12px;
        }
        .user-avatar {
            width:36px; height:36px; border-radius:50%;
            background:var(--accent); display:flex; align-items:center; justify-content:center;
            font-family:'Rajdhani',sans-serif; font-weight:700; font-size:16px; color:#fff; flex-shrink:0;
        }
        .user-info .user-name { font-size:13px; font-weight:600; }
        .user-info .user-role { font-size:11px; color:var(--muted); }
        .logout-btn { margin-left:auto; color:var(--muted); font-size:15px; }
        .logout-btn:hover { color:var(--danger); }

        /* TOPBAR */
        .topbar {
            position:fixed; top:0; left:240px; right:0; height:60px;
            background:var(--surface); border-bottom:1px solid var(--border);
            display:flex; align-items:center; justify-content:space-between;
            padding:0 28px; z-index:99;
        }
        .page-title { font-family:'Rajdhani',sans-serif; font-size:20px; font-weight:600; letter-spacing:1px; }
        .topbar-actions { display:flex; align-items:center; gap:12px; }
        .topbar-btn {
            display:flex; align-items:center; gap:8px;
            padding:8px 18px; border-radius:8px; font-size:13px; font-weight:600;
            border:none; cursor:pointer; transition:all 0.2s;
        }
        .btn-primary { background:var(--accent); color:#fff; }
        .btn-primary:hover { background:var(--accent2); }
        .btn-secondary { background:var(--surface2); color:var(--text); border:1px solid var(--border); }
        .btn-secondary:hover { border-color:var(--accent); color:var(--accent); }

        /* MAIN CONTENT */
        .main { margin-left:240px; padding-top:60px; min-height:100vh; }
        .content { padding:28px; }

        /* CARDS */
        .card {
            background:var(--surface); border:1px solid var(--border);
            border-radius:12px; overflow:hidden;
        }
        .card-header {
            padding:16px 20px; border-bottom:1px solid var(--border);
            display:flex; align-items:center; justify-content:space-between;
        }
        .card-header h3 { font-family:'Rajdhani',sans-serif; font-size:17px; font-weight:600; letter-spacing:0.5px; }
        .card-body { padding:20px; }

        /* STAT CARDS */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:24px; }
        .stat-card {
            background:var(--surface); border:1px solid var(--border);
            border-radius:12px; padding:20px; position:relative; overflow:hidden;
        }
        .stat-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:3px;
        }
        .stat-card.orange::before { background:var(--accent); }
        .stat-card.green::before  { background:var(--success); }
        .stat-card.blue::before   { background:var(--info); }
        .stat-card.red::before    { background:var(--danger); }
        .stat-icon {
            width:44px; height:44px; border-radius:10px;
            display:flex; align-items:center; justify-content:center;
            font-size:20px; margin-bottom:14px;
        }
        .stat-card.orange .stat-icon { background:rgba(249,115,22,0.15); color:var(--accent); }
        .stat-card.green  .stat-icon { background:rgba(34,197,94,0.15);  color:var(--success); }
        .stat-card.blue   .stat-icon { background:rgba(59,130,246,0.15); color:var(--info); }
        .stat-card.red    .stat-icon { background:rgba(239,68,68,0.15);  color:var(--danger); }
        .stat-value { font-family:'Rajdhani',sans-serif; font-size:32px; font-weight:700; line-height:1; }
        .stat-label { font-size:12px; color:var(--muted); margin-top:4px; text-transform:uppercase; letter-spacing:0.5px; }

        /* TABLE */
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        thead tr { border-bottom:1px solid var(--border); }
        th { padding:12px 16px; text-align:left; font-size:11px; color:var(--muted); text-transform:uppercase; letter-spacing:1px; font-weight:600; }
        td { padding:13px 16px; font-size:13.5px; border-bottom:1px solid rgba(46,51,71,0.5); }
        tbody tr:hover { background:var(--surface2); }
        tbody tr:last-child td { border-bottom:none; }

        /* BADGES */
        .badge {
            display:inline-flex; align-items:center; gap:4px;
            padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;
        }
        .badge-open        { background:rgba(59,130,246,0.15);  color:var(--info); }
        .badge-progress    { background:rgba(234,179,8,0.15);   color:var(--warning); }
        .badge-completed   { background:rgba(34,197,94,0.15);   color:var(--success); }
        .badge-closed      { background:rgba(100,116,139,0.15); color:var(--muted); }
        .badge-paid        { background:rgba(34,197,94,0.15);   color:var(--success); }
        .badge-partial     { background:rgba(234,179,8,0.15);   color:var(--warning); }
        .badge-unpaid      { background:rgba(239,68,68,0.15);   color:var(--danger); }
        .badge-regular     { background:rgba(59,130,246,0.15);  color:var(--info); }
        .badge-full        { background:rgba(249,115,22,0.15);  color:var(--accent); }

        /* FORMS */
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; }
        .form-group { display:flex; flex-direction:column; gap:6px; }
        .form-group.full { grid-column:1/-1; }
        label { font-size:12px; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; }
        input, select, textarea {
            background:var(--surface2); border:1px solid var(--border);
            color:var(--text); padding:10px 14px; border-radius:8px; font-size:14px;
            font-family:'DM Sans',sans-serif; outline:none; transition:border-color 0.2s;
            width:100%;
        }
        input:focus, select:focus, textarea:focus { border-color:var(--accent); }
        textarea { resize:vertical; min-height:80px; }
        .form-actions { display:flex; gap:12px; margin-top:8px; }

        /* ALERTS */
        .alert {
            padding:12px 16px; border-radius:8px; font-size:13.5px;
            display:flex; align-items:center; gap:10px; margin-bottom:20px;
        }
        .alert-success { background:rgba(34,197,94,0.1);  border:1px solid rgba(34,197,94,0.3);  color:var(--success); }
        .alert-danger  { background:rgba(239,68,68,0.1);  border:1px solid rgba(239,68,68,0.3);  color:var(--danger); }
        .alert-warning { background:rgba(234,179,8,0.1);  border:1px solid rgba(234,179,8,0.3);  color:var(--warning); }

        /* ACTION BUTTONS */
        .btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:7px; font-size:13px; font-weight:500; border:none; cursor:pointer; transition:all 0.2s; }
        .btn-sm { padding:5px 11px; font-size:12px; }
        .btn-orange { background:var(--accent); color:#fff; }
        .btn-orange:hover { background:var(--accent2); }
        .btn-ghost { background:transparent; color:var(--muted); border:1px solid var(--border); }
        .btn-ghost:hover { color:var(--text); border-color:var(--text); }
        .btn-danger { background:rgba(239,68,68,0.15); color:var(--danger); border:1px solid rgba(239,68,68,0.2); }
        .btn-danger:hover { background:var(--danger); color:#fff; }
        .btn-success { background:rgba(34,197,94,0.15); color:var(--success); border:1px solid rgba(34,197,94,0.2); }
        .btn-success:hover { background:var(--success); color:#fff; }

        /* SEARCH */
        .search-bar {
            display:flex; align-items:center; gap:10px;
            background:var(--surface2); border:1px solid var(--border);
            border-radius:8px; padding:8px 14px; width:280px;
        }
        .search-bar input { background:transparent; border:none; padding:0; font-size:13.5px; }
        .search-bar i { color:var(--muted); font-size:14px; }

        /* PAGINATION */
        .pagination-wrap { display:flex; justify-content:flex-end; padding:16px 20px; border-top:1px solid var(--border); }

        /* CHECKLIST */
        .checklist-item {
            display:flex; align-items:flex-start; gap:12px;
            padding:12px 0; border-bottom:1px solid var(--border);
        }
        .checklist-item:last-child { border-bottom:none; }
        .check-toggle { width:20px; height:20px; accent-color:var(--accent); cursor:pointer; margin-top:2px; flex-shrink:0; }
        .check-label { font-size:14px; font-weight:500; flex:1; }
        .check-note { flex:1; }

        /* EMPTY STATE */
        .empty-state { text-align:center; padding:60px 20px; color:var(--muted); }
        .empty-state i { font-size:48px; margin-bottom:16px; opacity:0.3; }
        .empty-state p { font-size:15px; }

        /* PRINT */
        @media print {
            .sidebar, .topbar, .no-print { display:none !important; }
            .main { margin-left:0; padding-top:0; }
            body { background:#fff; color:#000; }
            .card { border:1px solid #ddd; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-text">⚙ AGMS</div>
            <div class="logo-sub">Auto Garage Management</div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high"></i> Dashboard
            </a>

            <div class="nav-section">Service</div>
            <a href="{{ route('services.create') }}" class="nav-item {{ request()->routeIs('services.create*') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i> New Service
            </a>
            <a href="{{ route('services.index') }}" class="nav-item {{ request()->routeIs('services.index') || request()->routeIs('services.show') ? 'active' : '' }}">
                <i class="fas fa-wrench"></i> All Services
            </a>

            <div class="nav-section">Records</div>
            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Customers
            </a>
            <a href="{{ route('vehicles.index') }}" class="nav-item {{ request()->routeIs('vehicles*') ? 'active' : '' }}">
                <i class="fas fa-car"></i> Vehicles
            </a>

            <div class="nav-section">Payments</div>
            <a href="{{ route('payments.index') }}" class="nav-item {{ request()->routeIs('payments*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> Payments
            </a>

            <div class="nav-section">Reports</div>
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
            <a href="{{ route('reports.overdue') }}" class="nav-item">
                <i class="fas fa-bell"></i> Overdue Alerts
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Technician</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="Logout" style="background:none;border:none;cursor:pointer;">
                    <i class="fas fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="page-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-actions">@yield('topbar-actions')</div>
    </div>

    <!-- MAIN -->
    <main class="main">
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>