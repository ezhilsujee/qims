 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Company</h2>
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
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_companies"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         Company</a>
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
                 <h5>Company List</h5>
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
                                 <th>Name</th>
                                 <th>Code</th>
                                 <th>Email</th>
                                 <th>HP No</th>
                                 <th>Website</th>
                                 <th>Industry</th>
                                 <th>Source</th>
                                 <th>Address</th>
                                 <th>Country</th>
                                 <th>Postal Code</th>
                                 <th>GST & UEN</th>
                                 <th></th>
                             </tr>
                         </thead>

                         <tbody>
                             @foreach($companies as $company)
                             <tr>
                                 <td>{{ $company->name }}</td>
                                 <td>{{ $company->code }}</td>
                                 <td>{{ $company->email }}</td>
                                 <td>{{ $company->hp_no }}</td>
                                 <td>{{ $company->website }}</td>
                                 <td>{{ $company->industry }}</td>
                                 <td>{{ $company->source }}</td>
                                 <td>{{ $company->address }}</td>
                                 <td>{{ $company->country }}</td>
                                 <td>{{ $company->postal_code }}</td>
                                 <td>{{ $company->reference }}</td>

                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <a href="javascript:void(0);" class="me-2 editCompanyBtn"
                                             data-bs-toggle="modal" data-bs-target="#edit_companies"
                                             data-id="{{ $company->id }}">
                                             <i class="ti ti-edit"></i>
                                         </a>

                                         <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                             data-id="{{ $company->id }}"><i class="ti ti-trash"></i></a>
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
                         <h4 class="modal-title me-2">Add New companies</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="companiesForm" action="{{ route('mcompanies.store') }}" method="POST"
                     enctype="multipart/form-data">
                     @csrf

                     <div class="tab-content" id="myTabContent">

                         <!-- BASIC INFO TAB -->
                         <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Company Name -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Name <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="name" class="form-control" required>
                                         </div>
                                     </div>

                                     <!-- Company Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Email Id</label>
                                             <input type="text" name="email" class="form-control">
                                         </div>
                                     </div>

                                     <!-- Company HP No -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company HP No<span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="hp_no" class="form-control" required>
                                         </div>
                                     </div>

                                     <!-- Website -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Website</label>
                                             <input type="text" name="website" class="form-control">
                                         </div>
                                     </div>

                                     <!-- Industry -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Industry <span
                                                     class="text-danger">*</span></label>
                                             <select name="industry" class="select" required>
                                                 <option>Select</option>
                                                 <option>Construction Industry</option>
                                                 <option>Marine Industry</option>
                                                 <option>Information Technology</option>
                                                 <option>Singapore Employment Agency</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Source -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Source <span class="text-danger">*</span>
                                             </label>
                                             <select name="source" class="select" required>
                                                 <option>Select</option>
                                                 <option>Phone Calls</option>
                                                 <option>Social Media</option>
                                                 <option>Refferal Sites</option>
                                                 <option>Web Analytics</option>
                                                 <option>Previous Purchase</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Address -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Address <span
                                                     class="text-danger">*</span></label>
                                             <textarea name="address" class="form-control" rows="4" required></textarea>
                                         </div>
                                     </div>

                                     <!-- Country -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Country <span
                                                     class="text-danger">*</span></label>
                                             <select name="country" class="select">
                                                 <option value="Singapore" selected>Singapore</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Postal Code -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Postal Code <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="postal_code" class="form-control" required>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">GST & UEN No</label>
                                             <input type="text" name="reference" class="form-control">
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

                         <!-- SOCIAL PROFILE TAB -->
                         <div class="tab-pane fade" id="social-profile" role="tabpanel">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Facebook</label>
                                             <input type="text" name="facebook" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Twitter</label>
                                             <input type="text" name="twitter" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">LinkedIn</label>
                                             <input type="text" name="linkedin" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Skype</label>
                                             <input type="text" name="skype" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Whatsapp</label>
                                             <input type="text" name="whatsapp" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Instagram</label>
                                             <input type="text" name="instagram" class="form-control">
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

     <div class="modal fade" id="edit_companies">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Edit Company</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="editCompaniesForm" method="POST">
                     @csrf
                     @method('PUT')

                     <input type="hidden" id="edit_id" name="id">

                     <div class="tab-content" id="editTabContent">

                         <!-- BASIC INFO TAB -->
                         <div class="tab-pane fade show active" id="edit-basic-info" role="tabpanel">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Company Name -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Name <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="name" id="edit_name" class="form-control"
                                                 required>
                                         </div>
                                     </div>

                                     <!-- Company Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company Email Id</label>
                                             <input type="text" name="email" id="edit_email" class="form-control">
                                         </div>
                                     </div>

                                     <!-- Company HP No -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Company HP No <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="hp_no" id="edit_hp_no" class="form-control"
                                                 required>
                                         </div>
                                     </div>

                                     <!-- Website -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Website</label>
                                             <input type="text" name="website" id="edit_website" class="form-control">
                                         </div>
                                     </div>

                                     <!-- Industry -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Industry <span
                                                     class="text-danger">*</span></label>
                                             <select name="industry" id="edit_industry" class="select" required>
                                                 <option value="">Select</option>
                                                 <option value="Construction Industry">Construction Industry</option>
                                                 <option value="Marine Industry">Marine Industry</option>
                                                 <option value="Information Technology">Information Technology</option>
                                                 <option value="Singapore Employment Agency">Singapore Employment Agency</option>
                                             </select>

                                         </div>
                                     </div>

                                     <!-- Source -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Source <span class="text-danger">*</span></label>
                                             <select name="source" id="edit_source" class="select" required>
                                                 <option value="">Select</option>
                                                 <option value="Phone Call">Phone Call</option>
                                                 <option value="Social Media">Social Media</option>
                                                 <option value="Refferal Sites">Refferal Sites</option>
                                                 <option value="Web Analytics">Web Analytics</option>
                                                 <option value="Previous Purchase">Previous Purchase</option>
                                             </select>

                                         </div>
                                     </div>

                                     <!-- Address -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Address <span
                                                     class="text-danger">*</span></label>
                                             <textarea name="address" id="edit_address" class="form-control" rows="4"
                                                 required></textarea>
                                         </div>
                                     </div>

                                     <!-- Country -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Country <span
                                                     class="text-danger">*</span></label>
                                             <select name="country" id="edit_country" class="select" required>
                                                 <option value="">Select Country</option>
                                                 <option value="Singapore"
                                                     {{ old('country', $company->country ?? 'Singapore') == 'Singapore' ? 'selected' : '' }}>
                                                     Singapore
                                                 </option>
                                             </select>



                                         </div>
                                     </div>

                                     <!-- Postal Code -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Postal Code <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="postal_code" id="edit_postal_code"
                                                 class="form-control" required>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">GST & UEN</label>
                                             <input type="text" name="reference" id="edit_reference"
                                                 class="form-control">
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

                         <!-- SOCIAL PROFILE TAB -->
                         <div class="tab-pane fade" id="edit-social-profile" role="tabpanel">
                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Facebook</label>
                                             <input type="text" name="facebook" id="edit_facebook" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Twitter</label>
                                             <input type="text" name="twitter" id="edit_twitter" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">LinkedIn</label>
                                             <input type="text" name="linkedin" id="edit_linkedin" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Skype</label>
                                             <input type="text" name="skype" id="edit_skype" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Whatsapp</label>
                                             <input type="text" name="whatsapp" id="edit_whatsapp" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Instagram</label>
                                             <input type="text" name="instagram" id="edit_instagram"
                                                 class="form-control">
                                         </div>
                                     </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-light me-2"
                                     data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary editCompanyBtn">Update</button>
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
             reader.onload = (e) => $('#profilePreview').attr('src', e.target.result);
             reader.readAsDataURL(this.files[0]);
         });

         // ❌ Cancel image
         $('#cancelImage').on('click', function() {
             $('#profile_image').val('');
             $('#profilePreview').attr('src', '');
         });

         // 🚀 Submit Form via AJAX
         $('#companiesForm').on('submit', function(e) {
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

     $(document).on('click', '.editCompanyBtn', function() {
         let id = $(this).data('id');

         $.ajax({
             url: "{{ route('mcompanies.edit', ':id') }}".replace(':id', id),

             type: 'GET',
             success: function(data) {
                 $('#edit_id').val(data.id);
                 $('#edit_name').val(data.name);
                 $('#edit_email').val(data.email);
                 $('#edit_hp_no').val(data.hp_no);
                 $('#edit_website').val(data.website);
                 $('#edit_industry').val(data.industry).trigger('change');
                 $('#edit_source').val(data.source).trigger('change');

                 $('#edit_address').val(data.address);
                 $('#edit_country').val(data.country);
                 $('#edit_postal_code').val(data.postal_code);
                 $('#edit_code').val(data.code);
                 $('#edit_reference').val(data.reference);

                 // If image:
                 if (data.profile_image) {
                     $("#edit_profilePreview").attr("src", "/storage/" + data.profile_image);
                 }
             }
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
                     $('#designation').empty().append(
                         '<option value="">Select Designation</option>');
                     $.each(data, function(key, value) {
                         $('#designation').append('<option value="' + value.id + '">' +
                             value.name + '</option>');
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

         // 🔁 When company changes, auto-get next companies ID
         $('#company').on('change', function() {
             let companyId = $(this).val();
             let companiesInput = $('input[name="companies_id"]');
             companiesInput.val(''); // Clear current value

             if (companyId) {
                 $.ajax({
                     url: "{{ url('companiess/next-id') }}/" + companyId,
                     type: 'GET',
                     success: function(response) {
                         if (response.next_id) {
                             companiesInput.val(response.next_id);
                         }
                     },
                     error: function() {
                         Swal.fire({
                             icon: 'error',
                             title: 'Error',
                             text: 'Could not fetch companies ID. Please try again.'
                         });
                     }
                 });
             }
         });

     });
     $("#editCompaniesForm").submit(function(e) {
         e.preventDefault();

         let id = $("#edit_id").val();

         $.ajax({
             url: "{{ route('mcompanies.update', ':id') }}".replace(':id', id),
             type: "POST",
             data: $(this).serialize(),
             headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
             },
             success: function(response) {
                 Swal.fire("Updated!", "Company updated successfully!", "success");
                 $("#edit_companies").modal("hide");
                 location.reload();
             },
             error: function() {
                 Swal.fire("Error!", "Something went wrong.", "error");
             }
         });
     });
     </script>