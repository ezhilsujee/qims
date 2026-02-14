 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Quotation</h2>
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
                         Quotation</a>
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
                 <h5>Quotation List</h5>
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
                                 <th>Representative</th>
                                 <!-- <th></th> -->
                                 <th>Client Company Name</th>
                                 <th>Quotatio Type</th>
                                 <th>Quotation No.</th>
                                 <th>Quotation Date</th>
                                 <th>Validity Date</th>
                                 <th>Amount</th>
                                 <th>Status</th>
                                 <th></th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($quotations as $quotation)
                             @php
                             $status = strtolower($quotation->status ?? '');
                             $statusClass = 'badge-soft-warning';
                             if($status == 'accepted') $statusClass = 'badge-success';
                             elseif($status == 'declined') $statusClass = 'badge-soft-danger';
                             elseif($status == 'sent') $statusClass = 'badge-soft-purple';
                             @endphp
                             <tr>
                                 <td>
                                     <div class="form-check form-check-md">
                                         <input class="form-check-input" type="checkbox" value="{{ $quotation->id }}">
                                     </div>
                                 </td>

                                 <!-- {{-- Client Name --}}
                                 <td>
                                     @if($quotation->contacts)
                                     <div class="d-flex align-items-center file-name-icon">
                                         <a href="#" class="avatar avatar-md avatar-rounded">
                                             <img src="{{ asset('../storage/app/public/' . ($quotation->contacts->visiting_card ?? 'default-avatar.jpg')) }}"
                                                 class="img-fluid" alt="img">
                                         </a>
                                         <div class="ms-2">
                                             <h6 class="fw-medium">{{ $quotation->contacts->contact_person }}</h6>
                                             <span class="d-block mt-1">
                                                 {{ $quotation->contacts->designation ?? '' }}
                                             </span>
                                         </div>
                                     </div>
                                     @else
                                     -
                                     @endif
                                 </td> -->

                                 {{-- employee --}}
                                 <td>{{ $quotation->employee ? $quotation->employee->username : '-' }}</td>


                                 {{-- Company Name --}}
                                 <td>{{ $quotation->company ? $quotation->company->name : '-' }}</td>

                                 {{-- quotation --}}
                                 <td>{{ $quotation->quotation_type ? $quotation->quotation_type : '-' }}</td>

                                 {{-- quotation --}}
                                 <td>{{ $quotation->quotation_no ? $quotation->quotation_no : '-' }}</td>

                                 {{-- Estimate Date --}}
                                 <td>{{ $quotation->estimate_date ? $quotation->estimate_date->format('d-m-Y') : '-' }}
                                 </td>

                                 {{-- Expiry Date --}}
                                 <td>{{ $quotation->expiry_date ? $quotation->expiry_date->format('d-m-Y') : '-' }}</td>

                                 {{-- Amount --}}
                                 @php
                                 $items = $quotation->items;
                                 $totalBasic = 0;
                                 $totalAmount = 0;

                                 foreach ($items as $item) {
                                 // Supplier Worker → has basic
                                 if (isset($item['basic']) && $item['basic'] > 0) {
                                 $totalBasic += (float)$item['basic'];
                                 }

                                 // Own Project → has amount
                                 if (isset($item['amount']) && $item['amount'] > 0) {
                                 $totalAmount += (float)$item['amount'];
                                 }
                                 }

                                 // If basic total is 0 → use amount total
                                 $finalTotal = $totalBasic > 0 ? $totalBasic : $totalAmount;
                                 @endphp

                                 <td>${{ number_format($finalTotal, 2) }}</td>


                                 {{-- Status --}}
                                 <td>
                                     <span class="badge {{ $statusClass }}">{{ $quotation->status ?? 'Pending' }}</span>
                                 </td>

                                 {{-- Actions --}}
                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <!-- Edit Button -->
                                         <a href="javascript:void(0);" class="me-2 edit-quotation-btn"
                                             data-id="{{ $quotation->id }}">
                                             <i class="ti ti-edit"></i>
                                         </a>

                                         <a href="{{ route('estimates.print', $quotation->id) }}"
                                             title="Print Estimate">
                                             <i class="ti ti-eye"></i>
                                         </a>

                                         <!-- <a href="javascript:void(0);" data-bs-toggle="modal"
                                             data-bs-target="#delete_modal_{{ $quotation->id }}">
                                             <i class="ti ti-trash"></i>
                                         </a>  -->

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
                     <h4 class="modal-title">Add New Quotation</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="addContactForm" method="POST" enctype="multipart/form-data">
                     @csrf

                     <div class="tab-content">

                         <div class="tab-pane fade show active">

                             <div class="modal-body pb-0">

                                 <div class="row">
                                     <!-- Quotation Type -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Quotation Type <span
                                                     class="text-danger">*</span></label>
                                             <select class="form-control" name="quotation_type" id="quotation_type"
                                                 required>
                                                 <option value="">Select</option>
                                                 <option value="Supply Worker">Supply Worker</option>
                                                 <option value="Own Project">Own Project</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Quotation Number -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Quotation Number</label>
                                             <input type="text" class="form-control" name="quotation_no"
                                                 id="quotation_no">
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
                                             <label class="form-label">Contact Person <span
                                                     class="text-danger">*</span></label>
                                             <select class="form-control" name="contact_id" id="contact_id" required>
                                                 <option value="">Select</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone</label>
                                             <input type="text" class="form-control" name="phone_no" id="phone_no">
                                         </div>
                                     </div>

                                     <!-- Email -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Email</label>
                                             <input type="email" class="form-control" name="email" id="email">
                                         </div>
                                     </div>

                                     <!-- Representative Name -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Representative Name <span
                                                     class="text-danger">*</span></label>
                                             <select class="form-control" name="rep_name" id="rep_name" required>
                                                 <option value="">Select</option>

                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone</label>
                                             <input type="text" class="form-control" name="phone_no1" id="phone_no1">
                                         </div>
                                     </div>

                                     <!-- Client Address -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Client Address</label>
                                             <textarea class="form-control" rows="3" name="client_address"
                                                 id="client_address"></textarea>
                                         </div>
                                     </div>

                                     <!-- Country -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Country <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" class="form-control" name="country" id="country"
                                                 readonly>
                                         </div>
                                     </div>

                                     <!-- Estimate Date -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Quotation Date</label>
                                             <input type="text" class="form-control datetimepicker"
                                                 name="estimate_date">
                                         </div>
                                     </div>

                                     <!-- Expiry Date -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Validity Date</label>
                                             <input type="text" class="form-control datetimepicker" name="expiry_date">
                                         </div>
                                     </div>
                                 </div>

                                 <h4 class="mb-2" id="supplier-item">Add Items</h4>

                                 <div class="border rounded p-3 mb-3" id="supplier-items-section">
                                     <div class="items-wrapper">

                                         <div class="add-estimate-info item-row">
                                             <div class="row align-items-end">

                                                 <div class="col-md-1">
                                                     <div class="mb-3">
                                                         <label class="form-label">S No</label>
                                                         <input type="text" class="form-control" name="items[0][sno]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-3">
                                                     <div class="mb-3">
                                                         <label class="form-label">Designation / Job Title</label>
                                                         <input type="text" class="form-control"
                                                             name="items[0][designation]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-4">
                                                     <div class="mb-3">
                                                         <label class="form-label">BASIC / Day 10 Hrs(Incl
                                                             Sunday/PH)</label>
                                                         <input type="text" class="form-control" name="items[0][basic]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-3">
                                                     <div class="mb-3">
                                                         <label class="form-label">Over Time (OT)</label>
                                                         <input type="text" class="form-control" name="items[0][ot]">
                                                     </div>
                                                 </div>

                                             </div>
                                         </div>

                                     </div>

                                     <a href="javascript:void(0);"
                                         class="add-more-estimate text-primary fw-medium d-flex align-items-center mt-2">
                                         <i class="ti ti-plus me-2"></i>Add New Item
                                     </a>

                                     <div class="col-md-12 mt-3">
                                         <div class="mb-3">
                                             <label class="form-label">Other Information</label>
                                             <textarea class="form-control" name="other_info" rows="3"></textarea>
                                         </div>
                                     </div>

                                 </div>

                                 <div class="border rounded p-3 mb-3" id="otherwork-items-section"
                                     style="display:none;">
                                     <div class="items-wrapper">
                                         <div class="col-md-12 mt-3">
                                             <div class="mb-3">
                                                 <label class="form-label">Project Title</label>
                                                 <textarea class="form-control" name="other_info" rows="3"></textarea>
                                             </div>
                                         </div>
                                         <h4 class="mb-2">Add Items</h4>
                                         <div class="add-estimate-info item-row">
                                             <div class="row align-items-end">

                                                 <div class="col-md-1">
                                                     <div class="mb-3">
                                                         <label class="form-label">S No</label>
                                                         <input type="text" class="form-control" name="items[0][sno]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-3">
                                                     <div class="mb-3">
                                                         <label class="form-label">Description of the work</label>
                                                         <input type="text" class="form-control"
                                                             name="items[0][description]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-1">
                                                     <div class="mb-3">
                                                         <label class="form-label">QTY</label>
                                                         <input type="text" class="form-control" name="items[0][qty]">
                                                     </div>
                                                 </div>

                                                 <div class="col-md-2">
                                                     <div class="mb-3">
                                                         <label class="form-label">UOM</label>
                                                         <input type="text" class="form-control" name="items[0][uom]">
                                                     </div>
                                                 </div>
                                                 <div class="col-md-2">
                                                     <div class="mb-3">
                                                         <label class="form-label">Unit Price</label>
                                                         <input type="text" class="form-control" name="items[0][unit]">
                                                     </div>
                                                 </div>
                                                 <div class="col-md-2">
                                                     <div class="mb-3">
                                                         <label class="form-label">Total Amount($)</label>
                                                         <input type="text" class="form-control"
                                                             name="items[0][amount]">
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>

                                     </div>

                                     <a href="javascript:void(0);"
                                         class="add-more-estimate text-primary fw-medium d-flex align-items-center mt-2">
                                         <i class="ti ti-plus me-2"></i>Add New Item
                                     </a>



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


     <!-- Edit Quotation Modal -->
     <div class="modal fade" id="edit_contact_modal">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Edit Quotation</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="editContactForm" method="POST" enctype="multipart/form-data">
                     @csrf
                     <input type="hidden" value="{{ $quotation->id }}" id="edit_id">

                     <div class="modal-body pb-0">
                         <div class="row">

                             <!-- Quotation Type -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Quotation Type <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="quotation_type"
                                         id="edit_quotation_type" readonly>
                                 </div>
                             </div>

                             <!-- Quotation Number -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Quotation Number</label>
                                     <input type="text" class="form-control" name="quotation_no" id="edit_quotation_no"
                                         readonly>
                                 </div>
                             </div>

                             <!-- Company -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="company_id" id="edit_company_id"
                                         readonly>

                                 </div>
                             </div>

                             <!-- Contact Person -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="contact_id" id="edit_contact_id"
                                         readonly>
                                 </div>
                             </div>

                             <!-- Phone -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Hand Phone</label>
                                     <input type="text" class="form-control" name="phone_no" id="edit_phone_no"
                                         readonly>
                                 </div>
                             </div>

                             <!-- Email -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Email</label>
                                     <input type="email" class="form-control" name="email" id="edit_email" readonly>
                                 </div>
                             </div>

                             <!-- Representative Name -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Representative Name <span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="rep_name" id="edit_rep_name"
                                         readonly>

                                 </div>
                             </div>

                             <!-- Rep Phone -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Hand Phone</label>
                                     <input type="text" class="form-control" name="phone_no1" id="edit_phone_no1"
                                         readonly>
                                 </div>
                             </div>

                             <!-- Client Address -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Client Address</label>
                                     <textarea class="form-control" rows="3" name="client_address"
                                         id="edit_client_address" readonly></textarea>
                                 </div>
                             </div>

                             <!-- Country -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Country <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="country" id="edit_country" readonly>
                                 </div>
                             </div>

                             <!-- Estimate Date -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Quotation Date</label>
                                     <input type="text" class="form-control datetimepicker" name="estimate_date"
                                         id="edit_estimate_date" readonly>
                                 </div>
                             </div>

                             <!-- Expiry Date -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Validity Date</label>
                                     <input type="text" class="form-control datetimepicker" name="expiry_date"
                                         id="edit_expiry_date" readonly>
                                 </div>
                             </div>

                         </div>

                         <h4 class="mb-2">Add Items</h4>
                         <div class="border rounded p-3 mb-3">
                             <div id="edit_items-wrapper">
                                 <!-- Dynamic header & items will be loaded by JS based on quotation_type -->
                             </div>

                             <a href="javascript:void(0);"
                                 class="edit-more-estimate text-primary fw-medium d-flex align-items-center mt-2">
                                 <i class="ti ti-plus me-2"></i>Add New Item
                             </a>

                             <div class="col-md-12 mt-3">
                                 <div class="mb-3">
                                     <label class="form-label">Other Information</label>
                                     <textarea class="form-control" name="other_info" id="edit_other_info"
                                         rows="3"></textarea>
                                 </div>
                             </div>
                         </div>

                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Update</button>
                     </div>
                 </form>

             </div>
         </div>
     </div>

     @include('footer')
     <script>
     // On click, load quotation data and show modal
     $(document).on('click', '.edit-quotation-btn', function() {
         let id = $(this).data('id');
         editQuotation(id); // This is the function I wrote earlier to load modal via AJAX
     });

     $(document).ready(function() {

         // Auto-generate quotation number
         let url = "{{ route('quotation.no') }}";

         $.get(url, function(res) {
             $("#quotation_no").val(res.quotation_no);
         });

         // When company changes -> load contacts + company details
         $("#company_id").on("change", function() {
             let id = $(this).val();

             $("#contact_id").html('<option value="">Loading...</option>');

             let url = "{{ route('company.details', ':id') }}";
             url = url.replace(':id', id);

             $.get(url, function(res) {

                 // Fill company address + country
                 $("textarea[name='client_address']").val(res.company.address);
                 $("input[name='country']").val(res.company.country);

                 // Fill contact list
                 let options = '<option value="">Select</option>';
                 res.contacts.forEach(function(c) {
                     options += `<option value="${c.id}">${c.contact_person}</option>`;
                 });

                 $("#contact_id").html(options);
             });
         });


         // When contact person changes -> load contact + rep details
         $("#contact_id").on("change", function() {
             let id = $(this).val();
             let url = "{{ route('contact.details', ':id') }}".replace(':id', id);

             $.get(url, function(res) {

                 // Fill contact fields
                 $("input[name='email']").val(res.email);
                 $("input[name='phone_no']").val(res.phone_no);

                 // Clear rep dropdown
                 $("#rep_name").empty().append('<option value="">Select</option>');

                 // Append employee as option if exists
                 if (res.employee) {
                     $("#rep_name").append(
                         `<option value="${res.employee.id}" selected>${res.employee.name}</option>`
                     );

                     // Fill rep phone
                     $("input[name='phone_no1']").val(res.employee.phone);
                 } else {
                     $("input[name='phone_no1']").val('');
                 }
             });
         });



     });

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
                 url: "{{ route('estimates.store') }}",
                 type: "POST",
                 data: $(this).serialize(),
                 success: function(response) {
                     Swal.fire("Success",
                         "Quotation added successfully!",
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
     // Routes with placeholder values (replace 'DUMMY' with actual later)
     let companyContactsUrlTemplate = "{{ route('company.contacts', 'DUMMY') }}";
     let contactShowUrlTemplate = "{{ route('contacts.show', 'DUMMY') }}";

     function editQuotation(id) {
         let url = "{{ url('estimates') }}/" + id + "/edit";

         $.get(url, function(res) {
             // Fill basic fields
             $('#edit_quotation_type').val(res.quotation_type).change();
             $('#edit_quotation_no').val(res.quotation_no);
             $('#edit_company_id').val(res.company.name);
             $('#edit_phone_no').val(res.phone_no);
             $('#edit_email').val(res.email);
             $('#edit_phone_no1').val(res.phone_no1);
             $('#edit_client_address').val(res.client_address);
             $('#edit_country').val(res.country);
             $('#edit_estimate_date').val(formatDateDMY(res.estimate_date));
             $('#edit_expiry_date').val(formatDateDMY(res.expiry_date));
             $('#edit_other_info').val(res.other_info);
             if (res.contacts && res.contacts.contact_person) {
                 $('#edit_contact_id').val(res.contacts.contact_person);
             }

             // Representative Name
             if (res.rep_name) {
                 // Assuming you have the rep name in res.rep_name or you may need to fetch
                 $('#edit_rep_name').val(res.employee.username || ''); // replace rep_name_name with actual name
             }
             // Clear previous items
             $('#edit_items-wrapper').empty();

             // Show sections based on quotation_type
             let htmlHeader = '';
             if (res.quotation_type === 'Own Project') {
                 htmlHeader = `
            <div class="row fw-bold mb-2">
                <div class="col-md-1">S No</div>
                <div class="col-md-3">Designation / Job Title</div>
                <div class="col-md-2">QTY</div>
                <div class="col-md-2">UOM</div>
                <div class="col-md-2">Unit Price</div>
                <div class="col-md-2">Amount ($)</div>
            </div>`;
             } else {
                 // Own Project
                 htmlHeader = `
            <div class="row fw-bold mb-2">
                <div class="col-md-1">S No</div>
                <div class="col-md-3">Designation / Job Title</div>
                <div class="col-md-4">BASIC / Day 10 Hrs(Incl Sunday/PH)</div>
                <div class="col-md-3">Over Time (OT)</div>
            </div>`;
             }

             $('#edit_items-wrapper').append(htmlHeader);

             // Load items dynamically
             if (res.items) {
                 res.items.forEach((item, index) => {
                     let deleteBtn = index > 0 ?
                         `<div class="col-md-1 mb-2 text-end">
                        <button type="button" class="btn btn-sm btn-danger delete-edit-row">
                            <i class="ti ti-trash"></i>
                        </button>
                       </div>` :
                         `<div class="col-md-1 mb-2"></div>`;

                     let htmlRow = '';
                     if (res.quotation_type === 'Own Project') {
                         htmlRow = `
                    <div class="item-row row align-items-end mb-2">
                        <div class="col-md-1"><input type="text" class="form-control" name="items[${index}][sno]" value="${item.sno}"></div>
                        <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][description]" value="${item.description}"></div>
                        <div class="col-md-1"><input type="text" class="form-control qty" name="items[${index}][qty]" value="${item.qty}"></div>
                        <div class="col-md-2"><input type="text" class="form-control" name="items[${index}][uom]" value="${item.uom}"></div>
                        <div class="col-md-2"><input type="text" class="form-control unit" name="items[${index}][unit]" value="${item.unit}"></div>
                        <div class="col-md-2"><input type="text" class="form-control amount" name="items[${index}][amount]" value="${item.amount}" readonly></div>
                        ${deleteBtn}
                    </div>`;
                     } else {
                         htmlRow = `
                    <div class="item-row row align-items-end mb-2">
                        <div class="col-md-1"><input type="text" class="form-control" name="items[${index}][sno]" value="${item.sno}"></div>
                        <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][designation]" value="${item.designation}"></div>
                        <div class="col-md-4"><input type="text" class="form-control" name="items[${index}][basic]" value="${item.basic}"></div>
                        <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][ot]" value="${item.ot}"></div>
                        ${deleteBtn}
                    </div>`;
                     }

                     $('#edit_items-wrapper').append(htmlRow);
                 });
             }

             // Show modal
             $('#edit_contact_modal').modal('show');

             // Auto calculate amount for Supplier type
             if (res.quotation_type === 'Own Project') {
                 $('#edit_items-wrapper').on('input', ".qty, .unit", function() {
                     let row = $(this).closest('.item-row');
                     let qty = parseFloat(row.find('.qty').val()) || 0;
                     let unit = parseFloat(row.find('.unit').val()) || 0;
                     row.find('.amount').val((qty * unit).toFixed(2));
                 });
             }

         });
     }



     //  // Update rep_name when contact changes
     //  $(document).on('change', '#edit_contact_id', function() {
     //      let contactId = $(this).val();
     //      if (!contactId) {
     //          $('#edit_rep_name').html('<option value="">Select</option>');
     //          return;
     //      }

     //      let url = contactShowUrlTemplate.replace('DUMMY', contactId);
     //      $.get(url, function(contact) {
     //          if (contact && contact.rep_name) {
     //              $('#edit_rep_name').html(
     //                  `<option value="${contact.id}" selected>${contact.rep_name}</option>`);
     //          } else {
     //              $('#edit_rep_name').html('<option value="">Select</option>');
     //          }
     //      });
     //  });

     function formatDateDMY(dateString) {
         let date = new Date(dateString);
         let day = ("0" + date.getDate()).slice(-2);
         let month = ("0" + (date.getMonth() + 1)).slice(-2);
         let year = date.getFullYear();
         return `${day}-${month}-${year}`;
     }
     // Show preview on file select
     $('#visiting_card_input').on('change', function(event) {
         var input = event.target;
         var previewDiv = $('#visiting_card_preview');

         if (input.files && input.files[0]) {
             var reader = new FileReader();
             reader.onload = function(e) {
                 previewDiv.html('<img src="' + e.target.result + '" width="100" class="rounded">');
             }
             reader.readAsDataURL(input.files[0]);
         } else {
             previewDiv.html('');
         }
     });

     // Cancel button to remove preview
     $('#cancel_visiting_card').on('click', function() {
         $('#visiting_card_input').val('');
         $('#visiting_card_preview').html('');
     });

     $('#visiting_card_inpu').on('change', function(event) {
         var input = event.target;
         var previewDiv = $('#visiting_card_previe');

         if (input.files && input.files[0]) {
             var reader = new FileReader();
             reader.onload = function(e) {
                 previewDiv.html('<img src="' + e.target.result + '" width="100" class="rounded">');
             }
             reader.readAsDataURL(input.files[0]);
         } else {
             previewDiv.html('');
         }
     });

     // Cancel button to remove preview
     $('#cancel_visiting_car').on('click', function() {
         $('#visiting_card_inpu').val('');
         $('#visiting_card_previe').html('');
     });
     </script>
     <script>
     let itemIndex = 1;

     $(document).on("click", ".add-more-estimate", function() {

         const type = $("#quotation_type").val();
         let newRow = "";

         // --------------------------
         // SUPPLIER WORKER SECTION
         // --------------------------
         if (type === "Supplier Worker") {
             newRow = `
        <div class="add-estimate-info item-row">
            <div class="row align-items-end">

                <div class="col-md-1">
                    <div class="mb-3">
                        <label class="form-label">S No</label>
                        <input type="text" class="form-control" name="items[${itemIndex}][sno]">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" class="form-control" name="items[${itemIndex}][designation]">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">BASIC / Day</label>
                        <input type="text" class="form-control" name="items[${itemIndex}][basic]">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">OT</label>
                        <input type="text" class="form-control" name="items[${itemIndex}][ot]">
                    </div>
                </div>

                <div class="col-md-1 text-end mb-3 delete-btn">
                    <button type="button" class="btn btn-sm btn-danger remove-row">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>

            </div>
        </div>`;
         }

         // --------------------------
         // OWN PROJECT SECTION
         // --------------------------
         if (type === "Own Project") {
             newRow = `
    <div class="add-estimate-info item-row">
        <div class="row align-items-end">

            <div class="col-md-1">
                <div class="mb-3">
                    <label class="form-label">S No</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][sno]">
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][description]">
                </div>
            </div>

            <div class="col-md-1">
                <div class="mb-3">
                    <label class="form-label">QTY</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][qty]">
                </div>
            </div>

            <div class="col-md-2">
                <div class="mb-3">
                    <label class="form-label">UOM</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][uom]">
                </div>
            </div>

            <div class="col-md-2">
                <div class="mb-3">
                    <label class="form-label">Unit Price</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][unit]">
                </div>
            </div>

            <div class="col-md-2">
                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <input type="text" class="form-control" name="items[${itemIndex}][amount]">
                </div>
            </div>

            <div class="col-md-1 text-end mb-3 delete-btn">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="ti ti-trash"></i>
                </button>
            </div>

        </div>
    </div>`;
         }

         // Append to the correct wrapper
         $(this).closest(".border").find(".items-wrapper").append(newRow);

         itemIndex++;
     });

     $(document).on("click", ".remove-row", function() {
         $(this).closest(".item-row").remove();
     });
     // Handle Add New Item in edit form
     // Delegated click event for Add New Item in edit modal
     $(document).on('click', '.edit-more-estimate', function() {
         let wrapper = $('#edit_items-wrapper');
         let index = wrapper.find('.item-row').length; // next index

         // Check quotation type
         let quotationType = $('#edit_quotation_type').val();

         let htmlRow = '';
         let deleteBtn = `<div class="col-md-1 mb-2 text-end">
                        <button type="button" class="btn btn-sm btn-danger delete-edit-row">
                            <i class="ti ti-trash"></i>
                        </button>
                     </div>`;

         if (quotationType === 'Own Project') {
             htmlRow = `
        <div class="item-row row align-items-end mb-2">
            <div class="col-md-1"><input type="text" class="form-control" name="items[${index}][sno]" value="${index + 1}"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][description]"></div>
            <div class="col-md-1"><input type="text" class="form-control qty" name="items[${index}][qty]"></div>
            <div class="col-md-2"><input type="text" class="form-control" name="items[${index}][uom]"></div>
            <div class="col-md-2"><input type="text" class="form-control unit" name="items[${index}][unit]"></div>
            <div class="col-md-2"><input type="text" class="form-control amount" name="items[${index}][amount]" readonly></div>
            ${deleteBtn}
        </div>`;
         } else {
             htmlRow = `
        <div class="item-row row align-items-end mb-2">
            <div class="col-md-1"><input type="text" class="form-control" name="items[${index}][sno]" value="${index + 1}"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][designation]"></div>
            <div class="col-md-4"><input type="text" class="form-control" name="items[${index}][basic]"></div>
            <div class="col-md-3"><input type="text" class="form-control" name="items[${index}][ot]"></div>
            ${deleteBtn}
        </div>`;
         }

         wrapper.append(htmlRow);
     });


     $('#editContactForm').on('submit', function(e) {
         e.preventDefault();

         let id = $('#edit_id').val(); // hidden input with estimate id
         let url = "{{ url('estimates') }}/" + id + "/update";

         $.ajax({
             url: url,
             type: "POST",
             data: new FormData(this),
             contentType: false,
             processData: false,
             success: function(res) {
                 if (res.status) {
                     Swal.fire({
                         icon: "success",
                         title: "Updated",
                         text: res.message,
                     });
                     $('#editModal').modal('hide');
                     location.reload();
                 }
             },
             error: function(xhr) {
                 Swal.fire({
                     icon: "error",
                     title: "Error",
                     text: "Something went wrong!"
                 });
             }
         });
     });
     </script>
     <script>
     document.getElementById("quotation_type").addEventListener("change", function() {
         const type = this.value;
         const supplierSection = document.getElementById("supplier-items-section");
         const supplierheading = document.getElementById("supplier-item");
         const Ownwork = document.getElementById("otherwork-items-section");

         if (type === "Own Project") {
             supplierSection.style.display = "none"; // hide
             supplierheading.style.display = "none";
             Ownwork.style.display = "block";
         } else {
             supplierSection.style.display = "block"; // show
             supplierheading.style.display = "block";
             Ownwork.style.display = "none";
         }
     });
     // Auto-calc amount when qty or unit price changes
     $(document).on("input", "input[name*='[qty]'], input[name*='[unit]'], input[name*='[unit_price]']", function() {
         let row = $(this).closest(".item-row");

         // qty field
         let qty = parseFloat(row.find("input[name*='[qty]']").val()) || 0;

         // unit price field (may be [unit] or [unit_price])
         let unit = parseFloat(
             row.find("input[name*='[unit]']").val() ||
             row.find("input[name*='[unit_price]']").val()
         ) || 0;

         // calculate
         let total = qty * unit;

         // write total into [amount]
         row.find("input[name*='[amount]']").val(total.toFixed(2));
     });
     $(document).on("input", ".qty-input, .price-input", function() {
         let row = $(this).closest(".item-row");
         let qty = parseFloat(row.find(".qty-input").val()) || 0;
         let price = parseFloat(row.find(".price-input").val()) || 0;

         row.find(".amount-input").val((qty * price).toFixed(2));
     });
     </script>