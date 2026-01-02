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
@import url('https://fonts.googleapis.com/css?family=Inter:wght@400;500;600;700&display=swap');
html, body, input, button, select, textarea, .btn, .form-control, .fw-bold, .sidebar-label, .dashboard-main, h1, h2, h3, h4, h5, h6, span, td, th, .table, .dropdown-menu {
  font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Open Sans', 'Helvetica Neue', Arial, sans-serif !important;
}
        body { background: #f7faff; }
        .custom-sidebar {
            min-height: 100vh;
            background: #fff;
            box-shadow: 0 2px 16px #bbaef910, 0 1px 0 #f9f7ff;
            width: 74px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-right: 15px;
            border-right: 2px dotted #e2e3f6;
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
            background: #f1ecfc;
            color: #865fff !important;
            box-shadow: 0 2px 8px #bbaef920;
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
        }
        @media (max-width: 900px) {
            .dashboard-main { padding-left: 7px !important; padding-right: 7px !important; }
        }
        .top-navbar {
  background: #fff;
  border-bottom: 1.3px solid #f3f1fa;
  border-radius: 0 0 18px 18px;
  box-shadow: 0 2px 13px #ececff16;
  min-height: 50px;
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
    z-index: 1029;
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
    z-index: 1005;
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
    background: #fff;
    box-shadow: 2px 0 28px #ab97e44b;
    border-radius: 0 20px 20px 0;
    z-index: 1030;
    transform: translateX(-105%);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.22s cubic-bezier(.57,.77,.93,.67), opacity 0.18s;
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
  border-radius: 7px;
  background: #f7f5fa;
  cursor: pointer;
  padding: 10px 8px 10px 10px;
  font-size: 15px;
  font-weight: 500;
  color: #7b7999;
  transition: background 0.13s,color 0.13s;
  display: flex;
  align-items: center;
}
.report-item.active, .report-item:hover {
  background: #ece7fa;
  color: #7b3bc5;
}
.report-item-icon {
  margin-right: 8px;
}
.all-reports-overlay {
    position: fixed;
    left: 0; top: 0; width: 100vw; height: 100vh; z-index: 1175;
    background: rgba(80,54,125,0.15);
    transition: opacity 0.22s;
    opacity:0; pointer-events:none;
}
.all-reports-overlay.open,.all-reports-overlay.show { opacity:1; pointer-events: auto; }
.all-reports-sheet {
    position: fixed;
    left: 85px;
    top: 0; height:100vh; z-index: 1180;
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
  overlay.style = 'position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1400;background:rgba(80,54,125,0.13);transition:opacity 0.2s;display:block;';

  // Sheet
  let sheet = document.createElement('div');
  sheet.style = 'position:fixed;left:74px;top:0;height:100vh;z-index:1410;background:#fff;box-shadow:2px 0 28px #af9bef26,0 8px 18px #c5abf52a;border-radius:0 22px 22px 0;min-width:825px;max-width:1060px;width:61vw;padding:38px 38px 28px 38px;overflow-y:auto;transition:transform 0.27s cubic-bezier(.57,.77,.93,.67),opacity 0.23s;opacity:1;';
  sheet.innerHTML = `
  <div class='d-flex justify-content-between align-items-center' style='margin-bottom:0.8rem;'>
    <div>
      <h2 class='mb-0 fw-bold' style='font-size:2rem;color:#50516c;'>Loan & Advance Request</h2>
      <div class='text-muted mb-2' style='font-size:1.01rem;'>Manage loan and advance requests from one place.</div>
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
        <h2 class='mb-0 fw-bold' style='font-size:2rem;color:#50516c;'>Loan & Advances Request <span style='font-weight:500;font-size:1.3rem;color:#b7b7b7;'>Create</span></h2>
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
              <div class="report-item d-flex align-items-center mb-2">
                <span class="report-item-icon" style="font-size:1.28rem; color:#b8b7cc; margin-right:8px;">🗂️</span>
                <span>Generate Reports</span>
                <span style="margin-left:auto; color:#bbb;">›</span>
              </div>
            </div>
        </div>
        <div id="reportOverlay" class="emp-sidebar-overlay" onclick="toggleReportSidebar()" style="display:none;"></div>
        <div id="allReportsOverlay" class="all-reports-overlay" onclick="closeAllReportsOverlay()" style="display:none;"></div>
        <div id="allReportsSheet" class="all-reports-sheet">
          <div class="d-flex justify-content-between align-items-center report-sheet-header">
            <div>
              <h2 class="mb-0" style="font-weight:700;font-size:2rem;">All Reports</h2>
              <div class="text-muted" style="font-size:1.01rem;">Manage reports from one place</div>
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
            <div class="payroll-sidebar-scroll px-2 pb-2 d-flex align-items-center" style="margin-top:23px;">
              <div style="display:flex;align-items:center;gap:11px;">
                <span style="background:#edeaff;display:inline-flex;align-items:center;justify-content:center;padding:5px 7px 5px 7px;border-radius:9px 9px 10px 7px;">
                  <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><rect width="24" height="24" rx="7" fill="none"/><rect x="4.3" y="5.4" width="15.2" height="13.2" rx="3.1" fill="#edeaff"/><rect x="6.6" y="7.3" width="10.6" height="8.6" rx="2.3" fill="#e4dcfb"/><rect x="9.5" y="10.1" width="6.2" height="1.4" rx="0.65" fill="#9b83f8"/><rect x="9.7" y="12.17" width="4.85" height="1.1" rx="0.55" fill="#bb96fd"/><circle cx="14.8" cy="13.73" r="0.6" fill="#8f65f8"/></svg>
                </span>
                <span class="fw-bold" style="font-size:16px;color:#6e7796;letter-spacing:.02em;">Payslips</span>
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
// Report sidebar toggle
const repBtn = document.getElementById('openReportSidebar');
const repPanel = document.getElementById('reportSidebar');
const repOverlay = document.getElementById('reportOverlay');
if(repBtn && repPanel && repOverlay) {
  repBtn.onclick = function(e) {
    e.preventDefault();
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
  };
  repOverlay.onclick = () => { repPanel.classList.remove('open'); repOverlay.classList.remove('show'); setTimeout(()=>{repOverlay.style.display='none';},200); };
  const repCloseBtn = repPanel.querySelector('button');
  if(repCloseBtn) repCloseBtn.onclick = () => { repPanel.classList.remove('open'); repOverlay.classList.remove('show'); setTimeout(()=>{repOverlay.style.display='none';},200); };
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
        <div id='searchNavModalBox' style='position:fixed;top:25px;left:0;right:0;z-index:3000;margin:0 auto;width:720px;max-width:96vw;height:400px;overflow:auto;background:#fff;border-radius:16px;box-shadow:0 8px 40px #7266b826,0 2px 4px #cdc6fd14;font-family:Inter,sans-serif;font-size:15px;'>
          <div style='background:#873fff0b;padding:17px 19px 11px 18px;display:flex;align-items:center;justify-content:space-between;'>
            <div style="color:#863cff;font-weight:700;font-size:1.26rem; letter-spacing:.01em;display:flex;align-items:center;gap:11px;">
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
    modalOverlay.style.zIndex = 2999;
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
</script>
</body>
</html>
