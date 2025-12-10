@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="slider-wrapper position-relative px-0" style="min-height:88px;">
  <div class="card-slider mb-4" style="margin-top: 15px;">
      <div class="stat-card" style="background:#edeef0; border-top:3px solid #606b75;">
          <div class="fw-bold text-dark mb-1">Planned Shifts</div>
          <div class="fs-6 text-secondary mb-1">67</div>
      </div>
      <div class="stat-card" style="background:#eaf5ec; border-top:3px solid #33795a;">
          <div class="fw-bold text-success mb-1">Present</div>
          <div class="fs-6 text-success mb-1">43</div>
      </div>
      <div class="stat-card" style="background:#f7eaea; border-top:3px solid #883737;">
          <div class="fw-bold text-danger mb-1">Absents</div>
          <div class="fs-6 text-danger mb-1">24</div>
      </div>
      <div class="stat-card" style="background:#e8f3f8; border-top:3px solid #389fbf;">
          <div class="fw-bold text-info mb-1">Holiday</div>
          <div class="fs-6 text-info mb-1">0</div>
      </div>
      <div class="stat-card" style="background:#e1f6fa; border-top:3px solid #27a6be;">
          <div class="fw-bold text-info mb-1">Leaves</div>
          <div class="fs-6 text-info mb-1">0</div>
      </div>
      <div class="stat-card" style="background:#eaf8fa; border-top:3px solid #57b2c9;">
          <div class="fw-bold text-info mb-1">Day Off</div>
          <div class="fs-6 text-info mb-1">3</div>
      </div>
      <div class="stat-card" style="background:#edeffe; border-top:3px solid #5a6ad6;">
          <div class="fw-bold text-primary mb-1">WFH</div>
          <div class="fs-6 text-primary mb-1">0</div>
      </div>
      <div class="stat-card" style="background:#f8edfa; border-top:3px solid #b060b8;">
          <div class="fw-bold text-purple mb-1">Early Left</div>
          <div class="fs-6 text-purple mb-1">0</div>
      </div>
      <div class="stat-card" style="background:#fdf5e7; border-top:3px solid #f3bc5a;">
          <div class="fw-bold text-warning mb-1">Travel</div>
          <div class="fs-6 text-warning mb-1">0</div>
      </div>
      <div class="stat-card" style="background:#ede8fc; border-top:3px solid #8073bc;">
          <div class="fw-bold text-purple mb-1">Late Arrivals</div>
          <div class="fs-6 text-purple mb-1">12</div>
      </div>
  </div>
</div>

<div class="row mt-2 mb-2 g-2 align-items-stretch">
    <div class="col-lg-4 col-md-6 col-12 mb-2">
        <div class="card shadow-sm p-0 h-100">
            <div class="card-body text-center" style="padding: 0.6rem 0.2rem;">
                <span class="fw-bold small">Total Worked Minutes</span>
                <div style="font-size:1.08rem;font-weight:500;">19,800</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 col-12 mb-2">
        <div class="card shadow-sm p-0 h-100">
            <div class="card-body text-center" style="padding: 0.6rem 0.2rem;">
                <span class="fw-bold small">Short Minutes</span>
                <div style="font-size:1.08rem;font-weight:500;">345</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm" style="font-size:0.95rem">
            <div class="card-body" style="padding: 0.9rem 0.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold mb-0" style="font-size:1.02rem">Employee Attendance Records</h5>
                    <a href="/admin/attendance" class="btn btn-sm btn-primary px-2 py-1">View All</a>
                </div>
                <table class="table table-hover mb-0" style="font-size:0.95rem">
                    <thead>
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
                        <tr>
                            <td colspan="6" class="text-center">Sample data here</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    border-radius: 12px;
    padding: 0.75rem 1.1rem;
    min-height: 66px;
    box-shadow: 0 1px 3px #00000010;
    transition: box-shadow .2s;
    border: none;
    margin: 0 7px;
    width: 265px !important;
    font-size: 1rem;
}
.stat-card:hover {
    box-shadow: 0 4px 18px #0002;
    cursor: pointer;
    opacity: 0.97;
}
.text-purple { color: #6f42c1 !important; }
.card-slider .stat-card { width: 265px; }
.card-slider .slick-arrow { z-index: 4; }
.card-slider { margin-left: -6px;margin-right: -6px; }
.slick-custom-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: #fff;
    border: 1.5px solid #d4cfff;
    border-radius: 50%;
    width: 38px;
    height: 38px;
    font-size: 1.5rem;
    color: #865fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, box-shadow 0.2s, color 0.15s;
    box-shadow: 0 2px 8px #e6e2f1;
    cursor: pointer;
    padding: 0;
    outline: none;
    border-style: solid;
}
.slick-custom-arrow:focus,
.slick-custom-arrow:hover {
    background: #f7f2ff;
    color: #452faa;
    border-color: #bbaef9;
    box-shadow: 0 2px 12px #e4dbfd;
}
.slick-custom-arrow-left { left: -65px !important; }
.slick-custom-arrow-right { right: -65px !important; }
@media (max-width: 900px) {
  .slick-custom-arrow {
    width: 30px; height: 30px; font-size: 1.1rem;
  }
  .slick-custom-arrow-left { left: -15px !important; }
  .slick-custom-arrow-right { right: -15px !important; }
}
</style>
@endsection

@section('body-extra')
<script>
$(document).ready(function(){
    $('.card-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        dots: false,
        arrows: true,
        prevArrow: '<button type="button" class="slick-custom-arrow slick-custom-arrow-left" aria-label="Previous"><span>&lt;</span></button>',
        nextArrow: '<button type="button" class="slick-custom-arrow slick-custom-arrow-right" aria-label="Next"><span>&gt;</span></button>',
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 2 }},
            { breakpoint: 992, settings: { slidesToShow: 2 }},
            { breakpoint: 576, settings: { slidesToShow: 1 }},
        ]
    });
});
</script>
@endsection
