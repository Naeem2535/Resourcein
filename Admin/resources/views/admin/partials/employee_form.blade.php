<form id="employee-register-form" enctype="multipart/form-data" method="POST" action="/admin/employees" style="pointer-events: auto !important; position: relative; z-index: 1060 !important; overflow: visible !important;">
  @csrf
  <div class="row" style="margin-left: -5px; margin-right: -5px;">
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Full Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" name="name" placeholder="Enter full name" required autocomplete="off" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Email Address <span class="text-danger">*</span></label>
      <input type="email" class="form-control" name="email" placeholder="Enter email address" required autocomplete="off" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
  </div>
  
  <div class="row" style="margin-left: -5px; margin-right: -5px;">
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Phone Number</label>
      <input type="text" class="form-control" name="phone" placeholder="Enter phone number" autocomplete="off" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Password <span class="text-danger">*</span></label>
      <input type="password" class="form-control" name="password" placeholder="Enter password" required autocomplete="new-password" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
  </div>
  
  <div class="row" style="margin-left: -5px; margin-right: -5px;">
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Department</label>
      <input type="text" class="form-control" name="department" placeholder="Enter department" autocomplete="off" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Role Title</label>
      <select class="form-select form-control" name="role_title" id="employeeRoleTitleSelect" autocomplete="off" style="border-radius: 8px; border: 2px solid #7d3bc5; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; cursor: pointer !important; width: 100%; z-index: 9999 !important; position: relative !important; appearance: auto !important; -webkit-appearance: menulist !important; -moz-appearance: menulist !important;">
        <option value="" style="background: #1a2332; color: #8b9dc3;">Select Role Title</option>
        <option value="Employee" style="background: #1a2332; color: #fff;">Employee</option>
        <option value="Manager" style="background: #1a2332; color: #fff;">Manager</option>
        <option value="Account Manager" style="background: #1a2332; color: #fff;">Account Manager</option>
        <option value="Intern" style="background: #1a2332; color: #fff;">Intern</option>
        <option value="Other" style="background: #1a2332; color: #fff;">Other</option>
      </select>
    </div>
  </div>
  
  <div class="row" style="margin-left: -5px; margin-right: -5px;">
    <div class="col-md-6 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Shift Hours</label>
      <input type="text" class="form-control" name="shifting_time" placeholder="e.g., 9:00 AM - 5:00 PM" autocomplete="off" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; pointer-events: auto !important; user-select: text !important; -webkit-user-select: text !important; cursor: text !important; width: 100%; caret-color: #fff !important; z-index: 9999 !important; position: relative !important;" />
    </div>
  </div>
  
  <div class="row" style="margin-left: -5px; margin-right: -5px;">
    <div class="col-md-12 mb-3" style="padding-left: 10px; padding-right: 10px;">
      <label class="form-label fw-bold" style="font-size: 1rem; color: #fff; margin-bottom: 8px;">Profile Picture</label>
      <input type="file" class="form-control" name="profile_pic" accept="image/*" style="border-radius: 8px; border: 1px solid #3a4a6b; padding: 10px 16px; background: #1a2332; color: #fff; font-size: 0.95rem; width: 100%;" />
      <small class="text-muted" style="color: #8b9dc3 !important;">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
    </div>
  </div>
  
  <div class="modal-footer border-0 pt-3">
    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px; padding: 8px 20px; background: #3a4a6b; color: #fff; border: none;">Cancel</button>
    <button type="submit" class="btn btn-primary" style="background: #7d3bc5; border-color: #7d3bc5; border-radius: 8px; padding: 8px 20px;">SUBMIT</button>
  </div>
</form>


