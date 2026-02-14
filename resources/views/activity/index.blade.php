 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
<!--hi -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Activity</h2>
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
                                 <a href="{{ route('activities.export.excel') }}" class="dropdown-item rounded-1">
                                     <i class="ti ti-file-type-xls me-1"></i> Export as Excel
                                 </a>
                             </li>

                         </ul>
                     </div>
                 </div>
                 <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_companies"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         Activity</a>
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
                 <h5>Activity List</h5>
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
                                 <th>Date</th>
                                 <th>Representative</th>
                                 <th>Client(N/E/G)</th>
                                 <th>Related To</th>
                                 <th>Mode Of Contact</th>
                                 <th>Reference</th>
                                 <th>Client / Lead</th>
                                 <th>Contact Person</th>
                                 <th>HP#</th>
                                 <th>Meeting Area</th>
                                 <th>Location</th>
                                 <th>Accompanied</th>
                                 <th>Name Card</th>
                                 <th>Actions</th>
                             </tr>
                         </thead>

                         <tbody>
                             @foreach($activity as $item)
                             <tr>
                                 <!-- Date -->
                                 <td>{{ $item->formatted_date }}</td>

                                 <!-- Representative -->
                                 <td>{{ $item->employees->username ?? '-' }}</td>
                                 <td>{{ ucfirst($item->type ?? '-') }}</td>

                                 <!-- Related To -->
                                 <td>
                                     <!--  @php
                                     $related = '-';
                                     if ($item->type === 'new') {
                                     $related = $item->relatedto ?? '-';
                                     } elseif ($item->type === 'existing') {
                                     $related = $item->exrelatedto ?? '-';
                                     } elseif ($item->type === 'general') {
                                     $related = $item->generalrelatedto ?? '-';
                                     } 
                                     @endphp -->
                                     {{ ucfirst(str_replace('_', ' ', $item->relatedto)) }}
                                 </td>

                                 <!-- Mode Of Contact -->
                                 <!-- MODE OF CONTACT -->
                                 <td>
                                     @php
                                     $modeLabel = '-';

                                     if ($item->modeofcontact) {
                                     $modes = [
                                     'direct_visit' => 'Direct Visit',
                                     'phone_call' => 'Phone Call',
                                     'whatsapp' => 'Whatsapp',
                                     ];

                                     $modeLabel = $modes[$item->modeofcontact] ?? ucfirst(str_replace('_', ' ',
                                     $item->modeofcontact));
                                     }
                                     @endphp

                                     {{ $modeLabel }}
                                 </td>
                                 <td>
                                     @if($item->type === 'existing' || $item->type === 'general')
                                     {{ $item->contacts->reference ?? '-' }}
                                     @else
                                     {{ $item->reference ?? '-' }}
                                     @endif
                                 </td>

                                 <td>
                                     @if($item->type === 'existing' || $item->type === 'general')
                                     {{ $item->company->name ?? '-' }}
                                     @else
                                     {{ $item->lead_client ?? '-' }}
                                     @endif
                                 </td>
                                 <!-- Contact Person -->
                                 <td>
                                     @if($item->type === 'existing' || $item->type === 'general')
                                     {{ $item->contacts->contact_person ?? '-' }}
                                     @else
                                     {{ $item->contact_person ?? '-' }}
                                     @endif
                                 </td>
                                 <td>
                                     @if($item->type === 'existing' || $item->type === 'general')
                                     {{ $item->contacts->hp_no ?? '-' }}
                                     @else
                                     {{ $item->phone ?? '-' }}
                                     @endif
                                 </td>

                                 <td>
                                     @php
                                     $area = '-';

                                     if ($item->type === 'new' || $item->type === 'existing') {

                                     if ($item->meeting_area === 'others' && $item->other_meeting_area) {
                                     $area = 'Others (' . $item->other_meeting_area . ')';
                                     } else {
                                     $areaMap = [
                                     'client_office' => 'Client Office',
                                     'project_site' => 'Project Site',
                                     'coffee_shop' => 'Coffee Shop',
                                     ];
                                     $area = $areaMap[$item->meeting_area] ?? '-';
                                     }

                                     } elseif ($item->type === 'general') {

                                     if ($item->gmeeting_area === 'others' && $item->other_meeting_area) {
                                     $area = 'Others (' . $item->other_meeting_area . ')';
                                     } else {
                                     $areaMap = [
                                     'coffee_shop' => 'Coffee Shop',
                                     ];
                                     $area = $areaMap[$item->gmeeting_area] ?? '-';
                                     }
                                     }
                                     @endphp

                                     {{ $area }}
                                 </td>

                                 <!-- Location -->
                                 <td>{{ $item->location ?? '-' }}</td>

                                 <!-- Accompanied -->
                                 <td>
                                     @if($item->type !== 'general')
                                     {{ $item->accompanied ?? '-' }}
                                     @else
                                     -
                                     @endif
                                 </td>

                                 <!-- Name Card -->
                                 <td>
                                     @if($item->type !== 'general' && $item->namecard)
                                     <img src="{{ asset('storage/namecards/'.$item->namecard) }}" alt="Name Card"
                                         width="80" height="60" style="object-fit: cover; border-radius: 4px;">
                                     @else
                                     -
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

                                         <a href="#" data-bs-toggle="modal" data-bs-target="#delete_modal"
                                             data-id="{{ $item->id }}">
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
                 <form id="activityForm" action="{{ route('rep-activity.store') }}" method="POST"
                     enctype="multipart/form-data">
                     @csrf

                     <div class="tab-content">
                         <div class="tab-pane fade show active">
                             <div class="modal-body pb-0">
                                 <div class="row">



                                     {{-- DATE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Date <span class="text-danger">*</span></label>
                                             <input type="text" name="date" class="form-control datetimepicker"
                                                 required>
                                         </div>
                                     </div>

                                     {{-- REPRESENTATIVE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Representative <span
                                                     class="text-danger">*</span></label>
                                             <select name="representative" class="form-control" id="representative"
                                                 required>
                                                 <option value="">Select </option>
                                                 @foreach ($employees as $employee)
                                                 <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>
                                     {{-- TYPE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Type <span class="text-danger">*</span></label>
                                             <select name="type" id="activityType" class="form-control" required>
                                                 <option value="">Select Type</option>
                                                 <option value="new">New</option>
                                                 <option value="existing">Existing</option>
                                                 <option value="general">General</option>
                                             </select>
                                         </div>
                                     </div>
                                     {{-- PROJECT TYPE --}}
                                     <div class="col-md-6" id="newrelatedto">
                                         <div class="mb-3">
                                             <label class="form-label">Project Type <span
                                                     class="text-danger">*</span></label>
                                             <select name="relatedto" class="form-control">
                                                 <option value="">Select</option>
                                                 <option value="supplier_work">Supplier Work</option>
                                                 <option value="own_project">Own Project</option>
                                                 <option value="anchorage">Anchorage</option>
                                                 <option value="pcm">PCM</option>
                                             </select>
                                         </div>
                                     </div>




                                     {{-- LEAD / CLIENT --}}
                                     <div class="col-md-6" id="leadClientInput">
                                         <div class="mb-3">
                                             <label class="form-label">Lead / Client Name</label>
                                             <input type="text" name="lead_client" class="form-control">
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="leadClientSelect">
                                         <div class="mb-3">
                                             <label class="form-label">Client</label>
                                             <select name="client_id" class="form-control">
                                                 <option value="">Select </option>
                                                 @foreach ($companies as $client)
                                                 <option value="{{ $client->id }}">{{ $client->name }}
                                                 </option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>

                                     {{-- CONTACT PERSON --}}
                                     <div class="col-md-6" id="contactPersonField">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <input type="text" name="contact_person" class="form-control">
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="leadContactSelect">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <select name="contact_id" class="form-control" id="contact_id">
                                                 <option value="">Select Client</option>

                                             </select>
                                         </div>
                                     </div>
                                     {{-- PHONE --}}
                                     <div class="col-md-6" id="phoneField">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone #</label>
                                             <input type="text" name="phone" class="form-control" id="phone">
                                         </div>
                                     </div>
                                     {{-- NAME CARD --}}
                                     <div class="col-md-6" id="nameCardInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Name Card</label>
                                             <input type="file" name="namecard" class="form-control">
                                         </div>
                                     </div>
                                     {{-- MODE OF CONTACT --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Mode of Contact <span
                                                     class="text-danger">*</span></label>
                                             <select name="modeofcontact" class="form-control" required>
                                                 <option value="">Select</option>
                                                 <option value="direct_visit">Direct Visit</option>
                                                 <option value="phone_call">Phone Call</option>
                                                 <option value="whatsapp">Whatsapp</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="purposeDiv">
                                         <div class="mb-3">
                                             <label class="form-label">
                                                 Purpose of the Meeting / Contact <span class="text-danger">*</span>
                                             </label>
                                             <select name="purpose" id="meetingPurpose" class="form-control">
                                                 <option value="">Select Purpose</option>
                                             </select>
                                         </div>
                                     </div>

                                     {{-- MEETING AREA --}}
                                     <div class="col-md-6" id="meetingAreaField">
                                         <div class="mb-3">
                                             <label class="form-label">Meeting Area</label>
                                             <select name="meeting_area" id="meeting_area" class="form-control">
                                                 <option value="">Select</option>
                                                 <option value="client_office">Client Office</option>
                                                 <option value="project_site">Project Site</option>
                                                 <option value="coffee_shop">Coffee Shop</option>
                                                 <option value="others">Others</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="gmeetingAreaField">
                                         <div class="mb-3">
                                             <label class="form-label">Meeting Area</label>
                                             <select name="gmeeting_area" id="gmeeting_area" class="form-control">
                                                 <option value="">Select</option>
                                                 <option value="coffee_shop">Coffee Shop</option>
                                                 <option value="others">Others</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="otherMeetingAreaContainer" style="display:none;">
                                         <div class="mb-3">
                                             <label class="form-label">Specify Meeting Area</label>
                                             <input type="text" name="other_meeting_area" class="form-control"
                                                 placeholder="Enter meeting area">
                                         </div>
                                     </div>
                                     {{-- LOCATION --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Location</label>
                                             <input type="text" name="location" class="form-control">
                                         </div>
                                     </div>

                                     {{-- REFERENCE --}}
                                     <div class="col-md-6" id="referenceInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Reference</label>
                                             <input type="text" name="reference" id="referenceInput"
                                                 class="form-control">
                                         </div>
                                     </div>

                                     {{-- ACCOMPANIED --}}
                                     <div class="col-md-6" id="accomapaniedInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Accompanied <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="accompanied" class="form-control">
                                         </div>
                                     </div>


                                     {{-- REMARKS --}}
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Remarks</label>
                                             <textarea name="remarks" class="form-control"></textarea>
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
                         <h4 class="modal-title me-2">Edit Company</h4><span></span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="editactivityForm" method="POST" enctype="multipart/form-data">
                     @csrf
                     @method('PUT')

                     <input type="hidden" name="id" id="edit_id">
                     <input type="hidden" id="mode" value="edit">

                     <div class="tab-content">
                         <div class="tab-pane fade show active">
                             <div class="modal-body pb-0">
                                 <div class="row">



                                     {{-- DATE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Date <span class="text-danger">*</span></label>
                                             <input type="text" name="date" id="edit_date"
                                                 class="form-control datetimepicker" required>
                                         </div>
                                     </div>

                                     {{-- REPRESENTATIVE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Representative <span
                                                     class="text-danger">*</span></label>
                                             <select name="representative" id="edit_representative" class="form-control"
                                                 required>
                                                 <option value="">Select Employee</option>
                                                 @foreach ($employees as $employee)
                                                 <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>
                                     {{-- TYPE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Type <span class="text-danger">*</span></label>
                                             <select name="type" id="edit_activityType" class="form-control" required>
                                                 <option value="">Select Type</option>
                                                 <option value="new">New</option>
                                                 <option value="existing">Existing</option>
                                                 <option value="general">General</option>
                                             </select>
                                         </div>
                                     </div>

                                     {{-- RELATED TO (NEW / EXISTING / GENERAL) --}}
                                     <div class="col-md-6" id="edit_newrelatedto">
                                         <div class="mb-3">
                                             <label class="form-label">Project Type <span
                                                     class="text-danger">*</span></label>
                                             <select name="relatedto" class="form-control" id="edit_relatedto">
                                                 <option value="">Select</option>
                                                 <option value="supplier_work">Supplier Work</option>
                                                 <option value="own_project">Own Project</option>
                                                 <option value="anchorage">Anchorage</option>
                                                 <option value="pcm">PCM</option>
                                             </select>
                                         </div>
                                     </div>





                                     {{-- LEAD / CLIENT --}}
                                     <div class="col-md-6" id="edit_leadClientInput">
                                         <div class="mb-3">
                                             <label class="form-label">Lead / Client Name</label>
                                             <input type="text" name="lead_client" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6" id="edit_leadClientSelect">
                                         <div class="mb-3">
                                             <label class="form-label">Client</label>
                                             <select name="client_id" id="edit_client_id" class="form-control">
                                                 <option value="">Select Client</option>
                                                 @foreach ($companies as $client)
                                                 <option value="{{ $client->id }}">{{ $client->name }}</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>

                                     {{-- CONTACT PERSON --}}
                                     <div class="col-md-6" id="edit_contactPersonField">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <input type="text" name="contact_person" class="form-control">
                                         </div>
                                     </div>

                                     <div class="col-md-6" id="edit_leadContactSelect">
                                         <div class="mb-3">
                                             <label class="form-label">Contact Person</label>
                                             <select name="contact_id" class="form-control" id="edit_contact_id">
                                                 <option value="">Select Client</option>

                                             </select>
                                         </div>
                                     </div>

                                     {{-- PHONE --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone #</label>
                                             <input type="text" name="phone" id="edit_phone" class="form-control">
                                         </div>
                                     </div>

                                     {{-- NAME CARD --}}
                                     <div class="col-md-6" id="edit_nameCardInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Name Card</label>
                                             <input type="file" name="namecard" class="form-control">
                                             <div class="mt-2">
                                                 <img id="edit_namecard_preview" src="" width="80"
                                                     style="display:none;border-radius:4px;">
                                             </div>
                                         </div>
                                     </div>

                                     {{-- MODE OF CONTACT --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Mode of Contact <span
                                                     class="text-danger">*</span></label>
                                             <select name="modeofcontact" class="form-control" id="edit_modeofcontact"
                                                 required>
                                                 <option value="">Select</option>
                                                 <option value="direct_visit">Direct Visit</option>
                                                 <option value="phone_call">Phone Call</option>
                                                 <option value="whatsapp">Whatsapp</option>
                                             </select>
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="edit_purposeDiv">
                                         <div class="mb-3">
                                             <label class="form-label">
                                                 Purpose of the Meeting / Contact <span class="text-danger">*</span>
                                             </label>
                                             <select name="purpose" id="edit_meetingPurpose" class="form-control">
                                                 <option value="">Select Purpose</option>
                                             </select>
                                         </div>
                                     </div>
                                     {{-- MEETING AREA --}}
                                     <div class="col-md-6" id="edit_meetingAreaField">
                                         <div class="mb-3">
                                             <label class="form-label">Meeting Area</label>
                                             <select name="meeting_area" id="edit_meeting_area" class="form-control">
                                                 <option value="">Select</option>
                                                 <option value="client_office">Client Office</option>
                                                 <option value="project_site">Project Site</option>
                                                 <option value="coffee_shop">Coffee Shop</option>
                                                 <option value="others">Others</option>
                                             </select>
                                         </div>
                                     </div>

                                     <div class="col-md-6" id="edit_gmeetingAreaField">
                                         <div class="mb-3">
                                             <label class="form-label">Meeting Area</label>
                                             <select name="gmeeting_area" id="edit_gmeeting_area" class="form-control">
                                                 <option value="">Select</option>
                                                 <option value="coffee_shop">Coffee Shop</option>
                                                 <option value="others">Others</option>
                                             </select>
                                         </div>
                                     </div>

                                     <div class="col-md-6" id="edit_otherMeetingAreaContainer" style="display:none;">
                                         <div class="mb-3">
                                             <label class="form-label">Specify Meeting Area</label>
                                             <input type="text" name="other_meeting_area" class="form-control"
                                                 placeholder="Enter meeting area">
                                         </div>
                                     </div>
                                     <div class="col-md-6" id="edit_referenceInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Reference</label>
                                             <input type="text" name="reference" id="edit_reference"
                                                 class="form-control">
                                         </div>
                                     </div>

                                     {{-- LOCATION --}}
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Location</label>
                                             <input type="text" name="location" id="edit_location" class="form-control">
                                         </div>
                                     </div>

                                     {{-- ACCOMPANIED --}}
                                     <div class="col-md-6" id="edit_accompaniedInputDiv">
                                         <div class="mb-3">
                                             <label class="form-label">Accompanied <span
                                                     class="text-danger">*</span></label>
                                             <input type="text" name="accompanied" id="edit_accompanied"
                                                 class="form-control">
                                         </div>
                                     </div>



                                     {{-- REMARKS --}}
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Remarks</label>
                                             <textarea name="remarks" class="form-control"></textarea>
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
             reader.onload = (e) => $('#profilePreview').attr('src', e.target.result);
             reader.readAsDataURL(this.files[0]);
         });

         // ❌ Cancel image
         $('#cancelImage').on('click', function() {
             $('#profile_image').val('');
             $('#profilePreview').attr('src', '');
         });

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

     $(document).on('click', '.editActivityBtn', function() {
         let id = $(this).data('id');

         $.ajax({
             url: "{{ route('rep-activity.edit', ':id') }}".replace(':id', id),
             type: 'GET',
             success: function(data) {

                 /* =========================
                    BASIC FIELDS
                 ========================= */
                 $('#edit_id').val(data.id);

                 $('#edit_date').val(data.date_formatted);
                 $('#edit_representative').val(data.representative).trigger('change');
                 $('#edit_modeofcontact').val(data.modeofcontact).trigger('change');

                 $('#edit_phone').val(data.phone);
                 $('#edit_location').val(data.location);
                 $('#edit_accompanied').val(data.accompanied);
                 $('#edit_reference').val(data.reference);
                 $('textarea[name="remarks"]').val(data.remarks);

                 /* =========================
                    NAME CARD PREVIEW
                 ========================= */
                 if (data.namecard) {
                     $("#edit_namecard_preview")
                         .attr("src", "../storage/app/public/namecards/" + data.namecard)
                         .show();
                 } else {
                     $("#edit_namecard_preview").hide();
                 }

                 /* =========================
                    SET TYPE (NO TRIGGER)
                 ========================= */
                 $('#edit_activityType').val(data.type);

                 /* =========================
                    SET CLIENT (WAIT UNTIL OPTIONS EXIST)
                 ========================= */
                 $('#edit_client_id').val(data.client_id);


                 /* =========================
                    LOAD CONTACTS AFTER CLIENT
                 ========================= */
                 setTimeout(function() {
                     loadContacts(data.client_id, data.contact_id);
                 }, 300);

                 /* =========================
                    LOAD PURPOSE
                 ========================= */
                 loadEditPurpose(data.type, data.purpose);

                 /* =========================
                    RESET CONDITIONAL FIELDS
                 ========================= */
                 $('#edit_leadClientInput, #edit_leadClientSelect, #edit_contactPersonField, #edit_leadContactSelect, #edit_meetingAreaField, #edit_gmeetingAreaField, #edit_otherMeetingAreaContainer')
                     .hide();

                 $('#edit_otherMeetingAreaContainer input').val('');

                 $('#edit_relatedto').val(data.relatedto).trigger('change');
                 $('#edit_newrelatedto').show();
                 /* =========================
                    TYPE BASED DISPLAY
                 ========================= */
                 if (data.type === 'new') {

                     $('#edit_leadClientInput').show();
                     $('#edit_leadClientInput input[name="lead_client"]').val(data.lead_client);
                     $('#edit_meetingAreaField').show();
                     $('#edit_referenceInputDiv').show();
                     $('#edit_nameCardInputDiv').show();

                     $('#edit_meeting_area').val(
                         ['client_office', 'project_site', 'coffee_shop'].includes(data
                             .meeting_area) ?
                         data.meeting_area :
                         'others'
                     );

                 } else if (data.type === 'existing') {

                     $('#edit_leadClientSelect').show();
                     $('#edit_leadContactSelect').show();
                     $('#edit_meetingAreaField').show();
                     $('#edit_nameCardInputDiv').hide();
                     $('#edit_referenceInputDiv').show();

                     $('#edit_meeting_area').val(
                         ['client_office', 'project_site', 'coffee_shop'].includes(data
                             .meeting_area) ?
                         data.meeting_area :
                         'others'
                     );

                 } else if (data.type === 'general') {

                     $('#edit_gmeetingAreaField').show();
                     $('#edit_leadClientSelect').hide();
                     $('#edit_contactPersonField').show();
                     $('#edit_leadContactSelect').hide();
                     $('#edit_referenceInputDiv').hide();
                     $('#edit_nameCardInputDiv').hide();
                     $('#edit_accompaniedInputDiv').hide();

                     $('#edit_gmeeting_area').val(
                         data.meeting_area === 'coffee_shop' ? 'coffee_shop' : 'others'
                     );
                 }

                 /* =========================
                    OTHER MEETING AREA
                 ========================= */
                 if (
                     data.meeting_area &&
                     !['client_office', 'project_site', 'coffee_shop'].includes(data.meeting_area)
                 ) {
                     $('#edit_otherMeetingAreaContainer').show();
                     $('#edit_otherMeetingAreaContainer input[name="other_meeting_area"]')
                         .val(data.other_meeting_area);
                 }
             },
             error: function() {
                 Swal.fire("Error!", "Unable to fetch activity data.", "error");
             }
         });
     });

     // Show/hide Other Meeting Area input on change
     $('#edit_meeting_area, #edit_gmeeting_area').on('change', function() {
         const val = $(this).val();
         if (val === 'others') {
             $('#edit_otherMeetingAreaContainer').show();
         } else {
             $('#edit_otherMeetingAreaContainer').hide();
             $('#edit_otherMeetingAreaContainer input[name="other_meeting_area"]').val('');
         }
     });

     function loadEditPurpose(type, selectedPurpose = '') {
         let purposeSelect = $('#edit_meetingPurpose');

         purposeSelect.empty().append('<option value="">Select Purpose</option>');

         let purposes = {
             new: [
                 'New Order',
                 'Quotation'
             ],
             existing: [
                 'New Order',
                 'Quotation',
                 'Payment Followup',
                 'Time Card followup',
                 'SIC attended',
                 'Accommodation',
                 'Certificate/Permit',
                 'Any Other'
             ],
             general: [
                 'Interview new Worker'
             ]
         };

         if (purposes[type]) {
             $('#edit_purposeDiv').show();

             purposes[type].forEach(function(item) {
                 purposeSelect.append(`<option value="${item}">${item}</option>`);
             });

             // ✅ SET SELECTED VALUE IN EDIT
             if (selectedPurpose) {
                 purposeSelect.val(selectedPurpose);
             }
         } else {
             $('#edit_purposeDiv').hide();
         }
     }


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
     $("#editactivityForm").submit(function(e) {
         e.preventDefault();

         let id = $("#edit_id").val();

         $.ajax({
             url: "{{ route('rep-activity.update', ':id') }}".replace(':id', id),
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
     <style>
     #leadClientInput,
     #leadClientSelect,
     #leadContactSelect,
     #gmeetingAreaField,
     #otherMeetingAreaContainer {
         display: none;
     }
     </style>
     <script>
     document.getElementById('activityType').addEventListener('change', function() {
         const type = this.value;

         const inputField = document.getElementById('leadClientInput');
         const selectField = document.getElementById('leadClientSelect');
         const leadContactSelect = document.getElementById('leadContactSelect');
         const contactPersonField = document.getElementById('contactPersonField');
         const newrelatedto = document.getElementById('newrelatedto');
         const accomapaniedInputDiv = document.getElementById('accomapaniedInputDiv');
         const nameCardInputDiv = document.getElementById('nameCardInputDiv');
         const meetingAreaField = document.getElementById('meetingAreaField');
         const gmeetingAreaField = document.getElementById('gmeetingAreaField');
         // Hide both first
         inputField.style.display = 'none';
         selectField.style.display = 'none';
         leadContactSelect.style.display = 'none';

         // Clear values to avoid wrong submit
         inputField.querySelector('input').value = '';
         selectField.querySelector('select').value = '';
         leadContactSelect.querySelector('select').value = '';

         if (type === 'new') {
             inputField.style.display = 'block';
             newrelatedto.style.display = 'block';
             meetingAreaField.style.display = 'block';
             gmeetingAreaField.style.display = 'none';
             nameCardInputDiv.style.display = 'block';

         }

         if (type === 'existing') {
             selectField.style.display = 'block';
             leadContactSelect.style.display = 'block';
             contactPersonField.style.display = 'none';
             nameCardInputDiv.style.display = 'none';
             meetingAreaField.style.display = 'block';
             gmeetingAreaField.style.display = 'none';


         }
         if (type === 'general') {
             selectField.style.display = 'none';
             contactPersonField.style.display = 'block';
             newrelatedto.style.display = 'block';
             nameCardInputDiv.style.display = 'none';
             accomapaniedInputDiv.style.display = 'none';
             meetingAreaField.style.display = 'none';
             gmeetingAreaField.style.display = 'block';
             leadContactSelect.style.display = 'none';


         }
         let purposeSelect = $('#meetingPurpose');

         purposeSelect.empty().append('<option value="">Select Purpose</option>');

         let purposes = {
             new: [
                 'New Order',
                 'Quotation'
             ],
             existing: [
                 'New Order',
                 'Quotation',
                 'Payment Followup',
                 'Time Card followup',
                 'SIC attended',
                 'Accommodation',
                 'Certificate/Permit',
                 'Any Other'
             ],
             general: [
                 'Interview new Worker'
             ]
         };

         if (purposes[type]) {

             purposes[type].forEach(function(item) {
                 purposeSelect.append(
                     `<option value="${item}">${item}</option>`
                 );
             });
         } else {
             $('#purposeDiv').hide();
         }

         // general → both hidden
     });
     </script>
     <script>
     $(document).ready(function() {

         $('select[name="contact_id"]').on('change', function() {


             const contactId = $(this).val();
             const type = $('#activityType').val();

             // If not EXISTING → clear & stop
             if (type !== 'existing') {
                 $('#referenceInput')
                     .val('')
                     .prop('readonly', false);
                 $('#phone')
                     .val('')
                     .prop('readonly', false);
                 return;
             }

             // If EXISTING but no rep → stop
             if (!contactId) {
                 $('#referenceInput')
                     .val('')
                     .prop('readonly', false);
                 $('#phone')
                     .val('')
                     .prop('readonly', false);
                 return;
             }

             let url = "{{ route('contact.reference', ':id') }}";
             url = url.replace(':id', contactId);

             $.ajax({
                 url: url,
                 type: 'GET',
                 success: function(response) {
                     if (response.status && response.data) {
                         console.log(response.data);
                         console.log('reference', response.data.reference);
                         var reference = response.data.reference;
                         $('#referenceInput')
                             .val(reference)
                             .prop('readonly', true);

                         $('#phone')
                             .val(response.data.hp_no)
                             .prop('readonly', true);

                     } else {
                         $('#referenceInput')
                             .val('')
                             .prop('readonly', false);
                         $('#phone')
                             .val('')
                             .prop('readonly', false);
                     }
                 },
                 error: function() {
                     $('#referenceInput')
                         .val('')
                         .prop('readonly', false);
                     $('#phone')
                         .val('')
                         .prop('readonly', false);
                 }
             });
         });
         $('select[name="client_id"]').on('change', function() {
             loadContacts($(this).val());
         });


     });

     function loadContacts(clientID, selectedContactID = null) {

         // ✅ Detect EDIT mode
         const isEdit = $('#edit_id').val();
         console.log('isEdit:', isEdit);
         let contactDropdown = isEdit ? $('#edit_contact_id') : $('#contact_id');
         console.log('contactDropdown:', contactDropdown);

         contactDropdown.html('<option value="">Loading...</option>');

         if (!clientID) {
             contactDropdown.html('<option value="">Select Contact Person</option>');
             return;
         }

         let url = "{{ route('contact.list', ':id') }}".replace(':id', clientID);

         $.ajax({
             url: url,
             type: 'GET',
             success: function(response) {

                 contactDropdown.empty();
                 contactDropdown.append('<option value="">Select Contact Person</option>');

                 if (response.status && response.data.length > 0) {
                     $.each(response.data, function(key, contact) {
                         contactDropdown.append(
                             `<option value="${contact.id}">${contact.contact_person}</option>`
                         );
                     });

                     // ✅ Set selected contact ONLY in EDIT
                     if (isEdit && selectedContactID) {
                         contactDropdown.val(selectedContactID).trigger('change');
                     }

                 } else {
                     contactDropdown.append('<option value="">No Contacts Found</option>');
                 }
             },
             error: function() {
                 contactDropdown.html('<option value="">Error loading contacts</option>');
             }
         });
     }


     document.getElementById('meeting_area').addEventListener('change', function() {
         const otherContainer = document.getElementById('otherMeetingAreaContainer');
         if (this.value === 'others') {
             otherContainer.style.display = 'block';
         } else {
             otherContainer.style.display = 'none';
             // Clear value to avoid wrong submission
             otherContainer.querySelector('input').value = '';
         }
     });
     document.getElementById('gmeeting_area').addEventListener('change', function() {
         const otherContainer = document.getElementById('otherMeetingAreaContainer');
         if (this.value === 'others') {
             otherContainer.style.display = 'block';
         } else {
             otherContainer.style.display = 'none';
             // Clear value to avoid wrong submission
             otherContainer.querySelector('input').value = '';
         }
     });
     // Edit Type change handler
     $('#edit_activityType').on('change', function() {
         const type = $(this).val();

         // Hide all conditional sections first
         $('#edit_newrelatedto, #edit_leadClientInput, #edit_leadClientSelect, #edit_contactPersonField, #edit_leadContactSelect, #edit_meetingAreaField, #edit_gmeetingAreaField, #edit_otherMeetingAreaContainer')
             .hide();
         $('#edit_otherMeetingAreaContainer input').val('');

         // Reset all input/select values
         $('#edit_relatedto').val('');
         $('#edit_leadClientInput input[name="lead_client"]').val('');
         $('#edit_leadClientSelect select').val('');
         $('#edit_leadContactSelect select').val('');
         $('#edit_meeting_area').val('');
         $('#edit_gmeeting_area').val('');
         $('#edit_otherMeetingAreaContainer input').val('');
         loadEditPurpose(type);

         // Show relevant fields based on type
         if (type === 'new') {
             $('#edit_newrelatedto').show();
             $('#edit_leadClientInput').show();
             $('#edit_contactPersonField').show();
             $('#edit_meetingAreaField').show();
             $('#edit_nameCardInputDiv').show();
             $('#edit_referenceInputDiv').show();


         } else if (type === 'existing') {
             $('#edit_newrelatedto').show();
             $('#edit_leadClientSelect').show();
             $('#edit_leadContactSelect').show();
             $('#edit_meetingAreaField').show();
             $('#edit_nameCardInputDiv').hide();
             $('#edit_referenceInputDiv').show();

         } else if (type === 'general') {
             $('#edit_newrelatedto').show();
             $('#edit_gmeetingAreaField').show();
             $('#edit_leadClientSelect').hide(); // For general client select
             $('#edit_leadContactSelect').hide();
             $('#edit_contactPersonField').show();
             $('#edit_nameCardInputDiv').hide();
             $('#edit_accompaniedInputDiv').hide();
             $('#edit_referenceInputDiv').hide();


         }
     });

     // Edit Meeting Area -> Others logic
     $('#edit_meeting_area, #edit_gmeeting_area').on('change', function() {
         const val = $(this).val();
         if (val === 'others') {
             $('#edit_otherMeetingAreaContainer').show();
         } else {
             $('#edit_otherMeetingAreaContainer').hide();
             $('#edit_otherMeetingAreaContainer input[name="other_meeting_area"]').val('');
         }
     });
     $('#edit_representative').on('change', function() {

         const repId = $(this).val();
         const type = $('#edit_activityType').val();

         // If NOT existing → clear & editable
         if (type !== 'existing' || !repId) {
             $('#edit_reference').val('').prop('readonly', false);
             return;
         }

         let url = "{{ route('rep.reference', ':id') }}".replace(':id', repId);

         $.ajax({
             url: url,
             type: 'GET',
             success: function(res) {
                 if (res.reference) {
                     $('#edit_reference')
                         .val(res.reference)
                         .prop('readonly', true);
                 } else {
                     $('#edit_reference')
                         .val('')
                         .prop('readonly', false);
                 }
             },
             error: function() {
                 $('#edit_reference')
                     .val('')
                     .prop('readonly', false);
             }
         });
     });
     </script>