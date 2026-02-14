@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Projects</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="{{ route('projects.create') }}" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Project
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Project Table -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Project List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="projectsTable">
                        <thead>
                            <tr align="center">
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Client Name</th>
                                <th>Representative</th>
                                <th>Work Order / Date</th>
                                <th>Project Members</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr data-id="{{ $project->id }}">
                                    <td>{{ $project->project_code }}</td>
                                    <td>{{ $project->name }}</td>
                                    <td>{{ $project->client?->company_name ?? '-' }}</td>
                                    <td>{{ $project->representative?->username ?? '-' }}</td>
                                    <td>
                                        {{ $project->work_order_no ?? '-' }}<br>
                                        {{ $project->work_order_date?->format('d-m-Y') ?? '-' }}
                                    </td>
                                    <td>
                                        @if($project->members->count() > 0)
                                            @foreach(['SManager' => 'Managers', 'Supervisor' => 'Leaders', 'Employee' => 'Employees'] as $role => $label)
                                                @php $roleMembers = $project->members->where('pivot.role', $role); @endphp
                                                @if($roleMembers->count())
                                                    <strong>{{ $label }}:</strong> {{ $roleMembers->pluck('name')->join(', ') }}<br>
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @php
                                            $statusColors = [
                                                'Not Yet Started' => 'bg-secondary',
                                                'In Progress'    => 'bg-primary',
                                                'On Hold'        => 'bg-warning',
                                                'Pending'        => 'bg-info',
                                                'Completed'      => 'bg-success',
                                                'Canceled'       => 'bg-danger',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusColors[$project->status] ?? 'bg-secondary' }}">
                                            {{ $project->status }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center gap-2 justify-content-center">
                                            <a href="{{ route('projects.show', $project->id) }}" class="text-decoration-none" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('projects.edit', $project->id) }}" class="text-decoration-none" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 text-danger delete-project" title="Delete Project">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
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

@include('footer')

@if(session('error'))
<script>
Swal.fire({
    icon: 'warning',
    title: 'Action Blocked',
    text: "{{ session('error') }}",
});
</script>
@endif

<script>
$(document).ready(function() {
    $('#projectsTable').DataTable({
        responsive: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: 7 } // Action column
        ]
    });

    document.querySelectorAll('.delete-project').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            let form = this.closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "This project may contain production data.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
