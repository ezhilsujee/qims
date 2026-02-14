 @include('header')

 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">
         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h6 class="fw-medium d-inline-flex align-items-center mb-3 mb-sm-0">
                     <a href="{{route('employee')}}">
                         <i class="ti ti-arrow-left me-2"></i>Employee Details</a>
                 </h6>
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                 <!-- <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_bank_satutory"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Bank &
                         Statutory</a>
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

         <div class="row">
             <div class="col-xl-4 theiaStickySidebar">
                 <div class="card card-bg-1">
                     <div class="card-body p-0">
                         <span class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                             <img src="{{ asset('storage/'.$employee->profile_image) }}" class="w-auto h-auto"
                                 alt="Img" />
                         </span>
                         <div class="text-center px-3 pb-3 border-bottom">

                             <!-- Employee Name + Verified Badge -->
                             <div class="mb-3">
                                 <h5 class="d-flex align-items-center justify-content-center mb-1">
                                     {{ $employee->first_name }} {{ $employee->last_name }}
                                     <i class="ti ti-discount-check-filled text-success ms-1"></i>
                                 </h5>

                                 <!-- Designation -->
                                 <span class="badge badge-soft-dark fw-medium me-2">
                                     <i class="ti ti-point-filled me-1"></i>
                                     {{ $employee->designation->name ?? 'Not Assigned' }}
                                 </span>

                                 <!-- Experience (Dynamic: Example: 10+ years) -->
                                 @php
                                 $expYears = \Carbon\Carbon::parse($employee->joining_date)->diffInYears(now());
                                 @endphp

                                 <span class="badge badge-soft-secondary fw-medium">
                                     {{ $expYears }}+ years of Experience
                                 </span>
                             </div>

                             <!-- EMPLOYEE DETAILS -->
                             <div>
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-id me-2"></i>Employee Id
                                     </span>
                                     <p class="text-dark">{{ $employee->employee_id }}</p>
                                 </div>

                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-star me-2"></i>Department
                                     </span>
                                     <p class="text-dark">{{ $employee->department->name ?? 'Not Assigned' }}</p>
                                 </div>

                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-calendar-check me-2"></i>Date Of Join
                                     </span>
                                     <p class="text-dark">
                                         {{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}
                                     </p>
                                 </div>

                                 <!-- Reporting To -->
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-calendar-check me-2"></i>Report Office
                                     </span>

                                     <div class="d-flex align-items-center">
                                         <!-- <span class="avatar avatar-sm avatar-rounded mx-1 me-2">
                                             <img src="{{ asset('storage/' . $employee->reporting_image) }}" alt="Img">
                                         </span> -->
                                         <p class="text-gray-9 mb-0">{{ $employee->reporting_to ?? 'Not Assigned' }}</p>
                                     </div>
                                 </div>

                                 <!-- Email -->
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-mail-check me-2"></i>Email
                                     </span>
                                     <a href="mailto:{{ $employee->email }}"
                                         class="text-info d-inline-flex align-items-center">
                                         {{ $employee->email }}
                                         <i class="ti ti-copy text-dark ms-2"></i>
                                     </a>
                                 </div>

                                 <!-- Phone -->
                                 <div class="d-flex align-items-center justify-content-between">
                                     <span class="d-inline-flex align-items-center">
                                         <i class="ti ti-phone me-2"></i>Hand Phone (S)
                                     </span>
                                     <p class="text-dark">{{ $employee->phone }}</p>
                                 </div>

                                 <!-- Buttons -->
                                 <div class="row gx-2 mt-3">
                                     <div class="col-6">
                                         <a href="#" class="btn btn-dark w-100" data-bs-toggle="modal"
                                             data-bs-target="#edit_employee">
                                             <i class="ti ti-edit me-1"></i>Edit Info
                                         </a>
                                     </div>
                                     <div class="col-6">
                                         <a href="#" class="btn btn-primary w-100">
                                             <i class="ti ti-message-heart me-1"></i>Message
                                         </a>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <h6>Basic information</h6>
                                 <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                     data-bs-target="#edit_employeebasic"><i class="ti ti-edit"></i></a>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-phone me-2"></i>
                                     Hand Phone (W)
                                 </span>
                                 <p class="text-dark">{{ optional($employee->basicDetails)->phone ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-gender-male me-2"></i>
                                     Gender
                                 </span>
                                 <p class="text-dark text-end">{{ optional($employee->basicDetails)->gender ?? '-' }}
                                 </p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-cake me-2"></i>
                                     Birthday
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ optional($employee->basicDetails)->dob ? \Carbon\Carbon::parse($employee->basicDetails->dob)->format('d M Y') : '-' }}
                                 </p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-droplet me-2"></i>
                                     Blood Group
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ optional($employee->basicDetails)->blood_group ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-flag me-2"></i>
                                     Nationality
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ optional($employee->basicDetails)->nationality ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-bookmark-plus me-2"></i>
                                     Religion
                                 </span>
                                 <p class="text-dark text-end">{{ optional($employee->basicDetails)->religion ?? '-' }}
                                 </p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-hotel-service me-2"></i>
                                     Marital Status
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ optional($employee->basicDetails)->marital_status ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-map-pin-check me-2"></i>
                                     Address
                                 </span>
                                 <p class="text-dark text-end">
                                     {!! optional($employee->basicDetails)->address ?
                                     nl2br(e($employee->basicDetails->address)) : '-' !!}
                                 </p>
                             </div>
                         </div>

                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <h6>Personal Information</h6>
                                 <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                     data-bs-target="#edit_personal"><i class="ti ti-edit"></i></a>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-id-badge me-2"></i>
                                     WP No
                                 </span>
                                 <p class="text-dark">{{ $employee->personalDetails->wp_no ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-id-badge me-2"></i>
                                     FIN
                                 </span>
                                 <p class="text-dark">{{ $employee->personalDetails->fin_no ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-calendar-x me-2"></i>
                                     Permit Start Date
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ $employee->personalDetails->permit_start_date ? \Carbon\Carbon::parse($employee->personalDetails->permit_start_date)->format('d M Y') : '-' }}
                                 </p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-calendar-x me-2"></i>
                                     Permit End Date
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ $employee->personalDetails->permit_end_date ? \Carbon\Carbon::parse($employee->personalDetails->permit_end_date)->format('d M Y') : '-' }}
                                 </p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-e-passport me-2"></i>
                                     Passport No
                                 </span>
                                 <p class="text-dark">{{ $employee->personalDetails->passport_no ?? '-' }}</p>
                             </div>

                             <div class="d-flex align-items-center justify-content-between mb-2">
                                 <span class="d-inline-flex align-items-center">
                                     <i class="ti ti-calendar-x me-2"></i>
                                     Passport Exp Date
                                 </span>
                                 <p class="text-dark text-end">
                                     {{ $employee->personalDetails->passport_expiry_date ? \Carbon\Carbon::parse($employee->personalDetails->passport_expiry_date)->format('d M Y') : '-' }}
                                 </p>
                             </div>
                         </div>

                     </div>
                 </div>
                 <div class="d-flex align-items-center justify-content-between mb-2">
                     <h6>Emergency Contact Number</h6>
                     <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                         data-bs-target="#edit_emergency"><i class="ti ti-edit"></i></a>
                 </div>
                 @php
                 $ec = $employee->emergencyContact;
                 @endphp

                 <div class="card">
                     <div class="card-body p-0">

                         <!-- PRIMARY CONTACT -->
                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between">
                                 <div>
                                     <span class="d-inline-flex align-items-center">
                                         Primary
                                     </span>

                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                         {{ optional($ec)->primary_name ?? 'No Name Added' }}

                                         @if(optional($ec)->primary_relationship)
                                         <span class="d-inline-flex mx-1">
                                             <i class="ti ti-point-filled text-danger"></i>
                                         </span>
                                         {{ optional($ec)->primary_relationship }}
                                         @endif
                                     </h6>
                                 </div>

                                 <p class="text-dark">
                                     {{ optional($ec)->primary_hand_phone ?? '-' }}
                                 </p>
                             </div>
                         </div>

                         <!-- SECONDARY CONTACT (SINGAPORE CONTACT 1 or HOME TOWN 1) -->
                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between">
                                 <div>
                                     <span class="d-inline-flex align-items-center">
                                         Secondary
                                     </span>

                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                         {{ optional($ec)->sg1_name ?? optional($ec)->ht1_name ?? 'No Name Added' }}

                                         @php
                                         $secondaryRelationship = optional($ec)->sg1_relationship ??
                                         optional($ec)->ht1_relationship;
                                         @endphp

                                         @if($secondaryRelationship)
                                         <span class="d-inline-flex mx-1">
                                             <i class="ti ti-point-filled text-danger"></i>
                                         </span>
                                         {{ $secondaryRelationship }}
                                         @endif
                                     </h6>
                                 </div>

                                 <p class="text-dark">
                                     {{ optional($ec)->sg1_hand_phone ?? optional($ec)->ht1_hand_phone ?? '-' }}
                                 </p>
                             </div>
                         </div>

                     </div>
                 </div>

                 <div class="d-flex align-items-center justify-content-between mb-2">
                     <h6>AGENT / REFERRAL DETAILS</h6>
                     <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                         data-bs-target="#AGENT_REFERRAL_DETAILS"><i class="ti ti-edit"></i></a>
                 </div>
                 <div class="card">
                     <div class="card-body p-0">

                         {{-- Agent Name --}}
                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between">
                                 <div>
                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                         Agent reference Name <br />
                                         Referred by Name
                                     </h6>
                                 </div>
                                 <p class="text-dark">
                                     {{ $employee->agent->agent_name ?? '—' }}
                                 </p>
                             </div>
                         </div>

                         {{-- Agent Phone --}}
                         <div class="p-3 border-bottom">
                             <div class="d-flex align-items-center justify-content-between">
                                 <div>
                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                         Agent / Referred by phone number
                                     </h6>
                                 </div>
                                 <p class="text-dark">
                                     {{ $employee->agent->agent_phone ?? '—' }}
                                 </p>
                             </div>
                         </div>

                     </div>
                 </div>

             </div>
             <div class="col-xl-8">
                 <div>
                     <div class="tab-content custom-accordion-items">
                         <div class="tab-pane active show" id="bottom-justified-tab1" role="tabpanel">
                             <div class="accordion accordions-items-seperate" id="accordionExample">
                                 <div class="accordion-item">
                                     <div class="accordion-header" id="headingOne">
                                         <div class="accordion-button">
                                             <div class="d-flex align-items-center flex-fill">
                                                 <h5>About Employee</h5>
                                                 <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal"
                                                     data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>
                                                 <a href="#" class="d-flex align-items-center collapsed collapse-arrow"
                                                     data-bs-toggle="collapse" data-bs-target="#primaryBorderOne"
                                                     aria-expanded="false" aria-controls="primaryBorderOne">
                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                 </a>
                                             </div>
                                         </div>
                                     </div>
                                     <div id="primaryBorderOne" class="accordion-collapse collapse show border-top"
                                         aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                         <div class="accordion-body mt-2">
                                             {{ $employee->about }}
                                         </div>
                                     </div>
                                 </div>

                                 <div class="accordion-item">
                                     <div class="accordion-header" id="headingTwo">
                                         <div class="accordion-button">
                                             <div class="d-flex align-items-center flex-fill">
                                                 <h5>Bank Information</h5>
                                                 <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal"
                                                     data-bs-target="#edit_bank"><i class="ti ti-edit"></i></a>
                                                 <a href="#" class="d-flex align-items-center collapsed collapse-arrow"
                                                     data-bs-toggle="collapse" data-bs-target="#primaryBorderTwo"
                                                     aria-expanded="false" aria-controls="primaryBorderTwo">
                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                 </a>
                                             </div>
                                         </div>
                                     </div>
                                     <div id="primaryBorderTwo" class="accordion-collapse collapse border-top"
                                         aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                         <div class="accordion-body">
                                             <div class="row">
                                                 <!-- Bank Name -->
                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         Bank Name
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->bankDetails->bank_name ?? 'N/A' }}
                                                     </h6>
                                                 </div>

                                                 <!-- Bank Account No -->
                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         Bank Account No
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->bankDetails->bank_account ?? 'N/A' }}
                                                     </h6>
                                                 </div>

                                                 <!-- IFSC Code -->
                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         IFSC Code
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->bankDetails->ifsc_code ?? 'N/A' }}
                                                     </h6>
                                                 </div>

                                                 <!-- Branch Address -->
                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         Branch
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->bankDetails->branch_address ?? 'N/A' }}
                                                     </h6>
                                                 </div>
                                             </div>

                                         </div>
                                     </div>
                                 </div>
                                 <div class="accordion-item">
                                     <div class="accordion-header" id="headingTwo">
                                         <div class="accordion-button">
                                             <div class="d-flex align-items-center flex-fill">
                                                 <h5>Salary Information</h5>
                                                 <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal"
                                                     data-bs-target="#edit_Salary"><i class="ti ti-edit"></i></a>
                                                 <a href="#" class="d-flex align-items-center collapsed collapse-arrow"
                                                     data-bs-toggle="collapse" data-bs-target="#primaryBorderthree"
                                                     aria-expanded="false" aria-controls="primaryBorderTwo">
                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                 </a>
                                             </div>
                                         </div>
                                     </div>
                                     <div id="primaryBorderthree" class="accordion-collapse collapse border-top"
                                         aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                         <div class="accordion-body">
                                             <div class="row">
                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         Basic Salary per month
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->salary->basic_salary_month ?? '---' }}
                                                     </h6>
                                                 </div>

                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">
                                                         Basic Salary per day
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->salary->basic_salary_day ?? '---' }}
                                                     </h6>
                                                 </div>

                                                 <div class="col-md-6">
                                                     <span class="d-inline-flex align-items-center">
                                                         Transport Allowance per working day
                                                     </span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $employee->salary->transport_allowance ?? '---' }}
                                                     </h6>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>

                                 </div>
                                 <div class="accordion-item">
                                     <div class="accordion-header" id="headingThree">
                                         <div class="accordion-button">
                                             <div class="d-flex align-items-center justify-content-between flex-fill">
                                                 <h5>Family Information</h5>
                                                 <div class="d-flex">
                                                     <a href="#" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                                         data-bs-target="#edit_familyinformation"><i
                                                             class="ti ti-edit"></i></a>
                                                     <a href="#"
                                                         class="d-flex align-items-center collapsed collapse-arrow"
                                                         data-bs-toggle="collapse" data-bs-target="#primaryBorderThree"
                                                         aria-expanded="false" aria-controls="primaryBorderThree">
                                                         <i class="ti ti-chevron-down fs-18"></i>
                                                     </a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div id="primaryBorderThree" class="accordion-collapse collapse border-top"
                                         aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                         <div class="accordion-body">

                                             @if($employee->familyMembers && $employee->familyMembers->count() > 0)

                                             @foreach($employee->familyMembers as $member)
                                             <div class="row mb-3">

                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">Name</span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $member->name ?? '—' }}
                                                     </h6>
                                                 </div>

                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">Relationship</span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $member->relationship ?? '—' }}
                                                     </h6>
                                                 </div>



                                                 <div class="col-md-3">
                                                     <span class="d-inline-flex align-items-center">Phone</span>
                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         {{ $member->phone ?? '—' }}
                                                     </h6>
                                                 </div>

                                             </div>
                                             @endforeach

                                             @else

                                             <p class="text-muted mb-0">No family members added yet.</p>

                                             @endif

                                         </div>

                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-md-6">
                                         <div class="accordion-item">
                                             <div class="row">
                                                 <div class="accordion-header" id="headingFour">
                                                     <div class="accordion-button">
                                                         <div
                                                             class="d-flex align-items-center justify-content-between flex-fill">
                                                             <h5>Education Details</h5>
                                                             <div class="d-flex">
                                                                 <a href="#" class="btn btn-icon btn-sm"
                                                                     data-bs-toggle="modal"
                                                                     data-bs-target="#edit_education"><i
                                                                         class="ti ti-edit"></i></a>
                                                                 <a href="#"
                                                                     class="d-flex align-items-center collapsed collapse-arrow"
                                                                     data-bs-toggle="collapse"
                                                                     data-bs-target="#primaryBorderFour"
                                                                     aria-expanded="false"
                                                                     aria-controls="primaryBorderFour">
                                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                                 </a>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                                 <div id="primaryBorderFour"
                                                     class="accordion-collapse collapse border-top"
                                                     aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                                                     <div class="accordion-body">

                                                         @if($employee->educationaldetails->count())

                                                         @foreach($employee->educationaldetails as $edu)
                                                         <div class="mb-3">
                                                             <div
                                                                 class="d-flex align-items-center justify-content-between">

                                                                 <div>
                                                                     <span
                                                                         class="d-inline-flex align-items-center fw-normal">
                                                                         {{ $edu->institution_name ?? '—' }}
                                                                     </span>

                                                                     <h6 class="d-flex align-items-center mt-1">
                                                                         {{ $edu->course ?? '—' }}
                                                                     </h6>
                                                                 </div>

                                                                 <p class="text-dark">
                                                                     @if($edu->year)
                                                                     {{ $edu->year }}

                                                                     @else
                                                                     —
                                                                     @endif
                                                                 </p>

                                                             </div>
                                                         </div>
                                                         @endforeach

                                                         @else

                                                         <p class="text-muted mb-0">No educational details added yet.
                                                         </p>

                                                         @endif

                                                     </div>

                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="accordion-item">
                                             <div class="row">
                                                 <div class="accordion-header" id="headingFive">
                                                     <div class="accordion-button collapsed">
                                                         <div
                                                             class="d-flex align-items-center justify-content-between flex-fill">
                                                             <h5>Experience</h5>
                                                             <div class="d-flex">
                                                                 <a href="#" class="btn btn-icon btn-sm"
                                                                     data-bs-toggle="modal"
                                                                     data-bs-target="#edit_experience"><i
                                                                         class="ti ti-edit"></i></a>
                                                                 <a href="#"
                                                                     class="d-flex align-items-center collapsed collapse-arrow"
                                                                     data-bs-toggle="collapse"
                                                                     data-bs-target="#primaryBorderFive"
                                                                     aria-expanded="false"
                                                                     aria-controls="primaryBorderFive">
                                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                                 </a>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                                 <div id="primaryBorderFive"
                                                     class="accordion-collapse collapse border-top"
                                                     aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                                                     <div class="accordion-body">
                                                         <div>

                                                             @php
                                                             $exp = $employee->experience; // single experience record
                                                             @endphp

                                                             @if($exp)

                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">

                                                                     {{-- LEFT SIDE --}}
                                                                     <div>
                                                                         <h6
                                                                             class="d-inline-flex align-items-center fw-medium">
                                                                             {{ $exp->previous_company_name ?? '—' }}
                                                                         </h6>

                                                                         <span
                                                                             class="d-flex align-items-center badge bg-secondary-transparent mt-1">
                                                                             <i class="ti ti-point-filled me-1"></i>
                                                                             {{ $exp->job_position ?? '—' }}
                                                                         </span>
                                                                     </div>

                                                                     {{-- RIGHT SIDE: DATE RANGE --}}
                                                                     <p class="text-dark mb-0">

                                                                         @php
                                                                         $start = $exp->start_date ? date('M Y',
                                                                         strtotime($exp->start_date)) : null;
                                                                         $end = $exp->end_date ? date('M Y',
                                                                         strtotime($exp->end_date)) : null;
                                                                         @endphp

                                                                         @if($start && $exp->present_working == 1)
                                                                         {{ $start }} - Present
                                                                         @elseif($start && $end)
                                                                         {{ $start }} - {{ $end }}
                                                                         @else
                                                                         —
                                                                         @endif

                                                                     </p>

                                                                 </div>
                                                             </div>

                                                             @else
                                                             <p class="text-muted mb-0">No experience added yet.</p>
                                                             @endif

                                                         </div>
                                                     </div>

                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="row">
                                     <div class="col-md-6">
                                         <div class="accordion-item">
                                             <div class="row">
                                                 <div class="accordion-header" id="headingFour">
                                                     <div class="accordion-button">
                                                         <div
                                                             class="d-flex align-items-center justify-content-between flex-fill">
                                                             <h5>Courses Attended</h5>
                                                             <div class="d-flex">
                                                                 <a href="#" class="btn btn-icon btn-sm"
                                                                     data-bs-toggle="modal"
                                                                     data-bs-target="#COURSES-ATTENDED"><i
                                                                         class="ti ti-edit"></i></a>
                                                                 <a href="#"
                                                                     class="d-flex align-items-center collapsed collapse-arrow"
                                                                     data-bs-toggle="collapse"
                                                                     data-bs-target="#primaryBorderSix"
                                                                     aria-expanded="false"
                                                                     aria-controls="primaryBorderFour">
                                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                                 </a>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                                 <div id="primaryBorderSix"
                                                     class="accordion-collapse collapse border-top"
                                                     aria-labelledby="headingFour" data-bs-parent="#COURSES-ATTENDED">
                                                     <div class="accordion-body">
                                                         <div>

                                                             @php
                                                             $cert = $employee->certificates; // single certificate
                                                             @endphp

                                                             {{-- BCSS --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">BCSS
                                                                             Start Date</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->bcss_start)
                                                                         {{ date('Y', strtotime($cert->bcss_start)) }}
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- CSOC --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">CSOC
                                                                             Start & Expiry Date</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->csoc_start &&
                                                                         $cert->csoc_expiry)
                                                                         {{ date('Y', strtotime($cert->csoc_start)) }} -
                                                                         {{ date('Y', strtotime($cert->csoc_expiry)) }}
                                                                         @elseif($cert && $cert->csoc_start)
                                                                         {{ date('Y', strtotime($cert->csoc_start)) }} -
                                                                         —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- Core Trade --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">Core
                                                                             Trade</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->coretrade_start &&
                                                                         $cert->coretrade_expiry)
                                                                         {{ date('Y', strtotime($cert->coretrade_start)) }}
                                                                         -
                                                                         {{ date('Y', strtotime($cert->coretrade_expiry)) }}
                                                                         @elseif($cert && $cert->coretrade_start)
                                                                         {{ date('Y', strtotime($cert->coretrade_start)) }}
                                                                         - —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- Work at Height --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">Work
                                                                             At Height</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->wah_start &&
                                                                         $cert->wah_expiry)
                                                                         {{ date('Y', strtotime($cert->wah_start)) }} -
                                                                         {{ date('Y', strtotime($cert->wah_expiry)) }}
                                                                         @elseif($cert && $cert->wah_start)
                                                                         {{ date('Y', strtotime($cert->wah_start)) }} -
                                                                         —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- Scissor Lift --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">
                                                                             Scissor Lift</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->scissor_start &&
                                                                         $cert->scissor_expiry)
                                                                         {{ date('Y', strtotime($cert->scissor_start)) }}
                                                                         -
                                                                         {{ date('Y', strtotime($cert->scissor_expiry)) }}
                                                                         @elseif($cert && $cert->scissor_start)
                                                                         {{ date('Y', strtotime($cert->scissor_start)) }}
                                                                         - —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- Rigger --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">
                                                                             Rigger & Signalman</h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->rigger_start &&
                                                                         $cert->rigger_expiry)
                                                                         {{ date('Y', strtotime($cert->rigger_start)) }}
                                                                         -
                                                                         {{ date('Y', strtotime($cert->rigger_expiry)) }}
                                                                         @elseif($cert && $cert->rigger_start)
                                                                         {{ date('Y', strtotime($cert->rigger_start)) }}
                                                                         - —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             {{-- Others --}}
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">
                                                                             {{ $cert->other_course_name ?? 'Other Certificate' }}
                                                                         </h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         @if($cert && $cert->other_start &&
                                                                         $cert->other_expiry)
                                                                         {{ date('Y', strtotime($cert->other_start)) }}
                                                                         -
                                                                         {{ date('Y', strtotime($cert->other_expiry)) }}
                                                                         @elseif($cert && $cert->other_start)
                                                                         {{ date('Y', strtotime($cert->other_start)) }}
                                                                         - —
                                                                         @else
                                                                         —
                                                                         @endif
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                         </div>
                                                     </div>

                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="accordion-item">
                                             <div class="row">
                                                 <div class="accordion-header" id="headingSeven">
                                                     <div class="accordion-button">
                                                         <div
                                                             class="d-flex align-items-center justify-content-between flex-fill">
                                                             <h5>Address</h5>
                                                             <div class="d-flex">
                                                                 <a href="#" class="btn btn-icon btn-sm"
                                                                     data-bs-toggle="modal" data-bs-target="#Address"><i
                                                                         class="ti ti-edit"></i></a>
                                                                 <a href="#"
                                                                     class="d-flex align-items-center collapsed collapse-arrow"
                                                                     data-bs-toggle="collapse"
                                                                     data-bs-target="#primaryBorderSeven"
                                                                     aria-expanded="false"
                                                                     aria-controls="primaryBorderFour">
                                                                     <i class="ti ti-chevron-down fs-18"></i>
                                                                 </a>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                                 <div id="primaryBorderSeven"
                                                     class="accordion-collapse collapse border-top"
                                                     aria-labelledby="headingFour" data-bs-parent="#Address">
                                                     <div class="accordion-body">
                                                         <div>

                                                             <!-- Address of Staying -->
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">
                                                                             ADDRESS OF STAYING
                                                                         </h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         {{
                        $employee->address
                        ? trim(implode(', ', array_filter([
                            $employee->address->stay_address_1,
                            $employee->address->stay_address_2,
                            $employee->address->stay_address_3,
                            $employee->address->stay_address_4,
                            $employee->address->stay_address_other,
                        ])))
                        : '—'
                    }}
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                             <!-- Address in OFWAS -->
                                                             <div class="mb-3">
                                                                 <div
                                                                     class="d-flex align-items-center justify-content-between">
                                                                     <div>
                                                                         <h6 class="d-flex align-items-center mt-1">
                                                                             ADDRESS IN OFWAS
                                                                         </h6>
                                                                     </div>
                                                                     <p class="text-dark">
                                                                         {{
                        $employee->address
                        ? trim(implode(', ', array_filter([
                            $employee->address->ofwas_address_1,
                            $employee->address->ofwas_address_2,
                            $employee->address->ofwas_address_3,
                            $employee->address->ofwas_address_4,
                            $employee->address->ofwas_address_other,
                        ])))
                        : '—'
                    }}
                                                                     </p>
                                                                 </div>
                                                             </div>

                                                         </div>
                                                     </div>

                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="accordion-item">
                                     <div class="accordion-header" id="headingeight">
                                         <div class="accordion-button">
                                             <div class="d-flex align-items-center justify-content-between flex-fill">
                                                 <h5>Job Knowledge</h5>
                                                 <div class="d-flex">
                                                     <a href="#" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                                         data-bs-target="#Job_Knowledge"><i class="ti ti-edit"></i></a>
                                                     <a href="#"
                                                         class="d-flex align-items-center collapsed collapse-arrow"
                                                         data-bs-toggle="collapse" data-bs-target="#primaryBordereight"
                                                         aria-expanded="false" aria-controls="primaryBordereight">
                                                         <i class="ti ti-chevron-down fs-18"></i>
                                                     </a>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                     <div id="primaryBordereight" class="accordion-collapse collapse border-top"
                                         aria-labelledby="headingeight" data-bs-parent="#accordionExample">
                                         <div class="accordion-body">
                                             <div class="row">

                                                 <!-- Previous Work Experience -->
                                                 <div class="col-md-6">
                                                     <span class="d-inline-flex align-items-center">
                                                         Previous Work Experience or Specialized
                                                     </span>

                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         @php
                                                         $prev = [];
                                                         if (!empty($employee->previous_experience)) {
                                                         foreach ($jobs as $job) {
                                                         if (in_array($job->id, $employee->previous_experience)) {
                                                         $prev[] = $job->jobs;
                                                         }
                                                         }
                                                         }
                                                         @endphp

                                                         {{ $prev ? implode(', ', $prev) : '—' }}
                                                     </h6>
                                                 </div>

                                                 <!-- Interested To Work -->
                                                 <div class="col-md-6">
                                                     <span class="d-inline-flex align-items-center">
                                                         Interested to work in/for
                                                     </span>

                                                     <h6 class="d-flex align-items-center fw-medium mt-1">
                                                         @php
                                                         $interested = [];
                                                         if (!empty($employee->interested_work)) {
                                                         foreach ($jobs as $job) {
                                                         if (in_array($job->id, $employee->interested_work)) {
                                                         $interested[] = $job->jobs;
                                                         }
                                                         }
                                                         }
                                                         @endphp

                                                         {{ $interested ? implode(', ', $interested) : '—' }}
                                                     </h6>
                                                 </div>

                                             </div>
                                         </div>

                                     </div>
                                 </div>
                                 <!-- <div class="card">
                                     <div class="card-body">
                                         <div class="contact-grids-tab p-0 mb-3">
                                             <ul class="nav nav-underline" id="myTab" role="tablist">
                                                 <li class="nav-item" role="presentation">
                                                     <button class="nav-link active" id="info-tab2" data-bs-toggle="tab"
                                                         data-bs-target="#basic-info2" type="button" role="tab"
                                                         aria-selected="true">
                                                         Projects
                                                     </button>
                                                 </li>
                                                 <li class="nav-item" role="presentation">
                                                     <button class="nav-link" id="address-tab2" data-bs-toggle="tab"
                                                         data-bs-target="#address2" type="button" role="tab"
                                                         aria-selected="false">
                                                         Assets
                                                     </button>
                                                 </li>
                                             </ul>
                                         </div>
                                         <div class="tab-content" id="myTabContent3">
                                             <div class="tab-pane fade show active" id="basic-info2" role="tabpanel"
                                                 aria-labelledby="info-tab2" tabindex="0">
                                                 <div class="row">
                                                     <div class="col-md-6 d-flex">
                                                         <div class="card flex-fill mb-4 mb-md-0">
                                                             <div class="card-body">
                                                                 <div
                                                                     class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                                     <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html"
                                                                         class="flex-shrink-0 me-2">
                                                                         <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/social/project-03.svg"
                                                                             alt="Img" />
                                                                     </a>
                                                                     <div>
                                                                         <h6 class="mb-1">
                                                                             <a
                                                                                 href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html">World
                                                                                 Health</a>
                                                                         </h6>
                                                                         <div class="d-flex align-items-center">
                                                                             <p class="mb-0 fs-13">8 tasks</p>
                                                                             <p class="fs-13">
                                                                                 <span class="mx-1"><i
                                                                                         class="ti ti-point-filled text-primary"></i></span>15
                                                                                 Completed
                                                                             </p>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                                 <div class="row">
                                                                     <div class="col-md-6">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Deadline</span>
                                                                             <p class="text-dark">
                                                                                 31 July 2025
                                                                             </p>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-6">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Project
                                                                                 Lead</span>
                                                                             <a href="#"
                                                                                 class="fw-normal d-flex align-items-center">
                                                                                 <img class="avatar avatar-sm rounded-circle me-2"
                                                                                     src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/profiles/avatar-01.jpg"
                                                                                     alt="Img" />
                                                                                 Leona
                                                                             </a>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                     <div class="col-md-6 d-flex">
                                                         <div class="card flex-fill mb-0">
                                                             <div class="card-body">
                                                                 <div
                                                                     class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                                     <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html"
                                                                         class="flex-shrink-0 me-2">
                                                                         <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/social/project-01.svg"
                                                                             alt="Img" />
                                                                     </a>
                                                                     <div>
                                                                         <h6 class="mb-1 text-truncate">
                                                                             <a
                                                                                 href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html">Hospital
                                                                                 Administration</a>
                                                                         </h6>
                                                                         <div class="d-flex align-items-center">
                                                                             <p class="mb-0 fs-13">8 tasks</p>
                                                                             <p class="fs-13">
                                                                                 <span class="mx-1"><i
                                                                                         class="ti ti-point-filled text-primary"></i></span>15
                                                                                 Completed
                                                                             </p>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                                 <div class="row">
                                                                     <div class="col-md-6">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Deadline</span>
                                                                             <p class="text-dark">
                                                                                 31 July 2025
                                                                             </p>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-6">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Project
                                                                                 Lead</span>
                                                                             <a href="#"
                                                                                 class="fw-normal d-flex align-items-center">
                                                                                 <img class="avatar avatar-sm rounded-circle me-2"
                                                                                     src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/profiles/avatar-01.jpg"
                                                                                     alt="Img" />
                                                                                 Leona
                                                                             </a>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                             <div class="tab-pane fade" id="address2" role="tabpanel"
                                                 aria-labelledby="address-tab2" tabindex="0">
                                                 <div class="row">
                                                     <div class="col-md-12 d-flex">
                                                         <div class="card flex-fill">
                                                             <div class="card-body">
                                                                 <div class="row align-items-center">
                                                                     <div class="col-md-8">
                                                                         <div class="d-flex align-items-center">
                                                                             <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html"
                                                                                 class="flex-shrink-0 me-2">
                                                                                 <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/products/product-05.jpg"
                                                                                     class="img-fluid rounded-circle"
                                                                                     alt="img" />
                                                                             </a>
                                                                             <div>
                                                                                 <h6 class="mb-1">
                                                                                     <a
                                                                                         href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html">Dell
                                                                                         Laptop - #343556656</a>
                                                                                 </h6>
                                                                                 <div class="d-flex align-items-center">
                                                                                     <p>
                                                                                         <span class="text-primary">AST
                                                                                             - 001<i
                                                                                                 class="ti ti-point-filled text-primary mx-1"></i></span>Assigned
                                                                                         on 22 Nov, 2022
                                                                                         10:32AM
                                                                                     </p>
                                                                                 </div>
                                                                             </div>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-3">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Assigned
                                                                                 by</span>
                                                                             <a href="#"
                                                                                 class="fw-normal d-flex align-items-center">
                                                                                 <img class="avatar avatar-sm rounded-circle me-2"
                                                                                     src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/profiles/avatar-01.jpg"
                                                                                     alt="Img" />
                                                                                 Andrew Symon
                                                                             </a>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-1">
                                                                         <div class="dropdown ms-2">
                                                                             <a href="javascript:void(0);"
                                                                                 class="d-inline-flex align-items-center"
                                                                                 data-bs-toggle="dropdown"
                                                                                 aria-expanded="false">
                                                                                 <i class="ti ti-dots-vertical"></i>
                                                                             </a>
                                                                             <ul
                                                                                 class="dropdown-menu dropdown-menu-end p-3">
                                                                                 <li>
                                                                                     <a href="javascript:void(0);"
                                                                                         class="dropdown-item rounded-1"
                                                                                         data-bs-toggle="modal"
                                                                                         data-bs-target="#asset_info">View
                                                                                         Info</a>
                                                                                 </li>
                                                                                 <li>
                                                                                     <a href="javascript:void(0);"
                                                                                         class="dropdown-item rounded-1"
                                                                                         data-bs-toggle="modal"
                                                                                         data-bs-target="#refuse_msg">Raise
                                                                                         Issue
                                                                                     </a>
                                                                                 </li>
                                                                             </ul>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                     <div class="col-md-12 d-flex">
                                                         <div class="card flex-fill mb-0">
                                                             <div class="card-body">
                                                                 <div class="row align-items-center">
                                                                     <div class="col-md-8">
                                                                         <div class="d-flex align-items-center">
                                                                             <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html"
                                                                                 class="flex-shrink-0 me-2">
                                                                                 <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/products/product-06.jpg"
                                                                                     class="img-fluid rounded-circle"
                                                                                     alt="img" />
                                                                             </a>
                                                                             <div>
                                                                                 <h6 class="mb-1">
                                                                                     <a
                                                                                         href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/project-details.html">Bluetooth
                                                                                         Mouse - #478878</a>
                                                                                 </h6>
                                                                                 <div class="d-flex align-items-center">
                                                                                     <p>
                                                                                         <span class="text-primary">AST
                                                                                             - 001<i
                                                                                                 class="ti ti-point-filled text-primary mx-1"></i></span>Assigned
                                                                                         on 22 Nov, 2022
                                                                                         10:32AM
                                                                                     </p>
                                                                                 </div>
                                                                             </div>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-3">
                                                                         <div>
                                                                             <span class="mb-1 d-block">Assigned
                                                                                 by</span>
                                                                             <a href="#"
                                                                                 class="fw-normal d-flex align-items-center">
                                                                                 <img class="avatar avatar-sm rounded-circle me-2"
                                                                                     src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/profiles/avatar-01.jpg"
                                                                                     alt="Img" />
                                                                                 Andrew Symon
                                                                             </a>
                                                                         </div>
                                                                     </div>
                                                                     <div class="col-md-1">
                                                                         <div class="dropdown ms-2">
                                                                             <a href="javascript:void(0);"
                                                                                 class="d-inline-flex align-items-center"
                                                                                 data-bs-toggle="dropdown"
                                                                                 aria-expanded="false">
                                                                                 <i class="ti ti-dots-vertical"></i>
                                                                             </a>
                                                                             <ul
                                                                                 class="dropdown-menu dropdown-menu-end p-3">
                                                                                 <li>
                                                                                     <a href="javascript:void(0);"
                                                                                         class="dropdown-item rounded-1"
                                                                                         data-bs-toggle="modal"
                                                                                         data-bs-target="#asset_info">View
                                                                                         Info</a>
                                                                                 </li>
                                                                                 <li>
                                                                                     <a href="javascript:void(0);"
                                                                                         class="dropdown-item rounded-1"
                                                                                         data-bs-toggle="modal"
                                                                                         data-bs-target="#refuse_msg">Raise
                                                                                         Issue
                                                                                     </a>
                                                                                 </li>
                                                                             </ul>
                                                                         </div>
                                                                     </div>
                                                                 </div>
                                                             </div>
                                                         </div>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div> -->
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>


     <!-- edit1st employ -->
     <div class="modal fade" id="edit_employee">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Edit Employee Information</h4>
                         <span>Employee ID : {{ $employee->employee_id }}</span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="editEmployeeForm" action="{{ route('employees.update', $employee->id) }}" method="POST"
                     enctype="multipart/form-data">

                     @csrf
                     <div class="contact-grids-tab">
                         <ul class="nav nav-underline" id="myTab" role="tablist">
                             <li class="nav-item" role="presentation">
                                 <button class="nav-link active" id="info-tab" data-bs-toggle="tab"
                                     data-bs-target="#basic-info" type="button">
                                     Basic Information
                                 </button>
                             </li>
                         </ul>
                     </div>

                     <div class="tab-content" id="myTabContent">
                         <div class="tab-pane fade show active" id="basic-info">

                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Profile Image -->
                                     <div class="col-md-12">
                                         <div class="d-flex align-items-center bg-light w-100 rounded p-3 mb-4">
                                             <div class="avatar avatar-xxl rounded-circle border me-2">
                                                 <img src="{{ asset('storage/'.$employee->profile_image) }}"
                                                     id="editProfilePreview" class="rounded-circle" />
                                             </div>

                                             <div class="profile-upload">
                                                 <h6 class="mb-1">Upload Profile Image</h6>
                                                 <p class="fs-12">Image should be below 4 mb</p>

                                                 <div class="d-flex">
                                                     <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                         Upload
                                                         <input type="file" name="profile_image" id="edit_profile_image"
                                                             class="form-control image-sign" />
                                                     </div>
                                                     <a href="javascript:void(0);" id="editCancelImage"
                                                         class="btn btn-light btn-sm">Cancel</a>
                                                 </div>

                                                 <span class="text-danger error-text profile_image_error"></span>
                                             </div>
                                         </div>
                                     </div>

                                     <!-- First Name -->
                                     <div class="col-md-6">
                                         <label class="form-label">First Name *</label>
                                         <input type="text" name="first_name" class="form-control"
                                             value="{{ $employee->first_name }}">
                                         <span class="text-danger error-text first_name_error"></span>
                                     </div>

                                     <!-- Last Name -->
                                     <div class="col-md-6">
                                         <label class="form-label">Last Name</label>
                                         <input type="text" name="last_name" class="form-control"
                                             value="{{ $employee->last_name }}">
                                         <span class="text-danger error-text last_name_error"></span>
                                     </div>

                                     <!-- Company -->
                                     <div class="col-md-6">
                                         <label class="form-label">Company *</label>
                                         <select name="company_id" id="edit_company" class="form-select">
                                             <option value="">Select Company</option>
                                             @foreach($companies as $company)
                                             <option value="{{ $company->id }}" data-code="{{ $company->code }}"
                                                 {{ $employee->company_id == $company->id ? 'selected' : '' }}>
                                                 {{ $company->name }} ({{ $company->code }})
                                             </option>
                                             @endforeach
                                         </select>
                                         <span class="text-danger error-text company_id_error"></span>
                                     </div>

                                     <!-- Employee ID -->
                                     <div class="col-md-6">
                                         <label class="form-label">Employee ID *</label>
                                         <input type="text" name="employee_id" id="edit_employee_id"
                                             class="form-control" value="{{ $employee->employee_id }}">
                                         <span class="text-danger error-text employee_id_error"></span>
                                     </div>

                                     <!-- Username -->
                                     <div class="col-md-6">
                                         <label class="form-label">Username *</label>
                                         <input type="text" name="username" class="form-control"
                                             value="{{ $employee->username }}">
                                         <span class="text-danger error-text username_error"></span>
                                     </div>

                                     <!-- Email -->
                                     <div class="col-md-6">
                                         <label class="form-label">Email *</label>
                                         <input type="email" name="email" class="form-control"
                                             value="{{ $employee->email }}">
                                         <span class="text-danger error-text email_error"></span>
                                     </div>

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <label class="form-label">Phone *</label>
                                         <input type="text" name="phone" class="form-control"
                                             value="{{ $employee->phone }}">
                                         <span class="text-danger error-text phone_error"></span>
                                     </div>

                                     <!-- Joining Date -->
                                     <div class="col-md-6">
                                         <label class="form-label">Joining Date *</label>
                                         <input type="text" name="joining_date" class="form-control datetimepicker"
                                             value="{{$employee->joining_date}}">
                                         <span class="text-danger error-text joining_date_error"></span>
                                     </div>

                                     <!-- Department -->
                                     <div class="col-md-6">
                                         <label class="form-label">Department *</label>
                                         <select name="department_id" id="edit_department" class="form-select">
                                             <option value="">Select Department</option>
                                             @foreach($departments as $department)
                                             <option value="{{ $department->id }}"
                                                 {{ $employee->department_id == $department->id ? 'selected' : '' }}>
                                                 {{ $department->name }}
                                             </option>
                                             @endforeach
                                         </select>
                                         <span class="text-danger error-text department_id_error"></span>
                                     </div>

                                     <!-- Designation -->
                                     <div class="col-md-6">
                                         <label class="form-label">Designation *</label>
                                         <select name="designation_id" id="edit_designation" class="form-select">
                                             @foreach($designations as $designation)
                                             <option value="{{ $designation->id }}"
                                                 {{ $employee->designation_id == $designation->id ? 'selected' : '' }}>
                                                 {{ $designation->name }}
                                             </option>
                                             @endforeach
                                         </select>
                                         <span class="text-danger error-text designation_id_error"></span>
                                     </div>
                                     <div class="col-md-6"> <label class="form-label">Login allowed </label>
                                         <div class="d-flex align-items-center mb-3">
                                             <!-- YES Option -->
                                             <div class="form-check me-3"> <input class="form-check-input" type="radio"
                                                     name="flexRadioDefault" id="flexRadioYes" checked /> <label
                                                     class="form-check-label text-dark" for="flexRadioYes"> Yes </label>
                                             </div> <!-- NO Option -->
                                             <div class="form-check me-3"> <input class="form-check-input" type="radio"
                                                     name="flexRadioDefault" id="flexRadioNo" /> <label
                                                     class="form-check-label text-dark" for="flexRadioNo"> No </label>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- Login Allowed -->
                                     <div class="col-md-6"> <label class="form-label">Worker status </label>
                                         <div class="d-flex align-items-center mb-3">
                                             <!-- YES Option -->
                                             <div class="form-check me-3"> <input class="form-check-input" type="radio"
                                                     name="flexRadioDefaulta" id="flexRadioActive" checked /> <label
                                                     class="form-check-label text-dark" for="flexRadioActive"> Active
                                                 </label> </div> <!-- NO Option -->
                                             <div class="form-check me-3"> <input class="form-check-input" type="radio"
                                                     name="flexRadioDefaulta" id="flexRadionActive" /> <label
                                                     class="form-check-label text-dark" for="flexRadioInActive">
                                                     Inactive </label> </div>
                                         </div>
                                     </div>

                                     <!-- About -->
                                     <div class="col-md-12">
                                         <label class="form-label">About *</label>
                                         <textarea name="about" class="form-control"
                                             rows="3">{{ $employee->about }}</textarea>
                                         <span class="text-danger error-text about_error"></span>
                                     </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-outline-light border"
                                     data-bs-dismiss="modal">Cancel</button>
                                 <button type="submit" class="btn btn-primary">Save</button>
                             </div>

                         </div>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- Edit Employee -->
     <div class="modal fade" id="edit_employeebasic">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <div class="d-flex align-items-center">
                         <h4 class="modal-title me-2">Edit Employee</h4>
                         <span>Employee ID : {{ $employee->employee_id }}</span>
                     </div>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="basicInfoForm">
                     <div class="contact-grids-tab">
                         <ul class="nav nav-underline" id="myTab2" role="tablist">
                             <li class="nav-item" role="presentation">
                                 <button class="nav-link active" id="info-tab3" data-bs-toggle="tab"
                                     data-bs-target="#basic-info3" type="button" role="tab" aria-selected="true">
                                     Basic Information
                                 </button>
                             </li>
                         </ul>
                     </div>

                     <div class="tab-content" id="myTabContent2">
                         <div class="tab-pane fade show active" id="basic-info3" role="tabpanel"
                             aria-labelledby="info-tab3" tabindex="0">

                             <div class="modal-body pb-0">
                                 <div class="row">

                                     <!-- Phone -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Hand Phone (Singapore) for Whatsapp
                                                 <span class="text-danger">*</span></label>
                                             <input type="text" name="phone" class="form-control"
                                                 value="{{ $employee->basicDetails->phone ?? '' }}">
                                             <small class="text-danger error-phone"></small>
                                         </div>
                                     </div>

                                     <!-- Gender -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Gender</label>
                                             <select class="select" name="gender">
                                                 <option value="">Select</option>
                                                 <option value="Male"
                                                     {{ (optional($employee->basicDetails)->gender == 'Male') ? 'selected' : '' }}>
                                                     Male</option>
                                                 <option value="Female"
                                                     {{ (optional($employee->basicDetails)->gender == 'Female') ? 'selected' : '' }}>
                                                     Female</option>
                                             </select>
                                             <small class="text-danger error-gender"></small>
                                         </div>
                                     </div>

                                     <!-- DOB -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Date Of Birth <span
                                                     class="text-danger">*</span></label>
                                             <div class="input-icon-end position-relative">
                                                 <input type="text" name="dob" class="form-control datetimepicker"
                                                     placeholder="dd/mm/yyyy"
                                                     value="{{ optional($employee->basicDetails)->dob ? $employee->basicDetails->dob: '' }}">

                                                 <span class="input-icon-addon">
                                                     <i class="ti ti-calendar text-gray-7"></i>
                                                 </span>
                                             </div>
                                             <small class="text-danger error-dob"></small>
                                         </div>
                                     </div>

                                     <!-- Blood Group -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Blood Group</label>
                                             <input type="text" name="blood_group" class="form-control"
                                                 value="{{ $employee->basicDetails->blood_group ?? '' }}">
                                         </div>
                                     </div>

                                     <!-- Nationality + Other -->
                                     <div class="col-md-12 d-flex align-items-end gap-2 mb-3">
                                         <div class="flex-grow-1">
                                             <label class="form-label">Nationality</label>
                                             <select class="form-select" id="nationalitySelect" name="nationality">
                                                 <option>Select</option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->nationality == "Indian" ? "selected" : "" }}>
                                                     Indian
                                                 </option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->nationality == "Singaporean / PR" ? "selected" : "" }}>
                                                     Singaporean / PR
                                                 </option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->nationality == "Others" ? "selected" : "" }}>
                                                     Others
                                                 </option>
                                             </select>
                                         </div>

                                         <div id="otherNationalityBox" class="flex-grow-1"
                                             style="{{ optional($employee->basicDetails)->nationality == 'Others' ? '' : 'display:none' }}">
                                             <label class="form-label">Please Specify</label>
                                             <input type="text" name="other_nationality" class="form-control"
                                                 value="{{ $employee->basicDetails->other_nationality ?? '' }}">
                                         </div>
                                     </div>

                                     <!-- Religion -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Religion</label>
                                             <select class="select" name="religion">
                                                 <option value="">Select</option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->religion == "Muslim" ? "selected" : "" }}>
                                                     Muslim</option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->religion == "Christian" ? "selected" : "" }}>
                                                     Christian</option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->religion == "Hinduism" ? "selected" : "" }}>
                                                     Hinduism</option>
                                                 <option
                                                     {{ optional($employee->basicDetails)->religion == "Others" ? "selected" : "" }}>
                                                     Others</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Marital Status -->
                                     <div class="col-md-6">
                                         <div class="mb-3">
                                             <label class="form-label">Marital Status</label>
                                             <select class="select" name="marital_status">
                                                 <option>Select</option>
                                                 <option value="Yes"
                                                     {{ optional($employee->basicDetails)->marital_status == "Yes" ? "selected" : "" }}>
                                                     Yes</option>
                                                 <option value="No"
                                                     {{ optional($employee->basicDetails)->marital_status == "No" ? "selected" : "" }}>
                                                     No</option>
                                             </select>
                                         </div>
                                     </div>

                                     <!-- Address -->
                                     <div class="col-md-12">
                                         <div class="mb-3">
                                             <label class="form-label">Address <span
                                                     class="text-danger">*</span></label>
                                             <textarea class="form-control" name="address"
                                                 rows="3">{{ $employee->basicDetails->address ?? '' }}</textarea>
                                             <small class="text-danger error-address"></small>
                                         </div>
                                     </div>

                                 </div>
                             </div>

                             <div class="modal-footer">
                                 <button type="button" class="btn btn-outline-light border me-2"
                                     data-bs-dismiss="modal">
                                     Cancel
                                 </button>
                                 <button type="submit" class="btn btn-primary">Save</button>
                             </div>
                         </div>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- /Edit Employee -->

     <!-- Edit Personal -->
     <div class="modal fade" id="edit_personal">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Edit Personal Info</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="personalDetailsForm">
                     <div class="modal-body pb-0">
                         <div class="row">
                             <!-- Hidden input for Employee ID (used for updating an existing record) -->
                             <input type="hidden" name="employee_id" id="employee_id"
                                 value="{{ $employee->personalDetails->id ?? '' }}">

                             <div class="col-md-6">
                                 <label class="form-label">Pass / Permit Type</label>
                                 <select class="select" name="permit_type">
                                     <option value="">Select</option>
                                     <option value="Work Permit"
                                         {{ (isset($employee->personalDetails) && $employee->personalDetails->permit_type == 'Work Permit') ? 'selected' : '' }}>
                                         Work Permit</option>
                                     <option value="S Pass"
                                         {{ (isset($employee->personalDetails) && $employee->personalDetails->permit_type == 'S Pass') ? 'selected' : '' }}>
                                         S Pass</option>
                                     <option value="Employment Pass"
                                         {{ (isset($employee->personalDetails) && $employee->personalDetails->permit_type == 'Employment Pass') ? 'selected' : '' }}>
                                         Employment Pass</option>
                                     <option value="Dependent Pass"
                                         {{ (isset($employee->personalDetails) && $employee->personalDetails->permit_type == 'Dependent Pass') ? 'selected' : '' }}>
                                         Dependent Pass</option>
                                     <option value="Local Staff"
                                         {{ (isset($employee->personalDetails) && $employee->personalDetails->permit_type == 'Local Staff') ? 'selected' : '' }}>
                                         Local Staff</option>
                                 </select>
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">NRIC No (only for Local Staff)</label>
                                 <input type="text" class="form-control" name="nric_no"
                                     value="{{ $employee->personalDetails->nric_no ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">WP No</label>
                                 <input type="text" class="form-control" name="wp_no" placeholder="Enter WP No"
                                     value="{{ $employee->personalDetails->wp_no ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">FIN #</label>
                                 <input type="text" class="form-control" name="fin_no" placeholder="Enter FIN number"
                                     value="{{ $employee->personalDetails->fin_no ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">Application Date</label>
                                 <input type="text" class="form-control datetimepicker" name="application_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->application_date ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">Permit Start Date</label>
                                 <input type="text" class="form-control datetimepicker" name="permit_start_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->permit_start_date ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">Permit End Date</label>
                                 <input type="text" class="form-control datetimepicker" name="permit_end_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->permit_end_date ?? '' }}" />
                             </div>

                             <div class="col-md-6 mb-3">
                                 <label class="form-label">Permit Renewal Date if any (Latest)</label>
                                 <input type="text" class="form-control datetimepicker" name="permit_renewal_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->permit_renewal_date ?? '' }}" />
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Passport No <span class="text-danger">*</span></label>
                                 <input type="text" class="form-control" name="passport_no"
                                     value="{{ $employee->personalDetails->passport_no ?? '' }}" required />
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Passport Issue Date <span
                                         class="text-danger">*</span></label>
                                 <input type="text" class="form-control datetimepicker" name="passport_issue_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->passport_issue_date ?? '' }}" required />
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Passport Expiry Date <span
                                         class="text-danger">*</span></label>
                                 <input type="text" class="form-control datetimepicker" name="passport_expiry_date"
                                     placeholder="dd/mm/yyyy"
                                     value="{{ $employee->personalDetails->passport_expiry_date ?? '' }}" required />
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Hand Phone # (Home town) <span
                                         class="text-danger">*</span></label>
                                 <input type="text" class="form-control" name="hand_phone"
                                     value="{{ $employee->personalDetails->hand_phone ?? '' }}" required />
                             </div>
                         </div>
                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>
                 </form>


             </div>
         </div>
     </div>
     <!-- /Edit Personal -->

     <!-- Edit Emergency Contact -->
     <div class="modal fade" id="edit_emergency">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Emergency Contact Details</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="emergencyForm">
                     @csrf
                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     @php $ec = $employee->emergencyContact; @endphp

                     <div class="modal-body pb-0">

                         <ul class="nav nav-tabs mb-3" id="emergencyTabs">
                             <li class="nav-item">
                                 <button type="button" class="nav-link active" data-bs-toggle="tab"
                                     data-bs-target="#primary">Primary</button>
                             </li>
                             <li class="nav-item">
                                 <button type="button" class="nav-link" data-bs-toggle="tab"
                                     data-bs-target="#singapore">Singapore</button>
                             </li>
                             <li class="nav-item">
                                 <button type="button" class="nav-link" data-bs-toggle="tab"
                                     data-bs-target="#hometown">Home Town</button>
                             </li>
                         </ul>

                         <div class="tab-content">

                             <!-- PRIMARY TAB -->
                             <div class="tab-pane fade show active" id="primary">
                                 <h5>Primary Contact Details</h5>

                                 <div class="row">

                                     <div class="col-md-6 mb-3">
                                         <label>Marital Status</label>
                                         <select class="form-select" name="primary_marital_status">
                                             <option value="">Select</option>
                                             <option value="Yes"
                                                 {{ optional($ec)->primary_marital_status == 'Yes' ? 'selected' : '' }}>
                                                 Yes</option>
                                             <option value="No"
                                                 {{ optional($ec)->primary_marital_status == 'No' ? 'selected' : '' }}>
                                                 No</option>
                                         </select>
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Name <span class="text-danger">*</span></label>
                                         <input type="text" name="primary_name" class="form-control"
                                             value="{{ optional($ec)->primary_name }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Relationship</label>
                                         <input type="text" name="primary_relationship" class="form-control"
                                             value="{{ optional($ec)->primary_relationship }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Hand Phone <span class="text-danger">*</span></label>
                                         <input type="text" name="primary_hand_phone" class="form-control"
                                             value="{{ optional($ec)->primary_hand_phone }}">
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label>Address <span class="text-danger">*</span></label>
                                         <textarea name="primary_address" class="form-control"
                                             rows="3">{{ optional($ec)->primary_address }}</textarea>
                                     </div>
                                 </div>
                             </div>

                             <!-- SINGAPORE TAB -->
                             <div class="tab-pane fade" id="singapore">

                                 <h5>Emergency Contact 1 (Singapore)</h5>
                                 <div class="row">

                                     <div class="col-md-6 mb-3">
                                         <label>Name 1</label>
                                         <input type="text" name="sg1_name" class="form-control"
                                             value="{{ optional($ec)->sg1_name }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Relationship</label>
                                         <input type="text" name="sg1_relationship" class="form-control"
                                             value="{{ optional($ec)->sg1_relationship }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Hand Phone</label>
                                         <input type="text" name="sg1_hand_phone" class="form-control"
                                             value="{{ optional($ec)->sg1_hand_phone }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Company</label>
                                         <input type="text" name="sg1_company" class="form-control"
                                             value="{{ optional($ec)->sg1_company }}">
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label>Address</label>
                                         <textarea name="sg1_address" class="form-control"
                                             rows="3">{{ optional($ec)->sg1_address }}</textarea>
                                     </div>
                                 </div>

                                 <hr>

                                 <h5>Emergency Contact 2 (Singapore)</h5>
                                 <div class="row">

                                     <div class="col-md-6 mb-3">
                                         <label>Name 2</label>
                                         <input type="text" name="sg2_name" class="form-control"
                                             value="{{ optional($ec)->sg2_name }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Relationship</label>
                                         <input type="text" name="sg2_relationship" class="form-control"
                                             value="{{ optional($ec)->sg2_relationship }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Hand Phone</label>
                                         <input type="text" name="sg2_hand_phone" class="form-control"
                                             value="{{ optional($ec)->sg2_hand_phone }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Company</label>
                                         <input type="text" name="sg2_company" class="form-control"
                                             value="{{ optional($ec)->sg2_company }}">
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label>Address</label>
                                         <textarea name="sg2_address" class="form-control"
                                             rows="3">{{ optional($ec)->sg2_address }}</textarea>
                                     </div>
                                 </div>
                             </div>

                             <!-- HOME TOWN TAB -->
                             <div class="tab-pane fade" id="hometown">

                                 <h5>Emergency Contact 1 (Home Town)</h5>
                                 <div class="row">

                                     <div class="col-md-6 mb-3">
                                         <label>Name 1 <span class="text-danger">*</span></label>
                                         <input type="text" name="ht1_name" class="form-control"
                                             value="{{ optional($ec)->ht1_name }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Relationship</label>
                                         <input type="text" name="ht1_relationship" class="form-control"
                                             value="{{ optional($ec)->ht1_relationship }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Hand Phone <span class="text-danger">*</span></label>
                                         <input type="text" name="ht1_hand_phone" class="form-control"
                                             value="{{ optional($ec)->ht1_hand_phone }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Country <span class="text-danger">*</span></label>
                                         <select name="ht1_country" class="form-select">
                                             <option value="">Select</option>
                                             <option value="India"
                                                 {{ optional($ec)->ht1_country == 'India' ? 'selected' : '' }}>India
                                             </option>
                                             <option value="Bangladesh"
                                                 {{ optional($ec)->ht1_country == 'Bangladesh' ? 'selected' : '' }}>
                                                 Bangladesh</option>
                                         </select>
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label>Address</label>
                                         <textarea name="ht1_address" class="form-control"
                                             rows="3">{{ optional($ec)->ht1_address }}</textarea>
                                     </div>
                                 </div>

                                 <hr>

                                 <h5>Emergency Contact 2 (Home Town)</h5>
                                 <div class="row">

                                     <div class="col-md-6 mb-3">
                                         <label>Name 2</label>
                                         <input type="text" name="ht2_name" class="form-control"
                                             value="{{ optional($ec)->ht2_name }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Relationship</label>
                                         <input type="text" name="ht2_relationship" class="form-control"
                                             value="{{ optional($ec)->ht2_relationship }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Hand Phone</label>
                                         <input type="text" name="ht2_hand_phone" class="form-control"
                                             value="{{ optional($ec)->ht2_hand_phone }}">
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Country</label>
                                         <select name="ht2_country" class="form-select">
                                             <option value="">Select</option>
                                             <option value="India"
                                                 {{ optional($ec)->ht2_country == 'India' ? 'selected' : '' }}>India
                                             </option>
                                             <option value="Bangladesh"
                                                 {{ optional($ec)->ht2_country == 'Bangladesh' ? 'selected' : '' }}>
                                                 Bangladesh</option>
                                         </select>
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label>Address</label>
                                         <textarea name="ht2_address" class="form-control"
                                             rows="3">{{ optional($ec)->ht2_address }}</textarea>
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Verified By</label>
                                         <select name="verified_by" class="form-select">
                                             <option value="">Select</option>
                                             <option value="Nowfan"
                                                 {{ optional($ec)->verified_by == 'Nowfan' ? 'selected' : '' }}>Nowfan
                                             </option>
                                             <option value="Prabhu"
                                                 {{ optional($ec)->verified_by == 'Prabhu' ? 'selected' : '' }}>Prabhu
                                             </option>
                                         </select>
                                     </div>

                                     <div class="col-md-6 mb-3">
                                         <label>Date of Verification</label>
                                         <input type="date" name="verification_date" class="form-control"
                                             value="{{ optional($ec)->verification_date }}">
                                     </div>

                                 </div>
                             </div>

                         </div>
                     </div>

                     <div class="modal-footer">
                         <button class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                         <button type="button" id="saveEmergencyBtn" class="btn btn-primary">Save</button>
                     </div>
                 </form>




             </div>
         </div>
     </div>

     <!-- /Edit Emergency Contact -->
     <div class="modal fade" id="AGENT_REFERRAL_DETAILS">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">AGENT / REFERRAL DETAILS</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="agentForm">
                     @csrf

                     <!-- Employee ID -->
                     <input type="hidden" name="employee_id" id="employee_id" value="{{ $employee->id }}">

                     <!-- Agent ID -->
                     <input type="hidden" name="agent_id" id="agent_id" value="{{ $employee->agent->id ?? '' }}">

                     <div class="modal-body pb-0">

                         <div class="tab-content">

                             <div class="tab-pane fade show active">

                                 <div class="border-bottom mb-3">
                                     <div class="row">

                                         <!-- Agent Name -->
                                         <div class="col-md-6">
                                             <div class="mb-3">
                                                 <label class="form-label">
                                                     Agent reference name / Referred by name
                                                     <span class="text-danger">*</span>
                                                 </label>
                                                 <input type="text" class="form-control" name="agent_name"
                                                     id="agent_name" value="{{ $employee->agent->agent_name ?? '' }}">
                                             </div>
                                         </div>

                                         <!-- Agent Phone -->
                                         <div class="col-md-6">
                                             <div class="mb-3">
                                                 <label class="form-label">
                                                     Agent / Referred by phone number
                                                     <span class="text-danger">*</span>
                                                 </label>
                                                 <input type="text" class="form-control" name="agent_phone"
                                                     id="agent_phone" value="{{ $employee->agent->agent_phone ?? '' }}">
                                             </div>
                                         </div>

                                     </div>
                                 </div>

                             </div>

                         </div>

                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">
                             Cancel
                         </button>
                         <button type="submit" id="saveAgentBtn" class="btn btn-primary">
                             {{ $employee->agent ? 'Update' : 'Save' }}
                         </button>
                     </div>

                 </form>


             </div>
         </div>
     </div>
     <!-- Edit Bank -->
     <div class="modal fade" id="edit_bank">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Bank Details</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="bankDetailsForm">
                     <div class="modal-body pb-0">
                         <div class="row">
                             <!-- Bank Name -->
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="form-label">Bank Name <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="bank_name"
                                         value="{{ $employee->bankDetails->bank_name ?? '' }}">
                                     <small class="text-danger error-bank_name"></small>
                                 </div>
                             </div>

                             <!-- Bank Account No -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Bank account No <span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="bank_account"
                                         value="{{ $employee->bankDetails->bank_account ?? '' }}">
                                     <small class="text-danger error-bank_account"></small>
                                 </div>
                             </div>

                             <!-- IFSC Code -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="ifsc_code"
                                         value="{{ $employee->bankDetails->ifsc_code ?? '' }}">
                                     <small class="text-danger error-ifsc_code"></small>
                                 </div>
                             </div>

                             <!-- Levy Rate -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Levy Rate (as per IPA) <span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="levy_rate"
                                         value="{{ $employee->bankDetails->levy_rate ?? '' }}" placeholder="$">
                                     <small class="text-danger error-levy_rate"></small>
                                 </div>
                             </div>

                             <!-- Levy Start Date -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Levy Start Date <span
                                             class="text-danger">*</span></label>
                                     <div class="input-icon-end position-relative">
                                         <input type="text" class="form-control datetimepicker" name="levy_start_date"
                                             placeholder="dd/mm/yyyy"
                                             value="{{ $employee->bankDetails->levy_start_date ?? '' }}">
                                         <span class="input-icon-addon"><i
                                                 class="ti ti-calendar text-gray-7"></i></span>
                                     </div>
                                     <small class="text-danger error-levy_start_date"></small>
                                 </div>
                             </div>

                             <!-- Levy End Date -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Levy End Date <span class="text-danger">*</span></label>
                                     <div class="input-icon-end position-relative">
                                         <input type="text" class="form-control datetimepicker" name="levy_end_date"
                                             placeholder="dd/mm/yyyy"
                                             value="{{ $employee->bankDetails->levy_end_date ?? '' }}">
                                         <span class="input-icon-addon"><i
                                                 class="ti ti-calendar text-gray-7"></i></span>
                                     </div>
                                     <small class="text-danger error-levy_end_date"></small>
                                 </div>
                             </div>

                             <!-- Levy Revised Date -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Levy Revised Date (if any) <span
                                             class="text-danger">*</span></label>
                                     <div class="input-icon-end position-relative">
                                         <input type="text" class="form-control datetimepicker" name="levy_revised_date"
                                             placeholder="dd/mm/yyyy"
                                             value="{{ $employee->bankDetails->levy_revised_date ?? '' }}">
                                         <span class="input-icon-addon"><i
                                                 class="ti ti-calendar text-gray-7"></i></span>
                                     </div>
                                     <small class="text-danger error-levy_revised_date"></small>
                                 </div>
                             </div>

                             <!-- Branch Address -->
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="form-label">Branch Address <span class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="branch_address"
                                         value="{{ $employee->bankDetails->branch_address ?? '' }}">
                                     <small class="text-danger error-branch_address"></small>
                                 </div>
                             </div>
                         </div>
                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- /Edit Bank -->

     <!-- Edit SALARY -->
     <div class="modal fade" id="edit_Salary">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Salary Details</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="salaryForm">
                     @csrf

                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                     <input type="hidden" name="salary_id" id="salary_id" value="{{ $employee->salary->id ?? '' }}">

                     <div class="modal-body pb-0">
                         <div class="row">

                             <!-- Basic Salary per month -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Basic Salary per month<span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="basic_salary_month"
                                         id="basic_salary_month"
                                         value="{{ $employee->salary->basic_salary_month ?? '' }}">
                                 </div>
                             </div>

                             <!-- Basic Salary per day -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Basic Salary per day<span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="basic_salary_day"
                                         id="basic_salary_day" value="{{ $employee->salary->basic_salary_day ?? '' }}">
                                 </div>
                             </div>

                             <!-- OT 1–70 -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">OT per hour (1–70)<span
                                             class="text-danger">*</span></label>
                                     <input type="text" class="form-control" name="ot_1_70" id="ot_1_70"
                                         value="{{ $employee->salary->ot_1_70 ?? '' }}">
                                 </div>
                             </div>

                             <!-- OT 71–80 -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">OT per hour (71–80)</label>
                                     <input type="text" class="form-control" name="ot_71_80" id="ot_71_80"
                                         value="{{ $employee->salary->ot_71_80 ?? '' }}">
                                 </div>
                             </div>

                             <!-- OT 81+ -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">OT per hour (81+)</label>
                                     <input type="text" class="form-control" name="ot_81_up" id="ot_81_up"
                                         value="{{ $employee->salary->ot_81_up ?? '' }}">
                                 </div>
                             </div>

                             <!-- Sunday hour -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Sunday/Public Holiday per hour</label>
                                     <input type="text" class="form-control" name="sunday_hour" id="sunday_hour"
                                         value="{{ $employee->salary->sunday_hour ?? '' }}">
                                 </div>
                             </div>

                             <!-- Sunday Allowance -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Sunday/Public Holiday Allowance</label>
                                     <input type="text" class="form-control" name="sunday_allowance"
                                         id="sunday_allowance" value="{{ $employee->salary->sunday_allowance ?? '' }}">
                                 </div>
                             </div>

                             <!-- Transport -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Transport Allowance per day</label>
                                     <input type="text" class="form-control" name="transport_allowance"
                                         id="transport_allowance"
                                         value="{{ $employee->salary->transport_allowance ?? '' }}">
                                 </div>
                             </div>

                             <!-- Food -->
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="form-label">Food Allowance per working day</label>
                                     <input type="text" class="form-control" name="food_allowance" id="food_allowance"
                                         value="{{ $employee->salary->food_allowance ?? '' }}">
                                 </div>
                             </div>

                             <!-- Punctual -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Punctual Allowance</label>
                                     <input type="text" class="form-control" name="punctual_allowance"
                                         id="punctual_allowance"
                                         value="{{ $employee->salary->punctual_allowance ?? '' }}">
                                 </div>
                             </div>

                             <!-- Accommodation -->
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Accommodation Allowance</label>
                                     <input type="text" class="form-control" name="accommodation_allowance"
                                         id="accommodation_allowance"
                                         value="{{ $employee->salary->accommodation_allowance ?? '' }}">
                                 </div>

                                 <div class="row">
                                     <div class="col-6">
                                         <label class="form-label">Start Date</label>
                                         <input type="text" class="form-control datetimepicker"
                                             name="accommodation_start"
                                             value="{{ $employee->salary->accommodation_start ?? '' }}">
                                     </div>

                                     <div class="col-6">
                                         <label class="form-label">End Date</label>
                                         <input type="text" class="form-control datetimepicker" name="accommodation_end"
                                             value="{{ $employee->salary->accommodation_end ?? '' }}">
                                     </div>
                                 </div>
                             </div>

                             <!-- Other Allowance -->
                             <div class="col-md-6">
                                 <label class="form-label">Other Allowance</label>
                                 <input type="text" class="form-control" name="other_allowance"
                                     value="{{ $employee->salary->other_allowance ?? '' }}">
                             </div>

                             <!-- Deduction -->
                             <div class="col-md-6">
                                 <label class="form-label">Deduction if any</label>
                                 <input type="text" class="form-control" name="deduction"
                                     value="{{ $employee->salary->deduction ?? '' }}">
                             </div>

                         </div>
                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" id="saveSalaryBtn" class="btn btn-primary">Save</button>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- /Edit Bank -->

     <!-- Add Family -->
     <div class="modal fade" id="edit_familyinformation">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content ">
                 <div class="modal-header">
                     <h4 class="modal-title">Family Information</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="employeeForm" action="{{ route('employee.family.save') }}" method="POST">
                     @csrf

                     <input type="hidden" id="employee_id" name="employee_id" value="{{ $employee->id }}">

                     <div id="contactWrapper">

                         {{-- If editing (existing records) --}}
                         @if($employee->familyMembers && $employee->familyMembers->count() > 0)
                         @foreach($employee->familyMembers as $index => $member)
                         <div class="row g-3 contact-row p-4">

                             <input type="hidden" name="family_member_id[]" value="{{ $member->id }}">

                             <div class="col-md-4">
                                 <label class="form-label">Name <span class="text-danger">*</span></label>
                                 <input type="text" class="form-control" name="name[]" value="{{ $member->name }}">
                             </div>

                             <div class="col-md-4">
                                 <label class="form-label">Relationship</label>
                                 <input type="text" class="form-control" name="relationship[]"
                                     value="{{ $member->relationship }}">
                             </div>

                             <div class="col-md-3">
                                 <label class="form-label">Phone</label>
                                 <input type="text" class="form-control" name="phone[]" value="{{ $member->phone }}">
                             </div>

                             <div class="col-md-1 d-flex align-items-end">
                                 @if($index == $employee->familyMembers->count() - 1)
                                 <!-- Last existing row: show add button -->
                                 <button type="button" class="btn btn-success addRowBtn">+</button>
                                 @endif
                                 <button type="button" class="btn btn-danger removeRowBtn ms-1">-</button>
                             </div>

                         </div>
                         @endforeach
                         @else
                         {{-- If no records (add mode) --}}
                         <div class="row g-3 contact-row p-4">

                             <input type="hidden" name="family_member_id[]" value="">

                             <div class="col-md-4">
                                 <label class="form-label">Name <span class="text-danger">*</span></label>
                                 <input type="text" class="form-control" name="name[]">
                             </div>

                             <div class="col-md-4">
                                 <label class="form-label">Relationship</label>
                                 <input type="text" class="form-control" name="relationship[]">
                             </div>

                             <div class="col-md-3">
                                 <label class="form-label">Phone</label>
                                 <input type="text" class="form-control" name="phone[]">
                             </div>

                             <div class="col-md-1 d-flex align-items-end">
                                 <button type="button" class="btn btn-success addRowBtn">+</button>
                             </div>

                         </div>
                         @endif

                     </div>

                     <div class="modal-footer mt-3">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>
                 </form>


             </div>
         </div>
     </div>
     <!-- /Add Family -->

     <!-- Add Education -->
     <div class="modal fade" id="edit_education">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Education Information</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="educationForm" action="{{ route('employee.education.save') }}" method="POST">
                     @csrf
                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     <div id="educationWrapper">

                         @if($employee->educationaldetails->count())
                         @foreach($employee->educationaldetails as $key => $edu)
                         <div class="row g-3 education-row p-4">

                             <input type="hidden" name="education_id[]" value="{{ $edu->id }}">

                             <div class="col-md-6">
                                 <label class="form-label">Institution Name *</label>
                                 <input type="text" class="form-control" name="institution_name[]"
                                     value="{{ $edu->institution_name }}">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Course *</label>
                                 <input type="text" class="form-control" name="course[]" value="{{ $edu->course }}">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Duration</label>
                                 <input type="text" class="form-control" name="duration[]" value="{{ $edu->duration }}">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Completed Year *</label>
                                 <input type="text" class="form-control" name="year[]" value="{{ $edu->year }}">
                             </div>

                             <div class="col-md-12 mt-2 d-flex justify-content-end">
                                 <button type="button" class="btn btn-success addRowBtn">+</button>
                                 <button type="button" class="btn btn-danger removeRowBtn ms-2">-</button>
                             </div>

                         </div>
                         @endforeach
                         @else

                         <div class="row g-3 education-row p-4">

                             <div class="col-md-6">
                                 <label class="form-label">Institution Name *</label>
                                 <input type="text" class="form-control" name="institution_name[]">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Course *</label>
                                 <input type="text" class="form-control" name="course[]">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Duration</label>
                                 <input type="text" class="form-control" name="duration[]">
                             </div>

                             <div class="col-md-6">
                                 <label class="form-label">Completed Year *</label>
                                 <input type="text" class="form-control" name="year[]">
                             </div>

                             <div class="col-md-12 mt-2 d-flex justify-content-end">
                                 <button type="button" class="btn btn-success addRowBtn">+</button>
                             </div>

                         </div>

                         @endif

                     </div>

                     <div class="modal-footer mt-3">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>

                 </form>


             </div>
         </div>
     </div>
     <!-- /Add Education -->
     <!-- Add COURSES-ATTENDED -->
     <div class="modal fade" id="COURSES-ATTENDED">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">COURSES ATTENDED</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>

                 <form id="certificateForm">
                     @csrf
                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     <div class="modal-body pb-0">

                         <!-- BCSS -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">BCSS</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">BCSS Start</label>
                                     <input type="text" name="bcss_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->bcss_start ?? '' }}"
                                         placeholder="dd/mm/yyyy or NA">
                                 </div>
                             </div>
                         </div>

                         <!-- CSOC -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">CSOC</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">CSOC Start</label>
                                     <input type="text" name="csoc_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->csoc_start ?? '' }}"
                                         placeholder="dd/mm/yyyy or NA">
                                 </div>
                                 <div class="col-md-6">
                                     <label class="form-label">CSOC Expiry</label>
                                     <input type="text" name="csoc_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->csoc_expiry ?? '' }}"
                                         placeholder="dd/mm/yyyy or NA">
                                 </div>
                             </div>
                         </div>

                         <!-- Core Trade -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">Core Trade</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">Start</label>
                                     <input type="text" name="coretrade_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->coretrade_start ?? '' }}">
                                 </div>
                                 <div class="col-md-6">
                                     <label class="form-label">Expiry</label>
                                     <input type="text" name="coretrade_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->coretrade_expiry ?? '' }}">
                                 </div>
                             </div>
                         </div>

                         <!-- Work at Height -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">Work at Height</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">Start</label>
                                     <input type="text" name="wah_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->wah_start ?? '' }}">
                                 </div>
                                 <div class="col-md-6">
                                     <label class="form-label">Expiry</label>
                                     <input type="text" name="wah_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->wah_expiry ?? '' }}">
                                 </div>
                             </div>
                         </div>

                         <!-- Scissor Lift -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">Scissor Lift</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">Start</label>
                                     <input type="text" name="scissor_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->scissor_start ?? '' }}">
                                 </div>
                                 <div class="col-md-6">
                                     <label class="form-label">Expiry</label>
                                     <input type="text" name="scissor_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->scissor_expiry ?? '' }}">
                                 </div>
                             </div>
                         </div>

                         <!-- Rigger -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">Rigger & Signalman</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">Start</label>
                                     <input type="text" name="rigger_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->rigger_start ?? '' }}">
                                 </div>
                                 <div class="col-md-6">
                                     <label class="form-label">Expiry</label>
                                     <input type="text" name="rigger_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->rigger_expiry ?? '' }}">
                                 </div>
                             </div>
                         </div>

                         <!-- Others -->
                         <div class="mb-3">
                             <h6 class="fw-bold text-primary">Others</h6>
                             <div class="row">
                                 <div class="col-md-6">
                                     <label class="form-label">Course Name</label>
                                     <input type="text" name="other_course_name" class="form-control"
                                         value="{{ $employee->certificates->other_course_name ?? '' }}">
                                 </div>
                                 <div class="col-md-3">
                                     <label class="form-label">Start</label>
                                     <input type="text" name="other_start" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->other_start ?? '' }}">
                                 </div>
                                 <div class="col-md-3">
                                     <label class="form-label">Expiry</label>
                                     <input type="text" name="other_expiry" class="form-control datetimepicker"
                                         value="{{ $employee->certificates->other_expiry ?? '' }}">
                                 </div>
                             </div>
                         </div>

                         <div class="modal-footer">
                             <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                             <button type="submit" class="btn btn-primary">Save</button>
                         </div>
                     </div>
                 </form>

             </div>
         </div>
     </div>

     <!-- /Add Education -->

     <!-- Add Experience -->
     <div class="modal fade" id="edit_experience">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Company Information</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="experienceForm">
                     @csrf

                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     <div class="modal-body pb-0">

                         <ul class="nav nav-tabs" id="experienceTabs" role="tablist">
                             <li class="nav-item" role="presentation">
                                 <a class="nav-link active" data-bs-toggle="tab" href="#company-info">Company
                                     Information</a>
                             </li>
                             <li class="nav-item" role="presentation">
                                 <a class="nav-link" data-bs-toggle="tab" href="#summary">Previous Work Experience</a>
                             </li>
                         </ul>

                         <div class="tab-content pt-3">

                             <!-- TAB 1 -->
                             <div class="tab-pane fade show active" id="company-info">

                                 <div class="row">

                                     <input type="hidden" name="experience_id"
                                         value="{{ $employee->experience->id ?? '' }}">

                                     <div class="col-md-6">
                                         <label class="form-label">Previous Company Name *</label>
                                         <input type="text" name="previous_company_name" class="form-control"
                                             value="{{ $employee->experience->previous_company_name ?? '' }}" required>
                                     </div>

                                     <div class="col-md-6">
                                         <label class="form-label">Designation *</label>
                                         <input type="text" name="designation" class="form-control"
                                             value="{{ $employee->experience->designation ?? '' }}" required>
                                     </div>

                                     <div class="col-md-6">
                                         <label class="form-label">Start Date *</label>
                                         <input type="text" name="start_date" class="form-control datetimepicker"
                                             value="{{ $employee->experience->start_date ?? '' }}" required>
                                     </div>

                                     <div class="col-md-6">
                                         <label class="form-label">End Date *</label>
                                         <input type="text" name="end_date" class="form-control datetimepicker"
                                             value="{{ $employee->experience->end_date ?? '' }}" required>
                                     </div>

                                     <div class="col-md-6">
                                         <label class="form-label">Job Position / Title *</label>
                                         <input type="text" name="job_position" class="form-control"
                                             value="{{ $employee->experience->job_position ?? '' }}" required>
                                     </div>

                                     <div class="col-md-6">
                                         <label class="form-label">Salary *</label>
                                         <input type="text" name="salary" class="form-control"
                                             value="{{ $employee->experience->salary ?? '' }}" required>
                                     </div>

                                     <div class="col-md-12">
                                         <label class="form-label">Reason for leaving *</label>
                                         <input type="text" name="reason_for_leaving" class="form-control"
                                             value="{{ $employee->experience->reason_for_leaving ?? '' }}" required>
                                     </div>

                                     <div class="col-md-12">
                                         <label class="form-check-label d-flex align-items-center mt-0">
                                             <input class="form-check-input mt-0 me-2" type="checkbox"
                                                 name="present_working"
                                                 {{ isset($employee->experience->present_working) && $employee->experience->present_working == 1 ? 'checked' : '' }}>
                                             <span class="text-dark">Check if you are working currently</span>
                                         </label>
                                     </div>

                                 </div>
                             </div>

                             <!-- TAB 2 -->
                             <div class="tab-pane fade" id="summary">
                                 <div class="row">

                                     <div class="col-md-12 mb-3">
                                         <label class="form-label fw-bold">Total Work Experience in Construction</label>
                                         <div class="row g-2">
                                             <div class="col-md-6">
                                                 <input type="text" name="construction_company_name"
                                                     class="form-control"
                                                     value="{{ $employee->experience->construction_company_name ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="construction_years" class="form-control"
                                                     value="{{ $employee->experience->construction_years ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="construction_months" class="form-control"
                                                     value="{{ $employee->experience->construction_months ?? '' }}">
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label class="form-label fw-bold">Total Work Experience in Marine</label>
                                         <div class="row g-2">
                                             <div class="col-md-6">
                                                 <input type="text" name="marine_company_name" class="form-control"
                                                     value="{{ $employee->experience->marine_company_name ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="marine_years" class="form-control"
                                                     value="{{ $employee->experience->marine_years ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="marine_months" class="form-control"
                                                     value="{{ $employee->experience->marine_months ?? '' }}">
                                             </div>
                                         </div>
                                     </div>

                                     <div class="col-md-12 mb-3">
                                         <label class="form-label fw-bold">Total Work Experience in Other
                                             Sectors</label>
                                         <div class="row g-2">
                                             <div class="col-md-6">
                                                 <input type="text" name="other_company_name" class="form-control"
                                                     value="{{ $employee->experience->other_company_name ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="other_years" class="form-control"
                                                     value="{{ $employee->experience->other_years ?? '' }}">
                                             </div>
                                             <div class="col-md-3">
                                                 <input type="number" name="other_months" class="form-control"
                                                     value="{{ $employee->experience->other_months ?? '' }}">
                                             </div>
                                         </div>
                                     </div>

                                 </div>
                             </div>

                         </div>

                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>

                 </form>


             </div>
         </div>
     </div>
     <!-- /Add Experience -->
     <!-- Add Address -->
     <div class="modal fade" id="Address">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Address Details</h4>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>

                 <form id="addressForm">
                     @csrf
                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     <div class="modal-body">

                         <!-- TABS -->
                         <ul class="nav nav-tabs mb-3" id="addressTabs">
                             <li class="nav-item">
                                 <a class="nav-link active" data-bs-toggle="tab" href="#stayTab">Address of Staying</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link" data-bs-toggle="tab" href="#ofwasTab">Address in OFWAS</a>
                             </li>
                         </ul>

                         <div class="tab-content">

                             <!-- TAB 1 -->
                             <div class="tab-pane fade show active" id="stayTab">
                                 <label class="fw-bold mb-2">ADDRESS OF STAYING</label>

                                 <div id="stayAddressList">
                                     <div class="mb-2">
                                         <input name="stay_address_1" type="text" class="form-control"
                                             value="{{ $employee->address->stay_address_1 ?? '' }}"
                                             placeholder="Address 1">
                                     </div>

                                     <div class="mb-2">
                                         <input name="stay_address_2" type="text" class="form-control"
                                             value="{{ $employee->address->stay_address_2 ?? '' }}"
                                             placeholder="Address 2">
                                     </div>

                                     <div class="mb-2">
                                         <input name="stay_address_3" type="text" class="form-control"
                                             value="{{ $employee->address->stay_address_3 ?? '' }}"
                                             placeholder="Address 3">
                                     </div>

                                     <div class="mb-2">
                                         <input name="stay_address_4" type="text" class="form-control"
                                             value="{{ $employee->address->stay_address_4 ?? '' }}"
                                             placeholder="Address 4">
                                     </div>

                                     <div class="mb-2">
                                         <input name="stay_address_other" type="text" class="form-control"
                                             value="{{ $employee->address->stay_address_other ?? '' }}"
                                             placeholder="Address Others">
                                     </div>
                                 </div>
                             </div>

                             <!-- TAB 2 -->
                             <div class="tab-pane fade" id="ofwasTab">
                                 <label class="fw-bold mb-2">ADDRESS IN OFWAS</label>

                                 <div id="ofwasAddressList">
                                     <div class="mb-2">
                                         <input name="ofwas_address_1" type="text" class="form-control"
                                             value="{{ $employee->address->ofwas_address_1 ?? '' }}"
                                             placeholder="Address 1">
                                     </div>

                                     <div class="mb-2">
                                         <input name="ofwas_address_2" type="text" class="form-control"
                                             value="{{ $employee->address->ofwas_address_2 ?? '' }}"
                                             placeholder="Address 2">
                                     </div>

                                     <div class="mb-2">
                                         <input name="ofwas_address_3" type="text" class="form-control"
                                             value="{{ $employee->address->ofwas_address_3 ?? '' }}"
                                             placeholder="Address 3">
                                     </div>

                                     <div class="mb-2">
                                         <input name="ofwas_address_4" type="text" class="form-control"
                                             value="{{ $employee->address->ofwas_address_4 ?? '' }}"
                                             placeholder="Address 4">
                                     </div>

                                     <div class="mb-2">
                                         <input name="ofwas_address_other" type="text" class="form-control"
                                             value="{{ $employee->address->ofwas_address_other ?? '' }}"
                                             placeholder="Address Others">
                                     </div>
                                 </div>
                             </div>

                         </div>

                         <hr>

                         <!-- UTILITIES -->
                         <label class="fw-bold">Utilities to be Charged or Not?</label>

                         <div class="mt-2">
                             <input type="radio" name="utilities" value="yes" class="form-check-input mt-2"
                                 {{ ($employee->address->utilities ?? '') == 'yes' ? 'checked' : '' }}>
                             Yes, effective from
                             <input type="text" name="utilities_effective"
                                 value="{{ $employee->address->utilities_effective ?? '' }}"
                                 class="form-control d-inline w-auto ms-2 datetimepicker" placeholder="DD/MM/YYYY">
                         </div>

                         <div>
                             <input type="radio" name="utilities" value="no" class="form-check-input me-2"
                                 {{ ($employee->address->utilities ?? '') == 'no' ? 'checked' : '' }}>
                             No
                         </div>

                     </div>

                     <div class="modal-footer">
                         <button class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button class="btn btn-primary">Save</button>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- Add Job_Knowledge -->
     <div class="modal fade" id="Job_Knowledge">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Job Knowledge</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form id="interestedForm">
                     @csrf
                     <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                     <div class="modal-body pb-0">
                         <div class="row">

                             <!-- Previous Experience -->
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="col-form-label p-0">
                                         Previous Work Experience or Specialized in
                                         <span class="text-danger">*</span>
                                     </label>

                                     <select name="previous_experience[]" class="select2" multiple>
                                         @foreach($jobs as $job)
                                         <option value="{{ $job->id }}" @if(!empty($employee->previous_experience) &&
                                             in_array($job->id, $employee->previous_experience))
                                             selected
                                             @endif
                                             >
                                             {{ $job->jobs }}
                                         </option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                             <!-- Interested To Work -->
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="col-form-label p-0">
                                         Interested to work in/for
                                         <span class="text-danger">*</span>
                                     </label>

                                     <select name="interested_work[]" class="select2" multiple>
                                         @foreach($jobs as $job)
                                         <option value="{{ $job->id }}" @if(!empty($employee->interested_work) &&
                                             in_array($job->id, $employee->interested_work))
                                             selected
                                             @endif
                                             >
                                             {{ $job->jobs }}
                                         </option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                         </div>
                     </div>

                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>
                 </form>

             </div>
         </div>
     </div>
     <!-- Add Employee Success -->
     <div class="modal fade" id="success_modal" role="dialog">
         <div class="modal-dialog modal-dialog-centered modal-sm">
             <div class="modal-content">
                 <div class="modal-body">
                     <div class="text-center p-3">
                         <span class="avatar avatar-lg avatar-rounded bg-success mb-3"><i
                                 class="ti ti-check fs-24"></i></span>
                         <h5 class="mb-2">Employee Added Successfully</h5>
                         <p class="mb-3">
                             Stephan Peralt has been added with Client ID :
                             <span class="text-primary">#EMP - 0001</span>
                         </p>
                         <div>
                             <div class="row g-2">
                                 <div class="col-6">
                                     <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employees.html"
                                         class="btn btn-dark w-100">Back to List</a>
                                 </div>
                                 <div class="col-6">
                                     <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employee-details.html"
                                         class="btn btn-primary w-100">Detail Page</a>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- /Add Client Success -->

     <!-- Add Statuorty -->
     <div class="modal fade" id="add_bank_satutory">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Bank & Statutory</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form action="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employee-details.html">
                     <div class="modal-body pb-0">
                         <div class="border-bottom mb-4">
                             <h5 class="mb-3">Basic Salary Information</h5>
                             <div class="row mb-2">
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">Salary basis
                                             <span class="text-danger"> *</span></label>
                                         <select class="select">
                                             <option>Select</option>
                                             <option>Weekly</option>
                                             <option>Monthly</option>
                                             <option>Annualy</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">Salary basis</label>
                                         <input type="text" class="form-control" value="$" />
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">Payment type</label>
                                         <select class="select">
                                             <option>Select</option>
                                             <option>Cash</option>
                                             <option>Debit Card</option>
                                             <option>Mobile Payment</option>
                                         </select>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <div class="border-bottom mb-4">
                             <h5 class="mb-3">PF Information</h5>
                             <div class="row mb-2">
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">PF contribution
                                             <span class="text-danger"> *</span></label>
                                         <select class="select">
                                             <option>Select</option>
                                             <option>Employee Contribution</option>
                                             <option>Employer Contribution</option>
                                             <option>Provident Fund Interest</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">PF No</label>
                                         <input type="text" class="form-control" />
                                     </div>
                                 </div>
                                 <div class="col-md-4">
                                     <div class="mb-3">
                                         <label class="form-label">Employee PF rate</label>
                                         <input type="text" class="form-control" />
                                     </div>
                                 </div>
                                 <div class="col-md-6">
                                     <div class="mb-3">
                                         <label class="form-label">Additional rate</label>
                                         <select class="select">
                                             <option>Select</option>
                                             <option>ESI</option>
                                             <option>EPS</option>
                                             <option>EPF</option>
                                         </select>
                                     </div>
                                 </div>
                                 <div class="col-md-6">
                                     <div class="mb-3">
                                         <label class="form-label">Total rate</label>
                                         <input type="text" class="form-control" />
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <h5 class="mb-3">ESI Information</h5>
                         <div class="row">
                             <div class="col-md-4">
                                 <div class="mb-3">
                                     <label class="form-label">ESI contribution<span class="text-danger">
                                             *</span></label>
                                     <select class="select">
                                         <option>Select</option>
                                         <option>Employee Contribution</option>
                                         <option>Employer Contribution</option>
                                         <option>Maternity Benefit</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="mb-3">
                                     <label class="form-label">ESI Number</label>
                                     <input type="text" class="form-control" />
                                 </div>
                             </div>
                             <div class="col-md-4">
                                 <div class="mb-3">
                                     <label class="form-label">Employee ESI rate<span class="text-danger">
                                             *</span></label>
                                     <input type="text" class="form-control" />
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Additional rate</label>
                                     <select class="select">
                                         <option>Select</option>
                                         <option>ESI</option>
                                         <option>EPS</option>
                                         <option>EPF</option>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="mb-3">
                                     <label class="form-label">Total rate</label>
                                     <input type="text" class="form-control" />
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">
                             Cancel
                         </button>
                         <button type="submit" class="btn btn-primary">Save</button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
     <!-- /Add Statuorty -->

     <!-- Asset Information -->
     <div class="modal fade" id="asset_info">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Asset Information</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <div class="modal-body">
                     <div class="bg-light p-3 rounded d-flex align-items-center mb-3">
                         <span class="avatar avatar-lg flex-shrink-0 me-2">
                             <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/laptop.jpg"
                                 alt="img" class="ig-fluid rounded-circle" />
                         </span>
                         <div>
                             <h6>Dell Laptop - #343556656</h6>
                             <p class="fs-13">
                                 <span class="text-primary">AST - 001 </span><i
                                     class="ti ti-point-filled text-primary"></i> Assigned on
                                 22 Nov, 2022 10:32AM
                             </p>
                         </div>
                     </div>
                     <div class="row">
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Type</p>
                                 <p class="text-gray-9">Laptop</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Brand</p>
                                 <p class="text-gray-9">Dell</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Category</p>
                                 <p class="text-gray-9">Computer</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Serial No</p>
                                 <p class="text-gray-9">3647952145678</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Cost</p>
                                 <p class="text-gray-9">$800</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Vendor</p>
                                 <p class="text-gray-9">Compusoft Systems Ltd.,</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Warranty</p>
                                 <p class="text-gray-9">12 Jan 2022 - 12 Jan 2026</p>
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <p class="fs-13 mb-0">Location</p>
                                 <p class="text-gray-9">46 Laurel Lane, TX 79701</p>
                             </div>
                         </div>
                     </div>
                     <div>
                         <p class="fs-13 mb-2">Asset Images</p>
                         <div class="d-flex align-items-center">
                             <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/laptop-01.jpg"
                                 alt="img" class="img-fluid rounded me-2" />
                             <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/laptop-2.jpg"
                                 alt="img" class="img-fluid rounded me-2" />
                             <img src="https://preadmin.dreamstechnologies.com/html/hrms/template-1/assets/img/laptop-3.jpg"
                                 alt="img" class="img-fluid rounded" />
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- /Asset Information -->

     <!-- Refuse -->
     <div class="modal fade" id="refuse_msg">
         <div class="modal-dialog modal-dialog-centered modal-md">
             <div class="modal-content">
                 <div class="modal-header">
                     <h4 class="modal-title">Raise Issue</h4>
                     <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                         aria-label="Close">
                         <i class="ti ti-x"></i>
                     </button>
                 </div>
                 <form action="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employee-details.html">
                     <div class="modal-body pb-0">
                         <div class="row">
                             <div class="col-md-12">
                                 <div class="mb-3">
                                     <label class="form-label">Description<span class="text-danger"> *</span></label>
                                     <textarea class="form-control" rows="4"></textarea>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="modal-footer">
                         <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">
                             Cancel
                         </button>
                         <button type="submit" class="btn btn-primary">Submit</button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
     <!-- /Refuse -->

     <!-- Delete Modal -->
     <div class="modal fade" id="delete_modal">
         <div class="modal-dialog modal-dialog-centered modal-sm">
             <div class="modal-content">
                 <div class="modal-body text-center">
                     <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                         <i class="ti ti-trash-x fs-36"></i>
                     </span>
                     <h4 class="mb-1">Confirm Delete</h4>
                     <p class="mb-3">
                         You want to delete all the marked items, this cant be undone
                         once you delete.
                     </p>
                     <div class="d-flex justify-content-center">
                         <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/employee-details.html"
                             class="btn btn-danger">Yes, Delete</a>
                     </div>
                 </div>
             </div>
         </div>
     </div>



     @include('footer')

     <script>
     const nationalitySelect = document.getElementById("nationalitySelect");
     const otherBox = document.getElementById("otherNationalityBox");

     nationalitySelect.addEventListener("change", function() {
         if (this.value === "Others") {
             otherBox.style.display = "block";
         } else {
             otherBox.style.display = "none";
         }
     });
     </script>
     <script>
     document.getElementById("addStayAddress").onclick = function() {
         let div = document.createElement("div");
         div.innerHTML =
             '<div class="mb-2"><input type="text" class="form-control" placeholder="New Address"></div>';
         document.getElementById("stayAddressList").appendChild(div);
     };

     document.getElementById("addOfwasAddress").onclick = function() {
         let div = document.createElement("div");
         div.innerHTML =
             '<div class="mb-2"><input type="text" class="form-control" placeholder="New Address"></div>';
         document.getElementById("ofwasAddressList").appendChild(div);
     };
     </script>
     <script>
     $('#editEmployeeForm').on('submit', function(e) {
         e.preventDefault();
         $('span.error-text').text('');

         let formData = new FormData(this);
         let submitBtn = $(this).find('button[type="submit"]');

         submitBtn.prop('disabled', true)
             .html('<i class="fa fa-spinner fa-spin"></i> Updating...');

         $.ajax({
             url: $(this).attr('action'),
             method: 'POST',
             data: formData,
             processData: false,
             contentType: false,
             dataType: 'json',

             success: function(response) {
                 if (response.success) {
                     Swal.fire({
                         icon: 'success',
                         title: 'Updated Successfully',
                         timer: 2000,
                         showConfirmButton: false
                     });

                     location.reload();
                 }
             },

             error: function(xhr) {
                 if (xhr.status === 422) {
                     let errors = xhr.responseJSON.errors;
                     $.each(errors, function(key, value) {
                         $('span.' + key + '_error').text(value[0]);
                     });

                     Swal.fire({
                         icon: 'error',
                         title: 'Validation Error',
                         text: 'Please check the highlighted fields.',
                         timer: 2500,
                         showConfirmButton: false
                     });

                 } else {
                     Swal.fire({
                         icon: 'error',
                         title: 'Error',
                         text: 'Something went wrong!'
                     });
                 }
             },

             complete: function() {
                 submitBtn.prop('disabled', false).html('Save');
             }
         });
     });
     $('#edit_company').on('change', function() {
         let companyId = $(this).val();
         let companyCode = $(this).find(':selected').data('code');

         if (companyId === "") {
             $('#edit_employee_id').val("");
             return;
         }

         // Fetch next company-based employee ID
         $.ajax({
             url: "/employees/next-id/" + companyId,
             type: "GET",
             success: function(res) {
                 $('#edit_employee_id').val(res.next_id);
             }
         });
     });
     $('#edit_department').on('change', function() {
         let deptId = $(this).val();

         $.ajax({
             url: "/designations/get/" + deptId,
             type: "GET",
             success: function(res) {
                 $('#edit_designation').empty();
                 $('#edit_designation').append('<option value="">Select Designation</option>');

                 $.each(res, function(key, value) {
                     $('#edit_designation').append('<option value="' + value.id + '">' +
                         value.name + '</option>');
                 });
             }
         });
     });
     </script>
     <script>
     $(document).ready(function() {
         $('#basicInfoForm').on('submit', function(e) {
             e.preventDefault();

             // Clear previous errors
             $('.text-danger').text('');

             let employeeId = {
                 {
                     $employee - > id
                 }
             };
             let formData = $(this).serialize();

             $.ajax({
                 url: "{{ url('/employee-basic-details') }}/" + employeeId,
                 type: "POST",
                 data: formData,
                 headers: {
                     'X-CSRF-TOKEN': "{{ csrf_token() }}"
                 },
                 success: function(response) {
                     // Optionally, show a success message or close modal
                     Swal.fire({
                         icon: 'success',
                         title: 'Success!',
                         text: 'Basic details updated successfully!',
                         timer: 2000,
                         showConfirmButton: false
                     });

                     // Optional: close modal if inside one
                     $("#basicInfoModal").modal('hide');
                     // You can also reload part of the page with updated info
                 },
                 error: function(xhr) {
                     if (xhr.status === 422) {
                         // Laravel validation error
                         let errors = xhr.responseJSON.errors;

                         $.each(errors, function(key, value) {
                             $('.error-' + key).text(value[
                                 0]); // show first error for each field
                         });
                     } else {
                         $.ajax({
                             url: "/employee-basic-details/{{ $employee->id }}",
                             type: "POST",
                             data: $("#basicInfoForm").serialize(),
                             success: function(response) {
                                 Swal.fire({
                                     icon: 'success',
                                     title: 'Success!',
                                     text: 'Basic details updated successfully!',
                                     timer: 2000,
                                     showConfirmButton: false
                                 });

                                 $("#basicInfoModal").modal(
                                     'hide'); // Optional: close modal
                             },
                             error: function(xhr) {
                                 Swal.fire({
                                     icon: 'error',
                                     title: 'Oops!',
                                     text: 'Something went wrong. Please try again.',
                                 });
                             }
                         });

                     }
                 }
             });
         });

         // Show "Other Nationality" input dynamically
         $('#nationalitySelect').on('change', function() {
             if ($(this).val() === 'Others') {
                 $('#otherNationalityBox').show();
             } else {
                 $('#otherNationalityBox').hide();
             }
         });
     });

     $(document).ready(function() {
         // Initialize the datetime picker


         // Handle form submission
         $('#bankDetailsForm').on('submit', function(e) {
             e.preventDefault(); // Prevent the default form submission

             // Clear any previous errors
             $('.text-danger').text('');

             // Get form data
             let formData = $(this).serialize();

             // Perform AJAX request
             $.ajax({
                 url: '/employee/{{ $employee->id }}/bank-details', // Use the correct route
                 type: 'POST', // Or 'PUT' if you're updating the data
                 data: formData,
                 headers: {
                     'X-CSRF-TOKEN': "{{ csrf_token() }}"
                 },
                 success: function(response) {
                     Swal.fire({
                         icon: 'success',
                         title: 'Updated!',
                         text: 'Bank details saved successfully',
                         timer: 2000,
                         showConfirmButton: false
                     });
                     $('#edit_bank').modal('hide');
                     // Optionally, update the UI with new data
                 },
                 error: function(xhr) {
                     if (xhr.status === 422) { // Validation errors
                         let errors = xhr.responseJSON.errors;
                         $.each(errors, function(key, value) {
                             // Display error message next to the relevant field
                             $('.error-' + key).text(value[0]);
                         });
                     } else {
                         Swal.fire({
                             icon: 'error',
                             title: 'Error!',
                             text: 'Something went wrong. Please try again.'
                         });
                     }
                 }
             });
         });
     });


     $(document).ready(function() {
         $('#personalDetailsForm').on('submit', function(e) {
             e.preventDefault(); // Prevent the default form submission

             var formData = new FormData(this); // Serialize form data
             var employeeId = $('#employee_id').val(); // Get employee ID


             $.ajax({
                 url: "{{ route('employee.personal-details.save') }}", // Single route for both

                 type: 'POST',
                 data: formData,
                 headers: {
                     'X-CSRF-TOKEN': "{{ csrf_token() }}"
                 },
                 processData: false,
                 contentType: false,
                 success: function(response) {
                     // Show success message
                     Swal.fire({
                         icon: 'success',
                         title: 'Success!',
                         text: 'Employee personal details saved successfully.',
                     }).then(() => {
                         // Redirect or refresh the page
                         window.location.reload();
                     });
                 },
                 error: function(xhr, status, error) {
                     // Handle error response
                     Swal.fire({
                         icon: 'error',
                         title: 'Oops...',
                         text: 'Something went wrong! Please try again.',
                     });
                 }
             });
         });
     });
     </script>

     <script>
     $("#saveEmergencyBtn").on("click", function(e) {
         e.preventDefault();
         $.ajax({
             url: "{{ route('employee.emergency.store', $employee->id) }}",
             type: "POST",
             data: new FormData($("#emergencyForm")[0]),
             contentType: false,
             processData: false,

             success: function(res) {
                 Swal.fire({
                     icon: 'success',
                     title: 'Saved Successfully!',
                     text: res.message,
                     confirmButtonColor: '#3085d6',
                 }).then(() => {
                     location.reload(); // 🔥 refresh page after clicking OK
                 });
             },

             error: function(xhr) {
                 if (xhr.status === 422) {
                     let html = "";
                     $.each(xhr.responseJSON.errors, function(key, val) {
                         html += "• " + val[0] + "<br>";
                     });

                     Swal.fire({
                         icon: 'error',
                         title: 'Validation Error',
                         html: html,
                         confirmButtonColor: '#d33'
                     });

                 } else {
                     Swal.fire({
                         icon: 'error',
                         title: 'Oops!',
                         text: 'Something went wrong. Please try again.',
                     });
                 }
             }
         });
     });

     $('#agentForm').on('submit', function(e) {
         e.preventDefault();

         $.ajax({
             url: "{{ route('agent.save') }}",
             type: "POST",
             data: $(this).serialize(),

             success: function(res) {

                 Swal.fire({
                     icon: 'success',
                     title: 'Success!',
                     text: res.message
                 }).then(() => {
                     location.reload();
                 });

             },

             error: function(xhr) {

                 // If validation error (Laravel returns 422)
                 if (xhr.status === 422) {

                     let errors = xhr.responseJSON.errors;
                     let errorList = "";

                     $.each(errors, function(key, val) {
                         errorList += "• " + val[0] + "<br>";
                     });

                     Swal.fire({
                         icon: 'error',
                         title: 'Validation Error',
                         html: errorList,
                         confirmButtonColor: '#d33'
                     });

                 } else {
                     Swal.fire({
                         icon: 'error',
                         title: 'Server Error',
                         text: 'Something went wrong.'
                     });
                 }
             }
         });
     });

     $('#salaryForm').on('submit', function(e) {
         e.preventDefault();

         $.ajax({
             url: "{{ route('employee.salary.save') }}",
             type: "POST",
             data: $(this).serialize(),

             success: function(res) {
                 Swal.fire({
                     icon: "success",
                     title: "Success",
                     text: res.message,
                 }).then(() => {
                     location.reload();
                 });
             },

             error: function(xhr) {
                 if (xhr.status === 422) {
                     let errors = xhr.responseJSON.errors;
                     let html = "";

                     $.each(errors, function(key, val) {
                         html += "• " + val[0] + "<br>";
                     });

                     Swal.fire({
                         icon: "error",
                         title: "Required Fields Missing",
                         html: html
                     });
                 } else {
                     Swal.fire("Error", "Something went wrong", "error");
                 }
             }
         });
     });

     document.addEventListener("click", function(e) {

         // ADD ROW
         if (e.target.classList.contains("addRowBtn")) {

             const row = e.target.closest(".contact-row");
             const clone = row.cloneNode(true);

             // Clear input values in the new row
             clone.querySelectorAll("input").forEach(input => input.value = "");

             // Change + to - for delete
             clone.querySelector(".addRowBtn").outerHTML =
                 '<button type="button" class="btn btn-danger removeRowBtn">-</button>';

             // Append new row
             document.getElementById("contactWrapper").appendChild(clone);
         }

         // REMOVE ROW
         if (e.target.classList.contains("removeRowBtn")) {
             e.target.closest(".contact-row").remove();
         }

     });
     $("#employeeForm").on("submit", function(e) {
         e.preventDefault();

         // Clear previous errors
         $(".error").text("");

         // Check mandatory fields
         var isValid = true;
         $("input[name='name[]']").each(function() {
             if ($(this).val() === "") {
                 // Add span for error dynamically if not present
                 if (!$(this).next(".nameError").length) {
                     $(this).after('<span class="text-danger nameError"></span>');
                 }
                 $(this).next(".nameError").text("Name is required.");
                 isValid = false;
             }
         });

         if (!isValid) {
             return;
         }

         // Collect form data
         var formData = $(this).serialize();

         // AJAX request
         $.ajax({
             url: $(this).attr("action"),
             type: "POST",
             data: formData,
             success: function(response) {
                 // ✅ Use 'response' instead of 'res'
                 Swal.fire({
                     icon: 'success',
                     title: 'Saved Successfully!',
                     text: response.message,
                     confirmButtonColor: '#3085d6',
                 }).then(() => {
                     location.reload(); // refresh page after clicking OK
                 });
             },
             error: function(xhr, status, error) {
                 console.log(xhr.responseText); // debug server errors
                 Swal.fire({
                     icon: 'error',
                     title: 'Oops!',
                     text: 'Something went wrong. Please try again.',
                 });
             }
         });
     });

     $(document).ready(function() {

         // Function to initialize datetimepicker


         // Add new row
         $(document).on('click', '.addRowBtn', function() {
             var $row = $(this).closest('.education-row');

             // Clone the row WITHOUT any bound data/events
             var $newRow = $row.clone(false);

             // Clear input values
             $newRow.find('input').val('');



             // Append new row
             $('#educationWrapper').append($newRow);

             // Show buttons
             $newRow.find('.addRowBtn').show();
             $newRow.find('.removeRowBtn').show();
         });

         // Remove row
         $(document).on('click', '.removeRowBtn', function() {
             var totalRows = $('#educationWrapper .education-row').length;
             if (totalRows > 1) {
                 $(this).closest('.education-row').remove();
             } else {
                 Swal.fire('Notice', 'At least one row is required.', 'info');
             }
         });

         // AJAX submit
         $('#educationForm').submit(function(e) {
             e.preventDefault();
             var formData = $(this).serialize();

             $.ajax({
                 url: $(this).attr('action'),
                 type: 'POST',
                 data: formData,
                 success: function(res) {
                     Swal.fire({
                         icon: 'success',
                         title: 'Success!',
                         text: res.message
                     }).then(() => location.reload());
                 },
                 error: function(xhr) {
                     if (xhr.status === 422) {
                         Swal.fire({
                             icon: 'error',
                             title: 'Validation Error',
                             text: 'Please fill all required fields'
                         });
                     } else {
                         Swal.fire({
                             icon: 'error',
                             title: 'Oops!',
                             text: 'Something went wrong. Please try again.'
                         });
                     }
                 }
             });
         });

     });

     $('#experienceForm').on('submit', function(e) {
         e.preventDefault();

         let formData = new FormData(this);

         $.ajax({
             url: "{{ route('employee.experience.save') }}",
             type: "POST",
             data: formData,
             processData: false,
             contentType: false,

             success: function(response) {
                 Swal.fire({
                     icon: 'success',
                     title: response.message,
                     confirmButtonText: 'OK',
                 }).then(() => {
                     window.location.reload(); // Reload after clicking OK
                 });
             },

             error: function(xhr) {
                 let msg = "Validation Error";

                 if (xhr.responseJSON && xhr.responseJSON.message) {
                     msg = xhr.responseJSON.message;
                 }

                 Swal.fire({
                     icon: 'error',
                     title: 'Error',
                     text: msg
                 });

                 console.log("ERROR RESPONSE:", xhr);
             }



         });
     });
     $("#certificateForm").submit(function(e) {
         e.preventDefault();

         $.ajax({
             url: "{{ route('employee.course.save') }}",
             method: "POST",
             data: $(this).serialize(),
             success: function(res) {
                 Swal.fire({
                     icon: "success",
                     title: "Success",
                     text: res.message,
                     confirmButtonText: "OK"
                 }).then(() => {
                     location.reload(); // Reload page after OK click
                 });
             },
             error: function() {
                 Swal.fire({
                     icon: "error",
                     title: "Error",
                     text: "Something went wrong",
                     confirmButtonText: "OK"
                 });
             }

         });
     });

     $('#addressForm').on('submit', function(e) {
         e.preventDefault();

         $.ajax({
             url: "{{ route('employee.address.save') }}",
             type: "POST",
             data: $(this).serialize(),

             success: function(res) {
                 Swal.fire({
                     icon: "success",
                     title: "Success",
                     text: res.message,
                     confirmButtonText: "OK"
                 }).then(() => {
                     location.reload();
                 });
             },

             error: function() {
                 Swal.fire("Error", "Something went wrong", "error");
             }
         });
     });
     $('#interestedForm').on('submit', function(e) {
         e.preventDefault();

         $.ajax({
             url: "{{ route('employee.interested.save') }}",
             type: "POST",
             data: $(this).serialize(),
             success: function(res) {
                 Swal.fire({
                     icon: "success",
                     title: "Success",
                     text: res.message
                 }).then(() => {
                     location.reload(); // reload on OK
                 });
             },
             error: function(xhr) {
                 let msg = "Something went wrong";

                 if (xhr.responseJSON && xhr.responseJSON.errors) {
                     msg = Object.values(xhr.responseJSON.errors).join("\n");
                 }

                 Swal.fire("Error", msg, "error");
             }
         });
     });
     </script>