@include('header')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Holidays</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="#" data-bs-toggle="modal" data-bs-target="#add_holiday"
                   class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-circle-plus me-2"></i>Add Holiday
                </a>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <div class="card">
            <div class="card-header">
                <h5>Holidays List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable" data-page-length="25">
                        <thead class="thead-light">
                        <tr>
                            <th class="no-sort">
                                <input type="checkbox">
                            </th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($holidays as $holiday)
                            <tr>
                                <td><input type="checkbox"></td>

                                <td><h6 class="fw-medium">{{ $holiday->title }}</h6></td>

                                <td>{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d M Y') }}</td>

                                <td>{{ $holiday->description }}</td>

                                <td>
                                    @if($holiday->status)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-icon d-inline-flex">

                                        <!-- Edit -->
                                        <a href="#"
                                           data-bs-toggle="modal"
                                           data-bs-target="#editHolidayModal"
                                           data-id="{{ $holiday->id }}"
                                           data-title="{{ $holiday->title }}"
                                           data-date="{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('Y-m-d') }}"
                                           data-description="{{ $holiday->description }}"
                                           data-status="{{ $holiday->status }}">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('holidays.destroy', $holiday->id) }}"
                                              method="POST"
                                              class="ms-2"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="border-0 bg-transparent">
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
<!-- /Page Wrapper -->

<!-- ================= ADD HOLIDAY MODAL ================= -->
<div class="modal fade" id="add_holiday">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST" action="{{ route('holidays.store') }}">
                @csrf

                <div class="modal-header">
                    <h4>Add Holiday</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input class="form-control mb-3" name="title" placeholder="Title" required>
                    <input class="form-control mb-3" type="date" name="holiday_date" required>
                    <textarea class="form-control mb-3" name="description" placeholder="Description"></textarea>

                    <!-- <select class="form-control" name="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select> -->
                    <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" name="status" value="1" checked>
    <label class="form-check-label">Active Status</label>
</div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= EDIT HOLIDAY MODAL ================= -->
<div class="modal fade" id="editHolidayModal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            <form method="POST" id="editHolidayForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h4>Edit Holiday</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input class="form-control mb-3" id="edit_title" name="title" required>
                    <input class="form-control mb-3" id="edit_date" type="date" name="holiday_date" required>
                    <textarea class="form-control mb-3" id="edit_description" name="description"></textarea>

                    <!-- <select class="form-control" id="edit_status" name="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select> -->
                    <div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="edit_status" name="status" value="1">
    <label class="form-check-label">Active Status</label>
</div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>


@include('footer')

<script>
document.getElementById('editHolidayModal')
    .addEventListener('show.bs.modal', function (event) {

        const btn = event.relatedTarget;

        edit_title.value = btn.dataset.title;
        edit_date.value = btn.dataset.date;
        edit_description.value = btn.dataset.description;
        edit_status.checked = btn.dataset.status == 1;

        editHolidayForm.action = "{{ url('holidays') }}/" + btn.dataset.id;
    });
</script>
<script>
@if(session('success'))
    toastr.success("{{ session('success') }}");
@endif

@if(session('error'))
    toastr.error("{{ session('error') }}");
@endif
</script>
<script>
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
};
</script>

 <!-- edit_status.value = btn.dataset.status; -->