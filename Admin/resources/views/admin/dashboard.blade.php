@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="slider-wrapper position-relative px-0" style="min-height:100px; overflow-x: hidden; width:100vw;">
  <div class="card-slider mb-4" style="margin-top: 15px; width:100vw;">
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#edeef0; border-top:3px solid #606b75;">
          <div class="fw-bold text-dark mb-1">Planned Shifts</div>
          <div class="fs-5 text-secondary mb-1">67</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#eaf5ec; border-top:3px solid #33795a;">
          <div class="fw-bold text-success mb-1">Present</div>
          <div class="fs-5 text-success mb-1">43</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#f7eaea; border-top:3px solid #883737;">
          <div class="fw-bold text-danger mb-1">Absents</div>
          <div class="fs-5 text-danger mb-1">24</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#e8f3f8; border-top:3px solid #389fbf;">
          <div class="fw-bold text-info mb-1">Holiday</div>
          <div class="fs-5 text-info mb-1">0</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#e1f6fa; border-top:3px solid #27a6be;">
          <div class="fw-bold text-info mb-1">Leaves</div>
          <div class="fs-5 text-info mb-1">0</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#eaf8fa; border-top:3px solid #57b2c9;">
          <div class="fw-bold text-info mb-1">Day Off</div>
          <div class="fs-5 text-info mb-1">3</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#edeffe; border-top:3px solid #5a6ad6;">
          <div class="fw-bold text-primary mb-1">WFH</div>
          <div class="fs-5 text-primary mb-1">0</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#f8edfa; border-top:3px solid #b060b8;">
          <div class="fw-bold text-purple mb-1">Early Left</div>
          <div class="fs-5 text-purple mb-1">0</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#fdf5e7; border-top:3px solid #f3bc5a;">
          <div class="fw-bold text-warning mb-1">Travel</div>
          <div class="fs-5 text-warning mb-1">0</div>
      </div>
      <div class="stat-card d-flex flex-column justify-content-center align-items-center" style="background:#ede8fc; border-top:3px solid #8073bc;">
          <div class="fw-bold text-purple mb-1">Late Arrivals</div>
          <div class="fs-5 text-purple mb-1">12</div>
      </div>
  </div>
</div>

<div class="container-attendance">
  <div class="row mt-2 mb-2 g-2 align-items-stretch">
      <div class="col-lg-4 col-md-6 col-12 mb-2">
          <div class="card summary-card summary-worked shadow-sm p-0 h-100">
              <div class="card-body text-center">
                  <span class="fw-bold small">Total Worked Minutes</span>
                  <div style="font-size:1.25rem;font-weight:500;">19,800</div>
              </div>
          </div>
      </div>
      <div class="col-lg-4 col-md-6 col-12 mb-2">
          <div class="card summary-card summary-short shadow-sm p-0 h-100">
              <div class="card-body text-center">
                  <span class="fw-bold small">Short Minutes</span>
                  <div style="font-size:1.25rem;font-weight:500;">345</div>
              </div>
          </div>
      </div>
  </div>

  <div class="row">
      <div class="col-12">
          <div class="card attendance-card shadow-sm" style="font-size:0.97rem; border-radius:15px; background:#fff;">
              <div class="card-body" style="padding: 1.2rem 1rem; border-radius:15px;">
                  <div class="d-flex justify-content-between align-items-center mb-3 attendance-header-row" style="border-bottom:1.3px solid #f3f1fa; padding-bottom:8px;">
                      <h5 class="fw-bold mb-0" style="font-size:1.13rem; color:#282047;">Employee Attendance Records</h5>
                      <a href="/admin/attendance" class="btn btn-sm btn-primary px-3 py-2">View All</a>
                  </div>
                  <div class="table-responsive">
                  <table class="table attendance-table mb-0" style="font-size:0.97rem; min-width:740px;">
                      <thead class="attendance-table-head">
                          <tr>
                              <th>Date</th>
                              <th>Employee</th>
                              <th>Check In</th>
                              <th>Check Out</th>
                              <th>Status</th>
                              <th>Actions</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr class="attendance-table-row">
                              <td colspan="6" class="text-center">Sample data here</td>
                          </tr>
                      </tbody>
                  </table>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

