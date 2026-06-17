<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h4">Welcome, {{ session('user_name') }}!</span>
        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<div class="container mb-5">
    <div class="card shadow">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Employee Records</h5>
            <div>
                <button type="button" class="btn btn-warning btn-sm me-2 text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#manageDeptModal">
                    <i class="bi bi-building"></i> Manage Departments
                </button>
                <button type="button" id="openModalBtn" class="btn btn-success btn-sm">
                    <i class="bi bi-person-plus"></i> Add New Employee
                </button>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover" id="employee-table">
                <thead class="table-secondary">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr id="employee-row-{{ $employee->id }}">
                        <td class="emp-name">{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td class="emp-email">{{ $employee->email }}</td>
                        <td class="emp-dept"><span class="badge bg-info text-dark">{{ $employee->department_name }}</span></td>
                        <td class="text-center align-middle">
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-link text-dark p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none; font-size: 1.2rem; line-height: 1;">
                                    &#8942;
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li>
                                        <button class="dropdown-item view-btn" data-id="{{ $employee->id }}">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item edit-btn" 
                                                data-id="{{ $employee->id }}"
                                                data-first_name="{{ $employee->first_name }}"
                                                data-last_name="{{ $employee->last_name }}"
                                                data-email="{{ $employee->email }}"
                                                data-dept_id="{{ $employee->department_id }}">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button class="dropdown-item text-danger delete-btn" data-id="{{ $employee->id }}">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="no-data-row">
                        <td colspan="4" class="text-center text-muted">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addEmployeeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-dark text-warning">
        <h5 class="modal-title" id="addEmployeeModalLabel"><i class="bi bi-person-plus-fill"></i> Add New Employee</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addEmployeeForm">
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">First Name</label>
                <input type="text" name="first_name" id="add-first-name" class="form-control" placeholder="John">
                <div class="invalid-feedback fw-medium small" id="error-add-first-name"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Last Name</label>
                <input type="text" name="last_name" id="add-last-name" class="form-control" placeholder="Doe">
                <div class="invalid-feedback fw-medium small" id="error-add-last-name"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Email Address</label>
                <input type="email" name="email" id="add-email" class="form-control" placeholder="john.doe@example.com">
                <div class="invalid-feedback fw-medium small" id="error-add-email"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Department</label>
                <select name="department_id" id="add-dept-id" class="form-control form-select">
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback fw-medium small" id="error-add-dept-id"></div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="viewEmployeeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info text-dark">
        <h5 class="modal-title">Employee Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <p><strong>First Name:</strong> <span id="view-first-name"></span></p>
          <p><strong>Last Name:</strong> <span id="view-last-name"></span></p>
          <p><strong>Email:</strong> <span id="view-email"></span></p>
          <p><strong>Department:</strong> <span id="view-department" class="badge bg-info text-dark"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editEmployeeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-dark text-warning">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Employee</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editEmployeeForm">
        <div class="modal-body">
            <input type="hidden" name="employee_id" id="edit-emp-id">

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">First Name</label>
                <input type="text" name="first_name" id="edit-first-name" class="form-control">
                <div class="invalid-feedback fw-medium small" id="error-edit-first-name"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Last Name</label>
                <input type="text" name="last_name" id="edit-last-name" class="form-control">
                <div class="invalid-feedback fw-medium small" id="error-edit-last-name"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Email Address</label>
                <input type="email" name="email" id="edit-email" class="form-control">
                <div class="invalid-feedback fw-medium small" id="error-edit-email"></div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Department</label>
                <select name="department_id" id="edit-dept-id" class="form-control form-select">
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <div class="invalid-feedback fw-medium small" id="error-edit-dept-id"></div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning fw-bold text-dark shadow-sm">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="manageDeptModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title"><i class="bi bi-building"></i> Department Management</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          
          <h6>Available Departments:</h6>
          <div class="border rounded p-2 mb-4 bg-light" style="max-height: 150px; overflow-y: auto;">
              <ul class="list-group list-group-flush" id="modal-dept-list">
                @foreach($departments as $dept)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 w-100" id="dept-item-{{ $dept->id }}">
                        <span class="text-dark fw-medium">{{ $dept->name }}</span>
                        
                        <button type="button" class="btn btn-link text-danger p-0 delete-dept-btn" data-id="{{ $dept->id }}" data-name="{{ $dept->name }}" style="text-decoration: none; font-size: 1.1rem; line-height: 1;">
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </li>
                @endforeach
            </ul>
          </div>

          <hr>

          <h6>Add New Department:</h6>
          <form id="addDepartmentForm">
              <div class="input-group mb-2">
                  <input type="text" name="department_name" id="new-dept-name" class="form-control" placeholder="e.g. Marketing Department" required>
                  <button type="submit" class="btn btn-dark">Save</button>
              </div>
              <div class="alert alert-danger d-none py-1 px-2 small" id="dept-error-alert"></div>
          </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {

        $('#openModalBtn').on('click', function() {
            $('#addEmployeeModal').modal('show');
        });

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $('#addEmployeeForm').on('submit', function(e) {
            e.preventDefault();

            $('#addEmployeeForm input, #addEmployeeForm select').removeClass('is-invalid');
            $('#addEmployeeForm .invalid-feedback').text('');

            $.ajax({
                url: "{{ route('employees.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if(response.success) {

                        $('#addEmployeeForm')[0].reset();
                        
                        $('#addEmployeeModal').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Success!', text: response.message, timer: 1500, showConfirmButton: false });
                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;

                        if (errors.first_name) {
                            $('#add-first-name').addClass('is-invalid');
                            $('#error-add-first-name').text(errors.first_name[0]);
                        }

                        if (errors.last_name) {
                            $('#add-last-name').addClass('is-invalid');
                            $('#error-add-last-name').text(errors.last_name[0]);
                        }

                        if (errors.email) {
                            $('#add-email').addClass('is-invalid');
                            $('#error-add-email').text(errors.email[0]);
                        }

                        if (errors.department_id) {
                            $('#add-dept-id').addClass('is-invalid');
                            $('#error-add-dept-id').text(errors.department_id[0]);
                        }
                    } else {
                        Swal.fire({ icon: 'error', title: 'Oops!', text: 'Something went wrong. Please try again.' });
                    }
                }
            });
        });

        $(document).on('click', '.view-btn', function() {
            var id = $(this).data('id');
            
            Swal.fire({ 
                title: 'Loading...', 
                didOpen: () => { 
                    Swal.showLoading(); 
                } 
            });

            $.ajax({
                url: '/employees/' + id,
                type: 'GET',
                success: function(response) {
                    Swal.close();
  
                    $('#view-first-name').text(response.first_name);
                    $('#view-last-name').text(response.last_name);
                    $('#view-email').text(response.email);
                    $('#view-department').text(response.department_name);
                    
                    $('#viewEmployeeModal').modal('show');
                }
            });
        });

        $(document).on('click', '.edit-btn', function() {
            $('#edit-emp-id').val($(this).data('id'));
            $('#edit-first-name').val($(this).data('first_name'));
            $('#edit-last-name').val($(this).data('last_name'));
            $('#edit-email').val($(this).data('email'));
            $('#edit-dept-id').val($(this).data('dept_id'));
            
            $('#edit-modal-error-alert').addClass('d-none');
            $('#editEmployeeModal').modal('show');
        });

        $('#editEmployeeForm').on('submit', function(e) {
            e.preventDefault();

            var empId = $('#edit-emp-id').val();

            $('#editEmployeeForm input, #editEmployeeForm select').removeClass('is-invalid');
            $('#editEmployeeForm .invalid-feedback').text('');

            $.ajax({
                url: "/employees/" + empId, 
                type: "PUT", 
                data: $(this).serialize(),
                success: function(response) {
                    if(response.success) {
                        $('#editEmployeeModal').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Updated!', text: response.message, timer: 1500, showConfirmButton: false });
                    }
                },
                error: function(xhr) {

                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;

                        if (errors.first_name) {
                            $('#edit-first-name').addClass('is-invalid');
                            $('#error-edit-first-name').text(errors.first_name[0]);
                        }

                        if (errors.last_name) {
                            $('#edit-last-name').addClass('is-invalid');
                            $('#error-edit-last-name').text(errors.last_name[0]);
                        }

                        if (errors.email) {
                            $('#edit-email').addClass('is-invalid');
                            $('#error-edit-email').text(errors.email[0]);
                        }

                        if (errors.department_id) {
                            $('#edit-dept-id').addClass('is-invalid');
                            $('#error-edit-dept-id').text(errors.department_id[0]);
                        }
                    } else {
                        Swal.fire({ icon: 'error', title: 'Oops!', text: 'Something went wrong while updating.' });
                    }
                }
            });
        });

        $(document).on('click', '.delete-btn', function() {
            var id = $(this).data('id');
            var row = $('#employee-row-' + id);

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this data?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: '/employees/' + id,
                        type: 'DELETE',
                        success: function(response) {
                            if(response.success) {
                                row.fadeOut(500, function() { 
                                    $(this).remove(); 
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong.',
                            });
                        }
                    });
                }
            });
        });

        $('#addDepartmentForm').on('submit', function(e) {
            e.preventDefault();
            
            var deptName = $('#new-dept-name').val().trim();
            if(!deptName) return;

            $.ajax({
                url: "{{ route('departments.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if(response.success) {

                        var newLi = `
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 w-100" id="dept-item-${response.department.id}">
                                <span class="text-dark fw-medium">${response.department.name}</span>
                                <button type="button" class="btn btn-link text-danger p-0 delete-dept-btn" data-id="${response.department.id}" data-name="${response.department.name}" style="text-decoration: none; font-size: 1.1rem; line-height: 1;">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </li>
                        `;
                        $('#modal-dept-list').append(newLi);

                        var newOption = `<option value="${response.department.id}">${response.department.name}</option>`;
                        $('select[name="department_id"]').append(newOption);

                        $('#addDepartmentForm')[0].reset();
                        $('#dept-error-alert').addClass('d-none');

                        Swal.fire({ icon: 'success', title: 'Department Added!', text: response.message, timer: 1500, showConfirmButton: false });
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    if(errors && errors.department_name) {
                        $('#dept-error-alert').removeClass('d-none').text(errors.department_name[0]);
                    }
                }
            });
        });

        $(document).on('click', '.delete-dept-btn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            Swal.fire({
                title: 'Are you sure?',
                text: `You want to delete "${name}"? This will also affect employees under this department!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Deleting...', didOpen: () => { Swal.showLoading(); } });

                    $.ajax({
                        url: '/departments/' + id,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}" 
                        },
                        success: function(response) {
                            if(response.success) {
                                $('#dept-item-' + id).remove();

                                $(`select[name="department_id"] option[value="${id}"]`).remove();

                                Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 1500, showConfirmButton: false });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({ icon: 'error', title: 'Oops!', text: 'Something went wrong or database constraint restricted the deletion.' });
                        }
                    });
                }
            });
        });

        $('.modal').on('hidden.bs.modal', function () {

            $(this).find('input, select').removeClass('is-invalid');
            
            $(this).find('.invalid-feedback').text('');
            
            if ($(this).attr('id') !== 'editEmployeeModal') {
                $(this).find('form')[0].reset();
            }
        });

    });
</script>
</body>
</html>