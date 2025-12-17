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
  
  // Get CSRF token
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  if (!csrfMeta) {
    console.error('CSRF token meta tag not found!');
    alert('CSRF token not found. Please refresh the page.');
    return;
  }
  const csrfToken = csrfMeta.getAttribute('content');
  
  if (!form) {
    console.error('Form not found!');
    return;
  }
  
  console.log('Form initialized:', form);
  console.log('CSRF Token:', csrfToken);

  // Helper function to add row to table
  function addRowToTable(employee, imgSrc) {
    const tr = document.createElement('tr');
    tr.setAttribute('data-employee-id', employee.id);
    tr.innerHTML = `
      <td><input type='checkbox' /></td>
      <td><div class='d-flex align-items-center'>
        <img src='${imgSrc}' class='rounded-circle me-2' width='40' height='40' alt='Profile' />
        <div><div class='fw-bold'>${employee.name}</div>
        <h6 style='font-size:13px;font-weight:500;color:#76808d;margin:0;line-height:1.3;'>${employee.company_role || '--'}</h6></div></div></td>
      <td><div class='fw-bold'>${employee.phone || '-'} </div><small class='text-muted'>${employee.email}</small></td>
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
    tbody.prepend(tr);
    updateAllUsersCount();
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
      
      // Fill form
      form.elements['name'].value = name;
      form.elements['department'].value = department;
      form.elements['role_title'].value = role_title;
      form.elements['company_role'].value = companyRole;
      form.elements['email'].value = email;
      form.elements['phone'].value = phone;
      if(form.elements['shifting_time']) form.elements['shifting_time'].value = shift;
      
      // Store employee ID for update
      form.currentEditingEmployeeId = employeeId;
      form.currentEditingRow = row;
      
      var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('newEmployeeModal'));
      modal.show();
    }
  });

  // Form submit handler - Save to database
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(form);
    const employeeId = form.currentEditingEmployeeId;
    const isEdit = !!employeeId;
    
    // Debug: Log form data
    console.log('Form submitted!');
    console.log('Is Edit:', isEdit);
    console.log('Employee ID:', employeeId);
    for (let pair of formData.entries()) {
      console.log(pair[0] + ': ' + pair[1]);
    }
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Saving...';

    const url = isEdit ? `/admin/employees/${employeeId}` : '/admin/employees';
    const method = isEdit ? 'PUT' : 'POST';
    
    // Add _method for PUT request
    if (isEdit) {
      formData.append('_method', 'PUT');
    }
    
    console.log('Sending request to:', url);
    console.log('Method:', method);
    console.log('CSRF Token:', csrfToken);

    fetch(url, {
      method: method,
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
      },
      body: formData
    })
    .then(response => {
      console.log('Response status:', response.status);
      console.log('Response ok:', response.ok);
      if (!response.ok) {
        return response.json().then(err => {
          console.error('Error response:', err);
          return Promise.reject(err);
        });
      }
      return response.json();
    })
    .then(data => {
      console.log('Success response:', data);
      if (data.success) {
        const employee = data.employee;
        
        // Get image source
        let imgSrc = 'https://randomuser.me/api/portraits/men/' + (Math.floor(Math.random() * 30) + 20) + '.jpg';
        if (employee.profile_pic) {
          imgSrc = '/' + employee.profile_pic;
        } else if (form.elements['pic'] && form.elements['pic'].files && form.elements['pic'].files[0]) {
          const reader = new FileReader();
          reader.onload = function(evt) {
            imgSrc = evt.target.result;
            if (isEdit) {
              // Update existing row
              const row = form.currentEditingRow;
              const imgEl = row.querySelector('img');
              if (imgEl) imgEl.src = imgSrc;
              row.querySelectorAll('.fw-bold')[0].innerText = employee.name;
              row.querySelector('h6').innerText = employee.company_role || '--';
              row.querySelectorAll('td')[2].innerHTML = `<div class='fw-bold'>${employee.phone || '-'} </div><small class='text-muted'>${employee.email}</small>`;
              row.querySelectorAll('td')[4].innerText = employee.department || '--';
              row.querySelectorAll('td')[5].innerText = employee.role_title || '--';
              row.querySelectorAll('td')[6].innerText = employee.shifting_time || '--';
              row.setAttribute('data-employee-id', employee.id);
              // Update button data attributes
              const editBtn = row.querySelector('.employee-edit');
              const deleteBtn = row.querySelector('.employee-delete');
              if (editBtn) editBtn.setAttribute('data-employee-id', employee.id);
              if (deleteBtn) deleteBtn.setAttribute('data-employee-id', employee.id);
            } else {
              // Add new row
              addRowToTable(employee, imgSrc);
            }
          };
          reader.readAsDataURL(form.elements['pic'].files[0]);
        } else {
          if (isEdit) {
            // Update existing row
            const row = form.currentEditingRow;
            row.querySelectorAll('.fw-bold')[0].innerText = employee.name;
            row.querySelector('h6').innerText = employee.company_role || '--';
            row.querySelectorAll('td')[2].innerHTML = `<div class='fw-bold'>${employee.phone || '-'} </div><small class='text-muted'>${employee.email}</small>`;
            row.querySelectorAll('td')[4].innerText = employee.department || '--';
            row.querySelectorAll('td')[5].innerText = employee.role_title || '--';
            row.querySelectorAll('td')[6].innerText = employee.shifting_time || '--';
            row.setAttribute('data-employee-id', employee.id);
            const editBtn = row.querySelector('.employee-edit');
            const deleteBtn = row.querySelector('.employee-delete');
            if (editBtn) editBtn.setAttribute('data-employee-id', employee.id);
            if (deleteBtn) deleteBtn.setAttribute('data-employee-id', employee.id);
          } else {
            addRowToTable(employee, imgSrc);
          }
        }
        
        // Close modal and reset form
        form.reset();
        delete form.currentEditingEmployeeId;
        delete form.currentEditingRow;
        
        var modal = bootstrap.Modal.getInstance(document.getElementById('newEmployeeModal'));
        if (modal) modal.hide();
        
        alert(isEdit ? 'Employee updated successfully!' : 'Employee registered successfully!');
      } else {
        alert('Error: ' + (data.message || 'Unknown error'));
      }
    })
    .catch(error => {
      console.error('Error:', error);
      let errorMessage = 'Error saving employee. Please try again.';
      if (error.message) {
        errorMessage = error.message;
      } else if (error.errors) {
        // Validation errors
        const errors = Object.values(error.errors).flat().join('\n');
        errorMessage = 'Validation Error:\n' + errors;
      } else if (typeof error === 'string') {
        errorMessage = error;
      }
      alert(errorMessage);
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnText;
    });
  });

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
</script>
@endsection
