@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Teams</h2>
      <div>
        <button class="btn btn-light border me-2"><i class="bi bi-upload"></i> Import</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newEmployeeModal">+ New Member</button>
      </div>
    </div>
    <div class="d-flex align-items-center mb-3">
      <div class="btn-group me-3">
        <button class="btn btn-outline-primary active">All <span class="badge bg-primary" id="allUsersCount">{{ isset($employees) ? $employees->count() : 0 }}</span></button>
        <button class="btn btn-outline-secondary">Active <span class="badge bg-light text-dark">34</span></button>
        <button class="btn btn-outline-secondary">Inactive <span class="badge bg-light text-dark">25</span></button>
      </div>
      <div class="input-group w-auto me-3">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" placeholder="Search..." id="employee-search" />
      </div>
      <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
    </div>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th scope="col"><input type="checkbox" /></th>
            <th scope="col">Member Name</th>
            <th scope="col">Contact Details</th>
            <th scope="col">Status</th>
            <th scope="col">Department</th>
            <th scope="col">Shift Hours</th>
            <th scope="col"></th>
          </tr>
        </thead>
        <tbody id="employee-table-body">
          @foreach($employees as $employee)
            <tr>
              <td><input type="checkbox" /></td>
              <td>
                <div class="d-flex align-items-center">
                  <img src="https://randomuser.me/api/portraits/men/{{ 20 + $employee->id % 30 }}.jpg" class="rounded-circle me-2" width="40" height="40" alt="Profile" />
                  <div><div class="fw-bold">{{ $employee->name }}</div></div>
                </div>
              </td>
              <td>
                <div class="fw-bold">{{ $employee->phone ?? '-' }}</div>
                <small class="text-muted">{{ $employee->email }}</small>
              </td>
              <td><span class="badge bg-success-subtle text-success">Available</span></td>
              <td>{{ $employee->department ?? '--' }}</td>
              <td>{{ $employee->shifting_time ?? '--' }}</td>
              <td><i class="bi bi-three-dots-vertical"></i></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- New Employee Modal -->
<div class="modal fade" id="newEmployeeModal" tabindex="-1" aria-labelledby="newEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content" style="background:#233155;color:#fff;">
      <div class="modal-header border-0">
        <h4 class="modal-title w-100 text-center" id="newEmployeeModalLabel">New Employee Registration Form</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @include('admin.partials.employee_form')
      </div>
    </div>
  </div>
</div>
<style>
.table > :not(:last-child) > :last-child > * {
  border-bottom-color: #f0f1f3;
}
.badge.bg-success-subtle {
  background: #eefbe6;
  color: #38b000;
}
.badge.bg-success-subtle.text-success {
  background: #eefbe6;
  color: #38b000;
}
.badge.bg-light.text-dark {
  background: #f4f6f8;
  color: #495057;
}
.btn-outline-primary.active {
  color: #fff;
  background: #3b6df6;
  border-color: #3b6df6;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('employee-register-form');
  const allUsersCountEl = document.getElementById('allUsersCount');
  const tbody = document.getElementById('employee-table-body');
  const searchInput = document.getElementById('employee-search');

  // Search filter logic
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      const val = (searchInput.value || '').toLowerCase();
      Array.from(tbody.querySelectorAll('tr')).forEach(function(tr) {
        const nameCell = tr.querySelector('.fw-bold');
        if (nameCell && nameCell.textContent.toLowerCase().includes(val)) {
          tr.style.display = '';
        } else {
          tr.style.display = 'none';
        }
      });
    });
  }

  // Update count helper
  function updateAllUsersCount() {
    allUsersCountEl.textContent = tbody.querySelectorAll('tr').length;
  }

  updateAllUsersCount(); // initial

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = form.elements['name'].value;
    const department = form.elements['department'].value;
    const email = form.elements['email'].value;
    const phone = form.elements['phone'].value;
    const shifting_time = form.elements['shifting_time'] ? form.elements['shifting_time'].value : '';
    const picInput = form.elements['pic'];
    // Pic logic (if selected use uploaded, else dummy)
    if (picInput && picInput.files && picInput.files[0]) {
      const reader = new FileReader();
      reader.onload = function(evt) { addRow(evt.target.result); };
      reader.readAsDataURL(picInput.files[0]);
    } else {
      addRow('https://randomuser.me/api/portraits/men/' + (Math.floor(Math.random() * 30) + 20) + '.jpg');
    }
    function addRow(imgSrc) {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><input type='checkbox' /></td>
        <td><div class='d-flex align-items-center'>
          <img src='${imgSrc}' class='rounded-circle me-2' width='40' height='40' alt='Profile' />
          <div><div class='fw-bold'>${name}</div></div></div></td>
        <td><div class='fw-bold'>${phone || '-'} </div><small class='text-muted'>${email}</small></td>
        <td><span class='badge bg-success-subtle text-success'>Available</span></td>
        <td>${department || '--'}</td>
        <td>${shifting_time || '--'}</td>
        <td><i class='bi bi-three-dots-vertical'></i></td>`;
      tbody.prepend(tr);
      updateAllUsersCount();
      form.reset();
      var modal = bootstrap.Modal.getInstance(document.getElementById('newEmployeeModal'));
      if (modal) modal.hide();
      alert('Record with pic added to employee list (frontend only, not DB).');
    }
  });
});
</script>
@endsection
