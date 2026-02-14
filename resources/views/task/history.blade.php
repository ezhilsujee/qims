@php
    $isAdmin = Auth::guard('web')->check();
    $isEmployee = Auth::guard('employee')->check();
    $employeeId = auth('employee')->id();
@endphp

@if($isAdmin)
    @include('header')
@elseif($isEmployee)
    @include('employees.header')
@endif

<div class="page-wrapper">
    <div class="content">

        {{-- PAGE HEADER --}}
        <div class="d-md-flex justify-content-between mb-3 align-items-center">
            <h2>Task History</h2>
        </div>

        {{-- ALERTS --}}
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        {{-- FILTERS --}}
        <div class="card mb-3 p-3">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="filterTaskName" class="form-label">Task Name</label>
                    <input type="text" id="filterTaskName" class="form-control" placeholder="Search Task Name">
                </div>
                @if($isAdmin)
                    <div class="col-md-3">
                        <label for="filterEmployee" class="form-label">Employee</label>
                        <input type="text" id="filterEmployee" class="form-control" placeholder="Employee Name">
                    </div>
                @endif
                <div class="col-md-2">
                    <label for="filterAction" class="form-label">Action</label>
                    <select id="filterAction" class="form-control">
                        <option value="">All</option>
                        <option value="created">Created</option>
                        <option value="updated">Updated</option>
                        <option value="deleted">Deleted</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterStatus" class="form-label">Status</label>
                    <select id="filterStatus" class="form-control">
                        <option value="">All</option>
                        <option>Open</option>
                        <option>Inprogress</option>
                        <option>Completed</option>
                        <option>Pending</option>
                        <option>Onhold</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterPriority" class="form-label">Priority</label>
                    <select id="filterPriority" class="form-control">
                        <option value="">All</option>
                        <option>Low</option>
                        <option>Medium</option>
                        <option>High</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterPerformedBy" class="form-label">Performed By</label>
                    <select id="filterPerformedBy" class="form-control">
                        <option value="">All</option>
                        <option value="admin">Admin</option>
                        <option value="employee">Employee</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterDate" class="form-label">Performed Date</label>
                    <input type="date" id="filterDate" class="form-control">
                </div>
                <div class="col-md-2 align-self-end">
                    <button id="clearFilters" class="btn btn-outline-secondary w-100">Clear All</button>
                </div>
            </div>
        </div>

        {{-- TASK HISTORY TABLE --}}
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table datatable table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Task Name</th>
                            <th>Employee</th>
                            <th>Action</th>
                            <th>Remark</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Performed By</th>
                            <th>Performed Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($histories as $history)
                            <tr>
                                <td>{{ $history->title }}</td>
                                <td>{{ $history->employee->username ?? '-' }}</td>
                                <td>{{ $history->action }}</td>
                                <td>{{ $history->remark ?? '-' }}</td>
                                <td>{{ $history->status }}</td>
                                <td>{{ $history->priority }}</td>
                                <td>
                                    @if($history->performed_by === 'admin')
                                        Admin
                                    @else
                                        {{ $history->performedBy->username ?? 'Employee' }}
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($history->created_at)->format('d-m-Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@include('footer')

{{-- ================= SCRIPTS ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    var tableEl = $('.datatable');

    // Initialize DataTable only once
    var table = $.fn.DataTable.isDataTable(tableEl)
        ? tableEl.DataTable()
        : tableEl.DataTable({
            responsive: true,
            order: [[7, 'desc']] // sort by Performed Date
        });

    // FILTER FUNCTION
    function filterTable() {
        var taskName = $('#filterTaskName').val().toLowerCase();
        var employee = $('#filterEmployee').val().toLowerCase();
        var action = $('#filterAction').val().toLowerCase();
        var status = $('#filterStatus').val();
        var priority = $('#filterPriority').val();
        var performedBy = $('#filterPerformedBy').val().toLowerCase();
        var date = $('#filterDate').val();

        table.rows().every(function() {
            var row = $(this.node());
            var show = true;

            var rowTask = row.find('td:eq(0)').text().toLowerCase();
            var rowEmployee = row.find('td:eq(1)').text().toLowerCase();
            var rowAction = row.find('td:eq(2)').text().toLowerCase();
            var rowStatus = row.find('td:eq(4)').text();
            var rowPriority = row.find('td:eq(5)').text();
            var rowPerformedBy = row.find('td:eq(6)').text().toLowerCase();
            var rowDate = row.find('td:eq(7)').text(); // format: dd-mm-yyyy hh:mm
            var rowDateFormatted = rowDate.split(' ')[0].split('-').reverse().join('-'); // yyyy-mm-dd

            if(taskName && !rowTask.includes(taskName)) show = false;
            if(employee && !rowEmployee.includes(employee)) show = false;
            if(action && rowAction !== action) show = false;
            if(status && rowStatus !== status) show = false;
            if(priority && rowPriority !== priority) show = false;
            if(performedBy && rowPerformedBy !== performedBy) show = false;
            if(date && rowDateFormatted !== date) show = false;

            if(show) row.show(); else row.hide();
        });
    }

    $('#filterTaskName, #filterEmployee, #filterAction, #filterStatus, #filterPriority, #filterPerformedBy, #filterDate').on('change keyup', filterTable);

    $('#clearFilters').on('click', function() {
        $('#filterTaskName').val('');
        $('#filterEmployee').val('');
        $('#filterAction').val('');
        $('#filterStatus').val('');
        $('#filterPriority').val('');
        $('#filterPerformedBy').val('');
        $('#filterDate').val('');
        filterTable();
    });

});
</script>

<style>
.table td {
    vertical-align: middle;
    white-space: nowrap;
}
</style>
