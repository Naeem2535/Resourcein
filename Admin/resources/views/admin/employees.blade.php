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
            <th scope="col">Role Title</th>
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
                  <div>
                    <div class="fw-bold">{{ $employee->name }}</div>
                    <h6 style="font-size:13px;font-weight:500;color:#76808d;margin:0;line-height:1.3;">
                      {{ $employee->company_role ?? '--' }}
                    </h6>
                  </div>
                </div>
              </td>
              <td>
                <div class="fw-bold">{{ $employee->phone ?? '-' }}</div>
                <small class="text-muted">{{ $employee->email }}</small>
              </td>
              <td><span class="badge bg-success-subtle text-success">Available</span></td>
              <td>{{ $employee->department ?? '--' }}</td>
              <td>{{ $employee->role_title ?? '--' }}</td>
              <td>{{ $employee->shifting_time ?? '--' }}</td>
<td class='d-flex align-items-center gap-1'>
  <button type='button' class='btn btn-sm btn-info employee-view d-flex align-items-center justify-content-center'>
    <i class='bi bi-eye-fill me-1' style='font-size:1.12em;color:#fff;'></i>View
  </button>
  <button type='button' class='btn btn-sm btn-warning employee-edit d-flex align-items-center justify-content-center'>
    <i class='bi bi-pencil-fill me-1' style='font-size:1.12em;'></i>Edit
  </button>
  <button type='button' class='btn btn-sm btn-danger employee-delete d-flex align-items-center justify-content-center'>
    <i class='bi bi-trash-fill me-1' style='font-size:1.12em;color:#fff;'></i>Delete
  </button>
</td>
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

  function addRow(imgSrc) {
    const name = form.elements['name'].value;
    const department = form.elements['department'].value;
    const email = form.elements['email'].value;
    const phone = form.elements['phone'].value;
    const shifting_time = form.elements['shifting_time'] ? form.elements['shifting_time'].value : '';
    const role_title = form.elements['role_title']?.value || '';
    const company_role = form.elements['company_role']?.value || '';
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input type='checkbox' /></td>
      <td><div class='d-flex align-items-center'>
        <img src='${imgSrc}' class='rounded-circle me-2' width='40' height='40' alt='Profile' />
        <div><div class='fw-bold'>${name}</div>
        <h6 style='font-size:13px;font-weight:500;color:#76808d;margin:0;line-height:1.3;'>${company_role || '--'}</h6></div></div></td>
      <td><div class='fw-bold'>${phone || '-'} </div><small class='text-muted'>${email}</small></td>
      <td><span class='badge bg-success-subtle text-success'>Available</span></td>
      <td>${department || '--'}</td>
      <td>${role_title || '--'}</td>
      <td>${shifting_time || '--'}</td>
<td class='d-flex align-items-center gap-1'>
  <button type='button' class='btn btn-sm btn-info employee-view d-flex align-items-center justify-content-center'>
    <i class='bi bi-eye-fill me-1' style='font-size:1.12em;color:#fff;'></i>View
  </button>
  <button type='button' class='btn btn-sm btn-warning employee-edit d-flex align-items-center justify-content-center'>
    <i class='bi bi-pencil-fill me-1' style='font-size:1.12em;'></i>Edit
  </button>
  <button type='button' class='btn btn-sm btn-danger employee-delete d-flex align-items-center justify-content-center'>
    <i class='bi bi-trash-fill me-1' style='font-size:1.12em;color:#fff;'></i>Delete
  </button>
</td>`;
    tbody.prepend(tr);
    updateAllUsersCount();
    form.reset();
    var modal = bootstrap.Modal.getInstance(document.getElementById('newEmployeeModal'));
    if (modal) modal.hide();
    alert('Record with pic added to employee list (frontend only, not DB).');
  }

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

  tbody.addEventListener('click', function(e) {
    if (e.target.classList.contains('employee-delete')) {
      if (confirm('Are you sure you want to delete this member?')) {
        const row = e.target.closest('tr');
        row.parentNode.removeChild(row);
      }
    }
    if (e.target.classList.contains('employee-edit')) {
      const row = e.target.closest('tr');
      let name = row.querySelector('.fw-bold') ? row.querySelectorAll('.fw-bold')[0].innerText.trim() : '';
      let contactCell = row.querySelectorAll('td')[2];
      let phone = '', email = '';
      if (contactCell) {
        const boldEl = contactCell.querySelector('.fw-bold');
        phone = boldEl ? boldEl.textContent.trim() : '';
        const smEl = contactCell.querySelector('small');
        email = smEl ? smEl.textContent.trim() : '';
      }
      let department = row.querySelectorAll('td')[4] ? row.querySelectorAll('td')[4].innerText.trim() : '';
      let role_title = row.querySelectorAll('td')[5] ? row.querySelectorAll('td')[5].innerText.trim() : '';
      let shift = row.querySelectorAll('td')[6] ? row.querySelectorAll('td')[6].innerText.trim() : '';
      let companyRole = row.querySelector('h6')?.innerText.trim() || '';
      form.elements['name'].value = name;
      form.elements['department'].value = department;
      form.elements['role_title'].value = role_title;
      form.elements['company_role'].value = companyRole;
      form.elements['email'].value = email;
      form.elements['phone'].value = phone;
      if(form.elements['shifting_time']) form.elements['shifting_time'].value = shift;
      var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('newEmployeeModal'));
      modal.show();
      form.currentEditingRow = row;
    }
  });
  // On form submit, if editing, update the row instead of adding new
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const name = form.elements['name'].value;
    const department = form.elements['department'].value;
    const email = form.elements['email'].value;
    const phone = form.elements['phone'].value;
    const shifting_time = form.elements['shifting_time'] ? form.elements['shifting_time'].value : '';
    const picInput = form.elements['pic'];
    const updateRow = form.currentEditingRow;
    if (updateRow) {
      // Update the row in the table
      const imgEl = updateRow.querySelector('img');
      if (picInput && picInput.files && picInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(evt) {
          imgEl.src = evt.target.result;
        };
        reader.readAsDataURL(picInput.files[0]);
      }
      // Name
      updateRow.querySelectorAll('.fw-bold')[0].innerText = name;
      // Role Title
      updateRow.querySelector('h6').innerText = form.elements['company_role'].value || '--';
      // Contact info
      updateRow.querySelectorAll('td')[2].innerHTML = `<div class='fw-bold'>${phone || '-'} </div><small class='text-muted'>${email}</small>`;
      // Department
      updateRow.querySelectorAll('td')[4].innerText = department || '--';
      // Role Title
      updateRow.querySelectorAll('td')[5].innerText = form.elements['role_title'].value || '--';
      // Shifting Time
      updateRow.querySelectorAll('td')[6].innerText = shifting_time || '--';
      // Close modal and reset edit mode
      var modal = bootstrap.Modal.getInstance(document.getElementById('newEmployeeModal'));
      if (modal) modal.hide();
      form.reset();  
      delete form.currentEditingRow;
    } else {
      // Normal add
      if (picInput && picInput.files && picInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(evt) { addRow(evt.target.result); };
        reader.readAsDataURL(picInput.files[0]);
      } else {
        addRow('https://randomuser.me/api/portraits/men/' + (Math.floor(Math.random() * 30) + 20) + '.jpg');
      }
    }
  });
});
</script>
@endsection
