<form id="employee-register-form">
@csrf
  <div class="text-center mb-2">
    <p>Please fill out the form to complete your registration. Thank you!</p>
  </div>
  <h5 class="mt-3 mb-1"><u class="text-primary fw-bold">Personal</u> Information</h5>
  <hr class="my-2">
  <div class="row mb-2">
    <div class="col-12 mb-2">
      <label class="form-label">Name *</label>
      <input type="text" class="form-control" required name="name" />
    </div>
    <div class="col-12 mb-2">
      <label class="form-label">Profile Pic</label>
      <input type="file" class="form-control" name="pic" accept="image/*" />
    </div>
  </div>
  <div class="row mb-2">
    <div class="col-md-12 mb-2">
      <label class="form-label">Department</label>
      <select class="form-control" name="department" id="employeeDepartmentSelect" style="background:#1a2233;color:#fff;">
        <option value="">Select Department</option>
        <!-- Departments will be added here dynamically -->
      </select>
    </div>
    <div class="col-12 mb-2">
      <label class="form-label">Role Title</label>
      <input type="text" class="form-control" name="role_title" placeholder="Role Title (e.g. Senior Developer)" />
    </div>
    <div class="col-12 mb-2">
      <label class="form-label">Role</label>
      <select class="form-control" name="company_role" style="background:#1a2233;color:#fff;">
        <option value="">Select Role</option>
        <option value="Head of Department">Head of Department</option>
        <option value="Manager">Manager</option>
        <option value="Employee">Employee</option>
        <option value="Other">Other</option>
      </select>
    </div>
  </div>
  <h5 class="mt-3">Contact Information</h5>
  <hr class="my-2">
  <div class="row mb-2">
    <div class="col-md-6 mb-2">
      <label class="form-label">E-mail *</label>
      <input type="email" class="form-control" name="email" required />
    </div>
    <div class="col-md-6 mb-2">
      <label class="form-label">Phone</label>
      <div class="input-group"><span class="input-group-text">+<input type="text" value="44" style="width:30px;border:none;background:transparent" /></span>
        <input type="text" class="form-control" name="phone" />
      </div>
    </div>
  </div>
  <h5 class="mt-3">Timing</h5>
  <hr class="my-2">
  <div class="row mb-2">
    <div class="col-md-12 mb-2">
      <input type="text" class="form-control" name="shifting_time" placeholder="Shifting Time" />
    </div>
  </div>
  <div class="d-flex justify-content-center align-items-center mt-4">
    <button type="submit" class="btn btn-primary d-flex justify-content-center align-items-center" style="width: 100px; background: #2563eb; color: #fff; font-weight: 700; font-size: 16px; border-radius: 7px; border: none;">SUBMIT</button>
  </div>
</form>
<style>
#newEmployeeModal .modal-content {background:#233155;color:#fff;}
#employee-register-form .form-control, #employee-register-form .form-select {
  background:#1a2233;color:#fff;border-radius:8px;border:1px solid #3a4774;
}
#employee-register-form label.form-label {font-weight:600;font-size:15px;}
#employee-register-form input[type="text"], #employee-register-form input[type="email"], #employee-register-form input[type="date"] {color:#fff;}
#employee-register-form ::placeholder {color:#b1bad2;}
#employee-register-form hr {border-color:#3a4774;}
#employee-register-form .btn-lg {font-weight:700;}
</style>
