@php
    $isAdmin = Auth::guard('web')->check();
    $isEmployee = Auth::guard('employee')->check();
    $employeeId = auth('employee')->id();

    // Filter tasks based on employee if logged in as employee
    $filteredTasks = $isAdmin ? $tasks : $tasks->where('employee_id', $employeeId);

    // Counts
    $totalTasks = $filteredTasks->count();
    $completedTasks = $filteredTasks->where('status', 'Completed')->count();
    $pendingTasks = $totalTasks - $completedTasks;
    $overdueTasks = $filteredTasks->filter(function($task) {
        $due = \Carbon\Carbon::parse($task->due_date)->startOfDay();
        $today = now()->startOfDay();
        return $task->status !== 'Completed' && $due->lt($today);
    })->count();

    // Priority options
    $priorities = ['All', 'High', 'Medium', 'Low'];

    // Status options
    $statuses = ['All', 'Open', 'Inprogress', 'Completed', 'Pending', 'Onhold'];

    // Sort by options
    $sortOptions = ['Created Date', 'Priority', 'Due Date'];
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
            <h2>Employee Task Module</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                <i class="ti ti-circle-plus me-1"></i>Add Task
            </button>
        </div>

        {{-- ALERT MESSAGES --}}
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
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        {{-- SHOW COMPLETED TOGGLE --}}
        <div class="mb-3">
            <label class="form-check-label me-2" for="showCompleted">
                <input type="checkbox" id="showCompleted" class="form-check-input">
                Show Completed Tasks
            </label>
        </div>

        {{-- TASK LIST TABLE --}}
         <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                        <h5>Task List</h5>
                        <div class="d-flex align-items-center flex-wrap row-gap-3">
                                <div class="d-flex align-items-center me-3">
                                <p class="mb-0 me-3 pe-3 border-end fs-14">
                                Total Task : <span class="text-dark">{{ $totalTasks }}</span>
                                </p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14">
                                    Pending : <span class="text-dark">{{ $pendingTasks }}</span>
                                </p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14">
                                    Completed : <span class="text-success">{{ $completedTasks }}</span>
                                </p>
                                <p class="mb-0 me-3 pe-3 border-end fs-14">
                                    Overdue : <span class="text-danger">{{ $overdueTasks }}</span>
                                </p>
                            </div>
                           </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="d-flex align-items-center flex-wrap row-gap-3 mb-3">
                                    <h6 class="me-2">Priority</h6>
                                    <ul class="nav nav-pills border d-inline-flex p-1 rounded bg-light todo-tabs" id="pills-tab" role="tablist">
                                        @foreach($priorities as $index => $priority)
                                            @php
                                                // make a safe ID by lowercasing and replacing spaces
                                                $tabId = 'pills-' . strtolower(str_replace(' ', '-', $priority));
                                            @endphp
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link btn btn-sm btn-icon py-3 d-flex align-items-center justify-content-center w-auto {{ $index === 0 ? 'active' : '' }}"
                                                    id="{{ $tabId }}-tab"
                                                    data-bs-toggle="pill"
                                                    data-bs-target="#{{ $tabId }}"
                                                    type="button"
                                                    role="tab"
                                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                                                    {{ $priority }}
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                  {{-- TAB CONTENT --}}
                             @php
                                $priorityColors = [
                                    'All' => 'text-info',
                                    'High' => 'text-danger',
                                    'Medium' => 'text-warning',
                                    'Low' => 'text-success',
                                ];
                            @endphp 
                            @php
                            $tasksByPriority = $priority === 'All' 
                                ? $filteredTasks->where('status', '!=', 'Completed') 
                                : $filteredTasks->where('priority', $priority)
                                                ->where('status', '!=', 'Completed');

                            $colorClass = $priorityColors[$priority] ?? 'text-dark';
                        @endphp    
                           <div class="tab-content mt-3" id="pills-tabContent">
                                @foreach($priorities as $index => $priority)
                                    @php
                                        $tabId = 'pills-' . strtolower(str_replace(' ', '-', $priority));
                                        $tasksByPriority = $priority === 'All' 
                                            ? $filteredTasks->where('status', '!=', 'Completed') 
                                            : $filteredTasks->where('priority', $priority)
                                                            ->where('status', '!=', 'Completed');
                                        $colorClass = $priorityColors[$priority] ?? 'text-dark';
                                    @endphp
                                    <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="{{ $tabId }}" role="tabpanel" aria-labelledby="{{ $tabId }}-tab">
                                        @if($tasksByPriority->isEmpty())
                                            <p class="text-muted">No tasks with {{ $priority }} priority.</p>
                                        @else
                                            <p><strong>Total Tasks: <span class="{{ $colorClass }}">{{ $tasksByPriority->count() }}</span></strong></p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="d-flex align-items-center justify-content-lg-end flex-wrap row-gap-3 mb-3">
                                    <div class="d-flex align-items-end flex-wrap row-gap-2 mb-3">
                                    
                                    {{-- Created Date --}}
                                    <div class="me-2">
                                        <label for="filterCreatedDate" class="form-label mb-1">Created Date</label>
                                        <input type="date" id="filterCreatedDate" class="form-control" style="width:120px;">
                                    </div>

                                    {{-- Due Date --}}
                                    <div class="me-2">
                                        <label for="filterDueDate" class="form-label mb-1">Due Date</label>
                                        <input type="date" id="filterDueDate" class="form-control" style="width:120px;">
                                    </div>

                                    {{-- Status --}}
                                    <div class="me-2">
                                        <label for="filterStatus" class="form-label mb-1">Filter by:</label>
                                        <select id="filterStatus" class="form-control" style="width:120px;">
                                            <option value="">Select Status</option>
                                            <option value="Open">Open</option>
                                            <option value="Inprogress">Inprogress</option>
                                            <option value="Onhold">Onhold</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Completed">Completed</option>
                                        </select>
                                    </div>

                                    {{-- Sort By --}}
                                    <div class="me-2">
                                        <label for="filterSort" class="form-label mb-1">Sort by:</label>
                                        <select id="filterSort" class="form-control" style="width:120px;">
                                            <option value="created_at">Created Date</option>
                                            <option value="priority">Priority</option>
                                            <option value="due_date">Due Date</option>
                                        </select>
                                    </div>

                                    {{-- Clear All --}}
                                    <div class="me-2">
                                        <label class="form-label mb-1 d-block">&nbsp;</label> <!-- keeps vertical alignment -->
                                        <button id="clearFilters" class="btn btn-outline-secondary" style="width:120px;">Clear All</button>
                                    </div>

                                </div>
                            <!-- </div> -->
                            </div>
                        </div>
                    </div>
                    
                <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable table-striped table-bordered">
                        <thead>
                            <tr>
                                <!--<th>TASK CATEGORY</th>-->
                                <th>ASSIGNED BY</th>
                                @if($isAdmin)<th>ASSIGNED TO</th>@endif
                                <th>RELATED TO</th>
                                <th>TASK ASSIGN DATE</th>
                                <!--<th>START DATE</th>-->
                                <th>DUE DATE</th>
                                <th>LAST UPDATE DATE</th>
                                <th>PRIORITY</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tasks as $task)
                                @php
                                    $due = \Carbon\Carbon::parse($task->due_date)->startOfDay();
                                    $today = now()->startOfDay();

                                    $isCompleted = $task->status === 'Completed';
                                    $isOverdue = !$isCompleted && $due->lt($today);
                                    $isToday = !$isCompleted && $due->eq($today);
                                    $overdueDays = $isOverdue ? $due->diffInDays($today) : 0;

                                    // Category badge
                                    $cat = [
                                        'Task' => ['badge-info-transparent','ti ti-subtask'],
                                        'Meeting' => ['badge-pink-transparent','ti ti-device-computer-camera'],
                                        'Calls' => ['badge-purple-transparent','ti ti-phone'],
                                        'Email' => ['badge-warning-transparent','ti ti-mail'],
                                    ][$task->category] ?? null;

                                    $statusColors = [
                                        'Completed' => 'badge-success',
                                        'Inprogress' => 'badge-info',
                                        'Pending' => 'badge-warning',
                                        'Open' => 'badge-dark',
                                        'Onhold' => 'badge-secondary',
                                    ];
                                @endphp

                                <tr data-status="{{ $task->status }}" @if($isCompleted) style="display:none;" @endif>
                                    {{-- Task Category --}}
                                    <!--<td>-->
                                    <!--    @if($cat)-->
                                    <!--        <span class="badge {{ $cat[0] }} d-inline-flex align-items-center">-->
                                    <!--            <i class="{{ $cat[1] }} me-1"></i>{{ $task->category }}-->
                                    <!--        </span>-->
                                    <!--    @endif-->
                                    <!--</td>-->

                                    {{-- Assigned By --}}
                                    <td>
                                        @if($task->created_by === 'admin')
                                            <span class="badge badge-primary d-inline-flex align-items-center">
                                                <i class="ti ti-user-shield me-1"></i> Admin
                                            </span>
                                        @else
                                            {{ $task->creatorEmployee->username ?? 'Employee' }}
                                            <!--<span class="badge badge-info d-inline-flex align-items-center">-->
                                            <!--    <i class="ti ti-user me-1"></i>-->
                                            <!--    {{ $task->creatorEmployee->username ?? 'Employee' }}-->
                                            <!--</span>-->
                                        @endif
                                    </td>

                                    {{-- Employee --}}
                                    @if($isAdmin)
                                        <td>{{ $task->employee->username ?? '-' }}</td>
                                    @endif

                                    {{-- Related To --}}
                                    <td>{{ $task->title }}</td>

                                    {{-- Task Assign Date --}}
                                    <td>{{ \Carbon\Carbon::parse($task->created_at)->format('d-m-Y') }}</td>

                                    <!--{{-- Task Start Date --}}-->
                                    <!--<td>{{ \Carbon\Carbon::parse($task->start_date)->format('d-m-Y') }}</td>-->

                                    {{-- Due Date --}}
                                    <td>
                                        @if($isOverdue)
                                            <span class="badge badge-danger d-inline-flex align-items-center"
                                                  data-bs-toggle="tooltip"
                                                  title="Overdue by {{ $overdueDays }} day{{ $overdueDays > 1 ? 's' : '' }}">
                                                <i class="ti ti-alert-circle me-1"></i>
                                                {{ $due->format('d-m-Y') }}
                                            </span>
                                        @elseif($isToday)
                                            <span class="badge badge-warning d-inline-flex align-items-center"
                                                  data-bs-toggle="tooltip"
                                                  title="Due today">
                                                <i class="ti ti-clock me-1"></i>
                                                {{ $due->format('d-m-Y') }}
                                            </span>
                                        @else
                                            {{ $due->format('d-m-Y') }}
                                        @endif
                                    </td>

                                    {{-- Last Update --}}
                                    <td>{{ \Carbon\Carbon::parse($task->updated_at)->format('d-m-Y') }}</td>

                                    
                                    {{-- Priority --}}
                                    <td>
                                        <span class="badge {{ $task->priority=='High'?'badge badge-danger-transparent':($task->priority=='Medium'?'badge badge-warning-transparent':'badge badge-success-transparent') }}">
                                            {{ $task->priority }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="badge {{ $statusColors[$task->status] ?? 'badge-light' }} d-inline-flex align-items-center">
                                            <i class="ti ti-point-filled me-1"></i>{{ $task->status }}
                                        </span>
                                    </td>

                                    {{-- Action --}}
                                    <td class="text-center">
                                        <div class="d-flex align-items-center gap-2">
                                            {{-- VIEW --}}
                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#viewTaskModal" data-task='@json($task)'>
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            {{-- EDIT --}}
                                            @if($isAdmin || ($isEmployee && $task->employee_id === $employeeId))
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#editTaskModal" data-task='@json($task)'>
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                            @endif
                                            {{-- DELETE --}}
                                            @if($isAdmin || ($isEmployee && $task->created_by === 'employee' && $task->created_by_id === $employeeId))
                                                <a href="javascript:void(0);" class="delete-task text-danger" data-id="{{ $task->id }}">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                                <form id="delete-task-{{ $task->id }}" action="{{ $isAdmin ? route('task.destroy', $task->id) : route('employee.tasks.destroy', $task->id) }}" method="POST" style="display:none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            @endif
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
</div>



{{-- ================= VIEW MODAL ================= --}}
<div class="modal fade" id="viewTaskModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>View Task</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row">
                
                @if($isAdmin)
                    <div class="col-md-6 mb-3">
                        <label>Employee</label>
                        <input class="form-control" id="view_employee" readonly>
                    </div>
                @endif
                
                <div class="col-md-6 mb-3">
                    <label>Start Date</label>
                    <input class="form-control" id="view_start_date" readonly>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Task Name</label>
                    <input class="form-control" id="view_title" readonly>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Due Date</label>
                    <input class="form-control" id="view_due_date" readonly>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <input class="form-control" id="view_category" readonly>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Priority</label>
                    <input class="form-control" id="view_priority" readonly>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <input class="form-control" id="view_status" readonly>
                </div>
               
                
                <div class="col-12">
                    <label>Description</label>
                    <textarea class="form-control" id="view_description" readonly></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= EDIT MODAL ================= --}}
