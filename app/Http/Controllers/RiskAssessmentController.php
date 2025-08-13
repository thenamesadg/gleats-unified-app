<?php

namespace App\Http\Controllers;

// Used for creating downloadable word docs
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Used for creating downloadable pdf docs
use Dompdf\Dompdf;
use Dompdf\Options;

// Carbon dates
use Carbon\Carbon;

// Storage link
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\RiskAssessment;
use App\Models\Client;
use App\Models\Job;
use App\Models\User;
use Log;

class RiskAssessmentController extends Controller
{
    // Force users to login before accessing any page
    function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = RiskAssessment::with(['client', 'job']);
        
        // If there's a search query, filter the results
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('client', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%');
                })
                ->orWhereHas('job', function ($q) use ($searchTerm) {
                    $q->where('job_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('type', 'like', '%' . $searchTerm . '%');
                })
                ->orWhere('site_address', 'like', '%' . $searchTerm . '%')
                ->orWhere('completed_by', 'like', '%' . $searchTerm . '%');
        }
    
        // Paginate the results, 15 risk assessments per page
        $riskAssessments = $query->orderBy('created_at', 'desc')->paginate(15);
    
        return view('RiskAssessment.index', compact('riskAssessments'));
    }
    
    public function create()
    {   
        $clients = Client::all();
        $jobs = Job::all();
        $postalAddresses = Client::pluck('postal_address', 'id')->toArray();
        $users = User::all();
        
        return view('RiskAssessment.create', [
            'clients' => $clients,
            'jobs' => $jobs,
            'users' => $users
        ]);
    }

    public function store(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'client' => 'required|exists:clients,id',
            'job' => 'required|exists:jobs,id',
            'site_address' => 'required|string',
            'completed_by_name' => 'required|string', // Updated field name
            'completed_by_id' => 'required|exists:users,id',
            'completed_by_contact_number' => 'required|string', // Added field for validation
            'expiry_date' => 'required|date', // Added field for validation
        ]);

        // Process risk data
        $riskData = $this->processRiskData($request);

        // Process worker data
        $workerData = $this->processWorkerData($request);

        // Determine if the 'signed' field should be true or false
        $signed = $this->checkIfSigned($workerData);

        // Generate Risk Assessment ID
        $riskAssessmentId = $this->generateRiskAssessmentId();

        // Create the Risk Assessment
        $riskAssessment = RiskAssessment::create([
            'riskassessment_id' => $riskAssessmentId, // Use generated Risk Assessment ID
            'client_id' => $validatedData['client'],
            'job_id' => $validatedData['job'],
            'site_address' => $validatedData['site_address'],
            'completed_by_name' => $validatedData['completed_by_name'], // Updated field name
            'completed_by_id' => $validatedData['completed_by_id'],
            'completed_by_contact_number' => $validatedData['completed_by_contact_number'], // Added field
            'expiry_date' => $validatedData['expiry_date'], // Added field
            'signed' => $signed, // Set signed field based on signatures
            'risk_data' => json_encode($riskData),
            'worker_data' => json_encode($workerData),
        ]);

        // Attach internal users to the pivot table
        foreach ($workerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']); // true if signature is present

                // Attach or update the user in the pivot table
                $riskAssessment->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }

        //return response()->json(['message' => 'Risk Assessment created successfully', 'data' => $riskAssessment], 201);

        // Redirect to the detail view instead of returning a JSON response
        return redirect()->route('riskassessment.show', $riskAssessment->id)
                         ->with('success', 'Risk Assessment created successfully');
    }

    private function generateRiskAssessmentId()
    {
        // Get the current year and quarter
        $year = date('y'); // Last two digits of the current year
        $month = date('n'); // Current month as a number (1-12)
        $quarter = ceil($month / 3); // Calculate the quarter (1-4)

        // Generate a sequential number based on the current year and quarter
        $sequentialNumber = $this->getSequentialNumber($year, $quarter);

        // Combine to form the Risk Assessment ID
        return "RA{$year}{$quarter}{$sequentialNumber}";
    }

    private function getSequentialNumber($year, $quarter)
    {
        // Get the last record for the current year and quarter
        $lastRecord = RiskAssessment::where('riskassessment_id', 'like', "RA{$year}{$quarter}%")
            ->orderBy('riskassessment_id', 'desc')
            ->first();

        if ($lastRecord) {
            // Extract the last sequential number and increment it
            $lastSequential = (int) substr($lastRecord->riskassessment_id, -3);
            $nextSequential = str_pad($lastSequential + 1, 3, '0', STR_PAD_LEFT);
        } else {
            // Start with 001 if no records exist
            $nextSequential = '001';
        }

        return $nextSequential;
    }

    private function processRiskData(Request $request)
    {
        $risks = [];
        $index = 0;

        while ($request->has("hazard_selection_$index")) {
            $risk = [
                'hazard' => $request->input("hazard_selection_$index"),
                'description' => $request->input("risk_description_$index"),
                'impact' => $request->input("risk_impact_$index"),
                'likelihood' => $request->input("risk_likelihood_$index"),
                'score' => $request->input("risk_score_$index"),
                'mitigations' => [],
            ];

            $mitigationIndex = 0;
            while ($request->has("risk_mitigation_{$index}_{$mitigationIndex}")) {
                $risk['mitigations'][] = [
                    'strategy' => $request->input("risk_mitigation_{$index}_{$mitigationIndex}"),
                    'description' => $request->input("mitigation_description_{$index}_{$mitigationIndex}"),
                ];
                $mitigationIndex++;
            }

            if ($request->has("mitigated_risk_impact_$index")) {
                $risk['mitigatedImpact'] = $request->input("mitigated_risk_impact_$index");
                $risk['mitigatedLikelihood'] = $request->input("mitigated_risk_likelihood_$index");
                $risk['mitigatedScore'] = $request->input("mitigated_risk_score_$index");
            }

            $risks[] = $risk;
            $index++;
        }

        return $risks;
    }

    private function processWorkerData(Request $request)
    {
        $workers = [];
        $index = 0;
    
        // Use a loop until no more workers are found
        while (true) {
            // Check if any of the worker fields exist for this index
            if (!$request->has("worker_signature_$index")) {
                break; // Exit the loop if no more workers
            }
    
            $isInternal = $request->input("is_internal_user_$index") == 1; // '1' if checked, '0' if unchecked
    
            if ($isInternal) {
                $userId = $request->input("internal_user_$index");
                // Fetch the user from the database
                $user = User::find($userId);
    
                if ($user) {
                    $name = $user->name;
                } else {
                    // Handle the case where the user ID is invalid
                    return response()->json(['error' => "Internal user not found for index $index"], 400);
                }
    
                $worker = [
                    'isInternal' => true,
                    'user_id' => $userId, // Store the internal user's ID
                    'name' => $name, // Store the internal user's name
                    'organisation' => null,
                    'position' => null,
                    'legalAgreement' => $request->boolean("legal_agreement_$index"),
                    'signature' => $request->input("worker_signature_$index"),
                    'date' => $request->input("worker_date_$index"),
                ];
            } else {
                $worker = [
                    'isInternal' => false,
                    'user_id' => null, // No user ID for external users
                    'name' => $request->input("worker_name_$index"),
                    'organisation' => $request->input("worker_organisation_$index"),
                    'position' => $request->input("worker_position_$index"),
                    'legalAgreement' => $request->boolean("legal_agreement_$index"),
                    'signature' => $request->input("worker_signature_$index"),
                    'date' => $request->input("worker_date_$index"),
                ];
            }
    
            $workers[] = $worker;
            $index++;
        }
    
        return $workers;
    }    

    private function checkIfSigned(array $workerData)
    {
        // Check if any worker has a non-null signature
        foreach ($workerData as $worker) {
            if (!empty($worker['signature'])) {
                return true; // If any signature is present, set signed to true
            }
        }

        return false; // If no signatures are present, set signed to false
    }
    
    public function show(string $id)
    {
        // Fetch the RiskAssessment with related client, job, and completedBy
        $riskAssessment = RiskAssessment::with(['client', 'job', 'completedBy'])->findOrFail($id);
        
        // Ensure main model dates are Carbon instances
        $riskAssessment->created_at = Carbon::parse($riskAssessment->created_at);
        $riskAssessment->updated_at = Carbon::parse($riskAssessment->updated_at);
        $riskAssessment->expiry_date = Carbon::parse($riskAssessment->expiry_date);
        
        // Decode JSON data
        $riskAssessment->risk_data = json_decode($riskAssessment->risk_data);
        $riskAssessment->worker_data = json_decode($riskAssessment->worker_data);
        
        // Parse worker dates as Carbon instances
        if (is_array($riskAssessment->worker_data)) {
            foreach ($riskAssessment->worker_data as $worker) {
                if (isset($worker->date)) {
                    $worker->date = Carbon::parse($worker->date);
                }
            }
        }

        return view('RiskAssessment.show', compact('riskAssessment'));
    }

    public function edit($id)
    {
        // Find the risk assessment by ID
        $riskAssessment = RiskAssessment::findOrFail($id);

        // Check if the risk assessment is signed
        if ($riskAssessment->signed) {
            // If signed, redirect to the edit workers route with a message
            return redirect()->route('riskassessment.edit_workers', $id)
                            ->with('status', 'This risk assessment has been signed and cannot be edited. You can only add or update workers.');
        }
    
        // Get necessary data for the form
        $clients = Client::all();
        $jobs = Job::all();
        $postalAddresses = Client::pluck('postal_address', 'id')->toArray();
        $users = User::all();
    
        return view('RiskAssessment.edit', [
            'riskAssessment' => $riskAssessment,
            'clients' => $clients,
            'jobs' => $jobs,
            'postalAddresses' => $postalAddresses,
            'users' => $users,
        ]);
    }
    

    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'client' => 'required|exists:clients,id',
            'job' => 'required|exists:jobs,id',
            'site_address' => 'required|string',
            'completed_by_name' => 'required|string',
            'completed_by_id' => 'required|exists:users,id',
            'completed_by_contact_number' => 'required|string',
            'expiry_date' => 'required|date',
        ]);
    
        // Find the existing risk assessment
        $riskAssessment = RiskAssessment::findOrFail($id);
    
        // Process risk data
        $riskData = $this->processRiskData($request);
    
        // Process worker data
        $workerData = $this->processWorkerData($request);
    
        // Determine if the 'signed' field should be true or false
        $signed = $this->checkIfSigned($workerData);
    
        // Update the risk assessment
        $riskAssessment->update([
            'client_id' => $validatedData['client'],
            'job_id' => $validatedData['job'],
            'site_address' => $validatedData['site_address'],
            'completed_by_name' => $validatedData['completed_by_name'],
            'completed_by_id' => $validatedData['completed_by_id'],
            'completed_by_contact_number' => $validatedData['completed_by_contact_number'],
            'expiry_date' => $validatedData['expiry_date'],
            'signed' => $signed,
            'risk_data' => json_encode($riskData),
            'worker_data' => json_encode($workerData),
        ]);
    
        // Update the pivot table for internal users
        // Detach all users first
        $riskAssessment->users()->detach();
    
        // Then re-attach users
        foreach ($workerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']);
    
                // Attach the user in the pivot table
                $riskAssessment->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }
    
        //return redirect()->route('riskassessment.index')->with('success', 'Risk Assessment updated successfully');

        // Redirect to the detail view instead of the index
        return redirect()->route('riskassessment.show', $riskAssessment->id)
                         ->with('success', 'Risk Assessment updated successfully');
    }

    //
    public function editWorkers($id)
    {
        // Find the risk assessment by ID
        $riskAssessment = RiskAssessment::findOrFail($id);

        // Check if the risk assessment is signed
        if (!$riskAssessment->signed) {
            // If not signed, redirect to the normal edit route
            return redirect()->route('riskassessment.edit', $id);
        }

        // Get necessary data for the form
        $users = User::all();

        return view('RiskAssessment.edit_workers', [
            'riskAssessment' => $riskAssessment,
            'users' => $users,
        ]);
    }

    //
    public function updateWorkers(Request $request, $id)
    {
        // Find the existing risk assessment
        $riskAssessment = RiskAssessment::findOrFail($id);

        // Get the existing worker data
        $existingWorkerData = json_decode($riskAssessment->worker_data, true) ?? [];

        // Process new worker data
        $newWorkerData = $this->processWorkerData($request);

        // Merge existing and new worker data
        $mergedWorkerData = $this->mergeWorkerData($existingWorkerData, $newWorkerData);

        // Update the worker data
        $riskAssessment->worker_data = json_encode($mergedWorkerData);

        // Determine if the 'signed' field should be true or false
        $signed = $this->checkIfSigned($mergedWorkerData);
        $riskAssessment->signed = $signed;

        // Save the risk assessment
        $riskAssessment->save();

        // Update the pivot table for internal users
        // Detach all users
        $riskAssessment->users()->detach();

        // Re-attach users
        foreach ($mergedWorkerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']);
                // Attach the user in the pivot table
                $riskAssessment->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }

        // Redirect to the detail view
        return redirect()->route('riskassessment.show', $riskAssessment->id)
            ->with('success', 'Risk Assessment workers updated successfully');
    }

    private function mergeWorkerData($existingData, $newData)
    {
        $mergedData = $existingData;

        foreach ($newData as $newWorker) {
            // Check if this worker already exists (based on some unique identifier, e.g., name or ID)
            $existingWorkerIndex = array_search($newWorker['name'], array_column($existingData, 'name'));

            if ($existingWorkerIndex !== false) {
                // Update existing worker data
                $mergedData[$existingWorkerIndex] = array_merge($mergedData[$existingWorkerIndex], $newWorker);
            } else {
                // Add new worker data
                $mergedData[] = $newWorker;
            }
        }

        return $mergedData;
    }
    
    public function destroy($id)
    {
        $riskAssessment = RiskAssessment::findOrFail($id);
    
        // Check if the risk assessment is signed
        if ($riskAssessment->signed) {
            return back()->withErrors(['error' => 'Cannot delete a signed Risk Assessment.']);
        }
    
        /*
        // Ensure the risk assessment exists and belongs to the authenticated user
        if (!$riskAssessment || $riskAssessment->completed_by_id !== Auth::id()) {
            return back()->withErrors(['user_id' => 'You do not have permission to delete this risk assessment.']);
        }
        */
    
        $riskAssessment->delete();
    
        // Redirect back with success message
        //return back()->with('message', 'Risk Assessment successfully deleted.');

        // Redirect to the detail view instead of the index
        return redirect()->route('riskassessment.index')
                         ->with('success', 'Risk Assessment Deleted');
    }

    public function generateRiskAssessmentDocument($riskAssessment, $id)
    {
        $phpWord = new PhpWord();
        
        // Add styles
        $phpWord->addTitleStyle(1, ['size' => 16, 'bold' => true]);
        $phpWord->addTitleStyle(2, ['size' => 14, 'bold' => true]);
        $sectionStyle = [
            'borderSize' => 1,
            'borderColor' => '888888',
            'spacing' => 300,
            'spaceAfter' => 300,
        ];

        $section = $phpWord->addSection();

        // Add footer for the first page
        $footer_first = $section->addFooter();
        $footer_first->firstPage();
        $footer_first->addPreserveText('Page {PAGE} of {NUMPAGES}', null, [
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);

        // Add footer for other pages
        $footer = $section->addFooter();
        $footer->addPreserveText('Page {PAGE} of {NUMPAGES}', null, [
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);

        // Add header for first page
        $header_first = $section->addHeader();
        $header_first->firstPage();
        $headerTable_first = $header_first->addTable();

        // First row: Logo
        $headerTable_first->addRow();
        $logoCell_first = $headerTable_first->addCell(4500);
        $logoCell_first->addImage(public_path('img/GLEaTSHeader.png'), [
            'width' => 200, 
            'height' => 50, 
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT
        ]);

        // Add text content
        $headerCell_first = $headerTable_first->addCell(5500);

        // G L Electronic & Tech.
        $headerTextRun_first = $headerCell_first->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $headerTextRun_first->addText('G L Electronic &amp; Tech.', ['color' => '000000', 'bold' => true]);

        // Solutions Pty Ltd
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Solutions Pty Ltd', ['color' => '000000', 'bold' => true]);

        // ABN
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('ABN: 13 107 260 391', ['color' => '000000']);

        // Address and contact info
        $headerTextRun_first = $headerCell_first->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
        $headerTextRun_first->addText('PO Box 315', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Nathan Old 4111', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Mobile: 0429 777 668', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Web: www.gleats.com Email: admin@gleats.com', ['color' => '000000', 'size' => 8]);

        // Add header for all pages
        $header = $section->addHeader();
        $headerTable = $header->addTable();
        $headerTable->addRow();
        $headerTable->addCell(2000)->addImage(public_path('img/GLEaTSHeader.png'), [
            'width' => 100, 
            'height' => 25
        ]);
        $headerCell = $headerTable->addCell(6000);
        $headerTextRun = $headerCell->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
        $headerTextRun->addText('PO Box 315, Nathan Old 4111', ['size' => 8]);
        $headerTextRun->addTextBreak();
        $headerTextRun->addText('Mobile: 0429 777 668', ['size' => 8]);
        $headerTextRun->addTextBreak();
        $headerTextRun->addText('Web: www.gleats.com Email: admin@gleats.com', ['size' => 8]);

        // Add title
        $section->addTitle('Risk Assessment', 1);

        // Add general information
        $section->addTitle('General Information', 2);
        $table = $section->addTable($sectionStyle);
        
        // Row 1: Risk Assessment ID (spanning two columns)
        $table->addRow();
        $cell = $table->addCell(9000, ['gridSpan' => 2]);
        $cell->addText('Risk Assessment ID: ' . ($riskAssessment->riskassessment_id ?? 'N/A'));
        
        // Row 2: Completed By and Contact Number
        $table->addRow();
        $table->addCell(4500)->addText('Completed By: ' . ($riskAssessment->completed_by_name ?? 'N/A'));
        $table->addCell(4500)->addText('Contact Number: ' . ($riskAssessment->completed_by_contact_number ?? 'N/A'));
        
        // Row 3: Client and Job
        $table->addRow();
        $table->addCell(4500)->addText('Client: ' . ($riskAssessment->client->name ?? 'N/A'));
        $table->addCell(4500)->addText('Job: ' . ($riskAssessment->job->job_no ?? 'N/A') . ' - ' . ($riskAssessment->job->type ?? 'N/A'));
        
        // Row 4: Site Address (spanning two columns)
        $table->addRow();
        $cell = $table->addCell(9000, ['gridSpan' => 2]);
        $cell->addText('Site Address: ' . ($riskAssessment->site_address ?? 'N/A'));
        
        // Row 5: Expiry Date and Date Created
        $table->addRow();
        $table->addCell(4500)->addText('Expiry Date: ' . ($riskAssessment->expiry_date ? \Carbon\Carbon::parse($riskAssessment->expiry_date)->format('Y-m-d') : 'N/A'));
        $table->addCell(4500)->addText('Date Created: ' . ($riskAssessment->created_at->format('Y-m-d H:i:s') ?? 'N/A'));
        
        // Add Risk Matrix image (without heading)
        $section->addImage(public_path('img/RiskMatrix.png'), [
            'width' => 350,
            'height' => 200,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);

        // Add Risk Level Breakdown
        $section->addTitle('Risk Level Breakdown', 2);
        $levels = [
            '1-5 (Acceptable)' => 'Low risk; generally acceptable with minimal controls or monitoring.',
            '6-10 (Monitor)' => 'Medium risk; acceptable but may require additional controls or regular monitoring.',
            '11-15 (Action Required)' => 'High risk; actions are necessary to reduce the risk to an acceptable level.',
            '16-20 (Serious)' => 'Very high risk; requires immediate mitigation and control measures.',
            '21-25 (Unacceptable)' => 'Extreme risk; urgent intervention is required, activities may need to stop until risks are mitigated.'
        ];
        $table = $section->addTable($sectionStyle);
        foreach ($levels as $range => $description) {
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText($range, ['bold' => true]);
            $cell->addText($description);
        }

        // Add Hierarchy of Controls image (without heading and reduced width)
        $section->addImage(public_path('img/HierarchyofControls.png'), [
            'width' => 400,
            'height' => 300,
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);

        // Initialize an array to track signature files for deletion
        $signatureFiles = [];

        // Add risks and mitigations
        $section->addTitle('Risks and Mitigations', 2);
        foreach ($riskAssessment->risk_data as $index => $risk) {
            $table = $section->addTable($sectionStyle);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Risk ' . ($index + 1) . ': ' . $risk->hazard, ['bold' => true, 'size' => 12]);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Description: ' . $risk->description);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Initial Risk Score: ' . $risk->score . ' (Impact: ' . $risk->impact . ', Likelihood: ' . $risk->likelihood . ')');
            
            // Add risk warning based on score
            $warningText = $this->getRiskWarning($risk->score);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Risk Warning: ' . $warningText, ['color' => 'FF0000']);
            
            if (!empty($risk->mitigations)) {
                $table->addRow();
                $cell = $table->addCell(9000, ['gridSpan' => 2]);
                $cell->addText('Mitigations:', ['bold' => true]);
                foreach ($risk->mitigations as $mitigation) {
                    $cell->addListItem('Strategy: ' . ($mitigation->strategy ?? 'N/A'));
                    $cell->addListItem('Description: ' . ($mitigation->description ?? 'N/A'));
                }
            }
            
            if (isset($risk->mitigatedScore)) {
                $table->addRow();
                $cell = $table->addCell(9000, ['gridSpan' => 2]);
                $cell->addText('Mitigated Risk Score: ' . $risk->mitigatedScore . ' (Impact: ' . $risk->mitigatedImpact . ', Likelihood: ' . $risk->mitigatedLikelihood . ')');
                
                // Add mitigated risk warning based on score
                $mitigatedWarningText = $this->getRiskWarning($risk->mitigatedScore);
                $cell->addText('Mitigated Risk Warning: ' . $mitigatedWarningText, ['color' => '0000FF']);
                
                // Add risk reduction information
                $reduction = $risk->score - $risk->mitigatedScore;
                $cell->addText('Risk Reduction: ' . $reduction . ' points', ['color' => '008000']);
            }
            
            // Add a space between risks
            $section->addTextBreak();
        }

        // Add worker consultation
        $section->addPageBreak();
        $section->addTitle('Worker Consultation', 2);
        foreach ($riskAssessment->worker_data as $index => $worker) {
            $table = $section->addTable($sectionStyle);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Worker ' . ($index + 1), ['bold' => true]);
            $table->addRow();
            $table->addCell(4500)->addText('Name: ' . $worker->name);
            $table->addCell(4500)->addText('Type: ' . ($worker->isInternal ? 'Internal' : 'External'));
            if (!$worker->isInternal) {
                $table->addRow();
                $table->addCell(4500)->addText('Organisation: ' . ($worker->organisation ?? 'N/A'));
                $table->addCell(4500)->addText('Position: ' . ($worker->position ?? 'N/A'));
            }
            $table->addRow();
            $table->addCell(4500)->addText('Legal Agreement: ' . ($worker->legalAgreement ? 'Agreed' : 'Not Agreed'));
            $table->addCell(4500)->addText('Date: ' . $worker->date);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            
            // Add Signature
            if (!empty($worker->signature)) {
                // Extract base64 data
                $signatureData = $worker->signature;
                if (preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
                    $data = substr($signatureData, strpos($signatureData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif

                    if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                        // Invalid image type
                        $cell->addText('Signature: [Invalid image type]');
                    } else {
                        // Decode base64 data
                        $data = base64_decode($data);
                        if ($data === false) {
                            // Decoding failed
                            $cell->addText('Signature: [Invalid base64 data]');
                        } else {
                            // Generate a unique filename
                            $fileName = 'signature_' . $id . '_' . $index . '.' . $type;
                            $filePath = 'public/signatures/' . $fileName;

                            // Save the image to storage/app/public/signatures
                            Storage::put($filePath, $data);

                            // Add the file path to the signatureFiles array for later deletion
                            $signatureFiles[] = $filePath;

                            // Get the absolute path to the saved image
                            $absolutePath = storage_path('app/' . $filePath);

                            // Add signature text and image
                            $signatureTextRun = $cell->addTextRun();
                            $signatureTextRun->addText('Signature:', ['bold' => true]);
                            $signatureTextRun->addTextBreak();
                            $cell->addImage($absolutePath, [
                                'width' => 150, // Adjust size as needed
                                'height' => 50,
                                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT
                            ]);
                        }
                    }
                } else {
                    // Invalid data URI
                    $cell->addText('Signature: [Invalid data URI]');
                }
            } else {
                $cell->addText('Signature: N/A');
            }

            // Add a space between workers
            $section->addTextBreak();
        }

        return $phpWord;
    }

    public function exportToWord($id)
    {

        // Check if the user is authenticated
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }

        // Check if the user has the correct role
        $allowedRoles = ['manager', 'contractor'];
        if (!in_array(auth()->user()->role, $allowedRoles)) {
            abort(403, 'Forbidden');
        }
    
        $riskAssessment = RiskAssessment::with(['client', 'job', 'completedBy'])->findOrFail($id);
        $riskAssessment->risk_data = json_decode($riskAssessment->risk_data);
        $riskAssessment->worker_data = json_decode($riskAssessment->worker_data);

        // Generate document content with the correct ID
        $phpWord = $this->generateRiskAssessmentDocument($riskAssessment, $id);

        // Save the Word document to a temporary location within the Laravel project
        $fileName = $riskAssessment->riskassessment_id . '.docx';
        $tempDir = storage_path('app/temp');

        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempFile = $tempDir . '/' . $fileName;

        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        // Optionally, delete the temp file after sending the response
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Exports a risk assessment to PDF format using LibreOffice for conversion.
     * 
     * This function performs the following steps:
     * 1. Retrieves the risk assessment data from the database.
     * 2. Generates a Word document using the existing generateRiskAssessmentDocument method.
     * 3. Saves the Word document to a temporary file.
     * 4. Uses LibreOffice in headless mode to convert the Word document to PDF.
     * 5. Cleans up temporary files and handles any errors during the process.
     * 6. Returns the PDF file as a download response.
     * 
     * Requirements:
     * - LibreOffice must be installed on the server.
     * - Installation on Ubuntu: sudo apt-get install libreoffice
     * - Installation on CentOS: sudo yum install libreoffice
     * - For other systems, refer to the LibreOffice website: https://www.libreoffice.org/
     * 
     * - The web server must have permissions to execute the 'soffice' command.
     * - The 'soffice' executable should be in the system PATH, or the full path should be specified in the command.
     */
    public function exportToPdf($id)
    {
        $riskAssessment = RiskAssessment::with(['client', 'job', 'completedBy'])->findOrFail($id);
        $riskAssessment->risk_data = json_decode($riskAssessment->risk_data);
        $riskAssessment->worker_data = json_decode($riskAssessment->worker_data);
    
        // Generate document content with the correct ID
        $phpWord = $this->generateRiskAssessmentDocument($riskAssessment, $id);
    
        // Save the Word document to a temporary location
        $docxFileName = $riskAssessment->riskassessment_id . '.docx';
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $tempDocxFile = $tempDir . '/' . $docxFileName;
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempDocxFile);
    
        // Convert DOCX to PDF using LibreOffice
        $pdfFileName = $riskAssessment->riskassessment_id . '.pdf';
        $tempPdfFile = $tempDir . '/' . $pdfFileName;
        
        // $command = "soffice --headless --convert-to pdf --outdir " . escapeshellarg($tempDir) . " " . escapeshellarg($tempDocxFile);
        // exec($command, $output, $returnVar);

        $profileDir = "$tempDir/lo_profile";
        $soffice = env('LIBRE_OFFICE_BIN', 'soffice');
        $command = sprintf(
            "HOME=%s %s --headless --convert-to pdf:writer_pdf_Export --outdir %s %s 2>&1",
            escapeshellarg($profileDir),
            escapeshellarg($soffice),
            escapeshellarg($tempDir),
            escapeshellarg($tempDocxFile)
        );

        exec($command, $output, $returnVar);

        // Log command, exit code, and full output for debugging
        Log::info("LibreOffice cmd: {$command}");
        Log::info("LibreOffice exit code: {$returnVar}");
        Log::info("LibreOffice output: " . implode("\n", $output));

        if ($returnVar !== 0) {
            // Handle error in conversion
            unlink($tempDocxFile);
            throw new \Exception('PDF conversion failed');
        }
    
        // Check if PDF file was created
        if (!file_exists($tempPdfFile)) {
            unlink($tempDocxFile);
            throw new \Exception('PDF file was not created');
        }
    
        // Delete the temporary DOCX file
        unlink($tempDocxFile);
    
        // Send the PDF file for download and delete it after sending
        return response()->download($tempPdfFile, $pdfFileName)->deleteFileAfterSend(true);
    }

    public function getRiskWarning($score)
    {
        if ($score >= 1 && $score <= 5) {
            return 'Low risk; generally acceptable with minimal controls or monitoring.';
        } elseif ($score >= 6 && $score <= 10) {
            return 'Medium risk; acceptable but may require additional controls or regular monitoring.';
        } elseif ($score >= 11 && $score <= 15) {
            return 'High risk; actions are necessary to reduce the risk to an acceptable level.';
        } elseif ($score >= 16 && $score <= 20) {
            return 'Very high risk; requires immediate mitigation and control measures.';
        } elseif ($score >= 21 && $score <= 25) {
            return 'Extreme risk; urgent intervention is required, activities may need to stop until risks are mitigated.';
        } else {
            return 'Invalid risk score';
        }
    }
}