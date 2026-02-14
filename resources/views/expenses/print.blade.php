 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Quotation</h2>
                
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 <div class="mb-2">
                     <a href="{{ route('estimates.download', $quotation->id) }}"
                         class="btn btn-dark d-flex align-items-center" target="_blank">
                         <i class="ti ti-download me-2"></i>Download
                     </a>
                 </div>
             </div>

         </div>
         <!-- /Breadcrumb -->

         <!-- Invoices -->
         <div>
             <div class="row">
                 <div class="col-sm-10 mx-auto">
                     <a href="{{ route('estimates')}}"
                         class="back-icon d-flex align-items-center fs-12 fw-medium mb-3 d-inline-flex">
                         <span class=" d-flex justify-content-center align-items-center rounded-circle me-2">
                             <i class="ti ti-arrow-left"></i>
                         </span>
                         Back to List
                     </a>
                     <div class="card">
                         <div class="card-body">

                             <!-- HEADER -->
                             <div class="row align-items-center ">
                                 <div class="col-md-12 d-flex align-items-center">
                                     <!-- Logo on the left -->
                                     <div class="me-4">
                                         <img src="{{ asset('assets/img/logo.png')}}" class="img-fluid"
                                             style="max-width:180px;"> <!-- Bigger logo -->
                                     </div>

                                     <!-- Company details -->
                                     <div class="flex-grow-1 text-center">
                                         <h2 class="fw-bold mb-1" style="font-size: 28px;">QUALITY TECHNOLOGY PTE LTD
                                         </h2>
                                         <h5 class="fw-semibold mb-2" style="font-size: 18px;">GST & UEN No: 201943724H
                                         </h5>
                                         <p class="mb-1" style="font-size: 16px;">
                                             65 Sims Avenue, #08-05, Yi Xiu Factory Building, Singapore - 387418
                                         </p>
                                         <p class="mb-0" style="font-size: 16px;">
                                             TEL: +65 6980 6774, 9886 7100, Email: QualityProject369@gmail.com
                                         </p>
                                     </div>
                                 </div>

                             </div>
                             <h1 style="text-align:center; 
           margin:0; 
           font-size:16px; 
           font-weight:700; 
           border-top:1px solid #ccc; 
           border-bottom:1px solid #ccc; 
           padding:4px 0;margin-top:2px;margin-bottom:4px;">
                                 QUOTATION
                             </h1>

                             <!-- CUSTOMER DETAILS -->
                             <div class="row border-bottom mb-3 pb-2">
                                 <div class="col-md-6">
                                     <p class="fw-semibold text-dark mb-2">To</p>

                                     <!-- Company Details -->
                                     <h4 class="mb-1">{{ $quotation->company->name }}</h4>
                                     <p class="mb-1">{{ $quotation->company->address }}</p>
                                     <p class="mb-1">{{ $quotation->company->country }}</p>
                                     <p class="mb-1">{{ $quotation->company->postal_code }}</p>

                                     <p class="fw-medium mt-2 mb-0">Attention to:</p>
                                    <h6 class="fst-italic">{{ $quotation->contacts->contact_person}} ({{ $quotation->contacts->designation}} , {{ $quotation->contacts->hp_no}})</h6>
                                    <!-- NAME AND CONTACT DETAILS (BASED ON CLIENT DETAILS) -->
                                 </div>

                                 <div class="col-md-6 text-end">
                                     <h5 class="text-gray mb-1">
                                         Quotation No:
                                         <span class="text-primary">{{ $quotation->quotation_no }}</span>
                                     </h5>

                                     <p class="mb-1 fw-medium">
                                         Date:
                                         <span
                                             class="text-dark">{{ \Carbon\Carbon::parse($quotation->created_at)->format('d-m-Y') }}</span>
                                     </p>

                                     <p class="mb-1 fw-medium">
                                         Representative:
                                         <span class="text-dark">{{ $quotation->employee->username ?? 'N/A' }}</span>
                                     </p>

                                     <p class="mb-1 fw-medium">
                                         Designation:
                                         <span
                                             class="text-dark">{{ $quotation->employee->designation->name ?? 'N/A' }}</span>
                                     </p>

                                     <p class="mb-1 fw-medium">
                                         Contact:
                                         <span class="text-dark">{{ $quotation->employee->phone ?? 'N/A' }}</span>
                                     </p>

                                     <p class="mb-2 fw-medium">
                                         Email:
                                         <span class="text-dark">{{ $quotation->employee->email ?? 'N/A' }}</span>
                                     </p>



                                 </div>

                             </div>

                             <!-- SUBJECT -->
                             <div class="mb-3">
                                 <p class="fw-medium mb-1">Subject:</p>
                                 <h6 class="text-center text-dark fw-semibold">QUOTATION FOR SUPPLY OF WORKERS</h6>
                             </div>

                             <!-- INTRO LINE -->
                             <p class="mb-3">
                                 With reference to the requirement, we are pleased to submit our best quotation for your
                                 kind consideration, as follows:
                             </p>

                             <!-- WORKER RATE TABLE -->
                             <div class="table-responsive mb-3">
                                 <table class="table table-bordered text-center align-middle">
                                     <thead class="table-light">
                                         <tr>
                                             <th style="width: 33%;">Designation / Job Title</th>
                                             <th style="width: 33%;">
                                                 BASIC / Day<br>(Including Sunday/PH)<br>upto 10 hours per day
                                             </th>
                                             <th style="width: 33%;">
                                                 Over Time (OT)<br>After 19.00pm
                                             </th>
                                         </tr>
                                     </thead>

                                     <tbody>
                                         @foreach($quotation->items as $item)
                                         <tr>
                                             <td>{{ $item['designation'] }}</td>
                                             <td>
                                                 ({{ $item['basic'] }}) FLAT RATE / Day<br>
                                                 <span class="text-muted">(eg 8.00am to 19.00pm)</span>
                                             </td>
                                             <td>$( {{ $item['ot'] }} )/Hr</td>
                                         </tr>
                                         @endforeach
                                     </tbody>

                                 </table>

                             </div>


                             <!-- TERMS & CONDITIONS -->
                             <div class="border-bottom mb-3 pb-3">
                                 <h5 class="fw-bold mb-3">Terms & Conditions :-</h5>

                                 <p><b>1. Working Hours :</b> Monday to Saturday - 8:00 hrs to 19:00 hrs, 2 hours
                                     Compulsary OT flat Rate.
                                     After 19:00 hrs considered flat rate and Sunday / Public Holiday working is
                                     OPTIONAL.</p>

                                 <p><b>2. Transport & Accomodation :</b> QUALITY TECHNOLOGY PTE LTD will provide
                                     accommodation & transportation.</p>

                                 <p><b>3. Time Cards / Sheets :</b> Client’s Authorized personnel shall sign the card
                                     daily and handover within 2 working days after every 15 days.</p>

                                 <p><b>4. Invoices :</b> Will be submitted once every 15 days.</p>

                                 <p><b>5. Payment Terms :</b> 7 days (based on agreement). Time card must be sent via
                                     email.
                                     If payment not made within 7 days, Quality Technology has right to stop Work or
                                     Workers anytime.</p>

                                 <p><b>6. Medical :</b> Client must inform immediately for any medical issues. No
                                     medical bills will be back charged without approval.</p>

                                 <p><b>7. Termination :</b> Seven (7) days written notice required.</p>

                                 <p><b>8. Replacement :</b> Worker replacement provided if not up to standard.</p>
                             </div>

                             <!-- SIGNATURE SECTION -->
                             <div class="row border-bottom mb-3 pb-3">
                                 <div class="col-md-6">
                                     <h4 class="fw-bold mb-2">QUALITY TECHNOLOGY PTE LTD</h4>

                                     <p><b>Name                    :</b> JALEEL NOUROULLAH</p>
                                     <p><b>Designation             :</b> DIRECTOR</p>
                                     <p><b>Signature & Co. Stamp   :</b></p> 

                                     <br>
                                     <p><b>Date                    :</b> ____________</p>
                                 </div>

                                 <div class="col-md-6">
                                     <h4 class="fw-bold mb-2">{{ $quotation->company->name }}</h4>

                                     <p><b>Name                     :</b> _______________________</p>
                                     <p><b>Designation              :</b> _______________________</p>
                                     <p><b>Signature & Co. Stamp    :</b></p>

                                     <br>
                                     <p><b>Date                     :</b> ____________</p>
                                 </div>
                             </div>

                             <!-- FOOTER LOGOS -->
                             <div class="text-center mt-3">
                                 <img src="{{ asset('assets/img/print/img.png')}}" style="height:120px; width:auto;">
                                 <img src="{{ asset('assets/img/print/img2.png') }}" style="height:120px; width:auto;">
                                 <img src="{{ asset('assets/img/print/img3.png') }}" style="height:120px; width:auto;">
                                 <img src="{{ asset('assets/img/print/img4.png') }}" style="height:120px; width:auto;">
                             </div>

                         </div>
                     </div>

                 </div>
             </div>
         </div>
         <!-- /Invoices -->

         <!-- <div class="d-flex justify-content-center align-items-center mb-4">
                    <a href="#" class="btn btn-primary d-flex justify-content-center align-items-center me-2"><i class="ti ti-printer me-2"></i>Print Invoice</a>
                    <a href="#" class="btn btn-white d-flex justify-content-center align-items-center border"><i class="ti ti-copy me-2"></i>Clone Invoice</a>
                </div> -->
     </div>


 </div>
 <!-- /Page Wrapper -->

 @include('footer')