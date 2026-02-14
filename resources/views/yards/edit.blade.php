@include('header')

<div class="page-wrapper">
    <div class="content">
        <h2>Edit Yard</h2>
        <a href="{{ route('yards.index') }}" class="btn btn-light mb-3">Back</a>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('yards.update', $yard->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Yard Name <span class="text-danger">*</span></label>
                            <input type="text" name="yard_name" class="form-control" value="{{ old('yard_name', $yard->yard_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $yard->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 mt-2">
                            <label>Address</label>
                            <textarea name="description" class="form-control">{{ old('address', $yard->address) }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Update Yard</button>
                </form>
            </div>
        </div>
    </div>
</div>

@include('footer')