<style>
.card-slider, .card-slider .slick-list, .slider-wrapper { width: 100% !important; overflow: visible !important; position: relative !important; }
.slick-custom-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  display: flex!important;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: rgba(142,126,237,0.08);
  border: 2px solid #cfbffa;
  color: #6a40e5;
  box-shadow: 0 2px 9px #d5d0ea77, 0 2px 8px #e6e2f1;
  transition: background 0.22s, color 0.13s, border-color 0.13s, box-shadow 0.2s;
  z-index: 99 !important;
  font-size: 1.4rem;
  cursor: pointer;
  outline: none;
  pointer-events: all !important;
  opacity: 1 !important;
  font-weight: bold;
  background-clip: padding-box;
  border-style: solid;
}
.slick-custom-arrow-left { left: 0 !important; }
.slick-custom-arrow-right { right: 0 !important; }
.slick-custom-arrow:hover, .slick-custom-arrow:focus {
  background: #edeafd;
  color: #3827b1;
  border-color: #a390ec;
  box-shadow: 0 4px 18px #bcb2f34b, 0 2px 8px #e6e2f1;
}
.slick-custom-arrow.slick-disabled {
  opacity: 0.32 !important;
  pointer-events: none !important;
}
.slick-custom-arrow span {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.45rem;
  font-weight: 700;
  margin-top: -1px;
}
* { box-sizing: border-box; margin:0; padding:0; }
html, body, .container-fluid, .row, .dashboard-main, .slider-wrapper, .card-slider {
  margin: 0 !important;
  padding: 0 !important;
  box-sizing: border-box !important;
  overflow-x: hidden !important;
}
.card-slider { position: relative !important; overflow-x: visible !important; }
.slick-custom-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  display: flex !important;
  justify-content: center;
  align-items: center;
  z-index: 50 !important;
  opacity: 1 !important;
  pointer-events: all !important;
}
.slick-custom-arrow-left { left: 0 !important; }
.slick-custom-arrow-right { right: 0 !important; }
.slick-custom-arrow.slick-disabled {
  opacity: 0.4 !important;
  pointer-events: none !important;
}
.container-attendance {
  max-width: 1150px;
  margin: 0 auto;
  width:90%;
}
.stat-card {
    border-radius: 12px;
    padding: 0.7rem 1.2rem;
    min-height: 100px;
    box-shadow: 0 1px 3px #00000010;
    transition: box-shadow .2s;
    border: none;
    margin: 0 7px;
    width: 280px !important;
    max-width:100%;
    font-size: 1rem;
    background-clip: padding-box;
}
.stat-card:hover {
    box-shadow: 0 4px 18px #0002;
    cursor: pointer;
    opacity: 0.97;
}
.text-purple { color: #6f42c1 !important; }
.card-slider .stat-card { width: 280px; max-width:100%; }
.card-slider { margin-left: -6px; margin-right: -6px; position:relative; overflow-x: hidden; width:100vw !important; }
.card-slider .slick-list { overflow-x: hidden !important; }
.card-slider .slick-track { box-sizing: border-box; }
.summary-card {
  min-height: 85px;
  width: 100%; /* grid based, but inner row handles width */
  border-left: 7px solid #b59bf6;
  background: linear-gradient(90deg,#fbf8ff 60%, #f8f5fc 100%);
  box-shadow: 0 2px 11px #e6e3f422, 0 1.5px 4px #efebfd61;
  transition: box-shadow 0.18s, border-color 0.18s;
}
.summary-worked { border-left-color: #6f4ef6; }
.summary-short  { border-left-color: #f6ae35; }
.summary-card .card-body {
  padding-top: 0.7rem; padding-bottom:0.7rem;
}
.attendance-card {
  border-radius: 15px;
  background: #fff;
  box-shadow: 0 2px 13px #ececff16, 0 1px 3px #ececff12;
  border: 1.5px solid #f3f1fa;
}
.attendance-header-row {
  border-bottom: 1.1px solid #eee;
  margin-bottom: 0.4rem;
}
.attendance-table {
  border-radius: 9px;
  overflow: hidden;
  border: 1px solid #f3f1fa;
}
.attendance-table-head th {
  background: #faf7fd;
  color: #452799;
  font-size: 1.06rem;
  font-weight: 600;
  letter-spacing: 0.02em;
  border-bottom: 1.5px solid #ede8fb;
  padding-top: 13px;
  padding-bottom: 14px;
}
.attendance-table th, .attendance-table td {
  text-align: center;
  vertical-align: middle;
  padding: 11px 0;
}
.attendance-table-row:hover td {
  background: #f5f2fa;
  transition: background 0.15s;
}
.table-responsive {
  border-radius: 11px;
  overflow-x:auto;
}
@media (max-width: 1400px) {
  .stat-card, .card-slider .stat-card { width: 220px !important; min-width:140px; max-width:100%; }
  .container-attendance { max-width: 98vw; width: 98%; }
}
@media (max-width: 1200px) {
  .stat-card, .card-slider .stat-card { width: 45vw !important; min-width:140px; max-width:100%; }
  .container-attendance { max-width: 100vw; width: 100%; }
}
@media (max-width: 600px) {
  .stat-card, .card-slider .stat-card { width: 90vw !important; min-width:110px; max-width:100%; }
}
@media (max-width: 900px) {
  .slick-custom-arrow { width: 30px; height: 30px; font-size: 1.1rem; }
  .slick-custom-arrow-left { left: 0 !important; display:flex!important; opacity:1!important; }
  .slick-custom-arrow-right { right: 0 !important; display:flex!important; opacity:1!important; }
}
@media (max-width: 992px) { .summary-card {min-height:60px;} }
</style>
@endsection

@section('body-extra')
<script>
$(document).ready(function(){
    $('.card-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        dots: false,
        arrows: true,
        infinite: true,
        prevArrow: '<button type="button" class="slick-custom-arrow slick-custom-arrow-left" aria-label="Previous"><span>&lt;</span></button>',
        nextArrow: '<button type="button" class="slick-custom-arrow slick-custom-arrow-right" aria-label="Next"><span>&gt;</span></button>',
        responsive: [
            { breakpoint: 1400, settings: { slidesToShow: 3 }},
            { breakpoint: 1200, settings: { slidesToShow: 2 }},
            { breakpoint: 900, settings: { slidesToShow: 1 }},
        ]
    });
});
</script>
@endsection
