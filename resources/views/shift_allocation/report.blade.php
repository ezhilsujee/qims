@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Shift Allocation Report</h2>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('shift_allocation.report') }}">
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date" class="form-control"
                                   value="{{ request('from_date') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date" class="form-control"
                                   value="{{ request('to_date') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Shift</label>
                            <select name="shift_id" class="form-control">
                                <option value="">All Shifts</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}"
                                        {{ request('shift_id') == $shift->id ? 'selected' : '' }}>
                                        {{ $shift->shift_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100">
                                <i class="ti ti-search me-1"></i> View Report
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Export Button -->
        @if(request()->filled('from_date') && request()->filled('to_date'))
        <div class="mb-3 text-end">
            <a href="{{ route('shift_allocation.export', request()->all()) }}"
               class="btn btn-success">
                <i class="ti ti-file-excel me-1"></i> Export Excel
            </a>
        </div>
        @endif

        <!-- Report Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Company</th>
                                <th>Department</th>
                                <th>Employee Code</th>
                                <th>Employee Name</th>
                                <th>Shift</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allocations as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row->effective_date)->format('d-m-Y') }}</td>
                                    <td>{{ $row->company->name ?? '-' }}</td>
                                    <td>{{ $row->department->name ?? '-' }}</td>
                                    <td>{{ $row->employee->employee_code }}</td>
                                    <td>{{ $row->employee->name }}</td>
                                    <td>
                                        <span class="badge
                                            {{ str_contains(strtolower($row->shift->shift_name),'day') ? 'bg-info' :
                                               (str_contains(strtolower($row->shift->shift_name),'night') ? 'bg-dark' : 'bg-warning') }}">
                                            {{ $row->shift->shift_name }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No records found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
</div>

@include('footer')
