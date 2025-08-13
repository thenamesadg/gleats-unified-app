@extends('master')

@section('title', 'Test Report Certificates')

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
                                <th>Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trcs as $trc)
                                <tr>
                                    <td data-label="Job Number">{{ $trc->job->job_no }}</td>
                                    <td data-label="Supervisor">{{ $trc->job->supervisor->name }}</td>
                                    <td data-label="Type">{{ ucfirst($trc->job->type) }}</td>
                                    <td data-label="Status" class="{{ $trc->status == 'signed' ? 'text-success' : ($trc->status == 'pending' ? 'text-warning' : 'text-danger') }}">
                                        {{ ucfirst($trc->status) }}</td>
                                    <td data-label="Actions">
                                        <div class="d-flex flex-column flex-sm-row gap-1">
                                            <a href="{{ route('trc.show', $trc->id) }}" class="btn btn-sm btn-primary">View</a>


                                            @if ($trc->status !== 'rejected' && $trc->status !== 'signed')
                                                <form class="d-flex align-items-center" method="POST"
                                                    action="{{ route('trc.reject', $trc->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                                </form>
                                            @endif

                                            @if ($trc->status == 'signed')
                                                <form class="d-flex align-items-center" target="_blank" method="POST"
                                                    action="{{ route('trc.pdf', $trc->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-info">PDF</button>
                                                </form>
                                            @endif

                                            @if ($trc->status == 'signed')
                                                <form class="d-flex align-items-center" method="POST"
                                                    action="{{ route('trc.pdf_download', $trc->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Download PDF</button>
                                                </form>
                                            @endif
                                        </div>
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
