<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap');
/* Global Font Family */
html, body, input, button, select, textarea, .btn, .form-control, .fw-bold, .sidebar-label, .dashboard-main, h1, h2, h3, h4, h5, h6, span, td, th, .table, .dropdown-menu, p, div, label, a {
  font-family: 'Poppins', 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Open Sans', 'Helvetica Neue', Arial, sans-serif !important;
}

/* Heading Styles - Maximum 22px */
h1, h2, .h1, .h2 {
  font-size: 22px !important;
  font-weight: 600 !important;
  line-height: 1.4 !important;
}
h3, h4, h5, h6, .h3, .h4, .h5, .h6 {
  font-size: 18px !important;
  font-weight: 600 !important;
  line-height: 1.4 !important;
}

/* Common Data Text - Approximately 14px */
body, p, span, td, th, .table, label, .form-label, .form-control, .btn, input, select, textarea, div {
  font-size: 14px !important;
  line-height: 1.5 !important;
}

/* Modern Design Enhancements */
* {
  box-sizing: border-box;
}

/* Clean Card Styles */
.card, .stat-card, .summary-card, .attendance-card {
  border-radius: 12px !important;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04) !important;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
  border: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.card:hover, .stat-card:hover {
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1), 0 2px 6px rgba(0, 0, 0, 0.06) !important;
  transform: translateY(-2px);
}

/* Modern Button Styles */
.btn {
  border-radius: 8px !important;
  padding: 8px 20px !important;
  font-weight: 500 !important;
  transition: all 0.2s ease !important;
  border: none !important;
}

