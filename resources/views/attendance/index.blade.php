@include('header')

<div class="page-wrapper">
<div class="content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Attendance Entry</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filters -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Attendance Date</label>
                    <!-- 🔒 Future date blocked -->
                    <input type="date"
                           id="attendance_date"
                           class="form-control"
                           max="{{ date('Y-m-d') }}"
                           value="{{ date('Y-m-d') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Company</label>
                    <select id="company_id" class="form-control">
                        <option value="">Select Company</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select id="department_id" class="form-control">
                        <option value="">All Departments</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Shift</label>
                    <select id="shift_id" class="form-control">
                        <option value="">Select Shift</option>
                        @foreach($shifts as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->shift_name }}
                                ({{ \Carbon\Carbon::parse($s->in_time)->format('h:i A') }}
                                - {{ \Carbon\Carbon::parse($s->out_time)->format('h:i A') }})
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="text-end mt-3">
                <button id="loadEmployees" class="btn btn-primary px-4">
                    <i class="ti ti-refresh me-1"></i> Load Employees
                </button>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card d-none shadow-sm" id="attendanceCard">
        <div class="card-body">

            <form method="POST" action="{{ route('attendance.save') }}" id="attendanceForm">
                @csrf

                <input type="hidden" name="attendance_date" id="form_attendance_date">
                <input type="hidden" name="company_id" id="form_company_id">
                <input type="hidden" name="department_id" id="form_department_id">
                <input type="hidden" name="shift_id" id="form_shift_id">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="employeeTable"></tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success px-4" id="saveBtn">
                        <i class="ti ti-device-floppy me-1"></i> Save Attendance
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
</div>

@include('footer')

<script>
const loadBtn = document.getElementById('loadEmployees');
const tableBody = document.getElementById('employeeTable');
const card = document.getElementById('attendanceCard');
const saveBtn = document.getElementById('saveBtn');

// Load Employees
loadBtn.onclick = () => {

    const date = attendance_date.value;
    const company = company_id.value;
    const dept = department_id.value;
    const shift = shift_id.value;

    if (!date || !company || !shift) {
        alert('Please select Date, Company and Shift');
        return;
    }

    fetch(`{{ route('attendance.employees') }}?attendance_date=${date}&company_id=${company}&department_id=${dept}&shift_id=${shift}`)
        .then(r => r.json())
        .then(data => {

            if (!data.length) {
                alert('No employees found');
                return;
            }

            let html = '';
            let hasFrozen = false;

            data.forEach((e, i) => {

                if (e.is_locked) hasFrozen = true;

                const disabled = e.is_locked ? 'disabled' : '';
                const badge = e.is_locked ? '<span class="badge bg-secondary ms-1">Frozen</span>' : '';

                html += `
                <tr data-id="${e.id}">
                    <td>${i+1}</td>

                    <td>${e.name} ${badge}
                        <input type="hidden" name="employee_ids[]" value="${e.id}">
                    </td>

                    <td>
                        <!-- ✅ NEW STATUSES -->
                        <select name="status[${e.id}]" class="form-control status" ${disabled}>
                            <option value="present" ${e.status==='present'?'selected':''}>Present</option>
                            <option value="absent" ${e.status==='absent'?'selected':''}>Absent</option>
                            <option value="pna" ${e.status==='pna'?'selected':''}>PNA</option>
                            <option value="leave" ${e.status==='leave'?'selected':''}>Leave</option>
                            <option value="not updated" ${e.status==='not updated'?'selected':''}>Not Updated</option>
                        </select>
                    </td>

                    <td>
                        <input type="time"
                               name="check_in[${e.id}]"
                               class="form-control"
                               value="${['absent','pna','leave','not updated'].includes(e.status) ? '' : e.check_in}"
                               ${disabled}>
                    </td>

                    <td>
                        <input type="time"
                               name="check_out[${e.id}]"
                               class="form-control"
                               value="${['absent','pna','leave','not updated'].includes(e.status) ? '' : e.check_out}"
                               ${disabled}>
                    </td>

                    <td class="text-center">
                        ${e.is_locked ? `
                            <button type="button" class="btn btn-sm btn-warning editRow">
                                <i class="ti ti-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success updateRow">
                                <i class="ti ti-refresh"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger deleteRow">
                                <i class="ti ti-trash"></i>
                            </button>
                        ` : '-'}
                    </td>
                </tr>`;
            });

            tableBody.innerHTML = html;
            card.classList.remove('d-none');

            form_attendance_date.value = date;
            form_company_id.value = company;
            form_department_id.value = dept;
            form_shift_id.value = shift;

            saveBtn.style.display = hasFrozen ? 'none' : 'inline-block';
        });
};

// Status logic (Absent / PNA / Leave)
document.addEventListener('change', e => {
    if (e.target.classList.contains('status')) {

        const row = e.target.closest('tr');
        const status = e.target.value;

        const cin  = row.querySelector('input[name^="check_in"]');
        const cout = row.querySelector('input[name^="check_out"]');

        if (['absent','pna','leave','not updated'].includes(status)) {
            cin.value = '';
            cout.value = '';
            cin.disabled = true;
            cout.disabled = true;
        } else {
            cin.disabled = false;
            cout.disabled = false;
        }
    }
});

// Enable edit
document.addEventListener('click', e => {
    if (e.target.closest('.editRow')) {
        const row = e.target.closest('tr');
        row.querySelectorAll('select,input').forEach(el => el.disabled = false);
        saveBtn.style.display = 'inline-block';
    }
});

// Per-row update
document.addEventListener('click', e => {
    if (e.target.closest('.updateRow')) {

        const row = e.target.closest('tr');

        fetch(`{{ route('attendance.update') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                employee_id: row.dataset.id,
                attendance_date: attendance_date.value,
                status: row.querySelector('.status').value,
                check_in: row.querySelector('input[name^="check_in"]').value,
                check_out: row.querySelector('input[name^="check_out"]').value
            })
        }).then(r => r.json())
          .then(res => {
              if (res.success) {
                  row.querySelectorAll('select,input').forEach(el => el.disabled = true);
                  alert('Attendance updated successfully');
              }
          });
    }
});

// Delete
document.addEventListener('click', e => {
    if (e.target.closest('.deleteRow')) {

        if (!confirm('Delete attendance record?')) return;

        const row = e.target.closest('tr');

        fetch(`{{ route('attendance.delete') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                employee_id: row.dataset.id,
                attendance_date: attendance_date.value
            })
        }).then(() => {
            row.remove();
            saveBtn.style.display = 'inline-block';
        });
    }
});
</script>
