@extends('master')

@section('title', 'Users')

@section('content')

    <div class="container mt-3">
        <h1  class="mb-4">Users</h1>

       
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3">
            <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Add User
            </a>
            <form method="GET" action="{{ route('users.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search Users" value="{{ request('search') }}">
                <button class="btn btn-outline-secondary form-control" type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($users->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Mobile</th>
                        <th>Postal Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td data-label="Name">{{ $user->name }}</td>
                            <td data-label="Role">{{ ucfirst($user->role) }}</td>
                            <td data-label="Email">{{ $user->email }}</td>
                            <td data-label="Phone">{{ !empty($user->phone) ? $user->phone : '-' }}</td>
                            <td data-label="Mobile">{{ !empty($user->mobile) ? $user->mobile : '-' }}</td>
                            <td data-label="Postal Address">{{ !empty($user->address) ? $user->address : '-' }}</td>
                            <td data-label="Actions">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                </form>

                                <a href="{{ route('licenses.index', $user->id) }}" class="btn btn-sm btn-primary">
                                    Licenses</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p>No users.</p>
        @endif
    </div>
    <div class="d-flex justify-content-between align-items-center mt-4">
        @if ($users->onFirstPage())
            <span class="btn btn-secondary btn-pagination disabled">Previous</span>
        @else
            <a href="{{ $users->previousPageUrl() }}" class="btn btn-secondary btn-pagination">
                <i class="fas fa-arrow-left"></i> Previous 15 results
            </a>
        @endif

        @if ($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="btn btn-secondary btn-pagination">
                Next 15 results <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <span class="btn btn-secondary btn-pagination disabled">Next</span>
        @endif
    </div>
@endsection
