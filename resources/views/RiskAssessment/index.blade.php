@extends('master')

@section('title', 'Risk Assessment Dashboard')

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

<div class="container mt-5">
    <h1 class="mb-4">Risk Assessment Dashboard</h1>

    <div class="d-flex flex-column flex-md-row justify-content-between mb-3">
        <a href="{{ route('riskassessment.create') }}" class="btn btn-primary mb-2 mb-md-0">
            <i class="fas fa-plus"></i> Create New Risk Assessment
        </a>
        <form method="GET" action="{{ route('riskassessment.index') }}" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search Risk Assessments" value="{{ request('search') }}">
            <button class="btn btn-outline-secondary form-control" type="submit">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Risk Assessment ID</th>
                    <th>Client</th>
                    <th>Job</th>
                    <th>Site Address</th>
                    <th>Completed By</th>
                    <th>Expiry Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riskAssessments as $riskAssessment)
                    <tr>
                        <td data-label="Risk Assessment ID"><span class="badge bg-primary">{{ $riskAssessment->riskassessment_id }}</span></td>
                        <td data-label="Client">{{ $riskAssessment->client->name ?? 'N/A' }}</td>
                        <td data-label="Job">
                            <span class="badge bg-success">{{ $riskAssessment->job->job_no ?? 'N/A' }}</span> - 
                            <span class="badge bg-secondary">{{ $riskAssessment->job->type ?? 'N/A' }}</span>
                        </td>
                        <td data-label="Site Address">{{ $riskAssessment->site_address }}</td>
                        <td data-label="Completed By">{{ $riskAssessment->completed_by_name }}</td>
                        <td data-label="Expiry Date">{{ \Carbon\Carbon::parse($riskAssessment->expiry_date)->format('Y-m-d') }}</td>
                        <td data-label="Actions">
                            <div class="d-flex flex-column flex-md-row flex-wrap justify-content-center align-items-center">
                                <a href="{{ route('riskassessment.show', $riskAssessment->id) }}" class="btn btn-sm btn-info mb-1 me-md-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('riskassessment.edit', $riskAssessment->id) }}" class="btn btn-sm btn-warning mb-1 me-md-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No risk assessments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        @if ($riskAssessments->onFirstPage())
            <span class="btn btn-secondary btn-pagination disabled">Previous</span>
        @else
            <a href="{{ $riskAssessments->previousPageUrl() }}" class="btn btn-secondary btn-pagination">
                <i class="fas fa-arrow-left"></i> Previous 15 results
            </a>
        @endif

        @if ($riskAssessments->hasMorePages())
            <a href="{{ $riskAssessments->nextPageUrl() }}" class="btn btn-secondary btn-pagination">
                Next 15 results <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <span class="btn btn-secondary btn-pagination disabled">Next</span>
        @endif
    </div>
</div>
@endsection