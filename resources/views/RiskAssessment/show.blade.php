@extends('master')

@section('title', 'Risk Assessment Details')

@section('content')

<style>
    .action-buttons .btn {
        margin-right: 10px;
        margin-bottom: 10px;
    }

    .signature-img {
        max-width: 300px;
        height: auto;
        border: 1px solid #ccc;
        padding: 5px;
    }

    @media (max-width: 768px) {
        .action-buttons .btn {
            display: block;
            width: 100%;
        }
    }
    
    @media (max-width: 576px) {
        .signature-img {
            max-width: 100%;
        }
    }
</style>

<div class="container mt-4">
    <h1 class="mb-4">Risk Assessment Details</h1>

    <!-- General Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">General Information</h5>
        </div>
        <div class="card-body">
            <p><strong>Risk Assessment ID:</strong> {{ $riskAssessment->riskassessment_id }}</p>
            <p><strong>Client:</strong> {{ $riskAssessment->client->name ?? 'N/A' }}</p>
            <p><strong>Job:</strong> {{ $riskAssessment->job->job_no ?? 'N/A' }} - {{ $riskAssessment->job->type ?? 'N/A' }}</p>
            <p><strong>Site Address:</strong> {{ $riskAssessment->site_address }}</p>
            <p><strong>Completed By:</strong> {{ $riskAssessment->completed_by_name ?? 'N/A' }}</p>
            <p><strong>Contact Number:</strong> {{ $riskAssessment->completed_by_contact_number ?? 'N/A' }}</p>
            <p><strong>Date Created:</strong> {{ $riskAssessment->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Expiry Date:</strong> {{ $riskAssessment->expiry_date->format('Y-m-d') }}</p>
            <p><strong>Signed:</strong> {{ $riskAssessment->signed ? 'Yes' : 'No' }}</p>
        </div>
    </div>

    <!-- Risks and Mitigations -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Risks and Mitigations</h5>
        </div>
        <div class="card-body">
            @foreach($riskAssessment->risk_data as $index => $risk)
                <div class="border p-3 mb-4 rounded">
                    <h6>Risk {{ $index + 1 }}: {{ $risk->hazard }}</h6>
                    <p><strong>Description:</strong> {{ $risk->description }}</p>
                    <p><strong>Initial Risk Score:</strong> {{ $risk->score }} (Impact: {{ $risk->impact }}, Likelihood: {{ $risk->likelihood }})</p>
                    
                    @if(!empty($risk->mitigations))
                        <h6>Mitigations:</h6>
                        <div class="row">
                            @foreach($risk->mitigations as $mitigation)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <p><strong>Strategy:</strong> {{ $mitigation->strategy ?? 'N/A' }}</p>
                                            <p><strong>Description:</strong> {{ $mitigation->description ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(isset($risk->mitigatedScore))
                        <p><strong>Mitigated Risk Score:</strong> {{ $risk->mitigatedScore }} (Impact: {{ $risk->mitigatedImpact }}, Likelihood: {{ $risk->mitigatedLikelihood }})</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Worker Consultation -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Worker Consultation</h5>
        </div>
        <div class="card-body">
            @foreach($riskAssessment->worker_data as $index => $worker)
                <div class="border p-3 mb-4 rounded">
                    <h6>Worker {{ $index + 1 }}</h6>
                    <p><strong>Name:</strong> {{ $worker->name }}</p>
                    <p><strong>Type:</strong> {{ $worker->isInternal ? 'Internal' : 'External' }}</p>
                    @if(!$worker->isInternal)
                        <p><strong>Organisation:</strong> {{ $worker->organisation ?? 'N/A' }}</p>
                        <p><strong>Position:</strong> {{ $worker->position ?? 'N/A' }}</p>
                    @endif
                    <p><strong>Legal Agreement:</strong> {{ $worker->legalAgreement ? 'Agreed' : 'Not Agreed' }}</p>
                    
                    @if($worker->signature)
                        <p><strong>Signature:</strong></p>
                        <img src="{{ $worker->signature }}" alt="Signature of {{ $worker->name }}" class="img-fluid mb-2 signature-img">
                    @else
                        <p><strong>Signature:</strong> N/A</p>
                    @endif

                    <p><strong>Date:</strong> {{ $worker->date->format('Y-m-d') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Conditional Warning and Action Buttons -->
    <div class="mt-4">
        @if($riskAssessment->signed)
            <div class="alert alert-warning" role="alert">
                This form has been signed. Users can be added, but it cannot be edited or deleted.
            </div>
        @endif

        <div class="mt-4 action-buttons">
            <a href="{{ route('riskassessment.index') }}" class="btn btn-secondary">Back to List</a>
            
            @if(!$riskAssessment->signed)
                <a href="{{ route('riskassessment.edit', $riskAssessment->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('riskassessment.destroy', $riskAssessment->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this risk assessment?')">Delete</button>
                </form>
            @else
                <a href="{{ route('riskassessment.edit', $riskAssessment->id) }}" class="btn btn-success">Add Worker</a>
            @endif
            @if(in_array(auth()->user()->role, ['manager', 'contractor']))
                <a href="{{ route('riskassessment.export', $riskAssessment->id) }}" class="btn btn-primary">Download as Word</a>
            @endif
            <a href="{{ route('riskassessment.pdf', $riskAssessment->id) }}" class="btn btn-danger">Download as PDF</a>
        </div>
    </div>
</div>
@endsection
