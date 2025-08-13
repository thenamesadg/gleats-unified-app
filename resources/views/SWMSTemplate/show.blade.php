@extends('master')
@section('title', 'SWMS Template Details')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">SWMS Template Details</h1>

    @if(!$canDelete)
    <div class="alert alert-warning" role="alert">
        This template has been used. It cannot be edited or deleted.
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">General Information</h5>
        </div>
        <div class="card-body">
            <p><strong>Template ID:</strong> {{ $swmsTemplate->swms_template_id }}</p>
            <p><strong>Title:</strong> {{ $swmsTemplate->title }}</p>
            <p><strong>Description:</strong> {{ $swmsTemplate->description ?? 'N/A' }}</p>
            <p><strong>Created By:</strong> {{ $swmsTemplate->createdBy->name }}</p>
            <p><strong>Created At:</strong> {{ $swmsTemplate->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Last Updated:</strong> {{ $swmsTemplate->updated_at->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Template Structure</h5>
        </div>
        <div class="card-body">
            @if(!empty($templateStructure) && is_array($templateStructure))
                @foreach($templateStructure as $field)
                    <div class="card mb-3">
                        <div class="card-body">
                            @if($field['type'] === 'heading')
                                <h5 class="card-title">{{ $field['text'] ?? 'N/A' }}</h5>
                            @elseif($field['type'] === 'paragraph_text')
                                <p class="card-text"><strong>Paragraph:</strong> {{ $field['text'] ?? 'N/A' }}</p>
                            @elseif($field['type'] === 'line_separator')
                                <hr class="my-2" />
                                <p class="text-muted"><em>Line Separator</em></p>
                            @else
                                <h5 class="card-title">{{ $field['question_text'] ?? 'N/A' }}</h5>
                            @endif

                            <p class="card-text"><strong>Field ID:</strong> {{ $field['id'] ?? 'N/A' }}</p>
                            <p class="card-text"><strong>Field Type:</strong> {{ $field['type'] ?? 'N/A' }}</p>
                            
                            @if(isset($field['is_numbered']) && $field['is_numbered'])
                                <p class="card-text"><strong>Numbered:</strong> Yes ({{ $field['number'] ?? 'N/A' }})</p>
                            @else
                                <p class="card-text"><strong>Numbered:</strong> No</p>
                            @endif
                            
                            @if(isset($field['group_with_last']) && $field['group_with_last'])
                                <p class="card-text"><strong>Grouped with last item:</strong> Yes</p>
                            @else
                                <p class="card-text"><strong>Grouped with last item:</strong> No</p>
                            @endif

                            @if(isset($field['options']) && is_array($field['options']))
                                <p class="card-text"><strong>Options:</strong></p>
                                <ul>
                                    @foreach($field['options'] as $option)
                                        <li>{{ $option }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            @elseif(!empty($templateStructure))
                <div class="alert alert-warning">
                    The template structure is not in the expected format. Here's the raw data:
                    <pre>{{ json_encode($templateStructure, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @else
                <p class="text-muted">No template structure available.</p>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('swmstemplate.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('swmstemplate.edit', $swmsTemplate->id) }}" class="btn btn-primary {{ !$canDelete ? 'disabled' : '' }}" {{ !$canDelete ? 'aria-disabled="true"' : '' }}>Edit Template</a>
        @if($canDelete)
            <form action="{{ route('swmstemplate.destroy', $swmsTemplate->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this template?')">Delete</button>
            </form>
        @else
            <button class="btn btn-danger" disabled title="This template cannot be deleted as it is referenced by one or more SWMS">Delete</button>
        @endif
    </div>
</div>
@endsection
