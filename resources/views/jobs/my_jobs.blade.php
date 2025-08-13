@extends('master')

@section('title', 'My Jobs')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">My Jobs</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($jobs->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Job Number</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobs as $job)
                        <tr>
                            <td data-label="Job Name">{{ $job->job_no }}</td>
                            <td data-label="Client">{{ $job->client->name }}</td>
                            <td data-label="Type">{{ ucfirst($job->type) }}</td>
                            <td data-label="Status" class="{{ $job->status == 'completed' ? 'text-success' : 'text-warning' }}">
                                {{ ucfirst($job->status) }}</td>
                            <td data-label="Actions">
                                <a href="{{ route('jobs.my_jobs_show', $job->id) }}" class="btn btn-sm btn-primary">View</a>
                                @if ($job->status === 'pending')
                                    <a href="{{ route('trc.create', ['job_id' => $job->id]) }}"
                                        class="btn btn-sm btn-info">Generate Test Report</a>
                                @endif

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p>No jobs.</p>
        @endif
    </div>
@endsection
