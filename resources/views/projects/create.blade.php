@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Create Project</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="projectTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic"
                                type="button" role="tab" aria-controls="basic" aria-selected="true">Basic Info</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="sub-tab" data-bs-toggle="tab" data-bs-target="#subprojects"
                                type="button" role="tab" aria-controls="subprojects" aria-selected="false">Sub Projects</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="members-tab" data-bs-toggle="tab" data-bs-target="#members"
                                type="button" role="tab" aria-controls="members" aria-selected="false">Project Members</button>
                        </li>
                    </ul>

                    <div class="tab-content p-3 border border-top-0" id="projectTabContent">

                        <!-- ====== Basic Info ====== -->
                        <div class="tab-pane fade show active" id="basic" role="tabpanel">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Project Code <span class="text-danger">*</span></label>
                                    <input type="text" name="project_code" class="form-control" value="{{ old('project_code') }}" required>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Client <span class="text-danger">*</span></label>
                                    <select name="client_id" id="client_id" class="form-control" required>
                                        <option value="">Select Client</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                                {{ $client->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Yard</label>
                                    <select name="yard_id" id="yardSelect" class="form-control">
                                        <option value="">Select Yard</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Representative</label>
                                    <select name="representative_id" class="form-control">
                                        <option value="">Select Manager</option>
                                        @foreach($employees as $employee)
                                            @if($employee->user_role == 'MManager')
                                                <option value="{{ $employee->id }}" {{ old('representative_id') == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->username }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">WorkOrder No</label>
                                    <input type="text" name="work_order_no" class="form-control" value="{{ old('work_order_no') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">WorkOrder Date</label>
                                    <input type="date" name="work_order_date" class="form-control" value="{{ old('work_order_date') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control" required>
                                        @foreach(['Not Yet Started','In Progress','On Hold','Pending','Completed','Canceled'] as $status)
                                            <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ====== Sub Projects ====== -->
                        <div class="tab-pane fade" id="subprojects" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Sub Projects</h5>
                                <button type="button" class="btn btn-primary btn-sm" id="addRow">
                                    <i class="ti ti-plus"></i> Add Sub Project
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="subProjectTable">
                                    <thead>
                                        <tr>
                                            <th>Line No</th>
                                            <th>Sub Project Code</th>
                                            <th>Name</th>
                                            <th>Qty</th>
                                            <th>UOM</th>
                                            <th>Unit Price</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ====== Project Members ====== -->
                        <div class="tab-pane fade" id="members" role="tabpanel">
                            <div class="row">
                                <!-- Team Members -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Team Members</label>
                                    <select name="members[]" class="form-control" multiple style="height:150px;">
                                        @foreach($employees as $employee)
                                            @if($employee->user_role == 'Employee')
                                                <option value="{{ $employee->id }}" {{ (collect(old('members'))->contains($employee->id)) ? 'selected' : '' }}>
                                                    {{ $employee->username }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Team Leaders -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Team Leaders</label>
                                    <select name="leaders[]" class="form-control" multiple style="height:150px;">
                                        @foreach($employees as $employee)
                                            @if($employee->user_role == 'Supervisor')
                                                <option value="{{ $employee->id }}" {{ (collect(old('leaders'))->contains($employee->id)) ? 'selected' : '' }}>
                                                    {{ $employee->username }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Project Managers -->
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Project Managers</label>
                                    <select name="project_managers[]" class="form-control" multiple style="height:150px;">
                                        @foreach($employees as $employee)
                                            @if($employee->user_role == 'PManager')
                                                <option value="{{ $employee->id }}" {{ (collect(old('project_managers'))->contains($employee->id)) ? 'selected' : '' }}>
                                                    {{ $employee->username }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-device-floppy me-1"></i> Save Project
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@include('footer')

<!-- Scripts -->
<script>
$(document).ready(function () {
    let rowIndex = 0;

    function calculateAmount(row) {
        let qty = parseFloat(row.find('.qty').val()) || 0;
        let price = parseFloat(row.find('.unit_price').val()) || 0;
        row.find('.amount').val((qty * price).toFixed(2));
    }

    $('#addRow').click(function () {
        $('#subProjectTable tbody').append(`
            <tr>
                <td><input type="number" name="sub_projects[${rowIndex}][line_no]" class="form-control"></td>
                <td><input type="text" name="sub_projects[${rowIndex}][sub_project_code]" class="form-control"></td>
                <td><input type="text" name="sub_projects[${rowIndex}][name]" class="form-control"></td>
                <td><input type="number" step="0.01" name="sub_projects[${rowIndex}][qty]" class="form-control qty"></td>
                <td>
                    <select name="sub_projects[${rowIndex}][uom]" class="form-control">
                        <option value="">UOM</option>
                        <option>Nos</option><option>PCs</option><option>Kg</option><option>Ton</option><option>Mtr</option>
                    </select>
                </td>
                <td><input type="number" step="0.01" name="sub_projects[${rowIndex}][unit_price]" class="form-control unit_price"></td>
                <td><input type="text" class="form-control amount" readonly></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow"><i class="ti ti-trash"></i></button>
                </td>
            </tr>
        `);
        rowIndex++;
    });

    $(document).on('keyup change', '.qty, .unit_price', function () {
        calculateAmount($(this).closest('tr'));
    });

    $(document).on('click', '.removeRow', function () {
        $(this).closest('tr').remove();
    });

    // Client → Yard
    $('#client_id').on('change', function () {
        let clientId = $(this).val();
        $('#yardSelect').html('<option>Loading...</option>');
        if (clientId) {
            $.get("{{ route('projects.yardsByClient') }}", { client_id: clientId }, function (data) {
                let options = '<option value="">Select Yard</option>';
                data.forEach(y => options += `<option value="${y.id}">${y.yard_name}</option>`);
                $('#yardSelect').html(options);
            });
        } else {
            $('#yardSelect').html('<option value="">Select Yard</option>');
        }
    });
});
</script>
