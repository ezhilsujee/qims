 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Contact </h2>
                 <!-- <nav>
                     <ol class="breadcrumb mb-0">
                        
                         <li class="breadcrumb-item">
                             companies
                         </li>
                         <li class="breadcrumb-item active" aria-current="page">companies List</li>
                     </ol>
                 </nav> -->
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 <!-- <div class="me-2 mb-2">
                     <div class="d-flex align-items-center border bg-white rounded p-1 me-2 icon-list">
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/companiess.html"
                             class="btn btn-icon btn-sm active bg-primary text-white me-1"><i
                                 class="ti ti-list-tree"></i></a>
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/companiess-grid.html"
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
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_contact"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         Contact</a>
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
                                 <p class="fs-12 fw-medium mb-1 text-truncate">Total companies</p>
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
                 <h5>Contact List</h5>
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
                         <thead>
                             <tr>
                                 <th>Company Name</th>
                                 <th>Contact Person</th>
                                 <th>Designation</th>
                                 <th>HP No</th>
                                 <th>Phone No</th>
                                 <th>Email</th>
                                 <th>Representative</th>
                                 <th>Reference</th>
                                 <th>Visiting Card</th>
                                 <th>Actions</th>
                             </tr>
                         </thead>

                         <tbody>
                             @foreach($contacts as $contact)
                             <tr>
                                 <td>{{ $contact->company->name ?? '-' }}</td> <!-- assuming relation to Company -->
                                 <td>{{ $contact->contact_person ?? '-' }}</td>
                                 <td>{{ $contact->designation ?? '-' }}</td>
                                 <td>{{ $contact->hp_no }}</td>
                                 <td>{{ $contact->phone_no ?? '-' }}</td>
                                 <td>{{ $contact->email ?? '-' }}</td>
                                 <td>{{ $contact->employee->username ?? '-' }}</td>
                                 <td>{{ $contact->reference ?? '-' }}</td>

                                 <td>
                                     @if($contact->visiting_card)
                                     <a href="{{ asset('storage/app/public/' . $contact->visiting_card) }}"
                                         target="_blank">
                                         <img src="{{ asset('../storage/app/public/' . $contact->visiting_card) }}"
                                             alt="Visiting Card" width="80" height="50">
                                     </a>

                                     @else
                                     -
                                     @endif
                                 </td>


                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <a href="javascript:void(0);" class="me-2 editContactBtn"
                                             data-bs-toggle="modal" data-bs-target="#edit_contact"
                                             data-id="{{ $contact->id }}">
                                             <i class="ti ti-edit"></i>
                                         </a>

                                         <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                             data-id="{{ $contact->id }}">
                                             <i class="ti ti-trash"></i>
                                         </a>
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
     <div class="modal fade" id="add_contact">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Add New Contact</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="addContactForm" method="POST" enctype="multipart/form-data">
                     @csrf

                     <div class="tab-content" id="myTabContent">
                         <div class="tab-pane fade show active" id="basic-info">

                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Visiting Card -->
                                     <div class="col-md-12">
                                         <div
                                             class="d-flex align-items-center flex-wrap bg-light w-100 rounded p-3 mb-4">

                                             <!-- CIRCLE PREVIEW AREA -->
                                             <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2"
                                                 id="visiting_card_preview_circle">
                                                 <i class="ti ti-photo text-gray-2 fs-16"></i>
                                             </div>

                                             <div class="profile-upload">
                                                 <h6 class="mb-1">Visiting Card Image</h6>
                                                 <p class="fs-12">Image should be below 4 MB</p>

                                                 <div class="profile-uploader d-flex align-items-center">
                                                     <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                         Upload
                                                         <input type="file" class="form-control" name="visiting_card"
                                                             id="visiting_card_input">
                                                     </div>
                                                     <a href="javascript:void(0);" class="btn btn-light btn-sm"
                                                         id="cancel_visiting_card">Cancel</a>
                                                 </div>

                                                 <div id="visiting_card_preview" class="mt-2"></div>

                                             </div>
                                         </div>

                                     </div>

                                     <!-- Company -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Name <span
                                                     class="text-danger">*</span></label>

                                             <select class="form-control" name="company_id" id="company_id" required>
                                                 <option value="">Select</option>
                                                 @foreach($companies as $company)
                                                 <option value="{{ $company->id }}">{{ $company->name }}</option>
                                                 @endforeach
                                             </select>

                                         </div>
                                     </div>

                                     <!-- Contact Person -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <input type="text" class="form-control" name="contact_person">
                                         </div>
                                     </div>

                                     <!-- Designation -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Designation</label>
                                             <input type="text" class="form-control" name="designation">
                                         </div>
                                     </div>

                                     <!-- Hand Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone Number <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" class="form-control" name="hp_no" required>
                                         </div>
                                     </div>

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Phone Number</label>
                                             <input type="text" class="form-control" name="phone_no">
                                         </div>
                                     </div>

                                     <!-- Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Email</label>
                                             <input type="email" class="form-control" name="email">
                                         </div>
                                     </div>

                                     <!-- Rep Name -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Representative Name <span
                                                     class="text-danger">*</span></label>

                                             <select class="form-control" name="rep_name" required>
                                                 <option value="">Select</option>
                                                 @foreach($employees as $emp)
                                                 <option value="{{ $emp->id }}">{{ $emp->username }}</option>
                                                 @endforeach
                                             </select>


                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Reference</label>
                                             <input type="text" class="form-control" name="reference">
                                         </div>
                                     </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-light me-2"
                                     data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary">Save</button>
                             </div>

                         </div>
                     </div>

                 </form>

             </div>
         </div>
     </div>

     <div class="modal fade" id="edit_contact">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Edit Contact</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="editContactForm" method="POST" enctype="multipart/form-data">
                     @csrf
                     <input type="hidden" id="edit_contact_id" name="contact_id">

                     <div class="tab-content" id="myTabContent">
                         <div class="tab-pane fade show active" id="basic-info">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Visiting Card -->
                                     <div class="col-md-12">
                                         <div
                                             class="d-flex align-items-center flex-wrap bg-light w-100 rounded p-3 mb-4">

                                             <!-- Preview Circle -->
                                             <div
                                                 class="visiting_card_circle d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2">
                                                 <i class="ti ti-photo text-gray-2 fs-16"></i>
                                             </div>


                                             <div class="profile-upload">
                                                 <h6 class="mb-1">Visiting Card Image</h6>
                                                 <p class="fs-12">Image should be below 4 MB</p>

                                                 <div class="profile-uploader d-flex align-items-center">
                                                     <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                         Upload
                                                         <input type="file" class="form-control" name="visiting_card"
                                                             id="visiting_card_inpu">
                                                     </div>
                                                     <a href="javascript:void(0);" class="btn btn-light btn-sm"
                                                         id="cancel_visiting_car">Cancel</a>
                                                 </div>

                                                 <!-- Not needed now, but keeping it in case -->
                                                 <div id="visiting_card_previe" class="mt-2"></div>

                                             </div>
                                         </div>

                                     </div>

                                     <!-- Company -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Name <span
                                                     class="text-danger">*</span></label>
                                             <select class="form-control" name="company_id" id="edit_company_id"
                                                 required>
                                                 <option value="">Select</option>
                                                 @foreach($companies as $company)
                                                 <option value="{{ $company->id }}">{{ $company->name }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Contact Person -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <input type="text" class="form-control" name="contact_person"
                                                 id="edit_contact_person">
                                         </div>
                                     </div>

                                     <!-- Designation -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Designation</label>
                                             <input type="text" class="form-control" name="designation"
                                                 id="edit_designation">
                                         </div>
                                     </div>

                                     <!-- Hand Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone Number <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" class="form-control" name="hp_no" id="edit_hp_no"
                                                 required>
                                         </div>
                                     </div>

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Phone Number</label>
                                             <input type="text" class="form-control" name="phone_no" id="edit_phone_no">
                                         </div>
                                     </div>

                                     <!-- Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Email</label>
                                             <input type="email" class="form-control" name="email" id="edit_email">
                                         </div>
                                     </div>

                                     <!-- Rep Name -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Representative Name <span
                                                     class="text-danger">*</span></label>
                                             <select class="form-control" name="rep_name" id="edit_rep_name" required>
                                                 <option value="">Select</option>
                                                 @foreach($employees as $emp)
                                                 <option value="{{ $emp->id }}">{{ $emp->username }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>
                                      <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Reference</label>
                                             <input type="text" class="form-control" name="reference" id="edit_reference">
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

         // 👀 Preview profile image
         $('#profile_image').on('change', function() {
             let reader = new FileReader();
             reader.onload = (e) => $('#profilePreview').attr('src',
                 e.target.result);
             reader.readAsDataURL(this.files[0]);
         });

         // ❌ Cancel image
         $('#cancelImage').on('click', function() {
             $('#profile_image').val('');
             $('#profilePreview').attr('src', '');
         });

         // 🚀 Submit Form via AJAX
         $("#addContactForm").submit(function(e) {
             e.preventDefault();

             $.ajax({
                 url: "{{ route('contacts.store') }}",
                 type: "POST",
                 data: $(this).serialize(),
                 success: function(response) {
                     Swal.fire("Success",
                         "Contact added successfully!",
                         "success");
                     $("#add_contact").modal("hide");
                     location.reload();
                 },
                 error: function(xhr) {
                     Swal.fire("Error",
                         "Please fill required fields",
                         "error");
                 }
             });
         });

     });
     // Load contact into Edit Modal
     $(document).on('click', '.editContactBtn', function() {
         var contactId = $(this).data('id');

         var editUrl = "{{ route('contacts.edit', ':id') }}"; // :id placeholder
         editUrl = editUrl.replace(':id', contactId);

         $.get(editUrl, function(contact) {
             $('#edit_contact_id').val(contact.id);
             $('#edit_company_id').val(contact.company_id);
             $('#edit_contact_person').val(contact.contact_person);
             $('#edit_designation').val(contact.designation);
             $('#edit_hp_no').val(contact.hp_no);
             $('#edit_phone_no').val(contact.phone_no);
             $('#edit_email').val(contact.email);
            $('#edit_reference').val(contact.reference);
             $('#edit_rep_name').val(contact.rep_name);
             if (contact.visiting_card) {
                 // Prepend /storage/ to the path so it works in the browser
                 let visitingCardUrl = '../storage/app/public/' + contact.visiting_card;

                 $('.visiting_card_circle').html(
                     '<img src="' + visitingCardUrl + '" width="100">'
                 );
             } else {
                 $('.visiting_card_circle').html('');
             }


             $('#edit_contact').modal('show');
         });
     });

     // Submit Edit Form via AJAX using named route
     $('#editContactForm').on('submit', function(e) {
         e.preventDefault();

         var contactId = $('#edit_contact_id').val();
         var formData = new FormData(this);

         var updateUrl = "{{ route('contacts.update', ':id') }}"; // placeholder
         updateUrl = updateUrl.replace(':id', contactId);

         $.ajax({
             url: updateUrl,
             method: 'POST',
             data: formData,
             processData: false,
             contentType: false,
             success: function(response) {
                 if (response.status === 'success') {
                     $('#edit_contact').modal('hide');

                     Swal.fire({
                         title: 'Updated!',
                         text: 'Contact updated successfully.',
                         icon: 'success',
                         confirmButtonText: 'OK'
                     }).then(() => location.reload());
                 }
             },
             error: function(xhr) {
                 let errors = xhr.responseJSON.errors;
                 let errorMsg = '';
                 $.each(errors, function(key, value) {
                     errorMsg += value + '\n';
                 });

                 Swal.fire('Error', errorMsg, 'error');
             }
         });


     });
     // Show preview on file select
     $('#visiting_card_input').on('change', function(event) {
         var input = event.target;
         var circleDiv = $('#visiting_card_preview_circle');

         if (input.files && input.files[0]) {
             var reader = new FileReader();
             reader.onload = function(e) {
                 // Replace icon with the image
                 circleDiv.html(
                     '<img src="' + e.target.result +
                     '" class="w-100 h-100 rounded-circle" style="object-fit: cover;">'
                 );
             }
             reader.readAsDataURL(input.files[0]);
         }
     });

     // Cancel — remove preview and show icon again
     $('#cancel_visiting_card').on('click', function() {
         $('#visiting_card_input').val('');
         $('#visiting_card_preview_circle').html(
             '<i class="ti ti-photo text-gray-2 fs-16"></i>'
         );
     });


     $(document).on('change', '#visiting_card_inpu', function(e) {
    var input = this;
    var wrapper = $(this).closest('.d-flex.align-items-center.flex-wrap');
    var circleDiv = wrapper.find('.visiting_card_circle');

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(event) {
            circleDiv.html(
                '<img src="' + event.target.result +
                '" class="w-100 h-100 rounded-circle" style="object-fit: cover;">'
            );
        };
        reader.readAsDataURL(input.files[0]);
    }
});
$(document).on('click', '#cancel_visiting_car', function() {
    var wrapper = $(this).closest('.d-flex.align-items-center.flex-wrap');
    var circleDiv = wrapper.find('.visiting_card_circle');

    $('#visiting_card_inpu').val('');
    circleDiv.html('<i class="ti ti-photo text-gray-2 fs-16"></i>');
});

     </script>