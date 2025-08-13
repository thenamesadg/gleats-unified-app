@extends('master')

@section('title', 'SWMS Details')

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

    .grouped-fields {
        border: 1px solid #ccc;
        padding: 15px;
        margin-bottom: 15px;
        background-color: #f9f9f9;
    }
    .numbered-label {
        font-weight: bold;
    }
</style>

<div class="container mt-5">
    <h1 class="mb-4">SWMS Details</h1>
    
    <!-- General Information -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">General Information</h5>
        </div>
        <div class="card-body">
            <p><strong>SWMS ID:</strong> {{ $swms->swms_id }}</p>
            <p><strong>Template ID:</strong> {{ $swms->swms_template_id }}</p>
            <p><strong>Client:</strong> {{ $swms->client->name ?? 'N/A' }}</p>
            <p><strong>Job:</strong> {{ $swms->job->job_no ?? 'N/A' }} - {{ $swms->job->type ?? 'N/A' }}</p>
            <p><strong>Site Address:</strong> {{ $swms->site_address }}</p>
            <p><strong>Completed By:</strong> {{ $swms->completed_by_name }}</p>
            <p><strong>Contact Number:</strong> {{ $swms->completed_by_contact_number }}</p>
            <p><strong>Created At:</strong> {{ $swms->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Expiry Date:</strong> {{ $swms->expiry_date->format('Y-m-d') }}</p>
            <p><strong>Signed:</strong> {{ $swms->signed ? 'Yes' : 'No' }}</p>
        </div>
    </div>

    <!-- SWMS Data -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">SWMS Data</h5>
        </div>
        <div class="card-body">
            @if(is_array($swms->template_structure) || is_object($swms->template_structure))
                @php
                    $groupOpen = false;
                @endphp
                @foreach($swms->template_structure as $index => $field)
                    @php
                        $fieldData = $swms->swms_data->{$field->id} ?? null;
                        $labelText = '';
                        if (!empty($field->is_numbered) && !empty($field->number)) {
                            $labelText .= $field->number . '. ';
                        }
                    @endphp

                    @if(!empty($field->group_with_last) && !$groupOpen)
                        <div class="grouped-fields">
                        @php $groupOpen = true; @endphp
                    @endif

                    @if(empty($field->group_with_last) && $groupOpen)
                        </div>
                        @php $groupOpen = false; @endphp
                    @endif

                    @switch($field->type)
                        @case('heading')
                            <h3>{{ $labelText }}{{ $field->text ?? 'N/A' }}</h3>
                            @break
                        @case('paragraph_text')
                            <p>{{ $labelText }}{{ $field->text ?? 'N/A' }}</p>
                            @break
                        @case('line_separator')
                            <hr />
                            @break
                        @default
                            <div class="border rounded p-3 mb-3">
                                <p class="fw-bold mb-1 {{ !empty($field->is_numbered) ? 'numbered-label' : '' }}">
                                    {{ $labelText }}{{ $field->question_text ?? 'N/A' }}
                                </p>
                                <p class="text-muted small mb-2">Type: {{ ucfirst(str_replace('_', ' ', $field->type)) }}</p>
                                <hr class="my-2">
                                <div>
                                    @switch($field->type)
                                        @case('short_text')
                                        @case('long_text')
                                        @case('number')
                                            {{ $fieldData ?? 'N/A' }}
                                            @break
                                        @case('date')
                                            @if(isset($fieldData))
                                                {{ \Carbon\Carbon::parse($fieldData)->format('Y-m-d') }}
                                                <br>
                                                <small class="text-muted">
                                                    ({{ \Carbon\Carbon::parse($fieldData)->diffForHumans() }})
                                                </small>
                                            @else
                                                N/A
                                            @endif
                                            @break
                                        @case('checkbox')
                                            {{ isset($fieldData) && $fieldData ? 'Yes' : 'No' }}
                                            @break
                                        @case('multiple_choice')
                                        @case('dropdown')
                                            {{ $fieldData ?? 'N/A' }}
                                            @break
                                        @default
                                            Unsupported field type
                                    @endswitch
                                </div>
                            </div>
                            @break
                    @endswitch

                    @if($index === count($swms->template_structure) - 1 && $groupOpen)
                        </div>
                        @php $groupOpen = false; @endphp
                    @endif
                @endforeach
            @else
                <p>No template structure available or invalid structure.</p>
            @endif
        </div>
    </div>

    <!-- Worker Data -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Worker Data</h5>
        </div>
        <div class="card-body">
            @forelse($swms->worker_data as $worker)
                <div class="mb-3 p-3 border rounded">
                    <p><strong>Name:</strong> {{ $worker->name }}</p>
                    <p><strong>Type:</strong> {{ $worker->isInternal ? 'Internal' : 'External' }}</p>
                    @if(!$worker->isInternal)
                        <p><strong>Organisation:</strong> {{ $worker->organisation ?? 'N/A' }}</p>
                        <p><strong>Position:</strong> {{ $worker->position ?? 'N/A' }}</p>
                    @endif
                    <p><strong>Legal Agreement:</strong> {{ $worker->legalAgreement ? 'Agreed' : 'Not Agreed' }}</p>
                    @if(isset($worker->signature))
                        <p><strong>Signature:</strong></p>
                        <img src="{{ $worker->signature }}" alt="Signature of {{ $worker->name }}" class="img-fluid mb-2 signature-img">
                    @else
                        <p><strong>Signature:</strong> N/A</p>
                    @endif
                    <p><strong>Date:</strong> {{ isset($worker->date) ? \Carbon\Carbon::parse($worker->date)->format('Y-m-d') : 'N/A' }}</p>
                </div>
            @empty
                <p>No worker data available.</p>
            @endforelse
        </div>
    </div>

    <!-- Conditional Warning and Action Buttons -->
    <div class="mt-4">
        @if($swms->signed)
            <div class="alert alert-warning" role="alert">
                This form has been signed. Users can be added, but it cannot be edited or deleted.
            </div>
        @endif

        <div class="mt-4 action-buttons">
            <a href="{{ route('swms.index') }}" class="btn btn-secondary">Back to List</a>
            @if(!$swms->signed)
                <a href="{{ route('swms.edit', $swms->id) }}" class="btn btn-warning">Edit SWMS</a>
                <form action="{{ route('swms.destroy', $swms->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this SWMS?')">Delete</button>
                </form>
            @else
                <a href="{{ route('swms.edit_workers', $swms->id) }}" class="btn btn-success">Add Worker</a>
            @endif
            @if(in_array(auth()->user()->role, ['manager', 'contractor']))
                <a href="{{ route('swms.word', $swms->id) }}" class="btn btn-primary">Download as Word</a>
            @endif
                <a href="{{ route('swms.pdf', $swms->id) }}" class="btn btn-danger">Download as PDF</a>
        </div>
    </div>
</div>
@endsection