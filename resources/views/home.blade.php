@extends('master')
@section('title', 'Home')

@section('content')

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .list-group-item {
        transition: background-color 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
    .btn-block {
        display: block;
        width: 100%;
    }
    .badge {
        font-size: 0.8rem;
    }

    /* Media query for mobile devices */
    @media (max-width: 767px) {
        .dashboard-overview .card {
            margin-bottom: 1rem;
        }
        .dashboard-overview .card-body {
            padding: 0.75rem;
        }
        .dashboard-overview h5 {
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .dashboard-overview .display-4 {
            font-size: 1.5rem;
        }
    }
</style>


<section class="container py-5">

    <!-- User Info and Upcoming Expiries -->
    <div class="row">
        <!-- User Info Card -->
        <div class="col-lg-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="my-3">{{ Auth::user()->name }}</h5>
                    <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                    <p class="text-muted mb-1">Phone: {{ Auth::user()->phone ?? 'N/A' }}</p>
                    <p class="text-muted mb-1">Address: {{ Auth::user()->address ?? 'N/A' }}</p>
                    <p class="text-muted mb-4">Role: {{ Auth::user()->role }}</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary edit-profile-btn">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                    </a>

                </div>
            </div>
        </div>

        <!-- Upcoming Expiries -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Upcoming Expiries</h5>
                    @if($upcomingExpiries->isEmpty())
                        <p class="text-muted">No upcoming expiries.</p>
                    @else
                        <ul class="list-group">
                            @foreach($upcomingExpiries as $document)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ $document instanceof \App\Models\RiskAssessment ? route('riskassessment.show', $document->id) : route('swms.show', $document->id) }}" class="text-primary">
                                        @if($document instanceof \App\Models\RiskAssessment)
                                            Risk Assessment #{{ $document->riskassessment_id }}
                                        @else
                                            SWMS #{{ $document->swms_id }}
                                        @endif
                                        - {{ $document->site_address }}
                                    </a>
                                    <span class="badge bg-warning text-dark">
                                        Expires in {{ \Carbon\Carbon::parse($document->expiry_date)->diffInDays(now()) }} days
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <!-- Dashboard Overview -->
    <div class="row mb-4">
        <!-- Total Risk Assessments -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Risk Assessments</h5>
                    <p class="display-4">{{ $totalRiskAssessments }}</p>
                </div>
            </div>
        </div>
        <!-- Pending Risk Assessments -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Pending Risk Assessments</h5>
                    <p class="display-4">{{ $pendingRiskAssessments }}</p>
                </div>
            </div>
        </div>
        <!-- Total SWMS -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total SWMS</h5>
                    <p class="display-4">{{ $totalSWMS }}</p>
                </div>
            </div>
        </div>
        <!-- Pending SWMS -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Pending SWMS</h5>
                    <p class="display-4">{{ $pendingSWMS }}</p>
                </div>
            </div>
        </div>
         <!-- Total jobs -->
         <!-- <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Jobs</h5>
                    <p class="display-4">{{ $totalJobs }}</p>
                </div>
            </div>
        </div> -->
        <!-- Total jobs -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total My Jobs</h5>
                    <p class="display-4">{{ $totalMyJobs }}</p>
                </div>
            </div>
        </div>
        <!-- Pending SWMS -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Pending My Jobs</h5>
                    <p class="display-4">{{ $pendingMyJobs }}</p>
                </div>
            </div>
        </div>
        <!-- Total Trc -->
        <!-- <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total TRC</h5>
                    <p class="display-4">{{ $totaltrcs }}</p>
                </div>
            </div>
        </div> -->
        <!-- Total My Trc -->
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total My TRC</h5>
                    <p class="display-4">{{ $totalMytrcs }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Outstanding Items with Integrated Quick Actions -->
    <div class="row mt-4">
        <!-- Outstanding Risk Assessments -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Outstanding Risk Assessments</h5>
                    <ul class="list-group mb-3">
                        @forelse($outstandingRiskAssessments as $riskAssessment)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('riskassessment.show', $riskAssessment->id) }}" class="text-primary">
                                    {{ $riskAssessment->riskassessment_id }}
                                </a>
                                <span class="badge bg-warning text-dark">Pending</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No outstanding risk assessments</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('riskassessment.create') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-plus"></i> New Risk Assessment
                    </a>
                </div>
            </div>
        </div>

        <!-- Outstanding SWMS -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Outstanding SWMS</h5>
                    <ul class="list-group mb-3">
                        @forelse($outstandingSWMS as $swms)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('swms.show', $swms->id) }}" class="text-primary">
                                    {{ $swms->swms_id }}
                                </a>
                                <span class="badge bg-warning text-dark">Pending</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No outstanding SWMS</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('swms.create') }}" class="btn btn-warning btn-block">
                        <i class="fas fa-plus"></i> New SWMS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Personalized Content Based on User Role -->
    @if(Auth::user()->role == 'admin')
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Admin Panel</h5>
                       
                        {{-- <a href="{{ route('user.index') }}" class="btn btn-danger"> --}}
                        <a href="#" class="btn btn-danger">
                            <i class="fas fa-users-cog"></i> Manage Users
                        </a>
                        <!-- Add more admin actions if needed -->
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>
@endsection