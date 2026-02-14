@include('header')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Clients</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="#" data-bs-toggle="modal" data-bs-target="#add_client"
                   class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-circle-plus me-2"></i>Add Client
                </a>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <!-- Clients Info -->
        <div class="row">
            @php
                $stats = [
                    ['label' => 'Total Clients', 'value' => $totalClients, 'icon' => 'ti-users-group', 'bg' => 'bg-pink-transparent', 'border' => 'border-pink', 'color' => 'text-pink'],
                    ['label' => 'Active Clients', 'value' => $activeClients, 'icon' => 'ti-user-share', 'bg' => 'bg-success-transparent', 'border' => 'border-success', 'color' => 'text-success'],
                    ['label' => 'Inactive Clients', 'value' => $inactiveClients, 'icon' => 'ti-user-pause', 'bg' => 'bg-danger-transparent', 'border' => 'border-danger', 'color' => 'text-danger'],
                    ['label' => 'New Clients (7 Days)', 'value' => $newClients7Days, 'icon' => 'ti-user-plus', 'bg' => 'bg-info-transparent', 'border' => 'border-info', 'color' => 'text-info'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="col-xl-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <span class="p-2 br-10 {{ $stat['bg'] }} {{ $stat['border'] }} d-flex align-items-center justify-content-center">
                                            <i class="ti {{ $stat['icon'] }} {{ $stat['color'] }} fs-18"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="fs-12 fw-medium mb-0 text-gray-5 mb-1">{{ $stat['label'] }}</p>
                                        <h4>{{ $stat['value'] }}</h4>
                                    </div>
                                </div>
                                <span class="badge bg-transparent-purple d-inline-flex align-items-center fw-normal">
                                    <i class="ti ti-arrow-wave-right-down me-1"></i>
                                    +19.01%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- /Clients Info -->

        <!-- Clients List -->
        <div class="card">
            <div class="card-header">
                <h5>Client List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable" data-page-length="25">
                        <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Client ID</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($clients as $client)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $client->client_id }}</td>
                                <td>{{ $client->company_name }}</td>
                                <td>{{ $client->name }}</td>
                                <td>{{ $client->email }}</td>
                                <td>{{ $client->phone }}</td>
                                <td>
                                    @if($client->status)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <!-- Edit -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="editClientModal" >
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                        <!-- Delete -->
                                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal" data-id="{{ $client->id }}">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No clients found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /Page Wrapper -->

<!-- ================= ADD CLIENT MODAL ================= -->
<div class="modal fade" id="add_client">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST" action="{{ route('clients.store') }}">
                @csrf

                <div class="modal-header">
                    <h4>Add Client</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input class="form-control mb-3" name="client_id" placeholder="Client ID" required>
                    <input class="form-control mb-3" name="company_name" placeholder="Company Name" required>
                    <input class="form-control mb-3" name="name" placeholder="Client Name">
                    <input class="form-control mb-3" name="email" type="email" placeholder="Email">
                    <input class="form-control mb-3" name="phone" placeholder="Phone">
                    <textarea class="form-control mb-3" name="address" placeholder="Address"></textarea>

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

<!-- ================= EDIT CLIENT MODAL ================= -->
<div class="modal fade" id="editClientModal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST" id="editClientForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h4>Edit Client</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input class="form-control mb-3" id="edit_client_id" name="client_id" placeholder="Client ID" required>
                    <input class="form-control mb-3" id="edit_company_name" name="company_name" placeholder="Company Name" required>
                    <input class="form-control mb-3" id="edit_name" name="name" placeholder="Client Name">
                    <input class="form-control mb-3" id="edit_email" name="email" type="email" placeholder="Email">
                    <input class="form-control mb-3" id="edit_phone" name="phone" placeholder="Phone">
                    <textarea class="form-control mb-3" id="edit_address" name="address" placeholder="Address"></textarea>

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

<!-- ================= DELETE CLIENT MODAL ================= -->
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="deleteClientForm">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5>Delete Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this client?
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('footer')

<!-- ================= JS ================= -->
<script>
document.getElementById('editClientModal')
    .addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('edit_client_id').value = btn.dataset.client_id;
        document.getElementById('edit_company_name').value = btn.dataset.company;
        document.getElementById('edit_name').value = btn.dataset.name;
        document.getElementById('edit_email').value = btn.dataset.email;
        document.getElementById('edit_phone').value = btn.dataset.phone;
        document.getElementById('edit_address').value = btn.dataset.address;
        document.getElementById('edit_status').checked = btn.dataset.status == 1;
        document.getElementById('editClientForm').action = "{{ url('clients') }}/" + btn.dataset.id;
    });

document.getElementById('delete_modal').addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    document.getElementById('deleteClientForm').action = "/clients/" + btn.dataset.id;
});

@if(session('success'))
    toastr.success("{{ session('success') }}");
@endif
@if(session('error'))
    toastr.error("{{ session('error') }}");
@endif
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
};
</script>
