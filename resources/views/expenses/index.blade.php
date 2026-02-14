 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Expenses</h2>
                 <!-- <nav>
                     <ol class="breadcrumb mb-0">
                         <li class="breadcrumb-item">
                             <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/index.html"><i
                                     class="ti ti-smart-home"></i></a>
                         </li>
                         <li class="breadcrumb-item">
                             HR
                         </li>
                         <li class="breadcrumb-item active" aria-current="page">Expenses</li>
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
                             <!-- <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                             </li> -->
                         </ul>
                     </div>
                 </div>

                 <div class="mb-2">
                     <a href="#" data-bs-toggle="modal" data-bs-target="#add_expenses"
                         class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add
                         New Expenses</a>
                 </div>
                 <div class="head-icons ms-2">
                     <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-original-title="Collapse" id="collapse-header">
                         <i class="ti ti-chevrons-up"></i>
                     </a>
                 </div>
             </div>
         </div>
         <!-- /Breadcrumb -->



         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>Expenses List</h5>
                 <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                     <div class="me-3">
                         <div class="input-icon-end position-relative">
                             <input type="text" class="form-control date-range bookingrange"
                                 placeholder="dd/mm/yyyy - dd/mm/yyyy">
                             <span class="input-icon-addon">
                                 <i class="ti ti-chevron-down"></i>
                             </span>
                         </div>
                     </div>
                     <!-- <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             $0.00 - $00
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">$0.00 - $00</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">$3000</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">$2500</a>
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
                     </div> -->
                 </div>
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
                                 <th>Expense Type</th>
                                 <th>Expense Name</th>
                                 <th>Date</th>
                                 <th>Payment Via</th>
                                 <th>Total Amount</th>
                                 <th></th>
                             </tr>
                         </thead>
                         <tbody>
                             @forelse($expenses as $expense)
                             <tr>
                                 <td>
                                     <div class="form-check form-check-md">
                                         <input class="form-check-input" type="checkbox" value="{{ $expense->id }}">
                                     </div>
                                 </td>

                                 <td>{{ $expense->expense_type }}</td>

                                 <td>{{ $expense->expense_name }}</td>

                                 <td>
                                     {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                                 </td>

                                 <td>
                                     {{ $expense->bank_account ?? '—' }}
                                 </td>

                                 <td>
                                     {{ number_format($expense->total_amount, 2) }}
                                 </td>

                                 <td>
                                     <div class="action-icon d-inline-flex">
                                         <a href="javascript:void(0)" class="me-2 editExpense"
                                             onclick="populateEditModal({{ $expense->id }})">
                                             <i class="ti ti-edit"></i>
                                         </a>


                                         <a href="javascript:void(0)" class="deleteExpense" data-id="{{ $expense->id }}"
                                             data-bs-toggle="modal" data-bs-target="#delete_modal">
                                             <i class="ti ti-trash"></i>
                                         </a>
                                     </div>
                                 </td>
                             </tr>
                             @empty
                             <tr>
                                 <td colspan="7" class="text-center text-muted">
                                     No expenses found
                                 </td>
                             </tr>
                             @endforelse
                         </tbody>

                     </table>
                 </div>
             </div>
         </div>

     </div>

     <!-- <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
         <p class="mb-0">2014 - 2025 &copy; Preadmin.</p>
         <p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
     </div> -->

 </div>
 <div class="modal fade" id="add_expenses">
     <div class="modal-dialog modal-dialog-centered modal-xl">
         <div class="modal-content">
             <div class="modal-header">
                 <h4 class="modal-title">Add Expenses</h4>
                 <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <i class="ti ti-x"></i>
                 </button>
             </div>

             <!-- Form Start -->
             <form method="post" enctype="multipart/form-data" id="expenseForm">
                 @csrf

                 <!-- Modal Body -->
                 <div class="modal-body pb-0">
                     <div class="row">
                        
                     
                        <!-- Expense Type -->
                         <div class="col-md-5">
                             <div class="mb-3">
                                 <label class="form-label">Expense Type</label>
                                 <select class="select form-control" name="expense_type" id="expense_type" required>
                                 <option value="">Select</option>
                                 <option value="GST">GST</option>
                                 <option value="NGST">NGST</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-8">
                             <div class="mb-3">
                                 <label class="form-label">Expense Name</label>
                                 <input type="text" class="form-control" name="expense_name" id="expense_name" required>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Expense Date</label>
                                 <div class="input-icon-end position-relative">
                                     <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy"
                                         name="expense_date" id="expense_date" required>
                                     <span class="input-icon-addon">
                                         <i class="ti ti-calendar text-gray-7"></i>
                                     </span>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Invoice No (Bill copy from Supplier)</label>
                                 <input type="text" class="form-control" name="invoice_no" id="invoice_no">
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Purchase From (Supplier Name)</label>
                                 <input type="text" class="form-control" name="purchase_from" id="purchase_from">
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Qty</label>
                                 <input type="text" class="form-control" name="qty" id="quantity" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">UOM</label>
                                 <input type="text" class="form-control" name="uom" id="uom" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Unit Price</label>
                                 <input type="text" class="form-control" name="unit_price" id="unit_price">
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">Actual Amount</label>
                                <input type="text" class="form-control" name="actual_amount" id="actual_amount">

                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">Discount Value</label>
                                 <input type="text" class="form-control" name="discount_value" value="" id="discount">
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">After Discount</label>
                                 <input type="text" class="form-control" value="" name="after_discount"
                                     id="after_discount">
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">GST (9%) Tax Amount</label>
                                 <input type="text" class="form-control" value="" name="gst_amount" id="gst_amount" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Total</label>
                                 <input type="text" class="form-control" value="" name="total_amount" id="total_amount" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Company</label>
                                 <select class="form-control" name="mcompany_id" id="mcompany_id" required>
                                     <option value="">Select</option>
                                     @foreach($companies as $company)
                                     <option value="{{ $company->id }}">{{ $company->name }}</option>
                                     @endforeach
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Trade</label>
                                 <select class="select form-control" name="trade" id="trade" >
                                     <option>Select</option>
                                     <option>Administration</option>
                                     <option>Own Project</option>
                                     <option>Supply Worker</option>
                                     <option>Release Worker</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Type</label>
                                 <select class="select form-control" name="type" id="type" >
                                     <option>Select</option>
                                     <option>Insurance</option>
                                     <option>Accountable Tools</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Rep 1 Name</label>
                                 <input type="text" class="form-control" name="rep1_name" id="rep1_name" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Rep 2 Name</label>
                                 <input type="text" class="form-control" name="rep2_name" id="rep2_name" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Employee Name</label>
                                 <input type="text" class="form-control" name="employee_name" id="employee_name">
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Project Code</label>
                                 <input type="text" class="form-control" name="project_code" id="project_code" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Project Name</label>
                                 <input type="text" class="form-control" name="project_name" id="project_name" >
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Banking Account</label>
                                 <select class="select form-control" name="bank_account" id="banking_account"
                                     required>
                                     <option>Select</option>
                                     <option>DBS BANK 1</option>
                                     <option>DBS BANK 2</option>
                                     <option>OCBC BANK</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Banking Date</label>
                                 <div class="input-icon-end position-relative">
                                     <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy"
                                         name="banking_date" id="banking_date" required>
                                     <span class="input-icon-addon">
                                         <i class="ti ti-calendar text-gray-7"></i>
                                     </span>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Upload Files (Bill Copy)</label>
                                 <input class="form-control" type="file" name="bill_copy" id="bill_copy">
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Remarks If any</label>
                                 <input type="text" class="form-control" name="remarks" id="remarks">
                             </div>
                         </div>

                     </div>
                 </div>

                 <!-- Modal Footer -->
                 <div class="modal-footer">
                     <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                     <button type="submit" class="btn btn-primary">Add Expenses</button>
                 </div>

             </form>


         </div>
     </div>
 </div>

 <!-- Edit Expenses Modal -->
 <div class="modal fade" id="edit_expenses" tabindex="-1" aria-labelledby="editExpensesLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-xl">
         <div class="modal-content">
             <div class="modal-header">
                 <h4 class="modal-title" id="editExpensesLabel">Edit Expenses</h4>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                 </button>

             </div>
             <form method="post" enctype="multipart/form-data" id="editExpenseForm">
                 @csrf
                 @method('PUT')
                 <input type="hidden" id="expense_id" name="expense_id">

                 <div class="modal-body pb-0">
                     <div class="row">
                         <div class="col-md-5">
                             <div class="mb-3">
                                 <label class="form-label">Expense Type</label>
                                 <select class="select form-control" name="expense_type" id="edit_expense_type"
                                     required>
                                     <option>Select</option>
                                     <option>GST</option>
                                     <option>NGST</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-8">
                             <div class="mb-3">
                                 <label class="form-label">Expense Name</label>
                                 <input type="text" class="form-control" name="expense_name" id="edit_expense_name"
                                     required>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Expense Date</label>
                                 <div class="input-icon-end position-relative">
                                     <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy"
                                         name="expense_date" id="edit_expense_date" required>
                                     <span class="input-icon-addon">
                                         <i class="ti ti-calendar text-gray-7"></i>
                                     </span>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Invoice No (Bill copy from Supplier)</label>
                                 <input type="text" class="form-control" name="invoice_no" id="edit_invoice_no"
                                     required>
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Purchase From (Supplier Name)</label>
                                 <input type="text" class="form-control" name="purchase_from" id="edit_purchase_from"
                                     required>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Qty</label>
                                 <input type="text" class="form-control" name="qty" id="edit_quantity" required>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">UOM</label>
                                 <input type="text" class="form-control" name="uom" id="edit_uom" required>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Unit Price</label>
                                 <input type="text" class="form-control" name="unit_price" id="edit_unit_price"
                                     required>
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">Actual Amount</label>
                                 <input type="text" class="form-control" name="actual_amount" id="edit_actual_amount"
                                     readonly>
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">Discount Value</label>
                                 <input type="text" class="form-control" name="discount_value" id="edit_discount">
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">After Discount</label>
                                 <input type="text" class="form-control" name="after_discount" id="edit_after_discount"
                                     readonly>
                             </div>
                         </div>

                         <div class="col-md-2">
                             <div class="mb-3">
                                 <label class="form-label">GST (9%) Tax Amount</label>
                                 <input type="text" class="form-control" name="gst_amount" id="edit_gst_amount"
                                     readonly>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Total</label>
                                 <input type="text" class="form-control" name="total_amount" id="edit_total_amount"
                                     readonly>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Company</label>
                                 <select class="form-control" name="mcompany_id" id="edit_mcompany_id" required>
                                     <option value="">Select</option>
                                     @foreach($companies as $company)
                                     <option value="{{ $company->id }}">{{ $company->name }}</option>
                                     @endforeach
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Trade</label>
                                 <select class="select form-control" name="trade" id="edit_trade" required>
                                     <option>Select</option>
                                     <option>Administration</option>
                                     <option>Own Project</option>
                                     <option>Supply Worker</option>
                                     <option>Release Worker</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Type</label>
                                 <select class="select form-control" name="type" id="edit_type" required>
                                     <option>Select</option>
                                     <option>Insurance</option>
                                     <option>Accountable Tools</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Rep 1 Name</label>
                                 <input type="text" class="form-control" name="rep1_name" id="edit_rep1_name" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Rep 2 Name</label>
                                 <input type="text" class="form-control" name="rep2_name" id="edit_rep2_name" >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Employee Name</label>
                                 <input type="text" class="form-control" name="employee_name" id="edit_employee_name"
                                     >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Project Code</label>
                                 <input type="text" class="form-control" name="project_code" id="edit_project_code"
                                     >
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Project Name</label>
                                 <input type="text" class="form-control" name="project_name" id="edit_project_name"
                                     >
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Banking Account</label>
                                 <select class="select form-control" name="bank_account" id="edit_banking_account"
                                     required>
                                     <option>Select</option>
                                     <option>DBS BANK 1</option>
                                     <option>DBS BANK 2</option>
                                     <option>OCBC BANK</option>
                                 </select>
                             </div>
                         </div>

                         <div class="col-md-4">
                             <div class="mb-3">
                                 <label class="form-label">Banking Date</label>
                                 <div class="input-icon-end position-relative">
                                     <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy"
                                         name="banking_date" id="edit_banking_date" required>
                                     <span class="input-icon-addon">
                                         <i class="ti ti-calendar text-gray-7"></i>
                                     </span>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Upload Files (Bill Copy)</label>
                                 <input class="form-control" type="file" name="bill_copy" id="edit_bill_copy">
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Remarks If any</label>
                                 <input type="text" class="form-control" name="remarks" id="edit_remarks">
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="modal-footer">
                     <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel</button>
                     <button type="submit" class="btn btn-primary">Save Changes</button>
                 </div>
             </form>
         </div>
     </div>
 </div>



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
                     <a href="javascript:void(0);" class="btn btn-danger" id="confirmDelete">Yes, Delete</a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 
 @include('footer')

 <script>
// Populate edit modal on onclick
function populateEditModal(expenseId) {

    $.ajax({
        url: "{{ route('expenses.edit', ':id') }}".replace(':id', expenseId),
        type: "GET",
        success: function (response) {

            if (!response || !response.id) {
                console.error('Invalid response', response);
                return;
            }

            let expense = response;

            $('#expense_id').val(expense.id);
            $('#edit_expense_type').val(expense.expense_type).trigger('change');
            $('#edit_expense_name').val(expense.expense_name);
            $('#edit_expense_date').val(expense.expense_date?.split('T')[0]);
            $('#edit_invoice_no').val(expense.invoice_no);
            $('#edit_purchase_from').val(expense.purchase_from);
            $('#edit_quantity').val(expense.qty);
            $('#edit_uom').val(expense.uom);
            $('#edit_unit_price').val(expense.unit_price);
            $('#edit_actual_amount').val(expense.actual_amount);
            $('#edit_discount').val(expense.discount_value);
            $('#edit_after_discount').val(expense.after_discount);
            $('#edit_gst_amount').val(expense.gst_amount);
            $('#edit_total_amount').val(expense.total_amount);
            $('#edit_mcompany_id').val(expense.mcompany_id).trigger('change');
            $('#edit_trade').val(expense.trade).trigger('change');
            $('#edit_type').val(expense.type).trigger('change');
            $('#edit_rep1_name').val(expense.rep1_name);
            $('#edit_rep2_name').val(expense.rep2_name);
            $('#edit_employee_name').val(expense.employee_name);
            $('#edit_project_code').val(expense.project_code);
            $('#edit_project_name').val(expense.project_name);
            $('#edit_banking_account').val(expense.bank_account).trigger('change');
            $('#edit_banking_date').val(expense.banking_date?.split('T')[0]);
            $('#edit_remarks').val(expense.remarks);

            // ✅ SHOW MODAL
            const modal = new bootstrap.Modal(
                document.getElementById('edit_expenses')
            );
            modal.show();
        },
        error: function () {
            Swal.fire('Error', 'Failed to load expense data', 'error');
        }
    });
}

// Submit edit form
$('#editExpenseForm').on('submit', function(e) {
    e.preventDefault();

    let expenseId = $('#expense_id').val();
    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('expenses.update', ':id') }}".replace(':id', expenseId),
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message,
            }).then(() => {
                $('#edit_expenses').modal('hide');
                location.reload();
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
                html: errorMsg,
            });
        }
    });
});

