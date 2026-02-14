@include('header')
<div class="page-wrapper">
<div class="content">

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <h2>Shift Allocation</h2>
        <a href="{{ url()->previous() }}" class="btn btn-light"><i class="ti ti-arrow-left"></i> Back</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-3">
                <label>Company</label>
                <select id="company_id" class="form-control">
                    <option value="">Select Company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Department</label>
                <select id="department_id" class="form-control">
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Shift</label>
                <select id="shift_id" class="form-control">
                    <option value="">Select Shift</option>
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}">
                     {{ $shift->shift_name }} ({{ \Carbon\Carbon::parse($shift->in_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($shift->out_time)->format('h:i A') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Effective Date</label>
                <input type="date" id="date" class="form-control" value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-12 text-end">
                <button id="loadEmployees" class="btn btn-primary"><i class="ti ti-refresh"></i> Load Employees</button>
            </div>
        </div>
    </div>

    <!-- Employee Table -->
    <div class="card" id="employeeCard" style="display:none;">
        <div class="card-body">
            <form method="POST" action="{{ route('shift_allocation.store') }}">
                @csrf
                <input type="hidden" name="company_id" id="form_company_id">
                <input type="hidden" name="department_id" id="form_department_id">
                <input type="hidden" name="shift_id" id="form_shift_id">
                <input type="hidden" name="date" id="form_date">

                <div class="table-responsive">
                    <table class="table table-bordered" id="employeeTable">
                        <thead>
                            <tr>
                                <th width="5%"><input type="checkbox" id="selectAll"></th>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Current Shift</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success"><i class="ti ti-check"></i> Allocate Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editShiftModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editShiftForm">
      @csrf
      <input type="hidden" name="employee_id" id="modal_employee_id">
      <input type="hidden" name="date" id="modal_date">
      <input type="hidden" name="company_id" id="modal_company_id">
      <input type="hidden" name="department_id" id="modal_department_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Shift</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <select name="shift_id" id="modal_shift_id" class="form-control"></select>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

@include('footer')

<script>
function getBadgeClass(shift) {
    if(!shift) return 'bg-secondary';
    if(shift.toLowerCase().includes('day')) return 'bg-info';
    if(shift.toLowerCase().includes('night')) return 'bg-dark';
    return 'bg-warning';
}

// Load Employees
document.getElementById('loadEmployees').addEventListener('click', function() {
    let companyId = document.getElementById('company_id').value;
    let departmentId = document.getElementById('department_id').value;
    let shiftId = document.getElementById('shift_id').value;
    let effectiveDate = document.getElementById('date').value;

    if(!companyId || !departmentId || !shiftId || !effectiveDate){
        alert('Please select all filters.');
        return;
    }

    fetch(`{{ url('shift_allocation/employees') }}?company_id=${companyId}&department_id=${departmentId}&date=${effectiveDate}`)
        .then(res => res.json())
        .then(data => {
            let tbody = '';
            data.forEach(emp => {
                let shiftLabel = emp.shift_name ?? '-';
                tbody += `
                    <tr>
                        <td><input type="checkbox" name="employee_ids[]" value="${emp.id}" ${emp.shift_name?'disabled':''}></td>
                        <td>${emp.employee_code}</td>
                        <td>${emp.name}</td>
                        <td class="shift-cell" data-employee="${emp.id}" data-date="${effectiveDate}">
                            <span class="badge ${getBadgeClass(emp.shift_name)}">${shiftLabel}</span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary edit-btn" data-employee="${emp.id}" data-date="${effectiveDate}">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-employee="${emp.id}" data-date="${effectiveDate}">Delete</button>
                        </td>
                    </tr>`;
            });
            document.querySelector('#employeeTable tbody').innerHTML = tbody;
            document.getElementById('employeeCard').style.display='block';

            document.getElementById('form_company_id').value = companyId;
            document.getElementById('form_department_id').value = departmentId;
            document.getElementById('form_shift_id').value = shiftId;
            document.getElementById('form_date').value = effectiveDate;
        });
});

// Edit and Delete buttons
document.addEventListener('click', function(e){
    let employeeId = e.target.dataset.employee;
    let date = e.target.dataset.date;

    // Edit
    if(e.target.classList.contains('edit-btn')){
        fetch(`{{ url('shift_allocation/editAllocation') }}?employee_id=${employeeId}&date=${date}`)
            .then(res=>res.json())
            .then(data=>{
                let select = document.getElementById('modal_shift_id');
                select.innerHTML = '';
                data.shifts.forEach(s=>{
                    let selected = data.allocation && data.allocation.shift_id==s.id?'selected':'';
                    select.innerHTML += `<option value="${s.id}" ${selected}>${s.shift_name}</option>`;
                });

                document.getElementById('modal_employee_id').value = employeeId;
                document.getElementById('modal_date').value = date;
                document.getElementById('modal_company_id').value = document.getElementById('company_id').value;
                document.getElementById('modal_department_id').value = document.getElementById('department_id').value;

                new bootstrap.Modal(document.getElementById('editShiftModal')).show();
            });
    }

    // Delete
    if(e.target.classList.contains('delete-btn')){
        if(!confirm('Remove this shift?')) return;
        fetch('{{ url("shift_allocation/deleteAllocation") }}',{
            method:'POST',
            body:new URLSearchParams({employee_id:employeeId,date:date,_token:'{{ csrf_token() }}'})
        }).then(res=>res.json())
          .then(data=>{
              if(data.success){
                  let cell = document.querySelector(`.shift-cell[data-employee="${employeeId}"][data-date="${date}"]`);
                  cell.innerHTML = `<span class="badge bg-secondary">-</span>`;
                  let checkbox = document.querySelector(`#employeeTable tbody input[value="${employeeId}"]`);
                  if(checkbox) checkbox.removeAttribute('disabled');
              }
          });
    }
});

// Submit modal
document.getElementById('editShiftForm').addEventListener('submit', function(e){
    e.preventDefault();
    let formData = new FormData(this);

    fetch('{{ url("shift_allocation/updateAllocation") }}',{
        method:'POST',
        body:formData,
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}
    }).then(res=>res.json())
      .then(data=>{
          if(data.success){
              let cell = document.querySelector(`.shift-cell[data-employee="${formData.get('employee_id')}"][data-date="${formData.get('date')}"]`);
              cell.innerHTML = `<span class="badge ${getBadgeClass(data.shift_name)}">${data.shift_name}</span>`;
              let checkbox = document.querySelector(`#employeeTable tbody input[value="${formData.get('employee_id')}"]`);
              if(checkbox) checkbox.setAttribute('disabled','disabled');
              bootstrap.Modal.getInstance(document.getElementById('editShiftModal')).hide();
          }
      });
});

// Select all
document.getElementById('selectAll').addEventListener('change', function(){
    document.querySelectorAll('#employeeTable tbody input[type="checkbox"]:not(:disabled)')
        .forEach(chk=>chk.checked = this.checked);
});
</script>
