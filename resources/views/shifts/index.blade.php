@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between mb-3">
            <h2>Shift Master</h2>
            <button class="btn btn-primary" onclick="openShiftModal()">
                <i class="ti ti-plus"></i> Add Shift
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Shifts Table -->
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Shift</th>
                            <th>Type</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>Normal Hours</th>
                            <th>OT Hours</th>
                            <th>Half Day Cutoff</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shifts as $shift)
                        @php
                            $in = \Carbon\Carbon::parse($shift->in_time);
                            $out = \Carbon\Carbon::parse($shift->out_time);
                            $breakHours = $shift->break_hours ?? 1;

                            if($out->lessThanOrEqualTo($in)) $out->addDay();

                            $totalMinutes = $out->diffInMinutes($in) - ($breakHours * 60);
                            $totalMinutes = max($totalMinutes, 0);
                            $totalHours = $totalMinutes / 60;
                            $normalHours = min($totalHours, 8);
                            $otHours = max($totalHours - 8, 0);
                        @endphp
                        <tr>
                            <td>{{ $shift->shift_name }}</td>
                            <td>
                                <span class="badge {{ $shift->shift_type == 'day' ? 'bg-info' : 'bg-dark' }}">
                                    {{ ucfirst($shift->shift_type) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($shift->in_time)->format('h:i A') }}</td>
                            <td>{{ \Carbon\Carbon::parse($shift->out_time)->format('h:i A') }}</td>

                            {{-- ✅ DISPLAY DB VALUES ONLY --}}
                            <td>{{ number_format($shift->normal_hours ?? 0, 2) }}</td>
                            <td>{{ number_format($shift->ot_hours ?? 0, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($shift->half_day_cutoff_time)->format('h:i A') }}</td>
                            <td>
                                <span class="badge {{ $shift->status == 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $shift->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editShift({{ $shift->id }})">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <form method="POST" action="{{ route('shifts.destroy', $shift->id) }}" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Shift Modal -->
<div class="modal fade" id="shiftModal">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="shiftForm" class="modal-content" action="{{ route('shifts.store') }}">
            @csrf
            <input type="hidden" name="_method" id="shift_method" value="POST">

            <div class="modal-header">
                <h5 id="shiftModalTitle">Create Shift</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body row">
                <div class="col-md-6 mb-3">
                    <label>Shift Name</label>
                    <input type="text" name="shift_name" id="shift_name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Shift Type</label>
                    <select name="shift_type" id="shift_type" class="form-control" required>
                        <option value="day">Day</option>
                        <option value="night">Night</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label>In Time</label>
                    <input type="time" name="in_time" id="in_time" class="form-control" required onchange="calculateHours()">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Out Time</label>
                    <input type="time" name="out_time" id="out_time" class="form-control" required onchange="calculateHours()">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Half Day Cutoff</label>
                    <input type="time" name="half_day_cutoff_time" id="half_day_cutoff_time" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Break Hours</label>
                    <input type="number" name="break_hours" id="break_hours" value="1" class="form-control" onchange="calculateHours()">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Normal Hours</label>
                    <input type="text" name="normal_hours" id="normal_hours" class="form-control" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label>OT Hours</label>
                    <input type="text" name="ot_hours" id="ot_hours" class="form-control" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success" type="submit" id="saveShiftBtn">Save Shift</button>
            </div>
        </form>
    </div>
</div>

@include('footer')

<script>
function calculateHours() {
    let inTime = document.getElementById('in_time').value;
    let outTime = document.getElementById('out_time').value;
    let breakHours = parseFloat(document.getElementById('break_hours').value) || 1;

    if(inTime && outTime){
        let [inH, inM] = inTime.split(':').map(Number);
        let [outH, outM] = outTime.split(':').map(Number);

        let inMinutes = inH*60 + inM;
        let outMinutes = outH*60 + outM;

        if(outMinutes <= inMinutes) outMinutes += 24*60;

        let workMinutes = outMinutes - inMinutes - breakHours*60;
        if(workMinutes < 0) workMinutes = 0;

        let normalHours = Math.min(workMinutes/60, 8);
        let otHours = Math.max(workMinutes/60 - 8, 0);

        document.getElementById('normal_hours').value = normalHours.toFixed(2);
        document.getElementById('ot_hours').value = otHours.toFixed(2);
    }
}

function openShiftModal() {
    document.getElementById('shiftForm').action = "{{ route('shifts.store') }}";
    document.getElementById('shift_method').value = "POST";
    document.getElementById('shiftModalTitle').innerText = "Create Shift";
    document.getElementById('shiftForm').reset();
    document.getElementById('normal_hours').value = "";
    document.getElementById('ot_hours').value = "";
    new bootstrap.Modal(document.getElementById('shiftModal')).show();
}

function editShift(id){
    fetch("{{ url('shifts') }}/"+id+"/edit")
    .then(res => res.json())
    .then(data => {
        document.getElementById('shift_name').value = data.shift_name;
        document.getElementById('shift_type').value = data.shift_type;
        document.getElementById('in_time').value = data.in_time;
        document.getElementById('out_time').value = data.out_time;
        document.getElementById('half_day_cutoff_time').value = data.half_day_cutoff_time;
        document.getElementById('break_hours').value = data.break_hours;
        document.getElementById('status').value = data.status;

        calculateHours();

        document.getElementById('shiftForm').action = "{{ url('shifts') }}/"+id;
        document.getElementById('shift_method').value = "PUT";
        document.getElementById('shiftModalTitle').innerText = "Edit Shift";

        new bootstrap.Modal(document.getElementById('shiftModal')).show();
    });
}

// Ensure hours calculated before submit
document.getElementById('shiftForm').addEventListener('submit', function(){
    calculateHours();
});
</script>
