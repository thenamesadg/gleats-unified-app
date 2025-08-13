@extends('master')

@section('title', 'SWMS List')

@section('content')
<style>
    @media screen and (max-width: 767px) {
        table {
            border: 0;
        }
        table thead {
            display: none;
        }
        table tr {
            margin-bottom: 10px;
            display: block;
            border-bottom: 2px solid #ddd;
        }
        table td {
            display: block;
            text-align: right;
            font-size: 13px;
            border-bottom: 1px dotted #ccc;
        }
        table td:last-child {
            border-bottom: 0;
        }
        table td:before {
            content: attr(data-label);
            float: left;
            text-transform: uppercase;
            font-weight: bold;
        }

        .btn-pagination {
            font-size: 12px;
            padding: 5px 10px;
        }

        td[data-label="Actions"] .d-flex {
            flex-direction: row !important;
            justify-content: flex-end !important;
        }

        td[data-label="Actions"] .btn {
            margin-left: 5px;
            margin-bottom: 5px;
        }
    }
</style>

<div class="container mt-3">
<h1  class="mb-4">Safe Work Method Statements</h1>
    
    <div class="d-flex flex-column flex-md-row justify-content-between mb-3">
        <a href="{{ route('swms.create') }}" class="btn btn-primary mb-2 mb-md-0">
            <i class="fas fa-plus"></i> Create New SWMS
        </a>
        <form method="GET" action="{{ route('swms.index') }}" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search SWMS" value="{{ request('search') }}">
            <button class="btn btn-outline-secondary form-control" type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>SWMS ID</th>
                    <th>Client</th>
                    <th>Job</th>
                    <th>Site Address</th>
                    <th>Completed By</th>
                    <th>Expiry Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($swmsList as $swms)
                    <tr>
                        <td data-label="SWMS ID"><span class="badge bg-primary">{{ $swms->swms_id }}</span></td>
                        <td data-label="Client">{{ $swms->client->name ?? 'N/A' }}</td>
                        <td data-label="Job">
                            <span class="badge bg-success">{{ $swms->job->job_no ?? 'N/A' }}</span> -
                            <span class="badge bg-secondary">{{ $swms->job->type ?? 'N/A' }}</span>
                        </td>
                        <td data-label="Site Address">{{ $swms->site_address }}</td>
                        <td data-label="Completed By">{{ $swms->completed_by_name }}</td>
                        <td data-label="Expiry Date">{{ \Carbon\Carbon::parse($swms->expiry_date)->format('Y-m-d') }}</td>
                        <td data-label="Actions">
                            <div class="d-flex flex-column flex-md-row flex-wrap justify-content-center align-items-center">
                                <a href="{{ route('swms.show', $swms->id) }}" class="btn btn-sm btn-info mb-1 me-md-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('swms.edit', $swms->id) }}" class="btn btn-sm btn-warning mb-1 me-md-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No SWMS records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        @if ($swmsList->onFirstPage())
            <span class="btn btn-secondary btn-pagination disabled">Previous</span>
        @else
            <a href="{{ $swmsList->previousPageUrl() }}" class="btn btn-secondary btn-pagination">
                <i class="fas fa-arrow-left"></i> Previous 15 results
            </a>
        @endif

        @if ($swmsList->hasMorePages())
            <a href="{{ $swmsList->nextPageUrl() }}" class="btn btn-secondary btn-pagination">
                Next 15 results <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <span class="btn btn-secondary btn-pagination disabled">Next</span>
        @endif
    </div>
</div>
@endsection