// Handle delete
$(document).on('click', '.deleteExpense', function() {
    let expenseId = $(this).data('id');
    $('#confirmDelete').data('id', expenseId);
});



// Calculate for edit form
document.addEventListener('keyup', function(e) {
    if (['edit_quantity', 'edit_unit_price', 'edit_discount'].includes(e.target.id)) {
        calculateEditExpense();
    }
});

function calculateEditExpense() {

    let qty        = parseAmount(document.getElementById('edit_quantity').value);
    let unitPrice  = parseAmount(document.getElementById('edit_unit_price').value);
    let actualAmt  = parseAmount(document.getElementById('edit_actual_amount').value);
    let discount   = parseAmount(document.getElementById('edit_discount').value);
    let type       = document.getElementById('edit_expense_type').value;

    /* Qty & Unit Price OPTIONAL */
    if (qty > 0 && unitPrice > 0) {
        actualAmt = qty * unitPrice;
        document.getElementById('edit_actual_amount').value = formatAmount(actualAmt);
    }

    let afterDiscount = actualAmt - discount;
    if (afterDiscount < 0) afterDiscount = 0;

    let gst = (type === 'GST') ? afterDiscount * 0.09 : 0;
    let total = afterDiscount + gst;

    document.getElementById('edit_after_discount').value = formatAmount(afterDiscount);
    document.getElementById('edit_gst_amount').value = formatAmount(gst);
    document.getElementById('edit_total_amount').value = formatAmount(total);
}

