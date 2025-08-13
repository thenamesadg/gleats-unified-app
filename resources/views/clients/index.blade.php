@extends('master')

@section('title', 'Clients')

@section('content')
    <div class="container mt-3">
        <h1 class="mb-4">Clients</h1>

        <div class="d-flex flex-column flex-md-row justify-content-between mb-3">
            @if (in_array(Auth::user()->role, ['admin', 'manager', 'contractor']))
            <a href="{{ route('clients.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i>  Add Client
            </a>
            @endif
            <form method="GET" action="{{ route('clients.index') }}" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search Clients" value="{{ request('search') }}">
                <button class="btn btn-outline-secondary form-control" type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($clients->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Mobile</th>
                        <th>Postal Address</th>
                        @if (in_array(Auth::user()->role, ['admin', 'manager', 'contractor']))
                        <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr>
                            <td data-label="Name">{{ $client->name }}</td>
                            <td data-label="Type">{{ ucfirst($client->type) }}</td>
                            <td data-label="Email">{{ $client->email }}</td>
                            <td data-label="Phone">{{ !empty($client->phone) ? $client->phone : '-' }}</td>
                            <td data-label="Mobile">{{ $client->mobile }}</td>
                            <td data-label="Postal Address">{{ $client->postal_address }}</td>
                            
                            @if (in_array(Auth::user()->role, ['admin', 'manager', 'contractor']))
                            <td data-label="Actions">
                                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this client?')">Delete</button>
                                </form>

                                <a href="{{ route('clients.addresses.index', $client->id) }}"
                                    class="btn btn-sm btn-primary">Addresses</a>
                            </td>
                            
                        @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p>No clients.</p>
        @endif
    </div>
    <div class="d-flex justify-content-between align-items-center mt-4">
        @if ($clients->onFirstPage())
            <span class="btn btn-secondary btn-pagination disabled">Previous</span>
        @else
            <a href="{{ $clients->previousPageUrl() }}" class="btn btn-secondary btn-pagination">
                <i class="fas fa-arrow-left"></i> Previous 15 results
            </a>
        @endif

        @if ($clients->hasMorePages())
            <a href="{{ $clients->nextPageUrl() }}" class="btn btn-secondary btn-pagination">
                Next 15 results <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <span class="btn btn-secondary btn-pagination disabled">Next</span>
        @endif
    </div>
@endsection
