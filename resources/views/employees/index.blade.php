 @include('employees.header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Employee</h2>
                 <!-- <nav>
                     <ol class="breadcrumb mb-0">
                        
                         <li class="breadcrumb-item">
                             Employee
                         </li>
                         <li class="breadcrumb-item active" aria-current="page">Employee List</li>
                     </ol>
                 </nav> -->
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 <!-- <div class="me-2 mb-2">
                     <div class="d-flex align-items-center border bg-white rounded p-1 me-2 icon-list">
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employees.html"
                             class="btn btn-icon btn-sm active bg-primary text-white me-1"><i
                                 class="ti ti-list-tree"></i></a>
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employees-grid.html"
                             class="btn btn-icon btn-sm"><i class="ti ti-layout-grid"></i></a>
                     </div>
                 </div> -->
                 <!-- <div class="me-2 mb-2">
                     <div class="dropdown">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             <i class="ti ti-file-export me-1"></i>Export
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                             </li>
                         </ul>
                     </div>
                 </div> -->
                 <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         Employee</a>
                 </div>
                 <!-- <div class="head-icons ms-2">
                     <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-original-title="Collapse" id="collapse-header">
                         <i class="ti ti-chevrons-up"></i>
                     </a>
                 </div> -->
             </div>
         </div>
         <!-- /Breadcrumb -->

         <div class="row">

             <!-- Total Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-dark rounded-circle"><i
                                         class="ti ti-users"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">Total Employee</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-purple badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Total Plans -->

             <!-- Total Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-success rounded-circle"><i
                                         class="ti ti-user-share"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">Active</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-primary badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Total Plans -->

             <!-- Inactive Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-danger rounded-circle"><i
                                         class="ti ti-user-pause"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">InActive</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-dark badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Inactive Companies -->

             <!-- No of Plans  -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-info rounded-circle"><i
                                         class="ti ti-user-plus"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">New Joiners</p>
                                 <h4>67</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-secondary badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /No of Plans -->

         </div>

         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>Employee List</h5>
                 <!-- <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                     <div class="me-3">
                         <div class="input-icon-end position-relative">
                             <input type="text" class="form-control date-range bookingrange"
                                 placeholder="dd/mm/yyyy - dd/mm/yyyy">
                             <span class="input-icon-addon">
                                 <i class="ti ti-chevron-down"></i>
                             </span>
                         </div>
                     </div>
                     <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Designation
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Finance</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Developer</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Executive</a>
                             </li>
                         </ul>
                     </div>
                     <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Select Status
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
                             </li>
                         </ul>
                     </div>
                     <div class="dropdown">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Sort By : Last 7 Days
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                             </li>
                         </ul>
                     </div>
                 </div> -->
             </div>
             <div class="card-body p-0">
                 <div class="custom-datatable-filter table-responsive">
                     <table class="table datatable">
                         <thead class="thead-light">
                             <tr>
                                 <th class="no-sort">
                                     <div class="form-check form-check-md">
                                         <input class="form-check-input" type="checkbox" id="select-all">
                                     </div>
                                 </th>
                                 <th>Emp ID</th>
                                 <th>Name</th>
                                 <th>Company</th>
                                 <th>Email</th>
                                 <th>Phone</th>
                                 <th>Department</th>
                                 <th>Joining Date</th>
                                 <th>Status</th>
                                 <th></th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($employees as $employee)
                             <tr>
                                 <td>
                                     <div class="form-check form-check-md">
                                         <input class="form-check-input" type="checkbox" value="{{ $employee->id }}">
                                     </div>
                                 </td>
                                 <td><a
                                         href="{{ route('employees.show', $employee->id) }}">{{ $employee->employee_id }}</a>
                                 </td>
                                 <td>
                                     <div class="d-flex align-items-center">
                                         <a href="{{ route('employees.show', $employee->id) }}" class="avatar avatar-md"
                                             data-bs-toggle="modal" data-bs-target="#view_details">
                                             <img src="{{ asset('../storage/app/public/' . $employee->profile_image) }}"
                                                 alt="Profile Image" class="img-fluid rounded-circle" alt="img">

                                         </a>
                                         <div class="ms-2">
                                             <p class="text-dark mb-0">
                                                 <a href="" data-bs-toggle="modal" data-bs-target="#view_details">
                                                     {{ $employee->first_name }} {{ $employee->last_name }}
                                                 </a>
                                             </p>
                                             <span class="fs-12">{{ $employee->designation->name ?? '' }}</span>
                                         </div>
                                     </div>
                                 </td>
                                 <td>{{ $employee->mcompany->name ?? '-' }}</td>
                                 <td>{{ $employee->email }}</td>
                                 <td>{{ $employee->phone }}</td>
                                 <td>
                                     <div class="dropdown me-3">
                                         <a href="javascript:void(0);"
                                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                                             data-bs-toggle="dropdown">
                                             {{ $employee->department->name ?? 'N/A' }}
                                         </a>
                                         <ul class="dropdown-menu dropdown-menu-end p-3">
                                             <li><a href="javascript:void(0);"
                                                     class="dropdown-item rounded-1">{{ $employee->designation->name ?? 'N/A' }}</a>
                                             </li>
                                         </ul>
                                     </div>
                                 </td>
                                 <td>{{ $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('d-m-Y') : '' }}
                                 </td>
                                 <td>
                                     <span class="badge badge-success  d-inline-flex align-items-center badge-xs">
                                         <i class="ti ti-point-filled me-1"></i>Active
                                     </span>
                                 </td>
                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <a href="{{ route('employees.show', $employee->id) }}" class="me-2"
                                            ><i class="ti ti-eye"></i></a>
                                         <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                             data-id="{{ $employee->id }}"><i class="ti ti-trash"></i></a>
                                     </div>
                                 </td>
                             </tr>
                             @endforeach
                         </tbody>

                     </table>
                 </div>
             </div>
         </div>

     </div>
     <div class="modal fade" id="add_employee">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Add New Employee</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="employeeForm" action="{{ route('employees.store') }}" method="POST"
                     enctype="multipart/form-data">
                     @csrf
                     <div class="tab-content" id="myTabContent">
                         <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Profile Upload -->
                                     <div class="col-md-12">
                                         <div
                                             class="d-flex align-items-center flex-wrap bg-light w-100 rounded p-3 mb-4">
                                             <div
                                                 class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-3 text-dark frames">
                                                 <img id="profilePreview" src=""  class="rounded-circle" />
                                             </div>
                                             <div class="profile-upload">
                                                 <div class="mb-2">
                                                     <h6 class="mb-1">Upload Profile Image</h6>
                                                     <p class="fs-12">Image should be below 4 MB</p>
                                                 </div>
                                                 <div class="profile-uploader d-flex align-items-center">
                                                     <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                         Upload
                                                         <input type="file" name="profile_image" id="profile_image"
                                                             class="form-control image-sign" required />
                                                     </div>
                                                     <a href="javascript:void(0);" id="cancelImage"
                                                         class="btn btn-light btn-sm">Cancel</a>
                                                 </div>
                                                 <span class="text-danger error-text profile_image_error"></span>
                                             </div>
                                         </div>
                                     </div>

                                     <!-- First Name -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">First Name <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="first_name" class="form-control" required />
                                             <span class="text-danger error-text first_name_error"></span>
                                         </div>
                                     </div>

                                     <!-- Last Name -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Last Name</label>
                                             <input type="text" name="last_name" class="form-control" />
                                             <span class="text-danger error-text last_name_error"></span>
                                         </div>
                                     </div>

                                     <!-- Company -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company <span
                                                     class="text-danger">*</span></label>
                                             <select name="company_id" id="company" class="form-select" required>
                                                 <option value="">Select Company</option>
                                                 @foreach($companies as $company)
                                                 <option value="{{ $company->id }}">{{ $company->name }}
                                                     ({{ $company->code }})</option>
                                                 @endforeach
                                             </select>
                                             <span class="text-danger error-text company_id_error"></span>
                                         </div>
                                     </div>


                                     <!-- Employee ID -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Employee ID <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="employee_id" class="form-control" required />
                                             <span class="text-danger error-text employee_id_error"></span>
                                         </div>
                                     </div>

                                     <!-- Username -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Username <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="username" class="form-control" required />
                                             <span class="text-danger error-text username_error"></span>
                                         </div>
                                     </div>

                                     <!-- Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Email <span class="text-danger">*</span></label>
                                             <input type="email" name="email" class="form-control" required />
                                             <span class="text-danger error-text email_error"></span>
                                         </div>
                                     </div>

                                     <!-- Password -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Password <span
                                                     class="text-danger">*</span></label>
                                             <div class="pass-group position-relative">
                                                 <input type="password" name="password" class="form-control pass-input"
                                                     required />
                                                 <span class="ti toggle-password ti-eye-off"></span>
                                             </div>
                                             <span class="text-danger error-text password_error"></span>
                                         </div>
                                     </div>

                                     <!-- Confirm Password -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Confirm Password <span
                                                     class="text-danger">*</span></label>
                                             <div class="pass-group position-relative">
                                                 <input type="password" name="password_confirmation"
                                                     class="form-control pass-inputs" required />
                                                 <span class="ti toggle-passwords ti-eye-off"></span>
                                             </div>
                                             <span class="text-danger error-text password_confirmation_error"></span>
                                         </div>
                                     </div>

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Phone Number (Primary) <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="phone" class="form-control" required />
                                             <span class="text-danger error-text phone_error"></span>
                                         </div>
                                     </div>

                                     <!-- Joining Date -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Joining Date <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="joining_date" class="form-control datetimepicker"
                                                 placeholder="dd/mm/yyyy" required />
                                             <span class="text-danger error-text joining_date_error"></span>
                                         </div>
                                     </div>

                                     <!-- Department -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Department</label>
                                             <select name="department_id" id="department" class="form-select" required>
                                                 <option value="">Select Department</option>
                                                 @foreach($departments as $department)
                                                 <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                 @endforeach
                                             </select>
                                             <span class="text-danger error-text department_error"></span>
                                         </div>
                                     </div>

                                     <!-- Designation -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Designation</label>
                                             <select name="designation_id" id="designation" class="form-select"
                                                 required>
                                                 <option value="">Select Designation</option>
                                             </select>
                                             <span class="text-danger error-text designation_error"></span>
                                         </div>
                                     </div>

                                     <!-- User Role -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">User Role</label>
                                             <select name="user_role" class="form-select">
                                                 <option value="">Select</option>
                                                 <option value="Employee">Employee</option>
                                                 <option value="Manager">Manager</option>
                                                 <option value="Admin">Admin</option>
                                             </select>
                                             <span class="text-danger error-text user_role_error"></span>
                                         </div>
                                     </div>

                                     <!-- Reporting To -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Reporting To</label>
                                             <select name="reporting_to" class="form-select">
                                                 <option value="Admin" selected>Admin</option>
                                                
                                             </select>
                                             <span class="text-danger error-text reporting_to_error"></span>
                                         </div>
                                     </div>

                                     <!-- About -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">About <span class="text-danger">*</span></label>
                                             <textarea name="about" class="form-control" rows="3" required></textarea>
                                             <span class="text-danger error-text about_error"></span>
                                         </div>
                                     </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-outline-light border me-2"
                                     data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary">Save</button>
                             </div>
                         </div>
                     </div>
                 </form>


             </div>
         </div>
     </div>
     @include('employees.footer')
     <script>
     $(document).ready(function() {

         // 👀 Preview profile image
         $('#profile_image').on('change', function() {
             let reader = new FileReader();
             reader.onload = (e) => $('#profilePreview').attr('src', e.target.result);
             reader.readAsDataURL(this.files[0]);
         });

         // ❌ Cancel image
         $('#cancelImage').on('click', function() {
             $('#profile_image').val('');
             $('#profilePreview').attr('src', '');
         });

         // 🚀 Submit Form via AJAX
         $('#employeeForm').on('submit', function(e) {
             e.preventDefault();
             $('span.error-text').text(''); // Clear old errors

             let formData = new FormData(this);
             let submitBtn = $(this).find('button[type="submit"]');

             submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

             $.ajax({
                 url: $(this).attr('action'),
                 method: $(this).attr('method'),
                 data: formData,
                 processData: false,
                 contentType: false,
                 dataType: 'json',

                  success: function(response) {
                     if (response.status === true) {
                         Swal.fire({
                             icon: 'success',
                             title: 'Success!',
                             text: response.success,
                             showConfirmButton: false,
                             timer: 2000
                         });

                         setTimeout(function() {
                             window.location.reload(); // 🔥 Reload page
                         }, 2000);
                     }
                 },
                 error: function(xhr) {
                     if (xhr.status === 422) {
                         let errors = xhr.responseJSON.errors;
                         $.each(errors, function(key, value) {
                             // Dynamically show error below each input
                             $('span.' + key + '_error').text(value[0]);
                         });

                         Swal.fire({
                             icon: 'error',
                             title: 'Validation Error',
                             text: 'Please correct the highlighted fields.',
                             showConfirmButton: false,
                             timer: 2500
                         });
                     } else {
                         Swal.fire({
                             icon: 'error',
                             title: 'Server Error',
                             text: 'Something went wrong, please try again.',
                         });
                     }
                 },

                 complete: function() {
                     submitBtn.prop('disabled', false).html('Save');
                 }
             });
         });
     });



     // 🔄 Load designations based on selected department
    $('#department').on('change', function() {
    let deptId = $(this).val();
    $('#designation').html('<option value="">Loading...</option>');

    if (deptId) {
        $.ajax({
            url: '{{ url("departments") }}/' + deptId + '/designations',
            type: 'GET',
            success: function(data) {
                $('#designation').empty().append('<option value="">Select Designation</option>');
                $.each(data, function(key, value) {
                    $('#designation').append('<option value="' + value.id + '">' + value.name + '</option>');
                });
            }
        });
    } else {
        $('#designation').html('<option value="">Select Designation</option>');
    }
});

     </script>

     <script>
     $(document).ready(function() {

         // 🔁 When company changes, auto-get next employee ID
         $('#company').on('change', function() {
             let companyId = $(this).val();
             let employeeInput = $('input[name="employee_id"]');
             employeeInput.val(''); // Clear current value

             if (companyId) {
                 $.ajax({
                     url: "{{ url('employees/next-id') }}/" + companyId,
                     type: 'GET',
                     success: function(response) {
                         if (response.next_id) {
                             employeeInput.val(response.next_id);
                         }
                     },
                     error: function() {
                         Swal.fire({
                             icon: 'error',
                             title: 'Error',
                             text: 'Could not fetch employee ID. Please try again.'
                         });
                     }
                 });
             }
         });

     });
     </script>