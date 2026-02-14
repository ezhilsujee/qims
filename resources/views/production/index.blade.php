@include('header')

<div class="page-wrapper">
<div class="content">

<!-- ===================== HEADER ===================== -->
<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
    <div class="my-auto mb-2">
        <h2 class="mb-1">Production Entry</h2>
        <p class="text-muted mb-0">Project → Sub Project → Process Wise</p>
    </div>
</div>

<!-- ===================== FILTER SECTION ===================== -->
<div class="card mb-3">
<div class="card-body">
<div class="row align-items-end">

    <div class="col-md-2">
        <label class="form-label">Date</label>
        <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Project</label>
        <select class="form-control">
            <option>Select Project</option>
            <option>PRJ-001 – FPSO</option>
            <option>PRJ-002 – Jacket</option>
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label">Sub Project</label>
        <select class="form-control">
            <option>Select Sub Project</option>
            <option>Pipe Support</option>
            <option>Structural</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Department</label>
        <select class="form-control">
            <option>Fabrication</option>
            <option>Welding</option>
            <option>Painting</option>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Shift</label>
        <select class="form-control">
            <option>General</option>
            <option>Night</option>
        </select>
    </div>

</div>
</div>
</div>

<!-- ===================== PRODUCTION TABLE ===================== -->
<div class="card">
<div class="card-body p-0">

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle mb-0">
<thead class="table-light">
<tr class="text-center">
    <th style="width:200px">Employee</th>
    <th style="width:200px">Sub Process</th>
    <th style="width:130px">Total Time (Hrs : Mins)</th>
    <th style="width:130px">Size/Inches</th>
    <th style="width:120px">Quantity</th>
    <th>Remarks</th>
    <th style="width:40px"></th>
</tr>
</thead>

<tbody>
@for($i = 1; $i <= 8; $i++)
<tr>
    <td>
        <select class="form-control form-control-sm">
            <option>Select</option>
            <option>Ramesh</option>
            <option>Suresh</option>
            <option>Kumar</option>
        </select>
    </td>

    <td>
        <select class="form-control form-control-sm">
            <option>Select Process</option>
            <option>Cutting</option>
            <option>Fit-Up</option>
            <option>Welding</option>
            <option>Grinding</option>
            <option>Painting</option>
        </select>
    </td>

    <td>
        <input type="text"
               class="form-control form-control-sm text-center"
               placeholder="HH:MM">
    </td>

    <td>
        <input type="number"
               class="form-control form-control-sm text-end"
               placeholder="0">
    </td>
    <td>
        <input type="number"
               class="form-control form-control-sm text-end"
               placeholder="0">
    </td>

    <td>
        <input type="text"
               class="form-control form-control-sm"
               placeholder="Optional">
    </td>

    <td class="text-center">
        <i class="ti ti-trash text-danger"></i>
    </td>
</tr>
@endfor
</tbody>
</table>
</div>

</div>
</div>

<!-- ===================== ACTION BAR ===================== -->
<div class="card mt-3">
<div class="card-body d-flex justify-content-between align-items-center">

    <button class="btn btn-primary">
        <i class="ti ti-plus"></i> Add Row
    </button>

    <div class="d-flex gap-2">
        <button class="btn btn-light">Reset</button>
        <button class="btn btn-success">
            <i class="ti ti-device-floppy"></i> Save Production
        </button>
    </div>

</div>
</div>

</div>
</div>

@include('footer')
