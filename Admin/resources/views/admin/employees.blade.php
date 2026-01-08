@extends('layouts.admin')
@section('content')
<div class="container-fluid py-4">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
      <h2 class="mb-0">Teams</h2>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <div id="departmentButtonsContainer" class="d-flex gap-2" style="flex-wrap: wrap; align-items: center;">
          <!-- Department buttons will be added here dynamically -->
        </div>
        <button class="btn btn-primary me-2" style="background: #7d3bc5; border-color: #7d3bc5;" data-bs-toggle="modal" data-bs-target="#createDepartmentModal"><i class="bi bi-building"></i> Create Department</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newEmployeeModal">+ New Member</button>
      </div>
    </div>
    <div class="d-flex align-items-center mb-3 flex-wrap">
      <div class="btn-group me-3">
        <button class="btn btn-outline-primary active">All <span class="badge bg-primary" id="allUsersCount">{{ count($employees ?? []) }}</span></button>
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
          @php
            $employeeCount = isset($employees) ? (is_countable($employees) ? count($employees) : $employees->count()) : 0;
          @endphp
          @if($employeeCount > 0)
            @foreach($employees as $employee)
            <tr data-employee-id="{{ $employee->id }}">
              <td><input type="checkbox" /></td>
              <td>
                <div class="d-flex align-items-center">
                  @if($employee->profile_pic)
                    <img src="/{{ $employee->profile_pic }}" class="rounded-circle me-2" width="40" height="40" alt="Profile" />
                  @else
                    <img src="https://randomuser.me/api/portraits/men/{{ 20 + $employee->id % 30 }}.jpg" class="rounded-circle me-2" width="40" height="40" alt="Profile" />
                  @endif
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
  <button type='button' class='btn btn-sm btn-warning employee-edit d-flex align-items-center justify-content-center' data-employee-id="{{ $employee->id }}">
    <i class='bi bi-pencil-fill me-1' style='font-size:1.12em;'></i>Edit
  </button>
  <button type='button' class='btn btn-sm btn-danger employee-delete d-flex align-items-center justify-content-center' data-employee-id="{{ $employee->id }}">
    <i class='bi bi-trash-fill me-1' style='font-size:1.12em;color:#fff;'></i>Delete
  </button>
</td>
            </tr>
            @endforeach
          @else
            <tr>
              <td colspan="8" class="text-center py-4">
                <p class="text-muted mb-0">No employees found. Add a new member to get started.</p>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>
<!-- Create Department Modal -->
<div class="modal fade" id="createDepartmentModal" tabindex="-1" aria-labelledby="createDepartmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header border-0 pb-2">
        <h5 class="modal-title fw-bold" id="createDepartmentModalLabel" style="font-size: 1.3rem; color: #333;">Create Department</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4 py-3">
        <form id="createDepartmentForm">
          @csrf
          <div class="mb-4">
            <label class="form-label fw-bold" style="font-size: 1rem; color: #333; margin-bottom: 8px;">Department Name</label>
            <input type="text" class="form-control" name="department_name" placeholder="Enter department name" required style="border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 14px; background: #f8f9fa; font-size: 0.95rem;" />
          </div>
          <div class="mb-4">
            <label class="form-label fw-bold" style="font-size: 1rem; color: #333; margin-bottom: 8px;">Description</label>
            <textarea class="form-control" name="description" rows="4" placeholder="Provide a detailed description of the department and its functions..." required style="border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 14px; background: #f8f9fa; font-size: 0.95rem; resize: vertical;"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" style="font-size: 1rem; color: #333; margin-bottom: 8px;">Code</label>
            <input type="text" class="form-control" name="code" placeholder="Enter department code" required style="border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 14px; background: #f8f9fa; font-size: 0.95rem;" />
          </div>
          <div class="modal-footer border-0 pt-3">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px; padding: 8px 20px;">Cancel</button>
            <button type="submit" class="btn btn-primary" style="background: #7d3bc5; border-color: #7d3bc5; border-radius: 8px; padding: 8px 20px;">Create</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- New Employee Modal -->
