<nav style="padding:15px;" class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset('img/GLEaTS.png') }}" alt="Image for GLEaTS Logo" style="width: 75px; height: auto;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto">
            
            @if (in_array(Auth::user()->role, ['admin', 'manager', 'contractor']))
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/users') }}"><i class="fas fa-user me-2"></i>Users</a>
            </li>
            @endif
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/clients') }}"><i class="fas fa-user me-2"></i>Clients</a>
            </li>
            @if (in_array(Auth::user()->role, ['admin', 'manager', 'contractor']))
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/jobs') }}"><i class="fas fa-file me-2"></i>Jobs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/trcs') }}"><i class="fas fa-certificate me-2"></i>TRCs</a>
            </li>
            @endif
           
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/my_jobs') }}"><i class="fas fa-file me-2"></i>My Jobs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/my_trcs') }}"><i class="fas fa-certificate me-2"></i>My TRCs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/my_licenses') }}"><i class="fas fa-file-contract me-2"></i>My Licenses</a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="riskAssessmentDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-file-alt me-2"></i>Risk Assessment
                </a>
                <div class="dropdown-menu" aria-labelledby="riskAssessmentDropdown">
                    <a class="dropdown-item" href="{{ route('riskassessment.index') }}">
                        <i class="fas fa-list me-2"></i>View
                    </a>
                    <hr class="dropdown-divider">
                    <a class="dropdown-item" href="{{ route('riskassessment.create') }}">
                        <i class="fas fa-plus me-2"></i>Create
                    </a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="swmsDropdown" role="button" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-file-signature me-2"></i>SWMS
                </a>
                <div class="dropdown-menu" aria-labelledby="swmsDropdown">
                    @if(in_array(auth()->user()->role, ['manager', 'contractor']))
                    <a class="dropdown-item" href="{{ route('swmstemplate.index') }}">
                        <i class="fas fa-list me-2"></i>View Templates
                    </a>
                    <a class="dropdown-item" href="{{ route('swmstemplate.create') }}">
                        <i class="fas fa-plus me-2"></i>Create Template
                    </a>
                    <hr class="dropdown-divider">
                    @endif
                    <a class="dropdown-item" href="{{ route('swms.index') }}">
                        <i class="fas fa-list me-2"></i>View SWMS
                    </a>
                    <a class="dropdown-item" href="{{ route('swms.create') }}">
                        <i class="fas fa-plus me-2"></i>Create SWMS
                    </a>
                </div>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userProfileDropdown" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userProfileDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-edit me-2"></i> Edit Profile
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i> {{ __('Log Out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>