<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7faff;
        }
        .sidebar {
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
        }
        .sidebar .nav-link.active {
            background: #2253f4;
            color: #fff !important;
        }
        .sidebar .nav-link {
            color: #2253f4;
            font-weight: 500;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar p-0">
            <div class="position-sticky">
                <ul class="nav flex-column pt-4">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('admin/dashboard')) active @endif" href="/admin/dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('admin/employees*')) active @endif" href="/admin/employees">Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('admin/attendance*')) active @endif" href="/admin/attendance">Attendance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->is('admin/leaves*')) active @endif" href="/admin/leaves">Leaves</a>
                    </li>
                </ul>
            </div>
        </nav>
        <main class="col-md-10 ms-sm-auto px-md-4">
            <div class="topbar d-flex justify-content-between align-items-center p-3">
                <h4 class="m-0">@yield('page-title', 'Dashboard')</h4>
                <div>
                    <span class="me-3 fw-bold text-primary">Admin</span>
                    <img src="https://i.pravatar.cc/40?img=1" class="rounded-circle" alt="Admin" width="38">
                </div>
            </div>
            <div class="py-4">
                @yield('content')
            </div>
        </main>
    </div>
</div>
</body>
</html>