<div class="modal fade" id="newEmployeeModal" tabindex="-1" aria-labelledby="newEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content" style="background:#233155;color:#fff;pointer-events: auto !important; position: relative; z-index: 1057 !important;">
      <div class="modal-header border-0" style="pointer-events: auto !important;">
        <h4 class="modal-title w-100 text-center" id="newEmployeeModalLabel">New Employee Registration Form</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="pointer-events: auto !important; position: relative; z-index: 1059 !important; overflow: visible !important;">
        @include('admin.partials.employee_form')
        <script>
        // AGGRESSIVE FIX: Force enable inputs immediately
        (function() {
          function forceEnableInputs() {
            const form = document.getElementById('employee-register-form');
            if (form) {
              const inputs = form.querySelectorAll('input:not([type="submit"]):not([type="button"]):not([type="file"]), textarea, select');
              inputs.forEach(input => {
                // Remove ALL blocking
                input.readOnly = false;
                input.disabled = false;
                input.removeAttribute('readonly');
                input.removeAttribute('disabled');
                
                // Force CSS
                input.style.setProperty('pointer-events', 'auto', 'important');
                input.style.setProperty('user-select', 'text', 'important');
                input.style.setProperty('-webkit-user-select', 'text', 'important');
                input.style.setProperty('cursor', 'text', 'important');
                input.style.setProperty('z-index', '1001', 'important');
                input.style.setProperty('position', 'relative', 'important');
                
                // Make sure it's focusable
                input.tabIndex = 0;
                
                // Force click to work - AGGRESSIVE
                input.addEventListener('mousedown', function(e) {
                  e.stopPropagation();
                  e.preventDefault();
                  this.focus();
                  this.click();
                  return true;
                }, { passive: false, capture: true });
                
                input.addEventListener('click', function(e) {
                  e.stopPropagation();
                  this.focus();
                  return true;
                }, { passive: false, capture: true });
                
                input.addEventListener('mouseup', function(e) {
                  e.stopPropagation();
                  this.focus();
                  return true;
                }, { passive: false, capture: true });
              });
            }
          }
          
          // Run immediately
          forceEnableInputs();
          
          // Run after a delay
          setTimeout(forceEnableInputs, 100);
          setTimeout(forceEnableInputs, 500);
        })();
        </script>
      </div>
    </div>
  </div>
</div>
<style>
/* Fix modal inputs */
#newEmployeeModal .modal-content,
#newEmployeeModal .modal-body,
#newEmployeeModal form,
#newEmployeeModal input,
#newEmployeeModal textarea,
#newEmployeeModal select {
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
}

#newEmployeeModal .form-control {
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
  cursor: text !important;
}

#newEmployeeModal input[type="text"],
#newEmployeeModal input[type="email"],
#newEmployeeModal input[type="password"],
#newEmployeeModal input[type="file"],
#newEmployeeModal textarea {
  cursor: text !important;
}

#newEmployeeModal input[type="text"]:hover,
#newEmployeeModal input[type="email"]:hover,
#newEmployeeModal input[type="password"]:hover,
#newEmployeeModal input[type="file"]:hover,
#newEmployeeModal textarea:hover,
#newEmployeeModal input[type="text"]:focus,
#newEmployeeModal input[type="email"]:focus,
#newEmployeeModal input[type="password"]:focus,
#newEmployeeModal input[type="file"]:focus,
#newEmployeeModal textarea:focus {
  cursor: text !important;
}

/* Ensure cursor is visible in all input states */
#newEmployeeModal input,
#newEmployeeModal textarea {
  caret-color: #fff !important;
}

#newEmployeeModal input:focus,
#newEmployeeModal textarea:focus {
  caret-color: #fff !important;
  cursor: text !important;
  outline: 2px solid #7d3bc5 !important;
  outline-offset: 2px !important;
}

/* Force inputs to be interactive - CRITICAL */
#newEmployeeModal input[type="text"],
#newEmployeeModal input[type="email"],
#newEmployeeModal input[type="password"],
#newEmployeeModal textarea {
  -webkit-appearance: none !important;
  -moz-appearance: none !important;
  appearance: none !important;
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
  -moz-user-select: text !important;
  cursor: text !important;
  caret-color: #fff !important;
  -webkit-tap-highlight-color: transparent !important;
  touch-action: manipulation !important;
}

