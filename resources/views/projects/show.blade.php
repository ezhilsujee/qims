@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Project Details</h2>
            </div>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

<!-- Project Info -->
<div class="card mb-3">
    <div class="card-header">
        <h5>Project Information</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-2">
                <strong>Project Code:</strong>
                <span>{{ $project->project_code }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Project Name:</strong>
                <span>{{ $project->name }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Description:</strong>
                <span>{{ $project->description ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Client:</strong>
                <span>{{ $project->client?->company_name ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Yard:</strong>
                <span>{{ $project->yard?->yard_name ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Representative:</strong>
                <span>{{ $project->representative?->username ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Work Order No:</strong>
                <span>{{ $project->work_order_no ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Work Order Date:</strong>
                <span>{{ $project->work_order_date?->format('d-m-Y') ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>Start Date:</strong>
                <span>{{ $project->start_date?->format('d-m-Y') ?? '-' }}</span>
            </div>
            <div class="col-md-4 mb-2">
                <strong>End Date:</strong>
                <span>{{ $project->end_date?->format('d-m-Y') ?? '-' }}</span>
            </div>
        </div>
    </div>
</div>


        <!-- Sub Projects Table -->
        <div class="card">
            <div class="card-header">
                <h5>Sub Projects</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Line No</th>
                                <th>Sub Project Code</th>
                                <th>Name</th>
                                <!-- <th>Description</th> -->
                                <th>QTY</th>
                                <th>UOM</th>
                                <th>Unit Price</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($project->subProjects as $sub)
                                <tr>
                                    <td>{{ $sub->line_no}}</td>
                                    <td>{{ $sub->sub_project_code }}</td>
                                    <td>{{ $sub->name }}</td>
                                    <!-- <td>{{ $sub->description ?? '-' }}</td> -->
                                    <td>{{ $sub->qty}}</td>
                                    <td>{{ $sub->uom}}</td>
                                    <td>{{ $sub->unit_price}}</td>
                                    <td>{{ $sub->amount}}</td>
                                    <!-- <td>{{ $sub->amount}}</td> -->
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No sub-projects found</td>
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
