@extends('master')

@section('title', 'Jobs')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Jobs</h1>

        <a href="{{ route('jobs.create') }}" class="btn btn-primary mb-3">Add Job</a>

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
                        <th>Employee</th>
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
                            <td data-label="Employee" class="{{ empty($job->supervisor->name) ? 'text-danger' : 'text-primary' }}">
                                {{ !empty($job->supervisor->name) ? $job->supervisor->name : 'Unassigned' }}
                            </td>
                            <td data-label="Type">{{ ucfirst($job->type) }}</td>
                            <td data-label="Status" class="{{ $job->status == 'completed' ? 'text-success' : 'text-warning' }}">
                                {{ ucfirst($job->status) }}</td>
                            <td data-label="Actions">
                                <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-sm btn-primary">View</a>
                                <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this job?')">Delete</button>
                                </form>
                                <form action="{{ route('jobs.change_status', $job->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        {{ $job->status === 'pending' ? 'Mark as Completed' : 'Mark as Pending' }}
                                    </button>
                                </form>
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
