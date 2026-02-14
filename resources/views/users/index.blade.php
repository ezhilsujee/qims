 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Users</h2>
                 <!-- <nav>
                     <ol class="breadcrumb mb-0">
                         <li class="breadcrumb-item">
                             <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/index.html"><i
                                     class="ti ti-smart-home"></i></a>
                         </li>
                         <li class="breadcrumb-item">
                             Administration
                         </li>
                         <li class="breadcrumb-item active" aria-current="page">Users</li>
                     </ol>
                 </nav> -->
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 <div class="me-2 mb-2">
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
                 </div>
                 <!-- <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_users"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         User</a>
                 </div> -->
                 <div class="head-icons ms-2">
                     <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-original-title="Collapse" id="collapse-header">
                         <i class="ti ti-chevrons-up"></i>
                     </a>
                 </div>
             </div>
         </div>
         <!-- /Breadcrumb -->

         <!-- Performance Indicator list -->
         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>Users List</h5>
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
                             Role
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Employee</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Client</a>
                             </li>
                         </ul>
                     </div>
                     <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Status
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
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Recently Added</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Desending</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Last Month</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Last 7 Days</a>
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
                                 <th>Name</th>
                                 <th>Email</th>
                                 <th>Joined Date</th>
                                 <th>Role</th>
                                 <th>Status</th>
                                 <th></th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($users as $user)
                             <tr>
                                 <td>
                                     <div class="form-check form-check-md">
                                         <input class="form-check-input" type="checkbox" value="{{ $user->id }}">
                                     </div>
                                 </td>

                                 <td>
                                     <div class="d-flex align-items-center file-name-icon">
                                         <!-- <a href="#" class="avatar avatar-md avatar-rounded">
                                             <img src="{{ asset('assets/img/users/default.jpg') }}" class="img-fluid"
                                                 alt="img">
                                         </a> -->
                                         <div class="ms-2">
                                             <h6 class="fw-medium">{{ $user->username }}</h6>
                                         </div>
                                     </div>
                                 </td>

                                 <td>{{ $user->email }}</td>

                                 <td>
                                     {{ $user->joining_date ? \Carbon\Carbon::parse($user->joining_date)->format('d M Y') : '-' }}
                                 </td>

                                 <td>
                                     <span class="badge badge-md p-2 fs-10 
            {{ $user->type == 'Client' ? 'badge-soft-purple' : 'badge-pink-transparent' }}">
                                         {{ $user->user_role ?? 'Employee' }}
                                     </span>
                                 </td>

                                 <td>

                                     <span class="badge badge-success badge-xs">
                                         <i class="ti ti-point-filled me-1"></i>Active
                                     </span>

                                 </td>

                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <!-- <a href="#" class="me-2 text-info" data-id="{{ $user->id }}"
                                             title="Permissions">
                                             <i class="ti ti-shield"></i>
                                         </a> -->

                                         <a href="#" class="me-2 text-primary editUserBtn" data-id="{{ $user->id }}"
                                             data-bs-toggle="modal" data-bs-target="#edit_user">
                                             <i class="ti ti-shield"></i>
                                         </a>

                                         <!-- <a href="#" class="text-danger deleteUserBtn" data-id="{{ $user->id }}"
                                             data-bs-toggle="modal" data-bs-target="#delete_modal">
                                             <i class="ti ti-trash"></i>
                                         </a> -->
                                     </div>
                                 </td>
                             </tr>
                             @endforeach
                         </tbody>

                     </table>
                 </div>
             </div>
         </div>
         <!-- /Performance Indicator list -->

     </div>

  

 </div>
 <!-- /Page Wrapper -->



 <!-- Edit  Users -->
 <div class="modal fade" id="edit_user">
     <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">

             <div class="modal-header">
                 <h4 class="modal-title">Edit User</h4>
                 <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal">
                     <i class="ti ti-x"></i>
                 </button>
             </div>

             <form id="editUserForm">
                 @csrf
                 <input type="hidden" name="user_id" id="edit_user_id">

                 <div class="modal-body pb-0">
                     <div class="row">

                        
                         <!-- User Name -->
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">User Name</label>
                                 <input type="text" name="name" id="edit_name" class="form-control">
                             </div>
                         </div>

                         <!-- Email -->
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Email</label>
                                 <input type="email" name="email" id="edit_email" class="form-control">
                             </div>
                         </div>

                         <!-- Password -->
                         <!-- <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input form-control">
                                    <span class="ti toggle-password ti-eye-off"></span>
                                </div>
                            </div>
                        </div> -->

                         <!-- Confirm Password -->
                         <!-- <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <div class="pass-group">
                                    <input type="password" name="password_confirmation" class="pass-inputs form-control">
                                    <span class="ti toggle-passwords ti-eye-off"></span>
                                </div>
                            </div>
                        </div> -->

                         <!-- Phone -->
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Phone</label>
                                 <input type="text" name="mobileno" id="edit_mobileno" class="form-control">
                             </div>
                         </div>

                         <!-- Role -->
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Role</label>
                                 <select name="role" id="edit_role" class="select">
                                     <option value="">Select</option>
                                     <option value="Admin">Admin</option>
                                     <option value="Employee">Employee</option>
                                     <option value="Manager">Manager</option>
                                 </select>
                             </div>
                         </div>

                         <!-- Permissions -->
                         <div class="col-md-12">
                             <div class="card">
                                 <div class="card-body p-0">
                                     <div class="table-responsive">
                                         <table class="table">
                                             <thead class="thead-light">
                                                 <tr>
                                                     <th>Module Permissions</th>
                                                     <th>Read</th>
                                                     <th>Write</th>
                                                     <th>Create</th>
                                                     <th>Delete</th>
                                                     <th>Import</th>
                                                     <th>Export</th>
                                                 </tr>
                                             </thead>

                                             <tbody>
                                                 @foreach($modules as $module)
                                                 <tr>
                                                     <td class="text-capitalize">{{ $module }}</td>

                                                     @foreach(['read','write','create','delete','import','export'] as $perm)
                                                     <td>
                                                         <input type="checkbox" name="permissions[]"
                                                             {{-- note: array of strings --}}
                                                             value="{{ $module }}.{{ $perm }}"
                                                             class="permission-checkbox"
                                                             data-permission="{{ $module }}.{{ $perm }}">
                                                     </td>
                                                     @endforeach

                                                 </tr>
                                                 @endforeach
                                             </tbody>



                                         </table>
                                     </div>
                                 </div>
                             </div>
                         </div>

                     </div>
                 </div>

                 <div class="modal-footer">
                     <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                     <button type="submit" class="btn btn-primary">Update User</button>
                 </div>

             </form>
         </div>
     </div>
 </div>

 <!-- /Edit  Users -->

 <!-- Delete Modal -->
 <div class="modal fade" id="delete_modal">
     <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content">
             <div class="modal-body text-center">
                 <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                     <i class="ti ti-trash-x fs-36"></i>
                 </span>
                 <h4 class="mb-1">Confirm Delete</h4>
                 <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                 <div class="d-flex justify-content-center">
                     <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                     <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/users.html"
                         class="btn btn-danger">Yes, Delete</a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- /Delete Modal -->
 @include('footer')
 <script>
