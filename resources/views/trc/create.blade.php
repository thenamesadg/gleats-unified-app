@extends('master')

@section('title', 'Create TRC')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Create Test Report for Job #{{ $job->job_no }}</h1>
        <livewire:test-report-certificate :job_id="$job->id" />

    </div>
@endsection
