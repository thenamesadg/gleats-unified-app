<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RiskAssessment;
use App\Models\SWMS;
use App\Models\SWMSTemplate;
use Carbon\Carbon;
use App\Models\Job;
use App\Models\TestReportCertificate;

class HomeController extends Controller
{
    // Force users to login before accessing any page
    function __construct(){
        $this->middleware('auth');
    }

    public function index()
    {
        // Key statistics for Dashboard Overview
        $totalRiskAssessments = RiskAssessment::count();
        $pendingRiskAssessments = RiskAssessment::where('signed', false)->count();
        $totalSWMS = SWMS::count();
        $pendingSWMS = SWMS::where('signed', false)->count();

        // Upcoming expiries within the next 30 days
        $upcomingExpiriesRiskAssessments = RiskAssessment::whereBetween('expiry_date', [now(), now()->addDays(30)])->orderBy('expiry_date')->get();
        $upcomingExpiriesSWMS = SWMS::whereBetween('expiry_date', [now(), now()->addDays(30)])->orderBy('expiry_date')->get();

        // Combine upcoming expiries into one collection
        $upcomingExpiries = $upcomingExpiriesRiskAssessments->merge($upcomingExpiriesSWMS)->sortBy('expiry_date');

        // Outstanding items (limit to 5)
        $outstandingRiskAssessments = RiskAssessment::where('signed', false)->take(5)->get();
        $outstandingSWMS = SWMS::where('signed', false)->take(5)->get();

        // SWMS Templates
        $swmsTemplates = SWMSTemplate::all();

        $totalJobs = Job::count();
        $totaltrcs = TestReportCertificate::count();
        $totalMyJobs = Job::where('employee_id', auth()->id())->count();
        $pendingMyJobs = Job::where('employee_id', auth()->id())->where('status', 'pending')->count();
        $totalMytrcs = TestReportCertificate::whereHas('job', function ($query) {
                        $query->where('employee_id', auth()->id());
                    })->count();  

        return view('home', compact(
            'totalRiskAssessments',
            'pendingRiskAssessments',
            'totalSWMS',
            'pendingSWMS',
            'upcomingExpiries',
            'outstandingRiskAssessments',
            'outstandingSWMS',
            'swmsTemplates',
            'totalJobs',
            'totalMyJobs',
            'pendingMyJobs',
            'totaltrcs',
            'totalMytrcs'
        ));
    }

    public function getJobsForClient($clientId)
    {
        $jobs = Job::where('client_id', $clientId)->get();
        
        if ($jobs->isEmpty()) {
            return response()->json(['message' => 'No jobs found for this client'], 404);
        }

        return response()->json($jobs);
    }
}
