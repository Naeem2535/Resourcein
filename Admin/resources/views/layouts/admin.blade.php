<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <style>
        body { background: #f7faff; }
        .custom-sidebar {
            min-height: 100vh;
            background: #fff;
            box-shadow: 0 2px 16px #bbaef910, 0 1px 0 #f9f7ff;
            width: 74px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .sidebar-logo {
            margin: 16px 0 14px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-menu {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 1px;
        }
        .sidebar-link {
            width: 97%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #607089;
            padding: 8px 0 4px 0;
            border-radius: 12px;
            transition: background 0.15s, color 0.14s;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .sidebar-link.active, .sidebar-link:hover {
            background: #f1ecfc;
            color: #865fff !important;
            box-shadow: 0 2px 8px #bbaef920;
        }
        .sidebar-icon {
            display: block;
            font-size: 1.23rem;
            margin-bottom: 3px;
        }
        .sidebar-label {
            font-size: 0.86rem;
            font-weight: 500;
        }
        .dashboard-main {
            padding-left: 24px !important;
            padding-right: 24px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            max-width: initial !important;
            width: 100%;
        }
        @media (max-width: 900px) {
            .dashboard-main { padding-left: 7px !important; padding-right: 7px !important; }
        }
    </style>
    @yield('head-extra')
</head>
<body>
<div class="container-fluid">
    <div class="row flex-nowrap">
        <nav class="col-auto px-0 custom-sidebar">
            <div class="sidebar-logo">
                <!-- SVG or img logo -->
                <svg height="28" width="28" fill="#865fff" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="27" stroke="#865fff" stroke-width="4" fill="none"/><circle cx="30" cy="30" r="10" stroke="#865fff" stroke-width="3" fill="none"/><circle cx="30" cy="30" r="3" fill="#865fff"/><rect x="28" y="15" width="4" height="18" fill="#865fff" rx="2"/></svg>
            </div>
            <div class="sidebar-menu">
                <a class="sidebar-link @if(request()->is('admin/dashboard')) active @endif" href="/admin/dashboard">
                    <span class="sidebar-icon">&#128202;</span>
                    <span class="sidebar-label">Dashboard</span>
                </a>
                <a class="sidebar-link @if(request()->is('admin/employees*')) active @endif" href="/admin/employees">
                    <span class="sidebar-icon">&#128101;</span>
                    <span class="sidebar-label">People</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon">&#128179;</span>
                    <span class="sidebar-label">Payroll</span>
                </a>
                <a class="sidebar-link @if(request()->is('admin/attendance*')) active @endif" href="/admin/attendance">
                    <span class="sidebar-icon">&#128197;</span>
                    <span class="sidebar-label">Attendance</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon">&#10067;</span>
                    <span class="sidebar-label">Requests</span>
                </a>
            </div>
        </nav>
        <main class="col dashboard-main ps-0 ms-0 mx-auto">
            <div class="topbar d-flex justify-content-between align-items-center p-3">
                <h4 class="m-0">@yield('page-title', 'Dashboard')</h4>
                <div>
                    <span class="me-3 fw-bold text-primary">Admin</span>
                    <img src="https://i.pravatar.cc/40?img=1" class="rounded-circle" alt="Admin" width="32">
                </div>
            </div>
            <div class="py-3">
                @yield('content')
            </div>
        </main>
    </div>
</div>
<!-- jQuery and Slick Slider JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
@yield('body-extra')
</body>
</html>
