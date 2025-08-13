@extends('master')

@section('title', 'Licenses')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Licenses of {{ $user->name }}</h1>

        <a href="{{ route('licenses.create', [$user->id,'category' => 'all']) }}" class="btn btn-primary mb-3">Add License</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (!is_null($licenses) && $licenses->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>License Type</th>
                        <th>License Number</th>
                        <th>License Expiry</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($licenses as $license)
                        <tr>
                            <td data-label="License Type">{{ $license->type }}</td>
                            <td data-label="License Number">{{ $license->license }}</td>
                            <td data-label="License Expiry">{{ $license->expiry->format('d M Y') }}</td>
                            <td data-label="Date Added">{{ $license->created_at->format('d M Y') }}</td>
                            <td data-label="Actions">
                                <a href="{{ route('licenses.edit',  [$license->id  ,'category' => 'all']) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('licenses.destroy',  [$license->id  ,'category' => 'all']) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this license?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p>No licenses.</p>
        @endif
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
