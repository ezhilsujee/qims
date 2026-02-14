 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                <h2 class="mb-1">Daily Work Monitoring Admin View</h2>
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
                             <!-- <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                             </li> -->
                             <li>
                                 <a id="exportExcel" class="dropdown-item rounded-1">
                                    <i class="ti ti-file-type-xls me-1"></i> Export as Excel
                                </a>
                             </li>

                         </ul>
                     </div>
                 </div>
             </div>
         </div>
         <!-- /Breadcrumb -->

         <div class="row">

            
         </div>

         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>Activity List</h5>
                 <div class="col-md-3">
                    <div class="mb-3">
                        <select name="representative" class="form-control" id="representative" required>
                            <option value="">Select Representative</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                @endforeach
                        </select>
                    </div>
                    
                 </div>
                 
                <div class="col-md-3">
                    <div class="mb-3">
                        <select id="year" class="form-control">
                            <option value="">Select Year</option>
                            @for($y = now()->year; $y >= now()->year - 0; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                        <div class="mb-3">
                            <select id="month" class="form-control" disabled>
                                <option value="">Select Month</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}">
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                </div>
             </div>
             <div class="card-body p-0">
                 <div class="custom-datatable-filter table-responsive">
                    <table id="activityTable" class="table">
                         <thead></thead>
                        <tbody></tbody>
                     </table>


                 </div>
             </div>
         </div>

     </div>
    
     @include('footer')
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
let dt = null;

document.getElementById('representative').addEventListener('change', () => {
    resetTable();
    loadReport();
});

document.getElementById('year').addEventListener('change', () => {
    resetTable();
    loadReport();
});

document.getElementById('month').addEventListener('change', () => {
    resetTable();
    loadReport();
});

function resetTable() {
    $('#activityTable thead').html('');
    $('#activityTable tbody').html('');
}

function loadReport() {
    const employeeId = document.getElementById('representative').value;
    const month = document.getElementById('month').value;
    const year = document.getElementById('year').value;

if (!employeeId || !month || !year) return;

    if (dt) {
        dt.destroy();
        dt = null;
    }

fetch(`{{ route('view.activities.filter') }}?employee_id=${employeeId}&month=${month}&year=${year}`)
        .then(res => res.json())
        .then(({ dates, tasks }) => {

            // ---------- HEADER ----------
            let theadHtml = `<tr>
                <th>Employee</th>
                <th>Related To</th>
                <th>Description</th>
            `;
            dates.forEach(d => theadHtml += `<th>${d}</th>`);
            theadHtml += `</tr>`;
            $('#activityTable thead').html(theadHtml);

            // ---------- BODY ----------
            let tbodyHtml = '';

            tasks.forEach(task => {
                tbodyHtml += `
                    <tr>
                        <td>${task.employee?.username ?? '-'}</td>
                        <td>${task.related_to}</td>
                        <td>${task.description}</td>
                `;

                // 🔑 MAP STATUS BY DATE (FIX)
                let statusMap = {};
                task.manager_activities.forEach(ma => {
                    // Convert "2026-01-05T00:00:00.000000Z" → "2026-01-05"
                    let dateKey = ma.activity_date.split('T')[0];
                    statusMap[dateKey] = ma.status;
                });

                dates.forEach(d => {
                    tbodyHtml += `<td>${statusMap[d] ?? '-'}</td>`;
                });

                tbodyHtml += `</tr>`;
            });

            $('#activityTable tbody').html(tbodyHtml);

            // ---------- DATATABLE INIT ----------
            dt = $('#activityTable').DataTable({
                scrollX: true,
                autoWidth: false,
                paging: true,
                searching: true,
                ordering: false
            });
        });
}

document.getElementById('exportExcel').addEventListener('click', function () {
    const employee = document.getElementById('representative').value;
    const month = document.getElementById('month').value;
    const year = document.getElementById('year').value;

    if (!employee || !month || !year) {
        alert('Please select Employee, Month and Year');
        return;
    }

    window.location.href =
        `{{ route('view.activities.export.excel') }}?employee_id=${employee}&month=${month}&year=${year}`;
});
</script>
<script>
const currentMonth = new Date().getMonth() + 1;
const currentYear  = new Date().getFullYear();

const monthSelect = document.getElementById('month');
const yearSelect  = document.getElementById('year');

// Initially disable month
monthSelect.disabled = true;

yearSelect.addEventListener('change', function () {
    const selectedYear = parseInt(this.value);

    // Reset month
    monthSelect.value = '';
    monthSelect.disabled = !selectedYear;

    if (!selectedYear) return;

    Array.from(monthSelect.options).forEach(option => {
        if (!option.value) return;

        const month = parseInt(option.value);

        // Disable future months if current year
        if (selectedYear === currentYear && month > currentMonth) {
            option.disabled = true;
        } else {
            option.disabled = false;
        }
    });
});
</script>