/* CRITICAL FIX: Remove ALL overlays and ensure inputs are clickable */
#newEmployeeModal {
  z-index: 1055 !important;
}

#newEmployeeModal .modal-dialog {
  z-index: 1056 !important;
  pointer-events: auto !important;
}

#newEmployeeModal .modal-content {
  z-index: 1057 !important;
  pointer-events: auto !important;
  position: relative !important;
}

#newEmployeeModal .modal-header {
  pointer-events: auto !important;
  z-index: 1058 !important;
  position: relative !important;
}

#newEmployeeModal .modal-body {
  pointer-events: auto !important;
  position: relative !important;
  z-index: 1059 !important;
}

#newEmployeeModal form {
  pointer-events: auto !important;
  position: relative !important;
  z-index: 1060 !important;
}

/* CRITICAL: Inputs must be on top and clickable */
#newEmployeeModal input,
#newEmployeeModal textarea,
#newEmployeeModal select {
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
  position: relative !important;
  z-index: 9999 !important;
  cursor: text !important;
  background: #1a2332 !important;
}

#newEmployeeModal input:focus,
#newEmployeeModal textarea:focus,
#newEmployeeModal select:focus {
  pointer-events: auto !important;
  user-select: text !important;
  -webkit-user-select: text !important;
  outline: 2px solid #7d3bc5 !important;
  outline-offset: 2px !important;
  border-color: #7d3bc5 !important;
  z-index: 9999 !important;
  cursor: text !important;
}

/* Remove modal backdrop from blocking inputs */
.modal-backdrop {
  z-index: 1040 !important;
  pointer-events: auto !important;
}

/* Remove any pseudo-elements that might block */
#newEmployeeModal .modal-content::before,
#newEmployeeModal .modal-content::after,
#newEmployeeModal .modal-body::before,
#newEmployeeModal .modal-body::after,
#newEmployeeModal form::before,
#newEmployeeModal form::after {
  display: none !important;
  pointer-events: none !important;
  content: none !important;
}

/* Ensure labels don't block inputs */
#newEmployeeModal label {
  pointer-events: none !important;
  z-index: 1 !important;
}

/* Ensure row and col don't block */
#newEmployeeModal .row,
#newEmployeeModal .col-md-6,
#newEmployeeModal .col-md-12,
#newEmployeeModal .mb-3 {
  pointer-events: none !important;
}

#newEmployeeModal .row > *,
#newEmployeeModal .col-md-6 > *,
#newEmployeeModal .col-md-12 > * {
  pointer-events: auto !important;
}

/* Ensure modal backdrop doesn't block */
.modal-backdrop {
  pointer-events: none !important;
}

