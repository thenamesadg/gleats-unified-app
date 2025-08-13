@extends('master')

@section('title', 'My Test Report Certificates')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Test Report Certificates</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($trcs->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Job Number</th>
                        <th>Supervisor</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trcs as $trc)
                        <tr>
                            <td  data-label="Job Number">{{ $trc->job->job_no }}</td>
                            <td  data-label="Supervisor">{{ $trc->job->supervisor->name }}</td>
                            <td data-label="Status"
                                class="{{ $trc->status == 'signed' ? 'text-success' : ($trc->status == 'pending' ? 'text-warning' : 'text-danger') }}">
                                {{ ucfirst($trc->status) }}</td>
                            <td data-label="Actions">
                                <a href="{{ route('trc.my_trc_show', $trc->id) }}" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p>No test reports.</p>
        @endif
    </div>
@endsection