.btn-primary, .btn-purple {
  background: linear-gradient(135deg, #7d3bc5 0%, #6941b0 100%) !important;
  box-shadow: 0 4px 12px rgba(125, 59, 197, 0.3) !important;
}

.btn-primary:hover, .btn-purple:hover {
  background: linear-gradient(135deg, #6941b0 0%, #5a3599 100%) !important;
  box-shadow: 0 6px 16px rgba(125, 59, 197, 0.4) !important;
  transform: translateY(-1px);
}

.btn-success {
  background: linear-gradient(135deg, #46be7b 0%, #3aa568 100%) !important;
  box-shadow: 0 4px 12px rgba(70, 190, 123, 0.3) !important;
}

.btn-success:hover {
  background: linear-gradient(135deg, #3aa568 0%, #2e8f54 100%) !important;
  box-shadow: 0 6px 16px rgba(70, 190, 123, 0.4) !important;
  transform: translateY(-1px);
}

/* Form Input Styles */
.form-control, .form-select {
  border-radius: 8px !important;
  border: 1.5px solid #e6e2f2 !important;
  padding: 10px 14px !important;
  transition: all 0.2s ease !important;
  background: #fff !important;
}

.form-control:focus, .form-select:focus {
  border-color: #865fff !important;
  box-shadow: 0 0 0 3px rgba(134, 95, 255, 0.1) !important;
  outline: none !important;
}

/* Table Styles */
.table {
  border-radius: 10px !important;
  overflow: hidden !important;
}

.table thead th {
  background: linear-gradient(135deg, #f6f5fd 0%, #f1ecfc 100%) !important;
  border: none !important;
  font-weight: 600 !important;
  text-transform: uppercase !important;
  font-size: 12px !important;
  letter-spacing: 0.5px !important;
  color: #627b96 !important;
  padding: 16px 14px !important;
}

.table tbody tr {
  transition: all 0.2s ease !important;
  border-bottom: 1px solid #f3f1fa !important;
}

.table tbody tr:hover {
  background: #f8f6fc !important;
  transform: scale(1.01);
}

/* Badge Styles */
.badge {
  border-radius: 6px !important;
  padding: 4px 10px !important;
  font-weight: 500 !important;
  font-size: 12px !important;
}

/* Sidebar Link Hover */
.sidebar-link {
  transition: all 0.2s ease !important;
}

.sidebar-link:hover {
  transform: translateX(3px);
}

/* Modal/Panel Styles */
.modal-content, .report-sidebar-panel, .emp-sidebar-panel {
  border-radius: 16px !important;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 8px 24px rgba(0, 0, 0, 0.1) !important;
  border: 1px solid rgba(255, 255, 255, 0.8) !important;
}

/* Smooth Transitions */
* {
  transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease !important;
}

/* Ensure form inputs are editable */
input, textarea, select {
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
  cursor: text !important;
}

input:focus, textarea:focus, select:focus {
  cursor: text !important;
  outline: none !important;
}

input[type="text"]:hover,
input[type="email"]:hover,
input[type="password"]:hover,
input[type="file"]:hover,
textarea:hover {
  cursor: text !important;
}

form {
  pointer-events: auto !important;
}

/* Clean Spacing */
.container, .container-fluid {
  padding-left: 24px !important;
  padding-right: 24px !important;
}

/* Modern Scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, #865fff 0%, #7d3bc5 100%);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, #7d3bc5 0%, #6941b0 100%);
}

/* Sidebar specific */
.sidebar-label {
  font-size: 12px !important;
}

/* Table specific */
.table th, .table td {
  font-size: 14px !important;
}

/* Form elements */
.form-control, .form-select, .form-label {
  font-size: 14px !important;
}

/* Buttons */
.btn {
  font-size: 14px !important;
}
        body { 
          background: linear-gradient(135deg, #f7faff 0%, #f0f4ff 100%) !important;
          min-height: 100vh;
        }
        .custom-sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
            box-shadow: 4px 0 20px rgba(125, 59, 197, 0.08), 2px 0 8px rgba(125, 59, 197, 0.04);
            width: 74px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-right: 15px;
            border-right: 1px solid rgba(134, 95, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 100;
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
            margin-top: 6px;
        }
        .sidebar-link {
            width: 99%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #75819a;
            padding: 10px 0 4px 0;
            border-radius: 14px;
            transition: background 0.15s, color 0.14s;
            font-weight: 500;
            font-size: 0.77rem;
            background: none;
            border: none;
        }
        .sidebar-link.active, .sidebar-link:hover {
            background: linear-gradient(135deg, #f1ecfc 0%, #ede7ff 100%);
            color: #865fff !important;
            box-shadow: 0 4px 12px rgba(134, 95, 255, 0.15), 0 2px 4px rgba(134, 95, 255, 0.1);
            transform: translateX(2px);
        }
        .sidebar-icon {
            display: block;
            font-size: 1.38rem;
            margin-bottom: 3px;
        }
        .sidebar-label {
            font-size: 0.76rem;
            font-weight: 500;
            text-align:center;
        }
        .dashboard-main {
            padding-left: 24px !important;
            padding-right: 24px !important;
            /* margin-left: 15px !important; */
            margin-left: 0 !important;
            margin-right: 0 !important;
            max-width: initial !important;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        @media (max-width: 900px) {
            .dashboard-main { padding-left: 7px !important; padding-right: 7px !important; }
        }
        .top-navbar {
  background: linear-gradient(135deg, #ffffff 0%, #fafbff 100%);
  border-bottom: 1px solid rgba(134, 95, 255, 0.1);
  border-radius: 0 0 20px 20px;
  box-shadow: 0 4px 20px rgba(125, 59, 197, 0.08), 0 2px 8px rgba(125, 59, 197, 0.04);
  min-height: 50px;
  backdrop-filter: blur(10px);
  position: relative;
  z-index: 10;
}
.nav-search-icon svg { opacity: 0.66; }
.nav-flag img {
  border-radius: 7px;
  box-shadow: 0 1px 3px #e6e2f14d;
}
.nav-notif {
  display: inline-flex;
  position: relative;
  cursor: pointer;
  transition: color 0.16s;
}
.nav-notif svg {
  transition: color 0.13s, filter 0.13s;
  border-radius: 50%;
}
.nav-notif:hover svg {
  filter: drop-shadow(0 2px 8px #d6cef5) brightness(1.2);
  stroke: #8f57fb;
}
.nav-profile img {
  border: 2px solid #f3f1fa;
  transition: border 0.15s;
}
.nav-profile img:hover {
  border: 2px solid #b29aee;
}
.emp-sidebar-panel {
    position: fixed;
    left: 74px;
    top: 0;
    height: 100%;
    width: 290px;
    max-width: 92vw;
    background: #fff;
    box-shadow: 2px 0 28px #ab97e44b;
    border-radius: 0 20px 20px 0;
    z-index: 1050 !important;
    transform: translateX(-105%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.23s cubic-bezier(.57,.77,.93,.67), opacity 0.2s;
    overflow-y: auto;
    border-right: 1.5px solid #ede4f4;
}
.emp-sidebar-panel.open {
    transform: translateX(0);
    opacity: 1;
    pointer-events: auto;
}
.emp-sidebar-head {
  border-bottom: 1.2px solid #f1eafd;
  margin-bottom: 10px;
}
.emp-sidebar-scroll {
  max-height: calc(100vh - 65px);
  overflow-y: auto;
}
.emp-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #f7f4fb;
  border-radius: 7px;
  padding: 10px 8px;
  min-height: 54px;
  margin-bottom: 14px;
}
.emp-row:hover {
  background: #e9e2ff;
}
.emp-sidebar-overlay {
    position: fixed;
    z-index: 1049 !important;
    left: 0; top: 0; width: 100vw; height: 100vh;
    background: rgba(80,54,125,0.13);
    transition: opacity 0.2s;
    opacity: 0;
    pointer-events: none;
}
.emp-sidebar-overlay.show {
    opacity: 1;
    pointer-events: auto;
}
.emp-row img {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 100%;
  flex-shrink: 0;
}
.emp-info-col {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  min-width: 0;
}
.emp-name {
  font-weight: 600;
  font-size: 16px;
  color: #222;
  margin-bottom: 0;
}
.emp-role {
  font-size: 12px;
  color: #a3a2b8;
  margin-top: 2px;
  display: block;
  line-height: 1.1;
  text-align: right;
}
.report-sidebar-panel {
    position: fixed;
    left: 74px;
    top: 0;
    height: 100%;
    width: 265px;
    max-width: 88vw;
    background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
    box-shadow: 8px 0 32px rgba(125, 59, 197, 0.15), 4px 0 16px rgba(125, 59, 197, 0.08);
    border-radius: 0 24px 24px 0;
    z-index: 1060 !important;
    transform: translateX(-105%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s;
    border-right: 1px solid rgba(134, 95, 255, 0.1);
    backdrop-filter: blur(10px);
}
.report-sidebar-panel.open {
    transform: translateX(0);
    opacity: 1;
    pointer-events: auto;
}
.report-sidebar-head {
  border-bottom: 1.2px solid #f1eafd;
  margin-bottom: 10px;
}
.report-sidebar-scroll {
  max-height: calc(100vh - 65px);
  overflow-y: auto;
}
.report-item {
  border-radius: 10px;
  background: linear-gradient(135deg, #f7f5fa 0%, #f3f1fa 100%);
  cursor: pointer;
  padding: 12px 10px 12px 12px;
  font-size: 14px;
  font-weight: 500;
  color: #7b7999;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  align-items: center;
  border: 1px solid transparent;
  margin-bottom: 8px;
}
.report-item.active, .report-item:hover {
  background: linear-gradient(135deg, #ece7fa 0%, #e4dcfb 100%);
  color: #7b3bc5;
  box-shadow: 0 4px 12px rgba(125, 59, 197, 0.15), 0 2px 4px rgba(125, 59, 197, 0.1);
  transform: translateX(4px);
  border-color: rgba(134, 95, 255, 0.2);
}
.report-item-icon {
  margin-right: 8px;
}
.generate-reports-dropdown {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s;
  opacity: 0;
  margin-left: 20px;
  margin-top: 4px;
}
.generate-reports-dropdown.open {
  max-height: 500px;
  opacity: 1;
}
.generate-reports-subitem {
  border-radius: 8px;
  background: linear-gradient(135deg, #f5f3f8 0%, #f0edf5 100%);
  cursor: pointer;
  padding: 10px 8px 10px 10px;
  font-size: 13px;
  font-weight: 500;
  color: #6b6a85;
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  align-items: center;
  border: 1px solid transparent;
  margin-bottom: 6px;
  margin-left: 8px;
}
.generate-reports-subitem:hover {
  background: linear-gradient(135deg, #e8e3f0 0%, #e0d9ed 100%);
  color: #7b3bc5;
  transform: translateX(3px);
  border-color: rgba(134, 95, 255, 0.15);
}
.generate-reports-subitem-icon {
  margin-right: 8px;
  font-size: 1.1rem;
  color: #9b8fb8;
}
.generate-reports-item.active .generate-reports-item-chevron {
  transform: rotate(90deg);
}
.generate-reports-item-chevron {
  transition: transform 0.3s ease;
  margin-left: auto;
  color: #bbb;
}
.all-reports-overlay {
    position: fixed;
    left: 0; top: 0; width: 100vw; height: 100vh; z-index: 1075 !important;
    background: rgba(80,54,125,0.15);
    transition: opacity 0.22s;
    opacity:0; pointer-events:none;
}
.all-reports-overlay.open,.all-reports-overlay.show { opacity:1; pointer-events: auto; }
.all-reports-sheet {
    position: fixed;
    left: 85px;
    top: 0; height:100vh; z-index: 1080 !important;
    background: #fff;
    box-shadow: 2px 0 28px #af9bef26,0 8px 18px #c5abf52a;
    border-radius: 0 22px 22px 0;
    min-width: 1050px;
    max-width: 1225px;
    width: 78vw;
    padding: 36px 32px 18px 32px;
    overflow-y: auto;
    opacity:0; pointer-events: none;
    transform: translateX(-112%);
    transition: transform 0.33s cubic-bezier(.57,.77,.93,.67), opacity 0.24s;
}
.all-reports-sheet.open {
    opacity: 1;
    pointer-events: auto;
    transform: none;
}
.report-sheet-header {
    margin-bottom:0.6rem;
}
.table-reports {
    background: #fafbff;
    border-radius: 7px;
    overflow: hidden;
    font-size: 15px;
    border: 1.3px solid #eceaff;
}
.table-reports th {
    background:#f6f5fd; color:#627b96; font-size:14.5px; font-weight:600;
    border-bottom:1.4px solid #e6e2f2;
    padding:14px 7px 12px 12px;
}
.table-reports td {
    padding:12px 7px 11px 12px; font-size:14.5px;}
.table-reports tr:hover>td {background:#f4f1fc;}
.r-badge {padding:2px 7px;font-size:12px;font-weight:600;border-radius:6px;}
.r-badge-orange {background:#fff6e7;color:#f79a25;border:1px solid #f7e3c0;}
.r-badge-blue {background:#eef9fc;color:#20b5e0;border:1px solid #b3e5fc;}
.btn-purple {background:#7d3bc5;color:#fff;border-radius:8px;padding:6px 16px;border:0;}
.btn-purple:hover {background:#6941b0;color:#fff;}
.btn-all-selected {border:1.3px solid #cebbf6;box-shadow:0 1px 4px #d8cff45e;}
.payroll-sidebar-panel {
    position: fixed;
    left: 74px;
    top: 0;
    height: 100%;
    width: 290px;
    max-width: 92vw;
    background: #fff;
    box-shadow: 2px 0 28px #ab97e44b;
    border-radius: 0 20px 20px 0;
    z-index: 1031;
    transform: translateX(-105%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.22s cubic-bezier(.57,.77,.93,.67), opacity 0.18s;
    overflow-y: auto;
    border-right: 1.5px solid #ede4f4;
}
.payroll-sidebar-panel.open {
    transform: translateX(0);
    opacity: 1;
    pointer-events: auto;
}
.payroll-sidebar-head {
  border-bottom: 1.2px solid #f1eafd;
  margin-bottom: 10px;
}
.payroll-sidebar-scroll {
  max-height: calc(100vh - 65px);
  overflow-y: auto;
}
  .loan-adv-inter-font, .loan-adv-inter-font *,
.loan-adv-inter-font input, .loan-adv-inter-font select, .loan-adv-inter-font textarea, .loan-adv-inter-font button, .loan-adv-inter-font label, .loan-adv-inter-font span, .loan-adv-inter-font .input-group-text,
.loan-adv-inter-font option, .loan-adv-inter-font optgroup, .loan-adv-inter-font ::placeholder, .loan-adv-inter-font::-webkit-input-placeholder, .loan-adv-inter-font::-moz-placeholder, .loan-adv-inter-font:-ms-input-placeholder, .loan-adv-inter-font::-ms-input-placeholder {
  font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Open Sans', 'Helvetica Neue', Arial, sans-serif !important;
}
    font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Open Sans', 'Helvetica Neue', Arial, sans-serif !important;
  }
</style>
@yield('head-extra')
</head>
<body>
<div class="container-fluid">
    <div class="row flex-nowrap">
        <nav class="col-auto px-0 custom-sidebar">
            <div class="sidebar-logo" style="display: flex; align-items: center; justify-content: center; padding: 10px 0;">
              <!-- purple power SVG icon -->
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="16" stroke="#8B5CFF" stroke-width="3" /><line x1="20" y1="12" x2="20" y2="22" stroke="#8B5CFF" stroke-width="3" stroke-linecap="round" /><circle cx="20" cy="26" r="2.5" fill="#8B5CFF" /></svg>
            </div>
            <div class="sidebar-menu">
                <a class="sidebar-link @if(request()->is('admin/dashboard')) active @endif" href="/admin/dashboard">
                    <span class="sidebar-icon" style="color:#825fff;"><svg width="23" height="23" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span>
                    <span class="sidebar-label">Dashboard</span>
                </a>
                <a href="{{ route('admin.employees') }}" class="sidebar-link">
                    <span class="sidebar-icon">👥</span>
                    <span class="sidebar-label">People</span>
                </a>
                <a class="sidebar-link" href="#" id="openPayrollSidebar">
                    <span class="sidebar-icon">💸</span>
                    <span class="sidebar-label">Payslips</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon"><svg width="22" height="22" fill="none" stroke="#b8b7cc" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2.2"/><path d="M16 3v4M8 3v4" /></svg></span>
                    <span class="sidebar-label">Attendance</span>
                </a>
                <a class="sidebar-link" href="#" id="openRequestsSidebar">
    <span class="sidebar-icon">❓</span>
    <span class="sidebar-label">Requests</span>
</a>
                <a class="sidebar-link" href="#" id="openAssessmentSidebar">
    <span class="sidebar-icon"><svg width="22" height="22" fill="none" stroke="#b8b7cc" stroke-width="2" viewBox="0 0 24 24"><path d="M3 17v-2a4 4 0 014-4h10a4 4 0 014 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
    <span class="sidebar-label">Assessment</span>
</a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon"><svg width="22" height="22" fill="none" stroke="#b8b7cc" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="9" r="7"/><line x1="16" y1="16" x2="22" y2="22"/></svg></span>
                    <span class="sidebar-label">Recruitment</span>
                </a>
                <a class="sidebar-link" href="#" id="openReportSidebar">
                    <span class="sidebar-icon">🗒️</span>
                    <span class="sidebar-label">Report</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon"><svg width="22" height="22" fill="none" stroke="#b8b7cc" stroke-width="2" viewBox="0 0 24 24"><rect x="7" y="3" width="10" height="18" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="15" x2="17" y2="15"/></svg></span>
                    <span class="sidebar-label">System<br/>Settings</span>
                </a>
            </div>
                <!-- Requests Slide-out Sidebar -->
        <div id="requestsSidebar" class="report-sidebar-panel">
          <div class="report-sidebar-head d-flex justify-content-between align-items-center px-3 pt-3 pb-2">
            <span class="fw-bold" style="font-size:1.09rem;">Requests</span>
            <button onclick="toggleRequestsSidebar()" class="btn btn-link p-0" style="font-size:1.5rem; color:#865fff;">×</button>
          </div>
          <div class="report-sidebar-scroll px-2 pb-2">
  <div class="report-item d-flex align-items-center mb-2 leave-application-request" style="cursor:pointer;">
    <span class="report-item-icon" style="font-size:1.28rem;color:#91afff; margin-right:8px;">🏖️</span>
    <span>Leave Application</span>
    <span class="badge bg-light text-secondary ms-auto" style="font-size:12px;font-weight:500;">New</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2 leave-approval-request" style="cursor:pointer;">
    <span class="report-item-icon" style="font-size:1.28rem;color:#865fff; margin-right:8px;">✅</span>
    <span>Approval</span>
    <span class="badge bg-danger text-white ms-auto" style="font-size:12px;font-weight:500;">2</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#5d60c9; margin-right:8px;">🏡</span>
    <span>WFH Request</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#fd9a56; margin-right:8px;">⏰</span>
    <span>Attendance Regularization</span>
    <span class="badge bg-warning bg-opacity-25 text-warning ms-auto" style="font-size:12px;font-weight:500;">1 Pending</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#9db671; margin-right:8px;">💼</span>
    <span>Out On Duty</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#be74c0; margin-right:8px;">🧾</span>
    <span>Expense Claim</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2 loan-adv-request" style="cursor:pointer;">
  <span class="report-item-icon" style="font-size:1.28rem;color:#eab14b; margin-right:8px;">💰</span>
  <span>Loan/Advance Request</span>
</div>
<script>
// --- Loan/Advance Request Side Overlay ---
document.body.addEventListener('click', function(e) {
    let target = e.target;
    if(target.classList.contains('loan-adv-request') || target.closest('.loan-adv-request')) {
        openLoanAdvancePanel();
    }
});
function openLoanAdvancePanel() {
  // Remove old overlay if exists
  let old = document.getElementById('loanAdvPanelWrapper');
  if(old) old.remove();
  // Overlay
  let overlay = document.createElement('div');
  overlay.id = 'loanAdvPanelWrapper';
  overlay.style = 'position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1090 !important;background:rgba(80,54,125,0.13);transition:opacity 0.2s;display:block;';

  // Sheet
  let sheet = document.createElement('div');
  sheet.style = 'position:fixed;left:74px;top:0;height:100vh;z-index:1100 !important;background:#fff;box-shadow:2px 0 28px #af9bef26,0 8px 18px #c5abf52a;border-radius:0 22px 22px 0;min-width:825px;max-width:1060px;width:61vw;padding:38px 38px 28px 38px;overflow-y:auto;transition:transform 0.27s cubic-bezier(.57,.77,.93,.67),opacity 0.23s;opacity:1;';
  sheet.innerHTML = `
  <div class='d-flex justify-content-between align-items-center' style='margin-bottom:0.8rem;'>
    <div>
      <h2 class='mb-0 fw-bold' style='font-size:22px;color:#50516c;'>Loan & Advance Request</h2>
      <div class='text-muted mb-2' style='font-size:14px;'>Manage loan and advance requests from one place.</div>
    </div>
    <button id='loanAdvCloseBtn' class='btn btn-link p-0 ms-2' style='font-size:2rem;color:#865fff;'>&times;</button>
  </div>
  <div class='d-flex align-items-center gap-3 flex-wrap mb-4'>
    <button class='btn btn-light btn-all-selected' style='background:#e9eafd;color:#7d3bc5;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#7d3bc5;'>All</span>
    <button class='btn btn-light' style='background:#fff1d8;color:#e0af10;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#e0af10;'>Pending</span>
    <button class='btn btn-light' style='background:#ecf9ef;color:#46be7b;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#46be7b;'>Completed</span>
    <button class='btn btn-light' style='background:#fde9e9;color:#f36a6a;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#f36a6a;'>Rejected</span>
    <button class='btn btn-light' style='background:#fffada;color:#dabf33;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#dabf33;'>Canceling</span>
    <button class='btn btn-light' style='background:#ffe7e7;color:#e6857b;font-weight:600;border-radius:18px;min-width:38px;'>0</button><span class='me-2' style='font-weight:600;color:#e6857b;'>Cancelled</span>
    <button id='loanAdvCreateBtn' class='btn btn-purple px-4 py-2 ms-auto' style='background:#7d3bc5;color:#fff;font-weight:600;font-size:14px;min-width:108px;border-radius:11px;'>+ Create</button>
  </div>
  <div style='width:100%;display:flex;align-items:center;justify-content:center;padding-top:75px;'>
    <div style='text-align:center;'>
      <img src='https://static.thenounproject.com/png/3228152-200.png' width='100' style='opacity:0.27;' alt='No Records'>
      <div style='color:#9b9bb6;font-weight:600;font-size:1.22rem;margin-top:14px;'>No Records Found!</div>
    </div>
  </div>
  `;
  overlay.appendChild(sheet);
  document.body.appendChild(overlay);
  overlay.onclick = function(e) { if(e.target === overlay || e.target.id==='loanAdvCloseBtn') overlay.remove(); };
  window.addEventListener('keydown', closeLoanAdvPanelEsc);
  function closeLoanAdvPanelEsc(e) { if(e.key==='Escape') { overlay.remove(); window.removeEventListener('keydown', closeLoanAdvPanelEsc); } }

  // --- CREATE FORM MODAL ---
  sheet.querySelector('#loanAdvCreateBtn').onclick = function(ev) {
    ev.stopPropagation();
    let formOverlay = document.createElement('div');
    formOverlay.id = 'loanAdvFormModalOverlay';
    formOverlay.style = 'position:fixed;left:0;top:0;width:100vw;height:100vh;background:rgba(80,54,125,0.13);z-index:1600;display:flex;align-items:center;justify-content:center;';
    let formBox = document.createElement('div');
    formBox.style = "background:#fff;width:900px;max-width:98vw;padding:38px 40px 26px 35px;border-radius:18px;box-shadow:0 8px 50px #a289e326,0 4px 16px #bfb0ee14;position:relative;";
    formBox.style.background = '#fff'; // force full white
    // Make sure all children inherit font-family
    formBox.classList.add('loan-adv-inter-font');
    formBox.innerHTML = `
      <div class='d-flex justify-content-between align-items-center mb-4'>
        <h2 class='mb-0 fw-bold' style='font-size:22px;color:#50516c;'>Loan & Advances Request <span style='font-weight:500;font-size:16px;color:#b7b7b7;'>Create</span></h2>
        <button id='loanAdvFormCloseBtn' class='btn btn-link p-0 ms-2' style='font-size:2rem;color:#865fff; position:absolute;top:16px;right:22px;'>&times;</button>
      </div>
      <form id='loanAdvForm'>
        <div class='row g-3'>
          <div class='col-12 col-md-6'>
            <label class='form-label fw-semibold'>Loan & Advances Type <span style='color:#f36a6a;'>*</span></label>
            <select class='form-select' required>
              <option value=''>Select Loan & Advances Type</option>
              <option value='Loan'>Loan</option>
              <option value='Advance'>Advance</option>
            </select>
          </div>
          <div class='col-12 col-md-6'>
            <label class='form-label fw-semibold'>Loan & Advances Category <span style='color:#f36a6a;'>*</span></label>
            <select class='form-select' required>
              <option value=''>Select Loan & Advances Category</option>
              <option>Education</option>
              <option>Medical</option>
              <option>Personal</option>
            </select>
          </div>
          <div class='col-12 col-md-6'>
            <label class='form-label fw-semibold'>Required Loan & Advances amount <span style='color:#f36a6a;'>*</span></label>
            <div class='input-group'><span class='input-group-text'>Rs</span><input type='number' min='0' class='form-control' placeholder='Enter Amount' required></div>
          </div>
          <div class='col-12 col-md-6'>
            <label class='form-label fw-semibold'>Required Date <span style='color:#f36a6a;'>*</span></label>
            <input type='date' class='form-control' required>
          </div>
          <div class='col-12 col-md-7'>
            <label class='form-label fw-semibold'>Attachment</label>
            <input type='file' class='form-control'>
          </div>
          <div class='col-12 col-md-5'>
            <label class='form-label fw-semibold'>Extension No.</label>
            <input type='text' class='form-control' placeholder='Extension No.'>
          </div>
          <div class='col-12'>
            <label class='form-label fw-semibold'>Reason <span style='color:#f36a6a;'>*</span></label>
            <textarea class='form-control' rows='2' required></textarea>
          </div>
        </div>
        <div class='d-flex justify-content-end gap-3 mt-4'>
          <button type='button' class='btn btn-danger px-3' id='loanAdvFormCancelBtn' style='font-weight:600;font-size:1.06rem;padding:7px 28px;'>✖ Cancel</button>
          <button type='submit' class='btn btn-success px-4' style='font-weight:600;font-size:1.06rem;padding:7px 39px;'>✔ Save</button>
        </div>
      </form>
    `;
    formOverlay.appendChild(formBox);
    document.body.appendChild(formOverlay);
    // Close logic
    function closeForm() { formOverlay.remove(); }
    formOverlay.onclick = (e) => { if(e.target===formOverlay) closeForm(); };
    formBox.querySelector('#loanAdvFormCloseBtn').onclick = closeForm;
    formBox.querySelector('#loanAdvFormCancelBtn').onclick = closeForm;
    document.addEventListener('keydown', function escHandler(ev) { if(ev.key==='Escape') { closeForm(); document.removeEventListener('keydown', escHandler); } });
    // Submit logic (demo only)
    formBox.querySelector('#loanAdvForm').onsubmit = function(ev) { ev.preventDefault(); alert('Loan & Advance Request Submitted! (frontend-demo)'); closeForm(); };
  }
}
</script>

  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#7cb0b8; margin-right:8px;">🧳</span>
    <span>Travel Request</span>
  </div>
  <div class="report-item d-flex align-items-center mb-2">
    <span class="report-item-icon" style="font-size:1.28rem;color:#a391d0; margin-right:8px;">📱</span>
    <span>Asset Request</span>
  </div>
</div>
        </div>
        <div id="requestsOverlay" class="emp-sidebar-overlay" onclick="toggleRequestsSidebar()" style="display:none;"></div>
<!-- Assessment Slide-out Sidebar (Dynamic)-->
<div id="assessmentSidebarPanel" style="display:none;"></div>
<div id="assessmentSidebarOverlay" class="emp-sidebar-overlay" style="display:none;"></div>
</nav>
        <!-- Report Slide-out Sidebar -->
        <div id="reportSidebar" class="report-sidebar-panel">
            <div class="report-sidebar-head d-flex justify-content-between align-items-center px-3 pt-3 pb-2">
                <span class="fw-bold" style="font-size:1.09rem;">Reports</span>
                <button onclick="toggleReportSidebar()" class="btn btn-link p-0" style="font-size:1.5rem; color:#865fff;">×</button>
            </div>
            <div class="report-sidebar-scroll px-2 pb-2">
              <div class="report-item active d-flex align-items-center mb-2" id="allReportsMenuItem">
                <span class="report-item-icon" style="font-size:1.28rem;color:#b39be7; margin-right:8px;">📄</span>
                <span>All Reports</span>
              </div>
              <div>
                <div class="report-item d-flex align-items-center mb-2 generate-reports-item" style="cursor:pointer;">
                  <span class="report-item-icon" style="font-size:1.28rem; color:#b8b7cc; margin-right:8px;">🗂️</span>
                  <span>Generate Reports</span>
                  <span class="generate-reports-item-chevron" style="margin-left:auto; color:#bbb;">›</span>
                </div>
                <div class="generate-reports-dropdown" id="generateReportsDropdown">
                  <div class="generate-reports-subitem" data-report-type="employee">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Employee Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="employee-probation">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Employee Probation Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="leave">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Leave Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="travel">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Travel Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="expense">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Expense Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="performance">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Performance Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="loans-advances">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Loans & Advances Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="attendance">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Attendance Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="recruitment">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Recruitment Reports</span>
                  </div>
                  <div class="generate-reports-subitem" data-report-type="payroll">
                    <span class="generate-reports-subitem-icon">📄</span>
                    <span>Payroll Reports</span>
                  </div>
                </div>
              </div>
            </div>
        </div>
        <div id="reportOverlay" class="emp-sidebar-overlay" onclick="toggleReportSidebar()" style="display:none;"></div>
        <div id="allReportsOverlay" class="all-reports-overlay" onclick="closeAllReportsOverlay()" style="display:none;"></div>
        <div id="allReportsSheet" class="all-reports-sheet">
          <div class="d-flex justify-content-between align-items-center report-sheet-header">
            <div>
              <h2 class="mb-0" style="font-weight:700;font-size:22px;">All Reports</h2>
              <div class="text-muted" style="font-size:14px;">Manage reports from one place</div>
            </div>
            <div class="d-flex align-items-center gap-3">
              <button class="btn btn-purple px-3 py-2" style="background:#7d3bc5;color:#fff;font-weight:600;font-size:12px;min-width:108px;"><span style="font-size:1.1rem;margin-right:5px;">+</span> Create Report</button>
              <button class="btn btn-purple px-3 py-2" style="background:#7d3bc5;color:#fff;font-weight:600;font-size:12px;min-width:130px;"><span style="font-size:1.1rem;margin-right:5px;">+</span> Create Raw Report</button>
              <button onclick="closeAllReportsOverlay()" class="btn btn-link p-0 ms-2" style="font-size:2rem;color:#865fff;">×</button>
            </div>
          </div>
         <div class="d-flex align-items-center my-4 report-sheet-filters">
           <button class="btn btn-light btn-all-selected" style="background:#edeaff;color:#7d3bc5;font-weight:600;border-radius:18px;min-width:38px;">80</button>
           <span class="ms-3 me-2" style="font-weight:600;color:#7d3bc5;">All</span>
         </div>
         <div class="table-responsive mb-3">
         <table class="table table-reports mb-0">
           <thead>
             <tr>
               <th>Name</th><th>Report Type</th><th>Schedule Status</th><th>Next Schedule At</th>
             </tr>
           </thead>
           <tbody>
             <tr><td>Master Data Report</td><td>Employee Reports</td><td><span class="r-badge r-badge-orange">Un-Scheduled</span></td><td></td></tr>
             <tr><td>Attendance Calendar Details Report</td><td>Attendance Reports</td><td><span class="r-badge r-badge-orange">Un-Scheduled</span></td><td></td></tr>
             <tr><td>Job Application Report</td><td>Recruitment Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Closed Evaluations Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Objectives Assignment Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Peer Assignment Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Performance Appraisal Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Performance Recommendation Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Objectives Evaluation Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
             <tr><td>Performance Certification Report</td><td>Performance Reports</td><td><span class="r-badge r-badge-blue">Non-Schedulable</span></td><td></td></tr>
           </tbody>
         </table>
         </div>
        </div>
        <!-- Payroll Slide-out Sidebar -->
        <div id="payrollSidebar" class="payroll-sidebar-panel">
            <div class="payroll-sidebar-head d-flex justify-content-between align-items-center px-3 pt-3 pb-2">
                <span class="fw-bold" style="font-size:1.09rem;">Payslips</span>
                <button onclick="togglePayrollSidebar()" class="btn btn-link p-0" style="font-size:1.5rem; color:#865fff;">×</button>
            </div>
            <div class="payroll-sidebar-scroll px-2 pb-2" style="margin-top:10px; max-height: calc(100vh - 80px); overflow-y: auto;">
              <div id="payslipUserList">
                <!-- Users will be loaded here via JavaScript -->
                <div class="text-center py-4 text-muted">Loading users...</div>
              </div>
            </div>
        </div>
        <div id="payrollOverlay" class="emp-sidebar-overlay" style="display:none;"></div>
        <main class="col dashboard-main ps-0 ms-0">
            <div class="top-navbar d-flex justify-content-between align-items-center px-3 py-2 shadow-sm mb-3">
                <div class="d-flex align-items-center">
                    <span class="nav-search-icon me-3 search-modal-trigger" style="cursor:pointer;display:flex;align-items:flex-end;height:18px;min-width:18px;width:18px;">
    <svg width="15" height="15" fill="none" stroke="#789" stroke-width="2" viewBox="0 0 24 24" style="display:block;align-self:flex-end;font-size:12px;"><circle cx="11" cy="11" r="7"/><line x1="18" y1="18" x2="15.5" y2="15.5"/></svg>
</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="nav-flag">
                        <img src="https://img.icons8.com/emoji/24/united-kingdom-emoji.png" width="22" alt="language" />
                    </span>
                    <span class="nav-notif">
                        <svg width="23" height="23" fill="none" stroke="#a3a4b1" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 22a2 2 0 002-2h-4a2 2 0 002 2zm6-6V11a6 6 0 10-12 0v5l-1 1v1h16v-1l-1-1z"/>
                        </svg>
                    </span>
                    <span class="nav-profile" style="display:inline-flex;align-items:center">
                        <img src="https://randomuser.me/api/portraits/men/12.jpg" style="width:34px;height:34px;object-fit:cover;border-radius:50%;" alt="profile" />
                    </span>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1 px-2">
                <h4 class="m-0">@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="py-2">
                @yield('content')
            </div>
        </main>
    </div>
</div>
<!-- jQuery and Slick Slider JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Utility close for all overlays
function closeAllPanels(except) {
  if (!except || except !== 'report') { try {document.getElementById('reportSidebar').classList.remove('open');} catch{} try {document.getElementById('reportOverlay').style.display='none'; document.getElementById('reportOverlay').classList.remove('show');} catch{} }
  if (!except || except !== 'allreports') { try {document.getElementById('allReportsSheet').classList.remove('open');} catch{} try {document.getElementById('allReportsOverlay').classList.remove('open','show'); setTimeout(()=>{document.getElementById('allReportsOverlay').style.display='none';}, 260);} catch{} }
}
// Report sidebar toggle function
function toggleReportSidebar() {
  const repPanel = document.getElementById('reportSidebar');
  const repOverlay = document.getElementById('reportOverlay');
  if(repPanel && repOverlay) {
    const isOpen = repPanel.classList.contains('open');
    if(isOpen) {
      repPanel.classList.remove('open');
      repOverlay.classList.remove('show');
      setTimeout(()=>{repOverlay.style.display='none';},200);
    } else {
      closeAllPanels('report');
      repPanel.classList.add('open');
      repOverlay.classList.add('show');
      repOverlay.style.display='block';
    }
  }
}
// Report sidebar toggle
const repBtn = document.getElementById('openReportSidebar');
const repPanel = document.getElementById('reportSidebar');
const repOverlay = document.getElementById('reportOverlay');
if(repBtn && repPanel && repOverlay) {
  repBtn.onclick = function(e) {
    e.preventDefault();
    e.stopPropagation();
    toggleReportSidebar();
  };
  repOverlay.onclick = function() { 
    repPanel.classList.remove('open'); 
    repOverlay.classList.remove('show'); 
    setTimeout(()=>{repOverlay.style.display='none';},200); 
  };
  const repCloseBtn = repPanel.querySelector('button[onclick*="toggleReportSidebar"]');
  if(repCloseBtn) {
    repCloseBtn.onclick = function(e) {
      e.preventDefault();
      e.stopPropagation();
      toggleReportSidebar();
    };
  }
}
// All Reports sheet toggle
const allReportsBtn = document.getElementById('allReportsMenuItem');
const allReportsSheet = document.getElementById('allReportsSheet');
const allReportsOverlay = document.getElementById('allReportsOverlay');
if(allReportsBtn && allReportsSheet && allReportsOverlay) {
  allReportsBtn.onclick = function(e) {
    e.preventDefault();
    const isOpen = allReportsSheet.classList.contains('open');
    if(isOpen) {
      allReportsSheet.classList.remove('open');
      allReportsOverlay.classList.remove('open','show');
      setTimeout(()=>{allReportsOverlay.style.display='none';}, 260);
    } else {
      closeAllPanels('allreports');
      allReportsSheet.classList.add('open');
      allReportsOverlay.classList.add('open','show');
      allReportsOverlay.style.display='block';
    }
  };
  allReportsOverlay.onclick = () => { allReportsSheet.classList.remove('open'); allReportsOverlay.classList.remove('open','show'); setTimeout(()=>{allReportsOverlay.style.display='none';},260); };
  const allReportCloseBtn = allReportsSheet.querySelector('button');
  if(allReportCloseBtn) allReportCloseBtn.onclick = () => { allReportsSheet.classList.remove('open'); allReportsOverlay.classList.remove('open','show'); setTimeout(()=>{allReportsOverlay.style.display='none';},260); };
}
// Generate Reports Dropdown Toggle
document.body.addEventListener('click', function(e) {
  let target = e.target;
  const generateReportsItem = target.closest('.generate-reports-item');
  const generateReportsSubitem = target.closest('.generate-reports-subitem');
  
  // If clicking on Generate Reports main item, toggle dropdown
  if(generateReportsItem && !generateReportsSubitem) {
    e.preventDefault();
    e.stopPropagation();
    const dropdown = document.getElementById('generateReportsDropdown');
    const isOpen = dropdown.classList.contains('open');
    
    if(isOpen) {
      dropdown.classList.remove('open');
      generateReportsItem.classList.remove('active');
    } else {
      dropdown.classList.add('open');
      generateReportsItem.classList.add('active');
    }
    return;
  }
  
  // If clicking on a sub-item, open the form
  if(generateReportsSubitem) {
    e.preventDefault();
    e.stopPropagation();
    const reportType = generateReportsSubitem.getAttribute('data-report-type');
    openReportGeneratorForm(reportType);
    return;
  }
  
  // Close dropdown if clicking outside
  if(!generateReportsItem && !generateReportsSubitem) {
    const dropdown = document.getElementById('generateReportsDropdown');
    const item = document.querySelector('.generate-reports-item');
    if(dropdown && dropdown.classList.contains('open')) {
      dropdown.classList.remove('open');
      if(item) item.classList.remove('active');
    }
  }
});
function openReportGeneratorForm(reportType = '') {
  // Remove old overlay if exists
  let old = document.getElementById('reportGeneratorFormOverlay');
  if(old) old.remove();
  
  // Overlay
  let overlay = document.createElement('div');
  overlay.id = 'reportGeneratorFormOverlay';
  overlay.style = 'position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1200 !important;background:rgba(80,54,125,0.13);display:flex;align-items:center;justify-content:center;';
  
  // Form Box
  let formBox = document.createElement('div');
  formBox.style = "background:#fff;width:1000px;max-width:98vw;padding:38px 40px 32px 40px;border-radius:18px;box-shadow:0 8px 50px #a289e326,0 4px 16px #bfb0ee14;position:relative;max-height:90vh;overflow-y:auto;";
  formBox.classList.add('report-generator-inter-font');
  
  formBox.innerHTML = `
    <div class='d-flex justify-content-between align-items-center mb-4'>
      <h2 class='mb-0 fw-bold' style='font-size:22px;color:#50516c;'>Report Generator <span style='font-weight:500;font-size:16px;color:#b7b7b7;'>Create</span></h2>
      <button id='reportGeneratorFormCloseBtn' class='btn btn-link p-0 ms-2' style='font-size:2rem;color:#865fff; position:absolute;top:16px;right:22px;'>&times;</button>
    </div>
    <form id='reportGeneratorForm'>
      <div class='row g-3'>
        <!-- Report Type -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Report Type <span style='color:#f36a6a;'>*</span></label>
          <select class='form-select' name='reportType' id='reportTypeSelect' required>
            <option value=''>Select Report Type</option>
            <option value='employee'>Employee Report</option>
            <option value='employee-probation'>Employee Probation Report</option>
            <option value='leave'>Leave Report</option>
            <option value='travel'>Travel Report</option>
            <option value='expense'>Expense Report</option>
            <option value='performance'>Performance Report</option>
            <option value='loans-advances'>Loans & Advances Report</option>
            <option value='attendance'>Attendance Report</option>
            <option value='recruitment'>Recruitment Report</option>
            <option value='payroll'>Payroll Report</option>
            <option value='custom'>Custom Report</option>
          </select>
        </div>
        
        <!-- Report Format -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Report Format <span style='color:#f36a6a;'>*</span></label>
          <select class='form-select' name='reportFormat' required>
            <option value=''>Select Format</option>
            <option value='pdf'>PDF</option>
            <option value='excel'>Excel (XLSX)</option>
            <option value='csv'>CSV</option>
            <option value='html'>HTML</option>
          </select>
        </div>
        
        <!-- Date Range -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Start Date <span style='color:#f36a6a;'>*</span></label>
          <input type='date' class='form-control' name='startDate' required>
        </div>
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>End Date <span style='color:#f36a6a;'>*</span></label>
          <input type='date' class='form-control' name='endDate' required>
        </div>
        
        <!-- Department Filter -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Department</label>
          <select class='form-select' name='department'>
            <option value=''>All Departments</option>
            <option value='development'>Development</option>
            <option value='seo'>SEO</option>
            <option value='web-development'>Web Development</option>
            <option value='video-editing'>Video Editing</option>
            <option value='hr'>HR</option>
          </select>
        </div>
        
        <!-- Employee Filter -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Employee</label>
          <select class='form-select' name='employee'>
            <option value=''>All Employees</option>
            <option value='1'>Muhammad Hasaan</option>
            <option value='2'>Abaid ur Rehman</option>
            <option value='3'>Rizwan Haider</option>
            <option value='4'>Yusra Karim</option>
          </select>
        </div>
        
        <!-- Include Fields -->
        <div class='col-12'>
          <label class='form-label fw-semibold'>Include Fields</label>
          <div class='row g-2'>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='name' id='fieldName' checked>
                <label class='form-check-label' for='fieldName'>Name</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='email' id='fieldEmail' checked>
                <label class='form-check-label' for='fieldEmail'>Email</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='department' id='fieldDept' checked>
                <label class='form-check-label' for='fieldDept'>Department</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='date' id='fieldDate' checked>
                <label class='form-check-label' for='fieldDate'>Date</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='status' id='fieldStatus'>
                <label class='form-check-label' for='fieldStatus'>Status</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='phone' id='fieldPhone'>
                <label class='form-check-label' for='fieldPhone'>Phone</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='role' id='fieldRole'>
                <label class='form-check-label' for='fieldRole'>Role</label>
              </div>
            </div>
            <div class='col-md-3'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='fields[]' value='salary' id='fieldSalary'>
                <label class='form-check-label' for='fieldSalary'>Salary</label>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Sorting -->
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Sort By</label>
          <select class='form-select' name='sortBy'>
            <option value='date'>Date</option>
            <option value='name'>Name</option>
            <option value='department'>Department</option>
            <option value='status'>Status</option>
          </select>
        </div>
        <div class='col-12 col-md-6'>
          <label class='form-label fw-semibold'>Sort Order</label>
          <select class='form-select' name='sortOrder'>
            <option value='asc'>Ascending</option>
            <option value='desc'>Descending</option>
          </select>
        </div>
        
        <!-- Additional Options -->
        <div class='col-12'>
          <label class='form-label fw-semibold'>Additional Options</label>
          <div class='row g-2'>
            <div class='col-md-4'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='options[]' value='summary' id='optSummary'>
                <label class='form-check-label' for='optSummary'>Include Summary</label>
              </div>
            </div>
            <div class='col-md-4'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='options[]' value='charts' id='optCharts'>
                <label class='form-check-label' for='optCharts'>Include Charts</label>
              </div>
            </div>
            <div class='col-md-4'>
              <div class='form-check'>
                <input class='form-check-input' type='checkbox' name='options[]' value='logo' id='optLogo' checked>
                <label class='form-check-label' for='optLogo'>Include Company Logo</label>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Report Name -->
        <div class='col-12'>
          <label class='form-label fw-semibold'>Report Name</label>
          <input type='text' class='form-control' name='reportName' placeholder='Enter custom report name (optional)'>
        </div>
        
        <!-- Description -->
        <div class='col-12'>
          <label class='form-label fw-semibold'>Description</label>
          <textarea class='form-control' name='description' rows='2' placeholder='Add any notes or description for this report'></textarea>
        </div>
      </div>
      <div class='d-flex justify-content-end gap-3 mt-4'>
        <button type='button' class='btn btn-danger px-3' id='reportGeneratorFormCancelBtn' style='font-weight:600;font-size:1.06rem;padding:7px 28px;'>✖ Cancel</button>
        <button type='button' class='btn btn-secondary px-3' id='reportGeneratorFormPreviewBtn' style='font-weight:600;font-size:1.06rem;padding:7px 28px;'>👁️ Preview</button>
        <button type='submit' class='btn btn-success px-4' style='font-weight:600;font-size:1.06rem;padding:7px 39px;'>✔ Generate Report</button>
      </div>
    </form>
  `;
  
  overlay.appendChild(formBox);
  document.body.appendChild(overlay);
  
  // Set report type if provided
  if(reportType) {
    const reportTypeSelect = formBox.querySelector('#reportTypeSelect');
    if(reportTypeSelect) {
      // Map report types
      const typeMap = {
        'employee': 'employee',
        'employee-probation': 'employee-probation',
        'leave': 'leave',
        'travel': 'travel',
        'expense': 'expense',
        'performance': 'performance',
        'loans-advances': 'loans-advances',
        'attendance': 'attendance',
        'recruitment': 'recruitment',
        'payroll': 'payroll'
      };
      const mappedType = typeMap[reportType] || reportType;
      reportTypeSelect.value = mappedType;
    }
  }
  
  // Close logic
  function closeForm() { 
    overlay.remove();
    // Also close the dropdown
    const dropdown = document.getElementById('generateReportsDropdown');
    const item = document.querySelector('.generate-reports-item');
    if(dropdown) dropdown.classList.remove('open');
    if(item) item.classList.remove('active');
  }
  overlay.onclick = (e) => { if(e.target===overlay) closeForm(); };
  formBox.querySelector('#reportGeneratorFormCloseBtn').onclick = closeForm;
  formBox.querySelector('#reportGeneratorFormCancelBtn').onclick = closeForm;
  
  // Preview button
  formBox.querySelector('#reportGeneratorFormPreviewBtn').onclick = function() {
    alert('Preview functionality will be implemented here');
  };
  
  // Form submit
  formBox.querySelector('#reportGeneratorForm').onsubmit = function(ev) {
    ev.preventDefault();
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    console.log('Report Generation Data:', data);
    alert('Report generation request submitted! (This is a demo - backend integration needed)');
    closeForm();
  };
  
  // ESC key to close
  document.addEventListener('keydown', function escHandler(ev) {
    if(ev.key==='Escape') {
      closeForm();
      document.removeEventListener('keydown', escHandler);
    }
  });
}
// Payroll sidebar toggle - id only, no querySelector:
const payrollBtn = document.getElementById('openPayrollSidebar');
const payrollPanel = document.getElementById('payrollSidebar');
const payrollOverlay = document.getElementById('payrollOverlay');
if(payrollBtn && payrollPanel && payrollOverlay) {
  payrollBtn.onclick = function(e) {
    e.preventDefault();
    const isOpen = payrollPanel.classList.contains('open');
    if(isOpen) {
      payrollPanel.classList.remove('open');
      payrollOverlay.classList.remove('show');
      setTimeout(()=>{payrollOverlay.style.display='none';},200);
    } else {
      payrollPanel.classList.add('open');
      payrollOverlay.classList.add('show');
      payrollOverlay.style.display='block';
    }
  };
  payrollOverlay.onclick = () => { payrollPanel.classList.remove('open'); payrollOverlay.classList.remove('show'); setTimeout(()=>{payrollOverlay.style.display='none';},200); };
  const payrollCloseBtn = payrollPanel.querySelector('button');
  if(payrollCloseBtn) payrollCloseBtn.onclick = () => { payrollPanel.classList.remove('open'); payrollOverlay.classList.remove('show'); setTimeout(()=>{payrollOverlay.style.display='none';},200); };
  
  // Load users when payroll sidebar opens
  payrollBtn.addEventListener('click', function() {
    setTimeout(() => {
      if (payrollPanel.classList.contains('open')) {
        loadPayslipUsers();
      }
    }, 100);
  });
}

// Function to toggle payroll sidebar
function togglePayrollSidebar() {
  const payrollPanel = document.getElementById('payrollSidebar');
  const payrollOverlay = document.getElementById('payrollOverlay');
  if(payrollPanel && payrollOverlay) {
    const isOpen = payrollPanel.classList.contains('open');
    if(isOpen) {
      payrollPanel.classList.remove('open');
      payrollOverlay.classList.remove('show');
      setTimeout(()=>{payrollOverlay.style.display='none';},200);
    } else {
      payrollPanel.classList.add('open');
      payrollOverlay.classList.add('show');
      payrollOverlay.style.display='block';
      setTimeout(() => loadPayslipUsers(), 100);
    }
  }
}

// Load users for payslip sidebar
function loadPayslipUsers() {
  const userListContainer = document.getElementById('payslipUserList');
  if (!userListContainer) return;
  
  userListContainer.innerHTML = '<div class="text-center py-4 text-muted">Loading users...</div>';
  
  // Try to get employees from current page first
  const currentPageEmployees = document.querySelectorAll('#employee-table-body [data-employee-id]');
  
  if (currentPageEmployees.length > 0) {
    let userListHTML = '';
    currentPageEmployees.forEach(emp => {
      const empId = emp.getAttribute('data-employee-id');
      const nameCell = emp.querySelector('td:nth-child(2) .fw-bold');
      const empName = nameCell ? nameCell.textContent.trim() : 'Unknown';
      const safeName = empName.replace(/'/g, "\\'").replace(/"/g, '&quot;').replace(/\n/g, ' ').trim();
      
      userListHTML += `
        <div class="payslip-user-item" data-employee-id="${empId}" style="padding: 12px; margin-bottom: 8px; background: #f8f9fa; border-radius: 8px; cursor: pointer; transition: all 0.2s;" 
             onmouseover="this.style.background='#edeaff';" 
             onmouseout="this.style.background='#f8f9fa';"
             onclick="openSalaryForm(${empId}, '${safeName}')">
          <div class="fw-bold" style="color: #333; font-size: 14px;">${empName}</div>
        </div>
      `;
    });
    
    userListContainer.innerHTML = userListHTML;
    return;
  }
  
  // If not found on current page, fetch from API
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  
  fetch('/admin/employees', {
    headers: {
      'X-CSRF-TOKEN': csrfToken,
      'Accept': 'text/html'
    }
  })
    .then(response => response.text())
    .then(html => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');
      const employees = doc.querySelectorAll('[data-employee-id]');
      
      if (employees.length === 0) {
        userListContainer.innerHTML = '<div class="text-center py-4 text-muted">No employees found</div>';
        return;
      }
      
      let userListHTML = '';
      employees.forEach(emp => {
        const empId = emp.getAttribute('data-employee-id');
        const nameCell = emp.querySelector('td:nth-child(2) .fw-bold');
        const empName = nameCell ? nameCell.textContent.trim() : 'Unknown';
        const safeName = empName.replace(/'/g, "\\'").replace(/"/g, '&quot;').replace(/\n/g, ' ').trim();
        
        userListHTML += `
          <div class="payslip-user-item" data-employee-id="${empId}" style="padding: 12px; margin-bottom: 8px; background: #f8f9fa; border-radius: 8px; cursor: pointer; transition: all 0.2s;" 
               onmouseover="this.style.background='#edeaff';" 
               onmouseout="this.style.background='#f8f9fa';"
               onclick="openSalaryForm(${empId}, '${safeName}')">
            <div class="fw-bold" style="color: #333; font-size: 14px;">${empName}</div>
          </div>
        `;
      });
      
      userListContainer.innerHTML = userListHTML;
    })
    .catch(error => {
      console.error('Error loading users:', error);
      userListContainer.innerHTML = '<div class="text-center py-4 text-danger">Error loading users</div>';
    });
}

// Open salary form for selected user
function openSalaryForm(employeeId, employeeName) {
  window.currentPayslipEmployee = { id: employeeId, name: employeeName };
  
  // Fill form fields
  const nameInput = document.getElementById('salaryEmployeeName');
  const idInput = document.getElementById('salaryEmployeeId');
  
  if (nameInput) {
    nameInput.value = employeeName;
  }
  if (idInput) {
    idInput.value = employeeId;
  }
  
  // Get employee details from table if available
  const employeeRow = document.querySelector(`[data-employee-id="${employeeId}"]`);
  if (employeeRow) {
    const deptCell = employeeRow.querySelectorAll('td')[4];
    const roleCell = employeeRow.querySelectorAll('td')[5];
    
    if (deptCell) {
      const deptInput = document.querySelector('#salaryForm input[name="department"]');
      if (deptInput) deptInput.value = deptCell.textContent.trim();
    }
    
    if (roleCell) {
      const roleInput = document.querySelector('#salaryForm input[name="designation"]');
      if (roleInput) roleInput.value = roleCell.textContent.trim();
    }
  }
  
  // Show salary form modal
  const salaryModal = new bootstrap.Modal(document.getElementById('salaryFormModal'));
  salaryModal.show();
  
  // Close payroll sidebar
  togglePayrollSidebar();
}
</script>
<!-- SEARCH MODAL HTML (inserted via JS) -->
<div id="searchNavModalOverlay" style="display:none;"></div>
<script>
// Search Modal Overlay (screenshot design)
const searchIconBtn = document.querySelector('.search-modal-trigger');
const modalOverlay = document.getElementById('searchNavModalOverlay');
if(searchIconBtn && modalOverlay){
  searchIconBtn.onclick = function(){
    if(modalOverlay.childElementCount===0) {
      modalOverlay.innerHTML = `
        <div id='searchNavModalBox' style='position:fixed;top:25px;left:0;right:0;z-index:1300 !important;margin:0 auto;width:720px;max-width:96vw;height:400px;overflow:auto;background:#fff;border-radius:16px;box-shadow:0 8px 40px #7266b826,0 2px 4px #cdc6fd14;font-family:Inter,sans-serif;font-size:15px;'>
          <div style='background:#873fff0b;padding:17px 19px 11px 18px;display:flex;align-items:center;justify-content:space-between;'>
            <div style="color:#863cff;font-weight:700;font-size:18px; letter-spacing:.01em;display:flex;align-items:center;gap:11px;">
              <span style='display:inline-flex;align-items:center;'><svg width="26" height="26" style="margin-right:6px;" fill="none" viewBox="0 0 24 24"><rect width="24" height="24" rx="6" fill="#865fff"/><rect x="7.5" y="8.25" width="8.75" height="8.75" rx="2.25" fill="#fff2"/><path d="M9 12h6m-3-3v6" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
              Navigation
            </div>
            <button id='closeSearchNavModalBtn' style='background:none;border:none;font-size:1.8rem;color:#888;outline:none;cursor:pointer;'>&times;</button>
          </div>
          <div style="padding:22px 25px 13px 25px;border-bottom:1px solid #f1efff;">
            <input autofocus type='text' placeholder='Search Navigations' style='width:94%;min-width:90px;max-width:100%;border-radius:6px;border:1.3px solid #ab99dd;padding:8px 13px;font-size:1rem;color:#444;outline:none;height:31px;' />
          </div>
          <div style='padding:19px 25px 18px 25px;'>
            <div style='font-size:14px;font-weight:600;color:#8489a6;margin-bottom:8px;line-height:1.1;'>DASHBOARD</div>
            <a href='#' style='display:flex;align-items:center;gap:9px;color:#566180;font-size:13px;margin-bottom:13px;text-decoration:none;font-weight:500;'><span style='display:inline-flex;align-items:center;font-size:1rem;'><svg width="18" height="18" fill="none" viewBox="0 0 24 24"><rect x="3.5" y="4.5" width="7" height="7" rx="1.5" fill="#dee2ec"/><rect x="13.5" y="4.5" width="7" height="7" rx="1.5" fill="#dee2ec"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" fill="#f4f3ff"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" fill="#f4f3ff"/></svg></span>Dashboard</a>
            <div style='font-size:14px;font-weight:600;color:#8489a6;margin:12px 0 8px 0;line-height:1.1;'>PEOPLE</div>
            <a href='#' style='display:flex;align-items:center;gap:9px;color:#566180;font-size:13px;text-decoration:none;margin-bottom:7px;font-weight:500;'><span style='display:inline-flex;align-items:center;font-size:1rem;'><svg width='18' height='18' fill='none' viewBox='0 0 24 24'><circle cx='12' cy='8' r='4.5' fill='#c5ccd9'/><rect x='4' y='15' width='16' height='5' rx='2.5' fill='#e8e9f3'/></svg></span>People &gt; Profile</a>
          </div>
          <div style='border-top:1px solid #eae7fd;padding:16px 17px 8px 17px;display:flex;gap:20px;align-items:center;justify-content:flex-start;background:#fcfaff;font-size:1.01rem;color:#8b81c9;'>
            <span style='background:#ece6ff;padding:2.2px 6px;border-radius:5px;font-weight:500;font-size:11px;'>⌘ + E / Ctrl + E</span><span style='margin-left:7px;font-size:13px;'>Open</span>
<span style='background:#ece6ff;padding:2.2px 6px;border-radius:5px;font-weight:500;font-size:11px;'>↕ Navigate</span><span style='margin-left:7px;font-size:13px;'>Navigate</span>
<span style='background:#ece6ff;padding:2.2px 6px;border-radius:5px;font-weight:500;font-size:11px;'>Enter</span><span style='margin-left:7px;font-size:13px;'>Select</span>
<span style='background:#ece6ff;padding:2.2px 6px;border-radius:5px;font-weight:500;font-size:11px;'>Esc</span><span style='margin-left:7px;font-size:13px;'>Close</span>
          </div>
        </div>
      `;
    }
    modalOverlay.style.display = 'block';
    modalOverlay.style.position = 'fixed';
    modalOverlay.style.top = 0;
    modalOverlay.style.left = 0;
    modalOverlay.style.width = '100vw';
    modalOverlay.style.height = '100vh';
    modalOverlay.style.background = 'rgba(64,48,112,0.10)';
    modalOverlay.style.zIndex = '1299';
    modalOverlay.onclick = function(e) {
      // Only close when clicking on overlay, NOT modal
      if (e.target === modalOverlay) { modalOverlay.style.display = 'none'; }
    }
    // Close Btn & ESC
    setTimeout(() => { 
      const closeBtn = document.getElementById('closeSearchNavModalBtn');
      if(closeBtn) closeBtn.onclick = ()=>{modalOverlay.style.display = 'none'};
    }, 100);
    document.addEventListener('keydown', function escHandler(ev) {
      if(ev.key==='Escape'){modalOverlay.style.display = 'none';document.removeEventListener('keydown',escHandler);}
    });
  }
}
</script>
<script>
// Assessment Sidebar Toggle (like screenshot)
const assBtn = document.getElementById('openAssessmentSidebar');
const assPanel = document.getElementById('assessmentSidebarPanel');
const assOverlay = document.getElementById('assessmentSidebarOverlay');
if(assBtn && assPanel && assOverlay){
  assBtn.onclick = function(e){
    e.preventDefault();
    if(assPanel.classList.contains('open')){
      assPanel.classList.remove('open');assPanel.style.display='none';assOverlay.classList.remove('show');assOverlay.style.display='none';
      return;
    }
    // Build content (matching your shared screenshot)
    assPanel.innerHTML = `
    <div style="min-width:260px;max-width:340px;width:96vw;position:fixed;left:74px;top:0;height:100vh;z-index:1208;background:#fff;border-radius:0 18px 18px 0;box-shadow:2px 0 28px #bbaef930,0 1px 0 #edeaff;display:flex;flex-direction:column;align-items:center;padding:32px 0 0 0;">
      <div style="padding-bottom:18px;text-align:center;">
        <img src="/images/nasksoft-logo.png" alt="logo" style="height:36px;width:auto;display:block;margin:0 auto 13px;max-width:130px;object-fit:contain;" />
      </div>
      <div style="width:100%;padding:0 38px 0 32px;">
        <div style="margin:16px 0 22px 0;">
          <a href="#" style="display:flex;align-items:center;gap:11px;color:#8b92a0;text-decoration:none;font-size:1.01rem;font-weight:500;margin:19px 0;">
            <span style="display:inline-flex;align-items:center;justify-content:center;font-size:1.44rem;"><svg width='29' height='28' viewBox='0 0 20 20' fill='none'><path d='M2 15V13C2 10.2386 4.23858 8 7 8H13C15.7614 8 18 10.2386 18 13V15' stroke='#8293AE' stroke-width='1.48'/><path d='M10 10.5C11.6569 10.5 13 9.15685 13 7.5C13 5.84315 11.6569 4.5 10 4.5C8.34315 4.5 7 5.84315 7 7.5C7 9.15685 8.34315 10.5 10 10.5Z' stroke='#8293AE' stroke-width='1.48'/></svg></span>
            Performance
          </a>
          <a href="#" style="display:flex;align-items:center;gap:11px;color:#8b92a0;text-decoration:none;font-size:1.01rem;font-weight:500;margin:19px 0;">
            <span style="display:inline-flex;align-items:center;justify-content:center;font-size:1.31rem;"><svg width='23' height='23' viewBox='0 0 20 20' fill='none'><path d='M6 9V4C6 3.44772 6.44772 3 7 3H13C13.5523 3 14 3.44772 14 4V9' stroke='#8293AE' stroke-width='1.48'/><rect x='2' y='9' width='16' height='8' rx='2' stroke='#8293AE' stroke-width='1.48'/><path d='M6 17V15C6 14.4477 6.44772 14 7 14H13C13.5523 14 14 14.4477 14 15V17' stroke='#8293AE' stroke-width='1.48'/></svg></span>
            Probations
          </a>
          <a href="#" style="display:flex;align-items:center;gap:11px;color:#8b92a0;text-decoration:none;font-size:1.01rem;font-weight:500;margin:19px 0;">
            <span style="display:inline-flex;align-items:center;justify-content:center;font-size:1.19rem;"><svg width='22' height='22' viewBox='0 0 20 20' fill='none'><circle cx='10' cy='10' r='8' stroke='#8293AE' stroke-width='1.48'/><path d='M10 6V10L13 13' stroke='#8293AE' stroke-width='1.48'/></svg></span>
            Settings
          </a>
        </div>
      </div>
    </div>`;
    assPanel.classList.add('open');assPanel.style.display='block';assOverlay.classList.add('show');assOverlay.style.display='block';
    // Overlay click closes
    assOverlay.onclick=()=>{assPanel.classList.remove('open');assPanel.style.display='none';assOverlay.classList.remove('show');assOverlay.style.display='none';};
  };
}
</script>
@yield('body-extra')
<script>
// Requests Sidebar Toggle
const openRequestsBtn = document.getElementById('openRequestsSidebar');
const requestsSidebar = document.getElementById('requestsSidebar');
const requestsOverlay = document.getElementById('requestsOverlay');

function toggleRequestsSidebar(forceClose) {
    let isOpen = requestsSidebar.classList.contains('open');
    if (isOpen || forceClose) {
        requestsSidebar.classList.remove('open');
        requestsOverlay.style.display = 'none';
    } else {
        requestsSidebar.classList.add('open');
        requestsOverlay.style.display = 'block';
    }
}
if(openRequestsBtn){
    openRequestsBtn.addEventListener('click', function(e){
        e.preventDefault();
        toggleRequestsSidebar();
    });
}
// Esc to close
window.addEventListener('keydown', function(e){
    if(e.key === 'Escape') toggleRequestsSidebar(true);
});
</script>
<!-- Leave Application Modal -->
<div class="modal fade" id="leaveApplicationModal" tabindex="-1" aria-labelledby="leaveApplicationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius:18px;margin-top:50px;">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-semibold" id="leaveApplicationModalLabel" style="font-size:1.2rem;color:#7d3bc5;">
          <span style="font-size:1.4em;vertical-align:middle;margin-right:10px;">🏖️</span>Apply for Leave</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="leaveApplicationForm">
        <div class="modal-body px-4 py-3">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Leave Type</label>
              <select class="form-select" name="leaveType" required>
                <option value="">Select</option>
                <option>Sick Leave</option>
                <option>Casual Leave</option>
                <option>Emergency</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Start Date</label>
              <input type="date" class="form-control" name="startDate" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">End Date</label>
              <input type="date" class="form-control" name="endDate" required>
            </div>
          </div>
          <div class="mb-3">
              <label class="form-label">Reason</label>
              <textarea class="form-control" name="reason" rows="2" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" style="background:#7d3bc5;border:none;">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reliable handler for leave-application-request (even if dynamically re-rendered)
    document.body.addEventListener('click', function(e) {
        let target = e.target;
        if(target.classList.contains('leave-application-request') || target.closest('.leave-application-request')) {
            var myModal = new bootstrap.Modal(document.getElementById('leaveApplicationModal'));
            myModal.show();
        }
        if(target.classList.contains('leave-approval-request') || target.closest('.leave-approval-request')) {
            openLeavesApprovalPanel();
        }
    });
    // Leave application form SUBMIT
    var leaveApplicationForm = document.getElementById('leaveApplicationForm');
    if(leaveApplicationForm) {
      leaveApplicationForm.onsubmit = function(e) {
        e.preventDefault();
        // You can add your AJAX or backend call here
        alert('Leave application submitted!');
        bootstrap.Modal.getInstance(document.getElementById('leaveApplicationModal')).hide();
      }
    }
});

// Leaves Approval Panel Function
function openLeavesApprovalPanel() {
  // Remove old overlay if exists
  let old = document.getElementById('leavesApprovalPanelWrapper');
  if(old) old.remove();
  
  // Overlay
  let overlay = document.createElement('div');
  overlay.id = 'leavesApprovalPanelWrapper';
  overlay.style = 'position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1090 !important;background:rgba(80,54,125,0.13);transition:opacity 0.2s;display:block;';

  // Sheet
  let sheet = document.createElement('div');
  sheet.style = 'position:fixed;left:74px;top:0;height:100vh;z-index:1100 !important;background:#fff;box-shadow:2px 0 28px #af9bef26,0 8px 18px #c5abf52a;border-radius:0 22px 22px 0;min-width:1200px;max-width:95vw;width:85vw;padding:38px 38px 28px 38px;overflow-y:auto;transition:transform 0.27s cubic-bezier(.57,.77,.93,.67),opacity 0.23s;opacity:1;';
  
  sheet.innerHTML = `
  <div class='d-flex justify-content-between align-items-center' style='margin-bottom:1.2rem;'>
    <div>
      <h2 class='mb-0 fw-bold' style='font-size:22px;color:#50516c;'>Leaves approval</h2>
      <div class='text-muted mb-2' style='font-size:14px;'>Manage leaves from one place.</div>
    </div>
    <button id='leavesApprovalCloseBtn' class='btn btn-link p-0 ms-2' style='font-size:2rem;color:#865fff;'>&times;</button>
  </div>
  
  <!-- Filter Tabs -->
  <div class='d-flex align-items-center gap-3 mb-4' style='border-bottom:1.5px solid #f3f1fa;padding-bottom:12px;'>
    <button class='btn btn-light btn-tab-active' data-tab='requested' style='background:#edeaff;color:#7d3bc5;font-weight:600;border-radius:18px;padding:8px 20px;border:1.3px solid #cebbf6;'>
      Requested <span class='badge bg-danger text-white ms-2' style='font-size:11px;padding:2px 6px;'>2</span>
    </button>
    <button class='btn btn-light' data-tab='cancellations' style='background:#fff;color:#75819a;font-weight:600;border-radius:18px;padding:8px 20px;border:1px solid #e6e2f2;'>
      Cancellations
    </button>
    <button class='btn btn-light' data-tab='delegates' style='background:#fff;color:#75819a;font-weight:600;border-radius:18px;padding:8px 20px;border:1px solid #e6e2f2;'>
      Delegates
    </button>
  </div>
  
  <!-- Status Filters -->
  <div class='d-flex align-items-center gap-3 flex-wrap mb-4'>
    <button class='btn btn-light btn-status-active' data-status='all' style='background:#edeaff;color:#7d3bc5;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;border:1.3px solid #cebbf6;'>37</button>
    <span class='me-2' style='font-weight:600;color:#7d3bc5;'>All</span>
    <button class='btn btn-light' data-status='pending' style='background:#fff1d8;color:#e0af10;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;'>4</button>
    <span class='me-2' style='font-weight:600;color:#e0af10;'>Pending</span>
    <button class='btn btn-light' data-status='completed' style='background:#ecf9ef;color:#46be7b;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;'>26</button>
    <span class='me-2' style='font-weight:600;color:#46be7b;'>Completed</span>
    <button class='btn btn-light' data-status='rejected' style='background:#fde9e9;color:#f36a6a;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;'>7</button>
    <span class='me-2' style='font-weight:600;color:#f36a6a;'>Rejected</span>
    <button class='btn btn-light' data-status='canceling' style='background:#fffada;color:#dabf33;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;'>0</button>
    <span class='me-2' style='font-weight:600;color:#dabf33;'>Canceling</span>
    <button class='btn btn-light' data-status='cancelled' style='background:#ffe7e7;color:#e6857b;font-weight:600;border-radius:18px;min-width:38px;padding:6px 14px;'>0</button>
    <span class='me-2' style='font-weight:600;color:#e6857b;'>Cancelled</span>
  </div>
  
  <!-- Table -->
  <div class='table-responsive' style='border-radius:11px;overflow:hidden;border:1.3px solid #eceaff;'>
    <table class='table mb-0' style='font-size:14.5px;'>
      <thead style='background:#f6f5fd;'>
        <tr>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Code <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Employee <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Department <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Leave Type <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Count <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Dates <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Approving Authority <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Next Requestee <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'>
            Status <span style='cursor:pointer;'>⇅</span>
          </th>
          <th style='padding:14px 12px;font-weight:600;color:#627b96;border-bottom:1.4px solid #e6e2f2;'></th>
        </tr>
      </thead>
      <tbody id='leavesApprovalTableBody' style='background:#fafbff;'>
        <!-- Sample Data -->
        <tr style='border-bottom:1px solid #eceaff;'>
          <td style='padding:12px;'>RQ-LEV-00522</td>
          <td style='padding:12px;'>
            <div class='d-flex align-items-center gap-2'>
              <img src='https://i.pravatar.cc/40?img=1' style='width:32px;height:32px;border-radius:50%;object-fit:cover;' alt=''>
              <span>Muhammad Hasaan</span>
            </div>
          </td>
          <td style='padding:12px;'>SEO</td>
          <td style='padding:12px;'>Sick/Emergency leave</td>
          <td style='padding:12px;'>1</td>
          <td style='padding:12px;'>Dec 11</td>
          <td style='padding:12px;'>Employee</td>
          <td style='padding:12px;'>
            <div class='d-flex align-items-center gap-2'>
              <img src='https://i.pravatar.cc/40?img=2' style='width:24px;height:24px;border-radius:50%;object-fit:cover;' alt=''>
              <span>HR Official</span>
            </div>
          </td>
          <td style='padding:12px;'>
            <span class='badge' style='background:#eef9fc;color:#20b5e0;border:1px solid #b3e5fc;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;'>Approved by Manager</span>
          </td>
          <td style='padding:12px;'>
            <button class='btn btn-link p-0' style='color:#75819a;font-size:1.2rem;'>⋮</button>
          </td>
        </tr>
        <tr style='border-bottom:1px solid #eceaff;'>
          <td style='padding:12px;'>RQ-LEV-00518</td>
          <td style='padding:12px;'>
            <div class='d-flex align-items-center gap-2'>
              <div style='width:32px;height:32px;border-radius:50%;background:#5a6ad6;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:12px;'>AU</div>
              <span>Abaid ur Rehman</span>
            </div>
          </td>
          <td style='padding:12px;'>Web Development</td>
          <td style='padding:12px;'>Casual Leaves</td>
          <td style='padding:12px;'>0.5</td>
          <td style='padding:12px;'>Dec 11</td>
          <td style='padding:12px;'>Line Manager</td>
          <td style='padding:12px;'>
            <div class='d-flex align-items-center gap-2'>
              <img src='https://i.pravatar.cc/40?img=3' style='width:24px;height:24px;border-radius:50%;object-fit:cover;' alt=''>
              <span>Rizwan Haider Haider</span>
            </div>
          </td>
          <td style='padding:12px;'>
            <span class='badge' style='background:#fff6e7;color:#f79a25;border:1px solid #f7e3c0;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;'>Pending</span>
          </td>
          <td style='padding:12px;'>
            <button class='btn btn-link p-0' style='color:#75819a;font-size:1.2rem;'>⋮</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  
  <!-- Pagination -->
  <div class='d-flex justify-content-between align-items-center mt-3'>
    <div class='d-flex align-items-center gap-2'>
      <span style='color:#75819a;font-size:14px;'>Show</span>
      <select class='form-select form-select-sm' style='width:auto;padding:4px 30px 4px 8px;border-radius:6px;'>
        <option>20</option>
        <option>50</option>
        <option>100</option>
      </select>
      <span style='color:#75819a;font-size:14px;'>entries</span>
    </div>
    <button class='btn btn-link p-0' style='color:#865fff;font-size:1.2rem;'>🔄</button>
  </div>
  `;
  
  overlay.appendChild(sheet);
  document.body.appendChild(overlay);
  
  // Close handlers
  overlay.onclick = function(e) { 
    if(e.target === overlay || e.target.id==='leavesApprovalCloseBtn') {
      overlay.remove(); 
    }
  };
  
  window.addEventListener('keydown', closeLeavesApprovalPanelEsc);
  function closeLeavesApprovalPanelEsc(e) { 
    if(e.key==='Escape') { 
      overlay.remove(); 
      window.removeEventListener('keydown', closeLeavesApprovalPanelEsc); 
    } 
  }
  
  // Tab switching
  sheet.querySelectorAll('[data-tab]').forEach(btn => {
    btn.addEventListener('click', function() {
      sheet.querySelectorAll('[data-tab]').forEach(b => {
        b.classList.remove('btn-tab-active');
        b.style.background = '#fff';
        b.style.color = '#75819a';
        b.style.border = '1px solid #e6e2f2';
      });
      this.classList.add('btn-tab-active');
      this.style.background = '#edeaff';
      this.style.color = '#7d3bc5';
      this.style.border = '1.3px solid #cebbf6';
    });
  });
  
  // Status filter switching
  sheet.querySelectorAll('[data-status]').forEach(btn => {
    btn.addEventListener('click', function() {
      sheet.querySelectorAll('[data-status]').forEach(b => {
        b.classList.remove('btn-status-active');
        b.style.background = '#fff';
        b.style.border = '1px solid #e6e2f2';
      });
      this.classList.add('btn-status-active');
      this.style.background = '#edeaff';
      this.style.border = '1.3px solid #cebbf6';
    });
  });
}
</script>

<!-- Salary Form Modal -->
<div class="modal fade" id="salaryFormModal" tabindex="-1" aria-labelledby="salaryFormModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: #7d3bc5; color: #fff;">
        <h5 class="modal-title" id="salaryFormModalLabel">Create Salary Slip</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="salaryForm">
          @csrf
          <input type="hidden" name="employee_id" id="salaryEmployeeId">
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Employee Name</label>
              <input type="text" class="form-control" id="salaryEmployeeName" name="employee_name" readonly style="background: #f8f9fa;">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Employee ID</label>
              <input type="text" class="form-control" name="employee_code" placeholder="Enter Employee ID">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Department</label>
              <input type="text" class="form-control" name="department" placeholder="Enter Department">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Designation</label>
              <input type="text" class="form-control" name="designation" placeholder="Enter Designation">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Date of Joining</label>
              <input type="date" class="form-control" name="date_of_joining">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Pay Period</label>
              <input type="text" class="form-control" name="pay_period" placeholder="e.g., November, 2025">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Branch</label>
              <input type="text" class="form-control" name="branch" placeholder="Enter Branch">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Location</label>
              <input type="text" class="form-control" name="location" placeholder="Enter Location">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-12">
              <label class="form-label fw-bold">Salary</label>
              <input type="number" class="form-control" name="salary" placeholder="Enter Salary Amount" step="0.01">
            </div>
          </div>
          
          <hr>
          <h6 class="fw-bold mb-3">Earnings</h6>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Actual Salary</label>
              <input type="number" class="form-control" name="actual_salary" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Basic Salary</label>
              <input type="number" class="form-control" name="basic_salary" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">HRA</label>
              <input type="number" class="form-control" name="hra" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Conveyance Allowance</label>
              <input type="number" class="form-control" name="conveyance" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Medical Allowance</label>
              <input type="number" class="form-control" name="medical" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Other Allowances</label>
              <input type="number" class="form-control" name="other_allowances" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <hr>
          <h6 class="fw-bold mb-3">Deductions</h6>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Provident Fund (PF)</label>
              <input type="number" class="form-control" name="pf" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Professional Tax</label>
              <input type="number" class="form-control" name="professional_tax" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Income Tax</label>
              <input type="number" class="form-control" name="income_tax" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Loan / Advance</label>
              <input type="number" class="form-control" name="loan_advance" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Short Time Deduction</label>
              <input type="number" class="form-control" name="short_time_deduction" placeholder="0.00" step="0.01">
            </div>
            <div class="col-md-6">
              <label class="form-label">Other Deductions</label>
              <input type="number" class="form-control" name="other_deductions" placeholder="0.00" step="0.01">
            </div>
          </div>
          
          <hr>
          <h6 class="fw-bold mb-3">Payment Details</h6>
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Payment Mode</label>
              <select class="form-control" name="payment_mode">
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cash">Cash</option>
                <option value="Cheque">Cheque</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Bank Name</label>
              <input type="text" class="form-control" name="bank_name" placeholder="Enter Bank Name">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-12">
              <label class="form-label">Account Number</label>
              <input type="text" class="form-control" name="account_number" placeholder="Enter Account Number">
            </div>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary" style="background: #7d3bc5; border-color: #7d3bc5;">Generate Payslip</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Payslip View Modal -->
<div class="modal fade" id="payslipViewModal" tabindex="-1" aria-labelledby="payslipViewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header" style="background: #7d3bc5; color: #fff;">
        <h5 class="modal-title" id="payslipViewModalLabel">Payslip</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="payslipContent" style="background: #f8f9fa; padding: 30px;">
        <!-- Payslip content will be generated here -->
      </div>
    </div>
  </div>
</div>

<script>
// Handle salary form submission
document.addEventListener('DOMContentLoaded', function() {
  const salaryForm = document.getElementById('salaryForm');
  if (salaryForm) {
    salaryForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      
      // Calculate totals
      const actualSalary = parseFloat(formData.get('actual_salary') || 0);
      const basicSalary = parseFloat(formData.get('basic_salary') || 0);
      const hra = parseFloat(formData.get('hra') || 0);
      const conveyance = parseFloat(formData.get('conveyance') || 0);
      const medical = parseFloat(formData.get('medical') || 0);
      const otherAllowances = parseFloat(formData.get('other_allowances') || 0);
      
      const totalEarnings = actualSalary || (basicSalary + hra + conveyance + medical + otherAllowances);
      
      const pf = parseFloat(formData.get('pf') || 0);
      const professionalTax = parseFloat(formData.get('professional_tax') || 0);
      const incomeTax = parseFloat(formData.get('income_tax') || 0);
      const loanAdvance = parseFloat(formData.get('loan_advance') || 0);
      const shortTimeDeduction = parseFloat(formData.get('short_time_deduction') || 0);
      const otherDeductions = parseFloat(formData.get('other_deductions') || 0);
      
      const totalDeductions = pf + professionalTax + incomeTax + loanAdvance + shortTimeDeduction + otherDeductions;
      const netPayable = totalEarnings - totalDeductions;
      
      // Generate payslip HTML
      generatePayslipHTML(formData, totalEarnings, totalDeductions, netPayable);
      
      // Close salary form modal
      const salaryModal = bootstrap.Modal.getInstance(document.getElementById('salaryFormModal'));
      if (salaryModal) salaryModal.hide();
      
      // Show payslip view modal
      const payslipModal = new bootstrap.Modal(document.getElementById('payslipViewModal'));
      payslipModal.show();
    });
  }
});

// Generate payslip HTML
function generatePayslipHTML(formData, totalEarnings, totalDeductions, netPayable) {
  const employeeName = formData.get('employee_name') || 'N/A';
  const employeeCode = formData.get('employee_code') || 'N/A';
  const department = formData.get('department') || 'N/A';
  const designation = formData.get('designation') || 'N/A';
  const doj = formData.get('date_of_joining') || 'N/A';
  const payPeriod = formData.get('pay_period') || 'N/A';
  const branch = formData.get('branch') || 'N/A';
  const location = formData.get('location') || 'N/A';
  const salary = formData.get('salary') || '0';
  
  const actualSalary = parseFloat(formData.get('actual_salary') || 0);
  const basicSalary = parseFloat(formData.get('basic_salary') || 0);
  const hra = parseFloat(formData.get('hra') || 0);
  const conveyance = parseFloat(formData.get('conveyance') || 0);
  const medical = parseFloat(formData.get('medical') || 0);
  const otherAllowances = parseFloat(formData.get('other_allowances') || 0);
  
  const pf = parseFloat(formData.get('pf') || 0);
  const professionalTax = parseFloat(formData.get('professional_tax') || 0);
  const incomeTax = parseFloat(formData.get('income_tax') || 0);
  const loanAdvance = parseFloat(formData.get('loan_advance') || 0);
  const shortTimeDeduction = parseFloat(formData.get('short_time_deduction') || 0);
  const otherDeductions = parseFloat(formData.get('other_deductions') || 0);
  
  const paymentMode = formData.get('payment_mode') || 'N/A';
  const bankName = formData.get('bank_name') || 'N/A';
  const accountNumber = formData.get('account_number') || 'N/A';
  
  // Convert number to words (simplified)
  function numberToWords(num) {
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    
    if (num === 0) return 'Zero';
    if (num < 20) return ones[num];
    if (num < 100) return tens[Math.floor(num / 10)] + (num % 10 !== 0 ? ' ' + ones[num % 10] : '');
    if (num < 1000) return ones[Math.floor(num / 100)] + ' Hundred' + (num % 100 !== 0 ? ' ' + numberToWords(num % 100) : '');
    if (num < 100000) return numberToWords(Math.floor(num / 1000)) + ' Thousand' + (num % 1000 !== 0 ? ' ' + numberToWords(num % 1000) : '');
    return 'Large Number';
  }
  
  const netPayableWords = numberToWords(Math.floor(netPayable)) + ' Rupees Only';
  
  const payslipHTML = `
    <div style="background: white; padding: 30px; border-radius: 8px; max-width: 800px; margin: 0 auto;">
      <!-- Company Header -->
      <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #7d3bc5; margin: 0; font-size: 28px; font-weight: bold;">COMPANY NAME</h2>
        <p style="color: #666; margin: 5px 0;">Company Address | Contact: 123-456-7890 | Email: info@company.com</p>
      </div>
      
      <!-- Salary Slip Banner -->
      <div style="background: #7d3bc5; color: white; padding: 15px; text-align: center; margin-bottom: 20px; border-radius: 5px;">
        <h3 style="margin: 0; font-size: 24px; font-weight: bold;">SALARY SLIP</h3>
      </div>
      
      <!-- Employee Details -->
      <div style="background: #7d3bc5; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        <h5 style="margin: 0; font-weight: bold;">Employee Details</h5>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
        <div><strong>Employee Name:</strong> ${employeeName}</div>
        <div><strong>Employee ID:</strong> ${employeeCode}</div>
        <div><strong>Department:</strong> ${department}</div>
        <div><strong>Designation:</strong> ${designation}</div>
        <div><strong>Date of Joining:</strong> ${doj}</div>
        <div><strong>Pay Period:</strong> ${payPeriod}</div>
        <div><strong>Branch:</strong> ${branch}</div>
        <div><strong>Location:</strong> ${location}</div>
      </div>
      
      <!-- Earnings and Deductions -->
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <!-- Earnings -->
        <div>
          <div style="background: #7d3bc5; color: white; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
            <h5 style="margin: 0; font-weight: bold;">Earnings</h5>
          </div>
          <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #f8f9fa;">
              <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Earnings</th>
              <th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Amount</th>
            </tr>
            ${actualSalary > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Actual Salary</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${actualSalary.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${basicSalary > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Basic Salary</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${basicSalary.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${hra > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">HRA</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${hra.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${conveyance > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Conveyance Allowance</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${conveyance.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${medical > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Medical Allowance</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${medical.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${otherAllowances > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Other Allowances</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${otherAllowances.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            <tr style="background: #f0f0f0; font-weight: bold;">
              <td style="padding: 8px; border: 1px solid #ddd;">Total Earnings</td>
              <td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${totalEarnings.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
            </tr>
          </table>
        </div>
        
        <!-- Deductions -->
        <div>
          <div style="background: #7d3bc5; color: white; padding: 10px; border-radius: 5px; margin-bottom: 10px;">
            <h5 style="margin: 0; font-weight: bold;">Deductions</h5>
          </div>
          <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #f8f9fa;">
              <th style="padding: 10px; text-align: left; border: 1px solid #ddd;">Deductions</th>
              <th style="padding: 10px; text-align: right; border: 1px solid #ddd;">Amount</th>
            </tr>
            ${pf > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Provident Fund (PF)</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${pf.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${professionalTax > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Professional Tax</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${professionalTax.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${incomeTax > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Income Tax</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${incomeTax.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${loanAdvance > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Loan / Advance</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${loanAdvance.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${shortTimeDeduction > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Short Time Deduction</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${shortTimeDeduction.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            ${otherDeductions > 0 ? `<tr><td style="padding: 8px; border: 1px solid #ddd;">Other Deductions</td><td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${otherDeductions.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td></tr>` : ''}
            <tr style="background: #f0f0f0; font-weight: bold;">
              <td style="padding: 8px; border: 1px solid #ddd;">Total Deductions</td>
              <td style="padding: 8px; text-align: right; border: 1px solid #ddd;">Rs ${totalDeductions.toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
            </tr>
          </table>
        </div>
      </div>
      
      <!-- Net Salary -->
      <div style="background: #7d3bc5; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        <h5 style="margin: 0; font-weight: bold;">Net Salary</h5>
      </div>
      <div style="margin-bottom: 20px;">
        <div style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">
          Net Pay: Rs ${netPayable.toLocaleString('en-IN', {minimumFractionDigits: 2})}
        </div>
        <div style="color: #666;">
          Net Pay (in words): ${netPayableWords}
        </div>
      </div>
      
      <!-- Payment Details -->
      <div style="background: #7d3bc5; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        <h5 style="margin: 0; font-weight: bold;">Payment Details</h5>
      </div>
      <div style="margin-bottom: 20px;">
        <div><strong>Payment Mode:</strong> ${paymentMode}</div>
        <div><strong>Bank Name:</strong> ${bankName}</div>
        <div><strong>Account Number:</strong> ${accountNumber}</div>
      </div>
      
      <!-- Footer -->
      <div style="border-top: 1px solid #ddd; padding-top: 15px; margin-top: 30px; font-size: 12px; color: #666;">
        <div style="margin-bottom: 10px;">
          This is a computer-generated salary slip and does not require a signature.
        </div>
        <div style="display: flex; justify-content: space-between;">
          <div></div>
          <div style="text-align: right;">
            <div>Authorized By: ....................................</div>
            <div style="margin-top: 5px;">Date: ....................................</div>
          </div>
        </div>
      </div>
    </div>
  `;
  
  document.getElementById('payslipContent').innerHTML = payslipHTML;
}
</script>
</body>
</html>