#newEmployeeModal.show ~ .modal-backdrop {
  pointer-events: auto !important;
}
</style>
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
  const allUsersCountEl = document.getElementById('allUsersCount');
  const tbody = document.getElementById('employee-table-body');
  const searchInput = document.getElementById('employee-search');
  
  // Get CSRF token
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  if (!csrfMeta) {
    console.error('CSRF token meta tag not found!');
    alert('CSRF token not found. Please refresh the page.');
    return;
  }
  const csrfToken = csrfMeta.getAttribute('content');
  
  // Function to get form - try multiple times if needed
  function getForm() {
    let form = document.getElementById('employee-register-form');
    if (!form) {
      // Try to find it in the modal
      const modal = document.getElementById('newEmployeeModal');
      if (modal) {
        form = modal.querySelector('#employee-register-form');
      }
    }
    return form;
  }
  
  // Function to handle form submission
  function handleFormSubmit(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const form = e.target;
    
    if (!form) {
      alert('Form not found!');
      return false;
    }
    
    // Validate form
    if (!form.checkValidity()) {
      form.reportValidity();
      return false;
    }
    
    const employeeId = form.currentEditingEmployeeId;
    const isEdit = !!employeeId;
    
    // Check required fields
    if (!form.name.value || !form.email.value || (!isEdit && !form.password.value)) {
      alert('Please fill all required fields (Name, Email' + (isEdit ? '' : ', Password') + ')');
      return false;
    }
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Saving...';
    }

    // Set form action and method for traditional form submission
    const url = isEdit ? `/admin/employees/${employeeId}` : '/admin/employees';
    form.action = url;
    form.method = 'POST';
    
    // Add _method for PUT request
    if (isEdit) {
      let methodInput = form.querySelector('input[name="_method"]');
      if (!methodInput) {
        methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        form.appendChild(methodInput);
      }
      methodInput.value = 'PUT';
    }
    
    // Submit form traditionally (will cause page reload with HTML response)
    form.submit();
  }
  
  // AGGRESSIVE FIX: Force enable inputs when modal opens
  document.addEventListener('DOMContentLoaded', function() {
    function forceEnableAllInputs() {
      const form = document.getElementById('employee-register-form');
      if (!form) return;
      
      const inputs = form.querySelectorAll('input:not([type="submit"]):not([type="button"]):not([type="file"]), textarea, select');
      inputs.forEach(input => {
        // Remove ALL blocking
        input.readOnly = false;
        input.disabled = false;
        input.removeAttribute('readonly');
        input.removeAttribute('disabled');
        
        // Force CSS with !important
        input.style.setProperty('pointer-events', 'auto', 'important');
        input.style.setProperty('user-select', 'text', 'important');
        input.style.setProperty('-webkit-user-select', 'text', 'important');
        input.style.setProperty('cursor', 'text', 'important');
        input.style.setProperty('caret-color', '#fff', 'important');
        input.style.setProperty('z-index', '1001', 'important');
        input.style.setProperty('position', 'relative', 'important');
        
        // Ensure focusable
        input.tabIndex = 0;
        
        // Force enable - AGGRESSIVE approach
        input.setAttribute('tabindex', '0');
        
        // Remove any blocking event listeners by cloning
        const parent = input.parentNode;
        const nextSibling = input.nextSibling;
        const newInput = document.createElement(input.tagName);
        
        // Copy all attributes except readonly/disabled
        Array.from(input.attributes).forEach(attr => {
          if (attr.name !== 'readonly' && attr.name !== 'disabled') {
            newInput.setAttribute(attr.name, attr.value);
          }
        });
        
        newInput.value = input.value || '';
        newInput.readOnly = false;
        newInput.disabled = false;
        
        // Force CSS
        newInput.style.setProperty('pointer-events', 'auto', 'important');
        newInput.style.setProperty('user-select', 'text', 'important');
        newInput.style.setProperty('cursor', 'text', 'important');
        newInput.style.setProperty('z-index', '9999', 'important');
        newInput.style.setProperty('position', 'relative', 'important');
        newInput.style.setProperty('background', '#1a2332', 'important');
        newInput.style.setProperty('color', '#fff', 'important');
        
        // Replace
        if (nextSibling) {
          parent.insertBefore(newInput, nextSibling);
        } else {
          parent.appendChild(newInput);
        }
        parent.removeChild(input);
        
        // Add click handlers to new input
        newInput.addEventListener('mousedown', function(e) {
          e.stopPropagation();
          this.focus();
        }, { passive: false, capture: true });
        
        newInput.addEventListener('click', function(e) {
          e.stopPropagation();
          this.focus();
        }, { passive: false, capture: true });
      });
    }
    
    // Attach form submit handler
    const form = document.getElementById('employee-register-form');
    if (form && !form.hasAttribute('data-submit-handled')) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        handleFormSubmit(e);
        return false;
      });
      form.setAttribute('data-submit-handled', 'true');
    }
    
    // When modal opens, force enable inputs
    const newEmployeeModal = document.getElementById('newEmployeeModal');
    if (newEmployeeModal) {
      newEmployeeModal.addEventListener('show.bs.modal', function() {
        setTimeout(forceEnableAllInputs, 50);
      });
      
      newEmployeeModal.addEventListener('shown.bs.modal', function() {
        forceEnableAllInputs();
        setTimeout(forceEnableAllInputs, 100);
        setTimeout(forceEnableAllInputs, 300);
        setTimeout(forceEnableAllInputs, 500);
      });
    }
    
    // Also check if modal is already open
    setTimeout(function() {
      if (document.getElementById('newEmployeeModal') && document.getElementById('newEmployeeModal').classList.contains('show')) {
        forceEnableAllInputs();
      }
    }, 1000);
  });

  // Helper function to update or add employee row
  function updateOrAddEmployeeRow(employee, imgSrc, isEdit, form) {
    console.log('=== UPDATING TABLE ===');
    console.log('Is Edit:', isEdit);
    console.log('Employee:', employee);
    console.log('Image Source:', imgSrc);
    
    if (isEdit && form && form.currentEditingRow) {
      // Update existing row
      console.log('Updating existing row...');
      const row = form.currentEditingRow;
      const imgEl = row.querySelector('img');
      if (imgEl) imgEl.src = imgSrc;
      
      const nameEl = row.querySelectorAll('.fw-bold')[0];
      if (nameEl) nameEl.innerText = employee.name || '--';
      
      const roleEl = row.querySelector('h6');
      if (roleEl) roleEl.innerText = employee.company_role || '--';
      
      const contactCell = row.querySelectorAll('td')[2];
      if (contactCell) {
        contactCell.innerHTML = `<div class='fw-bold'>${employee.phone || '-'}</div><small class='text-muted'>${employee.email || '--'}</small>`;
      }
      
      const deptCell = row.querySelectorAll('td')[4];
      if (deptCell) deptCell.innerText = employee.department || '--';
      
      const roleTitleCell = row.querySelectorAll('td')[5];
      if (roleTitleCell) roleTitleCell.innerText = employee.role_title || '--';
      
      const shiftCell = row.querySelectorAll('td')[6];
      if (shiftCell) shiftCell.innerText = employee.shifting_time || '--';
      
      row.setAttribute('data-employee-id', employee.id);
      
      const editBtn = row.querySelector('.employee-edit');
      const deleteBtn = row.querySelector('.employee-delete');
      if (editBtn) editBtn.setAttribute('data-employee-id', employee.id);
      if (deleteBtn) deleteBtn.setAttribute('data-employee-id', employee.id);
      
      console.log('Row updated successfully');
    } else {
      // Add new row
      console.log('Adding new row to table...');
      addRowToTable(employee, imgSrc);
      console.log('Row added successfully');
    }
    
    // Note: Modal closing and form reset is handled in the response handler
    // This function just updates the table row
  }

  // Helper function to add row to table
  function addRowToTable(employee, imgSrc) {
    console.log('addRowToTable called with:', employee, imgSrc);
    console.log('Tbody element:', tbody);
    
    if (!tbody) {
      console.error('❌ Tbody is null! Cannot add row.');
      return;
    }
    
    const tr = document.createElement('tr');
    tr.setAttribute('data-employee-id', employee.id);
    tr.innerHTML = `
      <td><input type='checkbox' /></td>
      <td><div class='d-flex align-items-center'>
        <img src='${imgSrc}' class='rounded-circle me-2' width='40' height='40' alt='Profile' />
        <div><div class='fw-bold'>${employee.name || '--'}</div>
        <h6 style='font-size:13px;font-weight:500;color:#76808d;margin:0;line-height:1.3;'>${employee.company_role || '--'}</h6></div></div></td>
      <td><div class='fw-bold'>${employee.phone || '-'} </div><small class='text-muted'>${employee.email || '--'}</small></td>
      <td><span class='badge bg-success-subtle text-success'>Available</span></td>
      <td>${employee.department || '--'}</td>
      <td>${employee.role_title || '--'}</td>
      <td>${employee.shifting_time || '--'}</td>
      <td class='d-flex align-items-center gap-1'>
        <button type='button' class='btn btn-sm btn-info employee-view d-flex align-items-center justify-content-center'>
          <i class='bi bi-eye-fill me-1' style='font-size:1.12em;color:#fff;'></i>View
        </button>
        <button type='button' class='btn btn-sm btn-warning employee-edit d-flex align-items-center justify-content-center' data-employee-id='${employee.id}'>
          <i class='bi bi-pencil-fill me-1' style='font-size:1.12em;'></i>Edit
        </button>
        <button type='button' class='btn btn-sm btn-danger employee-delete d-flex align-items-center justify-content-center' data-employee-id='${employee.id}'>
          <i class='bi bi-trash-fill me-1' style='font-size:1.12em;color:#fff;'></i>Delete
        </button>
      </td>`;
    
    console.log('Row HTML created, prepending to tbody...');
    tbody.prepend(tr);
    console.log('✓ Row prepended. Tbody now has', tbody.children.length, 'rows');
    
    // Update count
    if (allUsersCountEl) {
      const currentCount = parseInt(allUsersCountEl.textContent) || 0;
      allUsersCountEl.textContent = currentCount + 1;
      console.log('✓ Count updated to:', currentCount + 1);
    } else {
      console.warn('⚠ allUsersCountEl not found');
    }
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

  // Delete employee
  tbody.addEventListener('click', function(e) {
    if (e.target.closest('.employee-delete')) {
      const btn = e.target.closest('.employee-delete');
      const employeeId = btn.getAttribute('data-employee-id');
      if (confirm('Are you sure you want to delete this member?')) {
        fetch(`/admin/employees/${employeeId}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const row = btn.closest('tr');
            row.remove();
            updateAllUsersCount();
            alert('Employee deleted successfully!');
          } else {
            alert('Error deleting employee: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error deleting employee. Please try again.');
        });
      }
    }
    
    // Edit employee
    if (e.target.closest('.employee-edit')) {
      const btn = e.target.closest('.employee-edit');
      const employeeId = btn.getAttribute('data-employee-id');
      const row = btn.closest('tr');
      
      // Get data from row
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
      
      // Get form reference for editing
      const editForm = getForm();
      if (editForm) {
        // Fill form
        editForm.elements['name'].value = name;
        editForm.elements['department'].value = department;
        editForm.elements['role_title'].value = role_title;
        editForm.elements['company_role'].value = companyRole;
        editForm.elements['email'].value = email;
        editForm.elements['phone'].value = phone;
        if(editForm.elements['shifting_time']) editForm.elements['shifting_time'].value = shift;
        
        // Store employee ID for update
        editForm.currentEditingEmployeeId = employeeId;
        editForm.currentEditingRow = row;
      }
      
      var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('newEmployeeModal'));
      modal.show();
    }
  });

  // Helper function to update or add employee row (kept for backward compatibility)
  function updateOrAddEmployeeRow(employee, imgSrc, isEdit, form) {
    // This function is no longer used - logic moved to response handler
    // Keeping for backward compatibility
  }

  // SIMPLE: Jab department create ho, to button add karo
  document.addEventListener('DOMContentLoaded', function() {
    // Existing departments ko dropdown me load karo (agar koi buttons already hain)
    function loadExistingDepartmentsToDropdown() {
      const container = document.getElementById('departmentButtonsContainer');
      const deptDropdown = document.getElementById('employeeDepartmentSelect');
      
      if (container && deptDropdown) {
        // Existing buttons se departments lo
        const existingButtons = container.querySelectorAll('[data-dept]');
        existingButtons.forEach(btn => {
          const deptName = btn.getAttribute('data-dept');
          // Check if already in dropdown
          if (!deptDropdown.querySelector(`option[value="${deptName}"]`)) {
            const option = document.createElement('option');
            option.value = deptName;
            option.textContent = deptName;
            deptDropdown.appendChild(option);
          }
        });
      }
    }
    
    // Page load pe existing departments load karo
    loadExistingDepartmentsToDropdown();
    
    // SIMPLE LOGIC: Jab Employee Modal open ho, to localStorage se departments dropdown me load karo
    const newEmployeeModal = document.getElementById('newEmployeeModal');
    if (newEmployeeModal) {
      newEmployeeModal.addEventListener('shown.bs.modal', function() {
        console.log('=== EMPLOYEE MODAL OPENED - LOADING DEPARTMENTS ===');
        
        // localStorage se departments lo
        const storedDepts = JSON.parse(localStorage.getItem('departments') || '[]');
        console.log('Found departments in storage:', storedDepts);
        
        if (storedDepts.length === 0) {
          console.log('No departments in storage');
          return;
        }
        
        // Dropdown find karo - wait karo thoda (modal fully load hone ke liye)
        setTimeout(function() {
          // Try multiple ways to find dropdown
          let dropdown = document.getElementById('employeeDepartmentSelect');
          
          if (!dropdown) {
            const modal = document.getElementById('newEmployeeModal');
            if (modal) {
              dropdown = modal.querySelector('select[name="department"]');
            }
          }
          
          if (!dropdown) {
            const form = document.getElementById('employee-register-form');
            if (form) {
              dropdown = form.querySelector('select[name="department"]');
            }
          }
          
          if (!dropdown) {
            dropdown = document.querySelector('select[name="department"]');
          }
          
          if (dropdown) {
            console.log('✓ Dropdown found! Adding departments...');
            
            storedDepts.forEach(function(deptName) {
              // Check if already exists
              let exists = false;
              for (let i = 0; i < dropdown.options.length; i++) {
                if (dropdown.options[i].value === deptName) {
                  exists = true;
                  break;
                }
              }
              
              if (!exists) {
                const option = document.createElement('option');
                option.value = deptName;
                option.textContent = deptName;
                dropdown.appendChild(option);
                console.log('✓ Added:', deptName);
              }
            });
            
            console.log('Total options:', dropdown.options.length);
          } else {
            console.error('✗ Dropdown not found!');
          }
        }, 300); // 300ms wait karo modal fully load hone ke liye
      });
    }
    
    // Form submit handler
    document.addEventListener('submit', function(e) {
      if (e.target.id === 'createDepartmentForm') {
        e.preventDefault();
        
        // Department name input se value lo
        const nameInput = e.target.querySelector('input[name="department_name"]');
        if (!nameInput) {
          alert('Department name field not found!');
          return;
        }
        
        const deptName = nameInput.value.trim();
        if (!deptName) {
          alert('Please enter department name!');
          return;
        }
        
        // Container dhoondo (Teams ke top par, Create Department button ke left)
        const container = document.getElementById('departmentButtonsContainer');
        if (!container) {
          alert('Container not found!');
          return;
        }
        
        // Check duplicate
        if (container.querySelector(`[data-dept="${deptName}"]`)) {
          alert('Department already exists!');
          return;
        }
        
        // BUTTON BANAO - Simple
        const newButton = document.createElement('button');
        newButton.type = 'button';
        newButton.className = 'btn btn-outline-secondary';
        newButton.setAttribute('data-dept', deptName);
        newButton.textContent = deptName;
        newButton.style.marginRight = '8px';
        
        // Container me ADD KARO
        container.appendChild(newButton);
        console.log('Button added to container');
        
        // STEP 1: localStorage me department store karo (YEH ZAROORI HAI)
        let depts = JSON.parse(localStorage.getItem('departments') || '[]');
        if (!depts.includes(deptName)) {
          depts.push(deptName);
          localStorage.setItem('departments', JSON.stringify(depts));
          console.log('✓✓✓ STORED in localStorage:', deptName);
          console.log('All departments:', depts);
        } else {
          console.log('Already in storage');
        }
        
        // STEP 2: Dropdown me add karne ki koshish (agar available ho)
        setTimeout(function() {
          const dropdown = document.querySelector('#employeeDepartmentSelect') || 
                          document.querySelector('#newEmployeeModal select[name="department"]') ||
                          document.querySelector('#employee-register-form select[name="department"]') ||
                          document.querySelector('select[name="department"]');
          
          if (dropdown) {
            let exists = false;
            for (let i = 0; i < dropdown.options.length; i++) {
              if (dropdown.options[i].value === deptName) {
                exists = true;
                break;
              }
            }
            
            if (!exists) {
              const option = document.createElement('option');
              option.value = deptName;
              option.textContent = deptName;
              dropdown.appendChild(option);
              console.log('✓ Added to dropdown immediately');
            }
          }
        }, 500);
        
        // Success
        alert('Department "' + deptName + '" created!');
        e.target.reset();
        
        // Modal close
        const modal = bootstrap.Modal.getInstance(document.getElementById('createDepartmentModal'));
        if (modal) modal.hide();
      }
    });
  });
      
      // Uncomment below for actual backend integration:
      /*
      fetch('/admin/departments', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Department created successfully!');
          createDeptForm.reset();
          const modal = bootstrap.Modal.getInstance(document.getElementById('createDepartmentModal'));
          if (modal) modal.hide();
        } else {
          alert('Error: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error creating department. Please try again.');
      })
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      });
      */
    });
  }
});

  // REMOVED: Duplicate code that was cloning inputs and breaking typing
});
</script>
@endsection
