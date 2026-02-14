 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">DWM TASK CREATION</h2>
                 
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
                             <!-- <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                             </li> -->
                             <li>
                                 <a href="{{ route('tactivity.export.excel') }}" class="dropdown-item rounded-1">
                                     <i class="ti ti-file-type-xls me-1"></i> Export as Excel
                                 </a>
                             </li>

                         </ul>
                     </div>
                 </div>
                 <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_companies"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         New DWM Task</a>
                 </div>
                 
             </div>
         </div>
         <!-- /Breadcrumb -->

         <div class="row">

            
         </div>

         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>DWM Task List</h5>
                 
             </div>
             <div class="card-body p-0">
                 <div class="custom-datatable-filter table-responsive">
                     <table class="table datatable">
                         <thead>
                             <tr>
                                 <th>Employee</th>
                                 <th>Related To</th>
                                 <th>Description</th>
                                 <th>Status</th>
                                 <th>Actions</th>
                             </tr>
                         </thead>

                         <tbody>
                             @foreach($activity as $item)
                             <tr>
                                 <!-- Date -->
                                 <td>{{ $item->employee->username ?? '-' }}</td>

                                 <!-- Representative -->
                                 <td>{{ ucfirst($item->related_to ?? '-') }}</td>
                                 <td>{{ ucfirst($item->description ?? '-') }}</td>
                                 <td>
                                    @if($item->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                    @else
                                    <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>


                                 <!-- Actions -->
                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <a href="javascript:void(0);" class="me-2 editActivityBtn"
                                             data-bs-toggle="modal" data-bs-target="#edit_companies"
                                             data-id="{{ $item->id }}">
                                             <i class="ti ti-edit"></i>
                                         </a>

                                         <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                             data-id="{{ $item->id }}">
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

     </div>
     <div class="modal fade" id="add_companies">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Add Activity</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="activityForm" action="{{ route('task-activity.store') }}" method="POST"
                     enctype="multipart/form-data">
                     @csrf

                     <div class="tab-content">
                         <div class="tab-pane fade show active">
                             <div class="modal-body pb-0">
                                 <div class="row">




                                     {{-- REPRESENTATIVE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Employee <span
                                                     class="text-danger">*</span></label>
                                             <select name="user_id" class="select2 form-control"  id="select2-placeholder-single" required>
                                                 <option value="">Select </option>
                                                 @foreach ($employees as $employee)
                                                 <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>


                                     {{-- LEAD / CLIENT --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Related To</label>
                                             <input type="text" name="related_to" class="form-control">
                                         </div>
                                     </div>
                                     {{-- REMARKS --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Description</label>
                                             <textarea name="description" class="form-control"></textarea>
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Field Type <span class="text-danger">*</span></label>
                                             <select name="input_field"  class="select2 form-control" required>
                                                 <option value="">Select Field</option>
                                                 <option value="input">Input</option>
                                                 <option value="dropdown">Dropdown</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                                <div class="mb-3">
                                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                                <select name="status" class="select2 form-control" required>
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                                </select>
                                     </div>
                                </div>

                                </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary">Save</button>
                             </div>

                         </div>
                     </div>
                 </form>



             </div>
         </div>
     </div>

     <div class="modal fade" id="edit_companies">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Edit Activity</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="editactivityForm" method="POST" enctype="multipart/form-data">
                     @csrf
                     @method('post')

                     <input type="hidden" name="id" id="edit_id">
                     <input type="hidden" id="mode" value="edit">

                     <div class="tab-content">
                         <div class="tab-pane fade show active">
                             <div class="modal-body pb-0">
                                 <div class="row">




                                     {{-- REPRESENTATIVE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Employee <span
                                                     class="text-danger">*</span></label>
                                             <select name="user_id" id="edit_employee" class="select2 form-control"
                                                 required>
                                                 <option value="">Select Employee</option>
                                                 @foreach ($employees as $employee)
                                                 <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>
                                     {{-- LEAD / CLIENT --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Related To</label>
                                             <input type="text" name="related_to" id="edit_related_to" class="form-control">
                                         </div>
                                     </div>
                                     {{-- REMARKS --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Description</label>
                                             <textarea name="description"  id="edit_description" class="form-control"></textarea>
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Field Type <span class="text-danger">*</span></label>
                                             <select name="input_field" id="edit_input_field" class="select2 form-control" required>
                                                 <option value="">Select Field</option>
                                                 <option value="input">Input</option>
                                                 <option value="dropdown">Dropdown</option>
                                             </select>
                                         </div>
                                     </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status <span class="text-danger">*</span></label>
                                            <select name="status" id="edit_status" class="select2 form-control" required>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-light me-2"
                                     data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary">Update</button>
                             </div>

                         </div>
                     </div>
                 </form>



             </div>
         </div>
     </div>

     @include('footer')
     <script>
     $(document).ready(function() {

       
         // 🚀 Submit Form via AJAX
         $('#activityForm').on('submit', function(e) {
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

    $(document).on('click', '.editActivityBtn', function () {
    let id = $(this).data('id');

    $.ajax({
        url: "{{ route('task-activity.edit', ':id') }}".replace(':id', id),
        type: 'GET',
        success: function (response) {

            if (response.status === true) {

                let data = response.data; // 🔥 IMPORTANT

                $('#edit_id').val(data.id);
                $('#edit_employee').val(data.user_id).trigger('change');
                $('#edit_related_to').val(data.related_to);
                $('#edit_description').val(data.description);
                $('#edit_input_field').val(data.input_field).trigger('change');
                $('#edit_status').val(data.status).trigger('change');
            }
        },
        error: function () {
            Swal.fire("Error!", "Unable to fetch activity data.", "error");
        }
    });
});


     </script>

     <script>
   
     $("#editactivityForm").submit(function(e) {
         e.preventDefault();

         let id = $("#edit_id").val();

         $.ajax({
             url: "{{ route('task-activity.update', ':id') }}".replace(':id', id),
             type: "POST",
             data: $(this).serialize(),
             headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             },
             success: function(response) {
                 Swal.fire("Updated!", "Activity updated successfully!", "success");
                 $("#edit_companies").modal("hide");
                 location.reload();
             },
             error: function() {
                 Swal.fire("Error!", "Something went wrong.", "error");
             }
         });
     });
     </script>
    