<div class="modal fade" id="editTaskModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="editTaskForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5>Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row">
                    <input type="hidden" id="edit_id">

                    {{-- Task Name --}}
                    <div class="col-md-6 mb-3">
                        <label>Task Name</label>
                        <input name="title" id="edit_title" class="form-control">
                    </div>

                    {{-- Employee select for Admin --}}
                    @if($isAdmin)
                        <div class="col-md-6 mb-3">
                            <label>Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" id="edit_employee" class="form-control" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="employee_id" id="edit_employee" value="{{ $employeeId }}">
                    @endif

                    {{-- Category --}}
                    <div class="col-md-6 mb-3">
                        <label>Category</label>
                        <select name="category" id="edit_category" class="form-control">
                            <option>Task</option>
                            <option>Meeting</option>
                            <option>Calls</option>
                            <option>Email</option>
                        </select>
                    </div>

                    {{-- Start Date --}}
                    <div class="col-md-6 mb-3">
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="edit_start_date" class="form-control">
                    </div>

                    {{-- Due Date --}}
                    <div class="col-md-6 mb-3">
                        <label>Due Date</label>
                        <input type="date" name="due_date" id="edit_due_date" class="form-control">
                    </div>

                    {{-- Priority --}}
                    <div class="col-md-6 mb-3">
                        <label>Priority</label>
                        <select name="priority" id="edit_priority" class="form-control">
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control">
                            <option>Open</option>
                            <option>Inprogress</option>
                            <option>Completed</option>
                            <option>Pending</option>
                            <option>Onhold</option>
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label>Description</label>
                        <textarea name="description" id="edit_description" class="form-control"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= ADD MODAL ================= --}}
