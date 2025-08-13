@extends('master')

@section('title', 'SWMS Templates')

@section('content')
<style>

    .description-cell {
    max-width: 275px;
    max-height: 200px;
    overflow-y: auto;
    white-space: pre-wrap;
    word-wrap: break-word;
    }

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
    <h1 class="mb-4">SWMS Templates</h1>

    <!-- Success message -->
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between mb-3">
        <a href="{{ route('swmstemplate.create') }}" class="btn btn-primary mb-2 mb-md-0">
            <i class="fas fa-plus"></i> Create New Template
        </a>
        <form method="GET" action="{{ route('swmstemplate.index') }}" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search Templates" value="{{ request('search') }}">
            <button class="btn btn-outline-secondary form-control" type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Template ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created By</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($swmsTemplates as $template)
                    <tr>
                        <td data-label="Template ID"><span class="badge bg-primary">{{ $template->swms_template_id }}</span></td>
                        <td data-label="Title">{{ $template->title }}</td>
                        <td data-label="Description"><div class="description-cell">{{ $template->description }}</div></td>                        <td data-label="Created By">{{ $template->createdBy->name }}</td>
                        <td data-label="Created At">{{ $template->created_at->format('Y-m-d H:i') }}</td>
                        <td data-label="Actions">
                            <div class="d-flex flex-column flex-md-row flex-wrap justify-content-center align-items-center">
                                <a href="{{ route('swmstemplate.show', $template->id) }}" class="btn btn-sm btn-info mb-1 me-md-1">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('swmstemplate.edit', $template->id) }}" class="btn btn-sm btn-warning mb-1 me-md-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No templates found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        @if ($swmsTemplates->onFirstPage())
            <span class="btn btn-secondary btn-pagination disabled">Previous</span>
        @else
            <a href="{{ $swmsTemplates->previousPageUrl() }}" class="btn btn-secondary btn-pagination">
                <i class="fas fa-arrow-left"></i> Previous 15 results
            </a>
        @endif

        @if ($swmsTemplates->hasMorePages())
            <a href="{{ $swmsTemplates->nextPageUrl() }}" class="btn btn-secondary btn-pagination">
                Next 15 results <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <span class="btn btn-secondary btn-pagination disabled">Next</span>
        @endif
    </div>
</div>
@endsection