$('#userForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: "{{ route('users.store') }}",
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(res) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: res.message
            }).then(() => {
                $('#userForm')[0].reset();
                $('.modal').modal('hide');
                window.location.reload(); //
            });
        },
        error: function(xhr) {
            let errors = xhr.responseJSON.errors;
            let errorMsg = '';

            $.each(errors, function(key, value) {
                errorMsg += value[0] + '<br>';
            });

            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: errorMsg
            });
        }
    });
});

$(document).on('click', '.editUserBtn', function() {
    let id = $(this).data('id');

    $.get("{{ url('/users') }}/" + id + "/edit", function(res) {

        let user = res.data;

        $('#edit_user_id').val(user.id);
       
        $('#edit_name').val(user.username);
        $('#edit_email').val(user.email);
        $('#edit_mobileno').val(user.phone);
        $('#edit_role').val(user.user_role).trigger('change');

        let permissions = user.permissioncheck ?? [];

        // Reset all checkboxes
        $('.permission-checkbox').prop('checked', false);

        // Loop over array of permission strings
        permissions.forEach(function(permission) {
            $('.permission-checkbox[data-permission="' + permission + '"]').prop('checked',
                true);
        });


    });
});
$('#editUserForm').submit(function(e) {
    e.preventDefault();

    let id = $('#edit_user_id').val();
    let permissions = [];

    $('.permission-checkbox:checked').each(function() {
        permissions.push($(this).val());
    });

    $.ajax({
        url: "{{ url('/users') }}/" + id + "/update",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            first_name: $('#edit_first_name').val(),
            last_name: $('#edit_last_name').val(),
            name: $('#edit_name').val(),
            email: $('#edit_email').val(),
            mobileno: $('#edit_mobileno').val(),
            role: $('#edit_role').val(),
            permissions: permissions,
        },
        success: function(res) {
            if (res.status) {
                $('#edit_user').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Users updated successfully',
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload(); // reload AFTER swal
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong'
            });
        }
    });
});
 </script>