<div class="modal fade" id="addTaskModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route($isAdmin ? 'task.store' : 'employee.tasks.store') }}">
                @csrf

                <div class="modal-header">
                    <h5>Add Task</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row">
                {{-- Employee select for Admin --}}
                    @if($isAdmin)
                        <div class="col-md-6 mb-3">
                            <label>Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-control">
                                <option value="">Select Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="employee_id" value="{{ $employeeId }}">
                    @endif
                
                 <div class="col-md-6 mb-3">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                
                
                    <div class="col-md-6 mb-3">
                        <label>Task Name</label>
                        <input name="title" class="form-control" required>
                    </div>

                <div class="col-md-6 mb-3">
                        <label>Due Date</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                   

                    <div class="col-md-6 mb-3">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option>Task</option>
                            <option>Meeting</option>
                            <option>Calls</option>
                            <option>Email</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Priority</label>
                        <select name="priority" class="form-control">
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                        </select>
                    </div>

                    {{-- Status always default --}}
                    <input type="hidden" name="status" value="Open">

                    <div class="col-12">
                        <label>Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('footer')

{{-- ================= SCRIPTS ================= --}}
<script>

document.addEventListener('show.bs.modal', function (e) {
    if (!e.relatedTarget) return;
    const task = JSON.parse(e.relatedTarget.dataset.task || '{}');

    if (e.target.id === 'viewTaskModal') {
        view_title.value = task.title;
        view_category.value = task.category;
        @if($isAdmin)
            view_employee.value = task.employee?.username ?? '-';
        @endif
        view_priority.value = task.priority;
        view_status.value = task.status;
        view_start_date.value = task.start_date;
        view_due_date.value = task.due_date;
        view_description.value = task.description;
    }
});

