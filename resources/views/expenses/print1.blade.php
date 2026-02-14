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
                                     <h6 class="fst-italic">{{ $quotation->contacts->contact_person}}
                                         ({{ $quotation->contacts->designation}} , {{ $quotation->contacts->hp_no}})
                                     </h6>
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
                             <!-- <div class="mb-3">
                                 <p class="fw-medium mb-1">Subject:</p>
                                 <h6 class="text-center text-dark fw-semibold">QUOTATION FOR SUPPLY OF WORKERS</h6>
                             </div> -->

                             <!-- INTRO LINE -->
                             <p class="mb-3">
                                 We thank you for your invitation to quote, and we are pleased to submit our quotation
                                 as below:
                             </p>
                             <div class="mb-3 d-flex align-items-center">
                                 <p class="fw-medium mb-0 me-2">Project:</p>
                                 <h6 class="text-dark fw-semibold mb-0">{{$quotation->other_info}}</h6>
                             </div>

                             <!-- WORKER RATE TABLE -->
                             <div class="table-responsive mb-3">
                                 @php
                                 $subTotal = 0;
                                 foreach($quotation->items as $item) {
                                 $subTotal += $item['amount'];
                                 }
                                 $gst = $subTotal * 0.09; // 9% GST
                                 $grandTotal = $subTotal + $gst;
                                 @endphp

                                 <table class="table table-bordered text-center align-middle">
                                     <thead class="table-light">
                                         <tr>
                                             <th>S No</th>
                                             <th>Description of the Work</th>
                                             <th>QTY</th>
                                             <th>UOM</th>
                                             <th>Unit Price</th>
                                             <th>Amount ($)</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                         @foreach($quotation->items as $item)
                                         <tr>
                                             <td>{{ $item['sno'] }}</td>
                                             <td>{{ $item['description'] }}</td>
                                             <td>{{ $item['qty'] }}</td>
                                             <td>{{ $item['uom'] }}</td>
                                             <td>{{ number_format($item['unit'], 2) }}</td>
                                             <td>{{ number_format($item['amount'], 2) }}</td>
                                         </tr>
                                         @endforeach
                                         <!-- Subtotal -->
                                         <tr>
                                             <td colspan="5" class="text-end fw-bold">Sub Total</td>
                                             <td class="fw-bold">{{ number_format($subTotal, 2) }}</td>
                                         </tr>
                                         <!-- GST -->
                                         <tr>
                                             <td colspan="5" class="text-end fw-bold">GST 9%</td>
                                             <td class="fw-bold">{{ number_format($gst, 2) }}</td>
                                         </tr>
                                         <!-- Grand Total -->
                                         <tr>
                                             <td colspan="5" class="text-end fw-bold">Grand Total</td>
                                             <td class="fw-bold">{{ number_format($grandTotal, 2) }}</td>
                                         </tr>
                                     </tbody>
                                 </table>

                             </div>


                             <!-- TERMS & CONDITIONS -->
                             <div class="border-bottom mb-3 pb-3">
                                 <h5 class="fw-bold mb-3">Terms & Conditions :-</h5>

                                 <p>1. Work will only be scheduled & Carried out upon this Quotation is acknowledged and
                                     /or issued a purchase Order,
                                     No cancellation is allowed upon the confirmation.</p>

                                 <p>2.Payment Terms: 7 days</p>

                                 <p>3. Price is quoted based on the your job requirement only. If any Reworks /
                                     Modification works will be charged additionally and After site visit additional
                                     charges will be appicable, if any additional requirements such as equipment,
                                     Special Permits, Variation Order etc.,</p>

                                 <p>4. Price Quoted are in Singapore Dollars.</p>

                                 <p>5. The above price is subjected to GST.</p>

                                 <p>6. Validity of this quotation: 30 days.</p>

                             </div>
                             <div class="row border-bottom mb-3 pb-3">
                                 <p>We trust the quotation meets with your requirement. Please do not hesitate to
                                     contact Mr. {{ $quotation->employee->username ?? 'N/A' }}
                                     {{ $quotation->employee->phone ?? 'N/A' }} for any further clarification.</p>
                                 <p>Thank you and look forward to be of service to you and your esteemed company. </p>
                             </div>
                             <!-- SIGNATURE SECTION -->
                             <div class="row border-bottom mb-3 pb-3">
                                 <div class="col-md-6">
                                     <h4 class="fw-bold mb-2">QUALITY TECHNOLOGY PTE LTD</h4>

                                     <p><b>Name :</b> JALEEL NOUROULLAH</p>
                                     <p><b>Designation :</b> DIRECTOR</p>
                                     <p><b>Signature & Co. Stamp :</b></p>

                                     <br>
                                     <p><b>Date :</b> ____________</p>
                                 </div>

                                 <div class="col-md-6">
                                     <h4 class="fw-bold mb-2">{{ $quotation->company->name }}</h4>

                                     <p><b>Name :</b> _______________________</p>
                                     <p><b>Designation :</b> _______________________</p>
                                     <p><b>Signature & Co. Stamp :</b></p>

                                     <br>
                                     <p><b>Date :</b> ____________</p>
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