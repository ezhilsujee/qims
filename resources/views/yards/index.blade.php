@include('header')

<div class="page-wrapper">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Yards</h2>
            <a href="{{ route('yards.create') }}" class="btn btn-primary">Add Yard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Yard Name</th>
                            <th>Client</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($yards as $yard)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $yard->yard_name }}</td>
                            <td>{{ $yard->client->company_name ?? '-' }}</td>
                            <td>{{ $yard->address ?? '-' }}</td>
                            <td>
                                <a href="{{ route('yards.edit', $yard->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('yards.destroy', $yard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @if($yards->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">No yards found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('footer')
