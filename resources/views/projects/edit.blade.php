@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Edit Project</h2>
            </div>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('projects.update', $project->id) }}" id="editProjectForm">
            @csrf
            @method('PUT')

            <!-- Project Details -->
            <div class="card mb-3">
                <div class="card-header"><h5>Project Information</h5></div>
                <div class="card-body">
                    <div class="row">

                        <!-- Project Code -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Code <span class="text-danger">*</span></label>
                            <input type="text" name="project_code" class="form-control"
                                   value="{{ old('project_code', $project->project_code) }}" required>
                        </div>

                        <!-- Project Name -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $project->name) }}" required>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <!-- Client -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="client_id" id="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $project->client_id == $client->id ? 'selected' : '' }}>
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Yard -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Yard Name <span class="text-danger">*</span></label>
                            <select name="yard_id" id="yardSelect" class="form-control" required>
                                <option value="">Select Yard</option>
                                @foreach($yards as $yard)
                                    <option value="{{ $yard->id }}" {{ $project->yard_id == $yard->id ? 'selected' : '' }}>
                                        {{ $yard->yard_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Representative -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Representative</label>
                            <select name="representative_id" class="form-control">
                                <option value="">Select Manager</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('representative_id', $project->representative_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->username }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Work Order No -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order No</label>
                            <input type="text" name="work_order_no" class="form-control"
                                   value="{{ old('work_order_no', $project->work_order_no) }}">
                        </div>

                        <!-- Work Order Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order Date</label>
                            <input type="date" name="work_order_date" class="form-control"
                                   value="{{ old('work_order_date', $project->work_order_date?->format('Y-m-d')) }}">
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
                        </div>

                        <!-- End Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}">
                        </div>

                    </div>
                </div>
            </div>

                        <!-- ================= Sub Projects ================= -->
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
                                <th width="10%">Line No</th>
                                <th width="10%">Sub Project Code</th>
                                <th width="25%">Name</th>
                                <th width="10%">Qty</th>
                                <th width="10%">UOM</th>
                                <th>Unit Price</th>
                                <th>Amount</th>
                                <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        @foreach($project->subProjects as $i => $sub)
                            <tr>
                                <td>
                                    <input type="number"
                                        name="sub_projects[{{ $i }}][line_no]"
                                        value="{{ old("sub_projects.$i.line_no", $sub->line_no) }}"
                                        class="form-control">
                                </td>

                                <td>
                                    <input type="text"
                                        name="sub_projects[{{ $i }}][sub_project_code]"
                                        value="{{ old("sub_projects.$i.sub_project_code", $sub->sub_project_code) }}"
                                        class="form-control">
                                </td>

                                <td>
                                    <input type="text"
                                        name="sub_projects[{{ $i }}][name]"
                                        value="{{ old("sub_projects.$i.name", $sub->name) }}"
                                        class="form-control"
                                        required>
                                </td>

                                <td>
                                    <input type="number" step="0.01"
                                        name="sub_projects[{{ $i }}][qty]"
                                        value="{{ old("sub_projects.$i.qty", $sub->qty) }}"
                                        class="form-control qty">
                                </td>

                                <td>
                                    <select name="sub_projects[{{ $i }}][uom]" class="form-control">
                                        <option value="">UOM</option>
                                        @foreach(['Nos','PCs','Kg','Ton','Mtr'] as $uom)
                                            <option value="{{ $uom }}"
                                                {{ old("sub_projects.$i.uom", $sub->uom) == $uom ? 'selected' : '' }}>
                                                {{ $uom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" step="0.01"
                                        name="sub_projects[{{ $i }}][unit_price]"
                                        value="{{ old("sub_projects.$i.unit_price", $sub->unit_price) }}"
                                        class="form-control unit_price">
                                </td>

                                <td>
                                    <input type="text"
                                        name="sub_projects[{{ $i }}][amount]"
                                        value="{{ old("sub_projects.$i.amount", $sub->amount) }}"
                                        class="form-control amount"
                                        readonly>
                                </td>

                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm removeRow">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
                        <!-- Submit -->
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-success">
                                <i class="ti ti-device-floppy me-1"></i> Update Project
                            </button>
                        </div>

        </form>
    </div>
</div>

@include('footer')

<script>
$(document).ready(function () {
    // Sub-project dynamic rows
    let index = {{ $project->subProjects->count() }};

    $('#addSub').click(function () {
        $('#subWrapper').append(`
            <div class="row sub-row mb-2">
                <div class="col-md-3">
                    <input type="text" name="sub_projects[${index}][sub_project_code]"
                           class="form-control" placeholder="Code" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][name]"
                           class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][description]"
                           class="form-control" placeholder="Description">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger removeSub">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        `);
        index++;
    });

    $(document).on('click', '.removeSub', function () {
        $(this).closest('.sub-row').remove();
    });

    // Form validation for duplicate sub_project_code
    $('#editProjectForm').submit(function(e) {
        let codes = [];
        let duplicateFound = false;

        $('#subWrapper .sub-row').each(function() {
            let code = $(this).find('input[name*="[sub_project_code]"]').val().trim();
            if(codes.includes(code)) {
                duplicateFound = true;
                return false; // break
            }
            codes.push(code);
        });

        if(duplicateFound) {
            alert("Duplicate Sub Project Code found! Please correct it.");
            e.preventDefault();
            return false;
        }

        if($('input[name="project_code"]').val().trim() === '') {
            alert("Project Code is required!");
            e.preventDefault();
            return false;
        }
    });

    // Client → Yard dynamic dropdown
    $('#client_id').change(function() {
        var client_id = $(this).val();
        $('#yardSelect').html('<option>Loading...</option>');

        if(client_id){
            $.get("{{ route('projects.yardsByClient') }}", { client_id: client_id }, function(data) {
                var options = '<option value="">Select Yard</option>';
                $.each(data, function(i, yard) {
                    options += `<option value="${yard.id}">${yard.yard_name}</option>`;
                });
                $('#yardSelect').html(options);

                // Preselect existing yard if editing
                $('#yardSelect').val('{{ old('yard_id', $project->yard_id) }}');
            });
        } else {
            $('#yardSelect').html('<option value="">Select Yard</option>');
        }
    });
});
</script>

<script>
$(document).ready(function () {

    let rowIndex = {{ $project->subProjects->count() }};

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
                <td><input type="text" name="sub_projects[${rowIndex}][name]" class="form-control" required></td>
                <td><input type="number" step="0.01" name="sub_projects[${rowIndex}][qty]" class="form-control qty"></td>
                <td>
                    <select name="sub_projects[${rowIndex}][uom]" class="form-control">
                        <option value="">UOM</option>
                        <option>Nos</option>
                        <option>PCs</option>
                        <option>Kg</option>
                        <option>Ton</option>
                        <option>Mtr</option>
                    </select>
                </td>
                <td><input type="number" step="0.01" name="sub_projects[${rowIndex}][unit_price]" class="form-control unit_price"></td>
                <td><input type="text" name="sub_projects[${rowIndex}][amount]" class="form-control amount" readonly></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <i class="ti ti-trash"></i>
                    </button>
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

});
</script>