document.getElementById('editTaskModal')
.addEventListener('show.bs.modal', function (event) {
    const task = JSON.parse(event.relatedTarget.dataset.task);

    edit_title.value = task.title;
    edit_category.value = task.category;
    @if($isAdmin)
        edit_employee.value = task.employee_id;
    @endif
    edit_start_date.value = task.start_date;
    edit_due_date.value = task.due_date;
    edit_priority.value = task.priority;
    edit_status.value = task.status;
    edit_description.value = task.description;

    const isAdmin = @json($isAdmin);
    const employeeId = @json($employeeId);
    const isAdminTask = task.created_by === 'admin';
    const lockFields = isAdminTask && !isAdmin;

    ['edit_title','edit_category','edit_start_date','edit_due_date','edit_priority'].forEach(id => {
        document.getElementById(id).disabled = lockFields;
    });

    edit_status.disabled = false;
    edit_description.disabled = false;

    editTaskForm.action = isAdmin
        ? "{{ url('task') }}/" + task.id
        : "{{ url('user/employee/tasks') }}/" + task.id;
});

document.querySelectorAll('.delete-task').forEach(function(el) {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        const taskId = this.dataset.id;
        Swal.fire({
            title: 'Are you sure?',
            text: "This task will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-task-' + taskId).submit();
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {

    // Reference the table
    var tableEl = $('.datatable');

    // Initialize DataTable only if not already initialized
    if (! $.fn.DataTable.isDataTable(tableEl)) {
        var table = tableEl.DataTable({
            responsive: true
        });
    } else {
        var table = tableEl.DataTable(); // just get the existing instance
    }

    // Initialize tooltips
    function initTooltips() {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            if (!el._tooltip) {
                el._tooltip = new bootstrap.Tooltip(el);
            }
        });
    }

    initTooltips();
    tableEl.on('draw.dt', function() { initTooltips(); });

    // Show Completed toggle
    $('#showCompleted').on('change', function() {
        var show = this.checked;
        table.rows().every(function() {
            var status = $(this.node()).data('status');
            if(status === 'Completed') {
                if(show) $(this.node()).show();
                else $(this.node()).hide();
            }
        });
    });

    // Delete confirmation
    document.querySelectorAll('.delete-task').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const taskId = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                text: "This task will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if(result.isConfirmed) {
                    document.getElementById('delete-task-' + taskId).submit();
                }
            });
        });
    });

});