/* Triggers */
['edit_quantity','edit_unit_price','edit_actual_amount','edit_discount','edit_expense_type']
.forEach(id => {
    document.getElementById(id)?.addEventListener('input', calculateEditExpense);
    document.getElementById(id)?.addEventListener('change', calculateEditExpense);
});
 </script>

 <script>
$('#expenseForm').on('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('expenses.store') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.message,
            }).then(() => {
                $('#expenseForm')[0].reset();
                $('#addExpenseModal').modal('hide');
                location.reload();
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
                html: errorMsg,
            });
        }
    });
});
 </script>
 <script>
function parseAmount(val) {
    if (!val) return 0;
    return parseFloat(val.replace(/[^0-9.]/g, '')) || 0;
}

function formatAmount(val) {
    return val.toFixed(2);
}

function calculateExpense() {

    let qty        = parseAmount(document.getElementById('quantity').value);
    let unitPrice  = parseAmount(document.getElementById('unit_price').value);
    let actualAmt  = parseAmount(document.getElementById('actual_amount').value);
    let discount   = parseAmount(document.getElementById('discount').value);
    let type       = document.getElementById('expense_type').value;

    /* Qty & Unit Price OPTIONAL */
    if (qty > 0 && unitPrice > 0) {
        actualAmt = qty * unitPrice;
        document.getElementById('actual_amount').value = formatAmount(actualAmt);
    }

    /* Discount */
    let afterDiscount = actualAmt - discount;
    if (afterDiscount < 0) afterDiscount = 0;

    /* GST / NGST */
    let gst = (type === 'GST') ? afterDiscount * 0.09 : 0;

    /* Total */
    let total = afterDiscount + gst;

    document.getElementById('after_discount').value = formatAmount(afterDiscount);
    document.getElementById('gst_amount').value = formatAmount(gst);
    document.getElementById('total_amount').value = formatAmount(total);
}

/* Triggers */
['quantity','unit_price','actual_amount','discount','expense_type']
.forEach(id => {
    document.getElementById(id)?.addEventListener('input', calculateExpense);
    document.getElementById(id)?.addEventListener('change', calculateExpense);
});
 </script>