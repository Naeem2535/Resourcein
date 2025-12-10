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
    </style>
    @yield('head-extra')
</head>
<body>
<div class="container-fluid">
    <div class="row flex-nowrap">
        <nav class="col-auto px-0 custom-sidebar">
            <div class="sidebar-logo">
                <!-- SVG or img logo -->
                <svg height="36" width="36" fill="#865fff" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="27" stroke="#865fff" stroke-width="4" fill="none"/><circle cx="30" cy="30" r="10" stroke="#865fff" stroke-width="3" fill="none"/><circle cx="30" cy="30" r="3" fill="#865fff"/><rect x="28" y="15" width="4" height="18" fill="#865fff" rx="2"/></svg>
            </div>
            <div class="sidebar-menu">
                <a class="sidebar-link @if(request()->is('admin/dashboard')) active @endif" href="/admin/dashboard">
                    <span class="sidebar-icon" style="color:#825fff;"><svg width="23" height="23" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span>
                    <span class="sidebar-label">Dashboard</span>
                </a>
                <a class="sidebar-link" href="#" id="openEmpSidebar" data-emp-slide>
                    <span class="sidebar-icon">👥</span>
                    <span class="sidebar-label">People</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon">💸</span>
                    <span class="sidebar-label">Payroll</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon"><svg width="22" height="22" fill="none" stroke="#b8b7cc" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2.2"/><path d="M16 3v4M8 3v4" /></svg></span>
                    <span class="sidebar-label">Attendance</span>
                </a>
                <a class="sidebar-link" href="#">
                    <span class="sidebar-icon">❓</span>
                    <span class="sidebar-label">Requests</span>
                </a>
                <a class="sidebar-link" href="#">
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
        </nav>
        <!-- Employee Slide-out Sidebar -->
        <div id="peopleSidebar" class="emp-sidebar-panel">
            <div class="emp-sidebar-head d-flex justify-content-between align-items-center px-3 pt-3 pb-2">
                <span class="fw-bold" style="font-size:1.09rem;">Employees</span>
                <button onclick="togglePeopleSidebar()" class="btn btn-link p-0" style="font-size:1.5rem; color:#865fff;">×</button>
            </div>
            <div class="emp-sidebar-scroll px-3 pb-2">
            @foreach([
              ['name' => 'Adeel Zafar', 'pic' => 'https://randomuser.me/api/portraits/men/45.jpg', 'role'=>'Web Developer'],
              ['name' => 'Aliya Khan', 'pic' => 'https://randomuser.me/api/portraits/women/65.jpg', 'role'=>'Designer'],
              ['name' => 'Usman Tariq', 'pic' => 'https://randomuser.me/api/portraits/men/33.jpg', 'role'=>'HR Manager'],
              ['name' => 'Sana Rizvi', 'pic' => 'https://randomuser.me/api/portraits/women/54.jpg', 'role'=>'Accounts'],
            ] as $emp)
              <div class="emp-row mb-2">
                <img src="{{$emp['pic']}}" alt="profile" />
                <div class="emp-info-col">
                  <span class="emp-name">{{$emp['name']}}</span>
                  <span class="emp-role">{{$emp['role']}}</span>
                </div>
              </div>
            @endforeach
            </div>
        </div>
        <div id="sidebarOverlay" class="emp-sidebar-overlay" onclick="togglePeopleSidebar()" style="display:none;"></div>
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
        <main class="col dashboard-main ps-0 ms-0">
            <div class="top-navbar d-flex justify-content-between align-items-center px-3 py-2 shadow-sm mb-3">
                <div class="d-flex align-items-center">
                    <span class="nav-search-icon me-3">
                        <svg width="24" height="24" fill="none" stroke="#789" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="18" y1="18" x2="15.5" y2="15.5"/></svg>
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
<script>
// Utility close for all overlays
function closeAllPanels(except) {
  if (!except || except !== 'people') { try {document.getElementById('peopleSidebar').classList.remove('open');} catch{} try {document.getElementById('sidebarOverlay').style.display='none'; document.getElementById('sidebarOverlay').classList.remove('show');} catch{} }
  if (!except || except !== 'report') { try {document.getElementById('reportSidebar').classList.remove('open');} catch{} try {document.getElementById('reportOverlay').style.display='none'; document.getElementById('reportOverlay').classList.remove('show');} catch{} }
  if (!except || except !== 'allreports') { try {document.getElementById('allReportsSheet').classList.remove('open');} catch{} try {document.getElementById('allReportsOverlay').classList.remove('open','show'); setTimeout(()=>{document.getElementById('allReportsOverlay').style.display='none';}, 260);} catch{} }
}
// People sidebar toggle
const empBtn = document.getElementById('openEmpSidebar');
const empPanel = document.getElementById('peopleSidebar');
const empOverlay = document.getElementById('sidebarOverlay');
if(empBtn && empPanel && empOverlay) {
  empBtn.onclick = function(e) {
    e.preventDefault();
    const isOpen = empPanel.classList.contains('open');
    if(isOpen) {
      empPanel.classList.remove('open');
      empOverlay.classList.remove('show');
      setTimeout(()=>{empOverlay.style.display='none';},200);
    } else {
      closeAllPanels('people');
      empPanel.classList.add('open');
      empOverlay.classList.add('show');
      empOverlay.style.display='block';
    }
  };
  empOverlay.onclick = () => { empPanel.classList.remove('open'); empOverlay.classList.remove('show'); setTimeout(()=>{empOverlay.style.display='none';},200); };
  const empCloseBtn = empPanel.querySelector('button');
  if(empCloseBtn) empCloseBtn.onclick = () => { empPanel.classList.remove('open'); empOverlay.classList.remove('show'); setTimeout(()=>{empOverlay.style.display='none';},200); };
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
</script>
@yield('body-extra')
</body>
</html>