document.addEventListener('DOMContentLoaded', function() {
    var table = $('.datatable').DataTable();

            function filterTable() {
                var createdDate = $('#filterCreatedDate').val();
                var dueDate = $('#filterDueDate').val();
                var status = $('#filterStatus').val();
                var sortBy = $('#filterSort').val();
            
            function formatDateDMYToYMD(dateStr) {
            // Converts "21-01-2026" -> "2026-01-21"
            var parts = dateStr.split('-'); // ["21","01","2026"]
            if(parts.length === 3) {
                return parts[2] + '-' + parts[1] + '-' + parts[0];
            }
            return dateStr;
            }    
            table.rows().every(function() {
            var row = this.node();
            var rowCreated = formatDateDMYToYMD($(row).find('td:eq(3)').text().trim()); // Created Date
            var rowDue = formatDateDMYToYMD($(row).find('td:eq(4)').text().trim());     // Due Date
            var rowStatus = $(row).find('td:eq(7)').text().trim();

            var show = true;

            if(createdDate && rowCreated !== createdDate) show = false;
            if(dueDate && rowDue !== dueDate) show = false;
            if(status && rowStatus !== status) show = false;

            if(show) $(row).show(); else $(row).hide();
        });

        // Optional: Sort table
        if(sortBy === 'priority') table.order([6, 'asc']).draw();   // Priority column
        else if(sortBy === 'due_date') table.order([4, 'asc']).draw(); // Due Date column
        else table.order([3, 'asc']).draw(); // Created Date
    }

    $('#filterCreatedDate, #filterDueDate, #filterStatus, #filterSort').on('change', filterTable);
});

document.addEventListener('DOMContentLoaded', function() {
    var table = $('.datatable').DataTable();

    // Make filterTable global
    window.filterTable = function() {
        var createdDate = $('#filterCreatedDate').val();
        var dueDate = $('#filterDueDate').val();
        var status = $('#filterStatus').val();
        var sortBy = $('#filterSort').val();

        function formatDateDMYToYMD(dateStr) {
            var parts = dateStr.split('-'); // ["21","01","2026"]
            if(parts.length === 3) {
                return parts[2] + '-' + parts[1] + '-' + parts[0];
            }
            return dateStr;
        }

        table.rows().every(function() {
            var row = this.node();
            var rowCreated = formatDateDMYToYMD($(row).find('td:eq(3)').text().trim()); // Created Date
            var rowDue = formatDateDMYToYMD($(row).find('td:eq(4)').text().trim());     // Due Date
            var rowStatus = $(row).find('td:eq(7)').text().trim();

            var show = true;
            if(createdDate && rowCreated !== createdDate) show = false;
            if(dueDate && rowDue !== dueDate) show = false;
            if(status && rowStatus !== status) show = false;

            if(show) $(row).show(); else $(row).hide();
        });

        // Sort table
        if(sortBy === 'priority') table.order([6, 'asc']).draw();
        else if(sortBy === 'due_date') table.order([4, 'asc']).draw();
        else table.order([3, 'asc']).draw(); // Created Date default
    };

    // Filter on change
    $('#filterCreatedDate, #filterDueDate, #filterStatus, #filterSort').on('change', filterTable);

    // Clear All button
    $('#clearFilters').on('click', function(e) {
        e.preventDefault();
        $('#filterCreatedDate').val('');
        $('#filterDueDate').val('');
        $('#filterStatus').val('');
        $('#filterSort').val('created_at'); // reset default sort
        filterTable(); // refresh table
    });
});
</script>

{{-- Optional CSS Fix --}}
<style>
.table td {
    vertical-align: middle;
    white-space: nowrap;
}
.table .badge {
    font-size: 0.85rem;
    padding: 0.35em 0.5em;
}
</style>


